<?php
#######################lekarz imie nazwisko ####################################
$conn = mysqli_connect("serwer1943465.home.pl", "31622916_lekarze", "A+taxhQS3M3", "31622916_lekarze");  
mysqli_query($conn,'set names utf8');
$idzalogowanego = '3';  #<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<
$lek1 =mysqli_query($conn,"select stopien.nazwa, lekarze.imie, lekarze.nazwisko
from lekarze,stopien 
where stopien.ID=lekarze.stopienID and
lekarze.ID='$idzalogowanego'");   #id lekarza <<<<<<<<<<<<<<<<<<<
$le1 = mysqli_fetch_array($lek1);
$l1 = $le1[0]." ".$le1[1]." ".$le1[2];  #Doktur Imie Nazwisko ####
$l1nowy="Zdzisław Drzycimski";
echo $l1;
?></p><?
echo $l1nowy;
?></p><?
###########################nazwiska wszystkich##############################################
$wszyscy =mysqli_query($conn,"select events.description
from events where
id='1'"); #id eventu <<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<
$wszyscy = mysqli_fetch_array($wszyscy);
$wszyscytekst= $wszyscy[0];
#########################################################################
$nowydescription=substr_replace($wszyscytekst ,"",-1);
echo "Wszyscy zapisani przed:";
echo $nowydescription;
$ilosccc=mysqli_query($conn,"SELECT   
         CASE WHEN miejsce IS NOT NULL THEN 1 ELSE 0 END + 
         CASE WHEN miejsce2 IS NOT NULL THEN 1 ELSE 0 END + 
         CASE WHEN miejsce3 IS NOT NULL THEN 1 ELSE 0 END + 
		 CASE WHEN miejsce4 IS NOT NULL THEN 1 ELSE 0 END + 
         CASE WHEN miejsce5 IS NOT NULL THEN 1 ELSE 0 END + 
         CASE WHEN miejsce6 IS NOT NULL THEN 1 ELSE 0 END AS ilosc
FROM     dyzur where id='$dyznas'");

#$iloscc = mysqli_fetch_array($ilosccc, MYSQLI_NUM);
#$ilosc=$iloscc[0];
$ilosc=3;
?></p><?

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




mysqli_query($conn,"UPDATE event SET description = '$newlist' WHERE id= '$dyznas';");








?>