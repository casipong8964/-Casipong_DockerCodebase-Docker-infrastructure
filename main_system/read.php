<?php
require_once 'db_config.php';

$stmt = $pdo->query('SELECT * FROM bookings ORDER BY checkin_date DESC');
$bookings = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Bookings — Harbor &amp; Key</title>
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
      <a href="create.php">New Booking</a>
    </nav>
  </header>

  <div class="wrap">
    <span class="eyebrow">Main System — Bookings</span>
    <h1>All reservations</h1>

    <?php if (isset($_GET['created'])): ?>
      <div class="alert alert-success">Booking created.</div>
    <?php elseif (isset($_GET['updated'])): ?>
      <div class="alert alert-success">Booking updated.</div>
    <?php elseif (isset($_GET['deleted'])): ?>
      <div class="alert alert-success">Booking deleted.</div>
    <?php endif; ?>

    <?php if (empty($bookings)): ?>
      <div class="empty-state">
        No bookings yet. <a href="create.php">Create the first one</a>.
      </div>
    <?php else: ?>
      <div class="ledger">
        <?php foreach ($bookings as $b): ?>
          <div class="keycard">
            <div>
              <div class="guest"><?= htmlspecialchars($b['guest_name']) ?></div>
              <div class="meta">
                <?= htmlspecialchars($b['room_type']) ?> &middot;
                <?= htmlspecialchars($b['checkin_date']) ?> &rarr; <?= htmlspecialchars($b['checkout_date']) ?>
              </div>
              <div class="staff">
                Assigned staff:
                <?= $b['assigned_staff_name'] ? htmlspecialchars($b['assigned_staff_name']) : '— Unassigned —' ?>
              </div>
            </div>
            <span class="badge <?= htmlspecialchars($b['status']) ?>"><?= htmlspecialchars($b['status']) ?></span>

            <div class="row-actions">
              <a class="edit-link" href="update.php?id=<?= (int)$b['id'] ?>">Edit</a>
              <a class="delete-link" href="delete.php?id=<?= (int)$b['id'] ?>" onclick="return confirmDelete(event, '<?= htmlspecialchars($b['guest_name'], ENT_QUOTES) ?>')">Delete</a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>

  <script src="script.js"></script>
</body>
</html>
