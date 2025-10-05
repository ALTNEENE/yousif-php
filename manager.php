<?php
require __DIR__ . '/db.php';

// NOTE: In production, you should gate this page with authentication and role checks.

$db = new DatabaseConnection();
$pdo = $db->getPdo();

// Financial inputs and outputs summary
$stmtIn = $pdo->prepare("SELECT COALESCE(SUM(amount),0) AS total_input FROM financial_transactions WHERE type='input'");
$stmtIn->execute();
$totalInput = (float)$stmtIn->fetch()['total_input'];

$stmtOut = $pdo->prepare("SELECT COALESCE(SUM(amount),0) AS total_output FROM financial_transactions WHERE type='output'");
$stmtOut->execute();
$totalOutput = (float)$stmtOut->fetch()['total_output'];

// Reserved rooms list
$stmtRooms = $pdo->prepare("SELECT room_number, type, price_per_night, status FROM rooms WHERE status='reserved' OR status='occupied' ORDER BY room_number ASC");
$stmtRooms->execute();
$reservedRooms = $stmtRooms->fetchAll();

// Total income: sum of reservation total_amount (paid revenue)
$stmtRevenue = $pdo->prepare("SELECT COALESCE(SUM(total_amount),0) AS total_revenue FROM reservations");
$stmtRevenue->execute();
$totalRevenue = (float)$stmtRevenue->fetch()['total_revenue'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Manager Dashboard</title>
    <link rel="stylesheet" href="public/styles.css" />
</head>
<body>
    <div class="container">
        <div class="nav">
            <div class="brand">Manager Dashboard</div>
            <div class="links">
                <a href="index.php">Home</a>
            </div>
        </div>

        <div class="grid">
            <div class="card stat">
                <div class="label">Financial Input</div>
                <div class="value">$<?= number_format($totalInput, 2) ?></div>
                <div class="muted">Total incoming transactions</div>
            </div>
            <div class="card stat">
                <div class="label">Financial Output</div>
                <div class="value">$<?= number_format($totalOutput, 2) ?></div>
                <div class="muted">Total outgoing transactions</div>
            </div>
            <div class="card stat">
                <div class="label">Total Income</div>
                <div class="value">$<?= number_format($totalRevenue, 2) ?></div>
                <div class="muted">Sum of reservations revenue</div>
            </div>
        </div>

        <div class="card">
            <div class="section-title">Reserved and Occupied Rooms</div>
            <?php if (count($reservedRooms) === 0): ?>
                <p class="muted">No rooms currently reserved or occupied.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Room</th>
                            <th>Type</th>
                            <th>Price/Night</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reservedRooms as $r): ?>
                            <tr>
                                <td><?= htmlspecialchars($r['room_number']) ?></td>
                                <td><?= htmlspecialchars($r['type']) ?></td>
                                <td>$<?= number_format((float)$r['price_per_night'], 2) ?></td>
                                <td>
                                    <?php
                                        $status = $r['status'];
                                        $cls = $status === 'occupied' ? 'red' : ($status === 'reserved' ? 'yellow' : '');
                                    ?>
                                    <span class="badge <?= $cls ?>"><?= htmlspecialchars($status) ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>

