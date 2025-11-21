<?php
if(session_status()!=PHP_SESSION_ACTIVE){
  session_start();
}

    // Check connection
	/*
	if (!$conn) {
    echo "Error: Unable to connect to MySQL." . PHP_EOL;
    echo "Debugging errno: " . mysqli_connect_errno() . PHP_EOL;
    echo "Debugging error: " . mysqli_connect_error() . PHP_EOL;
    exit;
}
*/

session_destroy();
header('Location: /');
?>