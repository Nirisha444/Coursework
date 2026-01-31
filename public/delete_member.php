<?php
include "../config/db.php";
include "../includes/header.php";
include "../includes/admin_guard.php";
include "../includes/csrf.php";

verify_csrf();

$id = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);

if (!$id) {
    die("Invalid ID");
}

$stmt = $conn->prepare("DELETE FROM workout_plans WHERE member_id = :id");
$stmt->execute([':id' => $id]);

$stmt = $conn->prepare("DELETE FROM members WHERE id = :id");
$stmt->execute([':id' => $id]);

header("Location: members.php");
exit;
