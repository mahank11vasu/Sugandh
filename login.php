<?php
session_start();
require_once "db_connect.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['login-email'];
    $password = $_POST['login-password'];

    // Validate
    if (empty($email) || empty($password)) {
        $error = "Please enter both email and password.";
        echo '<script>alert("' . $error . '");</script>';
        echo '<script>window.location.href = "index.php";</script>';
        exit();
    } else {
        $result = db_query($conn, "SELECT * FROM users WHERE email = ?", "s", [$email]);
        $row = ($result && $result->num_rows === 1) ? $result->fetch_assoc() : null;

        $valid = false;
        if ($row) {
            if (password_verify($password, $row['password'])) {
                $valid = true;
            } elseif (hash_equals($row['password'], $password)) {
                // Old account saved before passwords were hashed: upgrade it now.
                $valid = true;
                db_query($conn, "UPDATE users SET password = ? WHERE id = ?", "si",
                    [password_hash($password, PASSWORD_DEFAULT), $row['id']]);
            }
        }

        if ($valid) {
            session_regenerate_id(true);
            if ($row['email'] === 'visit@sugandh.shop') {
                // Admin 
                $_SESSION['email'] = $email;
                $_SESSION['isAdmin'] = true;
                $_SESSION['flag'] = 1; // flag for admin user
                echo '<script>alert("Login successful! As Admin!!");</script>';
                echo '<script>window.location.href = "admin.php";</script>';
                exit();
            } else {
                // Non-admin 
                $_SESSION['email'] = $email;
                $_SESSION['isAdmin'] = false;
                $_SESSION['flag'] = 2; // flag for non-admin user
                echo '<script>alert("Login successful!");</script>';
                echo '<script>window.location.href = "index.php";</script>';
                exit();
            }
        } else {
            $error = "Invalid email or password.";
            echo '<script>alert("' . $error . '");</script>';
            echo '<script>window.location.href = "index.php";</script>';
            exit();
        }
    }
}
?>
