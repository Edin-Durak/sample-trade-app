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
                            <h1 class="page-title">Measurements</h1>
                            <p class="page-subtitle">Every laboratory entry, newest first. One record holds one sample type, one time and its measured values.</p>
                        </div>
                        <div class="page-actions">
                            <a class="btn btn-primary" href="/measurements/create">New measurement</a>
                        </div>
                    </div>

                    <?php require __DIR__ . '/../../layout/action-message.view.php'; ?>

                    <?php if (!($measurementsTotal > 0) && $searchFilter === '' && $sampleTypeFilter === 'all' && $dateFilter === 'all') : ?>
                        <section class="card">
                            <div class="empty-state">
                                <h2 class="empty-title">No measurements yet</h2>
                                <p class="empty-text">Choose a sample type, enter the measured values and save. Each saved entry appears here.</p>
                                <div class="empty-actions">
                                    <a class="btn btn-primary" href="/measurements/create">New measurement</a>
                                </div>
                            </div>
                        </section>
                    <?php else : ?>
                        <section class="card card-flush">
                            <form id="measurements-filter" class="card-body form-grid grid-3" method="get" action="" role="search">
                                <div class="field">
                                    <label class="label" for="q">Search</label>
                                    <input class="input" id="q" name="q" type="search" placeholder="Record code, sampling point or person" value="<?= htmlspecialchars($searchFilter) ?>">
                                </div>
                                <div class="field">
                                    <label class="label" for="sample_type_id">Sample type</label>
                                    <select class="select" id="sample_type_id" name="sample_type_id" onchange="this.form.submit()">
                                        <option value="all" <?= $sampleTypeFilter === 'all' ? 'selected' : '' ?>>All sample types</option>
                                        <?php foreach ($sampleTypes as $sampleType) : ?>
                                            <option value="<?= (int) $sampleType['id'] ?>" <?= ((string) $sampleTypeFilter === (string) $sampleType['id']) ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($sampleType['name']) ?><?= $sampleType['active'] ? '' : ' (inactive)' ?>
                                            </option>
                                        <?php endforeach ?>
                                    </select>
                                </div>
                                <div class="field">
                                    <label class="label" for="date">Date</label>
                                    <select class="select" id="date" name="date" onchange="this.form.submit()">
                                        <option value="all" <?= $dateFilter === 'all' ? 'selected' : '' ?>>Any date</option>
                                        <option value="today" <?= $dateFilter === 'today' ? 'selected' : '' ?>>Today</option>
                                        <option value="7" <?= $dateFilter === '7' ? 'selected' : '' ?>>Last 7 days</option>
                                        <option value="month" <?= $dateFilter === 'month' ? 'selected' : '' ?>>This month</option>
                                        <option value="older" <?= $dateFilter === 'older' ? 'selected' : '' ?>>Older</option>
                                    </select>
                                </div>
                                <input type="hidden" name="search" value="true">
                                <input type="hidden" name="per_page" value="<?= (int) $perPage ?>">
                            </form>

                            <div class="table-wrap">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th scope="col">Record</th>
                                            <th scope="col">Sample type</th>
                                            <th scope="col">Sampling point</th>
                                            <th scope="col">Measured</th>
                                            <th scope="col">Measured by</th>
                                            <th scope="col">Results</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!($measurementsCount > 0)) : ?>
                                            <tr>
                                                <td colspan="6">
                                                    <div class="table-error-div">
                                                        <p class="error-text"><?= $emptyMessage ?></p>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php else : ?>
                                            <?php foreach ($measurements as $row) : ?>
                                                <tr>
                                                    <td class="nowrap">
                                                        <a class="table-link mono" href="/measurements/edit?<?= (int) $row['id'] ?>"><?= htmlspecialchars($row['code']) ?></a>
                                                    </td>
                                                    <td>
                                                        <span class="cell-strong"><?= htmlspecialchars($row['sample_type_name']) ?></span>
                                                        <span class="cell-sub"><?= htmlspecialchars($row['sample_type_code']) ?></span>
                                                    </td>
                                                    <td><?= htmlspecialchars($row['sampling_point']) ?></td>
                                                    <td class="nowrap num"><?= date('d.m.Y H:i', strtotime($row['measured_at'])) ?></td>
                                                    <td class="nowrap"><?= htmlspecialchars(trim($row['measured_by_first_name'] . ' ' . ($row['measured_by_last_name'] ?? ''))) ?></td>
                                                    <td>
                                                        <span class="badge <?= $row['summary_badge'] ?>"><?= $row['summary_label'] ?></span>
                                                        <span class="cell-sub"><?= (int) $row['value_count'] ?> values</span>
                                                    </td>
                                                </tr>
                                            <?php endforeach ?>
                                        <?php endif ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="card-footer pagination">
                                <div class="pagination-meta">
                                    <span class="t-caption">Showing <span class="fw-semibold"><?= $measurementsCount ?></span> of <span class="fw-semibold"><?= $measurementsTotal ?></span> measurements</span>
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
                                <nav class="pagination-pages" aria-label="Measurements pagination">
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
                    <?php endif ?>

                </div>
            </main>
        </div>
    </div>

    <script>
        (function() {
            const form = document.getElementById('measurements-filter');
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
