<?php
$types = [
    'success' => ['bi-check-circle-fill', 'Başarılı'],
    'error' => ['bi-x-circle-fill', 'Hata'],
    'warning' => ['bi-exclamation-triangle-fill', 'Uyarı'],
    'info' => ['bi-info-circle-fill', 'Bilgi'],
];
$messages = [];
foreach ($types as $key => $meta) {
    $text = flash($key);
    if ($text) {
        $messages[] = ['type' => $key, 'icon' => $meta[0], 'label' => $meta[1], 'text' => $text];
    }
}
?>
<?php if ($messages !== []): ?>
    <div class="flash-stack container-xxl mt-3" aria-live="polite">
        <?php foreach ($messages as $m): ?>
            <div class="alert alert-<?= e($m['type'] === 'error' ? 'danger' : $m['type']) ?> alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi <?= e($m['icon']) ?> me-2"></i>
                <strong><?= e($m['label']) ?>:</strong> <?= e($m['text']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Kapat"></button>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php $validationErrors = session()->errors(); ?>
<?php if ($validationErrors !== []): ?>
    <div class="container-xxl mt-3">
        <div class="alert alert-danger shadow-sm">
            <i class="bi bi-exclamation-octagon-fill me-2"></i>
            <strong>Lütfen aşağıdaki alanları kontrol edin:</strong>
            <ul class="mb-0 mt-2">
                <?php foreach ($validationErrors as $field => $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
<?php endif; ?>
