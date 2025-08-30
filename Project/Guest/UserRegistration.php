<?php 
include("../Assets/Connection/Connection.php");

if(isset($_POST['btn_submit'])) {
    $name     = $_POST['txt_name'];
    $email    = $_POST['txt_email'];
    $contact  = $_POST['txt_contact'];
    $address  = $_POST['txt_address'];
    $pswd     = $_POST['txt_pswd'];
    $repswd   = $_POST['txt_repswd'];

    $photo    = $_FILES['file_photo']['name'];
    $tempPhoto= $_FILES['file_photo']['tmp_name'];
    move_uploaded_file($tempPhoto,"../Assets/Files/UserPhoto/".$photo);

  
    $checkQry = "SELECT * FROM tbl_user WHERE user_email='".$email."'";
    $res = $con->query($checkQry);

    if($res->num_rows > 0){
        ?>
        <script>
        alert("This email is already registered. Please use another.");
        </script>
        <?php
    }
    else if($pswd != $repswd){ 
        ?>
        <script>
        alert("Passwords do not match");
        </script>
        <?php
    }
    else {
        $insQuery = "INSERT INTO tbl_user
        (user_name,user_email,user_contact,user_address,user_photo,user_password)
        VALUES ('".$name."','".$email."','".$contact."','".$address."','".$photo."','".$pswd."')";
        
        if($con->query($insQuery)){
            ?>
            <script>
            alert("User registered successfully");
            window.location="UserRegistration.php";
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
<title>User Registration</title>
</head>
<body>
<form method="post" enctype="multipart/form-data" action="" name="form1" id="form1">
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
      <td><input type="text" name="txt_contact" id="txt_contact" required pattern="[0-9]{10}" title="Enter 10 digit number" /></td>
    </tr>
    <tr>
      <td>Address</td>
      <td><textarea name="txt_address" id="txt_address" cols="30" rows="3" required></textarea></td>
    </tr>
    <tr>
      <td>Photo</td>
      <td><input type="file" name="file_photo" id="file_photo" required /></td>
    </tr>
    <tr>
      <td>Password</td>
      <td><input type="password" name="txt_pswd" id="txt_pswd" required /></td>
    </tr>
    <tr>
      <td>Re-Password</td>
      <td><input type="password" name="txt_repswd" id="txt_repswd" required /></td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="SignUp" />
        <input type="reset" value="Cancel" />
      </td>
    </tr>
  </table>
</form>
</body>
</html>
