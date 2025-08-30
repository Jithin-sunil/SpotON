<?php
session_start();
include("../Assets/Connection/Connection.php");

$selqry = "SELECT * FROM tbl_parkingcentre pc
           INNER JOIN tbl_place p ON pc.place_id = p.place_id
           INNER JOIN tbl_district d ON p.district_id = d.district_id
           WHERE pc.parkingcentre_id = '" . $_SESSION['pid'] . "'";

$result = $con->query($selqry);
$data = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>Parking Centre Profile</title>
</head>
<body>
<form id="form1" name="form1" method="post" action="">
  <table width="600" border="1" cellpadding="10">
    <tr>
      <td colspan="2" align="center">
        <img src="../Assets/Files/ParkingCentre/Logo/<?php echo $data['parkingcentre_photo'] ?>" 
             alt="Logo" width="100" height="100" />
      </td>
    </tr>
    <tr>
      <td>Name</td>
      <td><?php echo $data['parkingcentre_name'] ?></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><?php echo $data['parkingcentre_email'] ?></td>
    </tr>
    <tr>
      <td>Contact</td>
      <td><?php echo $data['parkingcentre_contact'] ?></td>
    </tr>
    <tr>
      <td>Address</td>
      <td><?php echo $data['parkingcentre_address'] ?></td>
    </tr>
    <tr>
      <td>District</td>
      <td><?php echo $data['district_name'] ?></td>
    </tr>
    <tr>
      <td>Place</td>
      <td><?php echo $data['place_name'] ?></td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <a href="EditProfile.php">Edit Profile</a> |
        <a href="ChangePassword.php">Change Password</a>
      </td>
    </tr>
  </table>
</form>
</body>
</html>
