<?php

require_once __DIR__ . '/../../classes/User.php';
require_once __DIR__ . '/../../classes/SampleType.php';
require_once __DIR__ . '/../../classes/Parameter.php';
require_once __DIR__ . '/../../classes/Validator.php';

$metaTitle = 'Configure parameters';
$topbarSection = 'Sample Types · Configure parameters';

$userId = $_SESSION['user']['userId'];
$userRole = $_SESSION['user']['userRole'];
global $db;

$user = new User();
$user->getUser($db, $userId);

### Only admin can visit this page
if ($userRole !== 1) {
    abort(401);
}

### PHP load sample type + assignments + save logic goes here later

require './Storefront/views/page/sample-types/config.view.php';
