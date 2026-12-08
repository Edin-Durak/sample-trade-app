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

#dd($sampleTypes);

### PHP data logic goes here later (list, filters, bulk activate/deactivate)

require './Storefront/views/page/sample-types/index.view.php';
