<?php
declare(strict_types=1);

/**
 * Sidebar navigation. Expects $activePage (string) to be defined by the page.
 */

$navItems = [
    ['key' => 'dashboard',    'label' => 'Dashboard',    'href' => 'dashboard.php',    'icon' => 'dashboard'],
    ['key' => 'patients',     'label' => 'Patients',     'href' => 'patients.php',     'icon' => 'patients'],
    ['key' => 'assessments',  'label' => 'Assessments',  'href' => 'assessments.php',  'icon' => 'assessments'],
    ['key' => 'appointments', 'label' => 'Appointments', 'href' => 'appointments.php', 'icon' => 'appointments'],
    ['key' => 'reports',      'label' => 'Reports',      'href' => 'reports.php',      'icon' => 'reports'],
    ['key' => 'settings',     'label' => 'Settings',     'href' => 'settings.php',     'icon' => 'settings'],
];
?>
<aside class="sidebar" id="sidebar">
    <div class="sidebar__brand">
        <span class="sidebar__logo"><?= icon('cross', 'sidebar__logo-icon') ?></span>
        <div class="sidebar__brand-text">
            <span class="sidebar__title">MediCare</span>
            <span class="sidebar__subtitle">BDI-13 Clinic</span>
        </div>
    </div>

    <nav class="sidebar__nav" aria-label="Main navigation">
        <span class="sidebar__section">Main Menu</span>
        <ul class="sidebar__list">
            <?php foreach ($navItems as $item): ?>
                <li>
                    <a href="<?= e($item['href']) ?>"
                       class="sidebar__link<?= ($activePage ?? '') === $item['key'] ? ' sidebar__link--active' : '' ?>">
                        <?= icon($item['icon'], 'sidebar__icon') ?>
                        <span><?= e($item['label']) ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>

    <div class="sidebar__footer">
        <a href="logout.php" class="sidebar__link sidebar__link--logout">
            <?= icon('logout', 'sidebar__icon') ?>
            <span>Logout</span>
        </a>
    </div>
</aside>
<div class="sidebar-overlay" id="sidebar-overlay" hidden></div>
