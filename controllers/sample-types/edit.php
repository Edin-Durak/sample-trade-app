<?php

require_once __DIR__ . '/../../classes/User.php';
require_once __DIR__ . '/../../classes/SampleType.php';
require_once __DIR__ . '/../../classes/Validator.php';

$metaTitle = 'Edit sample type';
$topbarSection = 'Sample Types · Type form';

$userId = $_SESSION['user']['userId'];
$userRole = $_SESSION['user']['userRole'];
global $db;

$user = new User();
$user->getUser($db, $userId);

### Only admin can visit this page
if ($userRole !== 1) {
    abort(401);
}

### PHP load-by-id + update/validation logic goes here later

require './Storefront/views/page/sample-types/edit.view.php';
