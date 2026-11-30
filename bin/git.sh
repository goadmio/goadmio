#!/bin/bash

echo "$(date +"[%b %d %H:%M:%S]#") $(basename "$0") $@" | sudo tee -a "/var/log/go/$(basename "$0").log" >/dev/null

EMAIL="info@goadmio.com"
USERNAME="goadmio"
REPO="goadmio"

# EMAIL="goadmio@gmail.com"
# USERNAME="go-admio"
# REPO="go-admio"

rm -rf /goadmio
mkdir -p /goadmio/home

cf /usr/local/goadmio /goadmio
rm -rf /goadmio/bin/*
cp /root/*.sh /goadmio/bin
find /goadmio -maxdepth 1 -type f -delete
rm -rf /goadmio/bin/encoder.sh
rm -rf /goadmio/bin/decoder.sh

cp /usr/local/goadmio/bin/README.md /goadmio/
cp /usr/local/goadmio/bin/LICENSE.md /goadmio/

cp /home/goadmio.com/www/user.png /goadmio/
cp /home/goadmio.com/www/admin.png /goadmio/

cd /goadmio
rm -rf cache
rm -rf includes
rm -rf db
rm -rf tmp
rm -rf backup  
rm -rf latest
rm -rf lock
rm -rf shell
rm -rf sqlite
rm -rf include  
rm -rf linux
rm -rf script
rm -rf template
rm -rf install
rm -rf vps

git config --global --add safe.directory /goadmio
git config --global user.name "$USERNAME"
git config --global user.email "$EMAIL"
git init
git add .
git status
git commit -m "Initial commit"
git branch -M main
git remote remove origin
git remote add origin https://github.com/${USERNAME}/${REPO}.git
# git push -u origin main
git push -f origin main

GH_TOKEN=ghp_your_token_here gh release create v13.5.0 \
--title "GoAdmio v13.5.0" \
--notes "Release 13.5.0" \
--latest \
--repo $USERNAME/$REPO




# 1- Log in to GitHub, click avatar → Settings → Developer settings → Personal access tokens → Tokens (classic).
# 2- Click Generate new token (classic).
# 3- Check the repo permission (complete read/write access to repositories).
# 4- Push Again and Use Token as Password


GH_TOKEN=ghp_your_token_here gh release create v13.4.0 \
--title "GoAdmio v13.4.0" \
--notes "Release 13.4.0" \
--latest \
--repo $USERNAME/$REPO

export GH_TOKEN=ghp_******
export USERNAME=$USERNAME
export REPO=$REPO

gh repo edit "$USERNAME/$REPO" --homepage "https://www.goadmio.com"

gh repo edit "$USERNAME/$REPO" \
  --description "GoAdmio - Free, open-source Linux web hosting control panel & cPanel alternative built with PHP & Bash. Manage Apache/Nginx, databases, SSL, firewalls, mail, domains, backups, monitoring & one-click apps from one simple dashboard. File Manager, DNS, FTP, Cron Jobs, PHP versions, user support & server automation included. Free. No license fees ever." \
  --homepage "https://your-project-site.com" \
  --add-topic control-panel \
  --add-topic cpanel \
  --add-topic cpanel-alternative \
  --add-topic cpanel-whm \
  --add-topic dedicated-server \
  --add-topic hosting \
  --add-topic hosting-control-plane \
  --add-topic hosting-panel \
  --add-topic linux-server \
  --add-topic linux-shell \
  --add-topic panel \
  --add-topic self-hosting \
  --add-topic server-manager \
  --add-topic vps \
  --add-topic vps-admin \
  --add-topic vps-backup \
  --add-topic vps-hosting \
  --add-topic vps-management \
  --add-topic vps-server \
  --add-topic web-hosting





#!/bin/bash
set -euo pipefail

# ============================================================
# goadmio deployment script
# Goal: Build a clean staging tree at /goadmio from /usr/local/goadmio
#       WITHOUT destroying the existing 13.0.0 history on GitHub.
#       Then commit and push as 13.2.0 while preserving 13.0.0.
#       NOTE: bin/ scripts from the LIVE 13.0.0 repo are downloaded
#             and kept, then /root/*.sh are added on top.
# ============================================================

echo ">>> [1/10] Cleaning workspace /goadmio"
rm -rf /goadmio
mkdir -p /goadmio/home

echo ">>> [2/10] Copying base tree from /usr/local/goadmio to /goadmio"
cp -a /usr/local/goadmio/. /goadmio/

echo ">>> [3/10] Downloading live 13.0.0 repo to extract its bin/ scripts"
TMP_CLONE=$(mktemp -d)
git clone --depth 1 https://github.com/goadmio/goadmio.git "$TMP_CLONE"

echo ">>> [4/10] Merging 13.0.0 bin/ scripts into /goadmio/bin (existing files kept)"
mkdir -p /goadmio/bin
if [ -d "$TMP_CLONE/bin" ]; then
    cp -an "$TMP_CLONE"/bin/. /goadmio/bin/ 2>/dev/null || true
fi

echo ">>> [7/10] Re-adding required docs"
cp /usr/local/goadmio/bin/README.md  /goadmio/
cp /usr/local/goadmio/bin/LICENSE.md /goadmio/

cp /home/goadmio.com/www/user.png /goadmio/
cp /home/goadmio.com/www/admin.png /goadmio/

echo ">>> [8/10] Removing unwanted directories + moving .git to preserve history"
cd /goadmio
for d in cache includes db tmp backup latest lock shell sqlite include linux script template install vps; do
    rm -rf "./$d"
done

# Reuse the clone's .git so 13.0.0 history is preserved
mv "$TMP_CLONE/.git" /goadmio/.git
rm -rf "$TMP_CLONE"

echo ">>> [9/10] Staging changes over the existing repo working tree"
git config --global --add safe.directory /goadmio
git config user.name  "goadmio"
git config user.email "info@goadmio.com"

git add -A
git status

echo ">>> [10/10] Commit + tag + push (no force)"
if git diff --cached --quiet; then
    echo "No changes to commit."
else
    git commit -m "Release 13.2.0"
fi

if git rev-parse "v13.2.0" >/dev/null 2>&1; then
    echo "Tag v13.2.0 already exists locally."
else
    git tag -a "v13.2.0" -m "Release 13.2.0"
fi

git branch -M main
git push origin main
git push origin "v13.2.0"

GH_TOKEN=ghp_your_token_here gh release create v13.2.0 \
  --title "GoAdmio v13.2.0" \
  --notes "Release 13.2.0" \
  --latest \
  --repo goadmio/goadmio


echo ">>> Done. Version 13.2.0 pushed; 13.0.0 history and bin/ scripts preserved."