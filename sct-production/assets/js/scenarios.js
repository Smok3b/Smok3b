(function () {
  document.documentElement.classList.add("sct-js");

  var panel = document.querySelector(".sct-scenario-detail");
  var list = document.querySelector(".sct-scenario-track");
  if (!panel || !list) {
    return;
  }

  var buttons = Array.prototype.slice.call(list.querySelectorAll(".sct-scenario"));
  var titleEl = document.getElementById("sct-sc-title");
  var descEl = document.getElementById("sct-sc-desc");
  var questionEl = document.getElementById("sct-sc-question");
  var rm = window.matchMedia("(prefers-reduced-motion: reduce)");
  var detailAnimation = null;

  function indicator() {
    var active = list.querySelector('[aria-pressed="true"]');
    if (!active) {
      return;
    }
    list.style.setProperty("--indicator-y", active.offsetTop + "px");
    list.style.setProperty("--indicator-height", active.offsetHeight + "px");
    list.classList.add("motion-ready");
  }

  function measure() {
    panel.style.minHeight = "";
    var copy = panel.cloneNode(true);
    copy.removeAttribute("aria-live");
    copy.setAttribute("aria-hidden", "true");
    copy.querySelectorAll("[id]").forEach(function (node) {
      node.removeAttribute("id");
    });
    copy.style.position = "absolute";
    copy.style.visibility = "hidden";
    copy.style.pointerEvents = "none";
    copy.style.width = panel.getBoundingClientRect().width + "px";
    copy.style.height = "auto";
    copy.style.minHeight = "0";
    copy.style.left = "0";
    copy.style.top = "0";
    panel.parentNode.appendChild(copy);

    var max = 0;
    buttons.forEach(function (button) {
      copy.querySelector("h3").textContent = button.getAttribute("data-title") || "";
      copy.querySelector("p").textContent = button.getAttribute("data-description") || "";
      copy.querySelector("strong").textContent = button.getAttribute("data-question") || "";
      max = Math.max(max, copy.getBoundingClientRect().height);
    });
    copy.remove();
    panel.style.minHeight = Math.ceil(max) + "px";
    indicator();
  }

  function select(button) {
    if (!button || button.getAttribute("aria-pressed") === "true") {
      return;
    }
    buttons.forEach(function (item) {
      item.setAttribute("aria-pressed", String(item === button));
    });
    if (titleEl) {
      titleEl.textContent = button.getAttribute("data-title") || "";
    }
    if (descEl) {
      descEl.textContent = button.getAttribute("data-description") || "";
    }
    if (questionEl) {
      questionEl.textContent = button.getAttribute("data-question") || "";
    }
    indicator();
    if (detailAnimation) {
      detailAnimation.cancel();
    }
    if (!rm.matches && typeof panel.animate === "function") {
      detailAnimation = panel.animate([{ opacity: 0.42 }, { opacity: 1 }], {
        duration: 230,
        easing: "ease-out",
      });
    }
  }

  buttons.forEach(function (button) {
    button.addEventListener("click", function () {
      select(button);
    });
  });

  measure();
  window.addEventListener("resize", function () {
    measure();
  });
  if (document.fonts && document.fonts.ready) {
    document.fonts.ready.then(function () {
      if (panel.isConnected) {
        measure();
      }
    });
  }
  if (typeof ResizeObserver === "function") {
    var observer = new ResizeObserver(function () {
      measure();
    });
    observer.observe(panel.parentNode);
  }
  rm.addEventListener("change", function () {
    if (rm.matches && detailAnimation) {
      detailAnimation.cancel();
    }
    indicator();
  });
})();
