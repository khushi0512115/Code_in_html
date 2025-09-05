<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Send reset email
        $subject = "Password Reset Instructions";
        $message = "Click the link to reset your password: https://yourdomain.com/reset_password.php?email=$email";
        $headers = "From: noreply@dtcweb.aillm.in";

        if (mail($email, $subject, $message, $headers)) {
            echo "<script>alert('Password reset instructions sent to your email.'); window.location='index.html';</script>";
        } else {
            echo "<script>alert('Failed to send email.'); window.location='forgot_password.html';</script>";
        }

    } else {
        echo "<script>alert('Email not found!'); window.location='forgot_password.html';</script>";
    }
}
?>