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
                                <a href="/sample-types/edit?id=3">Water After Demineralization</a>
                                <span class="text-secondary" aria-hidden="true">/</span>
                                <span aria-current="page">Configure parameters</span>
                            </div>
                        </nav>

                        <div class="page-header">
                            <div class="page-heading">
                                <h1 class="page-title">Configure parameters<span class="code-chip">DEM</span></h1>
                                <p class="page-subtitle">Choose which parameters technicians measure for <strong>Water After Demineralization</strong>, and the limits that apply to this type only. Unit always comes from the parameter definition.</p>
                            </div>
                            <div class="page-actions">
                                <a class="btn btn-secondary" href="/sample-types/edit?id=3">Cancel</a>
                                <button class="btn btn-primary" type="submit" form="sample-type-config">Save configuration</button>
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
                                <div class="layer-text">Required or optional, limits and instructions for Water After Demineralization. Edited here.</div>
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

                    <!-- HARDCODED DEMO — replace with PHP later -->
                    <form id="sample-type-config" class="stack" method="post" action="">
                        <section class="card card-flush">
                            <div class="card-header">
                                <h2 class="card-title">Parameters for Water After Demineralization <span class="count">3</span></h2>
                                <div class="inline-form">
                                    <div class="field" style="min-width: 220px">
                                        <label class="visually-hidden" for="cfg-add">Parameter to add</label>
                                        <select class="select select-sm" id="cfg-add" name="add_parameter_id">
                                            <option value="">Add an existing parameter…</option>
                                            <option value="4">Total hardness (HARD)</option>
                                            <option value="7">Iron (FE)</option>
                                            <option value="8">Sodium (NA)</option>
                                        </select>
                                    </div>
                                    <button class="btn btn-secondary btn-sm" type="submit" name="add_parameter" value="true">Add parameter</button>
                                </div>
                            </div>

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
                                        <tr>
                                            <td style="min-width: 160px">
                                                <span class="cell-strong">pH</span>
                                                <span class="cell-sub">PH</span>
                                            </td>
                                            <td>
                                                <label class="switch">
                                                    <input type="checkbox" name="assignments[10][required]" value="1" checked aria-label="pH required">
                                                    <span class="visually-hidden">Required</span>
                                                </label>
                                            </td>
                                            <td class="cell-num">
                                                <label class="visually-hidden" for="min-10">pH minimum</label>
                                                <input class="input input-sm" id="min-10" name="assignments[10][minimum]" type="text" inputmode="decimal" placeholder="Not set" value="6.8000">
                                            </td>
                                            <td class="cell-num">
                                                <label class="visually-hidden" for="max-10">pH maximum</label>
                                                <input class="input input-sm" id="max-10" name="assignments[10][maximum]" type="text" inputmode="decimal" placeholder="Not set" value="7.2000">
                                            </td>
                                            <td>
                                                <span class="mono">pH units</span>
                                            </td>
                                            <td class="cell-text">
                                                <label class="visually-hidden" for="instr-10">pH instructions</label>
                                                <input class="input input-sm" id="instr-10" name="assignments[10][instructions]" type="text" placeholder="Optional" value="Measure at 25 °C">
                                            </td>
                                            <td style="min-width: 170px">
                                                <span class="t-label num">6.8 – 7.2</span>
                                                <span class="cell-sub">Results outside range are flagged</span>
                                            </td>
                                            <td class="col-actions">
                                                <button class="icon-btn" type="submit" name="remove_parameter_id" value="10" aria-label="Remove pH">×</button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="min-width: 160px">
                                                <span class="cell-strong">Conductivity</span>
                                                <span class="cell-sub">COND</span>
                                            </td>
                                            <td>
                                                <label class="switch">
                                                    <input type="checkbox" name="assignments[11][required]" value="1" checked aria-label="Conductivity required">
                                                    <span class="visually-hidden">Required</span>
                                                </label>
                                            </td>
                                            <td class="cell-num">
                                                <label class="visually-hidden" for="min-11">Conductivity minimum</label>
                                                <input class="input input-sm" id="min-11" name="assignments[11][minimum]" type="text" inputmode="decimal" placeholder="Not set" value="">
                                            </td>
                                            <td class="cell-num">
                                                <label class="visually-hidden" for="max-11">Conductivity maximum</label>
                                                <input class="input input-sm" id="max-11" name="assignments[11][maximum]" type="text" inputmode="decimal" placeholder="Not set" value="0.2000">
                                            </td>
                                            <td>
                                                <span class="mono">µS/cm</span>
                                            </td>
                                            <td class="cell-text">
                                                <label class="visually-hidden" for="instr-11">Conductivity instructions</label>
                                                <input class="input input-sm" id="instr-11" name="assignments[11][instructions]" type="text" placeholder="Optional" value="Temperature-compensated">
                                            </td>
                                            <td style="min-width: 170px">
                                                <span class="t-label num">≤ 0.2</span>
                                                <span class="cell-sub">Only one limit — incomplete range</span>
                                            </td>
                                            <td class="col-actions">
                                                <button class="icon-btn" type="submit" name="remove_parameter_id" value="11" aria-label="Remove Conductivity">×</button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="min-width: 160px">
                                                <span class="cell-strong">Silica</span>
                                                <span class="cell-sub">SIO2</span>
                                            </td>
                                            <td>
                                                <label class="switch">
                                                    <input type="checkbox" name="assignments[12][required]" value="1" aria-label="Silica required">
                                                    <span class="visually-hidden">Required</span>
                                                </label>
                                            </td>
                                            <td class="cell-num">
                                                <label class="visually-hidden" for="min-12">Silica minimum</label>
                                                <input class="input input-sm" id="min-12" name="assignments[12][minimum]" type="text" inputmode="decimal" placeholder="Not set" value="0.0000">
                                            </td>
                                            <td class="cell-num">
                                                <label class="visually-hidden" for="max-12">Silica maximum</label>
                                                <input class="input input-sm" id="max-12" name="assignments[12][maximum]" type="text" inputmode="decimal" placeholder="Not set" value="20.0000">
                                            </td>
                                            <td>
                                                <span class="mono">µg/L</span>
                                            </td>
                                            <td class="cell-text">
                                                <label class="visually-hidden" for="instr-12">Silica instructions</label>
                                                <input class="input input-sm" id="instr-12" name="assignments[12][instructions]" type="text" placeholder="Optional" value="Reactive silica as SiO₂">
                                            </td>
                                            <td style="min-width: 170px">
                                                <span class="t-label num">0 – 20</span>
                                                <span class="cell-sub">Results outside range are flagged</span>
                                            </td>
                                            <td class="col-actions">
                                                <button class="icon-btn" type="submit" name="remove_parameter_id" value="12" aria-label="Remove Silica">×</button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="card-footer t-caption">
                                Leave a limit empty if it does not apply. Unit is always taken from the parameter — it cannot be changed here.
                            </div>
                        </section>

                        <input type="hidden" name="sample_type_id" value="3">
                        <input type="hidden" name="save_configuration" value="true">
                    </form>

                    <div class="grid grid-2">
                        <section class="card">
                            <div class="card-header">
                                <h2 class="card-title">What technicians will see</h2>
                                <span class="tag">Preview</span>
                            </div>
                            <ul class="list">
                                <li class="list-item">
                                    <div class="list-item-main">
                                        <div class="list-item-title">pH <span class="tag tag-required">Required</span></div>
                                        <div class="list-item-meta">Limits: 6.8 – 7.2 pH units · Measure at 25 °C</div>
                                    </div>
                                </li>
                                <li class="list-item">
                                    <div class="list-item-main">
                                        <div class="list-item-title">Conductivity <span class="tag tag-required">Required</span></div>
                                        <div class="list-item-meta">Limits: ≤ 0.2 µS/cm · Temperature-compensated</div>
                                    </div>
                                </li>
                                <li class="list-item">
                                    <div class="list-item-main">
                                        <div class="list-item-title">Silica <span class="tag">Optional</span></div>
                                        <div class="list-item-meta">Limits: 0 – 20 µg/L · Reactive silica as SiO₂</div>
                                    </div>
                                </li>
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
