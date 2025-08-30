<?php
session_start();
include("../Assets/Connection/Connection.php");

$parkingcenter_id = $_SESSION['pid']; 

if (isset($_GET['close'])) {
    $booking_id = $_GET['close'];

    $sel = "SELECT *
            FROM tbl_booking b
            INNER JOIN tbl_slot s ON b.slot_id = s.slot_id
            WHERE b.booking_id = '$booking_id'";
    $res = $con->query($sel);
    if ($row = $res->fetch_assoc()) {
        $fromDateTime = $row['booking_from_date'] . " " . $row['booking_from_time'];
        $toDateTime   = date("Y-m-d H:i:s");

        $from = new DateTime($fromDateTime);
        $to   = new DateTime($toDateTime);

        $diffSeconds = $to->getTimestamp() - $from->getTimestamp();
        $diffHours   = ceil($diffSeconds / 3600);
        if ($diffHours < 0) $diffHours = 0;

        $amount = $diffHours * $row['slot_fee'];

        $upd = "UPDATE tbl_booking 
                SET booking_to_date = '" . date("Y-m-d") . "', 
                    booking_to_time = '" . date("H:i:s") . "',
                    booking_amount  = '$amount',
                    booking_status  = 2
                WHERE booking_id = '$booking_id'";
        $con->query($upd);
    }
    header("Location: ViewBooking.php");
}

$selBookings = "SELECT *
                FROM tbl_booking b
                INNER JOIN tbl_slot s ON b.slot_id = s.slot_id
                INNER JOIN tbl_slottype st ON s.slottype_id = st.slottype_id
                INNER JOIN tbl_user u ON b.user_id = u.user_id
                WHERE s.parkingcenter_id = '$parkingcenter_id'
                ORDER BY b.booking_id DESC";
$bookingResult = $con->query($selBookings);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>Parking Center - View Bookings</title>
</head>
<body>
<h2>Parking Center Bookings</h2>

<table border="1" cellpadding="6" style="border-collapse:collapse; width:100%;">
    <tr style="background:#f2f2f2;">
        <th>ID</th>
        <th>User</th>
        <th>Vehicle No</th>
        <th>Slot Type</th>
        <th>From</th>
        <th>To</th>
        <th>Amount</th>
        <th>Status</th>
        <th>Action</th>
    </tr>
    <?php
    if ($bookingResult->num_rows > 0) {
        while ($row = $bookingResult->fetch_assoc()) {
            ?>
            <tr>
                <td><?php echo $row['booking_id']; ?></td>
                <td>
                    <?php echo $row['user_name']; ?><br/>
                    <?php echo $row['user_contact']; ?><br/>
                    <?php echo $row['user_email']; ?>
                </td>
                <td><?php echo $row['booking_vehicle_number']; ?></td>
                <td><?php echo $row['slottype_name']; ?> (₹<?php echo $row['slot_fee']; ?>/hr)</td>
                <td><?php echo $row['booking_from_date']." ".$row['booking_from_time']; ?></td>
                <td>
                    <?php echo $row['booking_to_date'] ? $row['booking_to_date']." ".$row['booking_to_time'] : "-"; ?>
                </td>
                <td>
                    <?php 
                        if ($row['booking_amount'] > 0) {
                            echo "₹".$row['booking_amount'];
                        } else {
                            echo "-";
                        }
                    ?>
                </td>
                <td>
                    <?php
                    if ($row['booking_status'] == 1) echo "Booked (Active)";
                    else if ($row['booking_status'] == 2) echo "Awaiting Payment";
                    else if ($row['booking_status'] == 3) echo "Paid & Completed";
                    else echo "Unknown";
                    ?>
                </td>
                <td>
                    <?php
                    if ($row['booking_status'] == 1) {
                        echo "<a href='?close=".$row['booking_id']."'>Close Booking</a>";
                    } elseif ($row['booking_status'] == 2) {
                        echo "Waiting for User Payment";
                    } elseif ($row['booking_status'] == 3) {
                        echo "Completed";
                    }
                    ?>
                </td>
            </tr>
            <?php
        }
    } else {
        echo "<tr><td colspan='9' align='center'>No bookings found</td></tr>";
    }
    ?>
</table>
</body>
</html>
