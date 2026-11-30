#!/bin/bash

echo "$(date +"[%b %d %H:%M:%S]#") $(basename "$0") $@" | sudo tee -a "/var/log/go/$(basename "$0").log" >/dev/null

OS=$(</usr/local/goadmio/linux/os.db)
VERSION=$(</usr/local/goadmio/linux/version.db)
Hostname=$(</etc/hostname)
MySQLRootPassword=$(sudo grep -oP 'DBPass="\K[^"]+' /usr/local/goadmio/include/config/config.php)
TimeStamp=$(date +%s)

source /go/function

sudo /go/mkdir
sudo /go/sudoers

File="A132"
if sudo test ! -f "/usr/local/goadmio/db/upgrade/$File" ; then

    echo "$TimeStamp" | sudo tee "/usr/local/goadmio/db/upgrade/$File" >/dev/null

    if [[ ! "$@" = *"--install"* ]]; then

        A=0

        # ALTER Function
        ALTER "CREATE TABLE IF NOT EXISTS Site (SiteID INTEGER PRIMARY KEY,Domain TEXT UNIQUE,Username TEXT UNIQUE,Password TEXT NOT NULL DEFAULT '',Salt TEXT NOT NULL DEFAULT '',OTP TEXT NOT NULL DEFAULT '',DocumentRoot TEXT NOT NULL DEFAULT '',FullName TEXT NOT NULL DEFAULT '',Mobile TEXT NOT NULL DEFAULT '',Email TEXT NOT NULL DEFAULT '' COLLATE NOCASE,PackageID INTEGER DEFAULT '0',DiskSpace INTEGER DEFAULT '0',SpaceUsed INTEGER DEFAULT '0',Bandwidth INTEGER DEFAULT '0',BandwidthUsed INTEGER DEFAULT '0',Inode INTEGER DEFAULT '0',InodeUsed INTEGER DEFAULT '0',FTPNo INTEGER DEFAULT '0',EmailNo INTEGER DEFAULT '0',DatabaseNo INTEGER DEFAULT '0',SubDomainNo INTEGER DEFAULT '0',AliasNo INTEGER DEFAULT '0',AddonNo INTEGER DEFAULT '0',Shell INTEGER DEFAULT '0',JailedShell INTEGER DEFAULT '0',Hostname TEXT NOT NULL DEFAULT '',IP TEXT NOT NULL DEFAULT '',Timezone TEXT NOT NULL DEFAULT '',ZoneID TEXT NOT NULL DEFAULT '',Permission TEXT NOT NULL DEFAULT '755',Description TEXT NOT NULL DEFAULT '',PHPVersion TEXT NOT NULL DEFAULT '',OpenBasedir TEXT NOT NULL DEFAULT '',DisableFunctions TEXT NOT NULL DEFAULT 'exec,mail,passthru,pcntl_exec,popen,proc_close,proc_get_status,proc_open,proc_terminate,shell_exec,system',SMTPHost TEXT NOT NULL DEFAULT '',SMTPUser TEXT NOT NULL DEFAULT '',SMTPPass TEXT NOT NULL DEFAULT '',SMTPPort TEXT NOT NULL DEFAULT '587',SMTPActive INTEGER DEFAULT '1',SMTPStatus INTEGER DEFAULT '-1',RoundcubeSMTPHost TEXT NOT NULL DEFAULT 'localhost',RoundcubeSMTPPort TEXT NOT NULL DEFAULT '587',RoundcubeSMTPUser TEXT NOT NULL DEFAULT '',RoundcubeSMTPPass TEXT NOT NULL DEFAULT '',RoundcubeSMTPActive INTEGER DEFAULT '0',UnpublishCode TEXT NOT NULL DEFAULT '',SSLCertificate INTEGER DEFAULT '0',SSLRedirect INTEGER DEFAULT '1',Bot INTEGER DEFAULT '1',FPM INTEGER DEFAULT '1',Proxy INTEGER DEFAULT '1',MailSpaceUsed INTEGER DEFAULT '0',VisitorNo INTEGER DEFAULT '0',Trash INTEGER DEFAULT '0',Suspend INTEGER DEFAULT '0',Unpublish INTEGER DEFAULT '0',FTPStatus INTEGER DEFAULT '1',FTPUpload INTEGER DEFAULT '1',FTPDownload INTEGER DEFAULT '1',FTPDelete INTEGER DEFAULT '1',Backup INTEGER DEFAULT '1',BackupStamp INTEGER DEFAULT '0',Snapshot INTEGER DEFAULT '1',SnapshotStamp INTEGER DEFAULT '0',ExpiresOn date,DaysLeft INTEGER DEFAULT '0',DomainExpiresOn date,DomainDaysLeft INTEGER DEFAULT '0',SSLExpiresOn date,SSLDaysLeft INTEGER DEFAULT '0',MailTTL INTEGER DEFAULT '0',CacheTTL INTEGER DEFAULT '86400',CacheLength INTEGER DEFAULT '0',CacheExclude TEXT NOT NULL DEFAULT 'php',CacheActive INTEGER DEFAULT '0',BrowserCacheTTL INTEGER DEFAULT '86400',FMStamp INTEGER DEFAULT '0',UnderAttackStamp INTEGER DEFAULT '0',APIIgnore INTEGER DEFAULT '0',PostfwdIgnore INTEGER DEFAULT '0',PostfwdDomainLimit INTEGER DEFAULT '0',PostfwdUserLimit INTEGER DEFAULT '0',UserID INTEGER DEFAULT '0',Owner TEXT NOT NULL DEFAULT '',TimeStamp INTEGER DEFAULT '0')"

    fi

fi

File="B200"
if sudo test ! -f "/usr/local/goadmio/db/upgrade/$File" ; then

    echo "$TimeStamp" | sudo tee "/usr/local/goadmio/db/upgrade/$File" >/dev/null

    if [[ ! "$@" = *"--install"* ]]; then

            sudo curl -s https://rclone.org/install.sh | bash

    fi

fi

File="C105"
if sudo test ! -f "/usr/local/goadmio/db/upgrade/$File" ; then

    echo "$TimeStamp" | sudo tee "/usr/local/goadmio/db/upgrade/$File" >/dev/null

    if [[ ! "$@" = *"--install"* ]]; then

        C=1

    fi

fi

File="D029"
if sudo test ! -f "/usr/local/goadmio/db/upgrade/$File" ; then

    echo "$TimeStamp" | sudo tee "/usr/local/goadmio/db/upgrade/$File" >/dev/null

    if [[ ! "$@" = *"--install"* ]]; then

        D=1

        sudo /go/sqliterc

    fi

fi

File="E067"
if sudo test ! -f "/usr/local/goadmio/db/upgrade/$File" ; then

    echo "$TimeStamp" | sudo tee "/usr/local/goadmio/db/upgrade/$File" >/dev/null

    if [[ ! "$@" = *"--install"* ]]; then

        E=1
        sudo /go/vmail

    fi

fi

File="F102"
if sudo test ! -f "/usr/local/goadmio/db/upgrade/$File" ; then

    echo "$TimeStamp" | sudo tee "/usr/local/goadmio/db/upgrade/$File" >/dev/null

    if [[ ! "$@" = *"--install"* ]]; then

        F=1

        rm -rf /etc/opt/remi/*/php-fpm.d/gopanel.conf
        rm -rf /etc/php/*/fpm/pool.d/gopanel.conf
        rm -rf /etc/httpd/gopanel.conf
        rm -rf /etc/nginx/gopanel.conf
        rm -rf /etc/apache2/gopanel.conf


    fi

fi

File="G279"
if sudo test ! -f "/usr/local/goadmio/db/upgrade/$File" ; then

    echo "$TimeStamp" | sudo tee "/usr/local/goadmio/db/upgrade/$File" >/dev/null

    if [[ ! "$@" = *"--install"* ]]; then

        G=1

        sudo curl https://rclone.org/install.sh | bash

    fi

fi

File="H051"
if sudo test ! -f "/usr/local/goadmio/db/upgrade/$File" ; then

    echo "$TimeStamp" | sudo tee "/usr/local/goadmio/db/upgrade/$File" >/dev/null

    if [[ ! "$@" = *"--install"* ]]; then

        H=1

        sudo /go/conf
        sudo /go/config --force

    fi

fi

File="N010"
if sudo test ! -f "/usr/local/goadmio/db/upgrade/$File" ; then

    echo "$TimeStamp" | sudo tee "/usr/local/goadmio/db/upgrade/$File" >/dev/null

    if [[ ! "$@" = *"--install"* ]]; then

        N=1


    fi

fi

File="P049"
if sudo test ! -f "/usr/local/goadmio/db/upgrade/$File" ; then

    echo "$TimeStamp" | sudo tee "/usr/local/goadmio/db/upgrade/$File" >/dev/null

    if [[ ! "$@" = *"--install"* ]]; then

        if sudo test -d /usr/local/goadmio ; then

            rm -rf /var/log/gopanel
            /go/mkdir
            /go/adduser go 

        fi

    fi

fi

File="W036"
if sudo test ! -f "/usr/local/goadmio/db/upgrade/$File" ; then

    echo "$TimeStamp" | sudo tee "/usr/local/goadmio/db/upgrade/$File" >/dev/null

    if [[ ! "$@" = *"--install"* ]]; then

        W=1

        rm -rf /var/lib/sqlite/outbox.db

    fi

fi

File="Z057"
if sudo test ! -f "/usr/local/goadmio/db/upgrade/$File" ; then

    echo "$TimeStamp" | sudo tee "/usr/local/goadmio/db/upgrade/$File" >/dev/null

    if [[ ! "$@" = *"--install"* ]]; then

        Z=1
       
        if sudo test -d "/var/gopanel" ; then

            rsync -av --ignore-existing /var/gopanel/ /var/go/

        fi

    fi

fi