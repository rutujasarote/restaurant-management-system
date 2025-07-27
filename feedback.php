<?php
include('header.php');
include('dbcon.php'); // Ensure this file includes the correct database connection
?>

<section id="feedback"></section>

<section id="feedback-form">
    <form action="feedback.php" method="post">
       <input type="text" name="name" placeholder="Enter Name" required>
       <input type="text" name="feedback" placeholder="Enter Feedback" required>
       <input type="submit" name="submit">
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $name = $_POST['name'];
        $feedback = $_POST['feedback'];

        // Validate input to prevent empty values
        if (empty($name) || empty($feedback)) {
            echo "<script>alert('Error: Name and Feedback cannot be empty');</script>";
            exit();
        }

        // Corrected SQL Query: Removed 'id' from INSERT statement
        $qry = "INSERT INTO `feedback` (`name`, `feedback`) VALUES ('$name', '$feedback')";
        
        // Use $conn (corrected database connection variable)
        $run = mysqli_query($conn, $qry);

        if ($run) {
            echo "<script>alert('Feedback Saved Successfully');</script>";
        } else {
            echo "<script>alert('Error: Unable to save feedback');</script>";
        }
    }
    ?>
</section>

<?php
include('headfooter.php');
?>

</body>
</html>
