<?php
session_start();
include '../config.php';

// Only allow admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Handle delete user
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    // Prevent admin from deleting themselves
    if ($delete_id !== $_SESSION['user_id']) {
        mysqli_query($conn, "DELETE FROM users WHERE user_id = $delete_id");
    }
    header("Location: manage_users.php");
    exit();
}

// Fetch all users
$sql    = "SELECT * FROM users ORDER BY user_id";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - SkillsConnect Admin</title>
    <link rel="stylesheet" href="admin_style.css">
</head>
<body>

<div class="admin-layout">

    <!-- SIDEBAR -->
    <aside class="admin-sidebar">

        <div class="admin-logo">
            <div class="admin-logo-icon">✕</div>
            <div class="admin-logo-text">
                <h4>Admin Console</h4>
                <p>Management Suite</p>
            </div>
        </div>

<nav class="admin-nav">
    <a href="admin_dashboard.php" class="admin-link active">
        <i class="fa fa-chart-pie admin-icon"></i> Overview
    </a>
    <a href="manage_users.php" class="admin-link">
        <i class="fa fa-users admin-icon"></i> Manage Users
    </a>
    <a href="manage_services.php" class="admin-link">
        <i class="fa fa-wrench admin-icon"></i> Manage Services
    </a>
    <a href="role_management.php" class="admin-link">
        <i class="fa fa-lock admin-icon"></i> Role Management
    </a>
</nav>

<a href="../logout.php" class="admin-link logout">
    <i class="fa fa-sign-out-alt admin-icon"></i> Logout
</a>

    </aside>

    <!-- MAIN -->
    <div class="admin-main">

        <!-- TOP BAR -->
        <div class="admin-topbar">
            <div class="admin-topbar-left">
                <span class="admin-topbar-title">SkillsConnect Admin</span>
                <div class="admin-search">
                    <i class="fa fa-search search-icon"></i>
                    <input type="text" id="searchInput" placeholder="Filter by name or email...">
                </div>
            </div>
            <div class="admin-topbar-right">
                <i class="fa fa-cog dash-icon"></i> <?php echo $lang['settings']; ?>
                <span class="admin-topbar-icon"><i class="fa fa-filter"></i></span>
                <div class="admin-user-badge">
                    <div class="admin-avatar">A</div>
                    Admin User
                </div>
            </div>
        </div>

        <!-- CONTENT -->
        <div class="admin-content">

            <!-- PAGE HEADER -->
            <div class="admin-page-header">
                <div>
                    <h1>Manage Users</h1>
                    <p>Allows the administrator to view, search, and manage user accounts and their access levels.</p>
                </div>
                <a href="role_management.php" class="btn-admin-green">
                    <i class="fa fa-user-plus"></i> Invite User
                </a>
            </div>

            <!-- FILTER BAR -->
            <div class="admin-filter-bar">
                <input
                    type="text"
                    class="admin-filter-input"
                    id="filterInput"
                    placeholder="Filter by name or email..."
                    onkeyup="filterUsers()"
                >
                <select class="admin-filter-select">
                    <option>Role: All</option>
                    <option>Admin</option>
                    <option>User</option>
                </select>
                <select class="admin-filter-select">
                    <option>Status: Active</option>
                    <option>Inactive</option>
                </select>
                <button class="btn-admin-green" onclick="filterUsers()">
                    <i class="fa fa-filter"></i> Apply Filters
                </button>
            </div>

            <!-- USERS TABLE -->
            <div class="admin-table-wrap">
                <table class="admin-table" id="usersTable">
                    <thead>
                        <tr>
                            <th>User Name &amp; Email</th>
                            <th>Role (Admin/User)</th>
                            <th>Last Activity</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (mysqli_num_rows($result) > 0) {
                            while ($user = mysqli_fetch_assoc($result)) {

                                // Get initials
                                $parts    = explode(' ', $user['name']);
                                $initials = strtoupper(substr($parts[0], 0, 1));
                                if (isset($parts[1])) {
                                    $initials .= strtoupper(substr($parts[1], 0, 1));
                                }

                                // Role badge
                                $badge = $user['role'] === 'admin'
                                    ? "<span class='badge badge-admin'>ADMIN</span>"
                                    : "<span class='badge badge-user'>USER</span>";

                                // Avatar color
                                $avatar_class = $user['role'] === 'admin' ? 'admin-color' : '';

                                echo "
                                <tr>
                                    <td>
                                        <div class='user-row'>
                                            <div class='user-avatar-sm $avatar_class'>$initials</div>
                                            <div class='user-info'>
                                                <strong>" . htmlspecialchars($user['name']) . "</strong>
                                                <span>" . htmlspecialchars($user['email']) . "</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>$badge</td>
                                    <td style='color:#888; font-size:0.82rem;'>Just now</td>
                                    <td>
                                        <div class='status-dot'>
                                            <span class='dot dot-active'></span> Active
                                        </div>
                                    </td>
                                    <td>
                                        <a href='manage_users.php?delete=" . $user['user_id'] . "'
                                           class='btn-danger'
                                           onclick=\"return confirm('Are you sure you want to delete this user?')\">
                                            Delete
                                        </a>
                                    </td>
                                </tr>";
                            }
                        }
                        ?>
                    </tbody>
                </table>

                <!-- TABLE FOOTER -->
                <div class="admin-table-footer">
                    <span>Showing <?php echo mysqli_num_rows($result); ?> users</span>
                    <div class="pagination">
                        <button class="page-btn">‹</button>
                        <button class="page-btn active">1</button>
                        <button class="page-btn">2</button>
                        <button class="page-btn">3</button>
                        <button class="page-btn">›</button>
                    </div>
                </div>

            </div>
        </div>

        <!-- FOOTER -->
        <footer class="admin-footer">
            <p>&copy; <?php echo date('Y'); ?> SkillsConnect All Rights Reserved</p>
        </footer>

    </div>
</div>

<script>
// Filter users by name or email
function filterUsers() {
    var input = document.getElementById('filterInput').value.toLowerCase();
    var rows   = document.querySelectorAll('#usersTable tbody tr');
    rows.forEach(function(row) {
        var text = row.textContent.toLowerCase();
        row.style.display = text.includes(input) ? '' : 'none';
    });
}
</script>

</body>
</html>