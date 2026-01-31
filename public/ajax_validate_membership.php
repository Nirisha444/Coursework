<?php
$membership = isset($_GET['membership']) ? trim($_GET['membership']) : '';

$allowed = ['Gold', 'Silver', 'Platinum', 'Basic'];

if (strlen($membership) < 3) {
    echo "<span style='color:red'>Too short</span>";
    exit;
}

if (!in_array(ucfirst(strtolower($membership)), $allowed)) {
    echo "<span style='color:red'>Invalid membership type</span>";
    exit;
}

echo "<span style='color:green'>Valid membership</span>";
?>
