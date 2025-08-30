<?php
session_start();
include("../Assets/Connection/Connection.php");

$pid = $_GET['pid'] ?? 0;

$selParking = "SELECT *
               FROM tbl_parkingcenter pc
               INNER JOIN tbl_place p ON pc.place_id = p.place_id
               INNER JOIN tbl_district d ON p.district_id = d.district_id
               WHERE pc.parkingcenter_id = '$pid'";
$resParking = $con->query($selParking);
$parking = $resParking->fetch_assoc();

$slotQry = "SELECT *
            FROM tbl_slot s
            INNER JOIN tbl_slottype st ON s.slottype_id = st.slottype_id
            WHERE s.parkingcenter_id = '$pid'";
$slotRes = $con->query($slotQry);

// rating
$query = "SELECT AVG(rating_value) as avg_rate, COUNT(rating_id) as count_rate 
          FROM tbl_rating 
          WHERE parkingcenter_id = '$pid'";
$result = $con->query($query)->fetch_assoc();
$average_rating = $result['avg_rate'] ?? 0;
$total_review = $result['count_rate'] ?? 0;

// reviews
$reviewQry = "SELECT * 
              FROM tbl_rating r 
              INNER JOIN tbl_user u ON r.user_id = u.user_id
              WHERE r.parkingcenter_id='$pid'";
$reviewRes = $con->query($reviewQry);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>Parking Center Details</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>

<h2 align="center">Parking Center Details</h2>

<table border="1" cellpadding="8"  width="60%" align="center">
  <tr>
    <td colspan="2" align="center">
      <img src="../Assets/Files/ParkingCentre/Logo/<?php echo $parking['parkingcenter_photo']; ?>" width="150" height="150" />
      <h3><?php echo $parking['parkingcenter_name']; ?></h3>
    </td>
  </tr>
  <tr>
    <th>Email</th>
    <td><?php echo $parking['parkingcenter_email']; ?></td>
  </tr>
  <tr>
    <th>Contact</th>
    <td><?php echo $parking['parkingcenter_contact']; ?></td>
  </tr>
  <tr>
    <th>Address</th>
    <td><?php echo $parking['parkingcenter_address']; ?></td>
  </tr>
  <tr>
    <th>District</th>
    <td><?php echo $parking['district_name']; ?></td>
  </tr>
  <tr>
    <th>Place</th>
    <td><?php echo $parking['place_name']; ?></td>
  </tr>
</table>

<br/>

<h3 align="center">Available Slots</h3>
<table border="1" cellpadding="8"   align="center">
  <tr>
    <th>Sl.No</th>
    <th>Slot Type</th>
    <th>Total Count</th>
    <th>Action</th>
  </tr>
  <?php
  if ($slotRes->num_rows > 0) {
      $i = 0;
      while ($row = $slotRes->fetch_assoc()) {
          $i++;
          ?>
          <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $row['slottype_name']; ?></td>
            <td><?php echo $row['slot_count']; ?></td>
            <td><a href="BookParking.php?pid=<?php echo $pid; ?>&slotid=<?php echo $row['slot_id']; ?>">Book Now</a></td>
          </tr>
          <?php
      }
  } else {
      echo "<tr><td colspan='4' align='center'>No slots available</td></tr>";
  }
  ?>
</table>

<br/>

<h3 align="center">Ratings & Reviews</h3>
<table border="1" cellpadding="8"   align="center">
  <tr>
    <td align="center">
      <?php
      if ($total_review > 0) {
          $full_stars = floor($average_rating);
          $decimal_part = $average_rating - $full_stars;
          for ($s = 1; $s <= 5; $s++) {
              if ($s <= $full_stars) { echo '<i class="fas fa-star" style="color:#FC3;"></i>'; }
              else if ($s == ($full_stars + 1) && $decimal_part >= 0.25) { echo '<i class="fas fa-star-half-alt" style="color:#FC3;"></i>'; }
              else { echo '<i class="far fa-star" style="color:#999;"></i>'; }
          }
          echo "<br/>".number_format($average_rating, 1)." (".$total_review." reviews)";
      } else {
          echo "No ratings yet.";
      }
      ?>
    </td>
  </tr>
</table>

<?php if ($total_review > 0) { ?>
<br/>
<h4 align="center">User Reviews</h4>
<table border="1" cellpadding="8"   align="center">
  <tr>
    <th>User</th>
    <th>Rating</th>
    <th>Review</th>
  </tr>
  <?php while ($rev = $reviewRes->fetch_assoc()) { ?>
  <tr>
    <td><?php echo $rev['user_name']; ?></td>
    <td>
      <?php 
      for ($i = 1; $i <= 5; $i++) {
          if ($i <= $rev['rating_value']) echo "<i class='fas fa-star' style='color:#FC3;'></i>";
          else echo "<i class='far fa-star' style='color:#999;'></i>";
      }
      ?>
    </td>
    <td><?php echo $rev['rating_content']; ?></td>
  </tr>
  <?php } ?>
</table>
<?php } ?>

</body>
</html>
