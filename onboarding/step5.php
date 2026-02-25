<?php
session_start();
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

// Must complete step 4 first
if (empty($_SESSION['onboarding']['pet'])) {
    header('Location: ' . base_url('onboarding/step4.php'));
    exit;
}

$ob = $_SESSION['onboarding'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Generate unique IDs
    $userId = uniqid('usr_', true);
    $petId  = uniqid('pet_', true);

    // Write new user row
    csv_append(USERS_CSV, [
        'id'            => $userId,
        'username'      => $ob['username'],
        'password_hash' => $ob['password_hash'],
        'first_name'    => $ob['first_name'],
        'last_name'     => $ob['last_name'],
        'email'         => $ob['email'],
        'phone'         => $ob['phone'],
        'profile_photo' => $ob['profile_photo'],
        'created_at'    => date('Y-m-d H:i:s'),
    ]);

    // Write new pet row
    csv_append(PETS_CSV, [
        'id'        => $petId,
        'user_id'   => $userId,
        'pet_name'  => $ob['pet']['pet_name'],
        'breed'     => $ob['pet']['breed'],
        'age'       => $ob['pet']['age'],
        'pet_photo' => $ob['pet']['pet_photo'],
    ]);

    // Clear onboarding data, set logged-in session
    unset($_SESSION['onboarding']);
    $_SESSION['user_id'] = $userId;

    $_SESSION['flash'] = [
        'type'    => 'success',
        'message' => 'Welcome to PetPals! 🐾 Your profile has been created.',
    ];

    header('Location: ' . base_url('dashboard.php'));
    exit;
}

$pageTitle  = 'Step 5 – Confirmation';
$wizardStep = 5;
include __DIR__ . '/../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card form-card shadow">
            <div class="card-header">
                <h4 class="mb-0"><i class="bi bi-check-circle me-2"></i>Step 5 – Confirm &amp; Save</h4>
            </div>
            <div class="card-body p-4">
                <p class="text-muted mb-4">Please review your information before saving. Everything look good?</p>

                <!-- Account Summary -->
                <h5 class="fw-semibold text-primary mb-2"><i class="bi bi-person-lock me-1"></i>Account</h5>
                <table class="table table-sm summary-table mb-4">
                    <tbody>
                        <tr>
                            <th>Username</th>
                            <td><?= htmlspecialchars($ob['username']) ?></td>
                        </tr>
                        <tr>
                            <th>Password</th>
                            <td><span class="text-muted fst-italic">●●●●●●●●</span></td>
                        </tr>
                    </tbody>
                </table>

                <!-- Personal Info Summary -->
                <h5 class="fw-semibold text-primary mb-2"><i class="bi bi-info-circle me-1"></i>Personal Info</h5>
                <table class="table table-sm summary-table mb-4">
                    <tbody>
                        <tr>
                            <th>First Name</th>
                            <td><?= htmlspecialchars($ob['first_name']) ?></td>
                        </tr>
                        <tr>
                            <th>Last Name</th>
                            <td><?= htmlspecialchars($ob['last_name']) ?></td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td><?= htmlspecialchars($ob['email']) ?></td>
                        </tr>
                        <tr>
                            <th>Phone</th>
                            <td><?= htmlspecialchars($ob['phone']) ?></td>
                        </tr>
                    </tbody>
                </table>

                <!-- Profile Photo Summary -->
                <h5 class="fw-semibold text-primary mb-2"><i class="bi bi-camera me-1"></i>Profile Photo</h5>
                <div class="mb-4">
                    <?php if (!empty($ob['profile_photo'])): ?>
                    <img src="<?= htmlspecialchars(upload_url('profiles', $ob['profile_photo'])) ?>"
                         alt="Profile Photo" class="avatar-circle-lg shadow-sm">
                    <?php else: ?>
                    <span class="text-muted">No photo uploaded.</span>
                    <?php endif; ?>
                </div>

                <!-- Pet Info Summary -->
                <h5 class="fw-semibold text-primary mb-2"><i class="bi bi-heart me-1"></i>Pet Info</h5>
                <div class="d-flex align-items-center gap-3 mb-4">
                    <?php if (!empty($ob['pet']['pet_photo'])): ?>
                    <img src="<?= htmlspecialchars(upload_url('pets', $ob['pet']['pet_photo'])) ?>"
                         alt="Pet Photo" class="pet-photo-thumb rounded shadow-sm"
                         style="width:80px;height:80px;">
                    <?php endif; ?>
                    <table class="table table-sm summary-table mb-0 flex-grow-1">
                        <tbody>
                            <tr>
                                <th>Name</th>
                                <td><?= htmlspecialchars($ob['pet']['pet_name']) ?></td>
                            </tr>
                            <tr>
                                <th>Breed</th>
                                <td><?= htmlspecialchars($ob['pet']['breed']) ?></td>
                            </tr>
                            <tr>
                                <th>Age</th>
                                <td><?= htmlspecialchars($ob['pet']['age']) ?> year<?= (int)$ob['pet']['age'] !== 1 ? 's' : '' ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="<?= base_url('onboarding/step4.php') ?>" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Previous
                    </a>
                    <form method="POST" action="<?= base_url('onboarding/step5.php') ?>">
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="bi bi-check-circle me-1"></i> Confirm &amp; Save ✔
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
