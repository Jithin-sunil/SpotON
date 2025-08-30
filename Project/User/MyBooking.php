<?php
include("../Assets/Connection/Connection.php");
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <title>MY BOOKINGS</title>
</head>
<body>
    <h3>MY BOOKINGS</h3>
    <?php
    $selBookings = "
        SELECT  * 
        FROM tbl_booking b
        INNER JOIN tbl_slot s ON b.slot_id = s.slot_id
        INNER JOIN tbl_slottype st ON s.slottype_id = st.slottype_id
        INNER JOIN tbl_parkingcenter pc ON s.parkingcenter_id = pc.parkingcenter_id
        INNER JOIN tbl_place p ON pc.place_id = p.place_id
        INNER JOIN tbl_district d ON p.district_id = d.district_id
        WHERE b.user_id = '" . $_SESSION['uid'] . "'
        ORDER BY b.booking_id DESC
    ";
    $bookingResult = $con->query($selBookings);

    while ($bookingData = $bookingResult->fetch_assoc()) {

        $slotFee = $bookingData['slot_fee']; 
        $fromDateTime = $bookingData['booking_from_date'] . " " . $bookingData['booking_from_time'];
        $toDateTime   = ($bookingData['booking_to_date'] && $bookingData['booking_to_time']) 
                        ? $bookingData['booking_to_date'] . " " . $bookingData['booking_to_time']
                        : null;

        if ($toDateTime) {
            $from = new DateTime($fromDateTime);
            $to   = new DateTime($toDateTime);
        } else {
            $from = new DateTime($fromDateTime);
            $to   = new DateTime(); 
        }

        $diffSeconds = $to->getTimestamp() - $from->getTimestamp();
        $diffHours   = ceil($diffSeconds / 3600); 
        if ($diffHours < 0) $diffHours = 0;

        $calculatedAmount = $diffHours * $slotFee;
    ?>
        <table border="1" cellpadding="8" style="width:100%; border-collapse: collapse;">
            <tr>
                <td colspan="8">
                    <h4>Booking ID: #<?php echo $bookingData['booking_id']; ?> | Booking Date: <?php echo $bookingData['booking_date']; ?></h4>
                </td>
            </tr>
            <tr style="background-color: #f2f2f2;">
                <th>SlNo</th>
                <th>Vehicle Number</th>
                <th>Slot Type</th>
                <th>Slot Fee</th>
                <th>From Date</th>
                <th>From Time</th>
                <th>To Date</th>
                <th>To Time</th>
            </tr>
            <tr>
                <td>1</td>
                <td><?php echo $bookingData['booking_vehicle_number']; ?></td>
                <td><?php echo $bookingData['slottype_name']; ?></td>
                <td>₹<?php echo $slotFee; ?>/hr</td>
                <td><?php echo $bookingData['booking_from_date']; ?></td>
                <td><?php echo $bookingData['booking_from_time']; ?></td>
                <td><?php echo $bookingData['booking_to_date'] ?: '-'; ?></td>
                <td><?php echo $bookingData['booking_to_time'] ?: '-'; ?></td>
            </tr>
            <tr style="background-color: #f2f2f2;">
                <td colspan="7" style="text-align: right;"><strong>Booking Amount:</strong></td>
                <td>
                    <?php 
                    if ($bookingData['booking_to_date'] && $bookingData['booking_to_time']) {
                        echo "<strong>" . $calculatedAmount . " ₹</strong>";
                    } else {
                        echo "<strong>Running: " . $calculatedAmount . " ₹ (till now)</strong>";
                    }
                    ?>
                </td>
            </tr>
            <tr>
                <td colspan="8">
                    <strong>Parking Center:</strong><br/>
                    <?php 
                        echo $bookingData['parkingcenter_name'] . "<br>" . 
                             $bookingData['parkingcenter_contact'] . "<br>" . 
                             $bookingData['parkingcenter_address'] . "<br>" . 
                             $bookingData['district_name'] . ", " . $bookingData['place_name']; 
                    ?>
                </td>
            </tr>
            <tr>
                <td colspan="8">
                    <strong>Status:</strong>
                    <?php
                    if ($bookingData['booking_status'] == 1) {
                        echo "Booked";
                    } 
                    else if ($bookingData['booking_status'] == 2) {
                        echo "Awaiting Payment<br/>";
                        echo "<a href='Payment.php?bid=" . $bookingData['booking_id'] . "'>Make Payment</a>";
                    } 
                    else if ($bookingData['booking_status'] == 3) {
                        echo "Paid & Completed<br/>";
                        echo "<a href='Rating.php?pid=" . $bookingData['parkingcenter_id'] . "'>Give Rating</a>";
                    } 
                    else {
                        echo "Unknown Status";
                    }
                    ?>
                </td>
            </tr>
        </table>
        <br />
    <?php
    }
    ?>
</body>
</html>
