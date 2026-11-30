#!/bin/bash
set -euo pipefail

# --- config ---
OWNER="go-admio"          # <-- verify this
REPO="go-admio"           # <-- verify this
SOURCE_DIR="/md"         # relative or absolute, must exist
COMMIT_EMAIL="goadmio@gmail.com"
COMMIT_NAME="go-admio"

# Token must come from the environment, NOT hardcoded.
: "${GH_TOKEN:?GH_TOKEN must be set}"
export GH_TOKEN

TMP_DIR="$(mktemp -d)"
cleanup() { rm -rf "$TMP_DIR"; }
trap cleanup EXIT

# --- preflight ---
if ! compgen -G "$SOURCE_DIR"/*.md > /dev/null; then
  echo "ERROR: no .md files found in $SOURCE_DIR" >&2
  exit 1
fi

# --- clone wiki ---
if ! gh repo clone "${OWNER}/${REPO}.wiki" "$TMP_DIR" 2>/dev/null; then
  echo "ERROR: could not clone ${OWNER}/${REPO}.wiki" >&2
  echo "       Create at least one Wiki page on GitHub first." >&2
  exit 1
fi

cd "$TMP_DIR"

# --- copy ---
cp "$SOURCE_DIR"/*.md .

# --- commit ---
git config user.email "$COMMIT_EMAIL"
git config user.name  "$COMMIT_NAME"

git add -A
if git diff --cached --quiet; then
  echo "No changes"
  exit 0
fi

git commit -m "docs: sync all markdown to wiki"

# --- push with explicit token auth ---
git push "https://x-access-token:${GH_TOKEN}@github.com/${OWNER}/${REPO}.wiki.git" HEAD