<?php
/**
 * Shared alert renderer for authentication views.
 */
?>
<?php if (!empty($_SESSION['info'])): ?>
    <div class="auth-alert auth-alert--success" role="status">
        <p><?php echo e((string) $_SESSION['info']); ?></p>
    </div>
<?php endif; ?>

<?php if (!empty($demoOtp)): ?>
    <div class="auth-alert auth-alert--success" role="status">
        <p><?php echo e($otpLabel ?? 'Verification Code'); ?>: <strong><?php echo e((string) $demoOtp); ?></strong></p>
    </div>
<?php endif; ?>

<?php if (!empty($errors)): ?>
    <div class="auth-alert auth-alert--error" role="alert">
        <?php foreach ($errors as $errorMsg): ?>
            <p><?php echo e((string) $errorMsg); ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
