<?php

require_once __DIR__ . '/../../classes/User.php';
require_once __DIR__ . '/../../classes/SampleType.php';
require_once __DIR__ . '/../../classes/Validator.php';

$metaTitle = 'Create sample type';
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

### PHP create/validation logic goes here later

require './Storefront/views/page/sample-types/create.view.php';
