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
                                <span aria-current="page"><?= htmlspecialchars($name) ?></span>
                            </div>
                        </nav>

                        <div class="page-header">
                            <div class="page-heading">
                                <h1 class="page-title">Edit <?= htmlspecialchars($name) ?></h1>
                                <p class="page-subtitle">Update the sample type definition. Parameter limits are edited on Configure parameters.</p>
                            </div>
                            <div class="page-actions">
                                <a class="btn btn-secondary" href="/sample-types/config?<?= $id ?>">Configure parameters</a>
                            </div>
                        </div>
                    </div>

                    <div class="layers" aria-label="Configuration steps">
                        <div class="layer is-current">
                            <span class="layer-num">1</span>
                            <div>
                                <div class="layer-title">Define the sample type</div>
                                <div class="layer-text">Name, code and sampling point.</div>
                            </div>
                        </div>
                        <div class="layer">
                            <span class="layer-num">2</span>
                            <div>
                                <div class="layer-title">Configure parameters</div>
                                <div class="layer-text">Choose parameters and set limits for this type.</div>
                            </div>
                        </div>
                        <div class="layer">
                            <span class="layer-num">3</span>
                            <div>
                                <div class="layer-title">Use it</div>
                                <div class="layer-text">Technicians can then record samples of this type.</div>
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

                    <form class="card" method="post" action="" novalidate style="max-width: 820px">
                        <div class="card-header">
                            <h2 class="card-title">Sample type</h2>
                            <span class="t-caption"><span class="req">*</span> Required field</span>
                        </div>

                        <div class="card-body">
                            <div class="form-grid">
                                <div class="field">
                                    <label class="label" for="name">Sample type name<span class="req" aria-hidden="true">*</span></label>
                                    <input class="input" id="name" name="name" type="text" value="<?= htmlspecialchars($name) ?>">
                                    <?php if (isset($errors['nameErrorMessage'])) : ?>
                                        <p class="alert danger">
                                            <?= $errors['nameErrorMessage']; ?>
                                        </p>
                                    <?php endif ?>
                                </div>

                                <div class="field">
                                    <label class="label" for="short_code">Unique short code<span class="req" aria-hidden="true">*</span></label>
                                    <input class="input mono" id="short_code" name="short_code" type="text" maxlength="8" value="<?= htmlspecialchars($shortCode) ?>">
                                    <?php if (isset($errors['shortCodeErrorMessage'])) : ?>
                                        <p class="alert danger">
                                            <?= $errors['shortCodeErrorMessage']; ?>
                                        </p>
                                    <?php endif ?>
                                    <span class="help">2–8 capital letters or digits, unique across sample types.</span>
                                </div>

                                <div class="field span-2">
                                    <label class="label" for="sampling_point">Process location or sampling point<span class="req" aria-hidden="true">*</span></label>
                                    <input class="input" id="sampling_point" name="sampling_point" type="text" value="<?= htmlspecialchars($shortCode) ?>">
                                    <?php if (isset($errors['samplingPointErrorMessage'])) : ?>
                                        <p class="alert danger">
                                            <?= $errors['samplingPointErrorMessage']; ?>
                                        </p>
                                    <?php endif ?>
                                    <span class="help">Pre-filled on new samples of this type; technicians can adjust it per sample.</span>
                                </div>

                                <div class="field span-2">
                                    <label class="label" for="description">Description<span class="req" aria-hidden="true">*</span></label>
                                    <textarea class="textarea" id="description" name="description" rows="3"><?= htmlspecialchars($description) ?></textarea>
                                </div>

                                <div class="field span-2">
                                    <span class="label">Status</span>
                                    <label class="switch">
                                        <input type="checkbox" name="active" value="<?= $active ?>"
                                            <?= $active ? 'checked' : '' ?>>
                                        <span>Active — available for new samples</span>
                                    </label>
                                    <span class="help">Inactive types are not offered for new samples. Samples already recorded stay accessible.</span>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer">
                            <div class="row row-end">
                                <a class="btn btn-secondary" href="/sample-types">Cancel</a>
                                <input type="hidden" name="edit_sample_type" value="true">
                                <input type="hidden" name="id" value="<?= $id ?>">
                                <button class="btn btn-primary" type="submit">Save changes</button>
                            </div>
                        </div>
                    </form>

                </div>
            </main>
        </div>
    </div>
</body>

</html>