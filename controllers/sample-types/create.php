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

$sampleType = new SampleType();

### Set to false to aviod error on initial load
$name = false;
$shortCode = false;
$samplingPoint = false;
$description = false;
$active = false;

### Create Sample types

if (!empty($_POST) && $_POST['create_sample_type'] === 'true') {

    # check if user is admin and if user is active
    if (!($userRole == 1) && !($user->isActive)) {
        abort(401);
    }

    ### Set params
    $params = $_POST;

    ### convert string to int
    $params['active'] = (int) $params['active'];

    ### Set params as variables
    $name = $params['name'];
    $shortCode = $params['short_code'];
    $samplingPoint = $params['sampling_point'];
    $description = $params['description'];
    $active = $params['active'];

    ### Remove create_sample_type from params
    unset($params['create_sample_type']);


    $errors = [];

    if (!Validator::string($params['name'], 1, 255)) {
        $errors['nameErrorMessage'] = "Check name input. It can't be empty or longer than 255 characters.";
    }

    if (!Validator::string($params['short_code'], 1, 8)) {
        $errors['shortCodeErrorMessage'] = "Check short code input. It can't be empty or longer than 8 characters and it needs to have all letters upercase";
    }

    if (!Validator::string($params['sampling_point'], 1, 255)) {
        $errors['samplingPointErrorMessage'] = "Check sampling point input. It can't be empty or longer than 255 characters.";
    }

    if (empty($errors)) {
        SampleType::createSampleType($db, $params);

        $_SESSION['actionMessage'] = "Sample type {$params['name']} is created succesfully.";
        header('Location: /sample-types');
        exit;
    }
}


require './Storefront/views/page/sample-types/create.view.php';
