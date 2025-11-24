<?php
try {
	session_start();
	$conn = new PDO("mysql:host=localhost;dbname=stock-management", "root", "");
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
	echo "Something Went Wrong" . $e->getMessage();
}

?>
