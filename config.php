<?php
// Database configuration for cloud-based database connection
// Set via environment variables when deploying (e.g., Azure, AWS RDS, CleverCloud, PlanetScale, etc.)
// Fallback to local defaults for development.

declare(strict_types=1);

function get_pdo(): PDO {
	$driver = getenv('DB_DRIVER') ?: 'mysql';
	$host = getenv('DB_HOST') ?: 'localhost';
	$port = getenv('DB_PORT') ?: '3306';
	$db   = getenv('DB_NAME') ?: 'hotel_app';
	$user = getenv('DB_USER') ?: 'root';
	$pass = getenv('DB_PASS') ?: '';

	if ($driver === 'mysql') {
		$dsn = "mysql:host={$host};port={$port};dbname={$db};charset=utf8mb4";
	} else if ($driver === 'pgsql') {
		$dsn = "pgsql:host={$host};port={$port};dbname={$db}";
	} else if ($driver === 'sqlsrv') {
		$dsn = "sqlsrv:Server={$host},{$port};Database={$db}";
	} else {
		throw new RuntimeException('Unsupported DB driver: ' . $driver);
	}

	$options = [
		PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
		PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
		PDO::ATTR_EMULATE_PREPARES => false,
	];

	return new PDO($dsn, $user, $pass, $options);
}

// Legacy function for backward compatibility with existing db.php
function get_db_config(): array {
	return [
		'db' => [
			'host' => getenv('DB_HOST') ?: 'localhost',
			'port' => getenv('DB_PORT') ?: '3306',
			'name' => getenv('DB_NAME') ?: 'hotel_app',
			'user' => getenv('DB_USER') ?: 'root',
			'pass' => getenv('DB_PASS') ?: '',
			'charset' => 'utf8mb4',
		],
	];
}

function ensure_session_started(): void {
	if (session_status() !== PHP_SESSION_ACTIVE) {
		session_start();
	}
}

function require_role(string $role): void {
	ensure_session_started();
	if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? null) !== $role) {
		header('Location: index.php');
		exit;
	}
}

function e(string $value): string {
	return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}


