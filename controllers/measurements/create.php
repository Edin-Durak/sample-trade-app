<?php

### Creating a new measurement

require_once __DIR__ . '/../../classes/User.php';
require_once __DIR__ . '/../../classes/Validator.php';
require_once __DIR__ . '/../../classes/SampleType.php';
require_once __DIR__ . '/../../classes/Measurements.php';

$metaTitle = 'New measurement';
$topbarSection = 'Measurements · New measurement';

$userId = $_SESSION['user']['userId'];
$userRole = $_SESSION['user']['userRole'];
global $db;

$user = new User();
$user->getUser($db, $userId);

$sampleTypeModel = new SampleType();
$sampleTypes = $sampleTypeModel->getAllSampleTypes($db);

foreach ($sampleTypes as $index => $sampleType) {
    $assignedParameters = SampleType::getAssignedParameters($db, $sampleType['id']);
    $requiredCount = 0;

    foreach ($assignedParameters as $assignedParameter) {
        if ($assignedParameter['required']) {
            $requiredCount++;
        }
    }

    $sampleTypes[$index]['parameter_count'] = count($assignedParameters);
    $sampleTypes[$index]['required_count'] = $requiredCount;
}

$users = $user->getAllActiveUsers($db, 1);

### Set default values to avoid errors on initial load
$selectedTypeId = 0;
$selectedType = false;
$assignedParameters = [];
$samplingPoint = '';
$measuredDate = date('Y-m-d');
$measuredTime = date('H:i');
$measuredBy = $userId;
$notes = '';
$postedValues = [];
$errors = [];

if (isset($_GET['sample_type_id']) && $_GET['sample_type_id'] !== '') {
    $selectedTypeId = (int) $_GET['sample_type_id'];
}

if (isset($_POST['sample_type_id']) && $_POST['sample_type_id'] !== '') {
    $selectedTypeId = (int) $_POST['sample_type_id'];
}

if ($selectedTypeId > 0) {

    ### If the type id is missing, stay on the picker instead of a 404 page
    $sampleTypeExists = $db->query('SELECT id FROM sample_types WHERE id = :id', [
        'id' => $selectedTypeId
    ])->find();

    if ($sampleTypeExists) {
        $selectedTypeModel = new SampleType();
        $selectedTypeModel->getSampleType($db, $selectedTypeId);

        if ($selectedTypeModel->id && $selectedTypeModel->active) {
            $selectedType = $selectedTypeModel;
            $samplingPoint = $selectedType->samplingPoint;
            $assignedParameters = SampleType::getAssignedParameters($db, $selectedType->id);
        } else {
            $selectedTypeId = 0;
            $selectedType = false;
        }
    } else {
        $selectedTypeId = 0;
        $selectedType = false;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!($user->isActive)) {
        abort(401);
    }

    if (isset($_POST['create_measurement']) && $_POST['create_measurement'] == 'true') {

        $samplingPoint = $_POST['sampling_point'] ?? '';
        $measuredDate = $_POST['measured_date'] ?? '';
        $measuredTime = $_POST['measured_time'] ?? '';
        $notes = $_POST['notes'] ?? '';
        $postedValues = $_POST['values'] ?? [];

        ### Technician always records as himself. Admin may choose another person.
        if ($userRole == 1) {
            $measuredBy = (int) ($_POST['measured_by'] ?? $userId);
        } else {
            $measuredBy = (int) $userId;
        }

        if (!$selectedType) {
            $errors['typeErrorMessage'] = 'Choose the sample type.';
        }

        if (!Validator::string($samplingPoint, 1, 255)) {
            $errors['samplingPointErrorMessage'] = "Check sampling point input. It can't be empty or longer than 255 characters.";
        }

        if (!Validator::date($measuredDate)) {
            $errors['measuredDateErrorMessage'] = 'Enter a valid date.';
        }

        if (!Validator::time($measuredTime)) {
            $errors['measuredTimeErrorMessage'] = 'Enter a valid time.';
        }

        $measuredByIsValid = false;

        foreach ($users as $person) {
            if ((int) $person['id'] === (int) $measuredBy) {
                $measuredByIsValid = true;
            }
        }

        if (!$measuredByIsValid) {
            $errors['measuredByErrorMessage'] = 'Select who measured.';
        }

        if (count($assignedParameters) === 0) {
            $errors['parametersErrorMessage'] = 'This sample type has no parameters configured.';
        }

        foreach ($assignedParameters as $assignedParameter) {

            $parameterId = $assignedParameter['id'];
            $rawValue = isset($postedValues[$parameterId]) ? trim($postedValues[$parameterId]) : '';

            if ($rawValue === '' && $assignedParameter['required']) {
                $errors['valueError' . $parameterId] = 'Required for this sample type.';
            }

            if ($rawValue !== '' && !Validator::number($rawValue)) {
                $errors['valueError' . $parameterId] = 'Enter a number only.';
            }
        }

        if (empty($errors)) {

            if ($notes == '') {
                $notes = null;
            }

            ### Form time is usually HH:MM. If seconds are already there, keep them.
            if (strlen($measuredTime) === 5) {
                $measuredAt = $measuredDate . ' ' . $measuredTime . ':00';
            } else {
                $measuredAt = $measuredDate . ' ' . $measuredTime;
            }

            ### Temporary unique code, replaced after we know the new id
            $temporaryCode = 'TMP-' . time();

            Measurements::createMeasurement($db, [
                'code' => $temporaryCode,
                'sample_type_id' => $selectedType->id,
                'sampling_point' => $samplingPoint,
                'measured_at' => $measuredAt,
                'measured_by' => $measuredBy,
                'notes' => $notes
            ]);

            $measurementId = $db->lastInsertId();
            $code = 'MR-' . date('Y') . '-' . str_pad($measurementId, 4, '0', STR_PAD_LEFT);

            Measurements::setMeasurementCode($db, $measurementId, $code);

            foreach ($assignedParameters as $assignedParameter) {

                $parameterId = $assignedParameter['id'];
                $rawValue = isset($postedValues[$parameterId]) ? trim($postedValues[$parameterId]) : '';

                if ($rawValue === '') {
                    continue;
                }

                $minimum = $assignedParameter['minimum'];
                $maximum = $assignedParameter['maximum'];

                if ($minimum === '') {
                    $minimum = null;
                }

                if ($maximum === '') {
                    $maximum = null;
                }

                Measurements::createMeasurementValue($db, [
                    'measurement_id' => $measurementId,
                    'parameter_id' => $parameterId,
                    'value' => $rawValue,
                    'required' => $assignedParameter['required'],
                    'minimum' => $minimum,
                    'maximum' => $maximum,
                    'measurement_unit' => $assignedParameter['measurement_unit']
                ]);
            }

            $_SESSION['actionMessage'] = "Measurement {$code} is created succesfully.";
            header('Location: /measurements');
            exit();
        }
    }
}

require './Storefront/views/page/measurements/create.view.php';
