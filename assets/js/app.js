(function () {
    const toast = document.getElementById('toast');

    function showToast(message) {
        if (!toast) return;
        toast.textContent = message;
        toast.hidden = false;
        setTimeout(() => { toast.hidden = true; }, 2600);
    }

    document.querySelectorAll('[data-toast]').forEach((item) => {
        item.addEventListener('click', (event) => {
            event.preventDefault();
            showToast(item.dataset.toast);
        });
    });

    const themeToggle = document.querySelector('[data-theme-toggle]');
    if (themeToggle) {
        themeToggle.addEventListener('click', () => {
            const html = document.documentElement;
            const next = html.dataset.theme === 'dark' ? 'light' : 'dark';
            html.dataset.theme = next;
            document.cookie = `theme=${next}; path=/; max-age=31536000`;
            showToast(next === 'dark' ? 'Темная тема включена' : 'Светлая тема включена');
        });
    }

    const sidebarToggle = document.querySelector('[data-sidebar-toggle]');
    const sidebar = document.getElementById('sidebar');
    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', () => sidebar.classList.toggle('open'));
    }

    document.querySelectorAll('[data-tab-button]').forEach((button) => {
        button.addEventListener('click', () => {
            document.querySelectorAll('[data-tab-button]').forEach((item) => item.classList.remove('active'));
            document.querySelectorAll('[data-tab]').forEach((item) => item.classList.add('hidden'));
            button.classList.add('active');
            document.querySelector(`[data-tab="${button.dataset.tabButton}"]`)?.classList.remove('hidden');
        });
    });

    const testForm = document.querySelector('[data-test-timer]');
    const timer = document.querySelector('[data-timer]');
    if (testForm && timer) {
        let seconds = Number(testForm.dataset.testTimer || 0) * 60;
        const tick = setInterval(() => {
            seconds -= 1;
            const minutes = Math.max(0, Math.floor(seconds / 60));
            const rest = Math.max(0, seconds % 60);
            timer.textContent = `${minutes}:${String(rest).padStart(2, '0')}`;
            if (seconds <= 0) {
                clearInterval(tick);
                showToast('Время вышло, тест отправлен автоматически.');
                testForm.submit();
            }
        }, 1000);
    }

    function drawChart(canvas, type, rows) {
        if (!canvas || !rows || !rows.length) return;
        const ctx = canvas.getContext('2d');
        const ratio = window.devicePixelRatio || 1;
        const width = canvas.clientWidth;
        const height = canvas.clientHeight;
        canvas.width = width * ratio;
        canvas.height = height * ratio;
        ctx.scale(ratio, ratio);
        ctx.clearRect(0, 0, width, height);
        ctx.lineWidth = 2;
        ctx.font = '12px Arial';
        const purple = '#7451e8';
        const colors = ['#7451e8', '#9b7cff', '#5434c7', '#b9a7ff', '#6d5a86'];

        if (type === 'pie') {
            const total = rows.reduce((sum, row) => sum + Number(row.value), 0) || 1;
            let start = -Math.PI / 2;
            rows.forEach((row, index) => {
                const slice = Number(row.value) / total * Math.PI * 2;
                ctx.beginPath();
                ctx.moveTo(width / 2, height / 2);
                ctx.arc(width / 2, height / 2, Math.min(width, height) / 3, start, start + slice);
                ctx.fillStyle = colors[index % colors.length];
                ctx.fill();
                start += slice;
                ctx.fillText(row.label, 14, 20 + index * 20);
            });
            return;
        }

        const values = rows.map((row) => Number(row.value));
        const max = Math.max(...values, 100);
        const pad = 28;

        if (type === 'bar') {
            const barWidth = (width - pad * 2) / rows.length - 10;
            rows.forEach((row, index) => {
                const barHeight = Number(row.value) / max * (height - pad * 2);
                const x = pad + index * (barWidth + 10);
                const y = height - pad - barHeight;
                ctx.fillStyle = colors[index % colors.length];
                ctx.fillRect(x, y, barWidth, barHeight);
                ctx.fillStyle = '#747080';
                ctx.fillText(String(row.value), x, y - 6);
            });
            return;
        }

        ctx.strokeStyle = purple;
        ctx.beginPath();
        rows.forEach((row, index) => {
            const x = pad + index * ((width - pad * 2) / Math.max(rows.length - 1, 1));
            const y = height - pad - Number(row.value) / max * (height - pad * 2);
            if (index === 0) ctx.moveTo(x, y);
            else ctx.lineTo(x, y);
            ctx.fillStyle = purple;
            ctx.fillRect(x - 3, y - 3, 6, 6);
        });
        ctx.stroke();
    }

    document.querySelectorAll('[data-chart]').forEach((canvas) => {
        const type = canvas.dataset.chart;
        drawChart(canvas, type, window.REACTOR_CHARTS ? window.REACTOR_CHARTS[type] : []);
    });
})();
