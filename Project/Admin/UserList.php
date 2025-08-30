<?php
include("../Assets/Connection/Connection.php");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>User List</title>
</head>
<body>

<table border="1" cellpadding="5" width="900">
  <tr>
    <th>SlNo</th>
    <th>Name</th>
    <th>Email</th>
    <th>Photo</th>
    <th>Address</th>
    <th>Contact</th>
   
  </tr>
  <?php
  $selqry = "SELECT * FROM tbl_user ";
  $result = $con->query($selqry);
  $i = 0;
  while ($data = $result->fetch_assoc()) { 
      $i++;
      ?>
      <tr>
        <td><?php echo $i; ?></td>
        <td><?php echo $data['user_name']; ?></td>
        <td><?php echo $data['user_email']; ?></td>
        <td>
          <img src="../Assets/Files/User/<?php echo $data['user_photo']; ?>" width="80" height="80" alt="User Photo">
        </td>
        <td><?php echo $data['user_address']; ?></td>
        <td><?php echo $data['user_contact']; ?></td>
        
      </tr>
      <?php
  }
  ?>
</table>

</body>
</html>
