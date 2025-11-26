<?php
session_start();

// Config is in bonda_qna/config/config.php
require __DIR__ . '/../../config/config.php';

// Only allow logged-in teachers
if (empty($_SESSION['loggedin']) || ($_SESSION['role'] ?? '') !== 'teacher') {
    header('Location: ../index.php');
    exit;
}

$userId = $_SESSION['user_id'];

// Total questions for this teacher
$totalStmt = $pdo->prepare("SELECT COUNT(*) as total FROM questions WHERE user_id = ?");
$totalStmt->execute([$userId]);
$totalQuestions = $totalStmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

// Count by type
$typeStmt = $pdo->prepare("SELECT question_type, COUNT(*) as count FROM questions WHERE user_id = ? GROUP BY question_type");
$typeStmt->execute([$userId]);
$typeCounts = $typeStmt->fetchAll(PDO::FETCH_KEY_PAIR); // returns array like ['mcq'=>68, 'essay'=>27, 'structured'=>27]

// Fetch the 5 most recent questions by this teacher (ordered by modified_at)
$recentStmt = $pdo->prepare("SELECT id, question_text, question_type, modified_at FROM questions WHERE user_id = ? ORDER BY modified_at DESC LIMIT 5");
$recentStmt->execute([$userId]);
$recentQuestions = $recentStmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BONDA Dashboard - Teacher Panel</title>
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

        .page-wrapper {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .content-wrapper {
            display: flex;
            flex: 1;
            min-height: 0;
        }

        /* Desktop Sidebar */
        .sidebar {
            width: 240px;
            background: var(--bonda);
            border-right: 1px solid #ddd;
            display: flex;
            flex-direction: column;
            padding: 1rem;
            height: calc(100vh - 70px);
            position: sticky;
            top: 70px;
            overflow-y: auto;
            border-bottom-right-radius: 16px;
        }

        .sidebar .nav-link {
            color: #FFFFFF;
            font-weight: 500;
            border-radius: 8px;
            margin-bottom: 6px;
        }

        .sidebar .nav-link.active {
            background: #FFFFFF;
            color: var(--bonda) !important;
        }

        .sidebar .nav-link:hover {
            background: var(--bonda-dark);
            color: white !important;
        }

        /* Mobile Offcanvas Sidebar */
        .offcanvas-start {
            width: 240px;
            background: var(--bonda);
        }

        .offcanvas-body {
            padding: 0;
        }

        .offcanvas-body .nav-link {
            color: #FFFFFF;
            font-weight: 500;
            border-radius: 8px;
            margin-bottom: 6px;
        }

        .offcanvas-body .nav-link.active {
            background: #FFFFFF;
            color: var(--bonda) !important;
        }

        .offcanvas-body .nav-link:hover {
            background: var(--bonda-dark);
            color: white !important;
        }

        .offcanvas-header .offcanvas-title {
            color: #FFFFFF;
        }

        .offcanvas-header .btn-close {
            filter: invert(1);
        }

        /* Main content */
        .main-content {
            flex-grow: 1;
            padding: 1.5rem;
        }

        .metric-card {
            border-radius: 16px;
            padding: 25px;
            background: white;
            box-shadow: 0 2px 12px rgba(0,0,0,0.1);
        }

        /* Footer */
        footer {
            margin-top: auto;
            width: 100%;
        }

        /* Navbar full width */
        .navbar {
            width: 100%;
        }
    </style>
</head>
<body>

    <!-- PAGE WRAPPER START -->
    <div class="page-wrapper">

        <!-- TOP NAVBAR START -->
        <nav class="navbar navbar-light bg-white shadow-sm sticky-top d-flex justify-content-between px-3 px-md-4">
            <div class="d-flex align-items-center">
                <!-- Hamburger for mobile -->
                <button class="btn btn-outline-secondary d-md-none me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar">
                    <i class="bi bi-list"></i>
                </button>

                <a class="navbar-brand d-flex align-items-center" href="#">
                    <img src="../../assets/bonda_logo.jpg" alt="BONDA Logo" height="40" class="me-2">
                    <span class="fw-bold" style="color: var(--bonda); font-size: 1.25rem;">Bonda</span>
                </a>
            </div>

            <div class="d-flex align-items-center">
                <div class="bg-primary text-white rounded-circle d-flex justify-content-center align-items-center me-3"
                    style="width:40px; height:40px; font-size:1.1rem; background-color: var(--bonda-dark) !important;">
                    <?= strtoupper(substr($_SESSION['name'], 0, 1)) ?>
                </div>
                <a href="../index.php?logout" class="btn btn-outline-danger btn-sm">Logout</a>
            </div>
        </nav>
        <!-- TOP NAVBAR END -->

        <!-- MOBILE SIDEBAR OFFCANVAS START -->
        <div class="offcanvas offcanvas-start d-md-none" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title" id="mobileSidebarLabel">Menu</h5>
                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body">
                <ul class="nav flex-column">
                    <li><a href="dashboard.php" class="nav-link active"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a></li>
                    <li><a href="question-list.php" class="nav-link"><i class="bi bi-list-check me-2"></i> View Questions</a></li>
                    <li><a href="add-question.php" class="nav-link"><i class="bi bi-plus-circle me-2"></i> Add New Question</a></li>
                    <li><a href="upload-excel.php" class="nav-link"><i class="bi bi-file-earmark-spreadsheet me-2"></i> Upload Excel</a></li>
                    <li><a href="export-json.php" class="nav-link"><i class="bi bi-download me-2"></i> Export JSON</a></li>
                    <li><a href="settings.php" class="nav-link"><i class="bi bi-gear me-2"></i> Settings</a></li>
                </ul>
            </div>
        </div>
        <!-- MOBILE SIDEBAR OFFCANVAS END -->

        <!-- CONTENT WRAPPER START -->
        <div class="content-wrapper">

            <!-- DESKTOP SIDEBAR START -->
            <div class="d-none d-md-flex sidebar flex-column">
                <h5 class="fw-bold mb-4" style="color: #FFFFFF;">Menu</h5>
                <ul class="nav flex-column">
                    <li><a href="dashboard.php" class="nav-link active"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a></li>
                    <li><a href="question-list.php" class="nav-link"><i class="bi bi-list-check me-2"></i> View Questions</a></li>
                    <li><a href="add-question.php" class="nav-link"><i class="bi bi-plus-circle me-2"></i> Add New Question</a></li>
                    <li><a href="upload-excel.php" class="nav-link"><i class="bi bi-file-earmark-spreadsheet me-2"></i> Upload Excel</a></li>
                    <li><a href="export-json.php" class="nav-link"><i class="bi bi-download me-2"></i> Export JSON</a></li>
                    <li class="mt-auto">
                        <a href="settings.php" class="nav-link"><i class="bi bi-gear me-2"></i> Settings</a>
                    </li>
                </ul>
            </div>
            <!-- DESKTOP SIDEBAR END -->

            <!-- MAIN CONTENT START -->
            <div class="main-content">

                <h2 class="fw-bold mb-4">Welcome, <?= htmlspecialchars($_SESSION['name']) ?>!</h2>

                <!-- METRICS CARDS START -->
                <div class="row g-4 mb-4">
                    <div class="col-md-3 col-6">
                        <div class="metric-card">
                            <h6 class="text-muted">Total Questions</h6>
                            <h2 class="fw-bold" style="color: var(--bonda-dark);"><?= $totalQuestions ?></h2>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="metric-card">
                            <h6 class="text-muted">MCQ Questions</h6>
                            <h2 class="fw-bold" style="color: var(--bonda-dark);"><?= $typeCounts['mcq'] ?? 0 ?></h2>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="metric-card">
                            <h6 class="text-muted">Essay Questions</h6>
                            <h2 class="fw-bold" style="color: var(--bonda-dark);"><?= $typeCounts['essay'] ?? 0 ?></h2>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="metric-card">
                            <h6 class="text-muted">Structured</h6>
                            <h2 class="fw-bold" style="color: var(--bonda-dark);"><?= $typeCounts['structured'] ?? 0 ?></h2>
                        </div>
                    </div>
                </div>
                <!-- METRICS CARDS END -->

                <!-- RECENT QUESTIONS TABLE START -->
                <div class="chart-card">
                    <h5 class="fw-bold mb-3">Recent Questions</h5>
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Question</th>
                                <th>Type</th>
                                <th>Date Modified</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($recentQuestions)): ?>
                                <?php foreach ($recentQuestions as $q): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($q['id']) ?></td>
                                        <td><?= htmlspecialchars($q['question_text']) ?></td>
                                        <td><?= ucfirst(htmlspecialchars($q['question_type'])) ?></td>
                                        <td><?= date('Y-m-d', strtotime($q['modified_at'])) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="4" class="text-center">No questions found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <!-- RECENT QUESTIONS TABLE END -->

            </div>
            <!-- MAIN CONTENT END -->

        </div>
        <!-- CONTENT WRAPPER END -->

        <!-- FOOTER START -->
        <footer class="bg-white text-center text-muted py-3 shadow-sm mt-auto w-100">
            <small>© 2025 Bonda — For teachers & admins. Mobile app connects via API.</small>
        </footer>
        <!-- FOOTER END -->

    </div>
    <!-- PAGE WRAPPER END -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
