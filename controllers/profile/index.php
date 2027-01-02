<?php

require_once __DIR__ . '../../../classes/Role.php';
require_once __DIR__ . '../../../classes/User.php';
require_once __DIR__ . '../../../classes/Validator.php';

$metaTitle = 'Laboratory Technicians';
$topbarSection = 'Laboratory Technicians · User management';

$userId = $_SESSION['user']['userId'];
$userRole = $_SESSION['user']['userRole'];
global $db;

$roles = new Role();
$roleList = $roles->allRoles($db);

$user = new User();
$user->getUser($db, $userId);

### Only admin can visit this page
if ($user->roleId !== 1) {
    abort(401);
}

$users = $user->getAllUsers($db);

$usersCount = count($users);
$allUsersCount = $usersCount;

### If usersCount is 0 render emptyMessage
$emptyMessage = 'No users found. Try adding new users first!';


$activeUsers = $user->getAllActiveUsers($db, 1);
$activeUsersCount = count($activeUsers);

$inactiveUsers = $user->getAllActiveUsers($db, 0);
$inactiveUsersCount = count($inactiveUsers);

$params = [];


### Default filter values (shown before any GET submit)
$activeFilter = 'all';
$searchFilter = '';
$roleFilter = 'all';

### Filter users

if (isset($_GET['search']) && $_GET['search'] == 'true') {
    if (!($user->isActive) || ($user->roleId !== 1)) {
        abort(401);
    }

    $params = $_GET;
    unset($params['search']);

    ### Pagination keys are not SQL filters. Remove them before the query
    unset($params['page']);
    unset($params['per_page']);

    $activeFilter = $params['is_active'] ?? 'all';
    $searchFilter = $params['q'] ?? '';
    $roleFilter = $params['role_id'] ?? 'all';

    #dd($params);

    ### For filtering all search and role users without active filter
    ### remove activeFilter param
    $newParams = array_diff_key($params, ['is_active' => '']);

    ### Get all users by filtering all params
    $users = $user::filterUsers($db, $params)->get();

    ### Get all users by filtering without activeFilter
    $allUsers = $user::filterUsers($db, $newParams)->get();

    $usersCount = $user::countUsers($users);

    ### Get all active users inside current filter
    $activeUsersCount = $user::countUsers($allUsers, 1);

    ### Get all inactive users inside current filter
    $inactiveUsersCount = $user::countUsers($allUsers, 0);

    ### Get all users inside current filter
    $allUsersCount = $user::countUsers($allUsers);

    ### If usersCount is 0 on filtering render emptyMessage
    $emptyMessage = 'No users found. Try differant filters!';
}

### Pagination starts after filters and tab counts, so the tabs still show full totals
$usersTotal = count($users);

### Default is 10 rows per page. Only 10, 25 and 50 are allowed
$perPage = 10;

if (isset($_GET['per_page']) && ($_GET['per_page'] == '10' || $_GET['per_page'] == '25' || $_GET['per_page'] == '50')) {
    $perPage = (int) $_GET['per_page'];
}

### Page must be a whole number starting from 1
$page = 1;

if (isset($_GET['page']) && ctype_digit((string) $_GET['page'])) {
    $page = (int) $_GET['page'];
}

if ($page < 1) {
    $page = 1;
}

### How many pages we need. Example: 11 rows and 10 per page = 2 pages
$totalPages = (int) ceil($usersTotal / $perPage);

if ($totalPages < 1) {
    $totalPages = 1;
}

### If someone opens page 99, send them to the last real page
if ($page > $totalPages) {
    $page = $totalPages;
}

### Offset says how many rows to skip. Page 1 skips 0, page 2 skips 10, and so on
$offset = ($page - 1) * $perPage;

### Keep only the rows for the current page
$users = array_slice($users, $offset, $perPage);
$usersCount = count($users);

### Keep filters and per_page on every page link
$paginationParams = [
    'per_page' => $perPage
];

if (isset($_GET['search']) && $_GET['search'] == 'true') {
    $paginationParams['search'] = 'true';
    $paginationParams['q'] = $searchFilter;
    $paginationParams['role_id'] = $roleFilter;
    $paginationParams['is_active'] = $activeFilter;
}

### Bulk Edit of a user

# Current page URI to keep filters active on Bulk Edit
$currentPageUri = $_SERVER['REQUEST_URI'];

if (isset($_POST['bulk_edit']) && $_POST['bulk_edit'] == 'true') {
    if (!($user->isActive) || ($user->roleId !== 1)) {
        abort(401);
    }

    $params = $_POST;

    // Take user info before bulkEdit in case account is deleted.
    $user->getUser($db, $params['id']);

    $firstName = $user->firstName;
    $lastName = $user->lastName;

    User::bulkEdit($db, $params);

    // Based on params different message is displayed
    $actionMessage = null;

    if (isset($params['role_id']) && $params['role_id'] == 1) {

        $actionMessage = "Profile of {$firstName} {$lastName} is changed from admin to technician.";
    } elseif (isset($params['role_id']) && $params['role_id'] == 2) {

        $actionMessage = "Profile of {$firstName} {$lastName} is changed from technician to admin.";
    } elseif (isset($params['is_active']) && $params['is_active'] == 0) {

        $actionMessage = "Profile of {$firstName} {$lastName} is activated.";
    } elseif (isset($params['is_active']) && $params['is_active'] == 1) {

        $actionMessage = "Profile of {$firstName} {$lastName} is deactivated.";
    } elseif (isset($params['delete']) && $params['delete'] == 'delete') {

        $actionMessage = "Profile of {$firstName} {$lastName} is deleted.";
    }

    if ($actionMessage !== null) {
        $_SESSION['actionMessage'] = $actionMessage;
    }

    header("Location: $currentPageUri");
    exit();
}


require './Storefront/views/page/profile/index.view.php';
