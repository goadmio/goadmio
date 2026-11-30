<?php

	if ($_SESSION['SessionType']=="Root")
	{
		$PHPVersion=phpversion();
	}
	
	if (stristr($_SESSION['SessionDomain'],"."))
	{
		$Result=SQL("select * from Site where Domain=?", [$_SESSION['SessionDomain']]);
		foreach ($Result as $Row)
		{	
			$ExpiresOn = date("D j M Y", strtotime($Row['ExpiresOn']));
			$DomainExpiresOn = date("D j M Y", strtotime($Row['DomainExpiresOn']));

			$AddonNo=$Row['AddonNo'];
			if ($AddonNo<0) {$AddonNo=0;}

			$AliasNo=$Row['AliasNo'];
			if ($AliasNo<0) {$AliasNo=0;}

			$SubDomainNo=$Row['SubDomainNo'];

			$EmailNo=$Row['EmailNo'];
			$FTPNo=$Row['FTPNo'];
			$DatabaseNo=$Row['DatabaseNo'];
			$PHPVersion=$Row['PHPVersion'];

			$SpaceUsed=FormatSize($Row['SpaceUsed']);
			$MailSpaceUsed=FormatSize($Row['MailSpaceUsed']);
			
			if ($Row['DiskSpace']==0) 
			{
			$DiskSpace="Unlimited";
			
			$DiskSpacePercent=1;
			}
			else
			{
			$DiskSpace=FormatSize($Row['DiskSpace']);
			
			$DiskSpacePercent=floor($Row['SpaceUsed']*100/$Row['DiskSpace']); 
			}
			
				
			$BandwidthUsed=FormatSize($Row['BandwidthUsed']);
			
			if ($Row['Bandwidth']==0) 
			{
			$Bandwidth="Unlimited";
			
			$BandwidthPercent=1;
			}
			else
			{
			$Bandwidth=FormatSize($Row['Bandwidth']);
			
			$BandwidthPercent=floor($Row['BandwidthUsed']*100/$Row['Bandwidth']); ;
			}

			$InodeUsed=$Row['InodeUsed'];
			
			if ($Row['Inode']==0) 
			{
			$Inode="Unlimited";
			
			$InodePercent=1;
			}
			else
			{
			$Inode=$Row['Inode'];
			
			$InodePercent=floor($Row['InodeUsed']*100/$Row['Inode']); ;
			}
			
		}
	}
		
	$Emails=RowCount("select * from Mail where Domain='{$_SESSION['SessionDomain']}'");
	$Emails=intval($Emails);
	$Addons=RowCount("select * from Site where Domain='{$_SESSION['SessionDomain']}'  and Owner!=''");
	$Addons=intval($Addons);
	$SubDomaons=RowCount("select * from Subdomain where Domain='{$_SESSION['SessionDomain']}'");
	$SubDomaons=intval($SubDomaons);
	$Aliases=RowCount("select * from Alias where Domain='{$_SESSION['SessionDomain']}'");
	$Aliases=intval($Aliases);
	$FTPs=RowCount("select * from Ftp where Domain='{$_SESSION['SessionDomain']}'");
	$FTPs=intval($FTPs);
	$Databases=RowCount("select * from Mysql where Domain='{$_SESSION['SessionDomain']}'");
	$Databases=intval($Databases);

    $Result = SQL("select sum(Size) as MySQLSize from Mysql where Domain=?", [$_SESSION['SessionDomain']]);
	foreach ($Result as $Row)
    {	
		$MySQLSize=FormatSize($Row['MySQLSize']);
	}

	$ServerInfo=SSH ("/usr/bin/sudo /go/serverinfo",$_SESSION['SessionSSHUsername'],$_SESSION['SessionSSHPassword'],60);
	$ServerInfoArray=explode("|",$ServerInfo);
	$ServerDiskSpace=$ServerInfoArray[0];
	$ServerDiskUsed=$ServerInfoArray[1];
	$ServerDiskPercent=$ServerInfoArray[2];
	$Memory=$ServerInfoArray[3];
	$MemoryUsed=$ServerInfoArray[4];
	$MemoryPercent=$ServerInfoArray[5];
	$Swap=$ServerInfoArray[6];
	$Swappiness=$ServerInfoArray[7];
	$Cores=$ServerInfoArray[8];
	$Threads=$ServerInfoArray[9];
	$CoresUsed=$ServerInfoArray[10];
	$CoresPercent=$ServerInfoArray[11];
	$IPv4=$ServerInfoArray[12];
	$IPv6=$ServerInfoArray[13];
	$Hostname=$ServerInfoArray[14];
	$OS=trim($ServerInfoArray[15]);
	$OSVersion=trim($ServerInfoArray[16]);
	$WS=trim($ServerInfoArray[17]);
	$WSVersion=trim($ServerInfoArray[18]);
	$Machine=trim($ServerInfoArray[19]);
	$MariaDBVersion=$ServerInfoArray[20];
	$PostgreSQLVersion=$ServerInfoArray[21];
	$SQLiteVersion=$ServerInfoArray[22];
	$Architecture=$ServerInfoArray[23];
	$KernelVersion=trim($ServerInfoArray[24]);
	$Processor=trim($ServerInfoArray[25]);
	$StorageType=trim($ServerInfoArray[26]);
	$RAMType=trim($ServerInfoArray[27]);
	
	if (strlen($Hostname)>30)
	{
	$Hostname=substr($Hostname,0,27)."...";
	}
	
echo "
<div style='overflow-y: auto; overflow-x: hidden; height: 100%; max-height: calc(100vh - 60px);'>

	<div class='DivView'>

		<div class='ViewTitle'>
		{$LNG['GeneralInformation']}
		</div>
		
		<div class='ViewA'>
		{$LNG['CurrentUser']}
		<span class='ViewB'>{$_SESSION['SessionUsername']}</span>
		</div>
		
		";
		
		if ($_SESSION['SessionType']=="Website" and $_SESSION['SessionUsername']!="root")
		{

			echo "
			<div class='ViewA'>
			{$LNG['PrimaryDomain']}
			<span class='ViewB'>{$_SESSION['SessionDomain']}</span>
			</div>

			<div class='ViewA'>
			{$LNG['HomeDirectory']}
			<span class='ViewB'>/home/{$_SESSION['SessionDomain']}</span>
			</div>
			

			<div class='ViewA'>
			{$LNG['HostingExpiresOn']}
			<span class='ViewB'>$ExpiresOn</span>
			</div>

			";
			
			if (!stristr($DomainExpiresOn,"1970"))
			{
			echo "
			<div class='ViewA'>
			{$LNG['DomainExpiresOn']}
			<span class='ViewB'>$DomainExpiresOn</span>
			</div>
			";
			}
			
			
			echo "
			<div class='ViewA'>
			{$LNG['shared_ip_address']}
			<span class='ViewB'>$IPv4</span>
			</div>
			";

			if ($StorageType!="")
			{
			echo "
			<div class='ViewA'>
			{$LNG['StorageType']}
			<span class='ViewB'>$StorageType</span>
			</div>
			";
			}

			echo "
			<div class='ViewA'>
			{$LNG['DiskUsage']}
			<span class='ViewB'>$SpaceUsed / $DiskSpace</span>
			</div>

			<div class='ViewA'>
			{$LNG['Bandwidth']}
			<span class='ViewB'>$BandwidthUsed / $Bandwidth</span>
			</div>
			";

			if ($InodeUsed!=0)
			{
			echo "
			<div class='ViewA'>
			{$LNG['Inode']}
			<span class='ViewB'>$InodeUsed / $Inode Files</span>
			</div>
			";
			}


			echo "
			<div class='ViewA'>
			{$LNG['EmailDiskUsage']}
			<span class='ViewB'>$MailSpaceUsed</span>
			</div>	


			<div class='ViewA'>
			{$LNG['DatabaseDiskUsage']}
			<span class='ViewB'>$MySQLSize</span>
			</div>	

			<div class='ViewA'>
			{$LNG['AddonDomains']}
			<span class='ViewB'>$Addons / $AddonNo</span>
			</div>
			
			<div class='ViewA'>
			{$LNG['Subdomains']}
			<span class='ViewB'>$SubDomaons / $SubDomainNo</span>
			</div>

			<div class='ViewA'>
			{$LNG['AliasDomains']}
			<span class='ViewB'>$Aliases / $AliasNo</span>
			</div>
			
			<div class='ViewA'>
			{$LNG['FTPAccounts']}
			<span class='ViewB'>$FTPs / $FTPNo</span>
			</div>

			<div class='ViewA'>
			{$LNG['EmailAccounts']}
			<span class='ViewB'>$Emails / $EmailNo</span>
			</div>
			
			<div class='ViewA'>
			{$LNG['MariaDBDatabases']}
			<span class='ViewB'>$Databases / $DatabaseNo</span>
			</div>
			";
		}
		
		echo "
		
			<div class='ViewA'>
			{$LNG['PHPVersion']}
			<span class='ViewB'>$PHPVersion</span>
			</div>	
		
		<div class='ViewTitle'>{$LNG['ServerInformation']}</div>

		";
		
		if ($Virtualization!="")
		{
		echo "
		<div class='ViewA'>
		{$LNG['Virtualization']}
		<span class='ViewB'>$Virtualization</span>
		</div>
		";
		}
		
		
		if ($Hostname!="")
		{
		echo "
		<div class='ViewA' title='$HostnameTitle'>
		{$LNG['Hostname']}
		<span class='ViewB'>$Hostname</span>
		</div>	
		";
		}
		
		echo "
		<div class='ViewA'>
		{$LNG['WebServer']}
		<span class='ViewB'>$WS</span>
		</div>	

		";
		
		if ($WS=="Apache")
		{
		echo "
		<div class='ViewA'>
		{$LNG['ApacheVersion']}
		<span class='ViewB'>$WSVersion</span>
		</div>
		";
		}

		if ($WS=="NGINX")
		{
			if ($WSVersion!="")
			{
			echo "
			<div class='ViewA'>
			{$LNG['NGINXVersion']}
			<span class='ViewB'>$WSVersion</span>
			</div>
			";
			}
		}
		
		echo "
		<div class='ViewA'>
		{$LNG['MariaDBVersion']}
		<span class='ViewB'>$MariaDBVersion</span>
		</div>	
		";

		if ($PostgreSQLVersion!="")
		{
		echo "
		<div class='ViewA'>
		{$LNG['PostgreSQLVersion']}
		<span class='ViewB'>$PostgreSQLVersion</span>
		</div>	
		";
		}
		
		echo "
		<div class='ViewA'>
		{$LNG['SQLiteVersion']}
		<span class='ViewB'>$SQLiteVersion</span>
		</div>	
		
		
		
		<div class='ViewA'>
		{$LNG['OperatingSystem']}
		<span class='ViewB'>$OS $OSVersion</span>
		</div>	
		";

		if (in_array($_SESSION['SessionSSHUsername'], ['root', 'admin', 'go', $SSHUsername], true))
		{
		echo "
		<div class='ViewA'>
		{$LNG['DiskUsage']}
		<span class='ViewB'>{$ServerDiskUsed} / {$ServerDiskSpace}</span>
		</div>	
		";
		}

		echo "
		<div class='ViewA'>
		{$LNG['ServerLoad']}
		<span class='ViewB'>$CoresUsed</span>
		</div>
		
		<div class='ViewA'>
		{$LNG['MemoryUsed']}
		<span class='ViewB'>{$MemoryPercent}%</span>
		</div>

		<div class='ViewA'>
		{$LNG['Processor']}
		<span class='ViewB'>$Processor</span>
		</div>

		";

		echo "
		<div class='ViewA'>
		{$LNG['Architecture']}
		<span class='ViewB'>$Architecture</span>
		</div>	
		
		<div class='ViewA'>
		{$LNG['KernelVersion']}
		<span class='ViewB'>$KernelVersion</span>
		</div>	

		
	</div>	

</div>	
";
	

?>