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

$requestUri = $_SERVER['REQUEST_URI'];
$parseRequestUri = parse_url($requestUri);

$editUriId = (int) $parseRequestUri['query'];


$sampleType = new SampleType();

$sampleType->getSampleType($db, $editUriId);


### Set default sample type variables to avoid errors on initial load of create

$id = $sampleType->id;
$name = $sampleType->name;
$shortCode = $sampleType->shortCode;
$samplingPoint = $sampleType->samplingPoint;
$description = $sampleType->description;
$active = $sampleType->active;
$createdAt = $sampleType->createdAt;
$updatedAt = $sampleType->updatedAt;




if (isset($_POST['edit_sample_type']) && $_POST['edit_sample_type'] === 'true') {

    if (!($user->isActive) || ($user->roleId !== 1)) {
        abort(401);
    }

    $params = $_POST;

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
        SampleType::editSampleType($db, $params);


        $_SESSION['actionMessage'] = "Sample type {$params['name']} is saved succesfully.";
        header("Location: /sample-types/edit?{$params['id']}");
        exit();
    }
}

require './Storefront/views/page/sample-types/edit.view.php';
