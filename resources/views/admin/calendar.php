<?php

declare(strict_types=1);

/** @var DateTimeImmutable $month */
/** @var array<int, array<int, ?DateTimeImmutable>> $weeks */
/** @var array<string, array<int, array<string, mixed>>> $byDate */
/** @var string $prevMonth */
/** @var string $nextMonth */
/** @var int $total */

$aylar = [1 => 'Ocak', 2 => 'Şubat', 3 => 'Mart', 4 => 'Nisan', 5 => 'Mayıs', 6 => 'Haziran',
          7 => 'Temmuz', 8 => 'Ağustos', 9 => 'Eylül', 10 => 'Ekim', 11 => 'Kasım', 12 => 'Aralık'];
$gunler = ['Pzt', 'Sal', 'Çar', 'Per', 'Cum', 'Cmt', 'Paz'];
$bugun = date('Y-m-d');
$ayEtiket = $aylar[(int) $month->format('n')] . ' ' . $month->format('Y');
?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <h1 class="h2 fw-bold mb-1">Randevu Takvimi</h1>
        <p class="text-secondary mb-0">Aylık randevu dağılımını görüntüleyin. Bu ay toplam <strong><?= (int) $total ?></strong> randevu var.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a class="btn btn-sm btn-outline-secondary" href="<?= e(url('/admin/takvim?ay=' . $prevMonth)) ?>" aria-label="Önceki ay"><i class="bi bi-chevron-left"></i></a>
        <strong class="px-2"><?= e($ayEtiket) ?></strong>
        <a class="btn btn-sm btn-outline-secondary" href="<?= e(url('/admin/takvim?ay=' . $nextMonth)) ?>" aria-label="Sonraki ay"><i class="bi bi-chevron-right"></i></a>
        <a class="btn btn-sm btn-soft ms-2" href="<?= e(url('/admin/takvim')) ?>"><i class="bi bi-calendar-day me-1"></i>Bu ay</a>
    </div>
</div>

<div class="card-sa p-3 p-md-4">
    <div class="calendar-grid">
        <?php foreach ($gunler as $gun): ?>
            <div class="calendar-weekday"><?= e($gun) ?></div>
        <?php endforeach; ?>

        <?php foreach ($weeks as $week): ?>
            <?php foreach ($week as $cell): ?>
                <?php if ($cell === null): ?>
                    <div class="calendar-cell is-empty"></div>
                    <?php continue; ?>
                <?php endif; ?>
                <?php
                    $key = $cell->format('Y-m-d');
                    $events = $byDate[$key] ?? [];
                ?>
                <div class="calendar-cell <?= $key === $bugun ? 'is-today' : '' ?>">
                    <span class="calendar-day"><?= (int) $cell->format('j') ?></span>
                    <?php foreach (array_slice($events, 0, 3) as $event): ?>
                        <a class="calendar-event" href="<?= e(url('/admin/randevular/' . $event['id'])) ?>" title="<?= e($event['appointment_code'] . ' - ' . $event['user_name']) ?>">
                            <span class="calendar-event-time"><?= e(substr((string) $event['start_time'], 0, 5)) ?></span>
                            <?= e(str_limit((string) $event['user_name'], 14)) ?>
                        </a>
                    <?php endforeach; ?>
                    <?php if (count($events) > 3): ?>
                        <span class="calendar-more">+<?= count($events) - 3 ?> randevu daha</span>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endforeach; ?>
    </div>
</div>
