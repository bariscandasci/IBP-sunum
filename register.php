<?php
require_once "includes/db.php";
require_once "includes/auth.php";

if (isLoggedIn()) {
    header("Location: index.php");
    exit;
}

$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullName = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";
    $planId = (int)($_POST["plan_id"] ?? 0);

    if ($fullName === "" || strlen($fullName) < 3) {
        $errors[] = "Full name must be at least 3 characters.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }
    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }
    if ($password !== $confirmPassword) {
        $errors[] = "Passwords do not match.";
    }
    if ($planId <= 0) {
        $errors[] = "Please select a membership plan.";
    }

    $checkStmt = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
    $checkStmt->bind_param("s", $email);
    $checkStmt->execute();
    $checkStmt->store_result();
    if ($checkStmt->num_rows > 0) {
        $errors[] = "This email is already registered.";
    }
    $checkStmt->close();

    if (empty($errors)) {
        $roleId = 2; // member
        $passwordSha = hash("sha256", $password);

        $insertUser = $conn->prepare("INSERT INTO users (role_id, full_name, email, password_sha, phone) VALUES (?, ?, ?, ?, ?)");
        $insertUser->bind_param("issss", $roleId, $fullName, $email, $passwordSha, $phone);
        if ($insertUser->execute()) {
            $newUserId = $insertUser->insert_id;
            $startDate = date("Y-m-d");

            $planStmt = $conn->prepare("SELECT duration_months FROM membership_plans WHERE plan_id = ?");
            $planStmt->bind_param("i", $planId);
            $planStmt->execute();
            $planStmt->bind_result($durationMonths);
            $planStmt->fetch();
            $planStmt->close();

            $endDate = date("Y-m-d", strtotime($startDate . " + " . (int)$durationMonths . " months"));

            $insertMember = $conn->prepare("INSERT INTO members (user_id, plan_id, membership_start, membership_end, status) VALUES (?, ?, ?, ?, 'active')");
            $insertMember->bind_param("iiss", $newUserId, $planId, $startDate, $endDate);
            $insertMember->execute();
            $insertMember->close();

            $success = "Registration successful. You can now log in.";
        } else {
            $errors[] = "Registration failed. Please try again.";
        }
        $insertUser->close();
    }
}

$plans = $conn->query("SELECT plan_id, plan_name, price, duration_months FROM membership_plans ORDER BY price");
?>
<?php include "includes/header.php"; ?>

<section class="card">
    <h2>Member Registration</h2>

    <?php if (!empty($errors)): ?>
        <div class="alert error">
            <?php foreach ($errors as $error): ?>
                <p><?php echo htmlspecialchars($error); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($success !== ""): ?>
        <div class="alert success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <form method="post" id="registerForm">
        <label>Full Name</label>
        <input type="text" name="full_name" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Phone</label>
        <input type="text" name="phone" required>

        <label>Membership Plan</label>
        <select name="plan_id" required>
            <option value="">-- Select Plan --</option>
            <?php while ($plan = $plans->fetch_assoc()): ?>
                <option value="<?php echo (int)$plan["plan_id"]; ?>">
                    <?php echo htmlspecialchars($plan["plan_name"] . " | " . $plan["duration_months"] . " months | $" . $plan["price"]); ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Password</label>
        <input type="password" name="password" required>

        <label>Confirm Password</label>
        <input type="password" name="confirm_password" required>

        <button type="submit">Register</button>
    </form>
</section>

<?php include "includes/footer.php"; ?>
