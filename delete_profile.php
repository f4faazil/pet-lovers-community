<?php
session_start();
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_login();

$user = current_user();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Delete profile photo
    if (!empty($user['profile_photo']) && file_exists(UPLOAD_PROFILES . $user['profile_photo'])) {
        unlink(UPLOAD_PROFILES . $user['profile_photo']);
    }

    // Delete pet photos
    $pets = csv_read(PETS_CSV);
    foreach ($pets as $pet) {
        if ($pet['user_id'] === $user['id']) {
            if (!empty($pet['pet_photo']) && file_exists(UPLOAD_PETS . $pet['pet_photo'])) {
                unlink(UPLOAD_PETS . $pet['pet_photo']);
            }
        }
    }

    // Delete rows from CSVs
    csv_delete(PETS_CSV,  'user_id', $user['id']);
    csv_delete(USERS_CSV, 'id',      $user['id']);

    // Destroy session
    session_destroy();
    header('Location: ' . base_url('index.php') . '?deleted=1');
    exit;
}

$pageTitle = 'Delete Profile';
include __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card form-card shadow border-danger">
            <div class="card-header bg-danger text-white">
                <h4 class="mb-0"><i class="bi bi-exclamation-triangle me-2"></i>Delete My Profile</h4>
            </div>
            <div class="card-body p-4 text-center">
                <p class="lead">Are you sure you want to permanently delete your account?</p>
                <p class="text-muted">This action <strong>cannot be undone</strong>. All your data, photos, and pet information will be removed.</p>

                <div class="d-flex gap-3 justify-content-center mt-4">
                    <form method="POST" action="<?= base_url('delete_profile.php') ?>">
                        <button type="submit" class="btn btn-danger btn-lg">
                            <i class="bi bi-trash me-1"></i> Yes, Delete My Account
                        </button>
                    </form>
                    <a href="<?= base_url('dashboard.php') ?>" class="btn btn-outline-secondary btn-lg">
                        <i class="bi bi-x-circle me-1"></i> Cancel
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
