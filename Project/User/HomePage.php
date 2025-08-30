
<?php
session_start();
include("../Assets/Connection/Connection.php");
$selqry="select * from tbl_user where user_id='".$_SESSION['uid']."'";
$result = $con->query($selqry);
$data=$result->fetch_assoc();
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
Welcome
<?php echo $data['user_name']?>
<a href="MyProfile.php">MyProfile</a>
<a href="ViewParkingCentre.php">ViewParkingCentre</a>
<a href="MyBooking.php">Mybooking</a>
<a href="Complaint.php">Complaint</a>

</body>
</html>