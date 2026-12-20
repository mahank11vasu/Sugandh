<?php
session_start();
require_once "db_connect.php";

if (!isset($_SESSION['email'])) {
  header('Location: index.php');
  exit();
}

// Retrieve the updated profile information from the form submission
$name = $_POST['name'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$password = $_POST['password'];
$dob = $_POST['dob'];
$address = $_POST['address'];

$email = $_SESSION['email'];

if ($password !== '') {
  $updated = db_query($conn,
    "UPDATE users SET name = ?, phone = ?, password = ?, dob = ?, address = ? WHERE email = ?",
    "ssssss", [$name, $phone, password_hash($password, PASSWORD_DEFAULT), $dob, $address, $email]);
} else {
  $updated = db_query($conn,
    "UPDATE users SET name = ?, phone = ?, dob = ?, address = ? WHERE email = ?",
    "sssss", [$name, $phone, $dob, $address, $email]);
}

if ($updated === true) {
  echo '<script>alert("Profile updated successfully."); window.location.href = "profile.php";</script>';
  exit();
} else {
  echo '<script>alert("Error updating profile. Please try again."); window.location.href = "profile.php";</script>';
  exit();
}
?>
