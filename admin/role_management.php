<?php
session_start();
include '../config.php';

// Only allow admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Handle role change
if (isset($_POST['change_role'])) {
    $target_id = intval($_POST['user_id']);
    $new_role  = mysqli_real_escape_string($conn, $_POST['new_role']);
    if (in_array($new_role, ['admin', 'user'])) {
        mysqli_query($conn, "UPDATE users SET role = '$new_role' WHERE user_id = $target_id");
    }
    header("Location: role_management.php");
    exit();
}

// Count admins
$admin_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM users WHERE role = 'admin'"))['t'];

// Fetch all users
$result = mysqli_query($conn, "SELECT * FROM users ORDER BY role DESC, name ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Role Management - SkillsConnect Admin</title>
    <link rel="stylesheet" href="admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="admin-layout">

    <!-- SIDEBAR -->
    <aside class="admin-sidebar">
        <div class="admin-logo">
            <div class="admin-logo-icon">SC</div>
            <div class="admin-logo-text">
                <h4>Admin Console</h4>
                <p>Management Suite</p>
            </div>
        </div>

        <nav class="admin-nav">
            <a href="admin_dashboard.php" class="admin-link">
                <i class="fa fa-chart-pie admin-icon"></i> Overview
            </a>
            <a href="manage_users.php" class="admin-link">
                <i class="fa fa-users admin-icon"></i> Manage Users
            </a>
            <a href="manage_services.php" class="admin-link">
                <i class="fa fa-wrench admin-icon"></i> Manage Services
            </a>
            <a href="role_management.php" class="admin-link active">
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
                    <i class="fa fa-search"></i>
                    <input type="text" placeholder="Search members or roles...">
                </div>
            </div>
            <div class="admin-topbar-right">
                <i class="fa fa-bell admin-topbar-icon"></i>
                <i class="fa fa-cog admin-topbar-icon"></i>
                <div class="admin-user-badge">
                    <div class="admin-avatar">
                        <?php echo strtoupper(substr($_SESSION['name'], 0, 1)); ?>
                    </div>
                    <?php echo htmlspecialchars($_SESSION['name']); ?>
                </div>
            </div>
        </div>

        <!-- CONTENT -->
        <div class="admin-content">

            <div class="admin-page-header">
                <div>
                    <h1>Role Based Access Control</h1>
                    <p>Controls user roles and permissions to ensure secure access using RBAC.</p>
                </div>
                <button class="btn-admin-green">
                    <i class="fa fa-plus"></i> Create Custom Role
                </button>
            </div>

            <!-- ACTIVE ADMINS CARD -->
            <div class="admin-stat-card" style="display:inline-block; margin-bottom:24px; min-width:160px;">
                <h2 class="admin-stat-value"><?php echo $admin_count; ?></h2>
                <p class="admin-stat-label">Active Admins</p>
            </div>

            <!-- MEMBER PERMISSIONS TABLE -->
            <div class="role-table-wrap">

                <div class="role-table-header">
                    <h4>Member Permissions</h4>
                    <div style="display:flex; gap:10px;">
                        <button class="btn-admin-outline">
                            <i class="fa fa-filter"></i> Filter
                        </button>
                        <button class="btn-admin-outline">
                            <i class="fa fa-file-export"></i> Export
                        </button>
                    </div>
                </div>

                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Current Role</th>
                            <th>Last Active</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($user = mysqli_fetch_assoc($result)) {

                            $parts    = explode(' ', $user['name']);
                            $initials = strtoupper(substr($parts[0], 0, 1));
                            if (isset($parts[1])) {
                                $initials .= strtoupper(substr($parts[1], 0, 1));
                            }

                            $avatar_class = $user['role'] === 'admin' ? 'admin-color' : '';

                            // Show correct role badge only
                            $role_badge = $user['role'] === 'admin'
                                ? "<span class='badge badge-admin'>ADMIN</span>"
                                : "<span class='badge badge-user'>USER</span>";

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
                                <td>$role_badge</td>
                                <td style='color:#7a6652; font-size:0.82rem;'>Just now</td>
                                <td>
                                    <div class='status-dot'>
                                        <span class='dot dot-online'></span> Online
                                    </div>
                                </td>
                                <td>
                                    <form method='POST' action='role_management.php' style='display:flex; gap:6px; align-items:center;'>
                                        <input type='hidden' name='user_id' value='" . $user['user_id'] . "'>
                                        <select name='new_role' class='admin-filter-select' style='padding:4px 8px; font-size:0.78rem;'>
                                            <option value='user'" . ($user['role'] === 'user' ? ' selected' : '') . ">User</option>
                                            <option value='admin'" . ($user['role'] === 'admin' ? ' selected' : '') . ">Admin</option>
                                        </select>
                                        <button type='submit' name='change_role' class='btn-admin-green' style='padding:5px 12px; font-size:0.78rem;'>
                                            Save
                                        </button>
                                    </form>
                                </td>
                            </tr>";
                        }
                        ?>
                    </tbody>
                </table>

                <div class="admin-table-footer">
                    <span>Showing members</span>
                    <div class="pagination">
                        <button class="page-btn"><i class="fa fa-chevron-left"></i></button>
                        <button class="page-btn active">1</button>
                        <button class="page-btn">2</button>
                        <button class="page-btn">3</button>
                        <button class="page-btn"><i class="fa fa-chevron-right"></i></button>
                    </div>
                </div>

            </div>
        </div>

        <footer class="admin-footer">
    <div class="footer-content">
        <div class="footer-brand">
            <span class="footer-logo">SkillsConnect</span>
            <p>&copy; <?php echo date('Y'); ?> SkillsConnect. Crafted with heritage and care. All Rights Reserved.</p>
        </div>
        <div class="footer-links">
            <a href="../about.php">About Us</a>
            <a href="../terms.php">Terms of Service</a>
            <a href="../privacy.php">Privacy Policy</a>
            <a href="../contact.php">Contact Support</a>
        </div>
    </div>
</footer>


    </div>
</div>

</body>
</html>