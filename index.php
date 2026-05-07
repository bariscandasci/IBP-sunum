<?php
require_once "includes/db.php";
require_once "includes/auth.php";
requireLogin();

$stats = [
    "members" => 0,
    "courts" => 0,
    "reservations" => 0,
    "monthly_income" => 0
];

$stats["members"] = (int)$conn->query("SELECT COUNT(*) AS c FROM members")->fetch_assoc()["c"];
$stats["courts"] = (int)$conn->query("SELECT COUNT(*) AS c FROM courts")->fetch_assoc()["c"];
$stats["reservations"] = (int)$conn->query("SELECT COUNT(*) AS c FROM reservations")->fetch_assoc()["c"];
$stats["monthly_income"] = (float)$conn->query("SELECT COALESCE(SUM(amount),0) AS total FROM payments WHERE MONTH(payment_date)=MONTH(CURDATE()) AND YEAR(payment_date)=YEAR(CURDATE())")->fetch_assoc()["total"];
?>
<?php include "includes/header.php"; ?>

<section class="card">
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION["full_name"]); ?></h2>
    <p>Manage members, courts and reservations from one place.</p>
</section>

<section class="grid">
    <article class="stat-card">
        <h3>Total Members</h3>
        <p><?php echo $stats["members"]; ?></p>
    </article>
    <article class="stat-card">
        <h3>Total Courts</h3>
        <p><?php echo $stats["courts"]; ?></p>
    </article>
    <article class="stat-card">
        <h3>Total Reservations</h3>
        <p><?php echo $stats["reservations"]; ?></p>
    </article>
    <article class="stat-card">
        <h3>Monthly Income</h3>
        <p>$<?php echo number_format($stats["monthly_income"], 2); ?></p>
    </article>
</section>

<?php include "includes/footer.php"; ?>
