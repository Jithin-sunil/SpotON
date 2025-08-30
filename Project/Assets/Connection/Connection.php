<?php
$Servername = "localhost";
$Username = "root";
$Password = "";
$Database = "db_spoton";
$con = mysqli_connect($Servername,$Username,$Password,$Database);
if(!$con)
{ 
  echo "Connection Failed";
}
?>