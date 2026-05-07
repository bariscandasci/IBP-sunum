<?php
require_once "includes/db.php";
require_once "includes/auth.php";

if (isLoggedIn()) {
    header("Location: index.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === "") {
        $error = "Please fill all fields correctly.";
    } else {
        $passwordSha = hash("sha256", $password);
        $stmt = $conn->prepare("SELECT user_id, full_name, role_id FROM users WHERE email = ? AND password_sha = ?");
        $stmt->bind_param("ss", $email, $passwordSha);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            $_SESSION["user_id"] = (int)$user["user_id"];
            $_SESSION["full_name"] = $user["full_name"];
            $_SESSION["role_id"] = (int)$user["role_id"];
            header("Location: index.php");
            exit;
        } else {
            $error = "Invalid email or password.";
        }
        $stmt->close();
    }
}
?>
<?php include "includes/header.php"; ?>

<section class="card">
    <h2>Login</h2>

    <?php if ($error !== ""): ?>
        <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="post" id="loginForm">
        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>
    </form>
</section>

<?php include "includes/footer.php"; ?>
