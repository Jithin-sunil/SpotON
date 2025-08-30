<?php
include("../Assets/Connection/Connection.php");

$district = "";
$eid = 0;

if (isset($_POST["btn_submit"])) {
    $district = $_POST["txt_dist"];
    $eid = $_POST["txt_eid"];

    if ($eid == 0) {
        // Insert
        $insqry = "INSERT INTO tbl_district(district_name) VALUES ('".$district."')";
        if ($con->query($insqry)) {
            ?>
            <script>
            alert("Inserted Successfully");
            window.location="District.php";
            </script>
            <?php
        }
    } else {
        // Update
        $upQry = "UPDATE tbl_district SET district_name='".$district."' WHERE district_id='".$eid."'";
        if ($con->query($upQry)) {
            ?>
            <script>
            alert("Updated Successfully");
            window.location="District.php";
            </script>
            <?php
        }
    }
}

if (isset($_GET["did"])) {
    $did = intval($_GET["did"]); // safer
    $delqry = "DELETE FROM tbl_district WHERE district_id=".$did;
    if ($con->query($delqry)) {
        ?>
        <script>
        alert("Deleted Successfully");
        window.location="District.php";
        </script>
        <?php
    }
}

if (isset($_GET["eid"])) {
    $eid = intval($_GET["eid"]);
    $seledit = "SELECT * FROM tbl_district WHERE district_id=".$eid;
    $editdata = $con->query($seledit);
    if ($editdata->num_rows > 0) {
        $datarow = $editdata->fetch_assoc();
        $district = $datarow["district_name"];
        $eid = $datarow["district_id"];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>District Management</title>
</head>
<body>

<form method="post" action="">
  <table border="1">
    <tr>
      <td>District</td>
      <td>
        <input type="text" name="txt_dist" id="txt_dist" value="<?php echo $district; ?>" required>
        <input type="hidden" name="txt_eid" id="txt_eid" value="<?php echo $eid; ?>">
      </td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit">
      </td>
    </tr>
  </table>

  <br>

  <table border="1">
    <tr>
      <th>Sl No</th>
      <th>District</th>
      <th>Action</th>
    </tr>
    <?php
    $selqry = "SELECT * FROM tbl_district";
    $result = $con->query($selqry);
    $i = 0;
    while ($data = $result->fetch_assoc()) {
        $i++;
        ?>
        <tr>
          <td><?php echo $i; ?></td>
          <td><?php echo $data["district_name"]; ?></td>
          <td>
            <a href="District.php?eid=<?php echo $data['district_id']; ?>">Edit</a> | 
            <a href="District.php?did=<?php echo $data['district_id']; ?>" onclick="return confirm('Are you sure you want to delete this district?');">Delete</a>
          </td>
        </tr>
        <?php
    }
    ?>
  </table>
</form>

</body>
</html>
