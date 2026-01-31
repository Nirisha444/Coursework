<?php
include "../config/db.php";
include "../includes/header.php";
include "../includes/admin_guard.php";
include "../includes/csrf.php";

$id = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);
if (!$id) die("Invalid Member ID");

$stmt = $conn->prepare("SELECT * FROM members WHERE id = :id");
$stmt->execute([':id' => $id]);
$member = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$member) die("Member not found");

$errors = [];
$success = "";

if (isset($_POST['update'])) {
    verify_csrf();

    $name       = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS);
    $email      = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $membership = filter_input(INPUT_POST, 'membership', FILTER_SANITIZE_SPECIAL_CHARS);
    $expiry     = filter_input(INPUT_POST, 'expiry', FILTER_SANITIZE_SPECIAL_CHARS);

    $allowedMemberships = ["Gold", "Silver", "Platinum", "Basic"];

    if (!$name || strlen($name) < 3) $errors[] = "Name must be at least 3 characters.";
    if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email.";
    if (!$membership || !in_array($membership, $allowedMemberships)) $errors[] = "Invalid membership type.";
    if (!$expiry || !strtotime($expiry)) $errors[] = "Please select a valid expiry date.";

    if (!$errors) {
        $stmt = $conn->prepare(
            "UPDATE members SET
                name = :name,
                email = :email,
                membership_type = :membership,
                expiry_date = :expiry
             WHERE id = :id"
        );
        $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':membership' => $membership,
            ':expiry' => $expiry,
            ':id' => $id
        ]);
        $success = "Member updated successfully!";
        $member['name'] = $name;
        $member['email'] = $email;
        $member['membership_type'] = $membership;
        $member['expiry_date'] = $expiry;
    }
}
?>

<h2>Edit Member</h2>

<?php foreach ($errors as $err): ?>
    <p style="color:red"><?= htmlspecialchars($err) ?></p>
<?php endforeach; ?>

<?php if ($success): ?>
    <p style="color:green"><?= htmlspecialchars($success) ?></p>
<?php endif; ?>

<form method="POST" onsubmit="return validateMemberForm()" novalidate>
    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
    <input type="hidden" name="id" value="<?= $member['id'] ?>">

    <input type="text" name="name" id="member_name" placeholder="Full Name" value="<?= htmlspecialchars($member['name']) ?>" required>
    <input type="email" name="email" id="member_email" placeholder="Email" value="<?= htmlspecialchars($member['email']) ?>" required>

    <input type="text" name="membership" id="membership" placeholder="Gold, Silver, Platinum, Basic" value="<?= htmlspecialchars($member['membership_type']) ?>" required>
    <span id="membershipMsg"></span>

    <input type="date" name="expiry" id="member_expiry" value="<?= htmlspecialchars($member['expiry_date']) ?>">

    <button name="update">Update</button>
</form>

<script>
const membershipInput = document.getElementById('membership');
const membershipMsg = document.getElementById('membershipMsg');

membershipInput.addEventListener('input', () => {
    const value = membershipInput.value.trim();
    if (!value) { membershipMsg.textContent = ''; return; }

    fetch(`ajax_validate_membership.php?membership=${encodeURIComponent(value)}`)
        .then(res => res.text())
        .then(data => membershipMsg.innerHTML = data)
        .catch(err => { membershipMsg.textContent = 'Error'; console.error(err); });
});

function validateMemberForm() {
    const name = document.getElementById('member_name').value.trim();
    const email = document.getElementById('member_email').value.trim();
    const membership = document.getElementById('membership').value.trim();
    const expiry = document.getElementById('member_expiry').value;

    const allowed = ["Gold","Silver","Platinum","Basic"];
    const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,}$/i;

    if (name.length < 3) { alert("Name must be at least 3 characters."); return false; }
    if (!email.match(emailPattern)) { alert("Invalid email."); return false; }
    if (!allowed.includes(membership)) { alert("Invalid membership type."); return false; }
    if (!expiry) { alert("Select expiry date."); return false; }

    return true;
}
</script>

<?php include "../includes/footer.php"; ?>
