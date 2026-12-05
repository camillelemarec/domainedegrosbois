(function () {
  var copy = (window.grosboisQuote && grosboisQuote.copy) || {};
  var tarifs = (window.grosboisQuote && grosboisQuote.tarifs) || {};
  var catalog = (window.grosboisQuote && grosboisQuote.catalog) || {};
  var lang = (window.grosboisQuote && grosboisQuote.lang) === 'en' ? 'en' : 'fr';
  var locale = lang === 'en' ? 'en-GB' : 'fr-FR';
  var form = document.querySelector('#quote-form');
  var result = document.querySelector('#quote-result');
  var typeSelect = document.querySelector('#quote-type');
  var espaceField = document.querySelector('#quote-espace-field');
  var espaceSelect = document.querySelector('#quote-espace');
  if (!form || !result || !typeSelect || !espaceField || !espaceSelect) return;

  var params = new URLSearchParams(location.search);
  var espaceParam = params.get('espace');
  if (espaceParam && espaceSelect.querySelector('option[value="' + CSS.escape(espaceParam) + '"]')) {
    typeSelect.value = 'privatisation';
    espaceSelect.value = espaceParam;
  }

  var orgRadios = Array.prototype.slice.call(form.querySelectorAll('input[name="organisation"]'));
  var raisonField = document.querySelector('#quote-raison-field');
  var bookingFields = document.getElementById('quote-booking-fields');
  var schoolBlock = document.getElementById('quote-school');
  var hireLink = document.getElementById('quote-hire-link');
  var hireAnchor = document.querySelector('#quote-hire-anchor');
  var orgFields = document.getElementById('quote-org-fields');
  var billingField = document.getElementById('quote-billing-field');
  var niveauSelect = document.querySelector('#quote-niveau');
  var visiteSelect = document.querySelector('#quote-visite');
  var atelierBlock = document.getElementById('quote-atelier-block');
  var atelierChoixField = document.getElementById('quote-atelier-choix-field');
  var atelierChoix = document.querySelector('#quote-atelier-choix');

  function fill(template, vars) {
    return String(template || '').replace(/\{(\w+)\}/g, function (_, name) {
      return vars[name] == null ? '' : String(vars[name]);
    });
  }

  function money(amount) {
    return amount.toLocaleString(locale) + ' €';
  }

  function euros(amount) {
    return new Intl.NumberFormat(locale, { style: 'currency', currency: 'EUR' }).format(amount);
  }

  function named(entry) {
    if (!entry) return '';
    return lang === 'en' && entry.labelEn ? entry.labelEn : entry.label;
  }

  function line(label, detail, cents) {
    if (cents <= 0) return null;
    return { label: label, detail: detail, montantHT: Math.round(cents) / 100 };
  }

  function computeQuote(input) {
    if (input.motif !== 'reservation') return null;
    var lignes = [];
    var personnes = Math.max(0, input.adultes) + Math.max(0, input.enfants);
    var dayPackage = lang === 'en' ? 'Day package, excluding options' : 'Forfait journée, hors options';
    var basePackage = lang === 'en' ? 'Base package' : 'Forfait de base';
    var adults = lang === 'en' ? 'Adults' : 'Adultes';
    var children = lang === 'en' ? 'Children' : 'Enfants';
    var flat = lang === 'en' ? 'Flat rate' : 'Forfait';
    var fallbackHire = lang === 'en' ? 'Private hire, package to be confirmed' : 'Privatisation, forfait à confirmer';

    if (input.type === 'privatisation') {
      var espace = tarifs.privatisation && tarifs.privatisation[input.espaceId];
      var row = line(espace ? named(espace) : fallbackHire, dayPackage, Math.round(((espace && espace.forfait) || 0) * 100));
      if (row) lignes.push(row);
    } else {
      var visite = tarifs.visites && tarifs.visites[input.type];
      if (!visite) return null;
      if (visite.forfait > 0) {
        row = line(named(visite), basePackage, Math.round(visite.forfait * 100));
        if (row) lignes.push(row);
      }
      if (input.adultes > 0 && visite.adulte > 0) {
        row = line(adults, input.adultes + ' × ' + money(visite.adulte), Math.round(input.adultes * visite.adulte * 100));
        if (row) lignes.push(row);
      }
      if (input.enfants > 0 && visite.enfant > 0) {
        row = line(children, input.enfants + ' × ' + money(visite.enfant), Math.round(input.enfants * visite.enfant * 100));
        if (row) lignes.push(row);
      }
    }
    if (input.guide && tarifs.options && tarifs.options.guide) {
      row = line(named(tarifs.options.guide), flat, Math.round(tarifs.options.guide.forfait * 100));
      if (row) lignes.push(row);
    }
    if (input.livret && personnes > 0 && tarifs.options && tarifs.options.livret) {
      row = line(named(tarifs.options.livret), personnes + ' × ' + money(tarifs.options.livret.parPersonne), Math.round(personnes * tarifs.options.livret.parPersonne * 100));
      if (row) lignes.push(row);
    }
    if (input.restauration && personnes > 0 && tarifs.options && tarifs.options.restauration) {
      row = line(named(tarifs.options.restauration), personnes + ' × ' + money(tarifs.options.restauration.parPersonne), Math.round(personnes * tarifs.options.restauration.parPersonne * 100));
      if (row) lignes.push(row);
    }
    var totalCents = lignes.reduce(function (sum, item) { return sum + Math.round(item.montantHT * 100); }, 0);
    var taux = Number(tarifs.tva) || 0;
    var tvaCents = Math.round(totalCents * taux);
    var validite = new Date();
    validite.setDate(validite.getDate() + (Number(tarifs.validiteJours) || 30));
    return {
      lignes: lignes,
      totalHT: Math.round(totalCents) / 100,
      tva: Math.round(tvaCents) / 100,
      tauxTva: taux,
      totalTTC: Math.round(totalCents + tvaCents) / 100,
      validite: validite.toISOString().slice(0, 10),
      mention: lang === 'en' && tarifs.mentionEn ? tarifs.mentionEn : tarifs.mention
    };
  }

  function value(name) {
    var field = form.querySelector('[name="' + name + '"]');
    if (field && (field.type === 'radio' || field.type === 'checkbox')) {
      var checked = form.querySelector('[name="' + name + '"]:checked');
      return checked ? checked.value : '';
    }
    return field && field.value ? field.value.trim() : '';
  }

  function checked(name) {
    var field = form.querySelector('input[name="' + name + '"]');
    return Boolean(field && field.checked);
  }

  function applyParcours() {
    var checked = form.querySelector('input[name="parcours"]:checked');
    if (!checked) return;
    var motif = form.querySelector('[name="motif"]');
    if (checked.value === 'renseignement') {
      if (motif) motif.value = 'renseignement';
      typeSelect.value = 'visite-groupe';
    } else {
      if (motif) motif.value = 'reservation';
      typeSelect.value = checked.value;
    }
  }

  function isInfo() { return value('motif') === 'renseignement'; }
  function isSchool() { return !isInfo() && typeSelect.value === 'visite-scolaire'; }

  function fillSelect(select, items) {
    if (!select) return;
    var current = select.value;
    select.replaceChildren();
    var placeholder = document.createElement('option');
    placeholder.value = '';
    placeholder.textContent = copy.chooseOption || '';
    select.append(placeholder);
    (items || []).forEach(function (item) {
      var option = document.createElement('option');
      option.value = item.id;
      option.textContent = item.label;
      select.append(option);
    });
    if ((items || []).some(function (item) { return item.id === current; })) select.value = current;
  }

  function syncSchoolLists() {
    var entry = catalog[niveauSelect ? niveauSelect.value : ''] || { visits: [], workshops: [] };
    fillSelect(visiteSelect, entry.visits);
    fillSelect(atelierChoix, entry.workshops);
    var lycee = niveauSelect && niveauSelect.value === 'lycee';
    if (atelierBlock) atelierBlock.hidden = Boolean(lycee);
    if (atelierChoixField) atelierChoixField.hidden = Boolean(lycee) || value('atelier') !== 'oui';
  }

  function syncForm() {
    applyParcours();
    var info = isInfo();
    var school = isSchool();
    var hire = typeSelect.value === 'privatisation';
    if (bookingFields) bookingFields.hidden = info;
    if (schoolBlock) schoolBlock.hidden = !school;
    espaceField.hidden = info || !hire;
    if (hireLink) hireLink.hidden = !hire;
    if (orgFields) orgFields.hidden = school;
    if (billingField) billingField.hidden = school;
    if (raisonField) raisonField.hidden = school || (orgRadios.find(function (radio) { return radio.checked; }) || {}).value !== 'organisation';
    var labelAdultes = document.getElementById('quote-label-adultes');
    var labelEnfants = document.getElementById('quote-label-enfants');
    var labelLangue = document.getElementById('quote-label-langue');
    if (labelAdultes) labelAdultes.textContent = school ? copy.accompanists : copy.adults;
    if (labelEnfants) labelEnfants.textContent = school ? copy.students : copy.children;
    if (labelLangue) labelLangue.textContent = school ? copy.groupLang : copy.visitLang;
    var submitBtn = document.getElementById('quote-submit');
    var asideTitle = document.getElementById('quote-aside-title');
    var sendBtn = document.getElementById('quote-send');
    if (submitBtn) submitBtn.textContent = info ? copy.submitQuestion : copy.submit;
    if (sendBtn) sendBtn.textContent = info ? copy.sendQuestion : copy.send;
    if (asideTitle) asideTitle.textContent = info ? copy.asideTitleQuestion : copy.asideTitle;
    var aside = [document.getElementById('quote-aside-1'), document.getElementById('quote-aside-2'), document.getElementById('quote-aside-3')];
    var texts = info
      ? [copy.asideQuestion1, copy.asideQuestion2, copy.asideQuestion3]
      : [copy.aside1, copy.aside2, copy.aside3];
    aside.forEach(function (node, index) { if (node) node.textContent = texts[index] || ''; });
    if (hireAnchor) {
      var id = espaceSelect.value;
      hireAnchor.href = !espaceField.hidden && id ? (form.dataset.spaceBase || '') + id + '/' : (form.dataset.spacesHome || hireAnchor.href);
    }
    syncSchoolLists();
    var afasec = document.getElementById('quote-afasec-hint');
    if (afasec) afasec.hidden = !school || value('repas') !== 'afasec';
  }

  form.querySelectorAll('input[name="parcours"]').forEach(function (input) { input.addEventListener('change', syncForm); });
  typeSelect.addEventListener('change', syncForm);
  espaceSelect.addEventListener('change', syncForm);
  if (niveauSelect) niveauSelect.addEventListener('change', syncForm);
  form.querySelectorAll('input[name="atelier"], input[name="repas"]').forEach(function (input) { input.addEventListener('change', syncForm); });
  orgRadios.forEach(function (radio) { radio.addEventListener('change', syncForm); });
  syncForm();

  var errorIds = ['motif', 'espace', 'date', 'participants', 'prenom', 'nom', 'email', 'telephone', 'message', 'rgpd', 'structure', 'adresse', 'cp', 'ville', 'surplace-nom', 'surplace-tel', 'surplace-email', 'niveau', 'classe', 'nb-classes', 'locomotion', 'visite', 'atelier', 'atelier-choix', 'repas'];

  function clearErrors() {
    errorIds.forEach(function (id) {
      var el = document.getElementById('erreur-' + id);
      if (!el) return;
      el.hidden = true;
      el.textContent = '';
    });
    var summary = document.getElementById('quote-summary-error');
    if (summary) {
      summary.hidden = true;
      summary.textContent = '';
    }
  }

  function showError(id, message) {
    var el = document.getElementById('erreur-' + id);
    if (!el) return;
    el.hidden = false;
    el.textContent = message;
  }

  function addMeta(label, text) {
    var dl = document.getElementById('quote-result-meta');
    if (!dl || !text) return;
    var wrap = document.createElement('div');
    var dt = document.createElement('dt');
    dt.textContent = label;
    var dd = document.createElement('dd');
    dd.textContent = text;
    wrap.append(dt, dd);
    dl.append(wrap);
  }

  form.addEventListener('submit', function (event) {
    if (form.dataset.confirmed === '1') return;
    event.preventDefault();
    clearErrors();
    var errors = [];
    var motif = value('motif');
    if (motif !== 'renseignement' && motif !== 'reservation') {
      showError('motif', copy.errReason);
      errors.push(copy.fieldReason);
    }
    var type = typeSelect.value;
    var espaceId = espaceSelect.value;
    if (motif === 'reservation' && type === 'privatisation' && !espaceId) {
      showError('espace', copy.errVenue);
      errors.push(copy.fieldVenue);
    }
    var date = value('date');
    if (motif === 'reservation' && !date) {
      showError('date', copy.errDate);
      errors.push(copy.fieldDate);
    }
    var adultes = Number(value('adultes') || '0');
    var enfants = Number(value('enfants') || '0');
    if (motif === 'reservation' && (!Number.isFinite(adultes) || !Number.isFinite(enfants) || adultes + enfants < 1)) {
      showError('participants', copy.errPeople);
      errors.push(copy.fieldPeople);
    }
    var prenom = value('prenom');
    var nom = value('nom');
    var email = value('email');
    var telephone = value('telephone');
    if (prenom.length < 2) { showError('prenom', copy.errFirst); errors.push(copy.fieldFirst); }
    if (nom.length < 2) { showError('nom', copy.errLast); errors.push(copy.fieldLast); }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) { showError('email', copy.errEmail); errors.push(copy.fieldEmail); }
    if (telephone.replace(/\D/g, '').length < 8) { showError('telephone', copy.errPhone); errors.push(copy.fieldPhone); }
    var message = value('message');
    if (motif === 'renseignement' && message.length < 10) { showError('message', copy.errMessage); errors.push(copy.fieldMessage); }
    var school = isSchool();
    if (school) {
      if (value('structure').length < 2) { showError('structure', copy.errStructure); errors.push(copy.structure); }
      if (value('adresseFacturation').length < 2) { showError('adresse', copy.errAddress); errors.push(copy.billingStreet); }
      if (value('codePostal').length < 4) { showError('cp', copy.errPostcode); errors.push(copy.postalCode); }
      if (value('ville').length < 2) { showError('ville', copy.errCity); errors.push(copy.city); }
      if (value('surplaceNom').length < 2) { showError('surplace-nom', copy.errOnsiteName); errors.push(copy.onsiteName); }
      if (value('surplaceTel').replace(/\D/g, '').length < 8) { showError('surplace-tel', copy.errOnsitePhone); errors.push(copy.onsitePhone); }
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value('surplaceEmail'))) { showError('surplace-email', copy.errOnsiteEmail); errors.push(copy.onsiteEmail); }
      if (!niveauSelect.value) { showError('niveau', copy.errLevel); errors.push(copy.level); }
      if (value('classe').length < 1) { showError('classe', copy.errClass); errors.push(copy.className); }
      var nbClasses = Number(value('nbClasses'));
      if (!Number.isFinite(nbClasses) || nbClasses < 1) { showError('nb-classes', copy.errClassCount); errors.push(copy.classCount); }
      if (!value('locomotion')) { showError('locomotion', copy.errLocomotion); errors.push(copy.locomotion); }
      if (!value('visite')) { showError('visite', copy.errVisit); errors.push(copy.visitWish); }
      var lycee = niveauSelect.value === 'lycee';
      var atelier = value('atelier');
      if (!lycee && atelier !== 'oui' && atelier !== 'non') { showError('atelier', copy.errWorkshopChoice); errors.push(copy.workshopQuestion); }
      if (!lycee && atelier === 'oui' && !value('atelierChoix')) { showError('atelier-choix', copy.errWorkshop); errors.push(copy.workshop); }
      if (!value('repas')) { showError('repas', copy.errMeal); errors.push(copy.meal); }
    }
    if (!form.querySelector('#quote-rgpd') || !form.querySelector('#quote-rgpd').checked) {
      showError('rgpd', copy.errConsent);
      errors.push(copy.fieldConsent);
    }
    if (errors.length) {
      var summary = document.getElementById('quote-summary-error');
      if (summary) {
        summary.hidden = false;
        summary.textContent = fill(copy.errSummary, { fields: errors.join(', ') });
        summary.focus();
      }
      return;
    }

    var quote = computeQuote({
      motif: motif,
      type: type,
      espaceId: espaceId,
      adultes: adultes,
      enfants: enfants,
      guide: checked('guide'),
      livret: checked('livret'),
      restauration: checked('restauration')
    });
    var title = document.getElementById('quote-result-title');
    var lead = document.getElementById('quote-result-lead');
    var meta = document.getElementById('quote-result-meta');
    var lines = document.getElementById('quote-result-lines');
    var totals = document.getElementById('quote-result-totals');
    var tableWrap = document.getElementById('quote-result-table-wrap');
    var mention = document.getElementById('quote-result-mention');
    if (!title || !lead || !meta || !lines || !totals || !tableWrap || !mention) return;
    meta.replaceChildren();
    lines.replaceChildren();
    totals.replaceChildren();
    var person = prenom + ' ' + nom;
    var dateLabel = date
      ? new Intl.DateTimeFormat(locale, { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' }).format(new Date(date + 'T12:00:00'))
      : copy.dateUnknown;
    var typeNom = typeSelect.selectedOptions[0] ? typeSelect.selectedOptions[0].textContent.trim() : '';
    var espaceNom = espaceSelect.selectedOptions[0] ? espaceSelect.selectedOptions[0].textContent.trim() : '';
    var langueLabel = document.querySelector('#quote-langue') && document.querySelector('#quote-langue').selectedOptions[0]
      ? document.querySelector('#quote-langue').selectedOptions[0].textContent.trim()
      : '';
    title.textContent = copy.previewTitle;
    if (!quote) {
      lead.textContent = fill(copy.infoLead, { name: person });
      addMeta(copy.reason, copy.info);
      addMeta(copy.project, typeNom);
      if (langueLabel) addMeta(copy.visitLang, langueLabel);
      addMeta(copy.contact, person + ', ' + email + ', ' + telephone);
      if (message) addMeta(copy.message, message);
      tableWrap.hidden = true;
      mention.textContent = '';
    } else {
      lead.textContent = fill(copy.quoteLead, {
        name: person,
        date: new Intl.DateTimeFormat(locale, { day: 'numeric', month: 'long', year: 'numeric' }).format(new Date(quote.validite + 'T12:00:00'))
      }) + ' ' + (copy.previewNote || '');
      addMeta(copy.reason, copy.booking);
      addMeta(copy.project, type === 'privatisation' ? espaceNom : typeNom);
      addMeta(copy.date, dateLabel + (checked('flexible') ? ' (' + copy.flexibleShort + ')' : ''));
      addMeta(copy.schedule, (value('heureDebut') || '-') + ' – ' + (value('heureFin') || '-'));
      if (school) {
        addMeta(copy.students, String(enfants));
        addMeta(copy.accompanists, String(adultes));
      } else {
        addMeta(copy.adults, fill(copy.participantsLine, { adults: adultes, children: enfants }));
      }
      if (langueLabel) addMeta(school ? copy.groupLang : copy.visitLang, langueLabel);
      addMeta(copy.contact, person + ', ' + email);
      quote.lignes.forEach(function (row) {
        var tr = document.createElement('tr');
        [row.label, row.detail, euros(row.montantHT)].forEach(function (text) {
          var td = document.createElement('td');
          td.textContent = text;
          tr.append(td);
        });
        lines.append(tr);
      });
      [
        [copy.totalHt, euros(quote.totalHT)],
        [fill(copy.vat, { rate: Math.round(quote.tauxTva * 100) }), euros(quote.tva)],
        [copy.totalTtc, euros(quote.totalTTC)]
      ].forEach(function (pair) {
        var tr = document.createElement('tr');
        var tdLabel = document.createElement('td');
        tdLabel.colSpan = 2;
        tdLabel.textContent = pair[0];
        var tdAmount = document.createElement('td');
        tdAmount.textContent = pair[1];
        tr.append(tdLabel, tdAmount);
        totals.append(tr);
      });
      tableWrap.hidden = false;
      mention.textContent = quote.mention || '';
    }
    form.hidden = true;
    result.hidden = false;
    title.focus();
  });

  var send = document.getElementById('quote-send');
  if (send) {
    send.addEventListener('click', function () {
      form.dataset.confirmed = '1';
      form.hidden = false;
      if (typeof form.requestSubmit === 'function') form.requestSubmit();
      else form.submit();
    });
  }
  var edit = document.getElementById('quote-edit');
  if (edit) {
    edit.addEventListener('click', function () {
      result.hidden = true;
      delete form.dataset.confirmed;
      form.hidden = false;
      form.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  }
})();
