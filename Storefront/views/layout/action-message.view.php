<?php if (isset($_SESSION['actionMessage']) && $_SESSION['actionMessage'] != '') : ?>
    <div class="alert alert-success w-md-50" role="status">
        <div class="alert-body">
            <span><?= htmlspecialchars($_SESSION['actionMessage']) ?></span>
        </div>
        <button
            class="icon-btn alert-dismiss"
            type="button"
            aria-label="Dismiss message"
            onclick="this.closest('.alert').style.display = 'none'">×</button>
    </div>
    <?php unset($_SESSION['actionMessage']); ?>
<?php endif ?>
