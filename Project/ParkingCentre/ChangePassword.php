<?php
session_start();
include("../Assets/Connection/Connection.php");

if (isset($_POST["btn_save"])) {
    $oldpswd = $_POST['txt_oldpassword'];
    $newpswd = $_POST['txt_newpassword'];
    $cnfmpswd = $_POST['txt_confirmpassword'];

    $selqry = "SELECT parkingcentre_password FROM tbl_parkingcentre WHERE parkingcentre_id = '" . $_SESSION['pid'] . "'";
    $row = $con->query($selqry);

    if ($row->num_rows > 0) {
        $data = $row->fetch_assoc();
        $password = $data['parkingcentre_password'];

        if ($password == $oldpswd) {
            if ($newpswd == $cnfmpswd) {
                if ($newpswd != $oldpswd) { 
                    $updatePassword = "UPDATE tbl_parkingcentre 
                                       SET parkingcentre_password = '$newpswd' 
                                       WHERE parkingcentre_id = '" . $_SESSION['pid'] . "'";
                    if ($con->query($updatePassword)) {
                        ?>
                        <script>
                            alert("Password updated successfully");
                            window.location = "MyProfile.php";
                        </script>
                        <?php
                    } else {
                        ?>
                        <script>
                            alert("Error while updating password");
                            window.location = "ChangePassword.php";
                        </script>
                        <?php
                    }
                } else {
                    ?>
                    <script>
                        alert("New password cannot be the same as the old password");
                        window.location = "ChangePassword.php";
                    </script>
                    <?php
                }
            } else {
                ?>
                <script>
                    alert("New and confirm passwords do not match");
                    window.location = "ChangePassword.php";
                </script>
                <?php
            }
        } else {
            ?>
            <script>
                alert("Old password is incorrect");
                window.location = "ChangePassword.php";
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
    <title>Change Password</title>
</head>
<body>
<form method="post" action="">
    <table border="1" width="400" cellpadding="10">
        <tr>
            <td>Old Password</td>
            <td><input required type="password" name="txt_oldpassword" /></td>
        </tr>
        <tr>
            <td>New Password</td>
            <td><input required type="password" name="txt_newpassword" /></td>
        </tr>
        <tr>
            <td>Confirm Password</td>
            <td><input required type="password" name="txt_confirmpassword" /></td>
        </tr>
        <tr>
            <td colspan="2" align="center">
                <input type="submit" name="btn_save" value="Save" />
                <a href="MyProfile.php">Back</a>
            </td>
        </tr>
    </table>
</form>
</body>
</html>
