<?
$echo = "jd kurwe";
$conn = mysqli_connect("serwer1943465.home.pl", "31622916_lekarze", "", "31622916_lekarze");  
$lowerdate=mysqli_query($conn,"select data from dyzur where (dyzur.id='$aaa' or dyzur.id='$leknastu')
order by data asc limit 1");


?>