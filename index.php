<?
if(session_status()!=PHP_SESSION_ACTIVE){
 session_start();
}
if((isset($_SESSION['zalogowany'])) && ($_SESSION['zalogowany']==true)){
				header('Location: zapis');
				exit();					
}else if ((!isset($_SESSION['zalogowany'])) && ($_SESSION['zalogowany']==false))
	{
}
?>
<!DOCTYPE html>
<html lang="pl-PL">
<title>Lekarze</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta charset="utf-8">
<link rel="stylesheet" href="style.css">
<body>
<?
require('expire.php');
//include_once('tracking.php');
		?>
	
<div class="topnav">
  <a class="active" href="">Strona główna</a>
<div class="login-container">
    <form action="zaloguj.php" method="post">
      <input type="text" placeholder="Login" name="user" required>
      <input type="password" placeholder="Hasło" name="pasw" autocomplete="off" required >
      <button class="button button1" type="submit" name ="login">Zaloguj</button>
    </form>
  </div>
 </div>
<?		
if(isset($_SESSION['blad']) && ($_SESSION['blad']==true)){
?>
<div class="alert">
  <span class="closebtn" onclick="this.parentElement.style.display='none';">&times;</span> 
  <strong>Uwaga!</strong> Niepoprawne dane logowania.
</div>
<?		
}
?>
<table >
    <tr>
        <th>Login</th>
		<th>Hasło</th>
    </tr>
    <tr>
        <td>Piotr</td>
		<td>Kiedrowski</td>
    </tr>
    <tr>
        <td>grad</td>
		<td>grad</td>
    </tr>
    <tr>
         <td>Tomasz</td>
		<td>Talaśka</td>
    </tr>
    <tr>
        <td>Maciej</td>
		<td>Walkowak</td>
    </tr>
    <tr>
        <td>Ireneusz</td>
		<td>Olszewski</td>
    </tr>
    <tr>
        <td>Jakub</td>
		<td>Gierszeski</td>
    </tr>
    <tr>
        <td>Maciej</td>
		<td>Kwiatkoski</td>
    </tr>
</table>
<?
include('footer.php'); ?>
</body>
</html>
