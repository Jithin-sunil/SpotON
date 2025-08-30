<?php
include("../Assets/Connection/Connection.php");
session_start();

$selqry = "SELECT * FROM tbl_user WHERE user_id='" . $_SESSION['uid'] . "'";
$row = $con->query($selqry);
$data = $row->fetch_assoc();

if (isset($_POST["btn_save"])) {
    $name    = $_POST["txt_name"];
    $email   = $_POST["txt_email"];
    $contact = $_POST["txt_contact"];
    $address = $_POST["txtarea_address"];

    $checkEmail = "SELECT * FROM tbl_user WHERE user_email='" . $email . "' AND user_id!='" . $_SESSION['uid'] . "'";
    $resEmail = $con->query($checkEmail);

    if ($resEmail->num_rows > 0) {
        ?>
        <script>
            alert("Email already exists. Please use another one.");
        </script>
        <?php
    } else {
        $upqry = "UPDATE tbl_user 
                  SET user_name='" . $name . "',
                      user_email='" . $email . "',
                      user_contact='" . $contact . "',
                      user_address='" . $address . "'
                  WHERE user_id='" . $_SESSION['uid'] . "'";

        if ($con->query($upqry)) {
            ?>
            <script>
                alert("Update successful");
                window.location = "MyProfile.php";
            </script>
            <?php
        } 
    }
}
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta charset="utf-8" />
<title>Edit Profile</title>
</head>

<body>
<form method="post" action="">
  <table border="1" cellpadding="10" width="400">
    <tr>
      <td>Name</td>
      <td><input type="text" name="txt_name" id="txt_name" value="<?php echo $data['user_name']; ?>" required /></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><input type="email" name="txt_email" id="txt_email" value="<?php echo $data['user_email']; ?>" required /></td>
    </tr>
    <tr>
      <td>Contact</td>
      <td><input type="text" name="txt_contact" id="txt_contact" value="<?php echo $data['user_contact']; ?>" required /></td>
    </tr>
    <tr>
      <td>Address</td>
      <td><textarea name="txtarea_address" id="txtarea_address" cols="30" rows="5" required><?php echo $data['user_address']; ?></textarea></td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input type="submit" name="btn_save" id="btn_save" value="Save" />
        <a href="MyProfile.php">Back</a>
      </td>
    </tr>
  </table>
</form>
</body>
</html>
