<?php
session_start();
require 'conn/config.php'; // your jomrepair PDO connection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Get user_code and password from form
    $user_code = trim($_POST['user_code'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // Check for blanks
    if ($user_code === '' || $password === '') {
        $error = 'Please enter both User Code and password.';
        header("Location: index.php?error=" . urlencode($error));
        exit;
    } else {
        // Fetch user from 'users' table joined with 'staff_profiles'
        $stmt = $pdo->prepare("
            SELECT u.*, sp.user_code, sp.is_active 
            FROM users u 
            JOIN staff_profiles sp ON u.user_id = sp.user_id 
            WHERE sp.user_code = ?
        ");
        $stmt->execute([$user_code]);
        $user_row = $stmt->fetch(PDO::FETCH_ASSOC);

        // Verify password
        if ($user_row && password_verify($password, $user_row['password'])) {

            if (!$user_row['is_active']) {
                $error = 'Account is inactive. Contact admin.';
                header("Location: index.php?error=" . urlencode($error));
                exit;
            }

            // Set session
            $_SESSION['user_id'] = $user_row['user_id'];
            $_SESSION['user_code'] = $user_row['user_code'];
            $_SESSION['name'] = $user_row['name'];
            $_SESSION['role'] = $user_row['role'];

            // Redirect to the main menu
            header('Location: main_menu_staff.php');
            exit;
        } else {
            $error = 'Invalid User Code or password.';
            header("Location: index.php?error=" . urlencode($error));
            exit;
        }
    }

} else {
    // If accessed directly via GET, send to login page
    header('Location: index.php');
    exit;
}
?>