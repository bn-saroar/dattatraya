<?php
$servername = "localhost";
$username = "root";
$password = "";
$db = "japfins_db";

$con = mysqli_connect($servername, $username, $password, $db);

if (!$con) {
	echo "Not Connected";
}

