(function () {
    function enableTablePan(el) {
        if (!el || el.dataset.tablePan === '1') {
            return;
        }
        el.dataset.tablePan = '1';
        el.classList.add('table-pan');

        var dragging = false;
        var startX = 0;
        var startLeft = 0;

        el.addEventListener('wheel', function (e) {
            if (el.scrollWidth <= el.clientWidth + 1) {
                return;
            }
            var dx = e.deltaX;
            var dy = e.deltaY;
            if (e.shiftKey || Math.abs(dy) >= Math.abs(dx)) {
                el.scrollLeft += (e.shiftKey || Math.abs(dy) >= Math.abs(dx)) ? dy : dx;
                e.preventDefault();
            } else if (dx) {
                el.scrollLeft += dx;
            }
        }, { passive: false });

        el.addEventListener('mousedown', function (e) {
            if (e.button !== 0) {
                return;
            }
            if (e.target.closest('a, button, input, select, textarea, label, form')) {
                return;
            }
            dragging = true;
            startX = e.pageX;
            startLeft = el.scrollLeft;
            el.classList.add('is-dragging');
        });

        window.addEventListener('mousemove', function (e) {
            if (!dragging) {
                return;
            }
            el.scrollLeft = startLeft - (e.pageX - startX);
        });

        window.addEventListener('mouseup', function () {
            dragging = false;
            el.classList.remove('is-dragging');
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.table-container').forEach(enableTablePan);
    });
})();
