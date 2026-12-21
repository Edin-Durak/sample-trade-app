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

$requestUri = $_SERVER['REQUEST_URI'];
$parseRequestUri = parse_url($requestUri);

$editUriId = (int) $parseRequestUri['query'];

$sampleType = new SampleType();
$sampleType->getSampleType($db, $editUriId);

$id = $sampleType->id;
$name = $sampleType->name;
$shortCode = $sampleType->shortCode;
$samplingPoint = $sampleType->samplingPoint;
$description = $sampleType->description;
$active = $sampleType->active;
$createdAt = $sampleType->createdAt;
$updatedAt = $sampleType->updatedAt;

$parameter = new Parameter();

### Add one parameter to this sample type
if (isset($_POST['add_parameter']) && $_POST['add_parameter'] === 'true') {

    if (!($userRole == 1) && !($user->isActive)) {
        abort(401);
    }

    $params = $_POST;

    if (!empty($params['parameter_id'])) {
        SampleType::addParameter($db, $params);

        $parameter->getParameter($db, $params['parameter_id']);
        $parameterName = $parameter->name;

        $_SESSION['actionMessage'] = "Parameter {$parameterName} added to {$name} succesfully.";
        header("Location: /sample-types/config?{$id}");
        exit;
    }
}

### Save required / min / max / instructions for all assigned rows
if (isset($_POST['save_configuration']) && $_POST['save_configuration'] === 'true') {

    if (!($userRole == 1) && !($user->isActive)) {
        abort(401);
    }

    $assignments = $_POST['assignments'] ?? [];

    ### assignments looks like:
    ### [ parameterId => [ required?, minimum, maximum, instructions ], ... ]
    foreach ($assignments as $parameterId => $assignment) {

        ### Same idea as $params = $_POST elsewhere:
        ### prepare the row array, then pass the whole thing to the method.
        $assignment['sample_type_id'] = (int) ($_POST['sample_type_id'] ?? $id);
        $assignment['parameter_id'] = (int) $parameterId;

        ### Unchecked checkbox is missing from POST — treat as not required
        $assignment['required'] = isset($assignment['required']) ? 1 : 0;

        ### Empty inputs should become NULL in the database
        if (!isset($assignment['minimum']) || $assignment['minimum'] === '') {
            $assignment['minimum'] = null;
        }

        if (!isset($assignment['maximum']) || $assignment['maximum'] === '') {
            $assignment['maximum'] = null;
        }

        if (!isset($assignment['instructions'])) {
            $assignment['instructions'] = '';
        }

        SampleType::editAssignedParameter($db, $assignment);
    }

    $_SESSION['actionMessage'] = "Parameter configuration for {$name} is saved succesfully.";
    header("Location: /sample-types/config?{$id}");
    exit;
}

### Remove assigned parameter

if (isset($_POST['remove_parameter_id'])) {

    if (!($userRole == 1) && !($user->isActive)) {
        abort(401);
    }

    $params = $_POST;

    SampleType::deleteParameter($db, $params);

    $parameter->getParameter($db, $params['remove_parameter_id']);
    $parameterName = $parameter->name;

    $_SESSION['actionMessage'] = "Parameter {$parameterName} removed from {$name} succesfully.";
    header("Location: /sample-types/config?{$id}");
    exit;
}

### Get unassigned parameters
$unassignedParameters = SampleType::getUnassignedParameters($db, $id);

### Get assigned parameters
$assignedParameters = SampleType::getAssignedParameters($db, $id);

require './Storefront/views/page/sample-types/config.view.php';
