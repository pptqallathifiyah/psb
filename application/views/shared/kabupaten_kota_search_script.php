<script>
(function () {
  'use strict';
  var endpoint = <?= json_encode(site_url('wilayah/kabupaten-kota')); ?>;
  var allCities = null;
  var citiesPromise = null;

  // ref_wilayah hanya memiliki sekitar 500 kabupaten/kota. Ambil sekali per
  // halaman lalu cari di memori agar setiap ketikan tidak meminta query DB baru.
  function loadCities() {
    if (allCities) return Promise.resolve(allCities);
    if (!citiesPromise) {
      citiesPromise = fetch(endpoint, {
        headers: { 'Accept': 'application/json' },
        credentials: 'same-origin',
        cache: 'default'
      }).then(function (response) {
        if (!response.ok) throw new Error('HTTP ' + response.status);
        return response.json();
      }).then(function (payload) {
        if (!Array.isArray(payload.data)) throw new Error('Format data wilayah tidak valid');
        allCities = payload.data;
        return allCities;
      }).catch(function (error) {
        citiesPromise = null;
        throw error;
      });
    }
    return citiesPromise;
  }

  document.querySelectorAll('[data-kabupaten-wrap]').forEach(function (wrapper) {
    var value = wrapper.querySelector('[data-kabupaten-value]');
    var trigger = wrapper.querySelector('[data-kabupaten-trigger]');
    var label = wrapper.querySelector('[data-kabupaten-label]');
    var panel = wrapper.querySelector('[data-kabupaten-panel]');
    var query = wrapper.querySelector('[data-kabupaten-query]');
    var list = wrapper.querySelector('[data-kabupaten-results]');
    var status = wrapper.querySelector('[data-kabupaten-status]');
    if (!value || !trigger || !label || !panel || !query || !list) return;

    var activeIndex = -1;

    function close(returnFocus) {
      panel.hidden = true;
      trigger.setAttribute('aria-expanded', 'false');
      activeIndex = -1;
      if (returnFocus) trigger.focus();
    }

    function setStatus(message) {
      if (status) status.textContent = message || '';
    }

    function choose(row) {
      value.value = row.name;
      label.textContent = row.name;
      trigger.classList.remove('border-rose-400', 'ring-2', 'ring-rose-200');
      trigger.setAttribute('aria-invalid', 'false');
      value.dispatchEvent(new Event('change', { bubbles: true }));
      close(true);
    }

    function setActive(index) {
      var options = list.querySelectorAll('[role="option"]');
      if (!options.length) return;
      activeIndex = (index + options.length) % options.length;
      options.forEach(function (option, i) {
        option.setAttribute('aria-selected', i === activeIndex ? 'true' : 'false');
        if (i === activeIndex) option.scrollIntoView({ block: 'nearest' });
      });
    }

    function render(rows, searchTerm) {
      list.replaceChildren();
      activeIndex = -1;
      if (!rows.length) {
        setStatus('Kabupaten/kota tidak ditemukan. Coba kata pencarian lain.');
        return;
      }
      rows.forEach(function (row, index) {
        var option = document.createElement('button');
        option.type = 'button';
        option.setAttribute('role', 'option');
        option.setAttribute('aria-selected', 'false');
        option.className = 'flex w-full min-w-0 items-start justify-between gap-3 px-3.5 py-2.5 text-left text-sm text-slate-700 transition hover:bg-emerald-50 focus:bg-emerald-50 focus:outline-none dark:text-slate-200 dark:hover:bg-emerald-400/10 dark:focus:bg-emerald-400/10';
        var name = document.createElement('span');
        name.className = 'min-w-0 flex-1 break-words font-medium';
        name.textContent = row.name;
        var province = document.createElement('span');
        province.className = 'max-w-[40%] shrink truncate text-xs text-slate-400 dark:text-slate-500';
        province.textContent = row.province || '';
        option.append(name, province);
        option.addEventListener('click', function () { choose(row); });
        option.addEventListener('mousemove', function () { setActive(index); });
        list.appendChild(option);
      });
      setStatus(searchTerm ? rows.length + ' hasil. Pilih kabupaten/kota.' : rows.length + ' kabupaten/kota tersedia. Gunakan pencarian untuk mempersempit daftar.');
    }

    function search() {
      var term = query.value.trim().toLocaleLowerCase('id');
      if (allCities) {
        var rows = term ? allCities.filter(function (row) {
          return (row.name + ' ' + (row.province || '')).toLocaleLowerCase('id').indexOf(term) !== -1;
        }) : allCities;
        render(rows, query.value.trim());
        return;
      }

      setStatus('Memuat pilihan kabupaten/kota…');
      loadCities().then(function (rows) {
        search();
      }).catch(function () {
        list.replaceChildren();
        setStatus('Referensi wilayah lokal gagal dimuat. Muat ulang halaman atau hubungi admin.');
      });
    }

    function open() {
      panel.hidden = false;
      trigger.setAttribute('aria-expanded', 'true');
      query.value = '';
      search();
      window.setTimeout(function () { query.focus(); }, 0);
    }

    trigger.addEventListener('click', function () {
      if (panel.hidden) open();
      else close(false);
    });
    query.addEventListener('input', function () {
      search();
    });
    query.addEventListener('keydown', function (event) {
      var options = list.querySelectorAll('[role="option"]');
      if (event.key === 'ArrowDown' && options.length) { event.preventDefault(); setActive(activeIndex + 1); }
      else if (event.key === 'ArrowUp' && options.length) { event.preventDefault(); setActive(activeIndex - 1); }
      else if (event.key === 'Enter' && activeIndex >= 0 && options[activeIndex]) { event.preventDefault(); options[activeIndex].click(); }
      else if (event.key === 'Escape') { event.preventDefault(); close(true); }
    });
    document.addEventListener('click', function (event) { if (!wrapper.contains(event.target)) close(false); });
  });
})();
</script>
