<?php
if(session_status()!=PHP_SESSION_ACTIVE){
session_start();
}
/* Database connection start */
	$servername = "serwer1943465.home.pl";
    $username = "31622916_lekarze";
    $password = "";
    $dbname = "31622916_lekarze";

    // Check connection
$conn = mysqli_connect($servername, $username, $password, $dbname) or die("Connection failed: " . mysqli_connect_error());
if (mysqli_connect_errno()) {
    printf("Connect failed: %s\n", mysqli_connect_error());
    exit();
}
$lekarz = $_SESSION['id'];
$sqlEvents = "SELECT id, title, start_date, end_date FROM events where 
(owner ='$lekarz' or owner2='$lekarz' or owner3 ='$lekarz' or owner4 ='$lekarz' or owner5 ='$lekarz' or owner6 ='$lekarz')";
#$sqlEvents = "SELECT id, title, start_date, end_date FROM events";
$resultset = mysqli_query($conn, $sqlEvents) or die("database error:". mysqli_error($conn));
$calendar = array();
while( $rows = mysqli_fetch_assoc($resultset) ) {	
	// convert  date to milliseconds
	$start = strtotime($rows['start_date']) * 1000;
	$end = strtotime($rows['end_date']) * 1000;	
	$calendar[] = array(
        'id' =>$rows['id'],
        'title' => $rows['title'],
        'url' => "#",
		"class" => 'event-important',
        'start' => "$start",
        'end' => "$end"
    );
}
$calendarData = array(
	"success" => 1,	
    "result"=>$calendar);
echo json_encode($calendarData);
exit;
?>