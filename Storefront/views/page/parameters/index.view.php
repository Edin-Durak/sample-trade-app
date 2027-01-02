<!DOCTYPE html>
<html lang="en">

<?php require __DIR__ . '/../meta/head.view.php';
#dd($statusFilter);
?>

<body>
    <div class="app">
        <?php require __DIR__ . '/../../layout/sidebar-view.php'; ?>

        <div class="main">
            <?php require __DIR__ . '/../../layout/header.view.php'; ?>

            <main class="content">
                <div class="stack">

                    <div class="page-header">
                        <div class="page-heading">
                            <h1 class="page-title">Measurement parameters</h1>
                            <p class="page-subtitle">General definitions shared by all sample types. Limits per sample type are set on each type’s “Configure parameters” page.</p>
                        </div>
                        <div class="page-actions">
                            <a class="btn btn-primary" href="/parameters/create">Create parameter</a>
                        </div>
                    </div>

                    <?php require __DIR__ . '/../../layout/action-message.view.php'; ?>

                    <section class="card card-flush">
                        <form id="parameters-filter" class="card-body form-grid grid-3" method="get" action="" role="search">
                            <div class="field">
                                <label class="label" for="q">Search</label>
                                <input class="input" id="q" name="q" type="search" placeholder="Name or code"
                                    value="<?= htmlspecialchars($searchFilter) ?>">
                            </div>
                            <div class="field">
                                <label class="label" for="measurement_unit">Unit</label>
                                <select class="select" id="measurement_unit" name="measurement_unit" onchange="this.form.submit()">
                                    <option value="all">All</option>
                                    <?php foreach ($parameterUnits as $parameterUnit) : ?>
                                        <option value="<?= htmlspecialchars($parameterUnit) ?>"
                                            <?= $measurementUnitFilter == $parameterUnit ? 'selected' : '' ?>><?= htmlspecialchars($parameterUnit) ?></option>
                                    <?php endforeach ?>
                                </select>
                            </div>
                            <div class="field">
                                <label class="label" for="active">Status</label>
                                <select class="select" id="active" name="active" onchange="this.form.submit()">
                                    <option value="all" <?= $statusFilter === 'all' ? 'selected' : '' ?>>All</option>
                                    <option value="1" <?= $statusFilter === 1 ? 'selected' : '' ?>>Active</option>
                                    <option value="0" <?= $statusFilter === 0 ? 'selected' : '' ?>>Inactive</option>
                                </select>
                            </div>
                            <input type="hidden" name="search" value="true">
                            <input type="hidden" name="per_page" value="<?= (int) $perPage ?>">
                        </form>

                        <div class="table-wrap">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th scope="col">Parameter</th>
                                        <th scope="col">Code</th>
                                        <th scope="col">Default unit</th>
                                        <th scope="col">Assigned sample types (limits per type)</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Last updated</th>
                                        <th scope="col"><span class="visually-hidden">Actions</span></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!($parametersCount > 0)) : ?>
                                        <div class="table-error-div">
                                            <p class="error-text"> <?= $emptyMessage ?></p>
                                        </div>
                                    <?php else : ?>
                                        <?php foreach ($parameters as $parameter) : ?>
                                            <tr>
                                                <td>
                                                    <a href=<?= "/parameters/edit?{$parameter['id']}" ?>><?= htmlspecialchars($parameter['name']) ?></a>
                                                    <div class="t-caption"><?= htmlspecialchars($parameter['description']) ?></div>
                                                </td>
                                                <td><span class="mono"><?= htmlspecialchars($parameter['short_code']) ?></span></td>
                                                <td><?= htmlspecialchars($parameter['measurement_unit']) ?></td>
                                                <td>
                                                    <div class="row">
                                                        <a class="tag" href="#">RAW · 6.5–8.5</a>
                                                        <a class="tag" href="#">FILT · 6.8–7.8</a>
                                                        <a class="tag" href="#">COND · no limits</a>
                                                    </div>
                                                </td>
                                                <td><span class="badge badge-<?= ($parameter['active']) ? 'active' : 'Inactive' ?>">
                                                        <?= ($parameter['active']) ? 'Active' : 'Inactive' ?>
                                                    </span></td>
                                                <td class="num"><?= date('d.m.Y', strtotime($parameter['updated_at'])) ?></td>
                                                <td>
                                                    <div class="row row-end">
                                                        <a class="btn btn-ghost btn-sm" href=<?= "/parameters/edit?{$parameter['id']}" ?>>Edit</a>
                                                        <form action="" method="post">
                                                            <button class="btn btn-ghost btn-sm" type="submit" name="active"
                                                                value=<?= $parameter['active'] ? 1 : 0 ?>><?= $parameter['active'] ? 'Deactivate' : 'Activate' ?></button>
                                                            <input type="hidden" name="id" value=<?= "{$parameter['id']}" ?>>
                                                            <input type="hidden" name="bulk_edit" value="true">

                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach ?>
                                    <?php endif ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="card-footer pagination">
                            <div class="pagination-meta">
                                <span class="t-caption">Showing <span class="fw-semibold"><?= $parametersCount ?></span> of <span class="fw-semibold"><?= $parametersTotal ?></span> parameters</span>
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
                            <nav class="pagination-pages" aria-label="Parameters pagination">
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
                        Tags show the limits configured for each sample type — the same parameter can have different limits per type.
                    </p>

                </div>
            </main>
        </div>
    </div>

    <script>
        (function() {
            const form = document.getElementById('parameters-filter');
            const searchInput = document.getElementById('q');


            // type="search" fires "search" on Enter and on the clear (X) button
            if (searchInput) {
                searchInput.addEventListener('search', () => {
                    form.submit();
                });
            }
        })();
    </script>
</body>

</html>