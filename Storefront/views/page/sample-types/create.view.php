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
                                <span aria-current="page">Create sample type</span>
                            </div>
                        </nav>

                        <div class="page-header">
                            <div class="page-heading">
                                <h1 class="page-title">Create sample type</h1>
                                <p class="page-subtitle">Define where the sample is taken. You will choose its parameters on the next screen.</p>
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
                                <div class="layer-text">Next step: choose parameters and set limits for this type.</div>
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

                    <form class="card" method="post" action="" novalidate style="max-width: 820px">
                        <div class="card-header">
                            <h2 class="card-title">Sample type</h2>
                            <span class="t-caption"><span class="req">*</span> Required field</span>
                        </div>

                        <div class="card-body">
                            <div class="form-grid">
                                <div class="field">
                                    <label class="label" for="name">Sample type name<span class="req" aria-hidden="true">*</span></label>
                                    <input class="input" id="name" name="name" type="text" placeholder="e.g. Boiler Feed Water"
                                        <?php if ($name) : ?>
                                        value="<?= htmlspecialchars($name) ?>"
                                        <?php else : ?>
                                        value=""
                                        <?php endif ?>>
                                    <?php if (isset($errors['nameErrorMessage'])) : ?>
                                        <p class="alert danger">
                                            <?= $errors['nameErrorMessage']; ?>
                                        </p>
                                    <?php endif ?>
                                </div>

                                <div class="field">
                                    <label class="label" for="short_code">Unique short code<span class="req" aria-hidden="true">*</span></label>
                                    <input class="input mono" id="short_code" name="short_code" type="text" maxlength="8" placeholder="e.g. BFW"
                                        <?php if ($shortCode) : ?>
                                        value="<?= htmlspecialchars($shortCode) ?>"
                                        <?php else : ?>
                                        value=""
                                        <?php endif ?>>
                                    <span class="help">2–8 capital letters or digits, unique across sample types.</span>

                                    <?php if (isset($errors['shortCodeErrorMessage'])) : ?>
                                        <p class="alert danger">
                                            <?= $errors['shortCodeErrorMessage']; ?>
                                        </p>
                                    <?php endif ?>
                                </div>

                                <div class="field span-2">
                                    <label class="label" for="sampling_point">Process location or sampling point<span class="req" aria-hidden="true">*</span></label>
                                    <input class="input" id="sampling_point" name="sampling_point" type="text" placeholder="e.g. SP-09 · Feedwater pump discharge"
                                        <?php if ($samplingPoint) : ?>
                                        value="<?= htmlspecialchars($samplingPoint) ?>"
                                        <?php else : ?>
                                        value=""
                                        <?php endif ?>>
                                    <span class="help">Pre-filled on new samples of this type; technicians can adjust it per sample.</span>
                                    <?php if (isset($errors['samplingPointErrorMessage'])) : ?>
                                        <p class="alert danger">
                                            <?= $errors['samplingPointErrorMessage']; ?>
                                        </p>
                                    <?php endif ?>
                                </div>

                                <div class="field span-2">
                                    <label class="label" for="description">Description</label>
                                    <textarea class="textarea" id="description" name="description" rows="3" placeholder="Which stage of the process this sample represents"><?= htmlspecialchars($description ?? '') ?></textarea>

                                </div>

                                <div class="field span-2">
                                    <span class="label">Status</span>
                                    <label class="switch">
                                        <input type="hidden" name="active" value="0">
                                        <input type="checkbox" name="active" value="1" checked>
                                        <span>Active — available for new samples</span>
                                    </label>
                                    <span class="help">Inactive types are not offered for new samples. Samples already recorded stay accessible.</span>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer">
                            <div class="row row-end">
                                <a class="btn btn-secondary" href="/sample-types">Cancel</a>
                                <input type="hidden" name="create_sample_type" value="true">
                                <button class="btn btn-primary" type="submit">Create and configure parameters</button>
                            </div>
                        </div>
                    </form>

                </div>
            </main>
        </div>
    </div>
</body>

</html>