<?php
session_start();
require __DIR__ . '/../../config/config.php';

// Only logged-in users
if (empty($_SESSION['loggedin'])) {
    header('Location: index.php');
    exit;
}

// Logout handling
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>BONDA - Add New Question</title>

<!-- Bootstrap 5 -->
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

/* Card */
.card {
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

/* Custom BONDA button colors */
.btn-primary {
    background-color: var(--bonda) !important;
    border-color: var(--bonda) !important;
}

.btn-primary:hover,
.btn-primary:focus {
    background-color: var(--bonda-dark) !important;
    border-color: var(--bonda-dark) !important;
}


</style>
</head>
<body>

<?php if (!empty($_GET['success'])): ?>
    <div id="success-alert" class="position-fixed top-0 start-50 translate-middle-x mt-3 px-4 py-3 text-white bg-success rounded shadow"
     style="z-index: 9999; font-weight: 600;">
    Question added successfully
    </div>
<?php endif; ?>

<div class="page-wrapper">

<!-- TOP NAVBAR -->
<nav class="navbar navbar-light bg-white shadow-sm sticky-top d-flex justify-content-between px-3 px-md-4">
    <div class="d-flex align-items-center">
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

<!-- OFFCANVAS SIDEBAR FOR MOBILE -->
<div class="offcanvas offcanvas-start d-md-none" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="mobileSidebarLabel">Menu</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <ul class="nav flex-column">
            <li><a href="dashboard.php" class="nav-link"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a></li>
            <li><a href="question-list.php" class="nav-link"><i class="bi bi-list-check me-2"></i> View Questions</a></li>
            <li><a href="add-question.php" class="nav-link active"><i class="bi bi-plus-circle me-2"></i> Add New Question</a></li>
            <li><a href="upload-excel.php" class="nav-link"><i class="bi bi-file-earmark-spreadsheet me-2"></i> Upload Excel</a></li>
            <li><a href="export-json.php" class="nav-link"><i class="bi bi-download me-2"></i> Export JSON</a></li>
            <li><a href="settings.php" class="nav-link"><i class="bi bi-gear me-2"></i> Settings</a></li>
        </ul>
    </div>
</div>

<div class="content-wrapper">
    <!-- DESKTOP SIDEBAR -->
    <div class="d-none d-md-flex sidebar flex-column">
        <h5 class="fw-bold mb-4" style="color: #FFFFFF;">Menu</h5>
        <ul class="nav flex-column">
            <li><a href="dashboard.php" class="nav-link"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a></li>
            <li><a href="question-list.php" class="nav-link"><i class="bi bi-list-check me-2"></i> View Questions</a></li>
            <li><a href="add-question.php" class="nav-link active"><i class="bi bi-plus-circle me-2"></i> Add New Question</a></li>
            <li><a href="upload-excel.php" class="nav-link"><i class="bi bi-file-earmark-spreadsheet me-2"></i> Upload Excel</a></li>
            <li><a href="export-json.php" class="nav-link"><i class="bi bi-download me-2"></i> Export JSON</a></li>
            <li class="mt-auto"><a href="settings.php" class="nav-link"><i class="bi bi-gear me-2"></i> Settings</a></li>
        </ul>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <h2 class="fw-bold mb-4">Add New Question</h2>

        <div class="card">
            <form method="POST" action="save-question.php" id="questionForm">
                <!-- Question Text -->
                <div class="mb-3">
                    <label for="question_text" class="form-label">Question Text</label>
                    <textarea class="form-control" id="question_text" name="question_text" rows="3"
                        required
                        oninvalid="this.setCustomValidity('Please insert something.')"
                        oninput="this.setCustomValidity('')"></textarea>
                </div>

                <!-- Question Type -->
                <div class="mb-3">
                    <label for="question_type" class="form-label">Question Type</label>
                    <select class="form-select" id="question_type" name="question_type" required
                        oninvalid="this.setCustomValidity('Please select a question type.')"
                        oninput="this.setCustomValidity('')">
                        <option value="" disabled selected>Select type</option>
                        <option value="mcq">Multiple Choice (MCQ)</option>
                        <option value="structured">Structured</option>
                        <option value="essay">Essay</option>
                    </select>
                </div>

                <!-- MCQ Options -->
                <div id="mcq_fields" style="display:none;">
                    <div class="mb-2">
                        <label class="form-label">Option A</label>
                        <input type="text" class="form-control" name="option_a">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Option B</label>
                        <input type="text" class="form-control" name="option_b">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Option C</label>
                        <input type="text" class="form-control" name="option_c">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Option D</label>
                        <input type="text" class="form-control" name="option_d">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Correct Option</label>
                        <select class="form-select" name="correct_option">
                            <option value="" disabled selected>Select correct option</option>
                            <option value="a">A</option>
                            <option value="b">B</option>
                            <option value="c">C</option>
                            <option value="d">D</option>
                        </select>
                    </div>
                </div>

                <!-- Structured Expected Answer -->
                <div id="structured_fields" style="display:none;">
                    <div class="mb-3">
                        <label class="form-label">Expected Answer</label>
                        <textarea class="form-control" name="expected_answer" rows="3"></textarea>
                    </div>
                </div>

                <!-- Essay Model Answer -->
                <div id="essay_fields" style="display:none;">
                    <div class="mb-3">
                        <label class="form-label">Model Answer</label>
                        <textarea class="form-control" name="model_answer" rows="5"></textarea>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Save Question</button>
            </form>
        </div>
    </div>
</div>

<!-- FOOTER -->
<footer class="bg-white text-center text-muted py-3 shadow-sm mt-auto">
    <small>© 2025 Bonda — For teachers & admins. Mobile app connects via API.</small>
</footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
const typeSelect = document.getElementById('question_type');
const mcqFields = document.getElementById('mcq_fields');
const structuredFields = document.getElementById('structured_fields');
const essayFields = document.getElementById('essay_fields');

function setRequired(fields, required) {
    fields.forEach(f => {
        if (f.tagName === 'INPUT' || f.tagName === 'TEXTAREA' || f.tagName === 'SELECT') {
            f.required = required;
        }
    });
}

typeSelect.addEventListener('change', () => {
    const value = typeSelect.value;
    mcqFields.style.display = value === 'mcq' ? 'block' : 'none';
    structuredFields.style.display = value === 'structured' ? 'block' : 'none';
    essayFields.style.display = value === 'essay' ? 'block' : 'none';

    // Update required attributes dynamically
    setRequired(mcqFields.querySelectorAll('input, select'), value === 'mcq');
    setRequired(structuredFields.querySelectorAll('textarea'), value === 'structured');
    setRequired(essayFields.querySelectorAll('textarea'), value === 'essay');
});

// 3-second timeout to hide success message
setTimeout(() => {
    const alert = document.getElementById('success-alert');
    if (alert) {
        alert.style.transition = "opacity 0.5s ease";
        alert.style.opacity = "0";
        setTimeout(() => alert.remove(), 500);
    }
}, 3000);
</script>
</body>
</html>
