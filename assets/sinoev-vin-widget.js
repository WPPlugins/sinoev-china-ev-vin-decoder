(function () {
  var COPY = {
    en: {
      title: 'China EV VIN Decoder',
      placeholder: 'Enter 17-character China L-VIN (e.g. LGX...)',
      check: 'Free Check',
      checking: 'Checking...',
      wmi: 'WMI',
      year: 'Model Year',
      maker: 'Brand',
      cd: 'Check Digit',
      cdOk: 'Valid ISO 3779',
      cdWarn: 'Check digit mismatch',
      fix: 'Use',
      hNote: 'Independent MIIT H-prefix code. Request manual verification via support@sinoev.net.',
      nonChina: 'Enter a 17-character China L-prefix VIN (or HXM/HLX/HJN).',
      model: 'Model',
      power: 'Powertrain',
      battery: 'Battery',
      range: 'CLTC Range',
      cell: 'Cell Maker',
      recalls: 'SAMR Recalls',
      recallNone: 'No batch match',
      recallFound: 'notice(s)',
      ins: 'China Insurance',
      insFound: 'Record found (Plus / Pro)',
      insMissing: 'No China policy (Direct export)',
      insUnknown: 'Pending verification',
      unlock: 'Unlock Full Report on SinoEV',
      limit: 'Rate limit reached. Continue directly on sinoev.net.',
      err: 'Unable to reach check service right now.',
      powered: 'Powered by SinoEV VIN'
    },
    de: {
      title: 'China EV VIN Decoder',
      placeholder: '17-stellige China L-VIN eingeben',
      check: 'Gratis prüfen',
      checking: 'Prüfung...',
      wmi: 'WMI',
      year: 'Modelljahr',
      maker: 'Marke',
      cd: 'Prüfziffer',
      cdOk: 'ISO 3779 gültig',
      cdWarn: 'Prüfziffer weicht ab',
      fix: 'Nutzen',
      hNote: 'Eigenständiges MIIT H-Präfix. Manuelle Prüfung über support@sinoev.net.',
      nonChina: 'Bitte eine 17-stellige China L-VIN eingeben (oder HXM/HLX/HJN).',
      model: 'Modell',
      power: 'Antrieb',
      battery: 'Batterie',
      range: 'CLTC-Reichweite',
      cell: 'Zellhersteller',
      recalls: 'SAMR Rückrufe',
      recallNone: 'Kein Serienrückruf',
      recallFound: 'Hinweis(e)',
      ins: 'China-Versicherung',
      insFound: 'Eintrag vorhanden (Plus / Pro)',
      insMissing: 'Keine China-Police',
      insUnknown: 'Prüfung ausstehend',
      unlock: 'Vollbericht auf SinoEV öffnen',
      limit: 'Limit erreicht. Weiter auf sinoev.net.',
      err: 'Abfrage derzeit nicht erreichbar.',
      powered: 'Bereitgestellt von SinoEV VIN'
    },
    uk: {
      title: 'Перевірка VIN китайських EV',
      placeholder: 'Введіть 17-значний китайський L-VIN',
      check: 'Перевірити',
      checking: 'Перевірка...',
      wmi: 'WMI',
      year: 'Рік',
      maker: 'Марка',
      cd: 'Контрольний знак',
      cdOk: 'Валідний ISO 3779',
      cdWarn: 'Невідповідність знака',
      fix: 'Взяти',
      hNote: 'Незалежний H-префікс MIIT. Ручна перевірка через support@sinoev.net.',
      nonChina: 'Введіть 17-значний китайський L-VIN (або HXM/HLX/HJN).',
      model: 'Модель',
      power: 'Привід',
      battery: 'Батарея',
      range: 'Запас CLTC',
      cell: 'Комірки',
      recalls: 'Відкликання SAMR',
      recallNone: 'Відкликань не знайдено',
      recallFound: 'камп.',
      ins: 'Страхування КНР',
      insFound: 'Є запис (Plus / Pro)',
      insMissing: 'Без полісу КНР',
      insUnknown: 'Очікує перевірки',
      unlock: 'Відкрити повний звіт на SinoEV',
      limit: 'Ліміт вичерпано. Продовжіть на sinoev.net.',
      err: 'Сервіс тимчасово недоступний.',
      powered: 'Працює на базі SinoEV VIN'
    },
    ru: {
      title: 'Проверка VIN китайских авто и EV',
      placeholder: 'Введите 17-значный китайский L-VIN',
      check: 'Проверить',
      checking: 'Проверка...',
      wmi: 'WMI',
      year: 'Год',
      maker: 'Марка',
      cd: 'Контрольный знак',
      cdOk: 'Корректный ISO 3779',
      cdWarn: 'Ошибка контрольного знака',
      fix: 'Подставить',
      hNote: 'Независимый H-префикс MIIT. Ручная проверка через support@sinoev.net.',
      nonChina: 'Введите 17-значный китайский L-VIN (или HXM/HLX/HJN).',
      model: 'Модель',
      power: 'Привод',
      battery: 'Батарея',
      range: 'Запас CLTC',
      cell: 'Ячейки',
      recalls: 'Отзывы SAMR',
      recallNone: 'Совпадений нет',
      recallFound: 'камп.',
      ins: 'Страховка КНР',
      insFound: 'Есть запись (Plus / Pro)',
      insMissing: 'Без полиса КНР',
      insUnknown: 'Требуется сверка',
      unlock: 'Открыть полный отчёт на SinoEV',
      limit: 'Лимит исчерпан. Продолжите на sinoev.net.',
      err: 'Сервис временно недоступен.',
      powered: 'На базе SinoEV VIN'
    },
    pl: {
      title: 'Dekoder VIN aut EV z Chin',
      placeholder: 'Wpisz 17-znakowy chiński L-VIN',
      check: 'Sprawdź',
      checking: 'Sprawdzanie...',
      wmi: 'WMI',
      year: 'Rocznik',
      maker: 'Marka',
      cd: 'Cyfra kontrolna',
      cdOk: 'Poprawny ISO 3779',
      cdWarn: 'Błąd cyfry kontrolnej',
      fix: 'Użyj',
      hNote: 'Niezależny prefiks H MIIT. Weryfikacja ręczna: support@sinoev.net.',
      nonChina: 'Wpisz 17-znakowy chiński numer L-VIN (lub HXM/HLX/HJN).',
      model: 'Model',
      power: 'Napęd',
      battery: 'Bateria',
      range: 'Zasięg CLTC',
      cell: 'Ogniwa',
      recalls: 'Akcje SAMR',
      recallNone: 'Brak akcji',
      recallFound: 'akcje',
      ins: 'Polisa CN',
      insFound: 'Znaleziono (Plus / Pro)',
      insMissing: 'Brak polisy CN',
      insUnknown: 'Oczekuje',
      unlock: 'Odblokuj pełny raport na SinoEV',
      limit: 'Limit osiągnięty. Kontynuuj na sinoev.net.',
      err: 'Usługa chwilowo niedostępna.',
      powered: 'Napędzane przez SinoEV VIN'
    },
    ar: {
      title: 'فاحص شاصي السيارات الصينية EV',
      placeholder: 'أدخل رقم الشاصي الصيني (17 خانة)',
      check: 'فحص مجاني',
      checking: 'جار الفحص...',
      wmi: 'WMI',
      year: 'سنة الموديل',
      maker: 'الشركة',
      cd: 'خانة التحقق',
      cdOk: 'مطابق ISO 3779',
      cdWarn: 'عدم تطابق',
      fix: 'استخدم',
      hNote: 'رمز H مستقل من MIIT. الفحص اليدوي عبر support@sinoev.net.',
      nonChina: 'أدخل رقم شاصي صيني بحرف L من 17 خانة.',
      model: 'الطراز',
      power: 'الدفع',
      battery: 'البطارية',
      range: 'مدى CLTC',
      cell: 'الخلايا',
      recalls: 'استدعاءات SAMR',
      recallNone: 'لا توجد مطابقة',
      recallFound: 'إشعار',
      ins: 'تأمين الصين',
      insFound: 'يوجد سجل (Plus / Pro)',
      insMissing: 'لا يوجد تأمين صيني',
      insUnknown: 'بانتظار التأكيد',
      unlock: 'فتح التقرير الكامل على SinoEV',
      limit: 'تم بلوغ الحد. تابع على sinoev.net.',
      err: 'تعذر الاتصال بالخدمة حالياً.',
      powered: 'بدعم من SinoEV VIN'
    }
  };

  var CYRILLIC = {
    '\u0410': 'A', '\u0412': 'B', '\u0421': 'C', '\u0415': 'E',
    '\u041D': 'H', '\u041A': 'K', '\u041C': 'M', '\u041E': 'O',
    '\u0420': 'P', '\u0422': 'T', '\u0425': 'X'
  };
  var TRANSLIT = {
    A: 1, B: 2, C: 3, D: 4, E: 5, F: 6, G: 7, H: 8,
    J: 1, K: 2, L: 3, M: 4, N: 5, P: 7, R: 9,
    S: 2, T: 3, U: 4, V: 5, W: 6, X: 7, Y: 8, Z: 9
  };
  var WEIGHTS = [8, 7, 6, 5, 4, 3, 2, 10, 0, 9, 8, 7, 6, 5, 4, 3, 2];
  var YEARS = {
    A: 2010, B: 2011, C: 2012, D: 2013, E: 2014, F: 2015, G: 2016, H: 2017,
    J: 2018, K: 2019, L: 2020, M: 2021, N: 2022, P: 2023, R: 2024, S: 2025,
    T: 2026, V: 2027, W: 2028, X: 2029, Y: 2030,
    '1': 2001, '2': 2002, '3': 2003, '4': 2004, '5': 2005,
    '6': 2006, '7': 2007, '8': 2008, '9': 2009
  };
  var H_WMIS = { HXM: true, HLX: true, HJN: true };

  function el(tag, cls, text) {
    var node = document.createElement(tag);
    if (cls) node.className = cls;
    if (text !== undefined) node.textContent = text;
    return node;
  }
  function clearNode(node) {
    while (node.firstChild) node.removeChild(node.firstChild);
  }
  function normalizeVin(raw) {
    return String(raw || '')
      .replace(/[\s\u200B-\u200D\uFEFF\-·•_:/]/g, '')
      .toUpperCase()
      .replace(/[\u0410\u0412\u0421\u0415\u041D\u041A\u041C\u041E\u0420\u0422\u0425]/g, function (c) {
        return CYRILLIC[c] || c;
      });
  }
  function checkDigit(vin) {
    if (!/^[A-HJ-NPR-Z0-9]{17}$/.test(vin)) return null;
    var sum = 0;
    for (var i = 0; i < 17; i++) {
      var ch = vin.charAt(i);
      var val = ch >= '0' && ch <= '9' ? ch.charCodeAt(0) - 48 : TRANSLIT[ch];
      if (val === undefined) return null;
      sum += val * WEIGHTS[i];
    }
    var rem = sum % 11;
    return rem === 10 ? 'X' : String(rem);
  }
  function makeCell(label, value, tone) {
    var cell = el('div', 'sinoev-vin-cell');
    cell.appendChild(el('span', 'sinoev-vin-cell-label', label));
    var cls = 'sinoev-vin-cell-val' + (tone ? ' is-' + tone : '');
    cell.appendChild(el('span', cls, value));
    return cell;
  }
  function buildSiteUrl(path, hash) {
    var cfg = window.SinoevVinConfig || { siteOrigin: 'https://www.sinoev.net' };
    var url = cfg.siteOrigin + path + '?utm_source=wp_plugin&utm_medium=plugin&utm_campaign=vin_wordpress';
    return hash ? url + '#' + hash : url;
  }
  function appendUtmBeforeHash(rawUrl) {
    if (rawUrl.indexOf('utm_source=') >= 0) return rawUrl;
    var parts = rawUrl.split('#');
    var base = parts[0];
    var sep = base.indexOf('?') >= 0 ? '&' : '?';
    var withUtm = base + sep + 'utm_source=wp_plugin&utm_medium=plugin&utm_campaign=vin_wordpress';
    return parts.length > 1 ? withUtm + '#' + parts.slice(1).join('#') : withUtm;
  }

  function mountWidget(root) {
    if (root.getAttribute('data-mounted') === '1') return;
    root.setAttribute('data-mounted', '1');

    var cfg = window.SinoevVinConfig || {};
    var wmiMap = cfg.wmiMap || {};
    var lang = COPY[root.getAttribute('data-lang')] ? root.getAttribute('data-lang') : 'en';
    var showCredit = root.getAttribute('data-show-credit') === '1';

    var header = el('div', 'sinoev-vin-head');
    var titleEl = el('div', 'sinoev-vin-title', COPY[lang].title);
    var langSelect = el('select', 'sinoev-vin-lang');
    langSelect.setAttribute('aria-label', 'Language');
    ['en', 'uk', 'ru', 'ar', 'pl', 'de'].forEach(function (code) {
      var opt = el('option', undefined, code.toUpperCase());
      opt.value = code;
      if (code === lang) opt.selected = true;
      langSelect.appendChild(opt);
    });
    header.appendChild(titleEl);
    header.appendChild(langSelect);
    root.appendChild(header);

    var form = el('form', 'sinoev-vin-form');
    var input = el('input', 'sinoev-vin-input');
    input.type = 'text';
    input.dir = 'ltr';
    input.maxLength = 24;
    input.autocomplete = 'off';
    input.spellcheck = false;
    input.placeholder = COPY[lang].placeholder;
    var btn = el('button', 'sinoev-vin-btn', COPY[lang].check);
    btn.type = 'submit';
    form.appendChild(input);
    form.appendChild(btn);
    root.appendChild(form);

    var output = el('div', 'sinoev-vin-output');
    root.appendChild(output);

    var credit = el('div', 'sinoev-vin-credit');
    if (showCredit) {
      var creditLink = el('a', undefined, COPY[lang].powered);
      creditLink.href = buildSiteUrl('/vin');
      creditLink.target = '_blank';
      creditLink.rel = 'noopener noreferrer';
      credit.appendChild(creditLink);
      root.appendChild(credit);
    }

    function renderOffline() {
      clearNode(output);
      var t = COPY[lang];
      var vin = normalizeVin(input.value);
      if (!vin) return;
      if (vin.length !== 17) return;

      var wmi = vin.slice(0, 3);
      var entry = wmiMap[wmi] || null;
      var year = YEARS[vin.charAt(9)] || null;
      var cd = checkDigit(vin);
      var cdOk = cd !== null && vin.charAt(8) === cd;

      if (H_WMIS[wmi]) {
        output.appendChild(el('p', 'sinoev-vin-note', t.hNote));
        return;
      }

      if (!/^L[A-Z0-9]{16}$/.test(vin)) {
        output.appendChild(el('p', 'sinoev-vin-note', t.nonChina));
        return;
      }

      var grid = el('div', 'sinoev-vin-grid');
      grid.appendChild(makeCell(t.wmi, wmi));
      grid.appendChild(makeCell(t.year, year ? String(year) : '-'));
      grid.appendChild(makeCell(t.maker, entry ? entry.brand : 'China L-VIN'));
      grid.appendChild(makeCell(t.cd, cdOk ? t.cdOk : t.cdWarn, cdOk ? 'ok' : 'warn'));
      output.appendChild(grid);
    }

    function renderLive(resp) {
      renderOffline();
      var t = COPY[lang];
      if (resp && resp.analysis && resp.analysis.suggestion) {
        var fixBtn = el('button', 'sinoev-vin-fix', t.fix + ' ' + resp.analysis.suggestion);
        fixBtn.type = 'button';
        fixBtn.onclick = function () {
          input.value = resp.analysis.suggestion;
          renderOffline();
        };
        output.appendChild(fixBtn);
      }

      if (!resp || !resp.ok) {
        output.appendChild(el('p', 'sinoev-vin-note', resp && resp.code === 'rate_limit' ? t.limit : t.err));
        return;
      }

      var data = resp.data;
      if (!data || !data.vehicle) return;
      var v = data.vehicle;
      var grid = el('div', 'sinoev-vin-grid');
      if (v.model || v.reportedModel) grid.appendChild(makeCell(t.model, v.model || v.reportedModel));
      if (v.power && v.power !== 'unknown') grid.appendChild(makeCell(t.power, v.power));
      if (v.capacityKwh) grid.appendChild(makeCell(t.battery, v.capacityKwh + ' kWh'));
      if (v.ratedKm) grid.appendChild(makeCell(t.range, v.ratedKm + ' km'));
      if (v.cellMaker) grid.appendChild(makeCell(t.cell, v.cellMaker));
      if (data.recalls) {
        var rText = data.recalls.status === 'matched' && data.recalls.items
          ? data.recalls.items.length + ' ' + t.recallFound
          : t.recallNone;
        grid.appendChild(makeCell(t.recalls, rText, data.recalls.status === 'matched' ? 'warn' : 'ok'));
      }
      if (data.chinaInsuranceRecord) {
        var insText = data.chinaInsuranceRecord === 'found'
          ? t.insFound
          : data.chinaInsuranceRecord === 'missing'
            ? t.insMissing
            : t.insUnknown;
        grid.appendChild(makeCell(t.ins, insText));
      }
      output.appendChild(grid);

      if (typeof data.unlockUrl === 'string' && data.unlockUrl.indexOf('https://www.sinoev.net/') === 0) {
        var cta = el('a', 'sinoev-vin-cta', t.unlock);
        cta.href = appendUtmBeforeHash(data.unlockUrl);
        cta.target = '_blank';
        cta.rel = 'noopener noreferrer';
        output.appendChild(cta);
      }
    }

    langSelect.onchange = function () {
      lang = langSelect.value;
      root.setAttribute('dir', lang === 'ar' ? 'rtl' : 'ltr');
      titleEl.textContent = COPY[lang].title;
      input.placeholder = COPY[lang].placeholder;
      btn.textContent = COPY[lang].check;
      if (credit.firstChild) credit.firstChild.textContent = COPY[lang].powered;
      renderOffline();
    };

    input.oninput = renderOffline;

    form.onsubmit = function (e) {
      e.preventDefault();
      var vin = normalizeVin(input.value);
      input.value = vin;
      if (!vin) return;
      btn.disabled = true;
      btn.textContent = COPY[lang].checking;
      fetch(cfg.restUrl, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-WP-Nonce': cfg.nonce || ''
        },
        body: JSON.stringify({ vin: vin, lang: lang })
      })
        .then(function (r) { return r.json(); })
        .then(function (json) { renderLive(json); })
        .catch(function () { renderLive({ ok: false, code: 'network' }); })
        .finally(function () {
          btn.disabled = false;
          btn.textContent = COPY[lang].check;
        });
    };
  }

  function init() {
    var nodes = document.querySelectorAll('[data-sinoev-vin-widget="1"]');
    for (var i = 0; i < nodes.length; i++) mountWidget(nodes[i]);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
