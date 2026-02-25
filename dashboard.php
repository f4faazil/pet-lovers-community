<?php
session_start();
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_login();

$currentUser = current_user();
$allUsers    = csv_read(USERS_CSV);
$allPets     = csv_read(PETS_CSV);

// Index pets by user_id for quick lookup
$petsByUser = [];
foreach ($allPets as $pet) {
    $petsByUser[$pet['user_id']][] = $pet;
}

$pageTitle = 'Community Dashboard';
include __DIR__ . '/includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0"><i class="bi bi-people me-2 text-primary"></i>Pet Lovers Community</h2>
    <span class="badge bg-primary fs-6"><?= count($allUsers) ?> member<?= count($allUsers) !== 1 ? 's' : '' ?></span>
</div>

<?php if (empty($allUsers)): ?>
<div class="text-center py-5">
    <i class="bi bi-emoji-smile display-3 text-muted"></i>
    <p class="text-muted mt-3">No members yet. Be the first to join!</p>
    <a href="<?= base_url('onboarding/step1.php') ?>" class="btn btn-primary">Join Now 🐾</a>
</div>
<?php else: ?>
<div class="row row-cols-1 row-cols-md-3 g-4">
    <?php foreach ($allUsers as $user):
        $isOwn = ($user['id'] === ($currentUser['id'] ?? ''));
        $pets  = $petsByUser[$user['id']] ?? [];
    ?>
    <div class="col">
        <div class="card h-100 profile-card shadow-sm <?= $isOwn ? 'profile-card--own' : '' ?>">
            <div class="card-header text-center <?= $isOwn ? '' : 'bg-light' ?>">
                <?php if ($isOwn): ?>
                <span class="badge bg-warning text-dark mb-1"><i class="bi bi-star-fill me-1"></i>You</span>
                <br>
                <?php endif; ?>
                <?php if (!empty($user['profile_photo'])): ?>
                <img src="<?= htmlspecialchars(upload_url('profiles', $user['profile_photo'])) ?>"
                     alt="<?= htmlspecialchars($user['first_name']) ?>"
                     class="avatar-circle mt-1">
                <?php else: ?>
                <div class="avatar-placeholder mx-auto mt-1">
                    <i class="bi bi-person"></i>
                </div>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <h5 class="card-title fw-bold mb-1">
                    <?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?>
                </h5>
                <p class="text-muted small mb-1">@<?= htmlspecialchars($user['username']) ?></p>
                <p class="small mb-1"><i class="bi bi-envelope me-1 text-primary"></i><?= htmlspecialchars($user['email']) ?></p>
                <?php if (!empty($user['phone'])): ?>
                <p class="small mb-2"><i class="bi bi-telephone me-1 text-primary"></i><?= htmlspecialchars($user['phone']) ?></p>
                <?php endif; ?>

                <?php if (!empty($pets)): ?>
                <hr class="my-2">
                <p class="fw-semibold small mb-1"><i class="bi bi-heart me-1 text-danger"></i>Pets:</p>
                <?php foreach ($pets as $pet): ?>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <?php if (!empty($pet['pet_photo'])): ?>
                    <img src="<?= htmlspecialchars(upload_url('pets', $pet['pet_photo'])) ?>"
                         alt="<?= htmlspecialchars($pet['pet_name']) ?>"
                         class="pet-photo-thumb">
                    <?php else: ?>
                    <span class="pet-photo-thumb d-flex align-items-center justify-content-center bg-light text-muted">🐾</span>
                    <?php endif; ?>
                    <div>
                        <div class="fw-semibold small"><?= htmlspecialchars($pet['pet_name']) ?></div>
                        <div class="text-muted small"><?= htmlspecialchars($pet['breed']) ?>, <?= htmlspecialchars($pet['age']) ?> yr<?= (int)$pet['age'] !== 1 ? 's' : '' ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <div class="card-footer text-muted small">
                Joined <?= htmlspecialchars(date('M j, Y', strtotime($user['created_at']))) ?>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
