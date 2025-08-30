<?php
include("../Connection/Connection.php");

$district=$_GET['did'];
$place=$_GET['pid'];

$selParking = "SELECT * FROM tbl_parkingcenter pc
              INNER JOIN tbl_place p ON pc.place_id = p.place_id
              INNER JOIN tbl_district d ON p.district_id = d.district_id WHERE pc.parkingcenter_status='1' AND true";

if($district != "" && $place == "")
{
    $selParking .= " AND d.district_id = '$district'";
}
 if($district != "" && $place != "")
{
    $selParking .= " AND  p.place_id = '$place'";
}

$parkingResult = $con->query($selParking);
  if ($parkingResult->num_rows > 0) {
?>

<table border="1" cellpadding="5"  >
  <tr>
    <th>SlNo</th>
    <th>Name</th>
    <th>Email</th>
    <th>Contact</th>
    <th>Address</th>
    <th>Photo</th>
    <th>District</th>
    <th>Place</th>
    <th>Rating</th>
    <th>Action</th>
  </tr>
  <?php

      $i = 0;
      while ($row = $parkingResult->fetch_assoc()) {
          $i++;
          ?>
          <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $row['parkingcenter_name']; ?></td>
            <td><?php echo $row['parkingcenter_email']; ?></td>
            <td><?php echo $row['parkingcenter_contact']; ?></td>
            <td><?php echo $row['parkingcenter_address']; ?></td>
            <td>
              <img src="../Assets/Files/parkingcenter/Logo/<?php echo $row['parkingcenter_photo']; ?>" width="80" height="80" />
            </td>
            <td><?php echo $row['district_name']; ?></td>
            <td><?php echo $row['place_name']; ?></td>
            <td>

              <?php
        $average_rating = 0;
        $total_review = 0;
        $query = "SELECT AVG(rating_value) as avg_rate, COUNT(rating_id) as count_rate FROM tbl_rating WHERE parkingcenter_id = '" . $row["parkingcenter_id"] . "'";
        $result = $con->query($query)->fetch_assoc();
        if($result['count_rate']>0)
        {
            $average_rating = $result['avg_rate'];
            $total_review = $result['count_rate'];
        }
        ?>
        <p align="center" style="color:#F96; font-size:20px; margin: 0;">
          <?php
            $full_stars = floor($average_rating);
            $decimal_part = $average_rating - $full_stars;
            for ($s = 1; $s <= 5; $s++) {
                if ($s <= $full_stars) { echo '<i class="fas fa-star" style="color:#FC3"></i>'; }
                else if ($s == ($full_stars + 1) && $decimal_part >= 0.25) { echo '<i class="fas fa-star-half-alt" style="color:#FC3"></i>'; }
                else { echo '<i class="far fa-star" style="color:#999"></i>'; }
            }
          ?>
        </p>
        <div style="text-align:center; font-size:12px; color:#555;">
            <?php echo number_format($average_rating, 1) . ' (' . $total_review . ' reviews)'; ?>
        </div>
            </td>
            <td><a href="ViewMore.php?pid=<?php echo $row['parkingcenter_id']; ?>">View More</a></td>
          </tr>
          <?php
      }
  
  ?>
</table>
<?php
} else {
      ?>
      <tr>
        <td colspan="9" align="center" style="color:red">No Parking Centers Found</td>
      </tr>
      <?php
  }
  ?>