<?php
$conn = mysqli_connect("serwer1943465.home.pl", "31622916_lekarze", "A+taxhQS3M3", "31622916_lekarze");  
#mysqli_query($conn,"UPDATE zamiany SET status = '2' WHERE id= '$zatwierdz';");
$result0=mysqli_query($conn, "select COUNT(*) from dyzur where typID='$dyzur' and data ='$date' and szpitalID ='$szpital' and oddzialID='$oddzial'");

#$test0=("Select events.description from events,zamiany where ";)
$test0=mysqli_query($conn,"Select events.description from events,zamiany,lekarze,stopien where zamiany.lekpop and zamiany. and stopien.ID=lekarze.stopienID and  status=1 ");
echo "Select stopien.nazwa, lekarze.imie, lekarze.nazwisko from stopien,lekarze where stopien.ID=lekarze.stopienID and  status=1";
#$row2 = mysqli_fetch_array($result2, MYSQLI_NUM);
$test1 = mysqli_fetch_array($test0);

$lek1=$test1[0]; 
#$lek2=$test1[1];
#$lek3=$test1[2];
#$lek4=$test1[3];
#$lek5=$test1[4];
#$lek6=$test1[5]



echo "Stary User: ";
$szukany="Ireneusz Olszewski";
echo $szukany;
?></p><?
echo $lek1."\n".$lek2."\n".$lek3."\n".$lek4."\n".$lek5."\n".$lek6;



echo "Nowy User: ";
$nowydoktur="Marek Żeglicz";
echo $nowydoktur;

$wujeczek="Piotr Grad;Piotr Kiedrowski;Maciej Kwiatkowski;Ireneusz Olszewski;Jakub Gierszeski;Mateusz Starzyk";
list($part1, $part2, $part3, $part4, $part5, $part6) = explode(";", $wujeczek, 6);
#echo $part1, $part2, $part3, $part4, $part5, $part6, "\n" ;


?></p><?

echo "Stara lista:";
echo $wujeczek;
?></p><?
echo "Nowa lista:";
if ($part1==$szukany){
echo $part2.";".$part3.";".$part4.";".$part5.";".$part6.";".$nowydoktur;
}else{
if($part2==$szukany){
echo $part1.";". $part3.";". $part4.";". $part5.";". $part6.";". $nowydoktur;
}else{
if($part3==$szukany){
	echo $part1.";". $part2.";". $part4.";". $part5.";". $part6.";". $nowydoktur;
}else{
if($part4==$szukany){
	echo $part1.";". $part2.";". $part3.";". $part5.";". $part6.";". $nowydoktur;	
}
else{if($part5==$szukany){
echo $part1.";". $part2.";". $part3.";". $part4.";". $part6.";". $nowydoktur;	
}
else{if($part6==$szukany){
	echo $part1.";". $part2.";". $part3.";". $part4.";". $part5.";". $nowydoktur;
}
else{
	echo "Nie ma uzytkownika //";
}
}
}
}
}
}



?>
