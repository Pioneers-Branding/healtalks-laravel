/* HealTalks — interactive pieces: check-in, therapist filter, calendars, booking flow, forms.
   Each block runs only on the page that has its markup. window.HT comes from config/healtalks.php (partials/catalog.blade.php). */
(function () {
  var HT = window.HT || {};
  HT.inr = function (n) { return '₹' + Math.round(n).toLocaleString('en-IN'); };
  HT.fee = function (n) { return n ? HT.inr(n) : 'Free'; };
  HT.byslug = function (s) { return HT.therapists.filter(function (t) { return t.slug === s; })[0]; };
  var ROOT = document.body.getAttribute('data-root') || '';
  var $ = function (s, c) { return (c || document).querySelector(s) };
  var $$ = function (s, c) { return [].slice.call((c || document).querySelectorAll(s)) };
  var esc = function (s) { return String(s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); };
  var wa = function (text) { return 'https://wa.me/' + HT.whatsapp + '?text=' + encodeURIComponent(text); };

  /* =====================================================================
     1. Two-minute emotional wellbeing check-in
     Non-diagnostic. Result shows at once, nothing is sent anywhere.
     ===================================================================== */
  var quiz = $('#quiz');
  if (quiz) (function () {
    var Q = [
      ['Mental load & overthinking', 'I am having trouble switching off my thoughts, even when I am trying to rest.'],
      ['Mental load & overthinking', 'I am having trouble focusing or making everyday decisions without feeling overwhelmed.'],
      ['Mental load & overthinking', 'I find myself constantly worrying about the future, work, or relationships.'],
      ['Mood, energy & self-worth', 'I feel emotionally drained, heavy, or low without always knowing why.'],
      ['Mood, energy & self-worth', 'I am having trouble finding joy or interest in things I normally enjoy.'],
      ['Mood, energy & self-worth', 'I feel unusually hard on myself, guilty, or like I am not doing enough.'],
      ['Sleep, body & regulation', 'I am having trouble falling asleep, staying asleep, or waking up feeling rested.'],
      ['Sleep, body & regulation', 'I notice physical tension in my body, like tightness, fatigue, or restlessness, from stress.'],
      ['Sleep, body & regulation', 'I am having trouble staying patient and find myself getting easily irritated or reactive.'],
      ['Connection & carrying it alone', 'I am having trouble keeping up with friends or social plans because interacting feels exhausting.'],
      ['Connection & carrying it alone', 'I feel lonely or misunderstood, even when I am around people who care about me.'],
      ['Connection & carrying it alone', 'I am having trouble opening up to anyone because I don\'t want to burden them or be judged.']
    ];
    var OPTS = ['Not at all', 'Sometimes', 'Often', 'Almost always'];
    var BANDS = [
      { max: 10, tag: 'Grounded', head: 'You Seem Fairly Grounded Right Now', copy: 'You appear to be navigating day-to-day ups and downs with steady resilience. Even when life feels steady, therapy can be a supportive space for self-awareness and healthy boundaries.' },
      { max: 22, tag: 'Moderate Load', head: 'You\'ve Been Carrying Quite a Bit Lately', copy: 'Your responses suggest noticeable mental fatigue, overthinking, or emotional strain over the past couple of weeks. You don\'t have to wait until breaking point to talk it through in a safe space.' },
      { max: 36, tag: 'High Load', head: 'Things Feel Heavy Right Now. You Don\'t Have to Carry This Alone', copy: 'You\'ve been experiencing sustained emotional exhaustion or low mood across daily life. Speaking with a qualified psychologist can offer steady, confidential support at your own pace.' }
    ];
    var DOMAINS = ['Mental Load & Overthinking', 'Mood, Energy & Self-Worth', 'Sleep, Body & Regulation', 'Connection & Carrying It Alone'];
    var tier = function (n) { return n >= 6 ? ['Elevated', 'hi'] : n >= 3 ? ['Moderate', 'mid'] : ['Light', 'lo']; };
    var ans = [], i = 0;
    var sIntro = $('[data-screen=intro]', quiz), sQ = $('[data-screen=q]', quiz), sR = $('[data-screen=result]', quiz);
    var show = function (el) { [sIntro, sQ, sR].forEach(function (s) { s.hidden = s !== el; }); };

    function render() {
      $('.quiz-count', quiz).textContent = 'Statement ' + (i + 1) + ' of ' + Q.length;
      $('.quiz-domain', quiz).textContent = Q[i][0];
      $('.quiz-q', quiz).textContent = '“' + Q[i][1] + '”';
      $('.quiz-bar i', quiz).style.width = (i / Q.length * 100) + '%';
      $$('.quiz-opts button', quiz).forEach(function (b, k) { b.classList.toggle('sel', ans[i] === k); });
      $('.quiz-back', quiz).disabled = i === 0;
    }
    function result() {
      var score = ans.reduce(function (a, b) { return a + b; }, 0), band = BANDS.filter(function (b) { return score <= b.max; })[0], lvl = BANDS.indexOf(band);
      /* four areas, three statements each, 0-9 */
      var dom = DOMAINS.map(function (name, d) { return { name: name, score: (ans[d * 3] || 0) + (ans[d * 3 + 1] || 0) + (ans[d * 3 + 2] || 0) }; });
      $('.quiz-score', quiz).innerHTML = '<i class="' + (lvl === 2 ? 'hot' : '') + '"></i>' + band.tag + ' • ' + score + ' / 36';
      $('.quiz-head', quiz).textContent = band.head;
      $('.quiz-copy', quiz).textContent = band.copy;
      $('.qr-domains', quiz).innerHTML = dom.map(function (d) {
        var t = tier(d.score);
        return '<div class="qr-dom"><div class="qr-dom-top"><b>' + esc(d.name) + '</b><span><em class="' + t[1] + '">' + t[0] + '</em><strong>' + d.score + ' / 9</strong></span></div><div class="qr-track"><i class="' + t[1] + '" data-w="' + Math.round(d.score / 9 * 100) + '"></i></div></div>';
      }).join('');
      var top = dom.filter(function (d) { return d.score >= 6; }).sort(function (a, b) { return b.score - a.score; }).slice(0, 2);
      $('.qr-callout-text', quiz).innerHTML = top.length ? 'Where your load is heaviest right now: <strong>' + top.map(function (d) { return esc(d.name); }).join('</strong> and <strong>') + '</strong>.' : 'Your emotional load appears fairly balanced across mind, mood, body, and connection.';
      show(sR);
      setTimeout(function () { $$('.qr-track i', quiz).forEach(function (el) { el.style.width = el.dataset.w + '%'; }); }, 60);
    }
    var toastT, toast = function (msg) { var t = $('.qr-toast', quiz); t.textContent = msg; t.classList.add('on'); clearTimeout(toastT); toastT = setTimeout(function () { t.classList.remove('on'); }, 3000); };
    $('.quiz-start', quiz).onclick = function () { ans = []; i = 0; render(); show(sQ); };
    $$('.quiz-opts button', quiz).forEach(function (b, k) {
      b.onclick = function () {
        ans[i] = k; render();
        setTimeout(function () { if (i < Q.length - 1) { i++; render(); } else { $('.quiz-bar i', quiz).style.width = '100%'; result(); } }, 220);
      };
    });
    $('.quiz-back', quiz).onclick = function () { if (i > 0) { i--; render(); } };
    $('.quiz-again', quiz).onclick = function () { show(sIntro); };
    /* WELCOME20: copy to clipboard */
    $('.qr-code', quiz).onclick = function () {
      var done = function () { toast('Copied code WELCOME20 (20% OFF)'); }, fail = function () { toast('Use code WELCOME20 at checkout'); };
      if (navigator.clipboard && navigator.clipboard.writeText) navigator.clipboard.writeText('WELCOME20').then(done, fail); else fail();
    };
  })();

  /* =====================================================================
     2. Therapist filter (concern, language, fee)
     ===================================================================== */
  var tGrid = $('#tGrid');
  if (tGrid && $('#fConcern')) (function () {
    var cards = $$('.t-card', tGrid), fc = $('#fConcern'), fl = $('#fLang'), ff = $('#fFee'), count = $('#tCount'), empty = $('#tEmpty');
    function apply() {
      var n = 0;
      cards.forEach(function (c) {
        var ok = (!fc.value || (',' + c.dataset.concerns + ',').indexOf(',' + fc.value + ',') > -1) &&
          (!fl.value || (',' + c.dataset.langs + ',').indexOf(',' + fl.value + ',') > -1) &&
          (!ff.value || +c.dataset.fee <= +ff.value);
        c.hidden = !ok; if (ok) n++;
      });
      count.textContent = n === cards.length ? 'Choose your Therapist & Book a Session' : 'Showing ' + n + ' of ' + cards.length + ' therapists';
      empty.hidden = n > 0;
    }
    [fc, fl, ff].forEach(function (s) { s.addEventListener('change', apply); });
    $$('.f-reset').forEach(function (b) { b.onclick = function () { fc.value = fl.value = ff.value = ''; apply(); }; });
    var want = new URLSearchParams(location.search).get('concern');
    if (want && $('option[value="' + want.replace(/"/g, '') + '"]', fc)) fc.value = want;
    apply();
  })();

  /* =====================================================================
     3. Calendar (shared by profile pages and the booking flow)
     ===================================================================== */
  var DOW = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'], MON = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
  var iso = function (d) { return d.getFullYear() + '-' + ('0' + (d.getMonth() + 1)).slice(-2) + '-' + ('0' + d.getDate()).slice(-2); };
  var nice = function (s) { var p = s.split('-'), d = new Date(+p[0], p[1] - 1, +p[2]); return DOW[d.getDay()] + ', ' + d.getDate() + ' ' + MON[d.getMonth()]; };
  var t12 = function (t) { var h = +t.split(':')[0]; return (h % 12 || 12) + ':' + t.split(':')[1] + (h < 12 ? ' am' : ' pm'); };
  /* Live calendar. source() returns the api/slots query, e.g. "t=tanya-chadha". */
  function calendar(box, state, onChange, source, openFirstDay) {
    var days = null, failed = false, asked = 0;
    function render() {
      if (failed) { box.innerHTML = '<p class="msg err">We couldn\'t load the calendar. <button type="button" class="textlink" data-retry>Try again</button> or <a class="textlink" target="_blank" rel="noopener" href="' + wa('Hi HealTalks, I would like to book a session.') + '">message us on WhatsApp</a>.</p>'; return; }
      if (!days) { box.innerHTML = '<p class="cal-label" role="status">Checking available times…</p>'; return; }
      if (!Object.keys(days).length) { box.innerHTML = '<p class="msg">No online slots are open in the next ' + HT.slotDays + ' days. <a class="textlink" target="_blank" rel="noopener" href="' + wa('Hi HealTalks, I would like to book a session. Which times are available?') + '">Ask us on WhatsApp</a> and we will help you find a time.</p>'; return; }
      var html = '<p class="cal-label">Pick a day</p><div class="cal-days">', d = new Date(Date.now() + (new Date().getTimezoneOffset() + 330) * 60000); /* today in India */
      for (var k = 1; k <= HT.slotDays; k++) {
        var x = new Date(d.getFullYear(), d.getMonth(), d.getDate() + k), id = iso(x);
        html += '<button type="button" data-d="' + id + '"' + (days[id] ? '' : ' disabled') + (id === state.date ? ' class="sel" aria-pressed="true"' : '') + '><small>' + DOW[x.getDay()] + '</small><b>' + x.getDate() + '</b><small>' + MON[x.getMonth()] + '</small></button>';
      }
      html += '</div>';
      if (state.date) html += '<p class="cal-label">Pick a time (IST)</p><div class="cal-times">' + days[state.date].map(function (t) { return '<button type="button" data-t="' + t + '"' + (t === state.time ? ' class="sel" aria-pressed="true"' : '') + '>' + t12(t) + '</button>'; }).join('') + '</div>';
      box.innerHTML = html;
    }
    function load() {
      var mine = ++asked; days = null; failed = false; render();
      return fetch(ROOT + 'api/slots?' + source(), { cache: 'no-store' })
        .then(function (r) { if (!r.ok) throw new Error(r.status); return r.json(); })
        .then(function (j) {
          if (mine !== asked) return;
          days = j.days;
          if (openFirstDay && !state.date) state.date = Object.keys(days)[0] || ''; /* show times without a tap */
          if (!days[state.date]) state.date = state.time = '';
          else if (days[state.date].indexOf(state.time) < 0) state.time = '';
        })
        .catch(function () { if (mine === asked) { failed = true; state.date = state.time = ''; } })
        .then(function () { if (mine === asked) { render(); onChange(); } });
    }
    box.addEventListener('click', function (e) {
      var b = e.target.closest('button'); if (!b) return;
      if ('retry' in b.dataset) { load(); return; }
      if (b.dataset.d) { state.date = b.dataset.d; if (days[state.date].indexOf(state.time) < 0) state.time = ''; }
      if (b.dataset.t) state.time = b.dataset.t;
      var key = b.dataset.d ? '[data-d="' + b.dataset.d + '"]' : '[data-t="' + b.dataset.t + '"]';
      render(); var again = $(key, box); if (again) again.focus({ preventScroll: true });
      onChange();
    });
    return { load: load };
  }

  /* booking page: move an appointment or schedule the next session of a package */
  $$('[data-slot-form]').forEach(function (form) {
    var st = { date: '', time: '' }, btn = $('[type=submit]', form);
    var cal = calendar($('[data-slot-cal]', form), st, function () {
      form.elements.date.value = st.date; form.elements.time.value = st.time;
      btn.disabled = !(st.date && st.time);
    }, function () { return form.dataset.slotForm; });
    form.closest('details').addEventListener('toggle', function () { if (this.open) cal.load(); });
  });

  /* profile page: the therapist's own calendar */
  $$('[data-cal]').forEach(function (box) {
    var st = { date: '', time: '' }, go = $('[data-cal-go="' + box.dataset.cal + '"]'), modes = $$('input[name=format]');
    function link() {
      var mode = modes.filter(function (m) { return m.checked; })[0];
      go.href = ROOT + 'book?t=' + box.dataset.cal + (mode ? '&format=' + mode.value : '') + (st.date && st.time ? '&date=' + st.date + '&time=' + st.time : '');
    }
    modes.forEach(function (m) { m.addEventListener('change', link); });
    var cal = calendar(box, st, link, function () { return 't=' + box.dataset.cal; }, true);
    cal.load();
  });

  /* =====================================================================
     4. Booking flow: therapist → session → slot → details and payment
     ===================================================================== */
  var book = $('#bookFlow');
  if (book) (function () {
    var qs = new URLSearchParams(location.search);
    var st = { who: '', plan: 'single', format: qs.get('format') === 'Audio-only' ? 'Audio-only' : 'Video', date: qs.get('date') || '', time: qs.get('time') || '', coupon: false, consent: false };
    var w = qs.get('t'); if (w === 'discovery' || HT.byslug(w)) st.who = w;
    if (qs.get('plan') && HT.packages.some(function (p) { return p.id === qs.get('plan'); })) st.plan = qs.get('plan');
    var step = st.who ? (st.date && st.time ? 2 : 1) : 0;
    var panels = $$('[data-step]', book), steps = $$('.stepper li', book);
    var isDisc = function () { return st.who === 'discovery'; };
    var plan = function () { return HT.packages.filter(function (p) { return p.id === st.plan; })[0]; };
    function price() {
      if (isDisc()) return { base: HT.discovery.price, total: HT.discovery.price, off: 0 };
      var t = HT.byslug(st.who); if (!t) return null;
      var p = plan(), base = t.fee * p.sessions, off = p.off;
      if (p.id === 'single' && st.coupon) off = HT.coupon.percent;
      return { base: base, total: Math.round(base * (100 - off) / 100), off: off };
    }

    /* step 1 */
    var whoBox = $('#bWho');
    whoBox.innerHTML = HT.therapists.map(function (t) {
      return '<button type="button" class="opt" data-who="' + t.slug + '">' + (t.photo ? '<img src="' + ROOT + t.photo + '" alt="">' : '<span class="mono">' + t.initials + '</span>') +
        '<span><b>' + esc(t.name) + '</b><small>' + esc(t.role) + '</small></span><span class="price">' + HT.inr(t.fee) + '<s style="text-decoration:none">per session</s></span></button>';
    }).join('') + '<button type="button" class="opt" data-who="discovery"><span class="mono">?</span><span><b>Not sure who fits? Start with a 15-minute Discovery Call</b><small>Talk to our Clinical Lead or Counselling Psychologist, ask your questions and get matched.</small></span><span class="price">' + HT.fee(HT.discovery.price) + '</span></button>';
    whoBox.addEventListener('click', function (e) { var b = e.target.closest('[data-who]'); if (!b) return; st.who = b.dataset.who; if (isDisc()) st.coupon = false; draw(); cal.load(); });

    /* step 2 */
    var planBox = $('#bPlan');
    planBox.addEventListener('click', function (e) {
      var b = e.target.closest('[data-plan]'); if (b) { st.plan = b.dataset.plan; if (st.plan !== 'single') st.coupon = false; draw(); }
      var f = e.target.closest('[data-format]'); if (f) { st.format = f.dataset.format; draw(); }
    });
    function drawPlans() {
      var h = '';
      if (isDisc()) {
        h = '<div class="opt sel" style="cursor:default"><span class="mono">15</span><span><b>15-Minute Discovery Call</b><small>With Dr. Saachi Arora or Tanya Chadha. Free, one call per new client.</small></span></div>';
      } else {
        var t = HT.byslug(st.who);
        h = HT.packages.map(function (p) {
          var base = t.fee * p.sessions, tot = Math.round(base * (100 - p.off) / 100);
          return '<button type="button" class="opt' + (st.plan === p.id ? ' sel' : '') + '" data-plan="' + p.id + '"><span class="mono">' + p.sessions + '×</span><span><b>' + p.name + (p.off ? '<span class="save">Save ' + p.off + '%</span>' : '') + '</b><small>' + p.note + '</small></span><span class="price">' + (p.off ? '<s>' + HT.inr(base) + '</s>' : '') + HT.inr(tot) + '</span></button>';
        }).join('');
      }
      h += '<p class="cal-label">How would you like to meet?</p><div class="opts two">' + ['Video', 'Audio-only'].map(function (f) {
        return '<button type="button" class="opt' + (st.format === f ? ' sel' : '') + '" data-format="' + f + '" style="grid-template-columns:1fr"><span><b>' + f + '</b><small>' + (f === 'Video' ? 'Face to face over a secure, private link.' : 'Camera off, for extra privacy at home.') + '</small></span></button>';
      }).join('') + '</div>';
      planBox.innerHTML = h;
    }

    /* step 3 */
    var cal = calendar($('#bCal'), st, function () { if (step === 3 && !(st.date && st.time)) step = 2; draw(); }, function () { return 't=' + st.who; });

    /* step 4 */
    var cIn = $('#bCoupon'), cMsg = $('#bCouponMsg'), consent = $('#bConsent'), consent2 = $('#bConsent2');
    $('#bCouponBtn').onclick = function () {
      var v = cIn.value.trim().toUpperCase();
      if (!v) { st.coupon = false; cMsg.hidden = true; }
      else if (v !== HT.coupon.code) { st.coupon = false; cMsg.hidden = false; cMsg.className = 'msg err'; cMsg.textContent = 'That code isn\'t recognised.'; }
      else if (isDisc() || st.plan !== 'single') { st.coupon = false; cMsg.hidden = false; cMsg.className = 'msg err'; cMsg.textContent = 'WELCOME20 applies to a first single session. Packages already include their saving.'; }
      else { st.coupon = true; cMsg.hidden = false; cMsg.className = 'msg'; cMsg.textContent = 'WELCOME20 applied: 20% off your first session. Valid once per new client.'; }
      draw();
    };
    consent.checked = consent2.checked = false; /* always start un-ticked */
    consent.onchange = consent2.onchange = function () { st.consent = consent.checked && consent2.checked; draw(); };

    /* age decides whether a guardian is needed (14-17) or the booking can't be made (under 14). The server checks again. */
    var dob = $('#bDob'), guardian = $('#bGuardian');
    function age() {
      var p = dob.value.split('-'); if (p.length !== 3 || +p[0] < 1900) return null;
      var n = new Date(), y = n.getFullYear() - p[0]; if (n.getMonth() + 1 < +p[1] || (n.getMonth() + 1 === +p[1] && n.getDate() < +p[2])) y--;
      return y;
    }
    function checkAge() {
      var a = age(), minor = a !== null && a >= 14 && a < 18, young = a !== null && a < 14;
      guardian.hidden = guardian.disabled = !minor;
      $('#bYoung').hidden = !young; dob.setCustomValidity(young ? 'Clients must be 14 or older.' : '');
      $('#bAge').textContent = a !== null && a >= 0 ? 'Age: ' + a : '';
      notes();
    }
    function notes() {
      var minor = !guardian.hidden;
      $('#bMinorNote').hidden = !minor; $('#bFreeNote').hidden = minor || !isDisc(); $('#bNote').hidden = minor || isDisc();
    }
    dob.addEventListener('input', checkAge); dob.addEventListener('change', checkAge); checkAge();

    function label() {
      if (isDisc()) return '15-Minute Discovery Call';
      var p = plan(); return p.name + (p.sessions > 1 ? ' (' + p.sessions + ' × 50 min)' : ' (50 min)');
    }
    function summaryText() {
      var pr = price();
      return 'Hi HealTalks, I would like to book:\n• ' + (isDisc() ? 'Discovery Call with the clinical team' : 'Therapist: ' + HT.byslug(st.who).name) + '\n• ' + label() + '\n• Format: ' + st.format + '\n• Preferred time: ' + nice(st.date) + ', ' + t12(st.time) + ' IST' + '\n• Amount: ' + HT.fee(pr.total) + (st.coupon ? ' (WELCOME20 applied)' : '');
    }
    function draw() {
      $$('[data-who]', whoBox).forEach(function (b) { b.classList.toggle('sel', b.dataset.who === st.who); });
      if (st.who) drawPlans();
      var ok = [!!st.who, !!st.who, !!(st.date && st.time), st.consent];
      panels.forEach(function (p, k) { p.hidden = k !== step; });
      steps.forEach(function (li, k) { li.className = k === step ? 'on' : (k < step ? 'done' : ''); });
      $$('[data-next]', book).forEach(function (b) { b.disabled = !ok[step]; });
      var pay = $('#bPay'), req = $('#bWa');
      pay.disabled = !st.consent || busy;
      pay.classList.toggle('btn-primary', st.consent); pay.classList.toggle('btn-ghost', !st.consent);
      $('#bPayText').textContent = HT.onlinePayments && !isDisc() ? 'Continue to secure payment' : 'Confirm booking';
      notes();
      /* summary */
      var pr = price(), t = HT.byslug(st.who);
      $('#sWho').textContent = isDisc() ? 'Clinical team (Discovery Call)' : (t ? t.name : 'Not chosen yet');
      $('#sPlan').textContent = st.who ? label() : '—';
      $('#sFormat').textContent = st.who ? st.format : '—';
      $('#sSlot').textContent = st.date && st.time ? nice(st.date) + ', ' + t12(st.time) : '—';
      $('#sOff').textContent = pr && pr.off ? '−' + pr.off + '%' + (st.coupon ? ' (WELCOME20)' : '') : '—';
      $('#sTotal').textContent = pr ? HT.fee(pr.total) : '—';
      $('#sNote').textContent = !st.who ? 'Choose a therapist to see your fee.' : isDisc() ? 'Free, one call per new client.' :
        plan().sessions > 1 ? 'You pick the first slot now and book the rest one at a time within ' + plan().days + ' days.' : 'One 50-minute session. No auto-renewal.';
      if (st.who && st.date && st.time) req.href = wa(summaryText());
    }
    book.addEventListener('click', function (e) {
      if (e.target.closest('[data-next]')) { $('#bSlotMsg').hidden = true; step = Math.min(3, step + 1); draw(); book.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
      if (e.target.closest('[data-prev]') && !busy) { step = Math.max(0, step - 1); draw(); book.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
    });

    /* online payments off (HT.onlinePayments): the server confirms the booking at once and returns its page.
       pay: the server holds the slot and sets the amount, Razorpay takes the payment, the server verifies it */
    var busy = false, last = '', msg = $('#bMsg'), form = $('#bForm');
    function say(text, err) { msg.hidden = !text; msg.className = 'msg' + (err ? ' err' : ''); msg.textContent = text || ''; }
    function free(text, err) { busy = false; say(text, err); draw(); }
    function post(path, body) {
      return fetch(ROOT + 'api/' + path, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(body) })
        .then(function (r) { return r.json().catch(function () { return {}; }).then(function (j) { if (!r.ok) { var e = new Error(j.error || 'Something went wrong. Please try again.'); e.status = r.status; throw e; } return j; }); },
          function () { throw new Error('We couldn\'t reach the booking system. Please check your connection and try again.'); });
    }
    function razorpayReady() {
      if (window.Razorpay) return Promise.resolve();
      return new Promise(function (ok, no) {
        var s = document.createElement('script'); s.src = 'https://checkout.razorpay.com/v1/checkout.js';
        s.onload = ok; s.onerror = function () { s.remove(); no(new Error('The payment window couldn\'t load. Please check your connection and try again.')); };
        document.head.appendChild(s);
      });
    }
    function verify(res, tries) {
      say('Payment received. Confirming your appointment…');
      return post('verify', res).then(function (v) { location.href = ROOT + v.url; }, function (e) {
        if (tries > 0) return new Promise(function (r) { setTimeout(r, 2000); }).then(function () { return verify(res, tries - 1); });
        /* paid but unconfirmed: keep the button off so nobody pays twice */
        say('Your payment went through, but we couldn\'t confirm the appointment on screen. Please don\'t pay again. Check your email, or message us on WhatsApp with payment ID ' + res.razorpay_payment_id + '.', true);
      });
    }
    form.addEventListener('submit', function (e) {
      e.preventDefault(); if (busy || !st.consent) return;
      var f = form.elements, client = { name: f.name.value.trim(), email: f.email.value.trim(), phone: f.phone.value.trim() };
      busy = true; draw(); say(HT.onlinePayments && !isDisc() ? 'Holding your slot…' : 'Confirming your booking…');
      (HT.onlinePayments && !isDisc() ? razorpayReady() : Promise.resolve()).catch(function (err) { return err; }).then(function (loadErr) {
        var details = {}; ['dob', 'city', 'ec_name', 'ec_relation', 'ec_phone'].concat(guardian.disabled ? [] : ['g_name', 'g_relation', 'g_email', 'g_phone', 'ec2_name', 'ec2_phone']).forEach(function (k) { details[k] = f[k].value.trim(); });
        return post('book', Object.assign(details, {
          who: st.who, plan: isDisc() ? 'discovery' : st.plan, format: st.format, date: st.date, time: st.time, coupon: st.coupon ? HT.coupon.code : '',
          name: client.name, email: client.email, phone: client.phone, consent: consent.checked, consent_data: consent2.checked, expected: price().total, replace: last
        })).then(function (o) {
          if (o.url) { location.href = ROOT + o.url; return; }
          last = o.token;
          if (o.demo) return verify({ razorpay_order_id: o.order, razorpay_payment_id: 'demo' }, 0);
          if (loadErr) throw loadErr;
          say('Your slot is held for 15 minutes while you pay.');
          var paid = false;
          var rz = new window.Razorpay({
            key: o.key, order_id: o.order, amount: o.amount, currency: 'INR', name: 'HealTalks', description: label(),
            prefill: { name: client.name, email: client.email, contact: client.phone }, theme: { color: '#134E4A' }, timeout: o.holdSeconds - 60,
            handler: function (res) { paid = true; verify(res, 3); },
            modal: { ondismiss: function () { if (!paid) free('Payment wasn\'t completed. Your slot is held for a few more minutes, so you can try again.', true); } }
          });
          rz.open();
        });
      }).catch(function (err) {
        free(err.message, true);
        if (err.status === 409) { step = 2; $('#bSlotMsg').hidden = false; $('#bSlotMsg').textContent = err.message; cal.load(); }
      });
    });
    if (st.who) cal.load();
    draw();
  })();

  /* =====================================================================
     5. Forms
     ===================================================================== */
  function fields(form) {
    var out = [];
    $$('input,select,textarea', form).forEach(function (f) {
      if (!f.name || f.type === 'checkbox' || !f.value.trim()) return;
      out.push([f.getAttribute('data-label') || f.name, f.value.trim()]);
    });
    return out;
  }
  var asText = function (rows) { return rows.map(function (r) { return r[0] + ': ' + r[1]; }).join('\n'); };

  /* Join as a therapist → CRM webhook when configured, WhatsApp to the clinical team otherwise */
  var join = $('#joinForm');
  if (join) join.addEventListener('submit', function (e) {
    e.preventDefault();
    var rows = fields(join), msg = $('#joinMsg'), btn = $('button[type=submit]', join);
    msg.hidden = false; msg.className = 'msg';
    if (HT.crmEndpoint) {
      btn.disabled = true; msg.textContent = 'Sending your application…';
      var body = { source: 'healtalks.co/join', submittedAt: new Date().toISOString() };
      rows.forEach(function (r) { body[r[0]] = r[1]; });
      fetch(HT.crmEndpoint, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(body) })
        .then(function (r) { if (!r.ok) throw new Error(r.status); join.reset(); msg.textContent = 'Thank you. Your application has reached our clinical team, and we will write to you after reviewing it.'; })
        .catch(function () { msg.className = 'msg err'; msg.innerHTML = 'We couldn\'t send that just now. Please <a class="textlink" target="_blank" rel="noopener" href="' + wa('Therapist application\n\n' + asText(rows)) + '">send it on WhatsApp</a> instead.'; })
        .then(function () { btn.disabled = false; });
    } else {
      window.open(wa('Therapist application\n\n' + asText(rows)), '_blank', 'noopener');
      msg.textContent = 'WhatsApp has opened with your application filled in. Press send there to submit it to our clinical team.';
    }
  });

  /* HR / corporate inquiry (Services page) → CRM webhook when configured, WhatsApp otherwise */
  var hr = $('#hrForm');
  /* "Book a 15-Minute HR Discovery Call" buttons: jump to the form with that option chosen */
  $$('[data-hr-call]').forEach(function (b) {
    b.addEventListener('click', function () {
      var need = $('#hNeed'); if (need) need.value = '15-minute HR Discovery Call';
      setTimeout(function () { var n = $('#hName'); if (n) n.focus({ preventScroll: true }); }, 600);
    });
  });
  /* arriving from "Book a 15-Minute HR Discovery Call" on another page (/corporate-inquiry#call) */
  if (hr && location.hash === '#call') { var nd = $('#hNeed'); if (nd) nd.value = '15-minute HR Discovery Call'; }
  if (hr) hr.addEventListener('submit', function (e) {
    e.preventDefault();
    var rows = fields(hr), msg = $('#hrMsg'), btn = $('button[type=submit]', hr), text = 'Corporate wellbeing inquiry\n\n' + asText(rows);
    msg.hidden = false; msg.className = 'msg';
    if (HT.crmEndpoint) {
      btn.disabled = true; msg.textContent = 'Sending your inquiry…';
      var body = { source: 'healtalks.co/corporate-inquiry', submittedAt: new Date().toISOString() };
      rows.forEach(function (r) { body[r[0]] = r[1]; });
      fetch(HT.crmEndpoint, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(body) })
        .then(function (r) { if (!r.ok) throw new Error(r.status); hr.reset(); msg.textContent = 'Thank you. Our corporate wellbeing team will get back to you within two working days.'; })
        .catch(function () { msg.className = 'msg err'; msg.innerHTML = 'We couldn\'t send that just now. Please <a class="textlink" target="_blank" rel="noopener" href="' + wa(text) + '">send it on WhatsApp</a> instead.'; })
        .then(function () { btn.disabled = false; });
    } else {
      window.open(wa(text), '_blank', 'noopener');
      msg.textContent = 'WhatsApp has opened with your inquiry filled in. Press send there to reach our corporate wellbeing team.';
    }
  });

  /* Contact → the visitor's own WhatsApp or email app */
  var contact = $('#contactForm');
  if (contact) contact.addEventListener('submit', function (e) {
    e.preventDefault();
    var rows = fields(contact), via = (e.submitter && e.submitter.value) || 'whatsapp', msg = $('#contactMsg');
    if (via === 'email') location.href = 'mailto:' + HT.email + '?subject=' + encodeURIComponent('Enquiry from healtalks.co') + '&body=' + encodeURIComponent(asText(rows));
    else window.open(wa('Hi HealTalks,\n\n' + asText(rows)), '_blank', 'noopener');
    msg.hidden = false; msg.textContent = (via === 'email' ? 'Your email app' : 'WhatsApp') + ' has opened with your message filled in. Press send there to reach us.';
  });
})();
