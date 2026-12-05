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

                    <div class="page-header">
                        <div class="page-heading">
                            <h1 class="page-title">Sample types</h1>
                            <p class="page-subtitle">Points or stages in the water-treatment process. Each type has its own configured parameters and limits.</p>
                        </div>
                        <div class="page-actions">
                            <a class="btn btn-secondary" href="/parameters">Measurement parameters</a>
                            <a class="btn btn-primary" href="/sample-types/create">Create sample type</a>
                        </div>
                    </div>

                    <div class="layers" aria-label="How configuration is organised">
                        <div class="layer is-current">
                            <span class="layer-num">1</span>
                            <div>
                                <div class="layer-title">Sample type</div>
                                <div class="layer-text">Where in the process the sample is taken. You are here.</div>
                            </div>
                        </div>
                        <div class="layer">
                            <span class="layer-num">2</span>
                            <div>
                                <div class="layer-title">Parameter assignment</div>
                                <div class="layer-text">Which parameters a type needs, with limits for that type.</div>
                            </div>
                        </div>
                        <div class="layer">
                            <span class="layer-num">3</span>
                            <div>
                                <div class="layer-title">Recorded measurement</div>
                                <div class="layer-text">A value on one sample, saved with the limits in force at the time.</div>
                            </div>
                        </div>
                    </div>

                    <section class="card card-flush">
                        <form id="sample-types-filter" class="card-body form-grid grid-3" method="get" action="" role="search">
                            <div class="field">
                                <label class="label" for="q">Search</label>
                                <input class="input" id="q" name="q" type="search" placeholder="Name, code or sampling point" value="">
                            </div>
                            <div class="field">
                                <label class="label" for="active">Status</label>
                                <select class="select" id="active" name="active" onchange="this.form.submit()">
                                    <option value="all" selected>All</option>
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>
                            <input type="hidden" name="search" value="true">
                        </form>

                        <div class="table-wrap">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th scope="col">Sample type</th>
                                        <th scope="col">Code</th>
                                        <th scope="col">Description</th>
                                        <th scope="col" class="col-num">Parameters</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Last updated</th>
                                        <th scope="col" class="col-actions"><span class="visually-hidden">Actions</span></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- HARDCODED DEMO ROWS — replace with PHP foreach later -->
                                    <tr>
                                        <td>
                                            <a class="table-link" href="/sample-types/edit?id=1">Raw Incoming Water</a>
                                            <span class="cell-sub">SP-01 · Raw water intake header</span>
                                        </td>
                                        <td><span class="mono">RIW</span></td>
                                        <td>River water entering the plant before any treatment.</td>
                                        <td class="col-num">
                                            <span class="cell-strong">4</span>
                                            <span class="cell-sub">3 required</span>
                                        </td>
                                        <td><span class="badge badge-active">Active</span></td>
                                        <td class="num nowrap">14.09.2026</td>
                                        <td class="col-actions">
                                            <details class="row-menu">
                                                <summary class="icon-btn" aria-label="Actions for Raw Incoming Water" aria-haspopup="menu">
                                                    <span aria-hidden="true">···</span>
                                                </summary>
                                                <div class="dropdown-menu" role="menu">
                                                    <a class="dropdown-item" href="/sample-types/config?id=1" role="menuitem">Configure parameters</a>
                                                    <a class="dropdown-item" href="/sample-types/edit?id=1" role="menuitem">Edit sample type</a>
                                                    <div class="dropdown-divider"></div>
                                                    <form action="" method="post">
                                                        <button class="dropdown-item is-danger" type="submit" name="active" value="1" role="menuitem">Deactivate…</button>
                                                        <input type="hidden" name="id" value="1">
                                                        <input type="hidden" name="bulk_edit" value="true">
                                                    </form>
                                                </div>
                                            </details>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <a class="table-link" href="/sample-types/edit?id=2">Water After Filtration</a>
                                            <span class="cell-sub">SP-04 · Sand filter outlet</span>
                                        </td>
                                        <td><span class="mono">FLT</span></td>
                                        <td>Clarified water leaving the multimedia sand filters.</td>
                                        <td class="col-num">
                                            <span class="cell-strong">5</span>
                                            <span class="cell-sub">4 required</span>
                                        </td>
                                        <td><span class="badge badge-active">Active</span></td>
                                        <td class="num nowrap">14.09.2026</td>
                                        <td class="col-actions">
                                            <details class="row-menu">
                                                <summary class="icon-btn" aria-label="Actions for Water After Filtration" aria-haspopup="menu">
                                                    <span aria-hidden="true">···</span>
                                                </summary>
                                                <div class="dropdown-menu" role="menu">
                                                    <a class="dropdown-item" href="/sample-types/config?id=2" role="menuitem">Configure parameters</a>
                                                    <a class="dropdown-item" href="/sample-types/edit?id=2" role="menuitem">Edit sample type</a>
                                                    <div class="dropdown-divider"></div>
                                                    <form action="" method="post">
                                                        <button class="dropdown-item is-danger" type="submit" name="active" value="1" role="menuitem">Deactivate…</button>
                                                        <input type="hidden" name="id" value="2">
                                                        <input type="hidden" name="bulk_edit" value="true">
                                                    </form>
                                                </div>
                                            </details>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <a class="table-link" href="/sample-types/edit?id=3">Water After Demineralization</a>
                                            <span class="cell-sub">SP-07 · Mixed-bed polisher outlet</span>
                                        </td>
                                        <td><span class="mono">DEM</span></td>
                                        <td>Demineralized make-up water for the boiler cycle.</td>
                                        <td class="col-num">
                                            <span class="cell-strong">6</span>
                                            <span class="cell-sub">5 required</span>
                                        </td>
                                        <td><span class="badge badge-active">Active</span></td>
                                        <td class="num nowrap">02.10.2026</td>
                                        <td class="col-actions">
                                            <details class="row-menu">
                                                <summary class="icon-btn" aria-label="Actions for Water After Demineralization" aria-haspopup="menu">
                                                    <span aria-hidden="true">···</span>
                                                </summary>
                                                <div class="dropdown-menu" role="menu">
                                                    <a class="dropdown-item" href="/sample-types/config?id=3" role="menuitem">Configure parameters</a>
                                                    <a class="dropdown-item" href="/sample-types/edit?id=3" role="menuitem">Edit sample type</a>
                                                    <div class="dropdown-divider"></div>
                                                    <form action="" method="post">
                                                        <button class="dropdown-item is-danger" type="submit" name="active" value="1" role="menuitem">Deactivate…</button>
                                                        <input type="hidden" name="id" value="3">
                                                        <input type="hidden" name="bulk_edit" value="true">
                                                    </form>
                                                </div>
                                            </details>
                                        </td>
                                    </tr>
                                    <tr class="muted-row">
                                        <td>
                                            <a class="table-link" href="/sample-types/edit?id=6">Cooling Tower Make-up</a>
                                            <span class="cell-sub">SP-20 · Cooling tower make-up line</span>
                                        </td>
                                        <td><span class="mono">CTM</span></td>
                                        <td>Retired sampling point. Kept so historical samples stay readable.</td>
                                        <td class="col-num">
                                            <span class="cell-strong">3</span>
                                            <span class="cell-sub">2 required</span>
                                        </td>
                                        <td><span class="badge badge-inactive">Inactive</span></td>
                                        <td class="num nowrap">11.06.2026</td>
                                        <td class="col-actions">
                                            <details class="row-menu">
                                                <summary class="icon-btn" aria-label="Actions for Cooling Tower Make-up" aria-haspopup="menu">
                                                    <span aria-hidden="true">···</span>
                                                </summary>
                                                <div class="dropdown-menu" role="menu">
                                                    <a class="dropdown-item" href="/sample-types/config?id=6" role="menuitem">Configure parameters</a>
                                                    <a class="dropdown-item" href="/sample-types/edit?id=6" role="menuitem">Edit sample type</a>
                                                    <div class="dropdown-divider"></div>
                                                    <form action="" method="post">
                                                        <button class="dropdown-item" type="submit" name="active" value="0" role="menuitem">Activate</button>
                                                        <input type="hidden" name="id" value="6">
                                                        <input type="hidden" name="bulk_edit" value="true">
                                                    </form>
                                                </div>
                                            </details>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="card-footer">
                            <span class="t-caption">Showing <span class="fw-semibold">4</span> of <span class="fw-semibold">4</span> sample types</span>
                        </div>
                    </section>

                    <p class="t-caption">
                        Parameter counts come from the sample type ↔ parameter assignments. Limits are configured per type, not on the general parameter.
                    </p>

                </div>
            </main>
        </div>
    </div>

    <script>
        (function() {
            const form = document.getElementById('sample-types-filter');
            const searchInput = document.getElementById('q');

            if (searchInput) {
                searchInput.addEventListener('search', () => {
                    form.submit();
                });
            }
        })();
    </script>
</body>

</html>
