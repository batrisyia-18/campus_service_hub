<?php
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$service_id = (int) $_GET['id'];

// Get service info first
$stmt = $conn->prepare("SELECT * FROM services WHERE id = ?");
$stmt->bind_param("i", $service_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    header("Location: dashboard.php");
    exit();
}

$service = $result->fetch_assoc();

// Permission check: admin or owner only
if ($_SESSION['role'] !== 'admin' && $service['user_id'] != $_SESSION['user_id']) {
    die("Unauthorized access.");
}

// Delete image from folder if exists
if (!empty($service['image']) && file_exists("uploads/" . $service['image'])) {
    unlink("uploads/" . $service['image']);
}

// Delete record from database
$delete = $conn->prepare("DELETE FROM services WHERE id = ?");
$delete->bind_param("i", $service_id);

if ($delete->execute()) {
    header("Location: dashboard.php?success=Service deleted successfully");
    exit();
} else {
    header("Location: dashboard.php?success=Failed to delete service");
    exit();
}
?>