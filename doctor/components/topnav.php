<?php
declare(strict_types=1);

/**
 * Top navigation bar. Expects $user (array) and optionally $pageTitle.
 */
?>
<header class="topnav">
    <div class="topnav__left">
        <button type="button" class="topnav__menu-btn" id="sidebar-toggle" aria-label="Toggle sidebar">
            <?= icon('menu', 'topnav__menu-icon') ?>
        </button>
        <h1 class="topnav__title"><?= e($pageTitle ?? 'Dashboard') ?></h1>
    </div>

    <div class="topnav__right">
        <form class="topnav__search" action="patients.php" method="get" role="search">
            <?= icon('search', 'topnav__search-icon') ?>
            <input type="search" name="q" class="topnav__search-input"
                   placeholder="Search patients, MRN…" aria-label="Search patients">
        </form>

        <button type="button" class="topnav__icon-btn" aria-label="Notifications">
            <?= icon('bell', 'topnav__bell') ?>
            <span class="topnav__badge" aria-hidden="true"></span>
        </button>

        <div class="topnav__user">
            <span class="topnav__avatar"><?= icon('user', 'topnav__avatar-icon') ?></span>
            <div class="topnav__user-meta">
                <span class="topnav__user-name"><?= e($user['full_name'] ?? 'Doctor') ?></span>
                <span class="topnav__user-role">Doctor</span>
            </div>
        </div>
    </div>
</header>
