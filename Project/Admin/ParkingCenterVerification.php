<?php
include("../Assets/Connection/Connection.php");

// Approve
if (isset($_GET['aid'])) {
    $id = intval($_GET['aid']);
    $upQry = "UPDATE tbl_parkingcenter SET parkingcenter_status=1 WHERE parkingcenter_id=$id";
    if ($con->query($upQry)) {
        ?>
        <script>
        alert("Parking center approved successfully");
        window.location="ParkingCenterVerification.php";
        </script>
        <?php
    }
}

// Reject
if (isset($_GET['rid'])) {
    $id = intval($_GET['rid']);
    $upQry = "UPDATE tbl_parkingcenter SET parkingcenter_status=2 WHERE parkingcenter_id=$id";
    if ($con->query($upQry)) {
        ?>
        <script>
        alert("Parking center rejected");
        window.location="ParkingCenterVerification.php";
        </script>
        <?php
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Parking Center Verification</title>
</head>
<body>

<h3>Pending Parking Centers</h3>
<table border="1" cellpadding="5">
  <tr>
    <th>SI.NO</th>
    <th>Name</th>
    <th>Email</th>
    <th>Contact</th>
    <th>Address</th>
    <th>District</th>
    <th>Place</th>
    <th>Logo</th>
    <th>Proof</th>
    <th>Action</th>
  </tr>
  <?php
  $selQry = "SELECT * FROM tbl_parkingcenter pc
             INNER JOIN tbl_place p ON pc.parkingcenter_place_id = p.place_id
             INNER JOIN tbl_district d ON p.place_district_id = d.district_id
             WHERE pc.parkingcenter_status = 0";
  $i = 0;
  $row = $con->query($selQry);
  while ($data = $row->fetch_assoc()) {
      $i++;
  ?>
  <tr>
    <td><?php echo $i ?></td>
    <td><?php echo $data['parkingcenter_name'] ?></td>
    <td><?php echo $data['parkingcenter_email'] ?></td>
    <td><?php echo $data['parkingcenter_contact'] ?></td>
    <td><?php echo $data['parkingcenter_address'] ?></td>
    <td><?php echo $data['district_name'] ?></td>
    <td><?php echo $data['place_name'] ?></td>
    <td><img src="../Assets/Files/ParkingCenter/Logo/<?php echo $data['parkingcenter_photo'] ?>" width="100" /></td>
    <td><img src="../Assets/Files/ParkingCenter/Proof/<?php echo $data['parkingcenter_proof'] ?>" width="100" /></td>
    <td>
      <a href="ParkingCenterVerification.php?aid=<?php echo $data['parkingcenter_id'] ?>" onclick="return confirm('Accept this parking center?');">Accept</a> |
      <a href="ParkingCenterVerification.php?rid=<?php echo $data['parkingcenter_id'] ?>" onclick="return confirm('Reject this parking center?');">Reject</a>
    </td>
  </tr>
  <?php
  }
  ?>
</table>

<br />

<h3>Accepted Parking Centers</h3>
<table border="1" cellpadding="5">
  <tr>
    <th>SI.NO</th>
    <th>Name</th>
    <th>Email</th>
    <th>Contact</th>
    <th>Address</th>
    <th>District</th>
    <th>Place</th>
    <th>Logo</th>
    <th>Proof</th>
    <th>Action</th>
  </tr>
  <?php
  $selAccepted = "SELECT * FROM tbl_parkingcenter pc
                  INNER JOIN tbl_place p ON pc.parkingcenter_place_id = p.place_id
                  INNER JOIN tbl_district d ON p.place_district_id = d.district_id
                  WHERE pc.parkingcenter_status = 1";
  $j = 0;
  $rowAccepted = $con->query($selAccepted);
  while ($data = $rowAccepted->fetch_assoc()) {
      $j++;
  ?>
  <tr>
    <td><?php echo $j ?></td>
    <td><?php echo $data['parkingcenter_name'] ?></td>
    <td><?php echo $data['parkingcenter_email'] ?></td>
    <td><?php echo $data['parkingcenter_contact'] ?></td>
    <td><?php echo $data['parkingcenter_address'] ?></td>
    <td><?php echo $data['district_name'] ?></td>
    <td><?php echo $data['place_name'] ?></td>
    <td><img src="../Assets/Files/ParkingCenter/Logo/<?php echo $data['parkingcenter_photo'] ?>" width="100" /></td>
    <td><img src="../Assets/Files/ParkingCenter/Proof/<?php echo $data['parkingcenter_proof'] ?>" width="100" /></td>
    <td>
      <a href="ParkingCenterVerification.php?rid=<?php echo $data['parkingcenter_id'] ?>" onclick="return confirm('Reject this parking center?');">Reject</a>
    </td>
  </tr>
  <?php
  }
  ?>
</table>

<br />

<h3>Rejected Parking Centers</h3>
<table border="1" cellpadding="5">
  <tr>
    <th>SI.NO</th>
    <th>Name</th>
    <th>Email</th>
    <th>Contact</th>
    <th>Address</th>
    <th>District</th>
    <th>Place</th>
    <th>Logo</th>
    <th>Proof</th>
    <th>Action</th>
  </tr>
  <?php
  $selRejected = "SELECT * FROM tbl_parkingcenter pc
                  INNER JOIN tbl_place p ON pc.parkingcenter_place_id = p.place_id
                  INNER JOIN tbl_district d ON p.place_district_id = d.district_id
                  WHERE pc.parkingcenter_status = 2";
  $k = 0;
  $rowRejected = $con->query($selRejected);
  while ($data = $rowRejected->fetch_assoc()) {
      $k++;
  ?>
  <tr>
    <td><?php echo $k ?></td>
    <td><?php echo $data['parkingcenter_name'] ?></td>
    <td><?php echo $data['parkingcenter_email'] ?></td>
    <td><?php echo $data['parkingcenter_contact'] ?></td>
    <td><?php echo $data['parkingcenter_address'] ?></td>
    <td><?php echo $data['district_name'] ?></td>
    <td><?php echo $data['place_name'] ?></td>
    <td><img src="../Assets/Files/ParkingCenter/Logo/<?php echo $data['parkingcenter_photo'] ?>" width="100" /></td>
    <td><img src="../Assets/Files/ParkingCenter/Proof/<?php echo $data['parkingcenter_proof'] ?>" width="100" /></td>
    <td>
      <a href="ParkingCenterVerification.php?aid=<?php echo $data['parkingcenter_id'] ?>" onclick="return confirm('Accept this parking center?');">Accept</a>
    </td>
  </tr>
  <?php
  }
  ?>
</table>

</body>
</html>
