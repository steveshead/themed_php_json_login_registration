<?php
// Set page title
$pageTitle = 'Welcome to Our System';
$containerClass = 'homepage shadow-sm';

// Include header
include 'header.php';
?>

<?php if (isset($_SESSION['session_expired']) && $_SESSION['session_expired']): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-triangle me-2"></i>
        Your session has expired due to inactivity. Please log in again.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php unset($_SESSION['session_expired']); ?>
<?php endif; ?>

    <!-- Hero Section -->
    <div class="bg-gradient bg-primary text-white py-5 mb-5 rounded-3 n-margins">
        <div class="container text-center">
            <?php if (isset($_SESSION['user_first_name']) && !empty($_SESSION['user_first_name'])): ?>
                <h1 class="display-4 fw-bold mb-3">
                    Welcome back, <span class="text-warning"><?= $_SESSION['user_first_name'] ?></span>! 👋
                </h1>
                <p class="lead mb-4">Ready to continue where you left off?</p>
            <?php else: ?>
                <h1 class="display-4 fw-bold mb-3">Welcome to Our System</h1>
                <p class="lead mb-4">Your secure gateway to powerful user management</p>
            <?php endif; ?>

            <!-- Call to Action Buttons -->
            <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="dashboard.php" class="btn btn-warning btn-lg px-4">
                        <i class="fas fa-tachometer-alt me-2"></i>Go to Dashboard
                    </a>
                    <a href="logout.php" class="btn btn-outline-light btn-lg px-4">
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-warning btn-lg px-4">
                        <i class="fas fa-sign-in-alt me-2"></i>Get Started
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Quick Overview -->
    <div class="row mb-5">
        <div class="col-lg-8 mx-auto">
            <div class="card border-0">
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="fas fa-shield-alt text-white fs-3"></i>
                        </div>
                        <h2 class="h3 mt-3 mb-3">Secure & Powerful</h2>
                    </div>

                    <p class="lead text-center text-muted mb-4">
                        Our system provides enterprise-grade security with an intuitive user experience
                    </p>

                    <!-- Key Benefits -->
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center">
                                <div class="bg-success bg-opacity-10 rounded-circle p-2 me-3">
                                    <i class="fas fa-check text-success"></i>
                                </div>
                                <span>Secure account creation & login</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center">
                                <div class="bg-success bg-opacity-10 rounded-circle p-2 me-3">
                                    <i class="fas fa-check text-success"></i>
                                </div>
                                <span>Personal dashboard access</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center">
                                <div class="bg-success bg-opacity-10 rounded-circle p-2 me-3">
                                    <i class="fas fa-check text-success"></i>
                                </div>
                                <span>Profile management tools</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center">
                                <div class="bg-success bg-opacity-10 rounded-circle p-2 me-3">
                                    <i class="fas fa-check text-success"></i>
                                </div>
                                <span>Advanced password security</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="mb-5">
        <div class="text-center mb-5">
            <h2 class="display-6 fw-bold">Powerful Features</h2>
            <p class="lead text-muted">Everything you need for secure user management</p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="card border-primary h-100 text-center">
                    <div class="card-body p-4">
                        <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="fas fa-lock text-primary fs-3"></i>
                        </div>
                        <h3 class="h5 mb-3">Enhanced Security</h3>
                        <p class="text-muted small">Secure password hashing, strength requirements, visibility toggle, and automatic session timeout protection.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card border-success h-100 text-center">
                    <div class="card-body p-4">
                        <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="fas fa-users text-success fs-3"></i>
                        </div>
                        <h3 class="h5 mb-3">User Roles</h3>
                        <p class="text-muted small">Flexible access levels for members and administrators with comprehensive role-based access control.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card border-info h-100 text-center">
                    <div class="card-body p-4">
                        <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="fas fa-user-edit text-info fs-3"></i>
                        </div>
                        <h3 class="h5 mb-3">Profile Management</h3>
                        <p class="text-muted small">Intuitive profile updates and password changes with real-time strength indicators and validation.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card border-warning h-100 text-center">
                    <div class="card-body p-4">
                        <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="fas fa-cogs text-warning fs-3"></i>
                        </div>
                        <h3 class="h5 mb-3">Admin Controls</h3>
                        <p class="text-muted small">Complete user management capabilities including add, edit, delete, and role management functions.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Security Notice -->
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="alert alert-light border-start border-primary" role="alert">
                <div class="d-flex align-items-center">
                    <i class="fas fa-shield-alt text-primary me-3 fs-4"></i>
                    <div>
                        <h4 class="alert-heading h6 mb-1">Security First</h4>
                        <p class="mb-0 small text-muted">Our system uses industry-standard security practices including secure password hashing, strong password requirements, and automatic session management to keep your information safe.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php
// Include footer
include 'footer.php';
?>