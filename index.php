<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

ensure_session_started();

// Very simple demo login: choose a role and a display name
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$name = trim($_POST['name'] ?? '');
	$role = $_POST['role'] ?? '';
	if ($name !== '' && in_array($role, ['manager', 'analyst'], true)) {
		$_SESSION['user'] = [ 'name' => $name, 'role' => $role ];
		header('Location: ' . ($role === 'manager' ? 'manager.php' : 'analyst.php'));
		exit;
	}
}

if (isset($_GET['logout'])) {
	session_destroy();
	header('Location: index.php');
	exit;
}
?>
<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title>Hotel App - Login</title>
	<link rel="stylesheet" href="public/styles.css" />
</head>
<body>
	<div class="container">
		<div class="header">
			<h1 class="title">Hotel Cloud App</h1>
			<?php if (isset($_SESSION['user'])): ?>
				<div>Signed in as <strong><?= e($_SESSION['user']['name']) ?></strong> (<?= e($_SESSION['user']['role']) ?>) · <a class="btn" href="index.php?logout=1">Logout</a></div>
			<?php endif; ?>
		</div>

		<div class="card">
			<h2 class="title">Sign in</h2>
			<p class="subtitle">Choose your role to continue.</p>
			<form method="post">
				<label>
					<span class="muted">Display name</span>
					<input type="text" name="name" placeholder="e.g., Alex" required />
				</label>
				<div class="spacer"></div>
				<label>
					<span class="muted">Role</span>
					<select name="role" required>
						<option value="manager">Hotel Manager</option>
						<option value="analyst">Data Analyst</option>
					</select>
				</label>
				<div class="spacer"></div>
				<button type="submit" class="btn primary">Continue</button>
			</form>
		</div>

		<div class="grid">
			<div class="card">
				<h3 class="title">Manager</h3>
				<p class="subtitle">Manage finance, reservations, and monitor income.</p>
				<a class="btn info" href="manager.php">Go to Manager Page</a>
			</div>
			<div class="card">
				<h3 class="title">Analyst</h3>
				<p class="subtitle">Analyze customer data and manage cloud transfers.</p>
				<a class="btn info" href="analyst.php">Go to Analyst Page</a>
			</div>
		</div>
	</div>
</body>
</html>


