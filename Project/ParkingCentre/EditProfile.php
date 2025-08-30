<?php
include("../Assets/Connection/Connection.php");
session_start();

$selqry = "SELECT * FROM tbl_parkingcentre WHERE parkingcentre_id = '" . $_SESSION['pid'] . "'";
$row = $con->query($selqry);
$data = $row->fetch_assoc();

if (isset($_POST["btn_save"])) {
    $name = $_POST["txt_name"];
    $email = $_POST["txt_email"];
    $contact = $_POST["txt_contact"];
    $address = $_POST["txtarea_address"];

    $checkEmail = "SELECT * FROM tbl_parkingcentre 
                   WHERE parkingcentre_email = '$email' 
                   AND parkingcentre_id != '" . $_SESSION['pid'] . "'";
    $resCheck = $con->query($checkEmail);

    if ($resCheck->num_rows > 0) {
        ?>
        <script>
            alert("This email is already registered with another parking centre.");
        </script>
        <?php
    } else {
        $upqry = "UPDATE tbl_parkingcentre SET 
                    parkingcentre_name = '$name',
                    parkingcentre_email = '$email',
                    parkingcentre_contact = '$contact',
                    parkingcentre_address = '$address'
                  WHERE parkingcentre_id = '" . $_SESSION['pid'] . "'";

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
<html>
<head>
<meta charset="utf-8" />
<title>Edit Parking Centre Profile</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="400" border="1" cellpadding="10">
    <tr>
      <td>Name</td>
      <td><input type="text" name="txt_name" id="txt_name" value="<?php echo $data['parkingcentre_name'] ?>" required /></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><input type="email" name="txt_email" id="txt_email" value="<?php echo $data['parkingcentre_email'] ?>" required /></td>
    </tr>
    <tr>
      <td>Contact</td>
      <td><input type="text" name="txt_contact" id="txt_contact" value="<?php echo $data['parkingcentre_contact'] ?>" required pattern="[0-9]{10}" title="Enter valid 10-digit number" /></td>
    </tr>
    <tr>
      <td>Address</td>
      <td><textarea name="txtarea_address" id="txtarea_address" cols="30" rows="5" required><?php echo $data['parkingcentre_address'] ?></textarea></td>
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
