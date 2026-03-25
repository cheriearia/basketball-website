<?php session_start(); 

$host = "localhost";
$username = "root";
$pwd = "";
$databs = "bsktblogin";

$con = mysqli_connect($host, $username, $pwd, $databs);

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
$loginpass = $_POST['passWord'];

if ($stmt = $con->prepare('SELECT * FROM userdata WHERE Username = ?')) {
    $stmt->bind_param('s', $loginuser);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($usersname, $passwords, $firstnames, $lastnames, $birthdates);
        $stmt->fetch();
        if ($loginpass === $passwords) {
            session_regenerate_id();
		    $_SESSION['loggedin'] = TRUE;
		    $_SESSION['name'] = $loginuser;
            echo 'Welcome back, ' . htmlspecialchars($_SESSION['name'], ENT_QUOTES) . '!';
            header("Refresh: 5; url=../main/home.html");
	    } else {
            echo '<script language="javascript">alert("Incorrect username and/or password!");</script>';
	    } 
} else {
	echo '<script language="javascript">alert("Incorrect username and/or password!");</script>';
}

    $stmt->close();
}