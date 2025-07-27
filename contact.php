<?php
include('dbcon.php'); // Ensure this file correctly connects to MySQL
include('header.php');
?>

<div class="contact-container">
    <div class="contact1">
        <div class="contact-symbol">
            <i class="fas fa-hamburger">Hotel VENICE</i>
        </div>
        <div class="book-h1">
            <h1>BOOK YOUR <br> HOTEL TODAY</h1>
        </div>
        <div class="book-p">
            <p>Hotels.com Customer Care Number, Contact Address, Email Id. Hotels.com is an <br> Indian Most Popular Online Hotel Booking Platform.</p>
        </div>
        <div class="location">
            <i class="fas fa-map-marker-alt"></i> <br>
            21 JACKSON BLVD 120 <br> LOS ANGELES
        </div>
        <div class="facebook">
            <i class="fab fa-facebook"></i>
            <i class="fab fa-instagram"></i>
            <i class="fab fa-twitter-square"></i>
            <i class="fab fa-youtube"></i>
        </div>
        <div class="website">
            <p>www.restaurentms.com</p>
        </div>
    </div>

    <div class="contact2">
        <div class="contact2-h1">
            <h1>Don't Hesitate <br> To Contact Us</h1>
        </div>

        <div class="contact-box">
            <form action="contact.php" method="post">
                <div class="form-group-con">
                    <label for="name">Name:</label>
                    <input type="text" name="name" id="name" placeholder="Enter Your Name" required>
                </div>
                <div class="form-group-con">
                    <label for="email">Email:</label>
                    <input type="email" name="email" id="email" placeholder="Enter Your Email" required>
                </div>
                <div class="form-group-con">
                    <label for="phone">Mobile:</label>
                    <input type="tel" name="phone" id="phone" placeholder="Enter Your Phone" required>
                </div>
                <div class="form-group-con">
                    <label for="address">Address:</label>
                    <input type="text" name="address" id="address" placeholder="Enter Your Address" required>
                </div>
                <div class="form-group-con">
                    <label for="message">Message:</label>
                    <textarea name="message" id="message" cols="20" rows="6" required></textarea>
                </div>
                <div class="form-group-con">
                    <button class="con-btn" type="submit" name="con-btn">Submit</button>
                </div>
            </form>

            <?php
            if (isset($_POST['con-btn'])) {
                // Ensure $conn is available
                if (!isset($conn)) {
                    die('<script>alert("Database connection error. Please try again later.");</script>');
                }

                // Sanitize user input
                $con_name = mysqli_real_escape_string($conn, trim($_POST['name']));
                $con_email = mysqli_real_escape_string($conn, trim($_POST['email']));
                $con_mobile = mysqli_real_escape_string($conn, trim($_POST['phone']));
                $con_address = mysqli_real_escape_string($conn, trim($_POST['address']));
                $con_message = mysqli_real_escape_string($conn, trim($_POST['message']));

                // Validate email length
                if (strlen($con_email) > 100) {
                    die('<script>alert("Error: Email is too long. Please enter a valid email address."); window.history.back();</script>');
                }

                // Insert data into the database
                $qry = "INSERT INTO `contact` (`name`, `email`, `mobile`, `address`, `message`) 
                        VALUES ('$con_name', '$con_email', '$con_mobile', '$con_address', '$con_message')";

                $run = mysqli_query($conn, $qry);

                if ($run) {
                    echo '<script>alert("Thanks for contacting us! We will get back to you soon."); window.location.href="contact.php";</script>';
                } else {
                    echo '<script>alert("Error submitting your message: ' . mysqli_error($conn) . '"); window.history.back();</script>';
                }
            }
            ?>
        </div>
    </div>
</div>

</body>
</html>
