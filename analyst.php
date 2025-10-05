<?php
require __DIR__ . '/db.php';

// NOTE: In production, protect this page via authentication and role checks.

$db = new DatabaseConnection();
$pdo = $db->getPdo();

// Basic analytics: count customers, group by preferred_system, top service requests
$counts = $pdo->query("SELECT COUNT(*) AS customers FROM customers")->fetch();
$totalCustomers = (int)($counts['customers'] ?? 0);

$systems = $pdo->query("SELECT preferred_system AS system, COUNT(*) AS cnt FROM customers WHERE preferred_system IS NOT NULL AND preferred_system <> '' GROUP BY preferred_system ORDER BY cnt DESC")->fetchAll();

$requests = $pdo->query("SELECT service_request, COUNT(*) AS cnt FROM customers WHERE service_request IS NOT NULL AND service_request <> '' GROUP BY service_request ORDER BY cnt DESC LIMIT 10")->fetchAll();

// Strategy plans
$plans = $pdo->query("SELECT id, title, body, active, created_at FROM strategy_plans ORDER BY active DESC, created_at DESC")->fetchAll();

// System selection (simple example stores the chosen system label on customers who lack one)
$message = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'set_system' && !empty($_POST['system_label'])) {
        $label = trim($_POST['system_label']);
        $stmt = $pdo->prepare("UPDATE customers SET preferred_system = :label WHERE (preferred_system IS NULL OR preferred_system = '')");
        $stmt->execute([':label' => $label]);
        $message = "Applied system label to customers missing one.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Data Analyst</title>
    <link rel="stylesheet" href="public/styles.css" />
</head>
<body>
    <div class="container">
        <div class="nav">
            <div class="brand">Data Analyst Workspace</div>
            <div class="links">
                <a href="index.php">Home</a>
            </div>
        </div>

        <?php if ($message): ?>
            <div class="notice"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <div class="grid">
            <div class="card stat">
                <div class="label">Total Customers</div>
                <div class="value"><?= number_format($totalCustomers) ?></div>
                <div class="muted">Records in cloud database</div>
            </div>

            <div class="card">
                <div class="section-title">Preferred Systems</div>
                <?php if (!$systems): ?>
                    <p class="muted">No preferred system data yet.</p>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>System</th>
                                <th>Count</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($systems as $row): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['system']) ?></td>
                                    <td><?= number_format((int)$row['cnt']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>

            <div class="card">
                <div class="section-title">Top Service Requests</div>
                <?php if (!$requests): ?>
                    <p class="muted">No request data yet.</p>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Request</th>
                                <th>Count</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($requests as $row): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['service_request']) ?></td>
                                    <td><?= number_format((int)$row['cnt']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>

        <div class="card">
            <div class="section-title">Select Appropriate System</div>
            <form method="post" class="inline">
                <input type="hidden" name="action" value="set_system" />
                <input type="text" name="system_label" placeholder="e.g., CRM-A, CRM-B" required />
                <button class="btn" type="submit">Apply to Missing Customers</button>
            </form>
        </div>

        <div class="card">
            <div class="section-title">Operational Strategy Plans</div>
            <?php if (!$plans): ?>
                <p class="muted">No plans found.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Active</th>
                            <th>Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($plans as $p): ?>
                            <tr>
                                <td><?= htmlspecialchars($p['title']) ?></td>
                                <td><?= $p['active'] ? '<span class="badge green">Active</span>' : '<span class="badge">Inactive</span>' ?></td>
                                <td class="muted"><?= htmlspecialchars($p['created_at']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>

        <div class="card">
            <div class="section-title">Transfer Customer Data to Cloud</div>
            <form class="inline" action="upload.php" method="post" enctype="multipart/form-data">
                <input type="file" name="csv" accept=".csv" required />
                <select name="system_default">
                    <option value="">System (optional)</option>
                    <option>CRM-A</option>
                    <option>CRM-B</option>
                    <option>CRM-C</option>
                </select>
                <button class="btn" type="submit">Upload CSV</button>
                <span class="muted">Columns: full_name,email,phone,service_request,preferred_system</span>
            </form>
        </div>
    </div>
</body>
</html>

