<?php
include "../config/db.php";
include "../includes/header.php";
include "../includes/admin_guard.php";
include "../includes/csrf.php";

$trainers = $conn->query("SELECT * FROM trainers")->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Trainers</h2>

<?php if (isset($_SESSION['admin'])): ?>
    <a href="add_trainer.php" class="btn btn-edit">➕ Add Trainer</a>
<?php endif; ?>

<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Specialization</th>
            <?php if (isset($_SESSION['admin'])): ?>
                <th>Action</th>
            <?php endif; ?>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($trainers as $t): ?>
        <tr>
            <td><?= htmlspecialchars($t['name']) ?></td>
            <td><?= htmlspecialchars($t['specialization']) ?></td>
            <?php if (isset($_SESSION['admin'])): ?>
            <td>
                <div class="button-group">
                    <form method="POST" action="edit_trainer.php">
                        <input type="hidden" name="id" value="<?= $t['id'] ?>">
                        <button type="submit" class="btn btn-edit">Edit</button>
                    </form>

                    <form method="POST" action="delete_trainer.php" onsubmit="return confirm('Are you sure?');">
                        <input type="hidden" name="id" value="<?= $t['id'] ?>">
                        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                        <button type="submit" class="btn btn-delete">Delete</button>
                    </form>
                </div>
            </td>
            <?php endif; ?>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include "../includes/footer.php"; ?>
