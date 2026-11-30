#!/bin/bash

# help

echo "$(date +"[%b %d %H:%M:%S]#") $(basename "$0") $@" | sudo tee -a "/var/log/go/$(basename "$0").log" >/dev/null

sudo /go/config --force

sudo /go/connect

sudo /go/conf

sudo /go/vmail
