<?php

### Showing one measurement record

require_once __DIR__ . '/../../classes/User.php';
require_once __DIR__ . '/../../classes/Measurements.php';

$metaTitle = 'Measurement record';
$topbarSection = 'Measurements · Record';

$userId = $_SESSION['user']['userId'];
global $db;

$user = new User();
$user->getUser($db, $userId);

$requestUri = $_SERVER['REQUEST_URI'];
$parseRequestUri = parse_url($requestUri);

### Detail page needs a numeric record id in the URL
if (!isset($parseRequestUri['query']) || $parseRequestUri['query'] === '') {
    abort();
}

$editUriId = $parseRequestUri['query'];

$measurement = new Measurements();
$measurement->getMeasurement($db, $editUriId);

$measurementValues = Measurements::getMeasurementValues($db, $measurement->id);

$withinCount = 0;
$outsideCount = 0;
$noevalCount = 0;

foreach ($measurementValues as $measurementValue) {

    $status = Measurements::resultStatus(
        $measurementValue['value'],
        $measurementValue['minimum'],
        $measurementValue['maximum']
    );

    if ($status === 'within') {
        $withinCount++;
    } elseif ($status === 'below' || $status === 'above') {
        $outsideCount++;
    } else {
        $noevalCount++;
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

require './Storefront/views/page/measurements/edit.view.php';
