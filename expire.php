<?
if (isset($_SESSION['aktywnosc'])){	
	if (time() - $_SESSION['aktywnosc'] > 600){
    // Create connection
	    session_unset();     // unset $_SESSION variable for the run-time 
	    session_destroy();   // destroy session data in storage
	}else{
		$_SESSION['aktywnosc'] = time(); // update last activity time stamp		
	}
}
?>