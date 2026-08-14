/**
 * Dashboard behaviour: sidebar toggle, clickable table rows,
 * animated stat counters.
 */
(function () {
    'use strict';

    /* Sidebar toggle (mobile) */
    var sidebar = document.getElementById('sidebar');
    var overlay = document.getElementById('sidebar-overlay');
    var toggle = document.getElementById('sidebar-toggle');

    function closeSidebar() {
        sidebar.classList.remove('sidebar--open');
        overlay.hidden = true;
    }

    if (sidebar && overlay && toggle) {
        toggle.addEventListener('click', function () {
            var open = sidebar.classList.toggle('sidebar--open');
            overlay.hidden = !open;
        });

        overlay.addEventListener('click', closeSidebar);

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeSidebar();
            }
        });
    }

    /* Clickable table rows */
    document.querySelectorAll('.table__row[data-href]').forEach(function (row) {
        row.addEventListener('click', function () {
            window.location.href = row.dataset.href;
        });

        row.addEventListener('keydown', function (event) {
            if (event.key === 'Enter') {
                window.location.href = row.dataset.href;
            }
        });
    });

    /* Animated counters on stat cards (integers only) */
    document.querySelectorAll('.stat-card__value[data-count]').forEach(function (el) {
        var target = el.dataset.count;

        if (!/^\d+$/.test(target)) {
            return;
        }

        var end = parseInt(target, 10);

        if (end === 0) {
            return;
        }

        var duration = 700;
        var start = null;

        function step(timestamp) {
            if (start === null) {
                start = timestamp;
            }

            var progress = Math.min((timestamp - start) / duration, 1);
            el.textContent = String(Math.round(end * progress));

            if (progress < 1) {
                window.requestAnimationFrame(step);
            }
        }

        window.requestAnimationFrame(step);
    });
})();
