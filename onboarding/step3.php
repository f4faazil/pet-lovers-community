<?php
session_start();
require_once __DIR__ . '/../includes/auth.php';

// Must complete step 2 first
if (empty($_SESSION['onboarding']['first_name'])) {
    header('Location: ' . base_url('onboarding/step2.php'));
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $uploadErr = null;
    $filename  = null;

    if (!empty($_FILES['profile_photo']['name'])) {
        $filename = handle_upload($_FILES['profile_photo'], UPLOAD_PROFILES, $uploadErr);
        if (!$filename) {
            $errors[] = $uploadErr ?? 'Failed to upload profile photo.';
        }
    } else {
        $errors[] = 'Please upload a profile photo.';
    }

    if (empty($errors)) {
        // Remove previously uploaded temp photo if re-uploading
        if (!empty($_SESSION['onboarding']['profile_photo'])) {
            $old = UPLOAD_PROFILES . $_SESSION['onboarding']['profile_photo'];
            if (file_exists($old)) {
                unlink($old);
            }
        }
        $_SESSION['onboarding']['profile_photo'] = $filename;
        header('Location: ' . base_url('onboarding/step4.php'));
        exit;
    }
}

$pageTitle  = 'Step 3 – Profile Photo';
$wizardStep = 3;
include __DIR__ . '/../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card form-card shadow">
            <div class="card-header">
                <h4 class="mb-0"><i class="bi bi-camera me-2"></i>Step 3 – Profile Photo</h4>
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

                <form method="POST" action="<?= base_url('onboarding/step3.php') ?>" enctype="multipart/form-data" class="needs-validation" novalidate>
                    <div class="mb-4">
                        <label for="profile_photo" class="form-label fw-semibold">Upload Your Profile Photo</label>
                        <input type="file" class="form-control" id="profile_photo" name="profile_photo"
                               accept="image/jpeg,image/png,image/gif,image/webp" required>
                        <div class="form-text">Accepted: JPG, PNG, GIF, WebP – max 5 MB</div>
                        <div class="invalid-feedback">Please select an image file.</div>

                        <!-- Live preview -->
                        <div class="img-preview-wrap" id="profile-preview-wrap">
                            <img src="" alt="Preview" id="profile-preview-img" class="mt-2 rounded shadow-sm">
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?= base_url('onboarding/step2.php') ?>" class="btn btn-outline-secondary">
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
