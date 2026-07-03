<?php
// ============================================================
// RTR Motorsport Garage — Shared Authentication & Access Control
// ============================================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect to login page if user session is not initialized
if (!isset($_SESSION['user_role'])) {
    header("Location: LoginForm.php");
    exit();
}

// ============================================================
// Oracle APEX Database Connection Config
// ============================================================
// Replace the domain or workspace ID here to update all database connections instantly.
$ords_base_url = "https://apex.oracle.com/ords/2023665468/dashboard";
// ============================================================

$current_role = $_SESSION['user_role'];
$current_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : $current_role;

/**
 * Restricts access to a page to specific roles only.
 * Redirects to AdminHome.php if the role is unauthorized.
 * 
 * @param array $allowedRoles Array of allowed role name strings
 */
function restrictAccessTo($allowedRoles) {
    if (!in_array($_SESSION['user_role'], $allowedRoles)) {
        header("Location: AdminHome.php?access_denied=1");
        exit();
    }
}

/**
 * Renders the sidebar menu dynamically, filtering links by the active user's role.
 * 
 * @param string $activePage The key of the active sidebar item to highlight
 */
function renderSidebar($activePage = '') {
    $role = $_SESSION['user_role'];
    
    $menuItems = [
        'dashboard' => ['href' => 'AdminHome.php', 'icon' => 'fas fa-home', 'label' => 'Dashboard', 'roles' => ['Senior Manager', 'Workshop Manager', 'Admin Officer', 'Admin Assistant']],
        'customers' => ['href' => 'AdminManageAccount.php', 'icon' => 'fas fa-users', 'label' => 'Customers', 'roles' => ['Workshop Manager', 'Admin Officer', 'Admin Assistant']],
        'vehicles'  => ['href' => 'AdminManageVehicle.php', 'icon' => 'fas fa-car', 'label' => 'Vehicles', 'roles' => ['Workshop Manager', 'Admin Officer', 'Admin Assistant']],
        'jobcards'  => ['href' => 'AdminJobCard.php', 'icon' => 'fas fa-clipboard-list', 'label' => 'Record Cards', 'roles' => ['Workshop Manager', 'Admin Officer', 'Admin Assistant']],
        'services'  => ['href' => 'AdminManageService.php', 'icon' => 'fas fa-wrench', 'label' => 'Services', 'roles' => ['Senior Manager']],
        'parts'     => ['href' => 'AdminManageproduct.php', 'icon' => 'fas fa-box', 'label' => 'Parts Inventory', 'roles' => ['Workshop Manager', 'Admin Officer', 'Admin Assistant']],
        'employees' => ['href' => 'AdminManageEmployee.php', 'icon' => 'fas fa-user-cog', 'label' => 'Employees', 'roles' => ['Senior Manager']],
        'track'     => ['href' => 'AdminTrackorder.php', 'icon' => 'fas fa-shipping-fast', 'label' => 'Track Services', 'roles' => ['Workshop Manager', 'Admin Officer', 'Admin Assistant']],
        'reports'   => ['href' => 'AdminGenerateSales.php', 'icon' => 'fas fa-chart-bar', 'label' => 'Reports', 'roles' => ['Senior Manager']]
    ];

    echo '<nav class="sidebar" id="sidebar">';
    echo '  <ul class="sidebar-menu">';
    
    foreach ($menuItems as $key => $item) {
        if (in_array($role, $item['roles'])) {
            $activeClass = ($activePage === $key) ? ' class="active"' : '';
            echo '    <li><a href="' . $item['href'] . '"' . $activeClass . '><i class="' . $item['icon'] . '"></i><span>' . $item['label'] . '</span></a></li>';
        }
    }
    
    echo '    <li><a href="logout.php" onclick="return confirm(\'Are you sure you want to logout?\');"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a></li>';
    echo '  </ul>';
    echo '</nav>';
}
?>
