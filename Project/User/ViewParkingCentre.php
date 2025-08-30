<?php
session_start();
include("../Assets/Connection/Connection.php");

$districtQry = "SELECT * FROM tbl_district";
$districtResult = $con->query($districtQry);

$selParking = "SELECT * FROM tbl_parkingcenter pc
              INNER JOIN tbl_place p ON pc.place_id = p.place_id
              INNER JOIN tbl_district d ON p.district_id = d.district_id WHERE pc.parkingcenter_status='1'";


$parkingResult = $con->query($selParking);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>View Parking Centers</title>
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous"/>


</head>
<body>
<form method="post" action="">
  <table border="1" cellpadding="5" >
    <tr>
      <td>District</td>
      <td>
        <select name="sel_district" id="sel_district" onchange="getPlace(this.value),getCenter()">
          <option value="">--Select District--</option>
          <?php while ($row = $districtResult->fetch_assoc()) { ?>
            <option value="<?php echo $row['district_id']; ?>">
              <?php echo $row['district_name']; ?>
            </option>
          <?php } ?>
        </select>
      </td>
      <td>Place</td>
      <td>
        <select name="sel_place" id="sel_place" onChange="getCenter()">
          <option value="">--Select Place--</option>
        </select>
      </td>
     
    </tr>
  </table>
</form>

<br/>
<div id="result">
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
  if ($parkingResult->num_rows > 0) {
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
  } else {
      ?>
      <tr>
        <td colspan="9" align="center">No Parking Centers Found</td>
      </tr>
      <?php
  }
  ?>
</table>
</div>
</body>
</html>
<script src="../Assets/JQ/jQuery.js"></script>

<script>
function getPlace(did) {
    $.ajax({
        url: "../Assets/AjaxPages/AjaxPlace.php?did=" + did,
        success: function(result) {
            $("#sel_place").html(result);
        }
    });
}


function getCenter() {
    var did = document.getElementById("sel_district").value;
    var pid = document.getElementById("sel_place").value;
    $.ajax({
        url: "../Assets/AjaxPages/AjaxSearch.php?did=" + did+"&pid="+pid,
        success: function(result) {
            $("#result").html(result);
        }
    });
}

</script>