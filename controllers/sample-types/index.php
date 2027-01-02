<?php

require_once __DIR__ . '/../../classes/User.php';
require_once __DIR__ . '/../../classes/SampleType.php';

$metaTitle = 'Sample Types';
$topbarSection = 'Sample Types · Laboratory configuration';

$userId = $_SESSION['user']['userId'];
$userRole = $_SESSION['user']['userRole'];
global $db;

$user = new User();
$user->getUser($db, $userId);

### Only admin can visit this page
if ($userRole !== 1) {
    abort(401);
}

$sampleType = new SampleType();
$sampleTypes = $sampleType->getAllSampleTypes($db);

$sampleTypeCount = count($sampleTypes);

### Pagination cuts the list into pages. Sample type filters are still not applied in PHP
$sampleTypeTotal = count($sampleTypes);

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
$totalPages = (int) ceil($sampleTypeTotal / $perPage);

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
$sampleTypes = array_slice($sampleTypes, $offset, $perPage);
$sampleTypeCount = count($sampleTypes);

### Keep per_page on every page link
$paginationParams = [
    'per_page' => $perPage
];


# Current page URI to keep filters active on Bulk Edit
$currentPageUri = $_SERVER['REQUEST_URI'];

### Bulk Edit on listing

if (isset($_POST['bulk_edit']) && $_POST['bulk_edit'] === 'true') {

    if (!($user->isActive) || ($user->roleId !== 1)) {
        abort(401);
    }

    $params = $_POST;
    $params['active'] = (int) $params['active'];

    SampleType::bulkEditSampleType($db, $params);

    $sampleType->getSampleType($db, $params['id']);

    $name = $sampleType->name;

    $_SESSION['actionMessage'] = $params['active'] ? "Sample type {$name} is deactivated." : "Sample type {$name} is activated.";
    header("Location: $currentPageUri");
    exit();
}

require './Storefront/views/page/sample-types/index.view.php';
