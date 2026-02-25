<?php
session_start();
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_login();

$user      = current_user();
$userPet   = csv_find(PETS_CSV, 'user_id', $user['id']);
$errors    = [];
$success   = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName  = trim($_POST['last_name']  ?? '');
    $email     = trim($_POST['email']      ?? '');
    $phone     = trim($_POST['phone']      ?? '');
    $password  = $_POST['password']        ?? '';
    $confirmPw = $_POST['confirm_password']?? '';
    $petName   = trim($_POST['pet_name']   ?? '');
    $breed     = trim($_POST['breed']      ?? '');
    $age       = trim($_POST['age']        ?? '');

    // Validation
    if ($firstName === '') { $errors[] = 'First name is required.'; }
    if ($lastName  === '') { $errors[] = 'Last name is required.'; }
    if ($email     === '') { $errors[] = 'Email is required.'; }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors[] = 'Invalid email address.'; }
    if ($petName === '') { $errors[] = 'Pet name is required.'; }
    if ($breed   === '') { $errors[] = 'Breed is required.'; }
    if ($age     === '' || !is_numeric($age) || (int)$age < 0) { $errors[] = 'Pet age must be a non-negative number.'; }

    $newPasswordHash = $user['password_hash'];
    if ($password !== '') {
        if (strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters.';
        } elseif ($password !== $confirmPw) {
            $errors[] = 'Passwords do not match.';
        } else {
            $newPasswordHash = password_hash($password, PASSWORD_DEFAULT);
        }
    }

    // Profile photo upload
    $profilePhoto = $user['profile_photo'];
    if (!empty($_FILES['profile_photo']['name'])) {
        $uploadErr = null;
        $newPhoto  = handle_upload($_FILES['profile_photo'], UPLOAD_PROFILES, $uploadErr);
        if ($newPhoto) {
            // Remove old photo
            if (!empty($profilePhoto) && file_exists(UPLOAD_PROFILES . $profilePhoto)) {
                unlink(UPLOAD_PROFILES . $profilePhoto);
            }
            $profilePhoto = $newPhoto;
        } elseif ($uploadErr) {
            $errors[] = 'Profile photo: ' . $uploadErr;
        }
    }

    // Pet photo upload
    $petPhoto = $userPet['pet_photo'] ?? '';
    if (!empty($_FILES['pet_photo']['name'])) {
        $uploadErr = null;
        $newPetPhoto = handle_upload($_FILES['pet_photo'], UPLOAD_PETS, $uploadErr);
        if ($newPetPhoto) {
            if (!empty($petPhoto) && file_exists(UPLOAD_PETS . $petPhoto)) {
                unlink(UPLOAD_PETS . $petPhoto);
            }
            $petPhoto = $newPetPhoto;
        } elseif ($uploadErr) {
            $errors[] = 'Pet photo: ' . $uploadErr;
        }
    }

    if (empty($errors)) {
        // Update user
        csv_update(USERS_CSV, 'id', $user['id'], [
            'first_name'    => $firstName,
            'last_name'     => $lastName,
            'email'         => $email,
            'phone'         => $phone,
            'password_hash' => $newPasswordHash,
            'profile_photo' => $profilePhoto,
        ]);

        // Update or create pet row
        if ($userPet) {
            csv_update(PETS_CSV, 'user_id', $user['id'], [
                'pet_name'  => $petName,
                'breed'     => $breed,
                'age'       => $age,
                'pet_photo' => $petPhoto,
            ]);
        } else {
            $petId = uniqid('pet_', true);
            csv_append(PETS_CSV, [
                'id'        => $petId,
                'user_id'   => $user['id'],
                'pet_name'  => $petName,
                'breed'     => $breed,
                'age'       => $age,
                'pet_photo' => $petPhoto,
            ]);
        }

        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Profile updated successfully!'];
        header('Location: ' . base_url('dashboard.php'));
        exit;
    }

    // Re-read updated user for form repopulation
    $user    = current_user();
    $userPet = csv_find(PETS_CSV, 'user_id', $user['id']);
}

$pageTitle = 'Edit Profile';
include __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card form-card shadow">
            <div class="card-header">
                <h4 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Edit My Profile</h4>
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

                <form method="POST" action="<?= base_url('edit_profile.php') ?>" enctype="multipart/form-data" class="needs-validation" novalidate>
                    <h5 class="fw-semibold mb-3 text-primary"><i class="bi bi-person me-1"></i>Personal Info</h5>

                    <!-- Username (read-only) -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Username</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" readonly disabled>
                        <div class="form-text">Username cannot be changed.</div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="first_name" class="form-label fw-semibold">First Name</label>
                            <input type="text" class="form-control" id="first_name" name="first_name"
                                   value="<?= htmlspecialchars($_POST['first_name'] ?? $user['first_name']) ?>" required>
                            <div class="invalid-feedback">First name is required.</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="last_name" class="form-label fw-semibold">Last Name</label>
                            <input type="text" class="form-control" id="last_name" name="last_name"
                                   value="<?= htmlspecialchars($_POST['last_name'] ?? $user['last_name']) ?>" required>
                            <div class="invalid-feedback">Last name is required.</div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label fw-semibold">Email</label>
                            <input type="email" class="form-control" id="email" name="email"
                                   value="<?= htmlspecialchars($_POST['email'] ?? $user['email']) ?>" required>
                            <div class="invalid-feedback">Valid email is required.</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label fw-semibold">Phone</label>
                            <input type="text" class="form-control" id="phone" name="phone"
                                   value="<?= htmlspecialchars($_POST['phone'] ?? $user['phone']) ?>">
                        </div>
                    </div>

                    <!-- Profile Photo -->
                    <div class="mb-3">
                        <label for="profile_photo" class="form-label fw-semibold">Profile Photo (optional)</label>
                        <?php if (!empty($user['profile_photo'])): ?>
                        <div class="mb-2">
                            <img src="<?= htmlspecialchars(upload_url('profiles', $user['profile_photo'])) ?>"
                                 alt="Current photo" class="avatar-circle">
                            <small class="text-muted ms-2">Current photo</small>
                        </div>
                        <?php endif; ?>
                        <input type="file" class="form-control" id="profile_photo" name="profile_photo"
                               accept="image/jpeg,image/png,image/gif,image/webp">
                        <div class="img-preview-wrap" id="profile-preview-wrap">
                            <img src="" alt="Preview" id="profile-preview-img">
                        </div>
                        <div class="form-text">JPG, PNG, GIF, WebP – max 5 MB</div>
                    </div>

                    <!-- Password change (optional) -->
                    <h5 class="fw-semibold mb-3 mt-4 text-primary"><i class="bi bi-lock me-1"></i>Change Password (optional)</h5>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label fw-semibold">New Password</label>
                            <input type="password" class="form-control" id="password" name="password"
                                   autocomplete="new-password" minlength="8">
                            <div class="mt-2">
                                <div class="progress" style="height:6px;">
                                    <div id="password-strength-bar" class="progress-bar" style="width:0%"></div>
                                </div>
                                <small id="password-strength-text" class="text-muted"></small>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="confirm_password" class="form-label fw-semibold">Confirm New Password</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password"
                                   autocomplete="new-password">
                            <div class="invalid-feedback">Passwords do not match.</div>
                        </div>
                    </div>

                    <!-- Pet Info -->
                    <h5 class="fw-semibold mb-3 mt-4 text-primary"><i class="bi bi-heart me-1"></i>Pet Info</h5>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="pet_name" class="form-label fw-semibold">Pet Name</label>
                            <input type="text" class="form-control" id="pet_name" name="pet_name"
                                   value="<?= htmlspecialchars($_POST['pet_name'] ?? $userPet['pet_name'] ?? '') ?>" required>
                            <div class="invalid-feedback">Pet name is required.</div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="breed" class="form-label fw-semibold">Breed</label>
                            <input type="text" class="form-control" id="breed" name="breed"
                                   value="<?= htmlspecialchars($_POST['breed'] ?? $userPet['breed'] ?? '') ?>" required>
                            <div class="invalid-feedback">Breed is required.</div>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label for="age" class="form-label fw-semibold">Age</label>
                            <input type="number" class="form-control" id="age" name="age" min="0"
                                   value="<?= htmlspecialchars($_POST['age'] ?? $userPet['age'] ?? '') ?>" required>
                            <div class="invalid-feedback">Valid age required.</div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="pet_photo" class="form-label fw-semibold">Pet Photo (optional)</label>
                        <?php if (!empty($userPet['pet_photo'])): ?>
                        <div class="mb-2">
                            <img src="<?= htmlspecialchars(upload_url('pets', $userPet['pet_photo'])) ?>"
                                 alt="Current pet photo" class="pet-photo-thumb">
                            <small class="text-muted ms-2">Current pet photo</small>
                        </div>
                        <?php endif; ?>
                        <input type="file" class="form-control" id="pet_photo" name="pet_photo"
                               accept="image/jpeg,image/png,image/gif,image/webp">
                        <div class="img-preview-wrap" id="pet-preview-wrap">
                            <img src="" alt="Preview" id="pet-preview-img">
                        </div>
                        <div class="form-text">JPG, PNG, GIF, WebP – max 5 MB</div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> Save Changes
                        </button>
                        <a href="<?= base_url('dashboard.php') ?>" class="btn btn-outline-secondary">
                            <i class="bi bi-x-circle me-1"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
