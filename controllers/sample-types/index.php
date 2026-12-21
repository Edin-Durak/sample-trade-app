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
