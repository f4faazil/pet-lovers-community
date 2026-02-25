<?php
session_start();
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

// Already logged in
if (!empty($_SESSION['user_id'])) {
    header('Location: ' . base_url('dashboard.php'));
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username        = trim($_POST['username']         ?? '');
    $password        = $_POST['password']              ?? '';
    $confirmPassword = $_POST['confirm_password']      ?? '';

    // Validate
    if ($username === '') {
        $errors[] = 'Username is required.';
    } elseif (!preg_match('/^[a-zA-Z0-9_]{3,30}$/', $username)) {
        $errors[] = 'Username must be 3–30 characters (letters, numbers, underscore only).';
    } elseif (csv_find(USERS_CSV, 'username', $username)) {
        $errors[] = 'That username is already taken. Please choose another.';
    }

    if (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters.';
    }

    if ($password !== $confirmPassword) {
        $errors[] = 'Passwords do not match.';
    }

    if (empty($errors)) {
        $_SESSION['onboarding']['username']      = $username;
        $_SESSION['onboarding']['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
        header('Location: ' . base_url('onboarding/step2.php'));
        exit;
    }
}

$pageTitle  = 'Step 1 – Account';
$wizardStep = 1;
include __DIR__ . '/../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card form-card shadow">
            <div class="card-header">
                <h4 class="mb-0"><i class="bi bi-person-lock me-2"></i>Step 1 – Create Account</h4>
            </div>
            <div class="card-body p-4">
                <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errors as $e): ?>
                        <li><?= htmlspecialchars($e) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>

                <form method="POST" action="<?= base_url('onboarding/step1.php') ?>" class="needs-validation" novalidate>
                    <div class="mb-3">
                        <label for="username" class="form-label fw-semibold">Username</label>
                        <input type="text" class="form-control" id="username" name="username"
                               value="<?= htmlspecialchars($_POST['username'] ?? $_SESSION['onboarding']['username'] ?? '') ?>"
                               required minlength="3" maxlength="30"
                               pattern="[a-zA-Z0-9_]+"
                               autocomplete="username">
                        <div class="form-text">3–30 characters, letters/numbers/underscore only.</div>
                        <div class="invalid-feedback">Please enter a valid username.</div>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <input type="password" class="form-control" id="password" name="password"
                               required minlength="8" autocomplete="new-password">
                        <div class="mt-2">
                            <div class="progress" style="height:6px;">
                                <div id="password-strength-bar" class="progress-bar" style="width:0%"></div>
                            </div>
                            <small id="password-strength-text" class="text-muted"></small>
                        </div>
                        <div class="invalid-feedback">Password must be at least 8 characters.</div>
                    </div>
                    <div class="mb-4">
                        <label for="confirm_password" class="form-label fw-semibold">Confirm Password</label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password"
                               required autocomplete="new-password">
                        <div class="invalid-feedback">Passwords do not match.</div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">
                            Next <i class="bi bi-arrow-right ms-1"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
