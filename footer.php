<footer>
<div class="footer">
  <?
  if (!(isset($_SESSION['zalogowany'])) or ($_SESSION['zalogowany']==false)){
?>
  <p>Niezalogowany</p>	
<?	 	 
  }else{ 
  ?>
<p>Zalogowany</p>	
 <?
 }
 ?>  	
</div>
</footer>

