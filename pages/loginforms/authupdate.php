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

$loginuser = $_POST['userName'];
$loginpwd = $_POST['passWord'];
$usersfirst = $_POST['firstName'];
$userslast = $_POST['lastName'];
$usersbirth = $_POST['birthDate'];

$qry = "UPDATE userdata SET Username='$loginuser', Passwordd='$loginpwd', Firstname='$usersfirst', Lastname='$userslast', Birthdate='$usersbirth' WHERE Username='$loginuser'";
$result = mysqli_query($con, $qry);
echo '<script language="javascript">alert("Successfully Updated Information");</script>';
header("Refresh: 5; ../main/home.html");