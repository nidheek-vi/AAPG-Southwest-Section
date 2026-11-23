#!/usr/bin/env bash
# Pull ONLY wp-content/themes from Hostinger into the local project.
# Usage: scripts/pull-from-hostinger.sh [--dry-run]
# Override the remote path:  REMOTE_PATH=domains/example.com/public_html scripts/pull-from-hostinger.sh
set -euo pipefail
cd "$(dirname "$0")/.."

SSH_HOST="${SSH_HOST:-u161869306@46.202.180.25}"
SSH_PORT="${SSH_PORT:-65002}"
REMOTE_PATH="${REMOTE_PATH:-domains/CHANGE-ME.com/public_html}"   # relative to the SSH home dir

if [[ "$REMOTE_PATH" == *CHANGE-ME* ]]; then
  echo "Set REMOTE_PATH first. Find it with: ssh -p $SSH_PORT $SSH_HOST 'ls domains'" >&2
  exit 1
fi

DRY=""; [[ "${1:-}" == "--dry-run" ]] && DRY="--dry-run"

rsync -avz --progress $DRY \
  -e "ssh -p $SSH_PORT" --exclude node_modules --exclude "*.log" \
  "$SSH_HOST:$REMOTE_PATH/wp-content/themes/" ./wp-content/themes/
