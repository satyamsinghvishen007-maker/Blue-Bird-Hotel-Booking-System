<?php
session_start();
include 'config.php';

if(isset($_SESSION['booking_data'])) {

    $data = $_SESSION['booking_data'];

    $Name = $data['Name'];
    $Email = $data['Email'];
    $RoomType = $data['RoomType'];
    $cin = $data['cin'];
    $cout = $data['cout'];

    $sql = "INSERT INTO roombook(Name, Email, RoomType, cin, cout, stat)
            VALUES('$Name','$Email','$RoomType','$cin','$cout','Confirm')";

    mysqli_query($conn, $sql);

    unset($_SESSION['booking_data']);

    echo "<h2>Payment Successful & Booking Confirmed</h2>";
}
?>