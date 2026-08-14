<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/components/icons.php';

$user       = require_doctor();
$activePage = 'dashboard';
$pageTitle  = 'Dashboard';

$pdo      = db();
$stats    = dashboard_stats($pdo);
$recent   = recent_assessments($pdo);
$activity = today_activity($pdo);

$statCards = [
    ['label' => 'Total Patients',        'value' => $stats['total_patients'] ?? 0,        'icon' => 'patients',  'tone' => 'blue'],
    ['label' => "Today's Assessments",   'value' => $stats['today_assessments'] ?? 0,     'icon' => 'today',     'tone' => 'teal'],
    ['label' => 'Completed Assessments', 'value' => $stats['completed_assessments'] ?? 0, 'icon' => 'completed', 'tone' => 'indigo'],
    ['label' => 'Average Score',         'value' => $stats['average_score'] ?? '—',       'icon' => 'average',   'tone' => 'sky'],
    ['label' => 'Highest Score',         'value' => $stats['highest_score'] ?? '—',       'icon' => 'high',      'tone' => 'violet'],
    ['label' => 'Lowest Score',          'value' => $stats['lowest_score'] ?? '—',        'icon' => 'low',       'tone' => 'cyan'],
    ['label' => 'Moderate Cases',        'value' => $stats['moderate_cases'] ?? 0,        'icon' => 'moderate',  'tone' => 'orange'],
    ['label' => 'Severe Cases',          'value' => $stats['severe_cases'] ?? 0,          'icon' => 'severe',    'tone' => 'red'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard · BDI-13 Doctor Portal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="layout">
    <?php require __DIR__ . '/components/sidebar.php'; ?>

    <div class="layout__main">
        <?php require __DIR__ . '/components/topnav.php'; ?>

        <main class="content">
            <div class="content__header">
                <div>
                    <h2 class="content__title">Welcome back, <?= e($user['full_name']) ?></h2>
                    <p class="content__subtitle">Here is the clinical overview for <?= e(date('l, F j, Y')) ?>.</p>
                </div>
            </div>

            <!-- Statistics cards -->
            <section class="stats-grid" aria-label="Key statistics">
                <?php foreach ($statCards as $card): ?>
                    <article class="stat-card stat-card--<?= e($card['tone']) ?>">
                        <span class="stat-card__icon"><?= icon($card['icon'], 'stat-card__svg') ?></span>
                        <div class="stat-card__meta">
                            <span class="stat-card__value" data-count="<?= e((string) $card['value']) ?>"><?= e((string) $card['value']) ?></span>
                            <span class="stat-card__label"><?= e($card['label']) ?></span>
                        </div>
                    </article>
                <?php endforeach; ?>
            </section>

            <div class="content__columns">
                <!-- Recent assessments -->
                <section class="panel panel--wide" aria-label="Recent assessments">
                    <div class="panel__header">
                        <h3 class="panel__title"><?= icon('assessments', 'panel__icon') ?> Recent Assessments</h3>
                        <a class="panel__link" href="assessments.php">View all <?= icon('chevron', 'panel__chevron') ?></a>
                    </div>

                    <div class="table-wrap">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col">Patient</th>
                                    <th scope="col">MRN</th>
                                    <th scope="col">Age</th>
                                    <th scope="col">Gender</th>
                                    <th scope="col">Date</th>
                                    <th scope="col">Score</th>
                                    <th scope="col">Severity</th>
                                    <th scope="col">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!$recent): ?>
                                    <tr><td colspan="8" class="table__empty">No assessments recorded yet.</td></tr>
                                <?php endif; ?>
                                <?php foreach ($recent as $row): ?>
                                    <tr class="table__row" data-href="assessment.php?id=<?= (int) $row['id'] ?>" tabindex="0">
                                        <td>
                                            <span class="table__patient">
                                                <span class="table__avatar"><?= e(strtoupper(substr($row['first_name'], 0, 1) . substr($row['last_name'], 0, 1))) ?></span>
                                                <?= e($row['first_name'] . ' ' . $row['last_name']) ?>
                                            </span>
                                        </td>
                                        <td><?= e($row['medical_record_number']) ?></td>
                                        <td><?= (int) $row['age'] ?></td>
                                        <td class="table__cap"><?= e($row['gender']) ?></td>
                                        <td><?= e(format_date($row['taken_at'])) ?></td>
                                        <td><span class="table__score"><?= (int) $row['total_score'] ?></span></td>
                                        <td><?= $row['status'] === 'completed' ? severity_badge((int) $row['total_score']) : '<span class="badge badge--pending">Pending</span>' ?></td>
                                        <td class="table__cap"><?= e(str_replace('_', ' ', $row['status'])) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- Today's activity -->
                <section class="panel" aria-label="Today's activity">
                    <div class="panel__header">
                        <h3 class="panel__title"><?= icon('pulse', 'panel__icon') ?> Today's Activity</h3>
                    </div>

                    <?php if (!$activity): ?>
                        <p class="panel__empty">No activity recorded today.</p>
                    <?php endif; ?>

                    <ul class="timeline">
                        <?php foreach ($activity as $item): ?>
                            <li class="timeline__item">
                                <span class="timeline__dot timeline__dot--<?= e($item['status'] === 'completed' ? classify_severity((int) $item['total_score'])['key'] : 'pending') ?>"></span>
                                <div class="timeline__body">
                                    <p class="timeline__text">
                                        <strong><?= e($item['first_name'] . ' ' . $item['last_name']) ?></strong>
                                        <?= $item['status'] === 'completed'
                                            ? 'completed an assessment — score ' . (int) $item['total_score']
                                            : 'started an assessment' ?>
                                    </p>
                                    <time class="timeline__time"><?= e(format_time($item['taken_at'])) ?></time>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </section>
            </div>
        </main>
    </div>
</div>

<script src="assets/js/dashboard.js"></script>
</body>
</html>
