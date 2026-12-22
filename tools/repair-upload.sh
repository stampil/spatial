#!/bin/bash
# The hosting locks some of the files it receives: unreadable online, and refused at the next upload. It can also keep a
# wrong size. "unlock" gives back the permissions, "complete" also sends again what is missing or has a wrong size.
# Usage: repair-upload.sh unlock SERVER_DIR
#        repair-upload.sh complete SERVER_DIR LOCAL_DIR
# Uses SITE_URL (ftp://host), HOSTING_USER and LFTP_PASSWORD from the environment.
set -euo pipefail
ACTION=$1
SERVER_DIR=$2
ATTEMPTS=3
NORMAL_MODE=644
NORMAL_LISTING="-rw-r--r--"
# "-a" also lists the hidden files, such as the state of the upload.
SETTINGS="set ftp:ssl-allow no; set ftp:list-options -a; set net:timeout 30; set net:max-retries 3; set cmd:fail-exit yes"
# A server that ignores "-a" never lists .htaccess, which would then always look missing.
MIRROR="mirror --reverse --ignore-time --overwrite --exclude-glob .htaccess"

run_lftp() {
    lftp --env-password --user "$HOSTING_USER" "$SITE_URL" -e "$SETTINGS; $1; bye"
}

unlock() {
    local listing
    local locked
    listing=$(run_lftp "find -l $SERVER_DIR")
    locked=$(echo "$listing" | awk -v normal="$NORMAL_LISTING" '/^-/ && $1 != normal {print $NF}')
    if [ -z "$locked" ]; then
        echo "No locked file on the server."
    else
        echo "Locked files, unlocked now:"
        echo "$locked"
        run_lftp "chmod $NORMAL_MODE $(echo "$locked" | tr '\n' ' ')"
    fi
}

complete() {
    local local_dir=$1
    local attempt
    local incomplete
    for ((attempt = 1; attempt <= ATTEMPTS; attempt++)); do
        unlock
        incomplete=$(run_lftp "$MIRROR --dry-run $local_dir $SERVER_DIR")
        if [ -z "$incomplete" ]; then
            echo "Every file is complete on the server."
            return 0
        fi
        echo "Attempt $attempt, sent again:"
        if ! run_lftp "$MIRROR --verbose $local_dir $SERVER_DIR"; then
            echo "The server refused some files."
        fi
    done
    unlock
    incomplete=$(run_lftp "$MIRROR --dry-run $local_dir $SERVER_DIR")
    if [ -n "$incomplete" ]; then
        echo "::error::Some files are still incomplete on the server."
        echo "$incomplete" | sed -E 's#//[^/@]*@#//#g'
        return 1
    fi
}

case "$ACTION" in
    unlock)
        unlock
        ;;
    complete)
        complete "$3"
        ;;
    *)
        echo "Unknown action: $ACTION" >&2
        exit 1
        ;;
esac
