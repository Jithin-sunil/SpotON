<?php
include("../Assets/Connection/Connection.php");

$slottype = "";
$eid = 0;

if (isset($_POST["btn_submit"])) {
    $slottype = $_POST["txt_slottype"];
    $eid = $_POST["txt_eid"];

    if ($eid == 0) {
        // Insert
        $insqry = "INSERT INTO tbl_slottype (slottype_name) VALUES ('".$slottype."')";
        if ($con->query($insqry)) {
            ?>
            <script>
            alert("Inserted Successfully");
            window.location="SlotType.php";
            </script>
            <?php
        }
    } else {
        // Update
        $upQry = "UPDATE tbl_slottype SET slottype_name='".$slottype."' WHERE slottype_id=".$eid;
        if ($con->query($upQry)) {
            ?>
            <script>
            alert("Updated Successfully");
            window.location="SlotType.php";
            </script>
            <?php
        }
    }
}

// Delete
if (isset($_GET["did"])) {
    $did = intval($_GET["did"]);
    $delqry = "DELETE FROM tbl_slottype WHERE slottype_id=".$did;
    if ($con->query($delqry)) {
        ?>
        <script>
        alert("Deleted Successfully");
        window.location="SlotType.php";
        </script>
        <?php
    }
}

// Edit
if (isset($_GET["eid"])) {
    $eid = intval($_GET["eid"]);
    $seledit = "SELECT * FROM tbl_slottype WHERE slottype_id=".$eid;
    $editdata = $con->query($seledit);
    if ($editdata->num_rows > 0) {
        $datarow = $editdata->fetch_assoc();
        $slottype = $datarow["slottype_name"];
        $eid = $datarow["slottype_id"];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>Slot Type Management</title>
</head>
<body>

<form method="post" action="SlotType.php">
  <table border="1">
    <tr>
      <td>Slot Type</td>
      <td>
        <input type="text" name="txt_slottype" id="txt_slottype" value="<?php echo $slottype; ?>" required>
        <input type="hidden" name="txt_eid" id="txt_eid" value="<?php echo $eid; ?>">
      </td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit">
      </td>
    </tr>
  </table>

  <br />

  <table border="1">
    <tr>
      <th>Sl No</th>
      <th>Slot Type</th>
      <th>Action</th>
    </tr>
    <?php
    $selqry = "SELECT * FROM tbl_slottype";
    $result = $con->query($selqry);
    $i = 0;
    while ($data = $result->fetch_assoc()) {
        $i++;
        ?>
        <tr>
          <td><?php echo $i; ?></td>
          <td><?php echo $data["slottype_name"]; ?></td>
          <td>
            <a href="SlotType.php?eid=<?php echo $data['slottype_id']; ?>">Edit</a> | 
            <a href="SlotType.php?did=<?php echo $data['slottype_id']; ?>" onclick="return confirm('Are you sure you want to delete this slot type?');">Delete</a>
          </td>
        </tr>
        <?php
    }
    ?>
  </table>
</form>
</body>
</html>
