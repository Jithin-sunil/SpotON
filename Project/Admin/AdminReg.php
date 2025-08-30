<?php
include("../Assets/Connection/Connection.php");

if (isset($_POST["btn_submit"])) {
    $name     = $_POST["txt_name"];
    $email    = $_POST["txt_email"];
    $contact  = $_POST["txt_contact"];
    $password = $_POST["txt_password"];

    $insqry = "INSERT INTO tbl_admin (admin_name, admin_email, admin_contact, admin_password) 
               VALUES ('".$name."', '".$email."', '".$contact."', '".$password."')";

    if ($con->query($insqry)) {
        ?>
        <script>
        alert("Inserted Successfully");
        window.location="AdminReg.php";
        </script>
        <?php
    }
}

// Delete functionality
if (isset($_GET["did"])) {
    $did = intval($_GET["did"]);
    $delqry = "DELETE FROM tbl_admin WHERE admin_id=".$did;
    if ($con->query($delqry)) {
        ?>
        <script>
        alert("Deleted Successfully");
        window.location="AdminReg.php";
        </script>
        <?php
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>Admin Registration</title>
</head>

<body>
<form method="post" action="">
  <table border="1">
    <tr>
      <td>Name</td>
      <td><input type="text" name="txt_name" id="txt_name" required /></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><input type="email" name="txt_email" id="txt_email" required /></td>
    </tr>
    <tr>
      <td>Contact</td>
      <td><input type="text" name="txt_contact" id="txt_contact" required /></td>
    </tr>
    <tr>
      <td>Password</td>
      <td><input type="password" name="txt_password" id="txt_password" required /></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" /></td>
    </tr>
  </table>

  <br>

  <table border="1">
    <tr>
      <th>Sl No</th>
      <th>Name</th>
      <th>Email</th>
      <th>Contact</th>
      <th>Password</th>
      <th>Action</th>
    </tr>
    <?php
    $selqry = "SELECT * FROM tbl_admin";
    $result = $con->query($selqry);
    $i = 0;
    while ($data = $result->fetch_assoc()) {
        $i++;
        ?>
        <tr>
          <td><?php echo $i; ?></td>
          <td><?php echo $data["admin_name"]; ?></td>
          <td><?php echo $data["admin_email"]; ?></td>
          <td><?php echo $data["admin_contact"]; ?></td>
          <td><?php echo $data["admin_password"]; ?></td>
          <td>
            <a href="AdminReg.php?did=<?php echo $data['admin_id']; ?>" 
               onclick="return confirm('Are you sure you want to delete this admin?');">
               Delete
            </a>
          </td>
        </tr>
        <?php
    }
    ?>
  </table>
</form>
</body>
</html>
