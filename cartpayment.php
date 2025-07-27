<?php
include('dbcon.php'); // Ensure this file correctly connects to MySQL
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart Info</title>
    <style>
        * {
            padding: 0;
            margin: 0;
        }
        #image-payment::before {
            position: absolute;
            content: "";
            height: 100%;
            width: 100%;
            z-index: -1;
            opacity: 0.89;
            background: url('img/slider1.jpg') center center/cover no-repeat;
        }
        form {
            display: flex;
            align-items: center;
            justify-content: center;
            padding-top: 250px;
        }
        .form-input-container {
            display: flex;
            flex-direction: column;
            justify-content: center;
            border: 5px solid black;
            border-radius: 10px;
            width: 40%;
        }
        .form-group {
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }
        .form-group input {
            margin-left: 20px;
            text-align: center;
            width: 60%;
        }
        .form-group label {
            font-size: 20px;
            color: yellow;
        }
        .cart-btn {
            margin-bottom: 20px;
            width: 50%;
            margin-left: 160px;
            padding: 5px 0;
            background-color: green;
            border-radius: 10px;
            color: white;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div id="image-payment">
        <form action="" method="POST">
            <div class="form-input-container">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="fullname" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Phone No</label>
                    <input type="number" name="phone" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Your Address</label>
                    <input type="text" name="addresss" class="form-control" required>
                </div>
                <button class="cart-btn" type="submit" name="purchase">Make Purchase</button>
            </div>
        </form>
    </div>
</body>
</html>

<?php
if(isset($_POST['purchase'])) {
    // Ensure $conn is available
    if (!isset($conn)) {
        die('<script>alert("Database connection error. Please try again later.");</script>');
    }

    // Sanitize user input
    $fullname = mysqli_real_escape_string($conn, trim($_POST['fullname']));
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $address = mysqli_real_escape_string($conn, trim($_POST['addresss']));

    // Insert data into the database
    $qry = "INSERT INTO `food` (`full_name`, `phone`, `address`) VALUES ('$fullname', '$phone', '$address')";

    $run = mysqli_query($conn, $qry);

    if ($run) {
        header('location:cartpayment2.php');
        exit();
    } else {
        echo '<script>alert("Error processing purchase: ' . mysqli_error($conn) . '");</script>';
    }
}
?>
