<?php

### Showing lists page for measurements

require_once __DIR__ . '/../../classes/User.php';
require_once __DIR__ . '/../../classes/SampleType.php';
require_once __DIR__ . '/../../classes/Measurements.php';

$metaTitle = 'Measurements';
$topbarSection = 'Measurements · Laboratory';

$userId = $_SESSION['user']['userId'];
global $db;

$user = new User();
$user->getUser($db, $userId);

$sampleType = new SampleType();
$sampleTypes = $sampleType->getAllSampleTypes($db);

$measurement = new Measurements();
$measurements = $measurement->getAllMeasurements($db);
$measurementsCount = count($measurements);

$emptyMessage = 'No measurements yet. Choose a sample type, enter the measured values and save.';

$searchFilter = '';
$sampleTypeFilter = 'all';
$dateFilter = 'all';

if (isset($_GET['search']) && $_GET['search'] == 'true') {

    $searchFilter = $_GET['q'] ?? '';
    $sampleTypeFilter = $_GET['sample_type_id'] ?? 'all';
    $dateFilter = $_GET['date'] ?? 'all';

    ### Unknown date values should not hide every row
    if ($dateFilter !== 'today' && $dateFilter !== '7' && $dateFilter !== 'month' && $dateFilter !== 'older') {
        $dateFilter = 'all';
    }

    ### Send only the fields that the SQL filter uses
    $params = [
        'q' => $searchFilter,
        'sample_type_id' => $sampleTypeFilter
    ];

    $measurements = $measurement::filterMeasurements($db, $params)->get();

    ### Date filter is applied after the query, same idea as looping a list
    if ($dateFilter !== 'all') {

        $filteredMeasurements = [];
        $today = date('Y-m-d');

        foreach ($measurements as $row) {

            $measuredDate = date('Y-m-d', strtotime($row['measured_at']));

            if ($dateFilter === 'today' && $measuredDate === $today) {
                $filteredMeasurements[] = $row;
            } elseif ($dateFilter === '7' && $measuredDate >= date('Y-m-d', strtotime('-7 days'))) {
                $filteredMeasurements[] = $row;
            } elseif ($dateFilter === 'month' && date('Y-m', strtotime($row['measured_at'])) === date('Y-m')) {
                $filteredMeasurements[] = $row;
            } elseif ($dateFilter === 'older' && date('Y-m', strtotime($row['measured_at'])) !== date('Y-m')) {
                $filteredMeasurements[] = $row;
            }
        }

        $measurements = $filteredMeasurements;
    }

    $measurementsCount = count($measurements);
    $emptyMessage = 'No measurements found. Try different filters!';
}

### Prepare result summary for each row on the list
foreach ($measurements as $index => $row) {

    $rowValues = Measurements::getMeasurementValues($db, $row['id']);
    $outsideCount = 0;
    $withinCount = 0;

    foreach ($rowValues as $rowValue) {
        $status = Measurements::resultStatus($rowValue['value'], $rowValue['minimum'], $rowValue['maximum']);

        if ($status === 'below' || $status === 'above') {
            $outsideCount++;
        } elseif ($status === 'within') {
            $withinCount++;
        }
    }

    if ($outsideCount > 0) {
        $summaryLabel = 'Outside limits';
        $summaryBadge = 'badge-above';
    } elseif ($withinCount > 0) {
        $summaryLabel = 'Within limits';
        $summaryBadge = 'badge-within';
    } else {
        $summaryLabel = 'Not evaluated';
        $summaryBadge = 'badge-noeval';
    }

    $measurements[$index]['value_count'] = count($rowValues);
    $measurements[$index]['summary_label'] = $summaryLabel;
    $measurements[$index]['summary_badge'] = $summaryBadge;
}

require './Storefront/views/page/measurements/index.view.php';
