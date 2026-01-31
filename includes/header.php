<?php
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => false,
        'httponly' => true,
        'samesite' => 'Strict'
    ]);
    session_start();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Fitness Club Membership Management</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header>
    <h1>Fitness Club Membership Management</h1>
    <nav>
    <a href="dashboard.php">Dashboard</a>
    <a href="members.php">Members</a>
    <a href="trainers.php">Trainers</a>
    <a href="attendance.php">Attendance</a>
    <a href="workout_plan.php">Workout Plan</a>

    <?php if (isset($_SESSION['admin'])): ?>
        <a href="logout.php">Logout</a>
    <?php else: ?>
        <a href="login.php">Admin Login</a>
    <?php endif; ?>
</nav>

</header>

<div class="container">
