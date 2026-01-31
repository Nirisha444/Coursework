<?php
include "../config/db.php";
include "../includes/header.php";
include "../includes/admin_guard.php";
include "../includes/csrf.php";

verify_csrf();

$errors = [];
$success = "";
$member = $date = $status = "";

if (isset($_POST['mark'])) {
    $member = filter_input(INPUT_POST, 'member', FILTER_SANITIZE_NUMBER_INT);
    $date   = filter_input(INPUT_POST, 'date', FILTER_SANITIZE_SPECIAL_CHARS);
    $status = filter_input(INPUT_POST, 'status', FILTER_SANITIZE_SPECIAL_CHARS);

    $allowedStatus = ["Present", "Absent"];

    if (!$member) $errors[] = "Please select a valid member.";
    if (!$date || !strtotime($date)) $errors[] = "Please select a valid date.";
    if (!$status || !in_array($status, $allowedStatus)) $errors[] = "Invalid status.";

    if (!$errors) {
        $stmt = $conn->prepare(
            "INSERT INTO attendance (member_id, date, status) VALUES (:m, :d, :s)"
        );
        $stmt->execute([':m' => $member, ':d' => $date, ':s' => $status]);
        $success = "Attendance marked successfully!";
        $member = $date = $status = "";
    }
}

$members = $conn->query("SELECT id, name FROM members")->fetchAll(PDO::FETCH_ASSOC);

$attendance = $conn->query("
    SELECT a.date, a.status, m.name
    FROM attendance a
    JOIN members m ON a.member_id = m.id
    ORDER BY a.date DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Mark Attendance</h2>

<?php foreach ($errors as $err): ?>
    <p style="color:red;"><?= htmlspecialchars($err) ?></p>
<?php endforeach; ?>

<?php if ($success): ?>
    <p style="color:green;"><?= htmlspecialchars($success) ?></p>
<?php endif; ?>

<form method="POST" onsubmit="return validateAttendanceForm()" novalidate>
    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

    <select id="attendance_member" name="member">
        <option value="">Select Member</option>
        <?php foreach ($members as $m): ?>
            <option value="<?= $m['id'] ?>" <?= ($member == $m['id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($m['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <input id="attendance_date" type="date" name="date" value="<?= htmlspecialchars($date) ?>">

    <select id="attendance_status" name="status">
        <option value="">Select Status</option>
        <option value="Present" <?= ($status == 'Present') ? 'selected' : '' ?>>Present</option>
        <option value="Absent" <?= ($status == 'Absent') ? 'selected' : '' ?>>Absent</option>
    </select>

    <button name="mark">Mark Attendance</button>
</form>

<h2>Attendance Records</h2>
<table>
    <thead>
        <tr><th>Member</th><th>Date</th><th>Status</th></tr>
    </thead>
    <tbody>
        <?php foreach ($attendance as $a): ?>
            <tr>
                <td><?= htmlspecialchars($a['name']) ?></td>
                <td><?= htmlspecialchars($a['date']) ?></td>
                <td><?= htmlspecialchars($a['status']) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<script>
function validateAttendanceForm() {
    const member = document.getElementById('attendance_member').value;
    const date = document.getElementById('attendance_date').value;
    const status = document.getElementById('attendance_status').value;
    const allowedStatus = ["Present", "Absent"];

    if (!member) { alert("Please select a member."); return false; }
    if (!date) { alert("Please select a date."); return false; }
    if (!allowedStatus.includes(status)) { alert("Please select a valid status."); return false; }
    return true;
}
</script>

<?php include "../includes/footer.php"; ?>
