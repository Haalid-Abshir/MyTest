<?php
include 'db.php';
session_start();

// Accept POST id (from form) or fallback to GET for compatibility
$id = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$id = isset($_POST['id']) ? (int)$_POST['id'] : null;
} else {
	$id = isset($_GET['id']) ? (int)$_GET['id'] : null;
}

if ($id) {
	$d = $pdo->prepare('DELETE FROM users WHERE id = ?');
	$d->execute([$id]);
	$_SESSION['success'] = 'User deleted.';
}

header('Location: index.php');
exit;
?>
