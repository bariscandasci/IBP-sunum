<?php
require_once "includes/db.php";
require_once "includes/auth.php";
requireLogin();

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["create_reservation"])) {
    $memberId = (int)($_POST["member_id"] ?? 0);
    $courtId = (int)($_POST["court_id"] ?? 0);
    $date = $_POST["reservation_date"] ?? "";
    $start = $_POST["start_time"] ?? "";
    $end = $_POST["end_time"] ?? "";

    if ($memberId <= 0 || $courtId <= 0 || $date === "" || $start === "" || $end === "") {
        $error = "Please fill all reservation fields.";
    } elseif ($start >= $end) {
        $error = "Start time must be earlier than end time.";
    } else {
        $stmt = $conn->prepare("INSERT INTO reservations (member_id, court_id, reservation_date, start_time, end_time, reservation_status) VALUES (?, ?, ?, ?, ?, 'booked')");
        $stmt->bind_param("iisss", $memberId, $courtId, $date, $start, $end);
        if ($stmt->execute()) {
            $message = "Reservation created successfully.";
        } else {
            $error = "Could not create reservation.";
        }
        $stmt->close();
    }
}

if (isset($_GET["delete"])) {
    $deleteId = (int)$_GET["delete"];
    $stmt = $conn->prepare("DELETE FROM reservations WHERE reservation_id = ?");
    $stmt->bind_param("i", $deleteId);
    if ($stmt->execute()) {
        $message = "Reservation deleted.";
    } else {
        $error = "Deletion failed.";
    }
    $stmt->close();
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update_status"])) {
    $reservationId = (int)($_POST["reservation_id"] ?? 0);
    $status = $_POST["reservation_status"] ?? "booked";
    $allowed = ["booked", "completed", "cancelled"];
    if ($reservationId > 0 && in_array($status, $allowed, true)) {
        $stmt = $conn->prepare("UPDATE reservations SET reservation_status = ? WHERE reservation_id = ?");
        $stmt->bind_param("si", $status, $reservationId);
        if ($stmt->execute()) {
            $message = "Reservation status updated.";
        } else {
            $error = "Update failed.";
        }
        $stmt->close();
    }
}

$courts = $conn->query("SELECT c.court_id, c.court_name, s.sport_name FROM courts c JOIN sports s ON c.sport_id = s.sport_id ORDER BY c.court_name");
$reservations = $conn->query("
    SELECT r.reservation_id, u.full_name, s.sport_name, c.court_name, r.reservation_date, r.start_time, r.end_time, r.reservation_status
    FROM reservations r
    JOIN members m ON r.member_id = m.member_id
    JOIN users u ON m.user_id = u.user_id
    JOIN courts c ON r.court_id = c.court_id
    JOIN sports s ON c.sport_id = s.sport_id
    ORDER BY r.reservation_date DESC, r.start_time DESC
");
?>
<?php include "includes/header.php"; ?>

<section class="card">
    <h2>Reservation Management (CRUD)</h2>
    <?php if ($message !== ""): ?><div class="alert success"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>
    <?php if ($error !== ""): ?><div class="alert error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

    <form method="post" id="reservationForm">
        <input type="hidden" name="create_reservation" value="1">

        <label>Member Search (AJAX)</label>
        <input type="text" id="memberSearch" placeholder="Type member name...">
        <div id="memberResults"></div>
        <input type="hidden" name="member_id" id="selectedMemberId" required>

        <label>Court</label>
        <select name="court_id" required>
            <option value="">-- Select Court --</option>
            <?php while ($court = $courts->fetch_assoc()): ?>
                <option value="<?php echo (int)$court["court_id"]; ?>">
                    <?php echo htmlspecialchars($court["court_name"] . " - " . $court["sport_name"]); ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Date</label>
        <input type="date" name="reservation_date" required>

        <label>Start Time</label>
        <input type="time" name="start_time" required>

        <label>End Time</label>
        <input type="time" name="end_time" required>

        <button type="submit">Add Reservation</button>
    </form>
</section>

<section class="card">
    <h2>Reservation List</h2>
    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Member</th>
            <th>Sport</th>
            <th>Court</th>
            <th>Date</th>
            <th>Time</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php while ($row = $reservations->fetch_assoc()): ?>
            <tr>
                <td><?php echo (int)$row["reservation_id"]; ?></td>
                <td><?php echo htmlspecialchars($row["full_name"]); ?></td>
                <td><?php echo htmlspecialchars($row["sport_name"]); ?></td>
                <td><?php echo htmlspecialchars($row["court_name"]); ?></td>
                <td><?php echo htmlspecialchars($row["reservation_date"]); ?></td>
                <td><?php echo htmlspecialchars(substr($row["start_time"], 0, 5) . " - " . substr($row["end_time"], 0, 5)); ?></td>
                <td>
                    <form method="post" class="inline-form">
                        <input type="hidden" name="update_status" value="1">
                        <input type="hidden" name="reservation_id" value="<?php echo (int)$row["reservation_id"]; ?>">
                        <select name="reservation_status">
                            <option value="booked" <?php echo $row["reservation_status"] === "booked" ? "selected" : ""; ?>>booked</option>
                            <option value="completed" <?php echo $row["reservation_status"] === "completed" ? "selected" : ""; ?>>completed</option>
                            <option value="cancelled" <?php echo $row["reservation_status"] === "cancelled" ? "selected" : ""; ?>>cancelled</option>
                        </select>
                        <button type="submit">Update</button>
                    </form>
                </td>
                <td>
                    <a class="danger" href="reservations.php?delete=<?php echo (int)$row["reservation_id"]; ?>" onclick="return confirm('Delete this reservation?')">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</section>

<script src="assets/js/ajax-search.js"></script>
<?php include "includes/footer.php"; ?>
