<?php
$Host = 'localhost';
$Username = 'root';
$Password = '';
$DBName = 'datawarehouse';

$Connection = mysqli_connect ($Host, $Username, $Password, $DBName);









function login($Email_Address,$Password){
	
	
	$Host = 'localhost';
$Username = 'root';
$Password = '';
$DBName = 'datawarehouse';

$Connection = mysqli_connect ($Host, $Username, $Password, $DBName);



$Email_Address = $_POST['Email_Address'];
$Password = $_POST['Password'];




$query = mysqli_query($Connection,"SELECT * FROM users WHERE Email_Address='$Email_Address' AND Password='$Password'"); 
		

if (mysqli_num_rows($query)>0)
{
$row=mysqli_fetch_array($query);
$U_ID=$row['ID'];
$_SESSION['U_Log'] = $U_ID;



	echo '<script language="JavaScript">
            document.location="index2.php";
          </script>';


}
else
{
	
	
	echo "<script language='JavaScript'>
			  alert ('Sorry ! Check Your Access Information !');
      </script>";


}

	
}





















?>