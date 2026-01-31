<?php
include "../config/db.php";
include "../includes/header.php";
include "../includes/admin_guard.php";
include "../includes/csrf.php";

$members = $conn->query("SELECT * FROM members")->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Members</h2>

<?php if (isset($_SESSION['admin'])): ?>
    <a href="add_member.php" class="btn btn-edit">➕ Add Member</a>
<?php endif; ?>

<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Membership</th>
            <th>Expiry</th>
            <?php if (isset($_SESSION['admin'])): ?> 
                <th>Action</th>
            <?php endif; ?>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($members as $m): ?>
        <tr>
            <td><?= htmlspecialchars($m['name']) ?></td>
            <td><?= htmlspecialchars($m['email']) ?></td>
            <td><?= htmlspecialchars($m['membership_type']) ?></td>
            <td><?= htmlspecialchars($m['expiry_date']) ?></td>
            <?php if (isset($_SESSION['admin'])): ?> 
            <td>
                <div class="button-group">
                    <form method="POST" action="edit_member.php">
                        <input type="hidden" name="id" value="<?= $m['id'] ?>">
                        <button type="submit" class="btn-edit">Edit</button>
                    </form>

                    <form method="POST" action="delete_member.php" onsubmit="return confirm('Are you sure?');">
                        <input type="hidden" name="id" value="<?= $m['id'] ?>">
                        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                        <button type="submit" class="btn-delete">Delete</button>
                    </form>
                </div>
            </td>
            <?php endif; ?>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include "../includes/footer.php"; ?>
