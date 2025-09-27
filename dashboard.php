<?php
// Set page title and container class
$pageTitle = 'Dashboard';

// Include header (which starts the session)
include 'header.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = 'Please log in to access the dashboard.';
    header('Location: login.php');
    exit;
}

// Get user information from session
$user_id = $_SESSION['user_id'];
$user_first_name = isset($_SESSION['user_first_name']) ? $_SESSION['user_first_name'] : '';
$user_last_name = isset($_SESSION['user_last_name']) ? $_SESSION['user_last_name'] : '';
$user_name = $user_first_name . ' ' . $user_last_name; // For backward compatibility
$user_email = $_SESSION['user_email'];
$user_username = isset($_SESSION['user_username']) ? $_SESSION['user_username'] : '';
$user_role = isset($_SESSION['user_role']) ? $_SESSION['user_role'] : 'member';
?>

<div class="text-center mb-4">
    <?php if (isset($_SESSION['user_first_name']) && !empty($_SESSION['user_first_name'])): ?>
        <h1 class="fw-light">Welcome to your dashboard, <span class="text-primary"><?= $_SESSION['user_first_name'] ?></span>!</h1>
    <?php else: ?>
        <h1 class="fw-light">Welcome to your dashboard</h1>
    <?php endif; ?>
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card text-center">
            <div class="card-header bg-primary text-white">
                <h2 class="h5 mb-0">Profile Photo</h2>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <?php if (isset($_SESSION['user_photo']) && !empty($_SESSION['user_photo'])): ?>
                        <img src="<?php echo htmlspecialchars($_SESSION['user_photo']); ?>" alt="Profile Photo" class="profile-photo img-thumbnail rounded-circle">
                    <?php else: ?>
                        <img src="uploads/profile_photos/default_avatar.png" alt="Default Avatar" class="profile-photo img-thumbnail rounded-circle">
                    <?php endif; ?>
                </div>
                <div>
                    <a href="profile.php" class="btn btn-primary">
                        <i class="fas fa-user-edit me-2"></i>Edit Profile
                    </a>
                    <a href="logout.php" class="btn btn-danger">
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8 mb-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h2 class="h5 mb-0">Your Profile Information</h2>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><strong>First Name:</strong></span>
                        <span><?php echo htmlspecialchars($user_first_name); ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><strong>Last Name:</strong></span>
                        <span><?php echo htmlspecialchars($user_last_name); ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><strong>Username:</strong></span>
                        <span><?php echo htmlspecialchars($user_username); ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><strong>Email:</strong></span>
                        <span><?php echo htmlspecialchars($user_email); ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><strong>Role:</strong></span>
                        <span class="badge bg-<?php echo $user_role === 'admin' ? 'primary' : 'secondary'; ?> rounded-pill"><?php echo htmlspecialchars(ucfirst($user_role)); ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><strong>User ID:</strong></span>
                        <span><?php echo htmlspecialchars($user_id); ?></span>
                    </li>
                    <?php if (isset($_SESSION['user_last_login'])): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><strong>Last Login:</strong></span>
                        <span><?php echo htmlspecialchars($_SESSION['user_last_login']); ?></span>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="card-footer text-muted">
                This is your personal dashboard. You are now logged in to the system.
            </div>
        </div>
    </div>
</div>

<?php if ($user_role === 'admin'): ?>
<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <h2 class="h5 mb-0">Admin Functions</h2>
    </div>
    <div class="card-body">
        <p>As an administrator, you have access to additional features:</p>
        <a href="admin.php" class="btn btn-primary">
            <i class="fas fa-users-cog me-2"></i>Manage Users
        </a>
    </div>
</div>
<?php endif; ?>

<?php
// Include footer
include 'footer.php';
?>
