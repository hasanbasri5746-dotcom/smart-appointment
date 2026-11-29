/* ================================================================
   AKILLI RANDEVU - FRONTEND ETKİLEŞİMLERİ
   ================================================================ */
(function () {
    'use strict';

    var root = document.documentElement;

    function applyThemeIcon() {
        var dark = root.getAttribute('data-bs-theme') === 'dark';
        document.querySelectorAll('#themeToggle i, .auth-theme i').forEach(function (icon) {
            icon.className = dark ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill';
        });
    }
    applyThemeIcon();

    // Üst menüde bulunulan sayfayı vurgula
    var currentPath = window.location.pathname.replace(/\/$/, '') || '/';
    document.querySelectorAll('.glass-nav .nav-link').forEach(function (link) {
        if (link.hash) return;
        var linkPath = new URL(link.href, window.location.origin).pathname.replace(/\/$/, '') || '/';
        if (linkPath === currentPath || (linkPath !== '/' && currentPath.indexOf(linkPath) === 0)) {
            link.classList.add('active');
        }
    });

    document.getElementById('themeToggle')?.addEventListener('click', function () {
        var next = root.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
        root.setAttribute('data-bs-theme', next);
        try { localStorage.setItem('sa-theme', next); } catch (e) { /* gizli mod */ }
        applyThemeIcon();
        document.querySelectorAll('canvas').forEach(function (c) {
            var chart = window.Chart && Chart.getChart(c);
            if (chart) {
                var styles = getComputedStyle(root);
                var grid = styles.getPropertyValue('--chart-grid').trim();
                var text = styles.getPropertyValue('--chart-text').trim();
                if (chart.options.scales.y) {
                    chart.options.scales.y.grid.color = grid;
                    chart.options.scales.y.ticks.color = text;
                }
                if (chart.options.scales.x) chart.options.scales.x.ticks.color = text;
                chart.update();
            }
        });
    });

    document.getElementById('sidebarToggle')?.addEventListener('click', function () {
        document.getElementById('adminSidebar')?.classList.toggle('open');
    });

    // Onay isteyen formlar
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!window.confirm(form.getAttribute('data-confirm'))) {
                event.preventDefault();
            }
        });
    });

    // Otomatik gönderilen filtre selectleri
    document.querySelectorAll('select[data-auto-submit]').forEach(function (select) {
        select.addEventListener('change', function () { select.form?.submit(); });
    });

    // Tooltip'ler
    if (window.bootstrap && bootstrap.Tooltip) {
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (el) {
            new bootstrap.Tooltip(el);
        });
    }

    // Bildirimleri bir süre sonra yumuşakça kapat
    setTimeout(function () {
        document.querySelectorAll('.alert-dismissible').forEach(function (el) {
            var instance = window.bootstrap ? bootstrap.Alert.getInstance(el) : null;
            if (instance) instance.close();
            else el.remove();
        });
    }, 8000);

    // -------------------- RANDEVU SIHIRBAZI --------------------
    var wizard = document.querySelector('[data-slot-wizard]');
    if (!wizard) return;

    var category = wizard.querySelector('[data-role="category"]');
    var service = wizard.querySelector('[data-role="service"]');
    var staff = wizard.querySelector('[data-role="staff"]');
    var date = wizard.querySelector('[data-role="date"]');
    var slotGrid = wizard.querySelector('[data-role="slots"]');
    var slotMessage = wizard.querySelector('[data-role="slot-message"]');
    var startInput = wizard.querySelector('[data-role="start-input"]');
    var hiddenService = wizard.querySelector('[data-role="service-input"]');
    var hiddenStaff = wizard.querySelector('[data-role="staff-input"]');
    var hiddenDate = wizard.querySelector('[data-role="date-input"]');
    var urls = {
        services: wizard.dataset.servicesUrl,
        staff: wizard.dataset.staffUrl,
        slots: wizard.dataset.slotsUrl
    };

    function fillSelect(select, items, placeholder, valueField, labelField) {
        if (!select) return;
        select.innerHTML = '';
        var first = document.createElement('option');
        first.value = '';
        first.textContent = placeholder;
        select.appendChild(first);
        items.forEach(function (item) {
            var option = document.createElement('option');
            option.value = item[valueField];
            option.textContent = item[labelField];
            select.appendChild(option);
        });
    }

    function getJson(url, params) {
        var target = new URL(url, window.location.origin);
        Object.keys(params).forEach(function (key) {
            if (params[key]) target.searchParams.set(key, params[key]);
        });
        return fetch(target.toString(), {
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
            credentials: 'same-origin'
        }).then(function (response) {
            if (!response.ok) throw new Error('İstek başarısız: ' + response.status);
            return response.json();
        });
    }

    function updateSummary() {
        var map = {
            service: service ? service.options[service.selectedIndex]?.textContent || '-' : (wizard.dataset.serviceName || '-'),
            staff: staff ? staff.options[staff.selectedIndex]?.textContent || '-' : (wizard.dataset.staffName || '-'),
            date: date ? date.value : '-',
            time: startInput && startInput.value ? startInput.value.substring(0, 5) : '-'
        };
        Object.keys(map).forEach(function (key) {
            var element = wizard.querySelector('[data-summary="' + key + '"]');
            if (element) element.textContent = map[key];
        });

        if (hiddenService && service) hiddenService.value = service.value;
        if (hiddenStaff && staff) hiddenStaff.value = staff.value;
        if (hiddenDate && date) hiddenDate.value = date.value;

        var confirmBtn = wizard.querySelector('[data-role="confirm"]');
        if (confirmBtn) {
            confirmBtn.disabled = !(service && service.value && staff && staff.value && date && date.value && startInput && startInput.value);
            // Düzenleme modunda service/staff gizli olabilir.
            if (!service && !staff && date && date.value && startInput && startInput.value) confirmBtn.disabled = false;
        }
    }

    function setMessage(text, type) {
        if (!slotMessage) return;
        slotMessage.textContent = text || '';
        slotMessage.className = 'small ' + (type === 'error' ? 'text-danger' : 'text-muted-sa');
    }

    function renderSlots(slots) {
        if (!slotGrid) return;
        slotGrid.innerHTML = '';
        if (startInput) startInput.value = '';
        if (!slots.length) {
            setMessage('Bu tarih için uygun saat bulunamadı.', 'error');
            updateSummary();
            return;
        }
        setMessage('Müsait saatleri seçin. Üstü çizili saatler doludur.');
        slots.forEach(function (slot) {
            var button = document.createElement('button');
            button.type = 'button';
            button.className = 'slot-btn';
            button.disabled = !slot.available;
            button.dataset.time = slot.start_time.substring(0, 5);
            button.innerHTML = '<i class="bi bi-clock me-1"></i>' + slot.start_time.substring(0, 5) +
                '<small>' + (slot.staff_name ? slot.staff_name.split(' ')[0] + ' · ' : '') +
                slot.end_time.substring(0, 5) + '</small>';
            button.addEventListener('click', function () {
                slotGrid.querySelectorAll('.slot-btn').forEach(function (b) { b.classList.remove('selected'); });
                button.classList.add('selected');
                if (startInput) startInput.value = slot.start_time;
                if (staff && slot.staff_id && !staff.value) staff.value = slot.staff_id;
                updateSummary();
            });
            slotGrid.appendChild(button);
        });
        updateSummary();
    }

    function loadSlots() {
        if (!date || !date.value || !urls.slots) return;
        var serviceId = service ? service.value : (wizard.dataset.serviceId || '');
        var staffId = staff ? staff.value : (wizard.dataset.staffId || '');
        if (!serviceId) return;
        setMessage('Müsait saatler kontrol ediliyor…');
        getJson(urls.slots, { service_id: serviceId, staff_id: staffId, date: date.value })
            .then(function (result) { renderSlots(result.data || []); })
            .catch(function () { setMessage('Saatler yüklenemedi. Lütfen tekrar deneyin.', 'error'); });
    }

    if (category && service && urls.services) {
        category.addEventListener('change', function () {
            startInput && (startInput.value = '');
            if (staff) fillSelect(staff, [], 'Önce hizmet seçin', 'id', 'full_name');
            if (!category.value) { fillSelect(service, [], 'Önce kategori seçin', 'id', 'name'); return; }
            getJson(urls.services, { category_id: category.value })
                .then(function (result) { fillSelect(service, result.data || [], 'Hizmet seçin', 'id', 'name'); updateSummary(); })
                .catch(function () { setMessage('Hizmetler yüklenemedi.', 'error'); });
        });
    }

    if (service && staff && urls.staff) {
        service.addEventListener('change', function () {
            startInput && (startInput.value = '');
            if (!service.value) { fillSelect(staff, [], 'Önce hizmet seçin', 'id', 'full_name'); return; }
            getJson(urls.staff, { service_id: service.value })
                .then(function (result) {
                    fillSelect(staff, result.data || [], 'Personel seçin', 'id', 'full_name');
                    updateSummary();
                })
                .catch(function () { setMessage('Personeller yüklenemedi.', 'error'); });
        });
    }

    staff?.addEventListener('change', function () { startInput && (startInput.value = ''); loadSlots(); updateSummary(); });
    date?.addEventListener('change', function () { startInput && (startInput.value = ''); loadSlots(); updateSummary(); });

    // Adım geçişleri
    var steps = wizard.querySelectorAll('.wizard-step');
    function goTo(step) {
        steps.forEach(function (el) { el.classList.toggle('active', el.dataset.step === String(step)); });
        var indicators = wizard.querySelectorAll('[data-step-indicator]');
        indicators.forEach(function (el) {
            var current = Number(el.dataset.stepIndicator);
            el.classList.toggle('active', current === step);
            el.classList.toggle('done', current < step);
        });
    }
    wizard.querySelectorAll('[data-next]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var target = Number(btn.dataset.next);
            if (target === 3 && startInput && !startInput.value) {
                setMessage('Lütfen müsait saatlerden birini seçin.', 'error');
                if (slotGrid) slotGrid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return;
            }
            goTo(target);
        });
    });
    wizard.querySelectorAll('[data-prev]').forEach(function (btn) {
        btn.addEventListener('click', function () { goTo(Number(btn.dataset.prev)); });
    });

    var preselectedService = wizard.dataset.preselectedService;
    if (preselectedService && service) {
        service.value = preselectedService;
        service.dispatchEvent(new Event('change'));
    } else {
        updateSummary();
    }
    if (date && date.value) loadSlots();
})();
