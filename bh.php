<?php
include('dbcon.php');  // Ensure this includes the correct database connection
$h = isset($_POST['hall']) ? $_POST['hall'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book-hall form</title>
</head>
<style>
    #foem-1 {
        width: 99%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        position: absolute;
        height: 100%;
        background: url('img/adminhotel2.jpg') center center/cover no-repeat;
        border-radius: 20px;
    }
    #foem-1 h1 {
        text-align: center;
    }
    form {
        display: flex;
        flex-direction: column;
        border: 2px solid black;
        padding: 30px;
    }
    .g {
        color: green;
        font-size: 30px;
        font-weight: 500;
    }
</style>
<body>
    <div id="foem-1">
        <h1>Hall Booking Form</h1>
        <form action="" method="post">
            <?php
            // Query to fetch available halls
            $qry = "SELECT * FROM `hall` WHERE `status`='un book'";
            $run = mysqli_query($conn, $qry);  // Use $conn instead of $sql for database connection
            $row = mysqli_num_rows($run);

            if ($row > 0) {
            ?>
                <tr>
                    <td>Status</td>
                    <td><input type="text" name="Status" value="Available" class="g" disabled="disabled" title="Status"></td>
                </tr>
                <br>
                <tr>
                    <th>Name</th>
                    <td><input type="text" name="name" placeholder="Enter Name" title="Name" required></td>
                </tr>
                <br>
                <tr>
                    <td>Address</td>
                    <td><input type="text" name="address" placeholder="Enter Address " title="Address" required></td>
                </tr>
                <br>
                <tr>
                    <td>State</td>
                    <td><input type="text" name="state" placeholder="Enter State " title="State" required></td>
                </tr>
                <br>
                <tr>
                    <td>City</td>
                    <td><input type="text" name="city" placeholder="Enter City " title="City" required></td>
                </tr>
                <br>
                <tr>
                    <td>Enter E-mail:</td>
                    <td><input type="email" name="email" placeholder="Enter E-Mail" title="E-mail" required></td>
                </tr>
                <br>
                <tr>
                    <td>Booking Date:</td>
                    <td><input type="date" name="date" required></td>
                </tr>
                <br>
                <tr>
                    <td>Enter Members:</td>
                    <td><input type="number" name="members" placeholder="Enter Members" title="Members" required></td>
                </tr>
                <br>
                <tr>
                    <td>Function Name:</td>
                    <td><input type="text" name="functions" placeholder="Enter Function Name" title="Function" required></td>
                </tr>
                <br>
                <tr>
                    <td colspan="2">
                        <input style="width:120px; height:30px; border-radius:20px; opacity:0.7;" type="submit" name="submit" value="Submit">
                    </td>
                </tr>

            <?php
            } else {
            ?>
                <tr>
                    <td>Status</td>
                    <td><input type="text" name="Status" value="Not Available" class="r" disabled="disabled" title="Status"></td>
                </tr>
            <?php
            }
            ?>

        </form>

        <?php
        // When the form is submitted
        if (isset($_POST['submit'])) {
            $hname = $_POST['name'];
            $haddress = $_POST['address'];
            $hstate = $_POST['state'];
            $hcity = $_POST['city'];
            $hemail = $_POST['email'];
            $hdate = $_POST['date'];
            $hmembers = $_POST['members'];
            $function = $_POST['functions'];

            // Ensure date is not empty before inserting into the database
            if (empty($hdate)) {
                echo "<script>alert('Error: Date cannot be empty');</script>";
                exit();
            }

            // Insert booking details into the hall_details table
            $qry = "INSERT INTO `hall_details` (`name`, `address`, `state`, `city`, `email`, `date`, `members`, `function`) 
                    VALUES ('$hname', '$haddress', '$hstate', '$hcity', '$hemail', '$hdate', '$hmembers', '$function')";

            // Use $conn for database connection
            $run = mysqli_query($conn, $qry);

            if ($run) {
                echo "<script>
                    alert('Details Saved Successfully');
                    window.location.href = 'cartpayment2.php';
                </script>";
            } else {
                echo "<script>alert('Error: Unable to save details');</script>";
            }
        }
        ?>
    </div>
</body>
</html>
