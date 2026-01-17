<?php
require '../config.php';
$msg = [];
$verified = true;
$name = mysqli_real_escape_string($conn, $_POST['name']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$password = mysqli_real_escape_string($conn, $_POST['password']);
$password2 = mysqli_real_escape_string($conn, $_POST['password2']);
$utype = mysqli_real_escape_string($conn, $_POST['utype']);
$phone = mysqli_real_escape_string($conn, $_POST['phone']);

// Verification parts
if ($password !== $password2) {
    $msg[] = "Password confirmation does not match.";
    $verified = false;
}

// Check if email already exists
$sql = "SELECT email FROM User WHERE email = '$email' ";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {
    $msg[] = "Email address already exists.";
    $verified = false;
}

// Register user
if ($verified) {
    $password = password_hash($password, PASSWORD_BCRYPT);
    $sql = "INSERT INTO User (username, email, password, phone, utype) 
        VALUES ('$name', '$email', '$password', '$phone', '$utype')";

    try {
        $result = mysqli_query($conn, $sql);
        if ($result) {
            header("Location: addUser.php?status=success");
            exit();
        } else {
            $errorMsg = "Failed to register database error.";
            header("Location: addUser.php?status=error&msg=" . urlencode($errorMsg));
            exit();
        }
    } catch (mysqli_sql_exception $e) {
        $errorMsg = $e->getMessage();
        header("Location: addUser.php?status=error&msg=" . urlencode($errorMsg));
        exit();
    }
} else {
    $errorMsg = implode(". ", $msg);
    header("Location: addUser.php?status=error&msg=" . urlencode($errorMsg));
    exit();
}
