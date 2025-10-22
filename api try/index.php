<?php
require_once 'config.php';

$pageTitle = 'Dashboard - User Management System';

// Redirect if not logged in
if (!isLoggedIn()) {
    redirect('login.php');
}

include 'includes/header.php';
?>

<style>
.user-result:hover {
    background-color: #f8f9fa;
}

#searchResults {
    border: 1px solid #dee2e6;
    border-radius: 0.375rem;
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
}

.user-result:last-child {
    border-bottom: none !important;
}

.user-result {
    transition: background-color 0.15s ease-in-out;
}

/* Welcome Section Styling */
.welcome-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 2rem;
    border-radius: 0.5rem;
    margin-bottom: 1.5rem;
}

.welcome-title {
    color: white;
    font-weight: 600;
    font-size: 1.75rem;
}

.welcome-subtitle {
    color: rgba(255, 255, 255, 0.9);
    font-size: 1.1rem;
}

.welcome-badges .badge {
    font-size: 0.9rem;
    padding: 0.5rem 0.75rem;
}

.welcome-time {
    text-align: right;
}

.time-display {
    margin-bottom: 0.5rem;
}

.time-value {
    font-size: 1.5rem;
    font-weight: bold;
    color: white;
}

.date-value {
    font-size: 0.9rem;
    color: rgba(255, 255, 255, 0.8);
}

/* Account Information Card */
.card.bg-light {
    border-left: 4px solid #0d6efd;
}

.card-title {
    color: #0d6efd;
    font-weight: 600;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .welcome-section {
        padding: 1.5rem;
    }
    
    .welcome-title {
        font-size: 1.5rem;
    }
    
    .welcome-time {
        text-align: left;
        margin-top: 1rem;
    }
}
</style>

<div class="row">
    <div class="col-12">
        <!-- User Search Section -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Search Users</h5>
            </div>
            <div class="card-body">
                <div class="position-relative">
                    <input type="text" class="form-control" id="userSearch" placeholder="Search users by username, first name, or last name...">
                    <div id="searchResults" class="position-absolute w-100 bg-white border rounded shadow-lg" style="top: 100%; z-index: 1000; display: none; max-height: 300px; overflow-y: auto;">
                        <!-- Search results will be populated here -->
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Dashboard Section -->
        <div class="card">
            <div class="card-header">
                <h3 class="mb-0">Dashboard</h3>
            </div>
            <div class="card-body">
                <!-- Welcome Section -->
                <div class="welcome-section mb-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <div class="welcome-content">
                                <h2 class="welcome-title mb-2">
                                    <i class="bi bi-person-circle text-primary me-2"></i>
                                    Welcome back, <?php echo htmlspecialchars($_SESSION['firstname']); ?>!
                                </h2>
                                <p class="welcome-subtitle text-muted mb-3">
                                    You are successfully logged in to the User Management System
                                </p>
                                <div class="welcome-badges">
                                    <span class="badge bg-primary me-2">
                                        <i class="bi bi-person-fill me-1"></i>
                                        <?php echo htmlspecialchars($_SESSION['username']); ?>
                                    </span>
                                    <span class="badge <?php echo isAdmin() ? 'bg-danger' : 'bg-success'; ?>">
                                        <i class="bi bi-<?php echo isAdmin() ? 'shield-check' : 'person'; ?> me-1"></i>
                                        <?php echo isAdmin() ? 'Administrator' : 'User'; ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-end">
                            <div class="welcome-time">
                                <div class="time-display">
                                    <i class="bi bi-clock text-muted me-1"></i>
                                    <small class="text-muted">Logged in at</small>
                                </div>
                                <div class="time-value">
                                    <?php echo date('H:i'); ?>
                                </div>
                                <div class="date-value">
                                    <?php echo date('M d, Y'); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Account Details Card -->
                <div class="card bg-light mb-4">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="bi bi-info-circle text-info me-2"></i>
                            Account Information
                        </h5>
                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-2">
                                    <strong>Full Name:</strong> 
                                    <?php echo htmlspecialchars($_SESSION['firstname'] . ' ' . $_SESSION['lastname']); ?>
                                </p>
                                <p class="mb-2">
                                    <strong>Username:</strong> 
                                    <?php echo htmlspecialchars($_SESSION['username']); ?>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-2">
                                    <strong>Role:</strong> 
                                    <span class="badge <?php echo isAdmin() ? 'bg-danger' : 'bg-success'; ?>">
                                        <?php echo isAdmin() ? 'Administrator' : 'Regular User'; ?>
                                    </span>
                                </p>
                                <p class="mb-0">
                                    <strong>Session Status:</strong> 
                                    <span class="text-success">
                                        <i class="bi bi-check-circle-fill me-1"></i>Active
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h5 class="card-title">Quick Actions</h5>
                                <p class="card-text">Manage your account and system settings.</p>
                                <a href="logout.php" class="btn btn-outline-danger">Logout</a>
                            </div>
                        </div>
                    </div>
                    <?php if (isAdmin()): ?>
                    <div class="col-md-6">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <h5 class="card-title">Admin Panel</h5>
                                <p class="card-text">Access administrative functions and user management.</p>
                                <a href="all_users.php" class="btn btn-light">Manage Users</a>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                
                <div class="mt-4">
                    <h5>System Information</h5>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="card text-center">
                                <div class="card-body">
                                    <h6 class="card-title">Current User</h6>
                                    <p class="card-text"><?php echo htmlspecialchars($_SESSION['firstname'] . ' ' . $_SESSION['lastname']); ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card text-center">
                                <div class="card-body">
                                    <h6 class="card-title">User Role</h6>
                                    <p class="card-text"><?php echo isAdmin() ? 'Administrator' : 'Regular User'; ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card text-center">
                                <div class="card-body">
                                    <h6 class="card-title">Session Status</h6>
                                    <p class="card-text text-success">Active</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let searchTimeout;

// Show welcome notification on page load
document.addEventListener('DOMContentLoaded', function() {
    // Check if this is a fresh login (you can enhance this with session storage)
    const isFirstVisit = !sessionStorage.getItem('welcomeShown');
    
    if (isFirstVisit) {
        setTimeout(() => {
            showWelcomeNotification();
            sessionStorage.setItem('welcomeShown', 'true');
        }, 1000);
    }
});

// Welcome notification function
function showWelcomeNotification() {
    const firstName = '<?php echo htmlspecialchars($_SESSION['firstname']); ?>';
    const role = '<?php echo isAdmin() ? 'Administrator' : 'User'; ?>';
    const roleIcon = '<?php echo isAdmin() ? 'shield-check' : 'person'; ?>';
    
    Swal.fire({
        title: `Welcome back, ${firstName}!`,
        html: `
            <div class="text-center">
                <i class="bi bi-${roleIcon} text-primary" style="font-size: 3rem;"></i>
                <p class="mt-3">You are logged in as <strong>${role}</strong></p>
                <p class="text-muted">Ready to manage your account and explore the system.</p>
            </div>
        `,
        icon: 'success',
        showConfirmButton: true,
        confirmButtonText: 'Get Started',
        confirmButtonColor: '#0d6efd',
        timer: 5000,
        timerProgressBar: true,
        allowOutsideClick: false
    });
}

// User search functionality
document.getElementById('userSearch').addEventListener('input', function() {
    const searchTerm = this.value.trim();
    const resultsDiv = document.getElementById('searchResults');
    
    // Clear previous timeout
    clearTimeout(searchTimeout);
    
    if (searchTerm.length < 2) {
        resultsDiv.style.display = 'none';
        return;
    }
    
    // Debounce search requests
    searchTimeout = setTimeout(async () => {
        try {
            const response = await apiRequest('search_users', { search: searchTerm }, 'GET');
            
            if (response.success) {
                displaySearchResults(response.users);
            } else {
                resultsDiv.style.display = 'none';
            }
        } catch (error) {
            console.error('Search error:', error);
            resultsDiv.style.display = 'none';
        }
    }, 300);
});

// Display search results
function displaySearchResults(users) {
    const resultsDiv = document.getElementById('searchResults');
    
    if (users.length === 0) {
        resultsDiv.innerHTML = '<div class="p-3 text-muted text-center">No users found</div>';
        resultsDiv.style.display = 'block';
        return;
    }
    
    resultsDiv.innerHTML = users.map(user => `
        <div class="p-3 border-bottom user-result" style="cursor: pointer;" onclick="viewUserDetails('${user.username}', '${user.firstname}', '${user.lastname}', ${user.is_admin})">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <strong>${user.username}</strong>
                    <br>
                    <small class="text-muted">${user.firstname} ${user.lastname}</small>
                </div>
                <span class="badge ${user.is_admin ? 'bg-danger' : 'bg-secondary'}">
                    ${user.is_admin ? 'Admin' : 'User'}
                </span>
            </div>
        </div>
    `).join('');
    
    resultsDiv.style.display = 'block';
}

// View user details from search results
function viewUserDetails(username, firstname, lastname, isAdmin) {
    const role = isAdmin ? 'Administrator' : 'Regular User';
    showAlert('User Details', `
        <strong>Username:</strong> ${username}<br>
        <strong>Name:</strong> ${firstname} ${lastname}<br>
        <strong>Role:</strong> ${role}
    `, 'info');
    
    // Clear search and hide results
    document.getElementById('userSearch').value = '';
    document.getElementById('searchResults').style.display = 'none';
}

// Hide search results when clicking outside
document.addEventListener('click', function(e) {
    const searchContainer = document.querySelector('.position-relative');
    const resultsDiv = document.getElementById('searchResults');
    
    if (!searchContainer.contains(e.target)) {
        resultsDiv.style.display = 'none';
    }
});
</script>

<?php include 'includes/footer.php'; ?>
