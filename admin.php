<?php
// Set page title and container class
$pageTitle = 'Admin Panel';
$containerClass = 'admin';

// Include header (which starts the session)
include 'header.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = 'Please log in to access the admin page.';
    header('Location: login.php');
    exit;
}

// Check if user has admin role
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    $_SESSION['error'] = 'You do not have permission to access the admin page.';
    header('Location: dashboard.php');
    exit;
}

// Get user information from session
$user_id = $_SESSION['user_id'];
$user_first_name = isset($_SESSION['user_first_name']) ? $_SESSION['user_first_name'] : '';
$user_last_name = isset($_SESSION['user_last_name']) ? $_SESSION['user_last_name'] : '';
$user_name = $user_first_name . ' ' . $user_last_name; // For backward compatibility
$user_username = isset($_SESSION['user_username']) ? $_SESSION['user_username'] : '';
$user_role = $_SESSION['user_role'];

// Load all users from JSON file
$users_file = 'data/users.json';
$users = [];

if (file_exists($users_file)) {
    $users = json_decode(file_get_contents($users_file), true);
}
?>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h3 class="fw-light m-0">Admin Panel</h3>
            </div>
            <div class="card-body">


                <div class="mb-4">
                    <a href="dashboard.php" class="btn btn-secondary me-2">Back to Dashboard</a>
                    <a href="logout.php" class="btn btn-danger">Logout</a>
                </div>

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

                <h2 class="h3 mb-3">User Management</h2>

                <div class="mb-4">
                    <button class="btn btn-primary" onclick="showAddUserForm()">
                        <i class="fas fa-plus me-2"></i>Add New User
                    </button>
                </div>

                <!-- Add User Form -->
                <div id="add-user-form" style="display: none;" class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h3 class="h5 mb-0">Add New User</h3>
                    </div>
                    <div class="card-body">
                        <form action="auth.php" method="post" class="needs-validation" novalidate>
                            <input type="hidden" name="action" value="add_user">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="add-first-name" class="form-label">First Name</label>
                                    <input type="text" class="form-control" id="add-first-name" name="first_name" required>
                                    <div class="invalid-feedback">Please provide a first name.</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="add-last-name" class="form-label">Last Name</label>
                                    <input type="text" class="form-control" id="add-last-name" name="last_name" required>
                                    <div class="invalid-feedback">Please provide a last name.</div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="add-username" class="form-label">Username</label>
                                <input type="text" class="form-control" id="add-username" name="username" required>
                                <div class="invalid-feedback">Please provide a username.</div>
                            </div>
                            <div class="mb-3">
                                <label for="add-email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="add-email" name="email" required>
                                <div class="invalid-feedback">Please provide a valid email address.</div>
                            </div>
                            <div class="mb-3">
                                <label for="add-password" class="form-label">Password</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="add-password" name="password" required>
                                    <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordVisibility(this)">
                                        <i class="fas fa-eye password-toggle-icon"></i>
                                    </button>
                                    <div class="invalid-feedback">Please provide a password.</div>
                                </div>
                                <div id="passwordStrength" class="form-text"></div>
                                <small class="password-requirements text-muted">Password must be at least 8 characters long and include at least one uppercase letter, one lowercase letter, one number, and one special character.</small>
                            </div>
                            <div class="mb-3">
                                <label for="add-confirm-password" class="form-label">Confirm Password</label>
                                <input type="password" class="form-control" id="add-confirm-password" name="confirm_password" required>
                                <div class="invalid-feedback">Please confirm your password.</div>
                            </div>
                            <div class="mb-3">
                                <label for="add-role" class="form-label">Role</label>
                                <select class="form-select" id="add-role" name="role" required>
                                    <option value="member">Member</option>
                                    <option value="admin">Admin</option>
                                </select>
                                <div class="invalid-feedback">Please select a role.</div>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">Add User</button>
                                <button type="button" class="btn btn-secondary" onclick="hideAddUserForm()">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Edit User Form -->
                <div id="edit-user-form" style="display: none;" class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h3 class="h5 mb-0">Edit User</h3>
                    </div>
                    <div class="card-body">
                        <form action="auth.php" method="post" class="needs-validation" novalidate>
                            <input type="hidden" name="action" value="edit_user">
                            <input type="hidden" id="edit-id" name="id">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="edit-first-name" class="form-label">First Name</label>
                                    <input type="text" class="form-control" id="edit-first-name" name="first_name" required>
                                    <div class="invalid-feedback">Please provide a first name.</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="edit-last-name" class="form-label">Last Name</label>
                                    <input type="text" class="form-control" id="edit-last-name" name="last_name" required>
                                    <div class="invalid-feedback">Please provide a last name.</div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="edit-username" class="form-label">Username</label>
                                <input type="text" class="form-control" id="edit-username" name="username" required>
                                <div class="invalid-feedback">Please provide a username.</div>
                            </div>
                            <div class="mb-3">
                                <label for="edit-email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="edit-email" name="email" required>
                                <div class="invalid-feedback">Please provide a valid email address.</div>
                            </div>
                            <div class="mb-3">
                                <label for="edit-password" class="form-label">Password (leave blank to keep current)</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="edit-password" name="password">
                                    <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordVisibility(this)">
                                        <i class="fas fa-eye password-toggle-icon"></i>
                                    </button>
                                </div>
                                <div id="passwordStrength_edit" class="form-text"></div>
                                <small class="password-requirements text-muted">If changing password: Must be at least 8 characters long and include at least one uppercase letter, one lowercase letter, one number, and one special character.</small>
                            </div>
                            <div class="mb-3">
                                <label for="edit-confirm-password" class="form-label">Confirm Password</label>
                                <input type="password" class="form-control" id="edit-confirm-password" name="confirm_password">
                            </div>
                            <div class="mb-3">
                                <label for="edit-role" class="form-label">Role</label>
                                <select class="form-select" id="edit-role" name="role" required>
                                    <option value="member">Member</option>
                                    <option value="admin">Admin</option>
                                </select>
                                <div class="invalid-feedback">Please select a role.</div>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">Update User</button>
                                <button type="button" class="btn btn-secondary" onclick="hideEditUserForm()">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped table-hover table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>First</th>
                                <th>Last</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Created At</th>
                                <th>Last Login</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($user['id']); ?></td>
                                <td><?php echo isset($user['first_name']) ? htmlspecialchars($user['first_name']) : htmlspecialchars($user['name']); ?></td>
                                <td><?php echo isset($user['last_name']) ? htmlspecialchars($user['last_name']) : ''; ?></td>
                                <td><?php echo isset($user['username']) ? htmlspecialchars($user['username']) : 'N/A'; ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo isset($user['role']) && $user['role'] === 'admin' ? 'primary' : 'secondary'; ?>">
                                        <?php echo isset($user['role']) ? htmlspecialchars(ucfirst($user['role'])) : 'Member'; ?>
                                    </span>
                                </td>
                                <td><?php echo date('jS F, Y h:i A', strtotime($user['created_at'])); ?></td>
                                <td><?php echo isset($user['last_login']) ? date('jS F, Y h:i A', strtotime($user['last_login'])) : 'Never'; ?></td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <button class="btn btn-sm btn-outline-primary me-2" onclick="editUser('<?php echo $user['id']; ?>')">
                                            <i class="fas fa-edit me-1"></i>Edit
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger" onclick="deleteUser('<?php echo $user['id']; ?>', '<?php echo isset($user['first_name']) ? htmlspecialchars(addslashes($user['first_name'] . ' ' . $user['last_name'])) : htmlspecialchars(addslashes($user['name'])); ?>')">
                                            <i class="fas fa-trash-alt me-1"></i>Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Set page-specific JavaScript
$pageScript = "
    // Function to show the add user form
    function showAddUserForm() {
        document.getElementById('add-user-form').style.display = 'block';
    }

    // Function to hide the add user form
    function hideAddUserForm() {
        document.getElementById('add-user-form').style.display = 'none';
    }

    // Function to show the edit user form and populate it with user data
    function editUser(userId) {
        // Find the user data
        const users = " . json_encode($users) . ";
        const user = users.find(u => u.id === userId);

        if (user) {
            // Populate the form fields
            document.getElementById('edit-id').value = user.id;

            // Handle first name and last name (with backward compatibility)
            if (user.first_name !== undefined) {
                document.getElementById('edit-first-name').value = user.first_name;
            } else if (user.name !== undefined) {
                // If only name exists, try to split it into first and last name
                const nameParts = user.name.split(' ');
                document.getElementById('edit-first-name').value = nameParts[0] || '';
                document.getElementById('edit-last-name').value = nameParts.slice(1).join(' ') || '';
            } else {
                document.getElementById('edit-first-name').value = '';
            }

            if (user.last_name !== undefined) {
                document.getElementById('edit-last-name').value = user.last_name;
            } else if (user.first_name === undefined && user.name === undefined) {
                document.getElementById('edit-last-name').value = '';
            }

            document.getElementById('edit-username').value = user.username || '';
            document.getElementById('edit-email').value = user.email;
            document.getElementById('edit-role').value = user.role || 'member';

            // Clear password fields
            document.getElementById('edit-password').value = '';
            document.getElementById('edit-confirm-password').value = '';

            // Show the form
            document.getElementById('edit-user-form').style.display = 'block';
        }
    }

    // Function to hide the edit user form
    function hideEditUserForm() {
        document.getElementById('edit-user-form').style.display = 'none';
    }

    // Function to confirm and delete a user
    function deleteUser(userId, userName) {
        if (confirm('Are you sure you want to delete user \"' + userName + '\"?')) {
            window.location.href = 'auth.php?action=delete_user&id=' + userId;
        }
    }
";

// Include footer
include 'footer.php';
?>
