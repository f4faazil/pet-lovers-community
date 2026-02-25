<?php
session_start();
require_once __DIR__ . '/../includes/auth.php';

// Must complete step 1 first
if (empty($_SESSION['onboarding']['username'])) {
    header('Location: ' . base_url('onboarding/step1.php'));
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName  = trim($_POST['last_name']  ?? '');
    $email     = trim($_POST['email']      ?? '');
    $phone     = trim($_POST['phone']      ?? '');

    if ($firstName === '') { $errors[] = 'First name is required.'; }
    if ($lastName  === '') { $errors[] = 'Last name is required.'; }
    if ($email     === '') { $errors[] = 'Email is required.'; }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors[] = 'Invalid email address.'; }
    if ($phone     === '') { $errors[] = 'Phone is required.'; }

    if (empty($errors)) {
        $_SESSION['onboarding']['first_name'] = $firstName;
        $_SESSION['onboarding']['last_name']  = $lastName;
        $_SESSION['onboarding']['email']      = $email;
        $_SESSION['onboarding']['phone']      = $phone;
        header('Location: ' . base_url('onboarding/step3.php'));
        exit;
    }
}

$ob = $_SESSION['onboarding'];
$pageTitle  = 'Step 2 – Personal Info';
$wizardStep = 2;
include __DIR__ . '/../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card form-card shadow">
            <div class="card-header">
                <h4 class="mb-0"><i class="bi bi-info-circle me-2"></i>Step 2 – Personal Info</h4>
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

                <form method="POST" action="<?= base_url('onboarding/step2.php') ?>" class="needs-validation" novalidate>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="first_name" class="form-label fw-semibold">First Name</label>
                            <input type="text" class="form-control" id="first_name" name="first_name"
                                   value="<?= htmlspecialchars($_POST['first_name'] ?? $ob['first_name'] ?? '') ?>" required>
                            <div class="invalid-feedback">First name is required.</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="last_name" class="form-label fw-semibold">Last Name</label>
                            <input type="text" class="form-control" id="last_name" name="last_name"
                                   value="<?= htmlspecialchars($_POST['last_name'] ?? $ob['last_name'] ?? '') ?>" required>
                            <div class="invalid-feedback">Last name is required.</div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email</label>
                        <input type="email" class="form-control" id="email" name="email"
                               value="<?= htmlspecialchars($_POST['email'] ?? $ob['email'] ?? '') ?>" required>
                        <div class="invalid-feedback">Valid email is required.</div>
                    </div>
                    <div class="mb-4">
                        <label for="phone" class="form-label fw-semibold">Phone</label>
                        <input type="text" class="form-control" id="phone" name="phone"
                               value="<?= htmlspecialchars($_POST['phone'] ?? $ob['phone'] ?? '') ?>" required>
                        <div class="invalid-feedback">Phone is required.</div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?= base_url('onboarding/step1.php') ?>" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Previous
                        </a>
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
