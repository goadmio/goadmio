<?php
include "nav.php";
$Buttons="";
include "title.php";

if ($_SESSION['SessionType']!="Root")
{
	echo $LNG['NotAllowedAccessPage'];
	exit;
}

$Password=ValidatePassword($_REQUEST['Password']);

if ($Password!="")
{

	if ($DemoPassword!="")
	{
	echo Error($LNG['ThisFunctionalityNotAvailableDemoMode']);
	exit;
	}

	include "access.php";
	
	$Error=SSH ("/usr/bin/sudo /go/root '$Password'",$_SESSION['SessionSSHUsername'],$_SESSION['SessionSSHPassword']);
	echo Error($Error);

	if ($_SESSION['SessionUsername']=="root" or $_SESSION['SessionSSHUsername']=="root")
	{
		$_SESSION['SessionPassword']=$Password;
		$_SESSION['SessionSSHPassword']=$Password;
		SQL("UPDATE User SET Username='root',Password=? where UserID=1", [md5($Password)]);

	}

	echo Error("<a href=\"javascript:Load('$CurrentFileName')\"><img src='theme/{$_SESSION['SessionTheme']}/image/back.svg' height=24 style='padding-right:8px;vertical-align:middle'>{$LNG['GoBack']}</a>");
	

	
	exit;
}


	$Content=DesignCode($Content,"ROOT Content");
	echo $Content;


?>
