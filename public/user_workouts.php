<?php
include "../config/db.php";

$search = '';
if (isset($_GET['search'])) {
    $search = $_GET['search'];
}

$stmt = $conn->prepare("SELECT * FROM workout_plans WHERE exercise LIKE :search OR day LIKE :search ORDER BY id DESC");
$stmt->execute([':search' => "%$search%"]);
$plans = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Workout Plans</title>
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
    <h2>Workout Plans</h2>

    <form method="GET">
        <input type="text" name="search" placeholder="Search workouts or day..." value="<?= htmlspecialchars($search) ?>">
        <button type="submit" class="btn-primary">Search</button>
    </form>

    <div class="dashboard">
        <?php if (count($plans) === 0): ?>
            <p style="color: #ccc; text-align: center;">No workout plans found.</p>
        <?php else: ?>
            <?php foreach ($plans as $p): ?>
                <div class="dashboard-card">
                    <span>💪</span>
                    <h3><?= htmlspecialchars($p['exercise']) ?></h3>
                    <p>Day: <?= htmlspecialchars($p['day']) ?></p>
                    <p>Sets: <?= htmlspecialchars($p['sets']) ?> | Reps: <?= htmlspecialchars($p['reps']) ?></p>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
