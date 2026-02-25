<?php
/**
 * Shared HTML head, Bootstrap navbar, wizard progress bar, flash messages.
 *
 * Expects $pageTitle and optionally $wizardStep (1–5) to be set before including.
 */
$pageTitle  = $pageTitle  ?? 'PetPals Community';
$wizardStep = $wizardStep ?? 0;

// Flash message from session
$flash = null;
if (!empty($_SESSION['flash'])) {
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> – 🐾 PetPals</title>
    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
          crossorigin="anonymous">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom styles -->
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= base_url('index.php') ?>">🐾 PetPals Community</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav ms-auto">
<?php if (!empty($_SESSION['user_id'])): ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('dashboard.php') ?>">
                        <i class="bi bi-grid"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('edit_profile.php') ?>">
                        <i class="bi bi-pencil-square"></i> Edit My Profile
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-warning" href="<?= base_url('delete_profile.php') ?>">
                        <i class="bi bi-trash"></i> Delete My Profile
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('logout.php') ?>">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </li>
<?php else: ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('index.php') ?>">
                        <i class="bi bi-house"></i> Home
                    </a>
                </li>
<?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<?php if ($wizardStep >= 1): ?>
<!-- Wizard Progress Bar -->
<div class="wizard-progress bg-white border-bottom py-3">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center wizard-steps">
            <?php
            $steps = [
                1 => ['icon' => 'bi-person-lock',  'label' => 'Account'],
                2 => ['icon' => 'bi-info-circle',  'label' => 'Personal'],
                3 => ['icon' => 'bi-camera',        'label' => 'Photo'],
                4 => ['icon' => 'bi-heart',         'label' => 'Pet'],
                5 => ['icon' => 'bi-check-circle',  'label' => 'Confirm'],
            ];
            foreach ($steps as $n => $s):
                $status = $n < $wizardStep ? 'done' : ($n === $wizardStep ? 'active' : 'pending');
            ?>
            <div class="wizard-step wizard-step--<?= $status ?>">
                <div class="wizard-step__circle">
                    <?php if ($status === 'done'): ?>
                        <i class="bi bi-check-lg"></i>
                    <?php else: ?>
                        <i class="bi <?= $s['icon'] ?>"></i>
                    <?php endif; ?>
                </div>
                <div class="wizard-step__label"><?= $s['label'] ?></div>
            </div>
            <?php if ($n < 5): ?>
            <div class="wizard-step__connector <?= $n < $wizardStep ? 'done' : '' ?>"></div>
            <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Flash message -->
<?php if ($flash): ?>
<div class="container mt-3">
    <div class="alert alert-<?= htmlspecialchars($flash['type'] ?? 'info') ?> alert-dismissible fade show flash-alert" role="alert">
        <?= htmlspecialchars($flash['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
</div>
<?php endif; ?>

<main class="container py-4">
