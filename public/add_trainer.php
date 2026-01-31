<?php
include "../config/db.php";
include "../includes/header.php";
include "../includes/admin_guard.php";
include "../includes/csrf.php";

verify_csrf();

$errors = [];
$success = "";

if (isset($_POST['add'])) {
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS);
    $spec = filter_input(INPUT_POST, 'spec', FILTER_SANITIZE_SPECIAL_CHARS);

    if (!$name || strlen($name) < 3) $errors[] = "Trainer name must be at least 3 characters.";
    if (!$spec || strlen($spec) < 3) $errors[] = "Specialization must be at least 3 characters.";

    if (!$errors) {
        $stmt = $conn->prepare(
            "INSERT INTO trainers (name, specialization) VALUES (:n, :s)"
        );
        $stmt->execute([':n' => $name, ':s' => $spec]);
        $success = "Trainer added successfully!";
        $name = $spec = "";
    }
}
?>

<h2>Add Trainer</h2>

<?php foreach ($errors as $err): ?>
    <p style="color:red;"><?= htmlspecialchars($err) ?></p>
<?php endforeach; ?>
<?php if ($success): ?>
    <p style="color:green;"><?= htmlspecialchars($success) ?></p>
<?php endif; ?>

<form method="POST" onsubmit="return validateTrainerForm()" novalidate>
    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
    <input type="text" name="name" id="trainer_name" placeholder="Trainer Name" value="<?= htmlspecialchars($name ?? '') ?>">
    <input type="text" name="spec" id="trainer_spec" placeholder="Specialization" value="<?= htmlspecialchars($spec ?? '') ?>">
    <button name="add">Add Trainer</button>
</form>

<script>
function validateTrainerForm() {
    const name = document.getElementById('trainer_name').value.trim();
    const spec = document.getElementById('trainer_spec').value.trim();

    if (name.length < 3) { alert("Trainer name must be at least 3 characters."); return false; }
    if (spec.length < 3) { alert("Specialization must be at least 3 characters."); return false; }
    return true;
}
</script>

<?php include "../includes/footer.php"; ?>
