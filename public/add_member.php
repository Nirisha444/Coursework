<?php
include "../config/db.php";
include "../includes/header.php";
include "../includes/admin_guard.php";
include "../includes/csrf.php";

verify_csrf(); 
$errors = [];
$success = "";
$name = $email = $membership = $expiry = "";

if (isset($_POST['add'])) {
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
            "INSERT INTO members (name, email, membership_type, expiry_date) 
             VALUES (:name, :email, :membership, :expiry)"
        );
        $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':membership' => $membership,
            ':expiry' => $expiry
        ]);
        $success = "Member added successfully!";
        $name = $email = $membership = $expiry = ""; 
    }
}
?>

<h2>Add Member</h2>

<?php foreach ($errors as $err): ?>
    <p style="color:red"><?= htmlspecialchars($err) ?></p>
<?php endforeach; ?>

<?php if ($success): ?>
    <p style="color:green"><?= htmlspecialchars($success) ?></p>
<?php endif; ?>

<form method="POST" onsubmit="return validateMemberForm()" novalidate>
    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

    <input type="text" name="name" id="member_name" placeholder="Full Name" value="<?= htmlspecialchars($name) ?>" required>
    <input type="email" name="email" id="member_email" placeholder="Email" value="<?= htmlspecialchars($email) ?>" required>

    <input type="text" name="membership" id="membership" placeholder="Gold, Silver, Platinum, Basic" value="<?= htmlspecialchars($membership) ?>" required>
    <span id="membershipMsg"></span>

    <input type="date" name="expiry" id="member_expiry" value="<?= htmlspecialchars($expiry) ?>">

    <button name="add">Add Member</button>
</form>

<script>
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


<script src="../assets/js/script.js"></script>


<?php include "../includes/footer.php"; ?>
