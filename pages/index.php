<?php
session_start();
require __DIR__ . '/../config/config.php'; 

// Logout (if triggered)
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}

// If already logged in, redirect based on role (relative to pages/)
if (!empty($_SESSION['loggedin'])) {
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        header('Location: admin_pages/dashboard.php');
    } elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'teacher') {
        header('Location: teacher_pages/dashboard.php');
    } else {
        // Unknown role, log out
        session_destroy();
        header('Location: index.php');
    }
    exit;
}

$error = '';

// Login handling
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $error = 'Please enter both email and password.';
    } else {
        $stmt = $pdo->prepare("SELECT id, password, name, role FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Regenerate session id for security
            session_regenerate_id(true);

            $_SESSION['loggedin'] = true;
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            // Redirect based on role
            if ($user['role'] === 'admin') {
                header('Location: admin_pages/dashboard.php');
            } elseif ($user['role'] === 'teacher') {
                header('Location: teacher_pages/dashboard.php');
            } else {
                session_destroy();
                $error = 'Unknown user role.';
            }
            exit;
        } else {
            $error = 'Invalid email or password.';
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Bonda — Lightweight teacher &amp; admin portal</title>

<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Google font -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
    :root {
        --bonda: #528AAE;
        --bonda-dark: #17527c;
        --bonda-bg: #EEF6FB;
        --radius: 16px;
    }

    html, body {
        height: 100%;
        margin: 0;
        background: var(--bonda-bg);
        color: #1a3c51;
    }

    /* Top navbar */
    .site-header {
        height: 70px;
        display: flex;
        align-items: center;
        border-bottom: 1px solid rgba(18, 36, 48, 0.05);
        background: transparent;
    }
    .brand {
        display: flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
        color: var(--bonda-dark);
        font-weight: 600;
        font-size: 1.05rem;
    }
    .brand img {
        height: 36px;
        width: 36px;
        object-fit: contain;
        border-radius: 8px;
        background: white;
        padding: 6px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    }

    /* Main layout */
    .login-container {
        max-width: 1100px;
        margin: 36px auto;
        padding: 1.5rem;
        display: flex;
        gap: 2.5rem;
        align-items: center;
        justify-content: space-between;
    }

    /* Hero */
    .hero {
        flex: 1 1 55%;
        max-width: 58%;
    }
    .hero h1 {
        font-size: 2.4rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        letter-spacing: -0.5px;
        color: #0f2a3a;
    }
    .hero p.lead {
        color: #405461;
        font-size: 1.05rem;
        line-height: 1.7;
        margin-bottom: 1.25rem;
    }
    .hero .cta-buttons {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
        margin-top: 0.75rem;
    }
    .btn-outline-bonda {
        border-radius: 10px;
        border: 1px solid rgba(82,138,174,0.18);
        background: transparent;
        color: #234b5f;
        padding: 0.55rem 0.9rem;
    }

    /* Decorative screenshot/image */
    .hero-art {
        margin-top: 1.6rem;
        border-radius: 12px;
        overflow: hidden;
        max-width: 560px;
        box-shadow: 0 6px 22px rgba(17,41,52,0.06);
    }
    .hero-art img { width: 100%; height: auto; display: block; }

    /* Login Card */
    .login-card {
        width: 380px;
        padding: 1.75rem;
        background: #ffffff;
        border-radius: var(--radius);
        box-shadow: 0 8px 30px rgba(16,34,44,0.08);
        border: 1px solid rgba(18,36,48,0.04);
    }
    .login-card h4 {
        font-weight: 600;
        margin-bottom: 0.8rem;
        color: #0f2a3a;
    }
    .form-group label {
        font-size: 0.9rem;
        color: #314752;
        margin-bottom: 0.35rem;
        display:block;
    }
    .form-control {
        border-radius: 10px;
        padding: 0.7rem;
        border: 1px solid #d6e3ec;
        background: #ffffff;
    }
    .form-control:focus {
        outline: none;
        border-color: var(--bonda);
        box-shadow: 0 0 0 0.15rem rgba(82,138,174,0.18);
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

    .muted-small {
        color: #6b7b86;
        font-size: 0.9rem;
    }

    .login-card .bottom-note {
        margin-top: 0.8rem;
        font-size: 0.85rem;
        color: #7b8b96;
    }

    .alert-inline {
        padding: 0.55rem 0.75rem;
        font-size: 0.9rem;
        border-radius: 8px;
        margin-bottom: 0.9rem;
    }

    /* Footer features section */
    .features {
        max-width: 1100px;
        margin: 2.25rem auto 4rem;
        padding: 1rem 1.5rem;
    }
    .feature-card {
        background: #fff;
        border-radius: 12px;
        padding: 1.15rem;
        box-shadow: 0 4px 18px rgba(18,36,48,0.04);
        border: 1px solid rgba(18,36,48,0.03);
    }
    .feature-card h6 { margin-bottom: 0.45rem; font-weight: 700; color:#152c39; }

    /* Responsive */
    @media (max-width: 992px) {
        .login-container { flex-direction: column-reverse; gap: 2rem; padding: 1rem; }
        .hero { max-width: 100%; }
        .login-card { width: 100%; max-width: 420px; margin: 0 auto; }
    }
</style>
</head>
<body>
    <!-- Top header -->
    <header class="site-header px-4">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="brand" href="#">
                <!-- using the uploaded screenshot as a small brand image for preview -->
                <img src="../assets/bonda_logo.jpg" alt="BONDA Logo" height="40" class="me-2"> Bonda
            </a>
            <div>
                <a href="index.php?logout" class="btn btn-primary px-3">Login</a>
            </div>
        </div>
    </header>

    <!-- Main hero + login -->
    <main class="login-container">
        <section class="hero">
            <h1>Bonda — Lightweight teacher &amp; admin portal</h1>
            <p class="lead">Manage lessons, tests and student progress. Designed for teachers and school admins with a simple, reliable interface and an API-ready backend for mobile apps.</p>

            <div class="cta-buttons">
                <a class="btn btn-primary" href="#" role="button">Learn more</a>
            </div>

            <div class="hero-art mt-4">
                <!-- Decorative screenshot preview (uses your uploaded file path). If path not accessible on production, replace with your public asset path -->
                <img src="/mnt/data/Screenshot 2025-11-25 152602.png" alt="Bonda preview" onerror="this.style.display='none'">
            </div>
        </section>

        <aside>
            <div class="login-card">
                <h4>Sign in</h4>

                <!-- Inline error -->
                <?php if ($error): ?>
                    <div class="alert alert-danger alert-inline"><?= htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE) ?></div>
                <?php endif; ?>

                <form method="post" autocomplete="off" novalidate>
                    <div class="mb-3 form-group">
                        <label for="email">Email</label>
                        <input id="email" type="email" name="email" class="form-control" required value="<?= isset($email) ? htmlspecialchars($email, ENT_QUOTES | ENT_SUBSTITUTE) : '' ?>">
                    </div>

                    <div class="mb-3 form-group">
                        <label for="password">Password</label>
                        <input id="password" type="password" name="password" class="form-control" required>
                    </div>

                    <div class="d-grid mb-2">
                        <button class="btn btn-primary" type="submit">Sign in</button>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <a href="#" class="small">Forgot password?</a>
                        
                    </div>
                </form>

                <div class="bottom-note small">
                    Only teachers & admins can access the portal.
                    Student access is handled via the mobile app connected through the API.
                </div>
            </div>
        </aside>
    </main>

    <!-- Features section -->
    <section class="features container">
        <div class="row g-3">
            <div class="col-md-4">
                <div class="feature-card">
                    <h6>Lessons</h6>
                    <p class="mb-0 text-muted small">Publish and organize lessons per subject, attach resources for students to access.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <h6>Tests &amp; Mocks</h6>
                    <p class="mb-0 text-muted small">Create real and mock tests, record scores, and monitor progress.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <h6>Offline access</h6>
                    <p class="mb-0 text-muted small">Download lesson and test packages for offline use by the mobile app or teachers.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="text-center small text-muted mb-4">
        &copy; <?= date('Y') ?> Bonda — For teachers &amp; admins. Mobile app connects via API.
    </footer>

<!-- Bootstrap bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
