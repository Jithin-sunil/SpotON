<?php
include("../Connection/Connection.php");

$slot_id  = $_GET['slot'] ?? '';
$date     = $_GET['date'] ?? '';
$fromtime = $_GET['fromtime'] ?? '';

if ($slot_id === '' || $date === '' || $fromtime === '') {
    echo "<span style='color:#999;'>Select date & time</span>";
    exit;
}

$slotQry = "SELECT slot_count FROM tbl_slot WHERE slot_id='$slot_id'";
$resSlot = $con->query($slotQry);
$rowSlot = $resSlot ? $resSlot->fetch_assoc() : null;
$totalSlots = $rowSlot ? (int)$rowSlot['slot_count'] : 0;

$bookQry = "
    SELECT COUNT(*) AS active_cnt
    FROM tbl_booking
    WHERE slot_id = '$slot_id'
      AND booking_status = 1
      AND (
            booking_from_date < '$date'
            OR (booking_from_date = '$date' AND booking_from_time <= '$fromtime')
          )
";
$resBook = $con->query($bookQry);
$booked  = $resBook ? (int)$resBook->fetch_assoc()['active_cnt'] : 0;

$available = $totalSlots - $booked;

if ($totalSlots <= 0) {
    echo "<span style='color:red;'>No capacity</span>";
} else if ($available > 0) {
    echo "<span style='color:green;'>Available Slots: {$available}</span>";
} else {
    echo "<span style='color:red;'>No Slots Available</span>";
}
