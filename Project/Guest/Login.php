<?php
include("../Assets/Connection/Connection.php");
session_start();

if (isset($_POST['btn_submit'])) {
    $email = $_POST['txt_email'];
    $password = $_POST['txt_password'];

    // Admin Login
    $selectAdmin = "SELECT * FROM tbl_admin 
                    WHERE admin_email='" . $email . "' 
                    AND admin_password='" . $password . "'";
    $resAdmin = $con->query($selectAdmin);

    // Parking Centre Login
    $selectParking = "SELECT * FROM tbl_parkingcenter 
                      WHERE parkingcenter_email='" . $email . "' 
                      AND parkingcenter_password='" . $password . "'";
    $resParking = $con->query($selectParking);

    // User Login
    $selectUser = "SELECT * FROM tbl_user 
                   WHERE user_email='" . $email . "' 
                   AND user_password='" . $password . "'";
    $resUser = $con->query($selectUser);

    if ($dataAdmin = $resAdmin->fetch_assoc()) {
        $_SESSION['aid'] = $dataAdmin['admin_id'];
        header("location:../Admin/HomePage.php");

    } else if ($dataParking = $resParking->fetch_assoc()) {
        if ($dataParking['parkingcenter_status'] == 1) {
            $_SESSION['pid'] = $dataParking['parkingcenter_id'];
            header("location:../ParkingCentre/HomePage.php");
        } else if ($dataParking['parkingcenter_status'] == 2) {
            ?>
            <script>
                alert('Your parking centre account has been rejected.');
            </script>
            <?php
        } else {
            ?>
            <script>
                alert('Your parking centre account is pending verification.');
            </script>
            <?php
        }

    } else if ($dataUser = $resUser->fetch_assoc()) {
        $_SESSION['uid'] = $dataUser['user_id'];
        header("location:../User/HomePage.php");

    } else {
        ?>
        <script>
            alert("Invalid Credentials");
            window.location = "Login.php";
        </script>
        <?php
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>Login</title>
</head>
<body>
<form id="form1" name="form1" method="post" action="">
  <table border="1" cellpadding="5">
    <tr>
      <td>Email</td>
      <td><input type="email" name="txt_email" id="txt_email" required /></td>
    </tr>
    <tr>
      <td>Password</td>
      <td><input type="password" name="txt_password" id="txt_password" required /></td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Login" />
      </td>
    </tr>
  </table>
</form>
</body>
</html>
