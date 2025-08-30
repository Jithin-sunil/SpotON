<?php
session_start();
include("../Assets/Connection/Connection.php");

// slot_id comes from ViewMore link: ...BookParking.php?sid=##
$slot_id = isset($_GET['sid']) ? $_GET['sid'] : 0;

if (isset($_POST["btn_submit"])) {
    $slot_id   = $_POST['hid_slot']; // keep slot in a hidden field
    $vno       = $_POST['txt_vehicle'];
    $fromdate  = $_POST['txt_date'];      // entering date
    $fromtime  = $_POST['txt_fromtime'];  // entering time (HH:MM)
    $user_id   = $_SESSION['uid'];
    $bookdate  = date('Y-m-d');           // current date
    $status    = 1; // 1 = booked, 2 = completed

    // 1) Get total capacity for this slot
    $totRes = $con->query("SELECT slot_count FROM tbl_slot WHERE slot_id='$slot_id'");
    $totRow = $totRes ? $totRes->fetch_assoc() : null;
    $totalSlots = $totRow ? (int)$totRow['slot_count'] : 0;

    // 2) Count how many bookings have already started and are still active
    // Started means: (booking_from_date < selected) OR (same date AND booking_from_time <= selected time)
    $bookRes = $con->query("
        SELECT COUNT(*) AS active_cnt
        FROM tbl_booking
        WHERE slot_id = '$slot_id'
          AND booking_status = 1
          AND (
                booking_from_date < '$fromdate'
                OR (booking_from_date = '$fromdate' AND booking_from_time <= '$fromtime')
              )
    ");
    $bookRow = $bookRes ? $bookRes->fetch_assoc() : ['active_cnt' => 0];
    $active = (int)$bookRow['active_cnt'];

    if ($totalSlots > 0 && $active < $totalSlots) {
        // 3) Insert booking
        $ins = "
            INSERT INTO tbl_booking
                (user_id, slot_id, booking_vehicle_number, booking_date, booking_from_date, booking_from_time, booking_status)
            VALUES
                ('$user_id', '$slot_id', '$vno', '$bookdate', '$fromdate', '$fromtime', '$status')
        ";
        if ($con->query($ins)) {
            ?>
            <script>
                alert("Booking Successful");
                window.location = "MyBookings.php";
            </script>
            <?php
        } else {
            ?>
            <script>
                alert("Error while booking");
            </script>
            <?php
        }
    } else {
        ?>
        <script>
            alert("No Slots Available at that time");
        </script>
        <?php
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>Book Parking</title>
</head>
<body>
<form method="post" action="">
  <input type="hidden" name="hid_slot" id="hid_slot" value="<?php echo htmlspecialchars($slot_id); ?>" />
  <table border="1" cellpadding="5">
    <tr>
      <td>Vehicle Number</td>
      <td><input type="text" name="txt_vehicle" id="txt_vehicle" required /></td>
    </tr>
    <tr>
      <td>Entering Date</td>
      <td><input type="date" name="txt_date" id="txt_date" required onchange="checkAvailability()" /></td>
    </tr>
    <tr>
      <td>From Time</td>
      <td><input type="time" name="txt_fromtime" id="txt_fromtime" required onchange="checkAvailability()" /></td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <div id="availability" style="font-weight:bold;"></div>
      </td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Book Now" />
      </td>
    </tr>
  </table>
</form>
</body>
</html>
<script src="../Assets/JQ/jQuery.js"></script>
<script>
function checkAvailability() {
  var slot    = document.getElementById('hid_slot').value;
  var date    = document.getElementById('txt_date').value;
  var fromtime= document.getElementById('txt_fromtime').value;

  if (slot !== "" && date !== "" && fromtime !== "") {
    $.ajax({
      url: "../Assets/AjaxPages/AjaxCheckSlot.php",
      data: { slot: slot, date: date, fromtime: fromtime },
      success: function (res) {
        document.getElementById('availability').innerHTML = res;
      }
    });
  }
}
</script>
