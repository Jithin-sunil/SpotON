<?php
include("../Assets/Connection/Connection.php");

$place = "";
$district = "";
$eid = 0;

if (isset($_POST["btn_submit"])) {
    $district = $_POST["slc_district"];
    $place = $_POST["txt_plc"];
    $eid = $_POST["txt_eid"];

    if ($eid == 0) {
        // Insert
        $insqry = "INSERT INTO tbl_place (place_name, district_id) VALUES ('".$place."', '".$district."')";
        if ($con->query($insqry)) {
            ?>
            <script>
            alert("Inserted successfully");
            window.location="Place.php";
            </script>
            <?php
        }
    } else {
        // Update
        $upQry = "UPDATE tbl_place SET place_name='".$place."', district_id='".$district."' WHERE place_id='".$eid."'";
        if ($con->query($upQry)) {
            ?>
            <script>
            alert("Updated successfully");
            window.location="Place.php";
            </script>
            <?php
        }
    }
}

// Delete
if (isset($_GET["did"])) {
    $did = intval($_GET["did"]);
    $delqry = "DELETE FROM tbl_place WHERE place_id=".$did;
    if ($con->query($delqry)) {
        ?>
        <script>
        alert("Deleted successfully");
        window.location="Place.php";
        </script>
        <?php
    }
}

// Edit
if (isset($_GET["eid"])) {
    $eid = intval($_GET["eid"]);
    $seledit = "SELECT * FROM tbl_place WHERE place_id=".$eid;
    $editdata = $con->query($seledit);
    if ($editdata->num_rows > 0) {
        $row = $editdata->fetch_assoc();
        $place = $row["place_name"];
        $district = $row["district_id"];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>Place Management</title>
</head>
<body>
<form method="post" action="">
  <table border="1">
    <tr>
      <td>District</td>
      <td>
        <select name="slc_district" id="slc_district" required>
          <option value="">Select</option>
          <?php
          $selqry = "SELECT * FROM tbl_district";
          $resopt = $con->query($selqry);
          while ($dataopt = $resopt->fetch_assoc()) {
              ?>
              <option value="<?php echo $dataopt["district_id"]; ?>" 
                <?php if ($district == $dataopt["district_id"]) echo "selected"; ?>>
                <?php echo $dataopt["district_name"]; ?>
              </option>
              <?php
          }
          ?>
        </select>
        <input type="hidden" name="txt_eid" value="<?php echo $eid; ?>">
      </td>
    </tr>
    <tr>
      <td>Place</td>
      <td><input type="text" name="txt_plc" id="txt_plc" value="<?php echo $place; ?>" required /></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" /></td>
    </tr>
  </table>

  <br>

  <table border="1">
    <tr>
      <th>Slno</th>
      <th>District</th>
      <th>Place</th>
      <th>Action</th>
    </tr>
    <?php
    $selqry = "SELECT * FROM tbl_place p INNER JOIN tbl_district d ON p.district_id = d.district_id";
    $result = $con->query($selqry);
    $i = 0;
    while ($data = $result->fetch_assoc()) {
        $i++;
        ?>
        <tr>
          <td><?php echo $i; ?></td>
          <td><?php echo $data["district_name"]; ?></td>
          <td><?php echo $data["place_name"]; ?></td>
          <td>
            <a href="Place.php?eid=<?php echo $data["place_id"]; ?>">Edit</a> | 
            <a href="Place.php?did=<?php echo $data["place_id"]; ?>" onclick="return confirm('Are you sure you want to delete this place?');">Delete</a>
          </td>
        </tr>
        <?php
    }
    ?>
  </table>
</form>
</body>
</html>
