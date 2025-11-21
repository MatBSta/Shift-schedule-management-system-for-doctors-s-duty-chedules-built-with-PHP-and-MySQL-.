<?
if(session_status()!=PHP_SESSION_ACTIVE){
session_start();
}
require('expire.php');

require_once("dbcontroller.php");
$db_handle = new DBController();
$query ="SELECT * FROM country";
$results = $db_handle->runQuery($query);

if (!(isset($_SESSION['zalogowany'])) or ($_SESSION['zalogowany']==false)){
header('Location: /');
}
?>
<!DOCTYPE html>
<html>
<title>Zapis</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="style.css">

<body>
<div class="topnav">
  <a class="active" href="zapis">Zapis</a>
  <a href="dyzury">Dyżury</a>
  <a href="zamiana">Wymiany</a>
<div class="login-container">
    <form action="wyloguj.php" method="post">
     <button class="button button2" type="submit" name ="logout">Wyloguj</button>
    </form>
  </div>
 </div>
 
<p></p><p></p>

<script src="jquery-3.2.1.min.js" type="text/javascript"></script>
<script>
function getState(val) {
	$.ajax({
	type: "POST",
	url: "getState.php",
	data:'country_id='+val,
	success: function(data){
		$("#state-list").html(data);
		getCity();
	}
	});
}
function getCity(val) {
	$.ajax({
	type: "POST",
	url: "getCity.php",
	data:'state_id='+val,
	success: function(data){
		$("#city-list").html(data);
	}
	});
}

function myFunction() {
  alert("Pomyślnie zapisałeś się na dyżur!");
}
function TEST() {
  alert("TEST");
}
function zapisany() {
  alert("Jesteś już zapisany na ten dyżur!");
}

function duzoLudzi() {
  alert("Nie ma już wolnych miejsc na ten dyżur!");
}

function tendzien() {
  alert("Jesteś już zapisany tego dnia na dyżur!");
}
</script>

<form class="logowania" action="zapis" method="post">
<input class="logowania_input" type="date" name="date" min="<?php echo date('Y-m-d'); ?>"  value="<?php echo date('Y-m-d'); ?>"required>
  </p>  <!--&nbsp;-->
 <div class="row">
<select name="country" id="country-list"  class="logowania_input" onChange="getState(this.value);" required>
<option value="" disabled selected hidden>Miejscowość:</option>
<?php
foreach($results as $country) {
?>
<option value="<?php echo $country["id"]; ?>"><?php echo $country["country_name"]; ?></option>
<?php
}
?>
</select></p>
</div>
<div class="row">
<select name="state" id="state-list"  class="logowania_input" onChange="getCity(this.value);" required>
<option value="" disabled selected hidden>Szpital:</option>
</select></p>
</div>
<div class="row">
<select name="city" id="city-list"  class="logowania_input" required>
<option value="" disabled selected hidden>Oddział:</option>
</select></p>
</div>
 
 <!--&nbsp;&nbsp;&nbsp;-->
	<select name ="dyzur" class="logowania_input" required>
    <option value="" disabled selected hidden>Dyżur:</option>
	<option value="2">7:00 - 19:00 (12h)</option>
    <option value="3">19:00 - 7:00 (12h)</option>
	<option value="1">7:00 - 7:00 (24h)</option>
 </select></p>
 

 <button class="logowania_button" id="button3" type="submit"  name ="login">Zapisz się</button></p>
    </form>
<p></p>

<?

 if (isset($_POST['login'])){
			$date = $_POST['date'];
			$miejscowosc = $_POST['country'];
			$szpital = $_POST['state'];		
			$oddzial = $_POST['city'];
			$dyzur = $_POST['dyzur'];
			$lekarz = $_SESSION['id'];

$servername = "serwer1943465.home.pl";
$username = "31622916_lekarze";
$password = "A+taxhQS3M3";
$dbname = "31622916_lekarze";
$conn = mysqli_connect($servername, $username, $password, $dbname);
mysqli_query($conn,'set names utf8');



$result0=mysqli_query($conn, "select COUNT(*) from dyzur where typID='$dyzur' and data ='$date' and szpitalID ='$szpital' and oddzialID='$oddzial'");
$result=mysqli_query($conn, "select COUNT(*) from dyzur where data ='$date' and szpitalID ='$szpital' and oddzialID='$oddzial'
 and (miejsce ='$lekarz' or miejsce2='$lekarz' or miejsce3 ='$lekarz' or miejsce4 ='$lekarz' or miejsce5 ='$lekarz' or miejsce6 ='$lekarz')");# <- czy jesteś zapisany na dyżur
$result2=mysqli_query($conn, "select COUNT(*) from dyzur where typID='$dyzur' and data = '$date' and szpitalID ='$szpital' and oddzialID='$oddzial' 
 and miejsce is not null and miejsce2 is not null and miejsce3 is not null and miejsce4 is not null and miejsce5 is not null and miejsce6 is not null"); 
$result3=mysqli_query($conn,"select country_name from country where id ='$miejscowosc'");
$result4=mysqli_query($conn,"select name from states where countryID='$miejscowosc'");
$result5=mysqli_query($conn,"select name from city where id='$oddzial'");
$result6=mysqli_query($conn,"select count(*) from dyzur where data ='$date' AND (miejsce ='$lekarz' or miejsce2='$lekarz' 
or miejsce3 ='$lekarz' or miejsce4 ='$lekarz' or miejsce5 ='$lekarz' or miejsce6 ='$lekarz')");

$row0 = mysqli_fetch_array($result0, MYSQLI_NUM);
//printf ("%s", $row[0]);
$istnieje=$row0[0];
$row = mysqli_fetch_array($result, MYSQLI_NUM);
//printf ("%s", $row[0]);
$zapisany=$row[0];
#echo $zapisany;
$row2 = mysqli_fetch_array($result2, MYSQLI_NUM);
$osoby=$row2[0];
$row3 = mysqli_fetch_array($result3);
$miejscowosc_tekst = $row3['country_name'];
$row4 = mysqli_fetch_array($result4);
$szpital_tekst = $row4['name'];
$row5 = mysqli_fetch_array($result5);
$oddzial_tekst = $row5['name'];
$row6 = mysqli_fetch_array($result6, MYSQLI_NUM);
$tegodnia=$row6[0]; #zapisany tego dnia na dyzur
$od="Oddzial";
$tytul=$miejscowosc_tekst." ".$szpital_tekst." ".$od." ".$oddzial_tekst; #tu można co nieco zmienić <<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<
$charset = "UTF-8";
$tytul = iconv($charset, "ASCII//TRANSLIT//IGNORE", $tytul);

####################################################################################	
$nextday=strftime("%Y-%m-%d", strtotime("$date +1 day")); #dzień następny
if ($dyzur==1){
$starttime="07:00:00";
$stoptime="07:00:00";
$startdate=$date;
$stopdate=$nextday;
$combinedstart = date('Y-m-d H:i:s', strtotime("$startdate $starttime"));
$combinestop= date('Y-m-d H:i:s', strtotime("$stopdate $stoptime"));
}elseif ($dyzur==2){
$starttime="07:00:00";
$stoptime="19:00:00";
$startdate=$date;
$stopdate=$date;
$combinedstart = date('Y-m-d H:i:s', strtotime("$startdate $starttime"));
$combinestop= date('Y-m-d H:i:s', strtotime("$stopdate $stoptime"));
}elseif ($dyzur==3){
$starttime="19:00:00";
$stoptime="07:00:00";
$startdate=$date;
$stopdate=$nextday;
$combinedstart = date('Y-m-d H:i:s', strtotime("$startdate $starttime"));
$combinestop= date('Y-m-d H:i:s', strtotime("$stopdate $stoptime"));
}
####################################################################################	

if($tegodnia>=1){
echo "<script>tendzien();</script>";	
}else{
if($zapisany>1){ #1
echo "<script>zapisany();</script>";
}else{
if($osoby>=1){ #5
echo "<script>duzoLudzi();</script>";
}else{

$m2=mysqli_query($conn, "select count(*) from dyzur where typID='$dyzur' and data ='$date' and szpitalID ='$szpital' and oddzialID='$oddzial' and
miejsce2 is null"); #gdy to będzie ==1  można wsadzać dla 0  nie można

$m3=mysqli_query($conn, "select count(*) from dyzur where typID='$dyzur' and data ='$date' and szpitalID ='$szpital' and oddzialID='$oddzial' and
miejsce3 is null"); #gdy to będzie ==1  można wsadzać dla 0  nie można

$m4=mysqli_query($conn, "select count(*) from dyzur where typID='$dyzur' and data ='$date' and szpitalID ='$szpital' and oddzialID='$oddzial' and
miejsce4 is null"); #gdy to będzie ==1  można wsadzać dla 0  nie można

$m5=mysqli_query($conn, "select count(*) from dyzur where typID='$dyzur' and data ='$date' and szpitalID ='$szpital' and oddzialID='$oddzial' and
miejsce5 is null"); #gdy to będzie ==1  można wsadzać dla 0  nie można

$m6=mysqli_query($conn, "select count(*) from dyzur where typID='$dyzur' and data ='$date' and szpitalID ='$szpital' and oddzialID='$oddzial' and
miejsce6 is null"); #gdy to będzie ==1  można wsadzać dla 0  nie można

$rowm2 = mysqli_fetch_array($m2, MYSQLI_NUM);
$mi2=$rowm2[0];

$rowm3 = mysqli_fetch_array($m3, MYSQLI_NUM);
$mi3=$rowm3[0];

$rowm4 = mysqli_fetch_array($m4, MYSQLI_NUM);
$mi4=$rowm4[0];

$rowm5 = mysqli_fetch_array($m5, MYSQLI_NUM);
$mi5=$rowm5[0];

$rowm6 = mysqli_fetch_array($m6, MYSQLI_NUM);
$mi6=$rowm6[0];

$lek1 =mysqli_query($conn,"select stopien.nazwa, lekarze.imie, lekarze.nazwisko
from lekarze,stopien 
where stopien.ID=lekarze.stopienID and
lekarze.ID='$lekarz'");
$le1 = mysqli_fetch_array($lek1);
$l1 = $le1[0]." ".$le1[1]." ".$le1[2].";";

if($istnieje ==0){ #gdy nie istnieje taki dyżur
$queryww=mysqli_query($conn, "INSERT INTO dyzur (typID, data, szpitalID, oddzialID, miejsce) VALUES ('$dyzur','$date','$szpital','$oddzial','$lekarz')");	
$numer=mysqli_query($conn, "select id from dyzur where typID='$dyzur' and data ='$date' and szpitalID ='$szpital' and oddzialID='$oddzial'");	
$num = mysqli_fetch_array($numer, MYSQLI_NUM);
$nu=$num[0];
mysqli_query($conn, "INSERT INTO events (title, description, start_date, end_date, owner) VALUES ('$tytul','$l1','$combinedstart','$combinestop','$lekarz')");
}else{
$numer=mysqli_query($conn, "select id from dyzur where typID='$dyzur' and data ='$date' and szpitalID ='$szpital' and oddzialID='$oddzial'");	
$num = mysqli_fetch_array($numer, MYSQLI_NUM);
$nu=$num[0];	
$lu =mysqli_query($conn,"select description from events where id='$nu'");
$l = mysqli_fetch_array($lu)[0];
$lup=$l1.$l;

if($mi2==1){
	#wsadzanie
mysqli_query($conn,"UPDATE dyzur
SET miejsce2 = '$lekarz'
where typID='$dyzur' and data ='$date' and szpitalID ='$szpital' and oddzialID='$oddzial'");

mysqli_query($conn,"UPDATE events SET description = '$lup', 
owner2= '$lekarz'
where events.id = '$nu'");

mysqli_free_result($m2);
}else{
if($mi3==1){
	#wsadzanie
mysqli_query($conn,"UPDATE dyzur
SET miejsce3 = '$lekarz'
where typID='$dyzur' and data ='$date' and szpitalID ='$szpital' and oddzialID='$oddzial'");

mysqli_query($conn,"UPDATE events SET description = '$lup', 
owner3= '$lekarz'
where events.id = '$nu'");

mysqli_free_result($m3);
}else{
if($mi4==1){	
	#wsadzanie
mysqli_query($conn,"UPDATE dyzur
SET miejsce4 = '$lekarz'
where typID='$dyzur' and data ='$date' and szpitalID ='$szpital' and oddzialID='$oddzial'");

mysqli_query($conn,"UPDATE events SET description = '$lup', 
owner4= '$lekarz'
where events.id = '$nu'");

mysqli_free_result($m4);
}else{
if($mi5==1){	
	#wsadzanie
mysqli_query($conn,"UPDATE dyzur
SET miejsce5 = '$lekarz'
where typID='$dyzur' and data ='$date' and szpitalID ='$szpital' and oddzialID='$oddzial'");

mysqli_query($conn,"UPDATE events SET description = '$lup', 
owner5= '$lekarz'
where events.id = '$nu'");

mysqli_free_result($m5);
}else{
	#wsadzaniemi6	
mysqli_query($conn,"UPDATE dyzur
SET miejsce6 = '$lekarz'
where typID='$dyzur' and data ='$date' and szpitalID ='$szpital' and oddzialID='$oddzial'");

mysqli_query($conn,"UPDATE events SET description = '$lup', 
owner6= '$lekarz'
where events.id = '$nu'");

mysqli_free_result($m6);
}}}}}
echo "<script>myFunction();</script>";


}}}
mysqli_free_result($result0);
mysqli_free_result($result);
mysqli_free_result($result2);
mysqli_free_result($result3);
mysqli_free_result($result4);
mysqli_free_result($result5);
mysqli_free_result($result6);
mysqli_close($conn);	
}
				 
include('footer.php'); 
?>
</body>
</html>