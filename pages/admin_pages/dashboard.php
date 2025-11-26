<?php
session_start();
require __DIR__ . '/../../config/config.php';

// Only logged-in users
if (empty($_SESSION['loggedin'])) {
    header('Location: ../../index.php');
    exit;
}

// Logout handling
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: ../../index.php');
    exit;
}

// Role-based redirection
if ($_SESSION['role'] === 'teacher' && strpos($_SERVER['PHP_SELF'], '/teacher_pages/') === false) {
    // If teacher tries to access admin page, redirect to teacher dashboard
    header('Location: ../teacher_pages/dashboard.php');
    exit;
} elseif ($_SESSION['role'] === 'admin' && strpos($_SERVER['PHP_SELF'], '/admin_pages/') === false) {
    header('Location: ../admin_pages/dashboard.php');
    exit;
} else if ($_SESSION['role'] !== 'teacher' && $_SESSION['role'] !== 'admin') {
    session_destroy();
    header('Location: ../../index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>BONDA Dashboard - Admin Panel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<style>
:root {
    --bonda: #528AAE;
    --bonda-dark: #17527cff;
    --bonda-bg: #EEF6FB;
}

body, html {
    margin: 0;
    padding: 0;
    min-height: 100%;
    background: var(--bonda-bg);
}

.page-wrapper { display: flex; flex-direction: column; min-height: 100vh; }
.content-wrapper { display: flex; flex: 1; min-height: 0; }

.sidebar { width: 240px; background: var(--bonda); border-right: 1px solid #ddd; display: flex; flex-direction: column; padding: 1rem; height: calc(100vh - 70px); position: sticky; top: 70px; overflow-y: auto; border-bottom-right-radius: 16px; }
.sidebar .nav-link { color: #FFFFFF; font-weight: 500; border-radius: 8px; margin-bottom: 6px; }
.sidebar .nav-link.active { background: #FFFFFF; color: var(--bonda) !important; }
.sidebar .nav-link:hover { background: var(--bonda-dark); color: white !important; }

.main-content { flex-grow: 1; padding: 1.5rem; }

.metric-card { border-radius: 16px; background: white; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
.chart-card { border-radius: 16px; background: white; padding: 25px; box-shadow: 0 2px 12px rgba(0,0,0,0.1); }

footer { margin-top: auto; }
</style>
</head>
<body>
<div class="page-wrapper">

<nav class="navbar navbar-light bg-white shadow-sm sticky-top d-flex justify-content-between px-3 px-md-4">
    <div class="d-flex align-items-center">
        <a class="navbar-brand d-flex align-items-center" href="#">
            <img src="../assets/bonda_logo.jpg" alt="BONDA Logo" height="40" class="me-2">
            <span class="fw-bold" style="color: var(--bonda); font-size: 1.25rem;">Bonda</span>
        </a>
    </div>
    <div class="d-flex align-items-center">
        <div class="bg-primary text-white rounded-circle d-flex justify-content-center align-items-center me-3"
             style="width:40px; height:40px; font-size:1.1rem; background-color: var(--bonda-dark) !important;">
            <?= strtoupper(substr($_SESSION['name'], 0, 1)) ?>
        </div>
        <a href="?logout" class="btn btn-outline-danger btn-sm">Logout</a>
    </div>
</nav>

<div class="content-wrapper">
    <div class="d-none d-md-flex sidebar flex-column">
        <h5 class="fw-bold mb-4" style="color: #FFFFFF;">Menu</h5>
        <ul class="nav flex-column">
            <li><a href="dashboard.php" class="nav-link active"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a></li>
            <li><a href="manage-teachers.php" class="nav-link"><i class="bi bi-people me-2"></i> Manage Teachers</a></li>
            <li><a href="manage-questions.php" class="nav-link"><i class="bi bi-list-check me-2"></i> Manage Questions</a></li>
            <li class="mt-auto"><a href="settings.php" class="nav-link"><i class="bi bi-gear me-2"></i> Settings</a></li>
        </ul>
    </div>

    <div class="main-content">
        <h2 class="fw-bold mb-4">Welcome Admin, <?= htmlspecialchars($_SESSION['name']) ?>!</h2>
        <div class="row g-4 mb-4">
            <div class="col-md-3 col-6"><div class="metric-card"><h6 class="text-muted">Total Teachers</h6><h2 class="fw-bold">12</h2></div></div>
            <div class="col-md-3 col-6"><div class="metric-card"><h6 class="text-muted">Total Questions</h6><h2 class="fw-bold">142</h2></div></div>
            <div class="col-md-3 col-6"><div class="metric-card"><h6 class="text-muted">Active Teachers</h6><h2 class="fw-bold">10</h2></div></div>
            <div class="col-md-3 col-6"><div class="metric-card"><h6 class="text-muted">Pending Approvals</h6><h2 class="fw-bold">3</h2></div></div>
        </div>

        <div class="chart-card">
            <h5 class="fw-bold mb-3">Recent Activities</h5>
            <table class="table table-hover">
                <thead class="table-light">
                    <tr><th>ID</th><th>Activity</th><th>User</th><th>Date</th></tr>
                </thead>
                <tbody>
                    <tr><td>201</td><td>Added new question</td><td>Teacher A</td><td>2024-11-22</td></tr>
                    <tr><td>202</td><td>Updated question</td><td>Teacher B</td><td>2024-11-21</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<footer class="bg-white text-center text-muted py-3 shadow-sm mt-auto w-100">
    <small>© 2025 Bonda — Admin Panel. Mobile app connects via API.</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
