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

### Pagination starts after filters, so we cut the already filtered list
$measurementsTotal = count($measurements);

### Default is 10 rows per page. Only 10, 25 and 50 are allowed
$perPage = 10;

if (isset($_GET['per_page']) && ($_GET['per_page'] == '10' || $_GET['per_page'] == '25' || $_GET['per_page'] == '50')) {
    $perPage = (int) $_GET['per_page'];
}

### Page must be a whole number starting from 1
$page = 1;

if (isset($_GET['page']) && ctype_digit((string) $_GET['page'])) {
    $page = (int) $_GET['page'];
}

if ($page < 1) {
    $page = 1;
}

### How many pages we need. Example: 11 rows and 10 per page = 2 pages
$totalPages = (int) ceil($measurementsTotal / $perPage);

if ($totalPages < 1) {
    $totalPages = 1;
}

### If someone opens page 99, send them to the last real page
if ($page > $totalPages) {
    $page = $totalPages;
}

### Offset says how many rows to skip. Page 1 skips 0, page 2 skips 10, and so on
$offset = ($page - 1) * $perPage;

### Keep only the rows for the current page
$measurements = array_slice($measurements, $offset, $perPage);
$measurementsCount = count($measurements);

### Keep filters and per_page on every page link
$paginationParams = [
    'per_page' => $perPage
];

if (isset($_GET['search']) && $_GET['search'] == 'true') {
    $paginationParams['search'] = 'true';
    $paginationParams['q'] = $searchFilter;
    $paginationParams['sample_type_id'] = $sampleTypeFilter;
    $paginationParams['date'] = $dateFilter;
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
