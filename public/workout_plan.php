<?php
include "../config/db.php";
include "../includes/header.php";
include "../includes/admin_guard.php";
include "../includes/csrf.php";

verify_csrf();

$errors = [];
$success = "";

$members = $conn->query("SELECT id, name FROM members")->fetchAll(PDO::FETCH_ASSOC);

if (isset($_POST['save'])) {
    $member   = filter_input(INPUT_POST, 'member', FILTER_SANITIZE_NUMBER_INT);
    $exercise = filter_input(INPUT_POST, 'exercise', FILTER_SANITIZE_SPECIAL_CHARS);
    $sets     = filter_input(INPUT_POST, 'sets', FILTER_SANITIZE_NUMBER_INT);
    $reps     = filter_input(INPUT_POST, 'reps', FILTER_SANITIZE_NUMBER_INT);
    $day      = filter_input(INPUT_POST, 'day', FILTER_SANITIZE_SPECIAL_CHARS);

    if (!$member) $errors[] = "Select a member.";
    if (!$exercise || strlen($exercise) < 3) $errors[] = "Exercise name must be at least 3 characters.";
    if (!$sets || $sets <= 0) $errors[] = "Sets must be greater than 0.";
    if (!$reps || $reps <= 0) $errors[] = "Reps must be greater than 0.";
    if (!$day) $errors[] = "Select a day.";

    if (!$errors) {
        $stmt = $conn->prepare(
            "INSERT INTO workout_plans (member_id, exercise, sets, reps, day)
             VALUES (:m, :e, :s, :r, :d)"
        );
        $stmt->execute([
            ':m' => $member,
            ':e' => $exercise,
            ':s' => $sets,
            ':r' => $reps,
            ':d' => $day
        ]);

        $success = "Workout plan added successfully!";
        $member = $exercise = $sets = $reps = $day = "";
    }
}

$plans = $conn->query("
    SELECT m.name, w.exercise, w.sets, w.reps, w.day
    FROM workout_plans w
    JOIN members m ON w.member_id = m.id
    ORDER BY w.id DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Add Workout Plan</h2>

<?php foreach ($errors as $err): ?>
    <p style="color:red;"><?= htmlspecialchars($err) ?></p>
<?php endforeach; ?>

<?php if ($success): ?>
    <p style="color:green;"><?= htmlspecialchars($success) ?></p>
<?php endif; ?>

<form method="POST" onsubmit="return validateWorkoutForm()" novalidate>
    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

    <select id="workout_member" name="member">
        <option value="">Select Member</option>
        <?php foreach ($members as $m): ?>
            <option value="<?= $m['id'] ?>" <?= (isset($member) && $member == $m['id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($m['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <input type="text" id="workout_exercise" name="exercise"
           placeholder="Exercise (e.g. Squats)"
           value="<?= htmlspecialchars($exercise ?? '') ?>">

    <input type="number" id="workout_sets" name="sets" min="1"
           placeholder="Sets" value="<?= htmlspecialchars($sets ?? '') ?>">

    <input type="number" id="workout_reps" name="reps" min="1"
           placeholder="Reps" value="<?= htmlspecialchars($reps ?? '') ?>">

    <select id="workout_day" name="day">
        <option value="">Select Day</option>
        <?php
        $days = ["Monday","Tuesday","Wednesday","Thursday","Friday","Saturday","Sunday"];
        foreach ($days as $d):
        ?>
            <option value="<?= $d ?>" <?= (isset($day) && $day === $d) ? 'selected' : '' ?>>
                <?= $d ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button name="save">Save Plan</button>
</form>

<h2>Recorded Workout Plans</h2>
<table>
    <thead>
        <tr>
            <th>Member</th>
            <th>Exercise</th>
            <th>Sets</th>
            <th>Reps</th>
            <th>Day</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($plans as $p): ?>
            <tr>
                <td><?= htmlspecialchars($p['name']) ?></td>
                <td><?= htmlspecialchars($p['exercise']) ?></td>
                <td><?= htmlspecialchars($p['sets']) ?></td>
                <td><?= htmlspecialchars($p['reps']) ?></td>
                <td><?= htmlspecialchars($p['day']) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include "../includes/footer.php"; ?>
