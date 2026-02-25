<?php
session_start();
require_once __DIR__ . '/../includes/auth.php';

// Must complete step 3 first
if (empty($_SESSION['onboarding']['profile_photo'])) {
    header('Location: ' . base_url('onboarding/step3.php'));
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $petName = trim($_POST['pet_name'] ?? '');
    $breed   = trim($_POST['breed']   ?? '');
    $age     = trim($_POST['age']     ?? '');

    if ($petName === '') { $errors[] = 'Pet name is required.'; }
    if ($breed   === '') { $errors[] = 'Breed is required.'; }
    if ($age === '' || !is_numeric($age) || (int)$age < 0) { $errors[] = 'Pet age must be a non-negative number.'; }

    $petFilename = null;
    if (!empty($_FILES['pet_photo']['name'])) {
        $uploadErr   = null;
        $petFilename = handle_upload($_FILES['pet_photo'], UPLOAD_PETS, $uploadErr);
        if (!$petFilename) {
            $errors[] = $uploadErr ?? 'Failed to upload pet photo.';
        }
    } else {
        $errors[] = 'Please upload a pet photo.';
    }

    if (empty($errors)) {
        // Remove old temp pet photo if re-uploading
        if (!empty($_SESSION['onboarding']['pet']['pet_photo'])) {
            $old = UPLOAD_PETS . $_SESSION['onboarding']['pet']['pet_photo'];
            if (file_exists($old)) {
                unlink($old);
            }
        }
        $_SESSION['onboarding']['pet'] = [
            'pet_name'  => $petName,
            'breed'     => $breed,
            'age'       => $age,
            'pet_photo' => $petFilename,
        ];
        header('Location: ' . base_url('onboarding/step5.php'));
        exit;
    }
}

$ob = $_SESSION['onboarding'];
$pageTitle  = 'Step 4 – Pet Info';
$wizardStep = 4;
include __DIR__ . '/../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card form-card shadow">
            <div class="card-header">
                <h4 class="mb-0"><i class="bi bi-heart me-2"></i>Step 4 – Tell Us About Your Pet</h4>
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

                <form method="POST" action="<?= base_url('onboarding/step4.php') ?>" enctype="multipart/form-data" class="needs-validation" novalidate>
                    <div class="mb-3">
                        <label for="pet_name" class="form-label fw-semibold">Pet Name</label>
                        <input type="text" class="form-control" id="pet_name" name="pet_name"
                               value="<?= htmlspecialchars($_POST['pet_name'] ?? $ob['pet']['pet_name'] ?? '') ?>" required>
                        <div class="invalid-feedback">Pet name is required.</div>
                    </div>
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label for="breed" class="form-label fw-semibold">Breed</label>
                            <input type="text" class="form-control" id="breed" name="breed"
                                   value="<?= htmlspecialchars($_POST['breed'] ?? $ob['pet']['breed'] ?? '') ?>" required>
                            <div class="invalid-feedback">Breed is required.</div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="age" class="form-label fw-semibold">Age (years)</label>
                            <input type="number" class="form-control" id="age" name="age" min="0"
                                   value="<?= htmlspecialchars($_POST['age'] ?? $ob['pet']['age'] ?? '') ?>" required>
                            <div class="invalid-feedback">Valid age required.</div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="pet_photo" class="form-label fw-semibold">Pet Photo</label>
                        <input type="file" class="form-control" id="pet_photo" name="pet_photo"
                               accept="image/jpeg,image/png,image/gif,image/webp" required>
                        <div class="form-text">Accepted: JPG, PNG, GIF, WebP – max 5 MB</div>
                        <div class="invalid-feedback">Please select an image file.</div>

                        <!-- Live preview -->
                        <div class="img-preview-wrap" id="pet-preview-wrap">
                            <img src="" alt="Preview" id="pet-preview-img" class="mt-2 rounded shadow-sm">
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?= base_url('onboarding/step3.php') ?>" class="btn btn-outline-secondary">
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
