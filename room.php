<?php
include('dbcon.php');

// Prevent undefined array key warnings
$ci = isset($_GET['ci']) ? $_GET['ci'] : '';
$co = isset($_GET['co']) ? $_GET['co'] : '';
$rt = isset($_GET['rt']) ? $_GET['rt'] : '';
$nr = isset($_GET['nr']) ? $_GET['nr'] : '';

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    
    // Sanitize user input
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $address = mysqli_real_escape_string($conn, trim($_POST['address']));
    $state = mysqli_real_escape_string($conn, trim($_POST['state']));
    $city = mysqli_real_escape_string($conn, trim($_POST['city']));
    $email = trim($_POST['email']); // Trim email first
    $ci = mysqli_real_escape_string($conn, $_POST['cin']);
    $co = mysqli_real_escape_string($conn, $_POST['cout']);
    $members = mysqli_real_escape_string($conn, $_POST['members']);
    $roomtype = mysqli_real_escape_string($conn, $_POST['roomtype']);
    $noofroom = mysqli_real_escape_string($conn, $_POST['noofroom']);

    // Validate email length
    if (strlen($email) > 100) {
        die('<script>alert("Error: Email is too long. Please enter a valid email address."); window.history.back();</script>');
    }

    // Escape email after validation
    $email = mysqli_real_escape_string($conn, $email);

    // Check available rooms
    $qryy = "SELECT * FROM `deluxacroom` WHERE `status`='un book' LIMIT 1";
    $run = mysqli_query($conn, $qryy);

    if (!$run) {
        die("Query Error: " . mysqli_error($conn));
    }

    $row = mysqli_fetch_assoc($run);

    if ($row) {
        $rno = $row['roomno'];

        // Insert booking details
        $qry = "INSERT INTO `room_booking` (`name`, `address`, `state`, `city`, `email`, `cin`, `cout`, `members`, `roomtype`, `no_of_rooms`) 
                VALUES ('$name', '$address', '$state', '$city', '$email', '$ci', '$co', '$members', '$roomtype', '$noofroom')";

        if (mysqli_query($conn, $qry)) {
            // Update room status
            $updateQry = "UPDATE `deluxacroom` SET `status`='book' WHERE `roomno`='$rno'";
            if (!mysqli_query($conn, $updateQry)) {
                die("Error updating room status: " . mysqli_error($conn));
            }

            echo '<script>alert("Room booked successfully!"); window.location.href="cartpayment2.php";</script>';
        } else {
            die('<script>alert("Error booking room: ' . mysqli_error($conn) . '"); window.history.back();</script>');
        }
    } else {
        echo '<script>alert("No available rooms. Please choose another type."); window.history.back();</script>';
    }
}
?>
