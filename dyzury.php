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
<title>Dyżury</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="style.css">
<body>

<div class="topnav">
  <a href="zapis">Zapis</a>
  <a class="active" href="dyzury">Dyżury</a>
  <a href="zamiana">Wymiany</a>
<div class="login-container">
    <form action="wyloguj.php" method="post">
     <button class="button button2" type="submit" name ="logout">Wyloguj</button>
    </form>
  </div>
 </div>
 <p></p><p></p>
 


<?php 
$con = mysqli_connect("serwer1943465.home.pl", "31622916_lekarze", "A+taxhQS3M3", "31622916_lekarze");  
mysqli_query($con,'set names utf8');
$lekarz = $_SESSION['id'];
?>

<div class="container">
<h2>Najbliższe dyżury:</h2>
<div class="responsive">	
<form method='post' action='download.php'>     
<table class="table striped bordered">
<thead>
<tr class="theme">
                    <th>Data od:</th>
					<th>Godzina od:</th>
                    <th>Data do:</th>
					<th>Godzina do:</th>
                    <th>Miejsce</th>
					<th>Zapisani</th>
                </tr>
				</thead>
				<tbody>
            <?php 
			$currentDate = date('Y-m-d');
			#$currentDateTime = date('Y-m-d H:i:s');
			#echo $currentDateTime;
			
			$query ="SELECT  'Dyżur' as Subject, DATE_FORMAT(start_date,'%m/%d/%Y') AS 'Start Date', TIME_FORMAT(start_date,'%H:%i:%s') AS 'Start Time',
			DATE_FORMAT(end_date,'%m/%d/%Y') AS 'End Date', TIME_FORMAT(end_date,'%H:%i:%s') AS 'End Time',title AS 'Location', description AS 'Description' 
			FROM events where 
			start_date>='$currentDate' 
			and (owner ='$lekarz' or owner2='$lekarz' or owner3 ='$lekarz' or owner4 ='$lekarz' or owner5 ='$lekarz' or owner6 ='$lekarz') ORDER BY start_date asc";
            $result = mysqli_query($con,$query);
            $user_arr = array();
			$user_arr[] = array('Subject', 'Start Date', 'Start Time', 'End Date', 'End Time', 'Location' ,'Description');

            while($row = mysqli_fetch_array($result)){
				$row[0]=['Subject','Start','Date','Start Time','End Date','End Time','Location','Description'];
                $data1 = $row['Subject'];
				$data2 = $row['Start Date'];
				$data3 = $row['Start Time'];
				$data4 = $row['End Date'];
				$data5 = $row['End Time'];
				$data6 = $row['Location'];
				$data7 = $row['Description'];
                $user_arr[] = array($data1,$data2,$data3,$data4,$data5,$data6,$data7);
            ?>
                <tr>
                    <td><?php echo $data2; ?></td>
					<td><?php echo $data3; ?></td>
                    <td><?php echo $data4; ?></td>
					<td><?php echo $data5; ?></td>
                    <td><?php echo $data6; ?></td>
					<td><?php echo $data7; ?></td>
                </tr>
            <?php
            }
            ?>
			 </tbody>
            </table>
			</div>
            <?php 
            $serialize_user_arr = serialize($user_arr);
			mysqli_free_result($result);
mysqli_close($con);
            ?>
            <textarea name='export_data' style='display: none;'><?php echo $serialize_user_arr; ?></textarea>
			<p></p>
			<input type='submit' value='Export do pliku' name='Export'>
            </form>
	</div>
	 <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap-theme.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/js/bootstrap.min.js"></script>

<link rel="stylesheet" href="css/calendar.css">
<div class="container">	
	<div class="page-header">
		<div class="pull-right form-inline">
			<div class="btn-group">
				<button class="btn btn-primary" data-calendar-nav="prev"><< Poprzedni</button>
				<button class="btn btn-default" data-calendar-nav="today">Dziś</button>
				<button class="btn btn-primary" data-calendar-nav="next">Następny >></button>
			</div>
			<div class="btn-group">
				<button class="btn btn-warning active" data-calendar-view="month">Miesiąc</button>
				<button class="btn btn-warning" data-calendar-view="week">Tydzień</button>
			</div>
		</div>
		<h3></h3>
	</div>
	<div class="row">
		<div class="col-md-9">
			<div id="showEventCalendar"></div>
		</div>
	</div>	
</div>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/underscore.js/1.8.3/underscore-min.js"></script>
<script type="text/javascript" src="js/calendar.js"></script>
<script type="text/javascript" src="js/events.js"></script>
</div>
</div>	
</body>
</html>