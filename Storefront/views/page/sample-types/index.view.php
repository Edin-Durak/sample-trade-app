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

                    <?php require __DIR__ . '/../../layout/action-message.view.php'; ?>

                    <section class="card card-menu">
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
                            <input type="hidden" name="per_page" value="<?= (int) $perPage ?>">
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
                                    <?php foreach ($sampleTypes as $sampleType) : ?>
                                        <tr>
                                            <td>
                                                <a class="table-link" href="/sample-types/edit?<?= $sampleType['id'] ?>"><?= htmlspecialchars($sampleType['name']) ?></a>
                                                <span class="cell-sub"><?= htmlspecialchars($sampleType['sampling_point']) ?></span>
                                            </td>
                                            <td><span class="mono"><?= htmlspecialchars($sampleType['short_code']) ?></span></td>
                                            <td>
                                                <?php if ($sampleType['description']) : ?>
                                                    <?= htmlspecialchars($sampleType['description']) ?>
                                                <?php endif ?>
                                            </td>
                                            <td class="col-num">
                                                <span class="cell-strong">4</span>
                                                <span class="cell-sub">3 required</span>
                                            </td>
                                            <td><span class="badge <?= $sampleType['active'] ? 'badge-active' : 'badge-inactive' ?>"><?= $sampleType['active'] ? 'Active' : 'Inactive' ?></span></td>
                                            <td class="num nowrap">
                                                <?= date('d.m.Y', strtotime($sampleType['updated_at'])) ?>
                                            </td>
                                            <td class="col-actions">
                                                <details class="row-menu">
                                                    <summary class="icon-btn" aria-label="Actions for Raw Incoming Water" aria-haspopup="menu">
                                                        <span aria-hidden="true">···</span>
                                                    </summary>
                                                    <div class="dropdown-menu" role="menu">
                                                        <a class="dropdown-item" href="/sample-types/config?id=<?= $sampleType['id'] ?>" role="menuitem">Configure parameters</a>
                                                        <a class="dropdown-item" href="/sample-types/edit?id=<?= $sampleType['id'] ?>" role="menuitem">Edit sample type</a>
                                                        <div class="dropdown-divider"></div>
                                                        <form action="" method="post">
                                                            <button class="dropdown-item <?= $sampleType['active'] ? 'is-danger' : '' ?>" type="submit" name="active" role="menuitem"
                                                                <?php if ($sampleType['active']) : ?>
                                                                value="1"
                                                                <?php else : ?>
                                                                value="0"
                                                                <?php endif ?>>
                                                                <?= $sampleType['active'] ? 'Deactivate…' : 'Activate…' ?>
                                                            </button>
                                                            <input type="hidden" name="id" value="<?= $sampleType['id'] ?>">
                                                            <input type="hidden" name="bulk_edit" value="true">
                                                        </form>
                                                    </div>
                                                </details>
                                            </td>
                                        </tr>
                                    <?php endforeach ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="card-footer pagination">
                            <div class="pagination-meta">
                                <span class="t-caption">Showing <span class="fw-semibold"><?= $sampleTypeCount ?></span> of <span class="fw-semibold"><?= $sampleTypeTotal ?></span> sample types</span>
                                <form class="pagination-per-page" method="get" action="">
                                    <?php foreach ($paginationParams as $paginationKey => $paginationValue) : ?>
                                        <?php if ($paginationKey !== 'per_page') : ?>
                                            <input type="hidden" name="<?= htmlspecialchars($paginationKey) ?>" value="<?= htmlspecialchars((string) $paginationValue) ?>">
                                        <?php endif ?>
                                    <?php endforeach ?>
                                    <input type="hidden" name="page" value="1">
                                    <label class="pagination-per-page">
                                        <span class="t-caption">Rows per page</span>
                                        <select class="select" name="per_page" aria-label="Rows per page" onchange="this.form.submit()">
                                            <option value="10" <?= $perPage === 10 ? 'selected' : '' ?>>10</option>
                                            <option value="25" <?= $perPage === 25 ? 'selected' : '' ?>>25</option>
                                            <option value="50" <?= $perPage === 50 ? 'selected' : '' ?>>50</option>
                                        </select>
                                    </label>
                                </form>
                            </div>
                            <nav class="pagination-pages" aria-label="Sample types pagination">
                                <?php if ($page > 1) : ?>
                                    <a class="page-btn" href="?<?= htmlspecialchars(http_build_query(array_merge($paginationParams, ['page' => $page - 1]))) ?>" aria-label="Previous page">‹</a>
                                <?php else : ?>
                                    <button class="page-btn" type="button" disabled aria-label="Previous page">‹</button>
                                <?php endif ?>

                                <?php for ($pageNumber = 1; $pageNumber <= $totalPages; $pageNumber++) : ?>
                                    <?php if ($pageNumber === $page) : ?>
                                        <span class="page-btn is-current" aria-current="page"><?= $pageNumber ?></span>
                                    <?php else : ?>
                                        <a class="page-btn" href="?<?= htmlspecialchars(http_build_query(array_merge($paginationParams, ['page' => $pageNumber]))) ?>"><?= $pageNumber ?></a>
                                    <?php endif ?>
                                <?php endfor ?>

                                <?php if ($page < $totalPages) : ?>
                                    <a class="page-btn" href="?<?= htmlspecialchars(http_build_query(array_merge($paginationParams, ['page' => $page + 1]))) ?>" aria-label="Next page">›</a>
                                <?php else : ?>
                                    <button class="page-btn" type="button" disabled aria-label="Next page">›</button>
                                <?php endif ?>
                            </nav>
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