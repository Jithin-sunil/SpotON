<?php
include("../Assets/Connection/Connection.php");
session_start();

$parkingcenter_id = $_SESSION['pid'];

if (isset($_GET['delid'])) {
    $delid = $_GET['delid'];
    $con->query("DELETE FROM tbl_slot WHERE slot_id='$delid' AND parkingcenter_id='$parkingcenter_id'");
    ?>
    <script>
        alert("Deleted Successfully");
        window.location = "Slot.php";
    </script>
    <?php
}

if (isset($_POST["btn_submit"])) {
    $slottype = $_POST['sel_slottype'];
    $count    = $_POST['txt_count'];

    if (!empty($slottype) && !empty($count)) {
        $checkQry = "SELECT * FROM tbl_slot WHERE slottype_id='$slottype' AND parkingcenter_id='$parkingcenter_id'";
        $checkRes = $con->query($checkQry);

        if ($checkRes->num_rows > 0) {
            $upQry = "UPDATE tbl_slot 
                      SET slot_count = slot_count + '$count' 
                      WHERE slottype_id='$slottype' AND parkingcenter_id='$parkingcenter_id'";
            if ($con->query($upQry)) {
                ?>
                <script>
                    alert("Slot updated successfully");
                    window.location = "Slot.php";
                </script>
                <?php
            }
        } else {
            $insqry = "INSERT INTO tbl_slot (slot_count, slottype_id, parkingcenter_id) 
                       VALUES ('$count', '$slottype', '$parkingcenter_id')";
            if ($con->query($insqry)) {
                ?>
                <script>
                    alert("Inserted Successfully");
                    window.location = "Slot.php";
                </script>
                <?php
            } 
        }
    } else {
        ?>
        <script>
            alert("Please fill all fields");
        </script>
        <?php
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>Slot Management</title>
</head>
<body>
<form method="post" action="">
  <table border="1" cellpadding="5">
    <tr>
      <td>Slot Type</td>
      <td>
        <select name="sel_slottype" id="sel_slottype" required>
          <option value="">--Select Slot Type--</option>
          <?php
          $res = $con->query("SELECT * FROM tbl_slottype");
          while ($row = $res->fetch_assoc()) {
          ?>
              <option value="<?php echo $row['slottype_id']; ?>"><?php echo $row['slottype_name']; ?></option>
          <?php
          }
          ?>
        </select>
      </td>
    </tr>
    <tr>
      <td>Count</td>
      <td><input type="number" name="txt_count" id="txt_count" min="1" required /></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" /></td>
    </tr>
  </table>

  <br/>

  <table border="1" cellpadding="5">
    <tr>
      <th>SlNo</th>
      <th>Slot Type</th>
      <th>Count</th>
      <th>Action</th>
    </tr>
    <?php
    $i = 0;
    $selqry = "SELECT *
               FROM tbl_slot s 
               INNER JOIN tbl_slottype st ON s.slottype_id = st.slottype_id 
               WHERE s.parkingcenter_id = '$parkingcenter_id'";
    $result = $con->query($selqry);
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $i++;
    ?>
        <tr>
          <td><?php echo $i; ?></td>
          <td><?php echo $row['slottype_name']; ?></td>
          <td><?php echo $row['slot_count']; ?></td>
          <td><a href="?delid=<?php echo $row['slot_id']; ?>" onclick="return confirm('Are you sure you want to delete this slot?')">Delete</a></td>
        </tr>
    <?php
        }
    } else {
    ?>
        <tr><td colspan="4" align="center">No slots added yet.</td></tr>
    <?php
    }
    ?>
  </table>
</form>
</body>
</html>
