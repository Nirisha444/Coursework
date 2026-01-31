<?php
include "../config/db.php";
include "../includes/header.php";
include "../includes/admin_guard.php";
include "../includes/csrf.php";

$id = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);
if (!$id) die("Invalid Trainer ID");

$stmt = $conn->prepare("SELECT * FROM trainers WHERE id = :id");
$stmt->execute([':id' => $id]);
$trainer = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$trainer) die("Trainer not found.");

if (isset($_POST['update'])) {
    verify_csrf(); 

    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS);
    $spec = filter_input(INPUT_POST, 'spec', FILTER_SANITIZE_SPECIAL_CHARS);

    if (!$name || !$spec) {
        $error = "All fields are required.";
    } else {
        $stmt = $conn->prepare(
            "UPDATE trainers SET name=:name, specialization=:spec WHERE id=:id"
        );
        $stmt->execute([
            ':name' => $name,
            ':spec' => $spec,
            ':id' => $id
        ]);

        header("Location: trainers.php?success=TrainerUpdated");
        exit;
    }
}
?>

<h2>Edit Trainer</h2>

<?php if (!empty($error)) : ?>
    <p style="color:red;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="POST">
    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
    <input type="hidden" name="id" value="<?= $trainer['id'] ?>">

    <label>Name:</label>
    <input name="name" value="<?= htmlspecialchars($trainer['name']) ?>" required>

    <label>Specialization:</label>
    <input name="spec" value="<?= htmlspecialchars($trainer['specialization']) ?>" required>

    <button name="update">Update</button>
</form>

<?php include "../includes/footer.php"; ?>
