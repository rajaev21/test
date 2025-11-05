<?php
session_start();
if (!empty($_SESSION['id'])){
    header('location: index.php');
    exit;
} else {
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
</head>

<body>

    <form action="registration_query.php" method="post">

        <?php include('registration_error.php')?>

        <span>Account</span>
        <span>Username:</span><input type="text" name="username" placeholder="Username" require>
        <span>Password:</span><input type="password" name="passwordf" placeholder="Password" require>
        <span>Confirm Password: </span><input type="password" name="passwords" placeholder="Confirm Password" require>
        
        <input type="hidden" name="role" value="buyer">
        <input type="hidden" name="status" value="active">
        <span>Profile</span>
        <span>Name:</span> 
        <span>Firstname:</span><input type="text" name="fname" placeholder="First name" required>
        <span>Lastname:</span><input type="text" name="lname" placeholder="Last name" required>
        <span>Email:</span> <input type="email" name="email" placeholder="Email" required>
        <span>Phone Number:</span> <input type="text" name="phone_number" placeholder="Phone Number" required>
        <span>Gender:</span>

        <select name="gender" id="#">
            <option value="male">Male</option>
            <option value="female">Female</option>
            <option value="other">Other</option>
        </select>

        <span>Date of birth</span>
        <span>Day: </span>
        <select name="day" id="#">
        <?php for ($day = 1; $day <= 31; $day++) {
                echo '<option value="' . $day . '">' . $day . '</option>';
            } ?>
        </select>

        <span>Month: </span>
        <select name="month" id="#">
        <?php 

            $months = array(
                "January",
                "February",
                "March",
                "April",
                "May",
                "June",
                "July",
                "August",
                "September",
                "October",
                "November",
                "December"
            );

            for ($i = 0; $i < count($months); $i++) {
                echo '<option value="' . $months[$i] .'">' . $months[$i] . '</option>';
            } 
        ?>
        </select>
        
        <span>Year: </span>
        <select name="year" id="#">
        <?php 
            $yearStart = 1920;
            $yearCurrent = 2024;
            foreach (range($yearStart, $yearCurrent) as $year) {
                echo '<option value="' . $year . '">' . $year . '</option>';
            } 
        ?>
        </select>
        
            <span>Address: </span>
            <input type="text" name="address" placeholder="Address" required>
            <input type="submit" name="register" value="Register">
            <a href="login.php">Login</a>
    </form>
</body>
</html>
<?php } ?>