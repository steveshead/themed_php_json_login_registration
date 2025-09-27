<?php
// Set page title
$pageTitle = 'Edit Profile';

// Include header (which starts the session)
include 'header.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = 'Please log in to access your profile.';
    header('Location: login.php');
    exit;
}

// Get user information from session
$user_id = $_SESSION['user_id'];
$user_first_name = isset($_SESSION['user_first_name']) ? $_SESSION['user_first_name'] : '';
$user_last_name = isset($_SESSION['user_last_name']) ? $_SESSION['user_last_name'] : '';
$user_email = $_SESSION['user_email'];
$user_username = isset($_SESSION['user_username']) ? $_SESSION['user_username'] : '';

// Load user data from JSON file to get the most up-to-date information
$users_file = 'data/users.json';
$users = [];
$current_user = null;

if (file_exists($users_file)) {
    $users = json_decode(file_get_contents($users_file), true);

    // Find the current user
    foreach ($users as $user) {
        if ($user['id'] === $user_id) {
            $current_user = $user;
            break;
        }
    }
}

// If user not found in the JSON file, redirect to dashboard
if ($current_user === null) {
    $_SESSION['error'] = 'User data not found.';
    header('Location: dashboard.php');
    exit;
}
?>

<h1 class="text-center mb-4">Edit Your Profile</h1>

<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?php echo $_SESSION['error']; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?php echo $_SESSION['success']; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <h2 class="h5 mb-0">Update Your Information</h2>
    </div>
    <div class="card-body">
        <form action="auth.php" method="post" enctype="multipart/form-data" class="needs-validation" novalidate>
            <input type="hidden" name="action" value="update_profile">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($user_id); ?>">

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="profile_photo" class="form-label fw-bold">Profile Photo</label>
                    <div class="text-center mb-3">
                        <?php if (isset($current_user['photo']) && !empty($current_user['photo'])): ?>
                            <img src="<?php echo htmlspecialchars($current_user['photo']); ?>" alt="Profile Photo" class="profile-photo-preview img-thumbnail rounded-circle">
                        <?php else: ?>
                            <img src="uploads/profile_photos/default_avatar.png" alt="Default Avatar" class="profile-photo-preview img-thumbnail rounded-circle">
                        <?php endif; ?>
                    </div>
                    <div class="mb-3">
                        <input class="form-control" type="file" id="profile_photo" name="profile_photo" accept="image/*">
                        <div class="form-text">Upload a profile photo (JPG, PNG, or GIF). Max size: 2MB.</div>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="first_name" class="form-label fw-bold">First Name</label>
                            <input type="text" class="form-control" id="first_name" name="first_name" value="<?php echo htmlspecialchars($current_user['first_name']); ?>" required>
                            <div class="invalid-feedback">Please provide your first name.</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="last_name" class="form-label fw-bold">Last Name</label>
                            <input type="text" class="form-control" id="last_name" name="last_name" value="<?php echo htmlspecialchars($current_user['last_name']); ?>" required>
                            <div class="invalid-feedback">Please provide your last name.</div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="username" class="form-label fw-bold">Username</label>
                        <input type="text" class="form-control" id="username" name="username" value="<?php echo htmlspecialchars($current_user['username']); ?>" required>
                        <div class="invalid-feedback">Please provide a username.</div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-bold">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($current_user['email']); ?>" required>
                        <div class="invalid-feedback">Please provide a valid email address.</div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label"><b>New Password</b> (leave blank to keep current)</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="password" name="password" placeholder="Password">
                            <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordVisibility(this)">
                                <i class="fas fa-eye password-toggle-icon"></i>
                            </button>
                        </div>
                        <div id="passwordStrength" class="form-text"></div>
                        <div class="form-text password-requirements">If changing password: Must be at least 8 characters long and include at least one uppercase letter, one lowercase letter, one number, and one special character.</div>
                    </div>

                    <div class="mb-3">
                        <label for="confirm_password" class="form-label fw-bold">Confirm New Password</label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password">
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-3">
                <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Update Profile</button>
            </div>
        </form>
    </div>
</div>

<?php
// Include footer
include 'footer.php';
?>
