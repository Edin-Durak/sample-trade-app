<!DOCTYPE html>
<html lang="en">

<?php require __DIR__ . '/../meta/head.view.php';

$measuredByName = trim($measurement->measuredByFirstName . ' ' . ($measurement->measuredByLastName ?? ''));
?>

<body>
    <div class="app">
        <?php require __DIR__ . '/../../layout/sidebar-view.php'; ?>

        <div class="main">
            <?php require __DIR__ . '/../../layout/header.view.php'; ?>

            <main class="content">
                <div class="stack">

                    <div class="stack stack-sm">
                        <nav aria-label="Breadcrumb">
                            <div class="row">
                                <a href="/measurements">Measurements</a>
                                <span class="text-secondary" aria-hidden="true">/</span>
                                <span class="mono" aria-current="page"><?= htmlspecialchars($measurement->code) ?></span>
                            </div>
                        </nav>

                        <div class="page-header">
                            <div class="page-heading">
                                <h1 class="page-title">
                                    <?= htmlspecialchars($measurement->sampleTypeName) ?>
                                    <span class="badge <?= $summaryBadge ?>"><?= $summaryLabel ?></span>
                                </h1>
                                <p class="page-subtitle">
                                    <span class="mono"><?= htmlspecialchars($measurement->code) ?></span>
                                    · <?= date('d.m.Y H:i', strtotime($measurement->measuredAt)) ?>
                                    · <?= htmlspecialchars($measurement->samplingPoint) ?>
                                </p>
                            </div>
                            <div class="page-actions">
                                <a class="btn btn-secondary" href="/measurements">Back to list</a>
                                <a class="btn btn-secondary" href="/measurements/create?sample_type_id=<?= (int) $measurement->sampleTypeId ?>">New <?= htmlspecialchars($measurement->sampleTypeCode) ?> measurement</a>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-main-aside">
                        <section class="card card-flush">
                            <div class="card-header">
                                <h2 class="card-title">Recorded values <span class="count"><?= count($measurementValues) ?></span></h2>
                                <span class="t-caption"><?= $withinCount ?> within limits</span>
                            </div>
                            <div class="table-wrap">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th scope="col">Parameter</th>
                                            <th scope="col">Value</th>
                                            <th scope="col">Limits</th>
                                            <th scope="col">Result</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($measurementValues as $measurementValue) : ?>
                                            <?php
                                            $hasMinimum = $measurementValue['minimum'] !== null && $measurementValue['minimum'] !== '';
                                            $hasMaximum = $measurementValue['maximum'] !== null && $measurementValue['maximum'] !== '';
                                            $status = Measurements::resultStatus($measurementValue['value'], $measurementValue['minimum'], $measurementValue['maximum']);

                                            if ($hasMinimum && $hasMaximum) {
                                                $rangeText = $measurementValue['minimum'] . ' – ' . $measurementValue['maximum'];
                                            } elseif ($hasMinimum) {
                                                $rangeText = '≥ ' . $measurementValue['minimum'];
                                            } elseif ($hasMaximum) {
                                                $rangeText = '≤ ' . $measurementValue['maximum'];
                                            } else {
                                                $rangeText = 'Not set';
                                            }

                                            if ($status === 'within') {
                                                $resultLabel = 'Within range';
                                                $resultBadge = 'badge-within';
                                                $resultText = 'Inside the limits saved with this record.';
                                            } elseif ($status === 'below') {
                                                $resultLabel = 'Below range';
                                                $resultBadge = 'badge-below';
                                                $resultText = 'Below the minimum saved with this record.';
                                            } elseif ($status === 'above') {
                                                $resultLabel = 'Above range';
                                                $resultBadge = 'badge-above';
                                                $resultText = 'Above the maximum saved with this record.';
                                            } else {
                                                $resultLabel = 'Not evaluated';
                                                $resultBadge = 'badge-noeval';
                                                $resultText = 'No limits configured — recorded without a check.';
                                            }
                                            ?>
                                            <tr>
                                                <td>
                                                    <span class="cell-strong"><?= htmlspecialchars($measurementValue['name']) ?></span>
                                                    <span class="cell-sub">
                                                        <span class="<?= $measurementValue['required'] ? 'tag tag-required' : 'tag' ?>">
                                                            <?= $measurementValue['required'] ? 'Required' : 'Optional' ?>
                                                        </span>
                                                    </span>
                                                </td>
                                                <td class="nowrap">
                                                    <span class="fw-semibold"><?= htmlspecialchars($measurementValue['value'] + 0) ?></span>
                                                    <span class="text-secondary"><?= htmlspecialchars($measurementValue['measurement_unit']) ?></span>
                                                </td>
                                                <td><?= htmlspecialchars($rangeText) ?> <?= htmlspecialchars($measurementValue['measurement_unit']) ?></td>
                                                <td>
                                                    <span class="badge <?= $resultBadge ?>"><?= $resultLabel ?></span>
                                                    <span class="cell-sub"><?= $resultText ?></span>
                                                </td>
                                            </tr>
                                        <?php endforeach ?>
                                    </tbody>
                                </table>
                            </div>
                            <div class="card-footer">
                                <p class="t-caption">Limits shown are the ones configured when this record was saved.</p>
                            </div>
                        </section>

                        <aside class="stack">
                            <section class="card">
                                <div class="card-header">
                                    <h2 class="card-title">Record</h2>
                                </div>
                                <div class="card-body">
                                    <dl class="dl dl-stack">
                                        <div>
                                            <dt>Record code</dt>
                                            <dd class="mono"><?= htmlspecialchars($measurement->code) ?></dd>
                                        </div>
                                        <div>
                                            <dt>Sample type</dt>
                                            <dd><?= htmlspecialchars($measurement->sampleTypeName) ?> <span class="code-chip"><?= htmlspecialchars($measurement->sampleTypeCode) ?></span></dd>
                                        </div>
                                        <div>
                                            <dt>Sampling point</dt>
                                            <dd><?= htmlspecialchars($measurement->samplingPoint) ?></dd>
                                        </div>
                                        <div>
                                            <dt>Measured</dt>
                                            <dd class="num"><?= date('d.m.Y H:i', strtotime($measurement->measuredAt)) ?></dd>
                                        </div>
                                        <div>
                                            <dt>Measured by</dt>
                                            <dd><?= htmlspecialchars($measuredByName) ?></dd>
                                        </div>
                                        <div>
                                            <dt>Notes</dt>
                                            <dd><?= $measurement->notes ? htmlspecialchars($measurement->notes) : '—' ?></dd>
                                        </div>
                                    </dl>
                                </div>
                            </section>

                            <section class="card">
                                <div class="card-header">
                                    <h2 class="card-title">Result</h2>
                                </div>
                                <div class="card-body stack-sm">
                                    <div class="row" style="justify-content: space-between">
                                        <span class="text-secondary">Within limits</span>
                                        <span class="fw-semibold num"><?= $withinCount ?></span>
                                    </div>
                                    <div class="row" style="justify-content: space-between">
                                        <span class="text-secondary">Outside limits</span>
                                        <span class="fw-semibold num"><?= $outsideCount ?></span>
                                    </div>
                                    <div class="row" style="justify-content: space-between">
                                        <span class="text-secondary">Not evaluated</span>
                                        <span class="fw-semibold num"><?= $noevalCount ?></span>
                                    </div>
                                </div>
                            </section>
                        </aside>
                    </div>

                </div>
            </main>
        </div>
    </div>
</body>

</html>
