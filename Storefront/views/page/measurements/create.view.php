<!DOCTYPE html>
<html lang="en">

<?php require __DIR__ . '/../meta/head.view.php'; ?>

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
                                <span aria-current="page">New measurement</span>
                            </div>
                        </nav>

                        <div class="page-header">
                            <div class="page-heading">
                                <h1 class="page-title">New measurement</h1>
                                <p class="page-subtitle">Choose the sample type. Its sampling point, parameters, units and limits fill in — then type the values and save.</p>
                            </div>
                        </div>
                    </div>

                    <section class="card">
                        <div class="card-header">
                            <h2 class="card-title">Sample type<span class="req" aria-hidden="true">*</span></h2>
                            <span class="t-caption">Everything below follows from this choice</span>
                        </div>
                        <div class="card-body">
                            <form method="get" action="/measurements/create">
                                <fieldset style="border: 0; margin: 0; padding: 0">
                                    <legend class="visually-hidden">Sample type</legend>
                                    <div class="grid grid-3">
                                        <?php foreach ($sampleTypes as $sampleType) : ?>
                                            <?php if ($sampleType['active']) : ?>
                                                <label class="layer<?= ((int) $selectedTypeId === (int) $sampleType['id']) ? ' is-current' : '' ?>">
                                                    <input
                                                        type="radio"
                                                        name="sample_type_id"
                                                        value="<?= (int) $sampleType['id'] ?>"
                                                        <?= ((int) $selectedTypeId === (int) $sampleType['id']) ? 'checked' : '' ?>
                                                        onchange="this.form.submit()">
                                                    <span>
                                                        <span class="layer-title">
                                                            <?= htmlspecialchars($sampleType['name']) ?>
                                                            <span class="code-chip"><?= htmlspecialchars($sampleType['short_code']) ?></span>
                                                        </span>
                                                        <span class="layer-text">
                                                            <?php if ($sampleType['parameter_count'] > 0) : ?>
                                                                <?= (int) $sampleType['parameter_count'] ?> parameters · <?= (int) $sampleType['required_count'] ?> required
                                                            <?php else : ?>
                                                                No parameters configured
                                                            <?php endif ?>
                                                        </span>
                                                    </span>
                                                </label>
                                            <?php endif ?>
                                        <?php endforeach ?>
                                    </div>
                                </fieldset>
                            </form>

                            <?php if (isset($errors['typeErrorMessage'])) : ?>
                                <p class="alert danger">
                                    <?= $errors['typeErrorMessage']; ?>
                                </p>
                            <?php endif ?>
                        </div>
                    </section>

                    <?php if (!$selectedType) : ?>
                        <section class="card">
                            <div class="empty-state">
                                <h2 class="empty-title">Pick a sample type to start</h2>
                                <p class="empty-text">The form then shows the parameters measured for that type, with their units and limits.</p>
                            </div>
                        </section>
                    <?php else : ?>
                        <form class="stack" method="post" action="" novalidate>
                            <input type="hidden" name="sample_type_id" value="<?= (int) $selectedType->id ?>">

                            <section class="card">
                                <div class="card-header">
                                    <h2 class="card-title">Record details</h2>
                                    <span class="t-caption"><span class="req">*</span> Required field</span>
                                </div>
                                <div class="card-body">
                                    <div class="form-grid grid-3">
                                        <div class="field">
                                            <span class="label">Record code</span>
                                            <div class="readonly-field mono">Assigned when you save</div>
                                            <span class="help">Assigned when you save.</span>
                                        </div>
                                        <div class="field">
                                            <span class="label">Sample type</span>
                                            <div class="readonly-field"><?= htmlspecialchars($selectedType->name) ?></div>
                                            <span class="help"><?= htmlspecialchars($selectedType->description ?? '') ?></span>
                                        </div>
                                        <div class="field">
                                            <label class="label" for="sampling_point">Sampling point<span class="req" aria-hidden="true">*</span></label>
                                            <input class="input" id="sampling_point" name="sampling_point" type="text" value="<?= htmlspecialchars($samplingPoint) ?>">
                                            <span class="help">Filled from the sample type.</span>
                                            <?php if (isset($errors['samplingPointErrorMessage'])) : ?>
                                                <p class="alert danger">
                                                    <?= $errors['samplingPointErrorMessage']; ?>
                                                </p>
                                            <?php endif ?>
                                        </div>
                                        <div class="field">
                                            <label class="label" for="measured_date">Date<span class="req" aria-hidden="true">*</span></label>
                                            <input class="input" id="measured_date" name="measured_date" type="date" value="<?= htmlspecialchars($measuredDate) ?>">
                                            <?php if (isset($errors['measuredDateErrorMessage'])) : ?>
                                                <p class="alert danger">
                                                    <?= $errors['measuredDateErrorMessage']; ?>
                                                </p>
                                            <?php endif ?>
                                        </div>
                                        <div class="field">
                                            <label class="label" for="measured_time">Time<span class="req" aria-hidden="true">*</span></label>
                                            <input class="input" id="measured_time" name="measured_time" type="time" value="<?= htmlspecialchars($measuredTime) ?>">
                                            <?php if (isset($errors['measuredTimeErrorMessage'])) : ?>
                                                <p class="alert danger">
                                                    <?= $errors['measuredTimeErrorMessage']; ?>
                                                </p>
                                            <?php endif ?>
                                        </div>
                                        <div class="field">
                                            <label class="label" for="measured_by">Measured by<span class="req" aria-hidden="true">*</span></label>
                                            <?php if ($user->roleId == 1) : ?>
                                                <select class="select" id="measured_by" name="measured_by">
                                                    <?php foreach ($users as $person) : ?>
                                                        <option value="<?= (int) $person['id'] ?>" <?= ((int) $measuredBy === (int) $person['id']) ? 'selected' : '' ?>>
                                                            <?= htmlspecialchars(trim($person['first_name'] . ' ' . ($person['last_name'] ?? ''))) ?>
                                                            <?= ((int) $person['id'] === (int) $userId) ? ' (you)' : '' ?>
                                                        </option>
                                                    <?php endforeach ?>
                                                </select>
                                            <?php else : ?>
                                                <div class="readonly-field">
                                                    <?= htmlspecialchars(trim($user->firstName . ' ' . ($user->lastName ?? ''))) ?>
                                                </div>
                                                <span class="help">Saved under your account.</span>
                                            <?php endif ?>
                                            <?php if (isset($errors['measuredByErrorMessage'])) : ?>
                                                <p class="alert danger">
                                                    <?= $errors['measuredByErrorMessage']; ?>
                                                </p>
                                            <?php endif ?>
                                        </div>
                                    </div>
                                </div>
                            </section>

                            <?php if (count($assignedParameters) === 0) : ?>
                                <section class="card">
                                    <div class="empty-state">
                                        <h2 class="empty-title">No parameters configured for <?= htmlspecialchars($selectedType->name) ?></h2>
                                        <p class="empty-text">There is nothing to measure for this type yet. An administrator has to choose its parameters, units and limits before a measurement can be saved.</p>
                                        <div class="empty-actions">
                                            <?php if ($user->roleId == 1) : ?>
                                                <a class="btn btn-primary" href="/sample-types/config?<?= (int) $selectedType->id ?>">Configure parameters</a>
                                            <?php else : ?>
                                                <span class="permission-note">Ask an administrator to configure this sample type, or choose another type above.</span>
                                            <?php endif ?>
                                        </div>
                                    </div>
                                </section>
                            <?php else : ?>
                                <section class="card card-flush">
                                    <div class="card-header">
                                        <h2 class="card-title">Measured values <span class="count"><?= count($assignedParameters) ?></span></h2>
                                        <span class="t-caption">Enter the values, then save</span>
                                    </div>

                                    <?php if (isset($errors['parametersErrorMessage'])) : ?>
                                        <div class="card-body">
                                            <p class="alert danger">
                                                <?= $errors['parametersErrorMessage']; ?>
                                            </p>
                                        </div>
                                    <?php endif ?>

                                    <div class="measure-row measure-row-head" aria-hidden="true">
                                        <span class="t-overline">Parameter &amp; limits</span>
                                        <span class="t-overline">Value</span>
                                        <span class="t-overline">Check</span>
                                        <span class="t-overline">Instructions</span>
                                    </div>

                                    <div class="measure-list">
                                        <?php foreach ($assignedParameters as $assignedParameter) : ?>
                                            <?php
                                            $hasMinimum = $assignedParameter['minimum'] !== null && $assignedParameter['minimum'] !== '';
                                            $hasMaximum = $assignedParameter['maximum'] !== null && $assignedParameter['maximum'] !== '';
                                            $parameterId = $assignedParameter['id'];
                                            $postedValue = $postedValues[$parameterId] ?? '';

                                            if ($hasMinimum && $hasMaximum) {
                                                $rangeText = $assignedParameter['minimum'] . ' – ' . $assignedParameter['maximum'];
                                            } elseif ($hasMinimum) {
                                                $rangeText = '≥ ' . $assignedParameter['minimum'];
                                            } elseif ($hasMaximum) {
                                                $rangeText = '≤ ' . $assignedParameter['maximum'];
                                            } else {
                                                $rangeText = 'Not set';
                                            }
                                            ?>
                                            <div class="measure-row">
                                                <div class="stack-sm">
                                                    <div class="measure-name">
                                                        <?= htmlspecialchars($assignedParameter['name']) ?>
                                                        <span class="<?= $assignedParameter['required'] ? 'tag tag-required' : 'tag' ?>">
                                                            <?= $assignedParameter['required'] ? 'Required' : 'Optional' ?>
                                                        </span>
                                                    </div>
                                                    <div class="measure-meta">
                                                        Limits: <strong><?= htmlspecialchars($rangeText) ?></strong>
                                                        <?= htmlspecialchars($assignedParameter['measurement_unit']) ?>
                                                    </div>
                                                </div>
                                                <div class="field">
                                                    <label class="visually-hidden" for="value-<?= (int) $assignedParameter['id'] ?>">
                                                        <?= htmlspecialchars($assignedParameter['name']) ?> in <?= htmlspecialchars($assignedParameter['measurement_unit']) ?>
                                                    </label>
                                                    <div class="input-group">
                                                        <input
                                                            class="input num"
                                                            id="value-<?= (int) $assignedParameter['id'] ?>"
                                                            name="values[<?= (int) $assignedParameter['id'] ?>]"
                                                            type="text"
                                                            inputmode="decimal"
                                                            autocomplete="off"
                                                            placeholder="<?= $assignedParameter['required'] ? 'Value' : 'Optional' ?>"
                                                            value="<?= htmlspecialchars($postedValue) ?>">
                                                        <span class="input-addon"><?= htmlspecialchars($assignedParameter['measurement_unit']) ?></span>
                                                    </div>
                                                    <?php if (isset($errors['valueError' . $parameterId])) : ?>
                                                        <p class="alert danger">
                                                            <?= $errors['valueError' . $parameterId]; ?>
                                                        </p>
                                                    <?php endif ?>
                                                </div>
                                                <div class="measure-status">
                                                    <span class="badge <?= $assignedParameter['required'] ? 'badge-pending' : 'badge-noeval' ?>">
                                                        <?= $assignedParameter['required'] ? 'Required' : 'Optional' ?>
                                                    </span>
                                                    <span class="measure-explain">
                                                        <?php if (!$hasMinimum && !$hasMaximum) : ?>
                                                            No limits configured — recorded without a check.
                                                        <?php else : ?>
                                                            Checked against the limits for this sample type.
                                                        <?php endif ?>
                                                    </span>
                                                </div>
                                                <div class="measure-meta">
                                                    <?= $assignedParameter['instructions'] ? htmlspecialchars($assignedParameter['instructions']) : '—' ?>
                                                </div>
                                            </div>
                                        <?php endforeach ?>
                                    </div>

                                    <div class="card-body">
                                        <div class="field">
                                            <label class="label" for="notes">Notes <span class="optional">(optional)</span></label>
                                            <textarea class="textarea" id="notes" name="notes" rows="2" placeholder="Sample appearance, instrument used, anything unusual"><?= htmlspecialchars($notes) ?></textarea>
                                        </div>
                                    </div>

                                    <div class="card-footer">
                                        <div class="row" style="justify-content: space-between; width: 100%">
                                            <span class="t-caption">Limits are copied into the record when you save.</span>
                                            <div class="row">
                                                <a class="btn btn-secondary" href="/measurements">Cancel</a>
                                                <input type="hidden" name="create_measurement" value="true">
                                                <button class="btn btn-primary" type="submit">Save measurement</button>
                                            </div>
                                        </div>
                                    </div>
                                </section>
                            <?php endif ?>
                        </form>
                    <?php endif ?>

                </div>
            </main>
        </div>
    </div>
</body>

</html>
