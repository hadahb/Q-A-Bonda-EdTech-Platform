<?php
session_start();

// Config
require __DIR__ . '/../../config/config.php';

// Only allow logged-in teachers
if (empty($_SESSION['loggedin']) || ($_SESSION['role'] ?? '') !== 'teacher') {
    header('Location: ../index.php');
    exit;
}

// Use user_id directly from session
if (empty($_SESSION['user_id'])) {
    die("User ID not found in session.");
}

$userId = $_SESSION['user_id'];

// Fetch questions for this teacher
try {
    $stmt = $pdo->prepare("SELECT id, question_text, question_type, created_at FROM questions WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$userId]);
    $questions = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>BONDA - View Questions</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<style>
:root {
    --bonda: #528AAE;
    --bonda-dark: #17527cff;
    --bonda-bg: #EEF6FB;
}
body, html {
    margin: 0; padding: 0; min-height: 100%; background: var(--bonda-bg);
}
.page-wrapper { display: flex; flex-direction: column; min-height: 100vh; }
.content-wrapper { display: flex; flex: 1; min-height: 0; }
/* Sidebar */
.sidebar { width: 240px; background: var(--bonda); border-right:1px solid #ddd; display:flex; flex-direction:column; padding:1rem; height:calc(100vh-70px); position:sticky; top:70px; overflow-y:auto; border-bottom-right-radius:16px; }
.sidebar .nav-link { color:#fff; font-weight:500; border-radius:8px; margin-bottom:6px; }
.sidebar .nav-link.active { background:#fff; color:var(--bonda) !important; }
.sidebar .nav-link:hover { background: var(--bonda-dark); color:#fff !important; }
/* Offcanvas sidebar */
.offcanvas-start { width: 240px; background: var(--bonda); }
.offcanvas-body { padding:0; }
.offcanvas-body .nav-link { color:#fff; font-weight:500; border-radius:8px; margin-bottom:6px; }
.offcanvas-body .nav-link.active { background:#fff; color:var(--bonda) !important; }
.offcanvas-body .nav-link:hover { background: var(--bonda-dark); color:#fff !important; }
.offcanvas-header .offcanvas-title { color:#fff; }
.offcanvas-header .btn-close { filter: invert(1); }
/* Main content */
.main-content { flex-grow:1; padding:1.5rem; }
/* Card */
.card { border-radius:16px; padding:25px; background:white; box-shadow:0 2px 12px rgba(0,0,0,0.1); }
/* Footer */
footer { width:100%; }
/* Navbar full width */
.navbar { width:100%; }
/* Notification */
#notification {
    position: fixed;
    top: 20px;
    left: 50%;
    transform: translateX(-50%);
    min-width: 250px;
    padding: 12px 20px;
    border-radius: 8px;
    color: #fff;
    font-weight: 500;
    display: none;
    z-index: 1055;
    opacity: 0;
    transition: opacity 0.5s ease;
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
<div class="page-wrapper">

<!-- Notification -->
<div id="notification"></div>

<!-- Navbar -->
<nav class="navbar navbar-light bg-white shadow-sm sticky-top d-flex justify-content-between px-3 px-md-4">
    <div class="d-flex align-items-center">
        <button class="btn btn-outline-secondary d-md-none me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar">
            <i class="bi bi-list"></i>
        </button>
        <a class="navbar-brand d-flex align-items-center" href="#">
            <img src="../../assets/bonda_logo.jpg" alt="BONDA Logo" height="40" class="me-2">
            <span class="fw-bold" style="color: var(--bonda); font-size:1.25rem;">Bonda</span>
        </a>
    </div>
    <div class="d-flex align-items-center">
        <div class="bg-primary text-white rounded-circle d-flex justify-content-center align-items-center me-3"
            style="width:40px; height:40px; font-size:1.1rem; background-color: var(--bonda-dark) !important;">
            <?= strtoupper(substr($_SESSION['name'],0,1)) ?>
        </div>
        <a href="../index.php?logout" class="btn btn-outline-danger btn-sm">Logout</a>
    </div>
</nav>

<!-- Mobile Sidebar -->
<div class="offcanvas offcanvas-start d-md-none" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="mobileSidebarLabel">Menu</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <ul class="nav flex-column">
            <li><a href="dashboard.php" class="nav-link"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a></li>
            <li><a href="question-list.php" class="nav-link active"><i class="bi bi-list-check me-2"></i> View Questions</a></li>
            <li><a href="add-question.php" class="nav-link"><i class="bi bi-plus-circle me-2"></i> Add New Question</a></li>
            <li><a href="upload-excel.php" class="nav-link"><i class="bi bi-file-earmark-spreadsheet me-2"></i> Upload Excel</a></li>
            <li><a href="export-json.php" class="nav-link"><i class="bi bi-download me-2"></i> Export JSON</a></li>
            <li><a href="settings.php" class="nav-link"><i class="bi bi-gear me-2"></i> Settings</a></li>
        </ul>
    </div>
</div>

<!-- Content -->
<div class="content-wrapper">
    <!-- Desktop Sidebar -->
    <div class="d-none d-md-flex sidebar flex-column">
        <h5 class="fw-bold mb-4" style="color:#fff;">Menu</h5>
        <ul class="nav flex-column">
            <li><a href="dashboard.php" class="nav-link"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a></li>
            <li><a href="question-list.php" class="nav-link active"><i class="bi bi-list-check me-2"></i> View Questions</a></li>
            <li><a href="add-question.php" class="nav-link"><i class="bi bi-plus-circle me-2"></i> Add New Question</a></li>
            <li><a href="upload-excel.php" class="nav-link"><i class="bi bi-file-earmark-spreadsheet me-2"></i> Upload Excel</a></li>
            <li><a href="export-json.php" class="nav-link"><i class="bi bi-download me-2"></i> Export JSON</a></li>
            <li class="mt-auto"><a href="settings.php" class="nav-link"><i class="bi bi-gear me-2"></i> Settings</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <h2 class="fw-bold mb-4">Your Questions</h2>
        <div class="card">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Question</th>
                        <th>Type</th>
                        <th>Date Added</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($questions): ?>
                        <?php foreach($questions as $q): ?>
                            <tr>
                                <td><?= htmlspecialchars($q['id']) ?></td>
                                <td><?= htmlspecialchars($q['question_text']) ?></td>
                                <td><?= ucfirst(htmlspecialchars($q['question_type'])) ?></td>
                                <td><?= htmlspecialchars($q['created_at']) ?></td>
                                <td>
                                    <button class="btn btn-sm btn-info view-btn" data-id="<?= $q['id'] ?>">View/Edit</button>
                                    <button class="btn btn-sm btn-danger delete-btn" data-id="<?= $q['id'] ?>">Delete</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center">No questions added yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Question Modal -->
<div class="modal fade" id="questionModal" tabindex="-1" aria-labelledby="questionModalLabel" aria-hidden="true">
<div class="modal-dialog modal-lg">
<div class="modal-content">
    <div class="modal-header">
        <h5 class="modal-title" id="questionModalLabel">Edit Question</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    <div class="modal-body">
        <input type="hidden" id="modal_question_id">
        <div class="mb-3">
            <label for="modal_question_text" class="form-label">Question Text</label>
            <textarea class="form-control" id="modal_question_text" rows="2"></textarea>
        </div>
        <div class="mb-3">
            <label for="modal_question_type" class="form-label">Question Type</label>
            <input type="text" class="form-control" id="modal_question_type" readonly>
        </div>
        <div id="modal_answers"></div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-primary" id="modalSave">Save Changes</button>
    </div>
</div>
</div>
</div>

<footer class="bg-white text-center text-muted py-3 shadow-sm mt-auto w-100">
    <small>© 2025 Bonda — For teachers & admins. Mobile app connects via API.</small>
</footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
const viewButtons = document.querySelectorAll('.view-btn');
const deleteButtons = document.querySelectorAll('.delete-btn');
const modal = new bootstrap.Modal(document.getElementById('questionModal'));
const modalQuestionId = document.getElementById('modal_question_id');
const modalQuestionText = document.getElementById('modal_question_text');
const modalQuestionType = document.getElementById('modal_question_type');
const modalAnswers = document.getElementById('modal_answers');
const modalSave = document.getElementById('modalSave');
const modalDelete = document.getElementById('modalDelete');
const notification = document.getElementById('notification');

// Notification helper
function showNotification(msg, type='success'){
    notification.style.backgroundColor = type==='success'?'#198754':'#dc3545';
    notification.textContent = msg;
    notification.style.display='block';
    notification.style.opacity='1';
    setTimeout(()=>{
        notification.style.opacity='0';
        setTimeout(()=>{ notification.style.display='none'; },500);
    },3000);
}

// VIEW / EDIT
viewButtons.forEach(btn=>{
    btn.addEventListener('click',()=>{
        const id=btn.dataset.id;
        fetch(`get-question.php?id=${id}`).then(res=>res.json()).then(data=>{
            modalQuestionId.value=data.id;
            modalQuestionText.value=data.question_text;
            modalQuestionType.value=data.question_type;

            let html='';
            if(data.question_type==='mcq'){
                const letters=['A','B','C','D'];
                data.answers.forEach((a,i)=>{
                    html+=`<div class="mb-2">
                        <label>Option ${letters[i]||i+1}</label>
                        <input type="text" class="form-control answer-input" data-id="${a.id}" value="${a.answer_text}">
                        <div class="form-check mt-1">
                            <input class="form-check-input correct-radio" type="radio" name="correct" value="${a.id}" ${a.is_correct?'checked':''}>
                            <label class="form-check-label">Correct</label>
                        </div>
                    </div>`;
                });
            }else{
                data.answers.forEach(a=>{
                    html+=`<div class="mb-2">
                        <label>Answer</label>
                        <textarea class="form-control answer-input" data-id="${a.id}" rows="2">${a.answer_text}</textarea>
                    </div>`;
                });
            }
            modalAnswers.innerHTML=html;
            modal.show();
        });
    });
});

// SAVE UPDATES
modalSave.addEventListener('click',()=>{
    const formData=new FormData();
    formData.append('question_id', modalQuestionId.value);
    formData.append('question_text', modalQuestionText.value);
    document.querySelectorAll('.answer-input').forEach(input=>{
        formData.append('answer_'+input.dataset.id,input.value);
    });
    const correct=document.querySelector('.correct-radio:checked');
    if(correct) formData.append('correct_answer_id', correct.value);

    fetch('update-question.php',{method:'POST',body:formData})
    .then(res=>res.json())
    .then(data=>{
        if(data.success){
            modal.hide();
            showNotification('Question updated successfully!');
            setTimeout(()=>location.reload(),500);
        }else{
            showNotification('Failed to update: '+(data.msg||'Unknown error'),'error');
        }
    });
});

// DELETE FROM TABLE
deleteButtons.forEach(btn=>{
    btn.addEventListener('click',()=>{
        if(!confirm("Are you sure you want to delete this question?")) return;
        const formData=new FormData();
        formData.append('question_id',btn.dataset.id);
        fetch('delete-question.php',{method:'POST',body:formData})
        .then(res=>res.json())
        .then(data=>{
            if(data.success){
                btn.closest('tr').remove();
                showNotification('Question deleted successfully!');
            }else{
                showNotification('Failed to delete: '+(data.msg||'Unknown error'),'error');
            }
        });
    });
});

</script>
</body>
</html>
