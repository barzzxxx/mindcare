// ============================================
// MindCare - script.js
// ============================================

document.addEventListener('DOMContentLoaded', function () {

    // ── GEJALA CHECKBOX + CF SLIDER ──────────────────────────────
    const gejalaItems = document.querySelectorAll('.gejala-item');

    gejalaItems.forEach(item => {
        const checkbox = item.querySelector('input[type="checkbox"]');
        const sliderWrapper = item.querySelector('.cf-slider-wrapper');
        const slider = item.querySelector('.cf-slider');
        const valueDisplay = item.querySelector('.cf-value-display');

        if (!checkbox) return;

        // Init state
        updateItemState(item, checkbox, sliderWrapper);

        // Toggle on item click (not slider)
        item.addEventListener('click', function (e) {
            if (e.target === slider || e.target === valueDisplay) return;
            if (e.target.tagName === 'INPUT' && e.target.type === 'checkbox') {
                setTimeout(() => updateItemState(item, checkbox, sliderWrapper), 0);
                return;
            }
            checkbox.checked = !checkbox.checked;
            updateItemState(item, checkbox, sliderWrapper);
        });

        // Slider value update
        if (slider && valueDisplay) {
            slider.addEventListener('input', function () {
                valueDisplay.textContent = parseFloat(this.value).toFixed(1);
                updateSliderColor(slider);
            });
        }
    });

    function updateItemState(item, checkbox, sliderWrapper) {
        if (checkbox.checked) {
            item.classList.add('selected');
            if (sliderWrapper) sliderWrapper.style.display = 'block';
        } else {
            item.classList.remove('selected');
            if (sliderWrapper) sliderWrapper.style.display = 'none';
        }
    }

    function updateSliderColor(slider) {
        const val = parseFloat(slider.value);
        let color;
        if (val >= 0.8) color = '#ef4444';
        else if (val >= 0.6) color = '#f59e0b';
        else if (val >= 0.4) color = '#6366f1';
        else color = '#94a3b8';
        const pct = (val / 1.0) * 100;
        slider.style.background = `linear-gradient(to right, ${color} ${pct}%, #e2e8f0 ${pct}%)`;
    }

    // Init all sliders
    document.querySelectorAll('.cf-slider').forEach(updateSliderColor);

    // ── CF SLIDER LABELS ─────────────────────────────────────────
    document.querySelectorAll('.cf-slider').forEach(slider => {
        slider.addEventListener('input', function () {
            const labelMap = {
                0.2: 'Sedikit yakin',
                0.4: 'Cukup yakin',
                0.6: 'Yakin',
                0.8: 'Sangat yakin',
                1.0: 'Pasti'
            };
            const label = slider.closest('.cf-slider-wrapper')?.querySelector('.cf-label-text');
            if (label) {
                const val = parseFloat(slider.value);
                const closest = Object.keys(labelMap).reduce((a, b) => 
                    Math.abs(b - val) < Math.abs(a - val) ? b : a
                );
                label.textContent = labelMap[closest];
            }
        });
    });

    // ── VALIDATION: Form konsultasi ──────────────────────────────
    const konsultasiForm = document.getElementById('konsultasiForm');
    if (konsultasiForm) {
        konsultasiForm.addEventListener('submit', function (e) {
            const checked = document.querySelectorAll('.gejala-item input[type="checkbox"]:checked');
            if (checked.length === 0) {
                e.preventDefault();
                showAlert('Pilih minimal 1 gejala yang Anda rasakan!', 'warning');
                return;
            }
        });
    }

    // ── ANIMATED PROGRESS BARS ───────────────────────────────────
    const progressBars = document.querySelectorAll('.cf-progress-bar[data-width]');
    progressBars.forEach(bar => {
        const targetWidth = bar.getAttribute('data-width');
        setTimeout(() => { bar.style.width = targetWidth + '%'; }, 300);
    });

    // ── CONFIRM DELETE ───────────────────────────────────────────
    document.querySelectorAll('[data-confirm]').forEach(btn => {
        btn.addEventListener('click', function (e) {
            const msg = this.getAttribute('data-confirm') || 'Yakin ingin menghapus data ini?';
            if (!confirm(msg)) e.preventDefault();
        });
    });

    // ── TABLE SEARCH ─────────────────────────────────────────────
    const tableSearch = document.getElementById('tableSearch');
    if (tableSearch) {
        tableSearch.addEventListener('input', function () {
            const q = this.value.toLowerCase();
            document.querySelectorAll('tbody tr').forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
            });
        });
    }

    // ── COUNTER ANIMATION ────────────────────────────────────────
    document.querySelectorAll('[data-count]').forEach(el => {
        const target = parseInt(el.getAttribute('data-count'));
        let current = 0;
        const step = Math.ceil(target / 30);
        const timer = setInterval(() => {
            current = Math.min(current + step, target);
            el.textContent = current;
            if (current >= target) clearInterval(timer);
        }, 50);
    });

    // ── FLASH AUTO DISMISS ───────────────────────────────────────
    setTimeout(() => {
        document.querySelectorAll('.alert-dismissible').forEach(a => {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(a);
            if (bsAlert) bsAlert.close();
        });
    }, 5000);

    // ── PRINT ────────────────────────────────────────────────────
    const printBtn = document.getElementById('printBtn');
    if (printBtn) printBtn.addEventListener('click', () => window.print());

    // ── HELPER ──────────────────────────────────────────────────
    function showAlert(msg, type = 'info') {
        const div = document.createElement('div');
        div.className = `alert alert-${type} alert-dismissible fade show`;
        div.innerHTML = `${msg}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>`;
        const container = document.querySelector('.container');
        if (container) container.prepend(div);
        setTimeout(() => div.remove(), 4000);
    }
});
