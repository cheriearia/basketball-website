<html>
<link rel = "stylesheet" href = "home.css">
<body>


<br> </br>
Thank you for Signing up!

<div class = "home">
	<h1> Junior Stangs Basketball </h1>
	<p> The Future of Mustang Basketball...... <p>
	
</div>

<div class = "navbar">
	<nav>
		<h1 class = "logo">  </h1>
		<ul>
			<li> <a href = "home.html "> Home </a> </li>
			<li> <a href = "roster.html "> Roster </a> </li>
			<li> <a href = "schedule.html "> Schedule </a> </li>
			<li> <a href = "standings.html "> Standings </a> </li>
			<li> <a href = "coaches.html"> Coaches </a> </li>
			<li> <a href = "news.html"> News </a> </li>
			<li> <a href = "statistics.html"> Statistics </a> </li>
			<li> <a href = ""> Login/Register </a> </li>
		</ul>
		<img id = "teamlogo" src = "Stang.png " alt = "Team logo">
		</nav>





<?php
$host = "localhost";
$username = "root";
$pwd = "";
$databs = "webdatabase";

$con = mysqli_connect($host, $username, $pwd, $databs);

if (mysqli_connect_error()) {
	echo 'no database connection';
}
else {
	echo 'database connection sucessful';
}

$Test1 = $_POST["grade"];
$Test2 = $_POST["fname"];
$Test3 = $_POST["lname"];


$qry = "insert into table1 values ('$Test1' , '$Test2' , '$Test3')";
mysqli_query($con,$qry);

echo "<br>";
echo ' A row is entered into database successfully';


?>

</body>
</html>
