<?php

### Showing lists page for parameters

require_once __DIR__ . '/../../classes/User.php';
require_once __DIR__ . '/../../classes/Parameter.php';

$metaTitle = 'Measuerment parameters';
$topbarSection = 'Measurement Parameters · Laboratory configuration';


$userId = $_SESSION['user']['userId'];
$userRole = $_SESSION['user']['userRole'];
global $db;



$user = new User();
$user->getUser($db, $userId);

### Only admin can visit this page
if ($user->roleId !== 1) {
    abort(401);
}

$parameter = new Parameter();


$parameters = $parameter->getAllarameters($db);

$parametersCount = count($parameters);

$filter = [
    "active" => 1,
    "role" => "admin"
];

$string = http_build_query($filter, '', '?');

### If parametersCount is 0 render emptyMessage
$emptyMessage = 'No parameters found. Try adding new parameters first!';

### Default filter variables before GET request

$searchFilter = '';
$measurementUnitFilter = 'all';
$statusFilter = 'all';

### Check GET request

if (isset($_GET['search']) && $_GET['search'] == 'true') {

    if (!($user->isActive) || ($user->roleId !== 1)) {
        abort(401);
    }

    $params = $_GET;
    unset($params['search']);

    ### Pagination keys are not SQL filters. Remove them before the query
    unset($params['page']);
    unset($params['per_page']);

    $searchFilter = $params['q'] ?? '';
    $measurementUnitFilter = $params['measurement_unit'] ?? 'all';
    $statusFilter =  $params['active'] ?? 'all';

    ### If statusFilter is not 'all' transform to int
    if (!($statusFilter == 'all')) {

        $statusFilter = (int) $statusFilter;
    }


    $parameters = $parameter::filterParameters($db, $params)->get();


    $parametersCount = count($parameters);

    ### If parametersCount is 0 on filtering render emptyMessage
    $emptyMessage = 'No parameters found. Try different filters!';
}

### Collect units from the full filtered list, before we cut one page
$parameterUnits = [];

foreach ($parameters as $parameterRow) {
    $unit = $parameterRow['measurement_unit'];

    if (!in_array($unit, $parameterUnits)) {
        $parameterUnits[] = $unit;
    }
}

### Pagination starts after filters, so we cut the already filtered list
$parametersTotal = count($parameters);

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
$totalPages = (int) ceil($parametersTotal / $perPage);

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
$parameters = array_slice($parameters, $offset, $perPage);
$parametersCount = count($parameters);

### Keep filters and per_page on every page link
$paginationParams = [
    'per_page' => $perPage
];

if (isset($_GET['search']) && $_GET['search'] == 'true') {
    $paginationParams['search'] = 'true';
    $paginationParams['q'] = $searchFilter;
    $paginationParams['measurement_unit'] = $measurementUnitFilter;
    $paginationParams['active'] = $statusFilter;
}


# Current page URI to keep filters active on Bulk Edit
$currentPageUri = $_SERVER['REQUEST_URI'];

### Check POST request / Bulk Edit

if (isset($_POST['bulk_edit']) && $_POST['bulk_edit'] == 'true') {

    if (!($user->isActive) || ($user->roleId !== 1)) {
        abort(401);
    }

    $params = $_POST;
    unset($params['bulk_edit']);

    $params['id'] = (int)$params['id'];
    $params['active'] = (int)$params['active'];


    Parameter::bulkParameterEdit($db, $params);

    $parameter->getParameter($db, $params['id']);
    $parameterName = $parameter->name;

    $_SESSION['actionMessage'] = $params['active'] ?  "Parameter {$parameterName} is deactivated succesfully." : "Parameter {$parameterName} is activated succesfully.";
    header("Location: $currentPageUri");
    exit();
}



require './Storefront/views/page/parameters/index.view.php';
