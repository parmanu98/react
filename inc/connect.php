<?php
$hostname = 'localhost:3308';
$dbname = 'admin_panel';
$username = 'root';
$password = '';

$conn = new mysqli($hostname,$username,$password,$dbname);

if ($conn->connect_errno) {
	echo "Failed to connect to MySQL: " . $conn->connect_error;
	exit();
} else {
	// echo "connected.";
}
