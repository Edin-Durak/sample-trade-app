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
