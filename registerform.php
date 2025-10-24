<?php
session_start();
include 'db_connect.php'; // Assuming this connects to your database

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $user_password = $_POST['user_password'];
    $confirm_password = $_POST['confirm_password'];

    // Check if passwords match
    if ($user_password !== $confirm_password) {
        echo "<script>alert('Passwords do not match!');</script>";
    } else {
        // Check if user already exists
        $check_user = "SELECT * FROM tbluser WHERE username='$username' OR email='$email'";
        $result = $conn->query($check_user);

        if ($result->num_rows > 0) {
            echo "<script>alert('User already exists!');</script>";
        } else {
            // Hash the password
            $hashed_password = password_hash($user_password, PASSWORD_DEFAULT);

            // Insert the new user into the database
            $sql = "INSERT INTO tbluser (full_name, username, email, user_password) 
                    VALUES ('$full_name', '$username', '$email', '$hashed_password')";

            if ($conn->query($sql) === TRUE) {
                echo "<script>alert('Registration successful! Redirecting to login...');</script>";
                echo "<script>window.location='login.php';</script>"; // Redirect to login page
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
        }
    }
}

$conn->close(); // Close database connection
?>
