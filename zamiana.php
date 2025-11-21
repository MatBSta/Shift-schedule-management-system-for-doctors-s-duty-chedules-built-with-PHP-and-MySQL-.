<?
if(session_status()!=PHP_SESSION_ACTIVE){
session_start();
}
require('expire.php');

if (!(isset($_SESSION['zalogowany'])) or ($_SESSION['zalogowany']==false)){
header('Location: /');
}
?>
<!DOCTYPE html>
<html>
<title>Wymiana</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="style.css">
<script src="jquery.min.js"></script>
<script type="text/javascript">
$(document).ready(function(){
    $('#lekarze').on('change',function(){
        var lekarzeID = $(this).val();
        if(lekarzeID){
            $.ajax({
                type:'POST',
				url:'ajaxData2.php',
                
                data:'miejsce='+lekarzeID,
                success:function(html){
                    $('#dyzur').html(html);
                }
            }); 
        }else{
            $('#dyzur').html('<option value="">Select lekarze first</option>');
        }
    });
});
</script>
</head>
<body>
<div class="topnav">
  <a href="zapis">Zapis</a>
  <a href="dyzury">Dyżury</a>
   <a class="active" href="zamiana">Wymiany</a>
<div class="login-container">
    <form action="wyloguj.php" method="post">
     <button class="button button2" type="submit" name ="logout">Wyloguj</button>
    </form>
  </div>
 </div>
<p></p><p></p>


<?php
if (isset($_POST['Zatwierdz'])){
$zatwierdz = $_POST['Zatwierdz'];
$zamianyid =$_POST['Zatwierdz'];
$conn = mysqli_connect("serwer1943465.home.pl", "31622916_lekarze", "A+taxhQS3M3", "31622916_lekarze");  
mysqli_query($conn,'set names utf8');
mysqli_query($conn,"select lekpop,leknas,dyzpop,dyznas from zamiany where id='$zatwierdz';");

#mysqli_query($conn,"UPDATE zamiany SET status = '2' WHERE id= '$zatwierdz';");
$testuju1=mysqli_query($conn,"select id, lekpop,leknas,dyzpop,dyznas from zamiany where id='$zamianyid'");
$zmienneeee = mysqli_fetch_array($testuju1);

$lekpop=$zmienneeee['lekpop'];
$leknas=$zmienneeee['leknas'];
$dyzpop=$zmienneeee['dyzpop'];
$dyznas=$zmienneeee['dyznas'];


$test2=mysqli_query($conn,"select zamiany.id,dyzur.miejsce,dyzur.miejsce2,dyzur.miejsce3,dyzur.miejsce4,dyzur.miejsce5,dyzur.miejsce6
from zamiany, dyzur where dyzpop=dyzur.id and  lekpop = '$lekpop' and zamiany.id='$zamianyid' and
(lekpop=dyzur.miejsce or lekpop=dyzur.miejsce2 or lekpop=dyzur.miejsce3 or lekpop=dyzur.miejsce4 or lekpop=dyzur.miejsce5 or lekpop=dyzur.miejsce6)");

$zmienne2 = mysqli_fetch_array($test2);
$miejsce1= $zmienne2['miejsce'];
$miejsce2= $zmienne2['miejsce2'];
$miejsce3= $zmienne2['miejsce3'];
$miejsce4= $zmienne2['miejsce4'];
$miejsce5= $zmienne2['miejsce5'];
$miejsce6= $zmienne2['miejsce6'];



if($miejsce1 == $lekpop){
	$miejscepoprzednie="miejsce";
	$ownerpoprzedni="owner";
}
if($miejsce2 == $lekpop){
		$miejscepoprzednie="miejsce2";	
		$ownerpoprzedni="owner2";
}
if($miejsce3 == $lekpop){
	echo "miejsce3";
		$miejscepoprzednie="miejsce3";
		$ownerpoprzedni="owner3";
}
if($miejsce4 == $lekpop){
	echo "miejsce4";
		$miejscepoprzednie="miejsce4";
		$ownerpoprzedni="owner4";
}
if($miejsce5 == $lekpop){
	echo "miejsce5";
		$miejscepoprzednie="miejsce5";
		$ownerpoprzedni="owner5";
}
if($miejsce6 == $lekpop){
		$miejscepoprzednie="miejsce6";
		$ownerpoprzedni="owner6";
}
#echo $miejscepoprzednie;

?></p><?
$test3=mysqli_query($conn,"select dyzur.id, dyzur.miejsce,dyzur.miejsce2,dyzur.miejsce3,dyzur.miejsce4,dyzur.miejsce5,dyzur.miejsce6 from zamiany, dyzur 
where zamiany.dyznas=dyzur.id 
#and zamiany.leknas = '$leknas' and 
and zamiany.id='$zamianyid'");

$zmienne3 = mysqli_fetch_array($test3);
$miejsce11= $zmienne3['miejsce'];
$miejsce22= $zmienne3['miejsce2'];
$miejsce33= $zmienne3['miejsce3'];
$miejsce44= $zmienne3['miejsce4'];
$miejsce55= $zmienne3['miejsce5'];
$miejsce66= $zmienne3['miejsce6'];



if($miejsce11 == $leknas){
#	echo "miejsce1";
	$miejscenastepne="miejsce";
	$ownernastepny="owner";
}
if($miejsce22 == $leknas){
#	echo "miejsce2";
		$miejscenastepne="miejsce2";
		$ownernastepny="owner2";
}
if($miejsce33 == $leknas){
#	echo "miejsce3";
		$miejscenastepne="miejsce3";
		$ownernastepny="owner3";
}
if($miejsce44 == $leknas){
#	echo "miejsce4";
		$miejscenastepne="miejsce4";
		$ownernastepny="owner4";
}
if($miejsce55 == $leknas){
#	echo "miejsce5";
		$miejscenastepne="miejsce5";
		$ownernastepny="owner5";
}
if($miejsce66 == $leknas){
		$miejscenastepne="miejsce6";
		$ownernastepny="owner6";
}
#echo $miejscenastepne;

mysqli_query($conn,"UPDATE dyzur
SET ".$miejscepoprzednie."='$leknas'
WHERE dyzur.id='$dyzpop'");

mysqli_query($conn,"UPDATE dyzur
SET ".$miejscenastepne."='$lekpop'
WHERE dyzur.id='$dyznas'");

########################################################
mysqli_query($conn,"UPDATE events
SET ".$ownerpoprzedni."='$leknas'
WHERE events.id='$dyzpop'");

########################################################
mysqli_query($conn,"UPDATE events
SET ".$ownernastepny."='$lekpop'
WHERE events.id='$dyznas'");
########################################################

$idzalogowanego = $_SESSION['id'];
$lek1 =mysqli_query($conn,"select stopien.nazwa, lekarze.imie, lekarze.nazwisko
from lekarze,stopien 
where stopien.ID=lekarze.stopienID and
lekarze.ID='$idzalogowanego'");   #id lekarza <<<<<<<<<<<<<<<<<<<
$le1 = mysqli_fetch_array($lek1);
$l1 = $le1[0]." ".$le1[1]." ".$le1[2];  #Doktur Imie Nazwisko ####
########################################################







$lek1 =mysqli_query($conn,"select stopien.nazwa, lekarze.imie, lekarze.nazwisko
from lekarze,stopien 
where stopien.ID=lekarze.stopienID and
lekarze.ID='$lekpop'");   #id lekarza <<<<<<<<<<<<<<<<<<<
$l1new = mysqli_fetch_array($lek1);
$l1nowy = $l1new[0]." ".$l1new[1]." ".$l1new[2];









###########################nazwiska wszystkich##############################################
$wszyscy =mysqli_query($conn,"select events.description
from events where
id='$dyznas'"); #id eventu <<<<<<<<<<<<<<<<<<<
$wszyscy = mysqli_fetch_array($wszyscy);
$wszyscytekst= $wszyscy[0];
#########################################################################
$nowydescription=substr_replace($wszyscytekst ,"",-1);

$ilosccc=mysqli_query($conn,"SELECT   
         CASE WHEN miejsce IS NOT NULL THEN 1 ELSE 0 END + 
         CASE WHEN miejsce2 IS NOT NULL THEN 1 ELSE 0 END + 
         CASE WHEN miejsce3 IS NOT NULL THEN 1 ELSE 0 END + 
		 CASE WHEN miejsce4 IS NOT NULL THEN 1 ELSE 0 END + 
         CASE WHEN miejsce5 IS NOT NULL THEN 1 ELSE 0 END + 
         CASE WHEN miejsce6 IS NOT NULL THEN 1 ELSE 0 END AS ilosc
FROM     dyzur where id='$dyznas'");

$iloscc = mysqli_fetch_array($ilosccc, MYSQLI_NUM);
$ilosc=$iloscc[0];
#echo $ilosc;

if($ilosc==1){
$newlist=$l1nowy.";";
#echo $newlist;
} 
if($ilosc==2){
list($part1, $part2) = explode(";", (string)$nowydescription, 2);	
if ($part1==$l1){
$newlist= $part2.";".$l1nowy.";";
#echo $newlist;
}else{
if($part2==$l1){
$newlist= $part1.";". $l1nowy.";";
#echo $newlist;
}
}
}
if($ilosc==3){
list($part1, $part2, $part3) = explode(";", (string)$nowydescription, 3);
if ($part1==$l1){
$newlist= $part2.";".$part3.";".$l1nowy.";";
#echo $newlist;
}else{
if($part2==$l1){
$newlist= $part1.";". $part3.";". $l1nowy.";";
#echo $newlist;
}else{
if($part3==$l1){
$newlist= $part1.";". $part2.";". $l1nowy.";";
#echo $newlist;
}
}}
}
if($ilosc==4){
list($part1, $part2, $part3, $part4) = explode(";", (string)$nowydescription, 4);	

if ($part1==$l1){
$newlist= $part2.";".$part3.";".$part4.";".$l1nowy.";";
#echo $newlist;
}else{
if($part2==$l1){
$newlist= $part1.";". $part3.";". $part4.";". $l1nowy.";";
#echo $newlist;
}else{
if($part3==$l1){
$newlist= $part1.";". $part2.";". $part4.";". $l1nowy.";";
#echo $newlist;
}else{
if($part4==$l1){
$newlist= $part1.";". $part2.";". $part3.";". $l1nowy.";";  
#echo $newlist;
}
}}}

}
if($ilosc==5){
list($part1, $part2, $part3, $part4, $part5) = explode(";", (string)$nowydescription, 5);

if ($part1==$l1){
$newlist= $part2.";".$part3.";".$part4.";".$part5.";".$l1nowy.";";
#echo $newlist;
}else{
if($part2==$l1){
$newlist= $part1.";". $part3.";". $part4.";". $part5.";". $l1nowy.";";
#echo $newlist;
}else{
if($part3==$l1){
$newlist= $part1.";". $part2.";". $part4.";". $part5.";". $l1nowy.";";
#echo $newlist;
}else{
if($part4==$l1){
$newlist= $part1.";". $part2.";". $part3.";". $part5.";". $l1nowy.";";  
#echo $newlist;
}
else{if($part5==$l1){
$newlist= $part1.";". $part2.";". $part3.";". $part4.";". $l1nowy.";";  
#echo $newlist;
}}}}}
}
if($ilosc==6){ #################################################################################
list($part1, $part2, $part3, $part4, $part5, $part6) = explode(";", (string)$nowydescription, 6);

if ($part1==$l1){
$newlist= $part2.";".$part3.";".$part4.";".$part5.";".$part6.";".$l1nowy.";";
#echo $newlist;
}else{
if($part2==$l1){
$newlist= $part1.";". $part3.";". $part4.";". $part5.";". $part6.";". $l1nowy.";";
#echo $newlist;
}else{
if($part3==$l1){
$newlist= $part1.";". $part2.";". $part4.";". $part5.";". $part6.";". $l1nowy.";";
#echo $newlist;
}else{
if($part4==$l1){
$newlist= $part1.";". $part2.";". $part3.";". $part5.";". $part6.";". $l1nowy.";";  
#echo $newlist;
}
else{if($part5==$l1){
$newlist= $part1.";". $part2.";". $part3.";". $part4.";". $part6.";". $l1nowy.";";  
#echo $newlist;
}
else{if($part6==$l1){
$newlist= $part1.";". $part2.";". $part3.";". $part4.";". $part5.";". $l1nowy.";";
#echo $newlist;
}}}}}}
}

#$newlist to prosił o zmiane
mysqli_query($conn,"UPDATE events SET description = '$newlist' WHERE id= '$dyznas'");


mysqli_query($conn,"UPDATE events SET description = '$l1' WHERE id= '$dyzpop'");
#mysqli_query($conn,"UPDATE event SET description = '$newlist' WHERE id= '$dyznas';");















mysqli_query($conn,"UPDATE zamiany SET status = '2' WHERE id= '$zatwierdz';");
mysqli_close($conn);	
}	
if (isset($_POST['Zatwierdz2'])){
$odrzuc = $_POST['Zatwierdz2'];
$conn = mysqli_connect("serwer1943465.home.pl", "31622916_lekarze", "A+taxhQS3M3", "31622916_lekarze");  
mysqli_query($conn,"UPDATE zamiany
SET status = '3'
WHERE id= '$odrzuc';");
mysqli_close($conn);
#echo $odrzuc;
#potrzeba zamiany id
#stan 2
}
	
if (isset($_POST['zamien'])){
	
	#echo $dyzurID;
	$aaa=$_SESSION['a']; #dyzpop działa
	$bbb= $_SESSION['id']; #lekarzpop działa
$lekarznast = $_POST['lekarze'];	#data nowego dyzuru <<<<<<<<<<<<<<<<<
$leknast=$_POST['dyzur']; #dyzurnast
#echo $leknast;
#echo $leknast;
#lekarz następny źle  
$conn = mysqli_connect("serwer1943465.home.pl", "31622916_lekarze", "A+taxhQS3M3", "31622916_lekarze");  
$resultinho = mysqli_query($conn,"select dyzur.ID from dyzur where data='$lekarznast' AND  ('$leknast'=dyzur.miejsce or '$leknast'=miejsce2 or '$leknast'=miejsce3 or '$leknast'=miejsce4 or '$leknast'=miejsce5 or '$leknast'=miejsce6)");
$rowinho = mysqli_fetch_array($resultinho, MYSQLI_NUM);
$leknastu=$rowinho[0];

$zelipapa = mysqli_query($conn,"select dyzur.ID,dyzur.data from dyzur where data='$lekarznast' AND  ('$leknast'=dyzur.miejsce or '$leknast'=miejsce2 or '$leknast'=miejsce3 or '$leknast'=miejsce4 or '$leknast'=miejsce5 or '$leknast'=miejsce6)");



/*
$rowinho2 = mysqli_fetch_array($zelipapa);
$dziendyzuru = $rowinho2['dyzur.data'];
echo $dziendyzuru;
*/
#$dziendyzuru="2019-09-21";
#$aaa='3';
#$leknastu='7';
$lowerdate=mysqli_query($conn,"select data from dyzur where (dyzur.id='$aaa' or dyzur.id='$leknastu')
order by data asc limit 1");
$r1 = mysqli_fetch_array($lowerdate, MYSQLI_NUM);
$datamin=$r1[0];
#echo $datamin;

$wsadzaj=mysqli_query($conn,"insert into zamiany (lekpop,dyzpop,leknas,dyznas,status,datazlozenia,dataodpowiedzi) values ('$bbb','$aaa','$leknast','$leknastu','1',NOW(),'$datamin')")or die(mysqli_error($conn));;
}
else{

	 if (isset($_POST['eventID'])){
		#$lekarz = $_SESSION['id'];
		$xd2 = $_POST['custId'];	
		$wlaspop = $_POST['popwlas'];
		$xd3 = $_POST['zaproponuj2'];
		$eventID = $_POST['eventID'];	
		$_SESSION['a'] = $eventID;
		$_SESSION['b'] = $wlaspop;

		#$_SESSION['c'] = $dyzurID;
		#$_SESSION['d'] = $lekarzepost;
		#$_SESSION['e'] = $wiersz['ID'];
		#echo $dyzurID;
		#echo $lekarzID = $_POST['lekarze'];
		#echo $dyzurID = $_POST['dyzur'];	 	


#################################################################################################################	

$db = new mysqli("serwer1943465.home.pl", "31622916_lekarze", "A+taxhQS3M3", "31622916_lekarze");
    //Get all lekarze data
$query = $db->query("SELECT * FROM dyzur ORDER BY id ASC"); 
 //Count total number of rows
$rowCount = $query->num_rows;
//Connect and select the database
$db = new mysqli("serwer1943465.home.pl", "31622916_lekarze", "A+taxhQS3M3", "31622916_lekarze");
if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}   
    //Get all lekarze data
    $query = $db->query("SELECT distinct(data) FROM dyzur");
    //Count total number of rows
    $rowCount = $query->num_rows;
 ?>
 
 
<div class="container">
<div class="responsive">	
<form class="logowania" action="zamiana" method="post">
<select class="logowania_input" name="lekarze" id="lekarze"  selected required>
<option value="" disabled selected>Wybierz datę:</option>
        <?php
        if($rowCount > 0){
            while($row = $query->fetch_assoc()){ 
                echo '<option value="'.$row['data'].'">'.$row['data'].'</option>';
            }
        }else{
            echo '<option value="">RIP</option>';
        }
        ?>
 </select></p>
 <!--<select class="logowania_input" name="dyzur" id="dyzur"  selected  required>
<option value="" disabled selected >Lekarz:</option>-->
<select class="logowania_input" name="dyzur" id="dyzur">
<option value="" >Lekarz:</option>
    </select></p>
     <button class="logowania_button" id="button3" type="submit"  name ="zamien">Zamień się</button></p>
</form>
</div>
</div>


<?#################################################################################################################	

}else{	
?>
<div class="container">
<div class="responsive">	
<h3>Twoje dyżury:</h3> 
<form  action="zamiana" method="post">
<table class="table striped bordered">
<thead>
<tr class="theme">
                    <th>Data:</th>
					<th>Format:</th>
                    <th>Lokalizacja</th>
					<th>Zapisani</th>
					<th></th>
                </tr>
				</thead>
				<tbody>
            <?php 
			$conn = mysqli_connect("serwer1943465.home.pl", "31622916_lekarze", "A+taxhQS3M3", "31622916_lekarze");  
			mysqli_query($conn,'set names utf8');
			$currentDate = date('Y-m-d');
			$lekarz = $_SESSION['id'];
			
			$query ="SELECT  events.id, DATE_FORMAT(start_date,'%m/%d/%Y') AS 'Start Date', TIME_FORMAT(start_date,'%H:%i:%s') AS 'Start Time',title AS 'Location', description, typ.nazwa
			FROM events,typ,dyzur 
			where events.id=dyzur.id and typID=typ.id and 
			start_date>='$currentDate' 
	and (owner ='$lekarz' or owner2='$lekarz' or owner3 ='$lekarz' or owner4 ='$lekarz' or owner5 ='$lekarz' or owner6 ='$lekarz') ORDER BY start_date asc";

			
            $result = mysqli_query($conn,$query);
            $licznik=0;
			// <?echo"edit1". ."";"
            while($row = mysqli_fetch_array($result)){
				$licznik=$licznik+1;
				$row[0]=['Subject','Start','Date','Start Time','End Date','End Time','Location','Description'];
                $data1 = $row['Subject'];
				$data2 = $row['Start Date'];
				$data3 = $row['Start Time'];
				$data4 = $row['End Date'];
				$data5 = $row['End Time'];
				$data6 = $row['Location'];
				$data7 = $row['description'];
				$data8 = $row['nazwa'];
				$data9 = $row['id'];
            ?>
                <tr>
                    <td><?php echo $data2." ".$data3; ?></td>
					<td><?php echo $data8; ?></td>
                    <td><?php echo $data6; ?></td>
					<td><?php echo $data7; ?></td>
					<input type="hidden" id="ajdii" name="popwlas" value="<?echo $lekarz;?>">
					<td><button  type="submit" name ="eventID" value="<?echo $data9;?>" >Zamień</button></td>
                </tr>
            <?php
            }
            ?>
			 </tbody>
            </table> 
			</form>	
			</div>
</div>

<?}}
?>
		
<div class="container">
<div class="responsive">	
<h3>Status Twoich zamian:</h3> 
<form  action="zamiana" method="post">
<table class="table striped bordered">
<thead>
<tr class="theme">
                    <th>Data przed :</th>
					<th>Data po :</th>
					<th>Właściciel przed :</th>
					<th>Właściciel po :</th>
					<th>Lokalizacja przed :</th>
					<th>Lokalizacja po :</th>
                    <th>Status</th>
                </tr>
				</thead>
				<tbody>
            <?php 
			$conn = mysqli_connect("serwer1943465.home.pl", "31622916_lekarze", "A+taxhQS3M3", "31622916_lekarze");  
			mysqli_query($conn,'set names utf8');
			$currentDate = date('Y-m-d');
			$lekarz = $_SESSION['id'];
/*INSERT INTO podglad (id, DataPrzed, DataPo,WlaPrzed,WlaPo,LokPrzed,LokPo,Status)
SELECT column1, column2, column3, ...
FROM table1
WHERE condition;*/


if(mysqli_query($conn,"TRUNCATE TABLE podglad")){
mysqli_query($conn,"INSERT INTO podglad (id, DataPrzed, DataPo,WlaPrzed,WlaPo,LokPrzed,LokPo,Status)
select 'null', EP.start_date, EN.start_date, concat(SP.nazwa, ' ',P.imie, ' ',P.nazwisko),concat(SN.nazwa, ' ',N.imie, ' ',N.nazwisko),
EP.title,EN.title,S.nazwa from zamiany Z	
left join status S
on S.ID = Z.status
left join lekarze P
on P.ID=Z.lekpop
left join lekarze N
on N.ID=Z.leknas
left join dyzur DP
on DP.id=Z.dyzpop
left join dyzur DN
on DN.id=Z.dyznas
left join events EP
on EP.id=Z.dyzpop
left join events EN
on EN.id=Z.dyznas
left join stopien SP
on SP.ID = P.stopienID
left join stopien SN
on SN.ID = N.stopienID
");
}
$wujas = $_SESSION['id'];
$wujas1=mysqli_query($conn,"select imie from lekarze where ID='$wujas'");
$wujas2=mysqli_query($conn,"select nazwisko from lekarze where ID='$wujas'");
$wuj1 = mysqli_fetch_array($wujas1);
$wuj2 = mysqli_fetch_array($wujas2);
$wujo1 = $wuj1['imie'];
$wujo2 = $wuj2['nazwisko'];
$wujeczek=$wujo1." ".$wujo2;




$query ="select * from podglad WHERE (WlaPrzed LIKE '%$wujeczek%' or WlaPo LIKE '%$wujeczek%') and (DataPrzed>=Now() and DataPo>=Now())"or die ("Error in query: $query. ".mysql_error());			
				


				
			

            $result = mysqli_query($conn,$query);

			// <?echo"edit1". ."";"
            while($row = mysqli_fetch_array($result)){
				$dataa = $row['DataPrzed'];
				$data0 = $row['DataPo'];
                $data1 = $row['WlaPrzed'];
				$data2 = $row['WlaPo'];
				$data3 = $row['LokPrzed'];
				$data4 = $row['LokPo'];
				$data5 = $row['Status'];
            ?>
                <tr>
				    <td><?php echo $dataa; ?></td>
					<td><?php echo $data0; ?></td>
                    <td><?php echo $data1; ?></td>
					<td><?php echo $data2; ?></td>
                    <td><?php echo $data3; ?></td>
					<td><?php echo $data4; ?></td>      
					<td><?php echo $data5; ?></td>
                </tr>
            <?php
            }
            ?>
			 </tbody>
            </table> 
			</form>	
			</div>
</div>	


	
<p></p>
<div class="container">
<div class="responsive">	
<h3>Otrzymane oferty zamiany:</h3>
<form  action="zamiana" method="post">
<table class="table striped bordered">
<thead>
<tr class="theme">
                    <th>Data przed :</th>
					<th>Data po :</th>
					<th>Właściciel przed :</th>
					<th>Lokalizacja przed :</th>
					<th>Lokalizacja po :</th>
					<th></th>
					<th></th>
                </tr>
				</thead>
				<tbody>
			




			
            <?php 
			##################################################################################################################
						##################################################################################################################
									##################################################################################################################
												##################################################################################################################
															##################################################################################################################
																		##################################################################################################################
																		
			#$conn = mysqli_connect("serwer1943465.home.pl", "31622916_lekarze", "A+taxhQS3M3", "31622916_lekarze");  
			
			$currentDate = date('Y-m-d');
			
		#	$query ="select id,lekpop,dyzpop,dyznas from zamiany where status =1 and leknas ='$wujas' and dataodpowiedzi>=Now()";

$conn = mysqli_connect("serwer1943465.home.pl", "31622916_lekarze", "A+taxhQS3M3", "31622916_lekarze");  
mysqli_query($conn,'set names utf8');
if(mysqli_query($conn,"TRUNCATE TABLE podglad2")){
mysqli_query($conn,"INSERT INTO podglad2 (id, originalID, DataPrzed, DataPo,WlaPrzed,WlaPo,LokPrzed,LokPo,Status)
select 'null',Z.id, EP.start_date, EN.start_date, concat(SP.nazwa, ' ',P.imie, ' ',P.nazwisko),concat(SN.nazwa, ' ',N.imie, ' ',N.nazwisko),
EP.title,EN.title,S.nazwa from zamiany Z	
left join status S
on S.ID = Z.status
left join lekarze P
on P.ID=Z.lekpop
left join lekarze N
on N.ID=Z.leknas
left join dyzur DP
on DP.id=Z.dyzpop
left join dyzur DN
on DN.id=Z.dyznas
left join events EP
on EP.id=Z.dyzpop
left join events EN
on EN.id=Z.dyznas
left join stopien SP
on SP.ID = P.stopienID
left join stopien SN
on SN.ID = N.stopienID
");
}
		


#$query ="select * from podglad WHERE (WlaPrzed LIKE '%$wujeczek%' or WlaPo LIKE '%$wujeczek%') and (DataPrzed>=Now() and DataPo>=Now())"or die ("Error in query: $query. ".mysql_error());		

$wujas = $_SESSION['id'];
$wujas1=mysqli_query($conn,"select imie from lekarze where ID='$wujas'");
$wujas2=mysqli_query($conn,"select nazwisko from lekarze where ID='$wujas'");
$wuj1 = mysqli_fetch_array($wujas1);
$wuj2 = mysqli_fetch_array($wujas2);
$wujo1 = $wuj1['imie'];
$wujo2 = $wuj2['nazwisko'];
$wujeczek=$wujo1." ".$wujo2;




$query ="select * from podglad2 WHERE (WlaPo LIKE '%$wujeczek%') and Status = 'Oczekuje' and (DataPrzed>=Now() and DataPo>=Now())"or die ("Error in query: $query. ".mysql_error());			
		

           $result = mysqli_query($conn,$query);
            $licznik1=0;
			$licznik2=0;
			// <?echo"edit1". ."";"
            while($row = mysqli_fetch_array($result)){
				$licznik1=$licznik1+1;
				$licznik2=$licznik2+1;
				$data2 = $row['DataPrzed'];
				$data3 = $row['DataPo'];
				$data4 = $row['WlaPrzed'];
				$data5 = $row['LokPrzed'];
				$data6 = $row['LokPo'];
				$data8 = $row['originalID'];
				
		
            ?>
                <tr>
					<td><?php echo $data2; ?></td>
                    <td><?php echo $data3; ?></td>
					<td><?php echo $data4; ?></td>
					<td><?php echo $data5; ?></td>
					<td><?php echo $data6; ?></td>
					<td><button  type="submit" name ="Zatwierdz" value="<?echo $data8;?>" >Zatwierdź</button></td>
					<td><button  type="submit" name ="Zatwierdz2" value="<?echo $data8;?>" >Odrzuć</button></td>
                </tr>
            <?php
            }
            ?>
			 </tbody>
            </table>
</form>
</div>
</div>

 

	
<?
include('footer.php'); 
?>

</body>
</html>
