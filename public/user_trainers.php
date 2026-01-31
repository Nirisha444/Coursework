<?php
include "../config/db.php";

$trainers = $conn->query("SELECT * FROM trainers")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Trainers</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="landing-dark">

<header class="navbar">
    <div class="logo">FitnessClub</div>
    <nav>
        <a href="index.php" class="btn-join">Home</a>
    </nav>
</header>

<div class="container">
    <h2>Our Trainers</h2>

    <div class="dashboard">
        <?php foreach ($trainers as $t): ?>
            <div class="dashboard-card">
                <span>🧑‍🏫</span>
                <h3><?= htmlspecialchars($t['name']) ?></h3>
                <p><?= htmlspecialchars($t['specialization']) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>
