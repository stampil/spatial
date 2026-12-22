#!/bin/bash
# The hosting can keep an empty or unreadable file after a transfer that looked fine: a wrong size is sent again, a
# wrong permission is set again.
# Uses SITE_URL (ftp://host), HOSTING_USER and LFTP_PASSWORD from the environment.
set -euo pipefail
LOCAL_DIR=$1
SERVER_DIR=$2
ATTEMPTS=3
SETTINGS="set ftp:ssl-allow no; set net:timeout 30; set net:max-retries 3; set cmd:fail-exit yes"
# A listing never shows the hidden files, so .htaccess would always look missing.
MIRROR="mirror --reverse --ignore-time --exclude-glob .htaccess"

run_lftp() {
    lftp --env-password --user "$HOSTING_USER" "$SITE_URL" -e "$SETTINGS; $1; bye"
}

for ((attempt = 1; attempt <= ATTEMPTS; attempt++)); do
    incomplete=$(run_lftp "$MIRROR --dry-run $LOCAL_DIR $SERVER_DIR")
    if [ -z "$incomplete" ]; then
        echo "Every file is complete on the server."
        exit 0
    fi
    echo "Attempt $attempt, sent again:"
    run_lftp "$MIRROR --verbose $LOCAL_DIR $SERVER_DIR"
done

incomplete=$(run_lftp "$MIRROR --dry-run $LOCAL_DIR $SERVER_DIR")
if [ -n "$incomplete" ]; then
    echo "::error::Some files are still incomplete on the server."
    echo "$incomplete" | sed -E 's#//[^/@]*@#//#g'
    exit 1
fi
