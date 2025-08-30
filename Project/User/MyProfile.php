<?php
session_start();
include("../Assets/Connection/Connection.php");

$selqry = "SELECT * FROM tbl_user WHERE user_id='" . $_SESSION['uid'] . "'";
$result = $con->query($selqry);
$data = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta charset="utf-8" />
<title>User Profile</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="600" border="1" cellpadding="10">
    <tr>
      <td colspan="2" align="center">
        <img src="../Assets/Files/UserPhoto/<?php echo $data['user_photo']; ?>" 
             alt="User Photo" width="100" height="100" />
      </td>
    </tr>
    <tr>
      <td>Name</td>
      <td><?php echo $data['user_name']; ?></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><?php echo $data['user_email']; ?></td>
    </tr>
    <tr>
      <td>Contact</td>
      <td><?php echo $data['user_contact']; ?></td>
    </tr>
    <tr>
      <td>Address</td>
      <td><?php echo $data['user_address']; ?></td>
    </tr>
    <tr>
      <td align="center" colspan="2">
        <a href="EditProfile.php">Edit Profile</a> |
        <a href="ChangePassword.php">Change Password</a>
      </td>
    </tr>
  </table>
</form>
</body>
</html>
