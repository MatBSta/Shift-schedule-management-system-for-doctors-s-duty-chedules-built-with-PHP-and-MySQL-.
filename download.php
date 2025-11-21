<?php
$filename = 'dyzury.csv';
#Subject,Start Date,Start Time,
$export_data = unserialize($_POST['export_data']);
#$list = array (
#    array('Subject', 'Start Date', 'Start Time', 'End Date', 'End Time', 'Location' ,'Description')
#);
// file creation
$file = fopen($filename,"w");
#foreach ($list as $line2){
 #fputcsv($file,$line2);
#}
foreach ($export_data as $line){
 fputcsv($file,$line);
}

fclose($file);

// download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv; "); 

readfile($filename);

// deleting file
unlink($filename);
exit();