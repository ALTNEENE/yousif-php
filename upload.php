<?php
require __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: analyst.php');
    exit;
}

$db = new DatabaseConnection();
$pdo = $db->getPdo();

$defaultSystem = isset($_POST['system_default']) ? trim((string)$_POST['system_default']) : '';

if (!isset($_FILES['csv']) || $_FILES['csv']['error'] !== UPLOAD_ERR_OK) {
    header('Location: analyst.php');
    exit;
}

$tmpPath = $_FILES['csv']['tmp_name'];
$handle = fopen($tmpPath, 'r');
if ($handle === false) {
    header('Location: analyst.php');
    exit;
}

// Expect header row: full_name,email,phone,service_request,preferred_system
$header = fgetcsv($handle);
$expected = ['full_name','email','phone','service_request','preferred_system'];

function normalize_header($v) { return strtolower(trim((string)$v)); }
$header = array_map('normalize_header', $header ?: []);

$indices = [];
foreach ($expected as $col) {
    $indices[$col] = array_search($col, $header, true);
}

// Prepare insert
$stmt = $pdo->prepare("INSERT INTO customers (full_name, email, phone, service_request, preferred_system) VALUES (:full_name, :email, :phone, :service_request, :preferred_system)");

$count = 0;
while (($row = fgetcsv($handle)) !== false) {
    $fullName = $indices['full_name'] !== false ? trim((string)$row[$indices['full_name']]) : '';
    if ($fullName === '') { continue; }

    $email = $indices['email'] !== false ? trim((string)$row[$indices['email']]) : null;
    $phone = $indices['phone'] !== false ? trim((string)$row[$indices['phone']]) : null;
    $service = $indices['service_request'] !== false ? trim((string)$row[$indices['service_request']]) : null;
    $system = $indices['preferred_system'] !== false ? trim((string)$row[$indices['preferred_system']]) : '';
    if ($system === '' && $defaultSystem !== '') { $system = $defaultSystem; }

    $stmt->execute([
        ':full_name' => $fullName,
        ':email' => $email !== '' ? $email : null,
        ':phone' => $phone !== '' ? $phone : null,
        ':service_request' => $service !== '' ? $service : null,
        ':preferred_system' => $system !== '' ? $system : null,
    ]);
    $count++;
}
fclose($handle);

header('Location: analyst.php');
exit;
?>

