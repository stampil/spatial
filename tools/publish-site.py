"""Puts the built site on the hosting by FTP, then checks it there.

Sends only the files that changed since the last successful publish, that are missing or that have a wrong size. Each one
goes up under a temporary name and takes its place once its size is right, so the site never shows half a file.
Usage: publish-site.py LOCAL_DIR SERVER_DIR
Uses FTP_SERVER, HOSTING_USER, HOSTING_PASSWORD and PUBLISHED_COMMIT (may be empty) from the environment.
"""
import ftplib
import os
import subprocess
import sys
import time
from pathlib import Path

ATTEMPTS = 4
TIMEOUT_SECONDS = 30
PAUSE_SECONDS = 5
NORMAL_MODE = '-rw-r--r--'
FILE_TYPE = '-'
LISTING_FIELDS = 9
TEMPORARY_SUFFIX = '.part'
# The hosting compresses the pictures again after each upload: their size there is never the one of the repository.
PICTURE_SUFFIXES = {'.jpg', '.png', '.webp'}
NETWORK_ERRORS = (OSError, EOFError, ftplib.error_temp, ftplib.error_proto)


class Hosting:
    def __init__(self, server_dir):
        self.server_dir = server_dir
        self.connection = None

    def connect(self):
        self.connection = ftplib.FTP(os.environ['FTP_SERVER'], timeout=TIMEOUT_SECONDS)
        self.connection.login(os.environ['HOSTING_USER'], os.environ['HOSTING_PASSWORD'])

    def retry(self, action):
        """Runs the action again on a new connection when the network fails; a refusal of the server is not retried."""
        for attempt in range(1, ATTEMPTS + 1):
            try:
                if self.connection is None:
                    self.connect()
                return action(self.connection)
            except NETWORK_ERRORS as error:
                print(f'Network failure {attempt}/{ATTEMPTS}: {error}', flush=True)
                self.connection = None
                if attempt == ATTEMPTS:
                    raise
                time.sleep(PAUSE_SECONDS)

    def server_path(self, path):
        return f'{self.server_dir}/{path}'

    def list_folder(self, folder):
        """Returns the size and the mode of each file of the folder, by path."""
        try:
            lines = self.retry(lambda connection: self.read_listing(connection, folder))
        except ftplib.error_perm as error:
            print(f'No listing of {folder}: {error}')
            return {}
        files = {}
        for line in lines:
            fields = line.split(None, LISTING_FIELDS - 1)
            if len(fields) == LISTING_FIELDS and line.startswith(FILE_TYPE):
                path = (Path(folder) / fields[8]).as_posix()
                files[path] = {'size': int(fields[4]), 'mode': fields[0], 'owner': fields[2]}
        return files

    def read_listing(self, connection, folder):
        lines = []
        connection.retrlines(f'LIST -a {self.server_path(folder)}', lines.append)
        return lines

    def create_folder(self, folder):
        try:
            self.retry(lambda connection: connection.mkd(self.server_path(folder)))
        except ftplib.error_perm:
            print(f'{folder} already exists.')

    def send(self, local_dir, path):
        file = local_dir / path
        temporary_path = self.server_path(path) + TEMPORARY_SUFFIX

        def store(connection):
            with open(file, 'rb') as content:
                connection.storbinary(f'STOR {temporary_path}', content)
            received = connection.size(temporary_path)
            if received != file.stat().st_size:
                raise EOFError(f'{path} arrived with {received} bytes')
            connection.rename(temporary_path, self.server_path(path))
        self.retry(store)

    def remove(self, path):
        self.retry(lambda connection: connection.delete(self.server_path(path)))


def local_files(local_dir):
    sizes = {}
    for file in local_dir.rglob('*'):
        if file.is_file():
            sizes[file.relative_to(local_dir).as_posix()] = file.stat().st_size
    return sizes


def changed_paths(published_commit, diff_filter):
    if not published_commit:
        return set()
    command = ['git', 'diff', '-z', '--name-only', '--no-renames', f'--diff-filter={diff_filter}', published_commit, 'HEAD']
    output = subprocess.run(command, check=True, capture_output=True, text=True).stdout
    return {path for path in output.split('\0') if path}


def folders_of(paths):
    return sorted({Path(path).parent.as_posix() for path in paths})


def list_folders(hosting, folders):
    files = {}
    for folder in folders:
        files.update(hosting.list_folder(folder))
    return files


def is_complete(path, size, server_file):
    if Path(path).suffix in PICTURE_SUFFIXES:
        return server_file['size'] > 0
    return server_file['size'] == size


def locked_paths(sizes, server_files):
    return {path for path in sizes if path in server_files and server_files[path]['mode'] != NORMAL_MODE}


def incomplete_paths(sizes, server_files):
    """The files to send again; a locked one is only reported at the end."""
    incomplete = set()
    for path, size in sizes.items():
        if path not in server_files or not is_complete(path, size, server_files[path]):
            incomplete.add(path)
    return incomplete - locked_paths(sizes, server_files)


def send_all(hosting, local_dir, paths):
    """Sends the files and returns the ones the server refuses."""
    refused = set()
    for path in sorted(paths):
        try:
            hosting.send(local_dir, path)
            print(f'Sent {path}', flush=True)
        except ftplib.error_perm as error:
            refused.add(path)
            print(f'Refused {path}: {error}', flush=True)
    return refused


def main():
    local_dir = Path(sys.argv[1])
    hosting = Hosting(sys.argv[2])
    published_commit = os.environ['PUBLISHED_COMMIT']
    sizes = local_files(local_dir)
    folders = folders_of(sizes)

    server_files = list_folders(hosting, folders)
    print(f'{len(sizes)} files to publish, {len(server_files)} on the server, last publish: {published_commit or "unknown"}')
    for folder in folders:
        if not any(Path(path).is_relative_to(folder) for path in server_files):
            hosting.create_folder(folder)

    for path in sorted(changed_paths(published_commit, 'D') & server_files.keys()):
        hosting.remove(path)
        print(f'Removed {path}')

    incomplete = incomplete_paths(sizes, server_files)
    for path in sorted(incomplete & server_files.keys()):
        print(f'Wrong size on the server: {path}, {server_files[path]["size"]} instead of {sizes[path]}')
    changed = changed_paths(published_commit, 'd') & sizes.keys()
    to_send = incomplete | (changed - locked_paths(sizes, server_files))
    refused = set()
    for attempt in range(ATTEMPTS):
        if not to_send:
            break
        refused = refused | send_all(hosting, local_dir, to_send)
        server_files.update(list_folders(hosting, folders_of(to_send)))
        to_send = incomplete_paths(sizes, server_files) - refused

    locked = locked_paths(sizes, server_files)
    for path in sorted(locked):
        print(f'Locked on the server: {path}, {server_files[path]["mode"]} {server_files[path]["owner"]}')
    broken = to_send | refused | locked
    if broken:
        print(f'::error::{len(broken)} files are not usable on the server: {", ".join(sorted(broken))}')
        sys.exit(1)
    print('Every file is complete on the server.')


main()
