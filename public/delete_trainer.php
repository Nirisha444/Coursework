<?php
include "../config/db.php";
include "../includes/header.php";
include "../includes/admin_guard.php";
include "../includes/csrf.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid request method.");
}

verify_csrf();

$id = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);

if (!$id) {
    die("Invalid trainer ID");
}
$stmt = $conn->prepare("DELETE FROM trainers WHERE id = :id");
$stmt->execute([':id' => $id]);

header("Location: trainers.php?success=TrainerDeleted");
exit;
