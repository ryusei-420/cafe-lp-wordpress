(function () {
  const header = document.getElementById("header");
  const navToggle = document.getElementById("navToggle");
  const nav = document.getElementById("nav");
  const tabs = document.querySelectorAll(".menu-tab");
  const panels = document.querySelectorAll(".menu-panel");
  const form = document.getElementById("reserveForm");
  const success = document.getElementById("reserveSuccess");

  // Header scroll state
  function onScroll() {
    header.classList.toggle("scrolled", window.scrollY > 40);
  }
  window.addEventListener("scroll", onScroll, { passive: true });
  onScroll();

  // Mobile nav
  navToggle.addEventListener("click", () => {
    const open = nav.classList.toggle("open");
    navToggle.classList.toggle("open", open);
    navToggle.setAttribute("aria-expanded", String(open));
    navToggle.setAttribute("aria-label", open ? "メニューを閉じる" : "メニューを開く");
  });

  nav.querySelectorAll("a").forEach((link) => {
    link.addEventListener("click", () => {
      nav.classList.remove("open");
      navToggle.classList.remove("open");
      navToggle.setAttribute("aria-expanded", "false");
    });
  });

  // menu tabs
  
  tabs.forEach((tab) => {

    tab.addEventListener("click", () => {

      const id = tab.dataset.tab;

      tabs.forEach((t) => {
        t.classList.toggle("active", t === tab);
        t.setAttribute("aria-selected", String(t === tab));
      });

      panels.forEach((panel) => {
        const match = panel.id === `panel-${id}`;
        panel.classList.toggle("active", match);
        panel.hidden = !match;
      });
    });
  });

  // Scroll reveal
  const revealEls = document.querySelectorAll(".reveal");
  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add("visible");
          observer.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.12, rootMargin: "0px 0px -40px 0px" }
  );
  revealEls.forEach((el) => observer.observe(el));

  // Reserve form (demo) — 定休日・営業時間・当日1時間前まで
  const CLOSED_WEEKDAY = 1; // 月曜
  const SAME_DAY_LEAD_MS = 60 * 60 * 1000;
  const dateInput = document.getElementById("date");
  const timeInput = document.getElementById("time");
  const dateHint = document.getElementById("dateHint");
  const timeHint = document.getElementById("timeHint");

  function formatDateLocal(d) {
    const y = d.getFullYear();
    const m = String(d.getMonth() + 1).padStart(2, "0");
    const day = String(d.getDate()).padStart(2, "0");
    return `${y}-${m}-${day}`;
  }

  function formatTimeFromDate(d) {
    const h = String(d.getHours()).padStart(2, "0");
    const m = String(d.getMinutes()).padStart(2, "0");
    return `${h}:${m}`;
  }

  function isOpenDay(d) {
    return d.getDay() !== CLOSED_WEEKDAY;
  }

  function getBusinessHours(weekday) {
    if (weekday === 0 || weekday === 6) {
      return { open: "09:00", close: "19:00" };
    }
    return { open: "08:00", close: "18:00" };
  }

  function visitDateTime(dateStr, timeStr) {
    const [h, m] = timeStr.split(":").map(Number);
    const d = new Date(dateStr + "T00:00:00");
    d.setHours(h, m, 0, 0);
    return d;
  }

  function roundUpTo15Minutes(d) {
    const rounded = new Date(d);
    const mins = rounded.getMinutes();
    const remainder = mins % 15;
    if (remainder !== 0) {
      rounded.setMinutes(mins + (15 - remainder), 0, 0);
    } else {
      rounded.setSeconds(0, 0);
    }
    return rounded;
  }

  function nextOpenDay(from = new Date()) {
    const d = new Date(from.getFullYear(), from.getMonth(), from.getDate());
    d.setDate(d.getDate() + 1);
    while (!isOpenDay(d)) {
      d.setDate(d.getDate() + 1);
    }
    return d;
  }

  function earliestBookableVisit(dateStr) {
    const picked = new Date(dateStr + "T12:00:00");
    const { open, close } = getBusinessHours(picked.getDay());
    const openDt = visitDateTime(dateStr, open);
    const closeDt = visitDateTime(dateStr, close);
    let minDt = openDt;

    if (dateStr === formatDateLocal(new Date())) {
      const lead = new Date(Date.now() + SAME_DAY_LEAD_MS);
      minDt = lead > openDt ? roundUpTo15Minutes(lead) : openDt;
    }

    if (minDt > closeDt) return null;
    return minDt;
  }

  function hasBookableSlotsOn(d) {
    if (!isOpenDay(d)) return false;
    return earliestBookableVisit(formatDateLocal(d)) !== null;
  }

  function firstBookableDate() {
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    if (hasBookableSlotsOn(today)) return today;
    return nextOpenDay(today);
  }

  function lastBookableDate() {
    const d = new Date();
    d.setHours(0, 0, 0, 0);
    d.setMonth(d.getMonth() + 1);
    return d;
  }

  function updateTimeConstraints() {
    if (!dateInput || !timeInput || !dateInput.value) return;

    const dateStr = dateInput.value;
    const picked = new Date(dateStr + "T12:00:00");
    const { close } = getBusinessHours(picked.getDay());
    const earliest = earliestBookableVisit(dateStr);
    const isToday = dateStr === formatDateLocal(new Date());

    if (!earliest) {
      timeInput.disabled = true;
      timeInput.value = "";
      timeInput.removeAttribute("min");
      timeInput.removeAttribute("max");
      if (timeHint) {
        timeHint.textContent = "この日は予約可能な時間帯がありません。";
      }
      return;
    }

    timeInput.disabled = false;
    const minStr = formatTimeFromDate(earliest);
    timeInput.min = minStr;
    timeInput.max = close;

    if (!timeInput.value || timeInput.value < minStr || timeInput.value > close) {
      timeInput.value = minStr;
    }

    if (timeHint) {
      timeHint.textContent = isToday
        ? "当日予約は、来店希望時間の1時間前までです。"
        : "";
    }
  }

  function validateReserveDate() {
    if (!dateInput || !dateInput.value) return true;

    const picked = new Date(dateInput.value + "T12:00:00");
    const maxStr = formatDateLocal(lastBookableDate());

    if (dateInput.value > maxStr) {
      dateInput.setCustomValidity("ご予約は本日より1ヶ月先までとなります。");
      if (dateHint) dateHint.textContent = `ご予約可能な日は ${maxStr} までです。`;
      return false;
    }

    if (!isOpenDay(picked)) {
      dateInput.setCustomValidity("月曜は定休日のため、ご予約いただけません。");
      if (dateHint) dateHint.textContent = "月曜は定休日です。火〜日をお選びください。";
      return false;
    }

    if (!hasBookableSlotsOn(picked)) {
      dateInput.setCustomValidity("この日は予約可能な時間帯がありません。別の日をお選びください。");
      if (dateHint) {
        dateHint.textContent = "営業終了が近い、または定休のためご予約いただけません。";
      }
      return false;
    }

    dateInput.setCustomValidity("");
    if (dateHint) dateHint.textContent = "";
    return true;
  }

  function validateReserveTime() {
    if (!timeInput || !dateInput || !dateInput.value || !timeInput.value) return true;

    const dateStr = dateInput.value;
    const timeStr = timeInput.value;
    const picked = new Date(dateStr + "T12:00:00");
    const { open, close } = getBusinessHours(picked.getDay());
    const visit = visitDateTime(dateStr, timeStr);
    const openDt = visitDateTime(dateStr, open);
    const closeDt = visitDateTime(dateStr, close);

    if (visit < openDt || visit > closeDt) {
      timeInput.setCustomValidity("営業時間内のお時間をお選びください。");
      if (timeHint) timeHint.textContent = `営業時間は ${open}〜${close} です。`;
      return false;
    }

    if (dateStr === formatDateLocal(new Date())) {
      const deadline = new Date(Date.now() + SAME_DAY_LEAD_MS);
      if (visit < deadline) {
        timeInput.setCustomValidity(
          "当日のご予約は、来店希望時間の1時間前までとなります。"
        );
        if (timeHint) {
          timeHint.textContent = "来店希望時間は、現在時刻の1時間後以降をお選びください。";
        }
        return false;
      }
    }

    timeInput.setCustomValidity("");
    if (timeHint && dateStr !== formatDateLocal(new Date())) {
      timeHint.textContent = "";
    }
    return true;
  }

  function onReserveDateChange() {
    validateReserveDate();
    updateTimeConstraints();
    validateReserveTime();
  }

  if (dateInput) {
    const first = firstBookableDate();
    dateInput.min = formatDateLocal(first);
    dateInput.max = formatDateLocal(lastBookableDate());
    dateInput.value = dateInput.min;
    dateInput.addEventListener("change", onReserveDateChange);
    dateInput.addEventListener("input", onReserveDateChange);
    updateTimeConstraints();
  }

  if (timeInput) {
    timeInput.addEventListener("change", validateReserveTime);
    timeInput.addEventListener("input", validateReserveTime);
  }

  form.addEventListener("submit", (e) => {
    e.preventDefault();
    updateTimeConstraints();
    const dateOk = validateReserveDate();
    const timeOk = validateReserveTime();

    if (!dateOk) {
      dateInput.reportValidity();
      return;
    }
    if (!timeOk) {
      timeInput.reportValidity();
      return;
    }
    form.hidden = true;
    success.hidden = false;
  });
})();