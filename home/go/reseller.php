<?php
include "navigator.php";

if ($_SESSION['SessionType']!="Root")
{
	echo "<div class=NavigatorInfo><img src='theme/{$_SESSION['SessionTheme']}/image/info.svg' height=24 style='vertical-align:middle;padding-$OAlign:8px'>{$LNG['FeatureDisabledByAdmin']}</div>";
	exit;
}

$Buttons="";
include "title.php";

$Edit=$_REQUEST['Edit'];

$UserID=intval($_REQUEST['UserID']);
$Username=ValidateUsername($_REQUEST['Username']);
$Password=ValidatePassword($_REQUEST['Password']);
$Email=ValidateEmail($_REQUEST['Email']);
$ResellerDiskSpace=intval($_REQUEST['ResellerDiskSpace']);
$ResellerAccounts=intval($_REQUEST['ResellerAccounts']);


If ($Username=="root" or $Username=="admin" or $Username=="go")
{
	echo Error("Invalid Username $Username");
	exit;
}


If ($Delete==1 and $Step==1)
{
	echo Error("Delete Reseller \"{$Username}\"? <a href=\"javascript:Load('$CurrentFileName?Delete=1&UserID=$UserID&Username=$Username&Step=2')\" class=Action>{$LNG['Yes']}</a> <a href=\"javascript:Load('$CurrentFileName')\" class=Action>No</a>");
	exit;
}

if ($Delete==1 and $Step==2)
{

	$DomainNo=0;
	$Result = SQL("select * from Site where UserID=?", [$UserID]);
	foreach ($Result as $Row)
	{
		$DomainNo++;
		$Domains.="\r\n{$Row['Domain']}";
	}

	if ($DomainNo==0)
	{

		$Result = SQL("DELETE from User where UserID!=1 and UserID=? and (CreatedBy='1' or CreatedBy=?)", [$UserID, $_SESSION['SessionUserID']]);
		If ($Result)
		{
			echo Error("Reseller $Username has been deleted.");
		}
	}
	else
	{
		echo Error("Sorry can not remove reseller $Username. There are $DomainNo domain(s) under this reseller:$Domains");
	}
}
elseif ($Username!="" and $Email!="")
{
	if ($Edit==1)
	{
	
		$Result = SQL("UPDATE User SET Username=?,Email=?,ResellerDiskSpace=?,ResellerAccounts=? where UserID!=1 and UserID=? and (CreatedBy='1' or CreatedBy=?)", [$Username, $Email, $ResellerDiskSpace, $ResellerAccounts, $UserID, $_SESSION['SessionUserID']]);
		If ($Result)
		{
		
			include "include/remain.php";
			// IF over accounts afetr update
			if ($RemainAccounts<0 and $_SESSION['SessionUserID']!=1)
			{
				SQL ("UPDATE User SET ResellerAccounts=ResellerAccounts+$RemainAccounts where UserID!=1 and UserID='$UserID' and (CreatedBy='1' or CreatedBy='{$_SESSION['SessionUserID']}')");
			}
		
			if (trim($Password!=""))
			{
				$Password=md5($Password);
				SQL("UPDATE User SET Password=? where UserID!=1 and UserID=? and (CreatedBy='1' or CreatedBy=?)", [$Password, $UserID, $_SESSION['SessionUserID']]);
			}
		
			echo Error("Reseller $Username updated successfully.");
		}

		$Edit="";
	}
	else
	{
		include "include/remain.php";
		if ($ResellerAccounts>$RemainAccounts and $_SESSION['SessionUserID']!=1)
		{
		$KeepData=1;
		echo Error("You only have $RemainAccounts account(s) left.");
		}
		else
		{
			$Password=md5($Password);
			$TimeStamp=time();	

			$Result = SQL("select * from User where Username=?", [$Username]);
			foreach ($Result as $Row)
			{
				echo Error("The reseller username $Username already exists.");
				exit;
			}

			$Result = SQL("select * from User where Email=?", [$Email]);
			foreach ($Result as $Row)
			{
				echo Error("The reseller email $Email is already used by another reseller account.");
				exit;
			}

			$UserID=SQL("INSERT INTO User (Username,Password,Email,ResellerDiskSpace,ResellerAccounts,CreatedBy,TimeStamp) VALUES (?,?,?,?,?,?,?)", [$Username,$Password,$Email,$ResellerDiskSpace,$ResellerAccounts,$_SESSION['SessionUserID'],$TimeStamp]);
			If ($UserID>=1)
			{
				echo Error("Reseller $Username created successfully");
			}
		}
	}
	
}

	if ($KeepData!=1)
	{
	$Username="";
	$Password="";
	$Email="";
	$ResellerDiskSpace="";
	$ResellerAccounts="";
	}
	
	if ($Edit==1)
	{
		$Result = SQL("select * from User where UserID=?", [(int) $UserID]);
		foreach ($Result as $Row)
		{
		
			$UserID=$Row['UserID'];
			$Username=$Row['Username'];
			$Email=$Row['Email'];
			$ResellerDiskSpace=$Row['ResellerDiskSpace'];
			$ResellerAccounts=$Row['ResellerAccounts'];

		}
	}

	echo "
	
	<form name=\"Form\" method=\"POST\" onsubmit=\"return Submit('$CurrentFileName');\" autocomplete=\"off\" action=\"$CurrentFileName\">
	<input type=hidden name=Edit value='$Edit'>
	<input type=hidden name=UserID value='$UserID'>

	<div class='TitleB {$Dir}TitleB'>
	{$LNG['ResellerManager']}
	</div>
	
	<div class='DivInput {$Dir}DivInput'>{$LNG['Username']}<br>
	<input type='text' name='Username' value='$Username' maxlength=100 class=InputText>
	</div>

	<div class='DivInput {$Dir}DivInput'>{$LNG['Password']}
	<br>
	<input type='text' name='Password' value='$Password' maxlength=100 class=InputText>
	</div>

	<div class='DivInput {$Dir}DivInput'>{$LNG['Email']}<br>
	<input type='email' name='Email' value='$Email' maxlength=100 class='InputText' required>
	</div>

	<div class='DivInput {$Dir}DivInput'>{$LNG['ResellerDiskSpace']}<br>
	<input type='text' name='ResellerDiskSpace' value='$ResellerDiskSpace' maxlength=100 class=InputText>
	</div>
	
	<div class='DivInput {$Dir}DivInput'>{$LNG['AccountCreationLimits']}<br>
	<input type='text' name='ResellerAccounts' value='$ResellerAccounts' maxlength=100 class=InputText>
	</div>
	";

	echo "
	<div id=DivSubmit class=DivSubmit>
	";
	
	
	if ($Edit==1)
	{
		Echo "<input type=submit value='{$LNG['SaveChanges']}' Class=InputButton>";
	}
	else
	{
		Echo "<input type=submit value='{$LNG['Create']}' Class=InputButton>";
	}

	Echo "
	
	</div>
	
</form>
";


	if($Edit!=1)
	{
	
		include "search.php";

		Echo "
		<div class=DivXTable>
		<table cellPadding='8' cellSpacing='0' width='100%' class='Table'>

		<THEAD>
		
		<tr>

		<th align='$DAlign' width='40%' height=40>
		<a href=\"javascript:Load('$CurrentFileName?&OrderBy=Username')\">{$LNG['Username']}</a>
		</th>
		
		<th align='$DAlign' width='30%'>
		<a href=\"javascript:Load('$CurrentFileName?&OrderBy=ResellerAccounts')\">{$LNG['ResellerAccounts']}</a>
		</th>

		<th width='30%'>
		
		</span>
		</th>

		</tr>
		
		</THEAD>

		";
			
		$Table="User";$Field="UserID!=1";
		$DefaultOrderBy="Username";
		$DefaultDirection="ASC";
		include "include/sql.php";
		
		$X=0;
		$Result = SQL($SQL);
		foreach ($Result as $Row)
		{
			
			$UserID=$Row['UserID'];
			$Email=$Row['Email'];
		
			if ($X==0)
			{
			echo "<TBODY>";
			}

			if ($X%2==0)
			{
			$TDColor="Td";
			}
			else
			{
			$TDColor="TdB";
			}
			
			$CreatedDate=date("D j M Y g:i a", $Row['TimeStamp']);

			Echo "
			<tr name=R$i id=R$i divid=Find find='{$Row['Email']}' class='$TDColor'>

			<TD>{$Row['Username']}</TD>

			<TD>{$Row['ResellerAccounts']}</TD>
			
			<TD align='$OAlign'>
			
			<a href=\"javascript:Load('$CurrentFileName?Edit=1&UserID={$Row['UserID']}&Username={$Row['Username']}')\" class=Action>{$LNG['Edit']}</a>&nbsp;
			<a href=\"javascript:Load('$CurrentFileName?Delete=1&Step=1&UserID={$Row['UserID']}&Username={$Row['Username']}')\" class=Action>{$LNG['Delete']}</a>&nbsp;

			</TD>
			";
			
		$X++;
		}
		

		if ($X!=0)
		{
		echo "</TBODY>";
		}

		echo "
		<TFOOT>

		<tr>

		<th align='$DAlign' colspan=2>
		Showing $X of $RowsNo records.
		</th>
		
		<th align='$OAlign' colspan=2>
		";
				
		include "pages.php";

		echo "
		</th>

		</tr>

		</TFOOT>

		</TABLE>
		</div>
		</form>
		";
		
		
		
	}

	
?>