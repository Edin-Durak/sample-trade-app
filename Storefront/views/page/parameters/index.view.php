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
                                    <?php foreach ($parameters as $parameter) : ?>
                                        <option value="<?= htmlspecialchars($parameter['measurement_unit']) ?>"
                                            <?= $measurementUnitFilter == $parameter['measurement_unit'] ? 'selected' : '' ?>><?= htmlspecialchars($parameter['measurement_unit']) ?></option>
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

                        <div class="card-footer">
                            <span class="t-caption">Showing <span class="fw-semibold"><?= $parametersCount ?></span> of <span class="fw-semibold"><?= $parametersCount ?></span> parameters</span>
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