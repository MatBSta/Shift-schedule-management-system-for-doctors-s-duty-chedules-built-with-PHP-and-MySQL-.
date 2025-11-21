<?php
	$dbHost = "serwer1943465.home.pl";
    $dbUsername = "31622916_lekarze";
    $dbPassword = "A+taxhQS3M3";
    $dbName = "31622916_lekarze";


//Connect and select the database
$db = new mysqli($dbHost, $dbUsername, $dbPassword, $dbName);

 $db->set_charset("utf8");
if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}


if(isset($_POST["miejsce"]) && !empty($_POST["miejsce"])){
    //Get all dyzur data
	$xd=$_POST["miejsce"];
	#$conn = mysqli_connect("serwer1943465.home.pl", "31622916_lekarze", "A+taxhQS3M3", "31622916_lekarze");  
	#$result = mysqli_query($conn,"insert into zamiany (datazlozenia) values ('$xd')");
	#mysqli_query($conn,'set names utf8');
	//select dyzur.id,lekarze.nazwisko from lekarze,dyzur where lekarze.ID=miejsce
  /*  $query = $db->query("SELECT * FROM lekarze,dyzur WHERE 
	data = ".$_POST['miejsce']."
	and (lekarze.ID=dyzur.miejsce or lekarze.ID=miejsce2 or lekarze.ID=miejsce3 or lekarze.ID=miejsce4 or lekarze.ID=miejsce5 or lekarze.ID=miejsce6)");*/
  $query = $db->query("SELECT lekarze.ID as 'ide', nazwisko FROM lekarze,dyzur WHERE 
	data = '$xd' and (lekarze.ID=dyzur.miejsce or lekarze.ID=miejsce2 or lekarze.ID=miejsce3 or lekarze.ID=miejsce4 or lekarze.ID=miejsce5 or lekarze.ID=miejsce6)");
	
    //Count total number of rows
    $rowCount = $query->num_rows;
    
    //Display dyzury list
    if($rowCount > 0){
        echo '<option value="" disabled >Lekarz:</option>';
        while($row = $query->fetch_assoc()){ 
         echo '<option value="'.$row['ide'].'">'.$row['nazwisko'].'</option>';
        }
    }else{
        echo '<option value="">dyzur not available</option>';
    }
}



?>