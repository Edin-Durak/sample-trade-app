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
                                <a href="/">Dashboard</a>
                                <span class="text-secondary" aria-hidden="true">/</span>
                                <a href="/sample-types">Sample types</a>
                                <span class="text-secondary" aria-hidden="true">/</span>
                                <a href="/sample-types/edit?<?= $id ?>"><?= $name ?></a>
                                <span class="text-secondary" aria-hidden="true">/</span>
                                <span aria-current="page">Configure parameters</span>
                            </div>
                        </nav>

                        <div class="page-header">
                            <div class="page-heading">
                                <h1 class="page-title">Configure parameters<span class="code-chip"><?= $shortCode ?></span></h1>
                                <p class="page-subtitle">Choose which parameters technicians measure for <strong><?= $name ?></strong>, and the limits that apply to this type only. Unit always comes from the parameter definition.</p>
                            </div>
                            <div class="page-actions">
                                <a class="btn btn-secondary" href="/sample-types/edit?<?= $id ?>">Cancel</a>
                                <button class="btn btn-primary" type="submit" form="sample-type-config" name="save_configuration" value="true">Save configuration</button>
                            </div>
                        </div>
                    </div>

                    <div class="layers" aria-label="Three levels of configuration">
                        <div class="layer">
                            <span class="layer-num">1</span>
                            <div>
                                <div class="layer-title">General parameter definition</div>
                                <div class="layer-text">Name, code, unit — shared by all types. Edited under Measurement Parameters.</div>
                            </div>
                        </div>
                        <div class="layer is-current">
                            <span class="layer-num">2</span>
                            <div>
                                <div class="layer-title">Assignment to this sample type</div>
                                <div class="layer-text">Required or optional, limits and instructions for <?= $name ?>. Edited here.</div>
                            </div>
                        </div>
                        <div class="layer">
                            <span class="layer-num">3</span>
                            <div>
                                <div class="layer-title">Recorded measurement</div>
                                <div class="layer-text">A value on one sample. It keeps a copy of the limits used — saving here never changes it.</div>
                            </div>
                        </div>
                    </div>

                    <?php if (isset($_SESSION['actionMessage']) && $_SESSION['actionMessage'] != '') : ?>
                        <div class="alert alert-success w-md-50" role="status">
                            <div class="alert-body">
                                <span><?= $_SESSION['actionMessage'] ?></span>
                            </div>
                            <button
                                class="icon-btn alert-dismiss"
                                type="button"
                                aria-label="Dismiss message"
                                onclick="this.closest('.alert').style.display = 'none'">×</button>
                        </div>
                        <?php unset($_SESSION['actionMessage']); ?>
                    <?php endif ?>

                    <section class="card card-flush">
                        <form class="stack" method="post" action="">

                            <div class="card-header">
                                <h2 class="card-title">Parameters for <?= htmlspecialchars($name) ?> <span class="count"><?= count($assignedParameters) ?></span></h2>
                                <div class="inline-form">
                                    <div class="field" style="min-width: 220px">
                                        <label class="visually-hidden" for="cfg-add">Parameter to add</label>
                                        <select class="select select-sm" id="cfg-add" name="parameter_id">
                                            <option value="">Add an existing parameter…</option>
                                            <?php foreach ($unassignedParameters as $unassignedParameter) : ?>
                                                <option value="<?= $unassignedParameter['id'] ?>"><?= $unassignedParameter['name'] ?></option>
                                            <?php endforeach ?>

                                        </select>
                                    </div>
                                    <button class="btn btn-secondary btn-sm" type="submit" name="add_parameter" value="true">Add parameter</button>
                                    <input type="hidden" name="sample_type_id" value="<?= $id ?>">
                                </div>
                            </div>
                        </form>

                        <form id="sample-type-config" class="stack" method="post" action="">
                            <div class="table-wrap">
                                <table class="table config-table">
                                    <thead>
                                        <tr>
                                            <th scope="col">Parameter</th>
                                            <th scope="col">Required</th>
                                            <th scope="col">Minimum</th>
                                            <th scope="col">Maximum</th>
                                            <th scope="col">Unit</th>
                                            <th scope="col">Instructions for technicians</th>
                                            <th scope="col">Evaluation</th>
                                            <th scope="col" class="col-actions"><span class="visually-hidden">Remove</span></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (count($assignedParameters) > 0) : ?>
                                            <?php foreach ($assignedParameters as $assignedParameter) : ?>
                                                <?php
                                                $parameterId = $assignedParameter['id'];
                                                $parameterName = $assignedParameter['name'];
                                                $hasMinimum = $assignedParameter['minimum'] !== null && $assignedParameter['minimum'] !== '';
                                                $hasMaximum = $assignedParameter['maximum'] !== null && $assignedParameter['maximum'] !== '';

                                                if ($hasMinimum && $hasMaximum) {
                                                    $evaluationText = $assignedParameter['minimum'] . ' – ' . $assignedParameter['maximum'];
                                                } elseif ($hasMinimum) {
                                                    $evaluationText = '≥ ' . $assignedParameter['minimum'];
                                                } elseif ($hasMaximum) {
                                                    $evaluationText = '≤ ' . $assignedParameter['maximum'];
                                                } else {
                                                    $evaluationText = 'Not set';
                                                }
                                                ?>
                                                <tr>
                                                    <td style="min-width: 160px">
                                                        <span class="cell-strong"><?= htmlspecialchars($parameterName) ?></span>
                                                        <span class="cell-sub"><?= htmlspecialchars($assignedParameter['short_code']) ?></span>
                                                    </td>
                                                    <td>
                                                        <label class="switch">
                                                            <input
                                                                type="checkbox"
                                                                name="assignments[<?= $parameterId ?>][required]"
                                                                value="1"
                                                                <?= $assignedParameter['required'] ? 'checked' : '' ?>
                                                                aria-label="<?= htmlspecialchars($parameterName) ?> required">
                                                            <span class="visually-hidden">Required</span>
                                                        </label>
                                                    </td>
                                                    <td class="cell-num">
                                                        <label class="visually-hidden" for="min-<?= $parameterId ?>"><?= htmlspecialchars($parameterName) ?> minimum</label>
                                                        <input
                                                            class="input input-sm"
                                                            id="min-<?= $parameterId ?>"
                                                            name="assignments[<?= $parameterId ?>][minimum]"
                                                            type="text"
                                                            inputmode="decimal"
                                                            placeholder="Not set"
                                                            value="<?= $hasMinimum ? htmlspecialchars($assignedParameter['minimum']) : '' ?>">
                                                    </td>
                                                    <td class="cell-num">
                                                        <label class="visually-hidden" for="max-<?= $parameterId ?>"><?= htmlspecialchars($parameterName) ?> maximum</label>
                                                        <input
                                                            class="input input-sm"
                                                            id="max-<?= $parameterId ?>"
                                                            name="assignments[<?= $parameterId ?>][maximum]"
                                                            type="text"
                                                            inputmode="decimal"
                                                            placeholder="Not set"
                                                            value="<?= $hasMaximum ? htmlspecialchars($assignedParameter['maximum']) : '' ?>">
                                                    </td>
                                                    <td>
                                                        <span class="mono"><?= htmlspecialchars($assignedParameter['measurement_unit']) ?></span>
                                                    </td>
                                                    <td class="cell-text">
                                                        <label class="visually-hidden" for="instr-<?= $parameterId ?>"><?= htmlspecialchars($parameterName) ?> instructions</label>
                                                        <input
                                                            class="input input-sm"
                                                            id="instr-<?= $parameterId ?>"
                                                            name="assignments[<?= $parameterId ?>][instructions]"
                                                            type="text"
                                                            placeholder="Optional"
                                                            value="<?= htmlspecialchars((string) ($assignedParameter['instructions'] ?? '')) ?>">
                                                    </td>
                                                    <td style="min-width: 170px">
                                                        <span class="t-label num"><?= htmlspecialchars($evaluationText) ?></span>
                                                        <span class="cell-sub">
                                                            <?php if ($hasMinimum && $hasMaximum) : ?>
                                                                Results outside range are flagged
                                                            <?php elseif ($hasMinimum || $hasMaximum) : ?>
                                                                Only one limit — incomplete range
                                                            <?php else : ?>
                                                                No limits — results are recorded but not evaluated
                                                            <?php endif ?>
                                                        </span>
                                                    </td>
                                                    <td class="col-actions">
                                                        <button
                                                            class="icon-btn"
                                                            type="submit"
                                                            name="remove_parameter_id"
                                                            value="<?= htmlspecialchars($parameterId) ?>"
                                                            aria-label="Remove <?= htmlspecialchars($parameterName) ?>">×</button>
                                                    </td>
                                                </tr>
                                            <?php endforeach ?>
                                        <?php else : ?>
                                            <tr>
                                                <td colspan="8" class="text-center">No parameters assigned</td>
                                            </tr>
                                        <?php endif ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="card-footer t-caption">
                                Leave a limit empty if it does not apply. Unit is always taken from the parameter — it cannot be changed here.
                            </div>

                            <input type="hidden" name="sample_type_id" value="<?= $id ?>">
                        </form>
                    </section>

                    <div class="grid grid-2">
                        <section class="card">
                            <div class="card-header">
                                <h2 class="card-title">What technicians will see</h2>
                                <span class="tag">Preview</span>
                            </div>
                            <ul class="list">
                                <?php if (count($assignedParameters) === 0) : ?>
                                    <li class="list-item">
                                        <div class="list-item-main">
                                            <div class="list-item-meta">No parameters assigned yet.</div>
                                        </div>
                                    </li>
                                <?php else : ?>
                                    <?php foreach ($assignedParameters as $assignedParameter) : ?>
                                        <?php
                                        $hasMinimum = $assignedParameter['minimum'] !== null && $assignedParameter['minimum'] !== '';
                                        $hasMaximum = $assignedParameter['maximum'] !== null && $assignedParameter['maximum'] !== '';

                                        if ($hasMinimum && $hasMaximum) {
                                            $limitsText = $assignedParameter['minimum'] . ' – ' . $assignedParameter['maximum'];
                                        } elseif ($hasMinimum) {
                                            $limitsText = '≥ ' . $assignedParameter['minimum'];
                                        } elseif ($hasMaximum) {
                                            $limitsText = '≤ ' . $assignedParameter['maximum'];
                                        } else {
                                            $limitsText = 'Not set';
                                        }

                                        $metaParts = ['Limits: ' . $limitsText . ' ' . $assignedParameter['measurement_unit']];
                                        if (!empty($assignedParameter['instructions'])) {
                                            $metaParts[] = $assignedParameter['instructions'];
                                        }
                                        ?>
                                        <li class="list-item">
                                            <div class="list-item-main">
                                                <div class="list-item-title">
                                                    <?= htmlspecialchars($assignedParameter['name']) ?>
                                                    <?php if ($assignedParameter['required']) : ?>
                                                        <span class="tag tag-required">Required</span>
                                                    <?php else : ?>
                                                        <span class="tag">Optional</span>
                                                    <?php endif ?>
                                                </div>
                                                <div class="list-item-meta"><?= htmlspecialchars(implode(' · ', $metaParts)) ?></div>
                                            </div>
                                        </li>
                                    <?php endforeach ?>
                                <?php endif ?>
                            </ul>
                        </section>

                        <section class="card">
                            <div class="card-header">
                                <h2 class="card-title">About limits</h2>
                            </div>
                            <div class="card-body stack-sm">
                                <p class="text-secondary">The same parameter can have different limits on different sample types — for example pH here and on Raw Incoming Water.</p>
                                <p class="text-secondary">Unit always comes from the general parameter definition. Create or edit units under Measurement Parameters.</p>
                                <a class="btn btn-ghost btn-sm" href="/parameters">Open general parameter definitions</a>
                            </div>
                        </section>
                    </div>

                </div>
            </main>
        </div>
    </div>
</body>

</html>