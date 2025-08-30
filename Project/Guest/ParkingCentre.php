<?php
include("../Assets/Connection/Connection.php");

if (isset($_POST['btn_submit'])) {
    $name = $_POST['txt_name'];
    $email = $_POST['txt_email'];
    $contact = $_POST['txt_contact'];
    $address = $_POST['txt_address'];
    $district = $_POST['sel_district'];
    $place = $_POST['sel_place'];
    $password = $_POST['txt_password'];
    $re_password = $_POST['txt_repass'];

    // File upload - Photo
    $photo = $_FILES["file_photo"]["name"];
    $path_photo = $_FILES["file_photo"]["tmp_name"];
    move_uploaded_file($path_photo, "../Assets/Files/ParkingCentre/Logo/" . $photo);

    // File upload - Proof
    $proof = $_FILES["file_proof"]["name"];
    $path_proof = $_FILES["file_proof"]["tmp_name"];
    move_uploaded_file($path_proof, "../Assets/Files/ParkingCentre/Proof/" . $proof);

    if ($password == $re_password) {
        // Check duplicate email
        $selQry = "SELECT * FROM tbl_parkingcenter WHERE parkingcenter_email = '" . $email . "'";
        $res = $con->query($selQry);
        if ($res->num_rows > 0) {
            ?>
            <script>
                alert("This email address is already registered.");
            </script>
            <?php
        } else {
            // Insert query as per DB
            $insQry = "INSERT INTO tbl_parkingcenter(
                           parkingcenter_name, 
                           parkingcenter_email, 
                           parkingcenter_contact, 
                           parkingcenter_address, 
                           parkingcenter_password, 
                           parkingcenter_photo, 
                           parkingcenter_proof, 
                           place_id
                       ) VALUES (
                           '".$name."',
                           '".$email."',
                           '".$contact."',
                           '".$address."',
                           '".$password."',
                           '".$photo."',
                           '".$proof."',
                           '".$place."'
                       )";
            if ($con->query($insQry)) {
                ?>
                <script>
                    alert("Registration Successful. Please wait for admin verification.");
                    window.location = "ParkingCentre.php";
                </script>
                <?php
            }
        }
    } else {
        ?>
        <script>
            alert("Passwords do not match.");
        </script>
        <?php
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Parking Centre Registration</title>
</head>
<body>
<form action="" method="post" enctype="multipart/form-data" name="form1" id="form1">
  <table border="1" cellpadding="5">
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
      <td><input type="text" name="txt_contact" id="txt_contact" required pattern="[0-9]{10}" title="Please enter a valid 10-digit phone number" /></td>
    </tr>
    <tr>
      <td>Address</td>
      <td><textarea name="txt_address" id="txt_address" cols="30" rows="4" required></textarea></td>
    </tr>
    <tr>
      <td>District</td>
      <td>
        <select name="sel_district" id="sel_district" onChange="getPlace(this.value)" required>
          <option value="">--Select District--</option>
          <?php
          $selQryDist = "SELECT * FROM tbl_district";
          $rowDist = $con->query($selQryDist);
          while ($dataDist = $rowDist->fetch_assoc()) {
          ?>
            <option value="<?php echo $dataDist['district_id'] ?>"><?php echo $dataDist['district_name'] ?></option>
          <?php
          }
          ?>
        </select>
      </td>
    </tr>
    <tr>
      <td>Place</td>
      <td>
        <select name="sel_place" id="sel_place" required>
          <option value="">--Select Place--</option>
        </select>
      </td>
    </tr>
    <tr>
      <td>Photo</td>
      <td><input type="file" name="file_photo" id="file_photo" required /></td>
    </tr>
    <tr>
      <td>Proof</td>
      <td><input type="file" name="file_proof" id="file_proof" required /></td>
    </tr>
    <tr>
      <td>Password</td>
      <td><input type="password" name="txt_password" id="txt_password" required /></td>
    </tr>
    <tr>
      <td>Confirm Password</td>
      <td><input type="password" name="txt_repass" id="txt_repass" required /></td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
        <input type="reset" name="btn_reset" id="btn_reset" value="Cancel" />
      </td>
    </tr>
  </table>
</form>
</body>
<script src="../Assets/JQ/jQuery.js"></script>
<script>
    function getPlace(did) {
        $.ajax({
            url: "../Assets/Ajaxpages/AjaxPlace.php?did=" + did,
            success: function(html) {
                $("#sel_place").html(html);
            }
        });
    }
</script>
</html>
