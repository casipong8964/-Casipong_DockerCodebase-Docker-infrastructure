<?php
require_once 'db_config.php';
require_once 'fetch_api.php';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

$stmt = $pdo->prepare('SELECT * FROM bookings WHERE id = :id');
$stmt->execute([':id' => $id]);
$booking = $stmt->fetch();

if (!$booking) {
    header('Location: read.php');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $guest_name    = trim($_POST['guest_name'] ?? '');
    $room_type     = trim($_POST['room_type'] ?? '');
    $checkin_date  = $_POST['checkin_date'] ?? '';
    $checkout_date = $_POST['checkout_date'] ?? '';
    $status        = $_POST['status'] ?? 'Pending';
    $staff_id      = $_POST['assigned_staff_id'] ?? '';
    $staff_name    = $_POST['assigned_staff_name'] ?? '';

    if ($guest_name === '')    $errors[] = 'Guest name is required.';
    if ($room_type === '')     $errors[] = 'Room type is required.';
    if ($checkin_date === '')  $errors[] = 'Check-in date is required.';
    if ($checkout_date === '') $errors[] = 'Check-out date is required.';
    if ($checkin_date && $checkout_date && $checkout_date <= $checkin_date) {
        $errors[] = 'Check-out date must be after check-in date.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            'UPDATE bookings SET guest_name = :guest_name, room_type = :room_type,
             checkin_date = :checkin_date, checkout_date = :checkout_date,
             status = :status, assigned_staff_id = :staff_id, assigned_staff_name = :staff_name
             WHERE id = :id'
        );
        $stmt->execute([
            ':guest_name'    => $guest_name,
            ':room_type'     => $room_type,
            ':checkin_date'  => $checkin_date,
            ':checkout_date' => $checkout_date,
            ':status'        => $status,
            ':staff_id'      => $staff_id !== '' ? $staff_id : null,
            ':staff_name'    => $staff_name !== '' ? $staff_name : null,
            ':id'            => $id,
        ]);

        header('Location: read.php?updated=1');
        exit;
    }

    // keep the submitted values on screen if validation failed
    $booking = array_merge($booking, $_POST);
}

$employees = fetchEmployeesFromMicroservice();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Booking — Harbor &amp; Key</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@500;600&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header class="site-header">
    <div class="brand"><span class="key-icon">&#8942;</span>Harbor &amp; Key</div>
    <nav>
      <a href="index.html">Home</a>
      <a href="read.php">Bookings</a>
    </nav>
  </header>

  <div class="wrap">
    <span class="eyebrow">Main System — Edit</span>
    <h1>Edit booking</h1>

    <?php if (!empty($errors)): ?>
      <div class="alert alert-error"><?= htmlspecialchars(implode(' ', $errors)) ?></div>
    <?php endif; ?>

    <form class="form-card" method="POST" action="update.php?id=<?= (int)$id ?>">
      <input type="hidden" name="id" value="<?= (int)$id ?>">

      <label for="guest_name">Guest name</label>
      <input type="text" id="guest_name" name="guest_name" value="<?= htmlspecialchars($booking['guest_name']) ?>" required>

      <label for="room_type">Room type</label>
      <select id="room_type" name="room_type" required>
        <?php foreach (['Standard Room', 'Deluxe Room', 'Suite', 'Penthouse'] as $type): ?>
          <option value="<?= $type ?>" <?= ($booking['room_type'] === $type) ? 'selected' : '' ?>><?= $type ?></option>
        <?php endforeach; ?>
      </select>

      <label for="checkin_date">Check-in date</label>
      <input type="date" id="checkin_date" name="checkin_date" value="<?= htmlspecialchars($booking['checkin_date']) ?>" required>

      <label for="checkout_date">Check-out date</label>
      <input type="date" id="checkout_date" name="checkout_date" value="<?= htmlspecialchars($booking['checkout_date']) ?>" required>

      <label for="status">Status</label>
      <select id="status" name="status">
        <?php foreach (['Pending', 'Confirmed', 'Cancelled'] as $s): ?>
          <option value="<?= $s ?>" <?= ($booking['status'] === $s) ? 'selected' : '' ?>><?= $s ?></option>
        <?php endforeach; ?>
      </select>

      <label for="assigned_staff_id">Assigned staff</label>
      <select id="assigned_staff_id" name="assigned_staff_id" onchange="setStaffName(this)">
        <option value="">— Unassigned —</option>
        <?php foreach ($employees as $emp): ?>
          <option value="<?= (int)$emp['id'] ?>"
            data-name="<?= htmlspecialchars($emp['name']) ?>"
            <?= ((int)$booking['assigned_staff_id'] === (int)$emp['id']) ? 'selected' : '' ?>>
            <?= htmlspecialchars($emp['name']) ?> — <?= htmlspecialchars($emp['position']) ?>
          </option>
        <?php endforeach; ?>
      </select>
      <input type="hidden" id="assigned_staff_name" name="assigned_staff_name" value="<?= htmlspecialchars($booking['assigned_staff_name'] ?? '') ?>">

      <?php if (empty($employees)): ?>
        <p class="field-hint">Couldn't reach the Employee Microservice (port 81). Check that its container is running.</p>
      <?php else: ?>
        <p class="api-note">GET http://nginx:81/api.php — <?= count($employees) ?> employees loaded</p>
      <?php endif; ?>

      <div class="form-actions">
        <button type="submit" class="btn btn-brass">Save changes</button>
        <a href="read.php" class="btn btn-outline">Cancel</a>
      </div>
    </form>
  </div>

  <script src="script.js"></script>
</body>
</html>
