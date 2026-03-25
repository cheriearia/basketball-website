<?php

$host = "localhost";
$username = "root";
$pwd = "";
$databs = "bsktblogin";

$con = mysqli_connect ($host, $username, $pwd, $databs);

if (mysqli_connect_error())
	{
        echo '<script language="javascript">alert("Connection Error");</script>';
	} else {
        echo '<script language="javascript">alert("Database connection successful");</script>';
	}

if ( !isset($_POST['userName'], $_POST['passWord']) ) {
	exit('Please fill both the username and password fields!');
	} 

$loginuser = $_POST['userName'];
$loginpwd = $_POST['passWord'];
$usersfirst = $_POST['firstName'];
$userslast = $_POST['lastName'];
$usersbirth = $_POST['birthDate'];

if ($stmt = $con->prepare('SELECT Username FROM userdata WHERE Username = ?')) {
    $stmt->bind_param('s', $loginuser);
    $stmt->execute();
    $stmt->store_result();

	if ($stmt->num_rows >= 1) {
		exit('Username already in use!');
	} else {
$qry = "insert into bsktblogin.userdata values ('$loginuser', '$loginpwd', '$usersfirst', '$userslast', '$usersbirth')";
mysqli_query($con,$qry);
echo '<script language="javascript">alert("Sucessfully Registered");</script>';
header("Refresh: 5; ../index.html");
	}
}