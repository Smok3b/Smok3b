(function () {
  var root = document.querySelector(".sct-portfolio");
  if (!root) {
    return;
  }

  var track = root.querySelector("[data-sct-portfolio-track]");
  if (!track) {
    return;
  }

  var rm = window.matchMedia("(prefers-reduced-motion: reduce)");
  var hover = false;
  var focus = false;
  var touching = false;
  var timer = null;
  var INTERVAL = 4500;

  function stepWidth() {
    var first = track.firstElementChild;
    if (!first) {
      return track.clientWidth;
    }
    var style = window.getComputedStyle(track);
    var gap = parseFloat(style.columnGap || style.gap || "12") || 12;
    return first.getBoundingClientRect().width + gap;
  }

  function move(dir) {
    var max = Math.max(0, track.scrollWidth - track.clientWidth);
    var left = track.scrollLeft;
    var nextLeft;
    if (dir > 0 && left >= max - 2) {
      nextLeft = 0;
    } else if (dir < 0 && left <= 2) {
      nextLeft = max;
    } else {
      nextLeft = left + dir * stepWidth();
    }
    track.scrollTo({
      left: nextLeft,
      behavior: rm.matches ? "instant" : "smooth",
    });
  }

  function stopTimer() {
    if (timer) {
      window.clearInterval(timer);
      timer = null;
    }
  }

  function canAutoplay() {
    return !rm.matches && !hover && !focus && !touching && !document.hidden;
  }

  function startTimer() {
    stopTimer();
    if (rm.matches) {
      return;
    }
    timer = window.setInterval(function () {
      if (canAutoplay()) {
        move(1);
      }
    }, INTERVAL);
  }

  track.addEventListener("mouseenter", function () {
    hover = true;
  });
  track.addEventListener("mouseleave", function () {
    hover = false;
  });
  track.addEventListener("focusin", function () {
    focus = true;
  });
  track.addEventListener("focusout", function () {
    focus = false;
  });

  // Pause autoplay while the user is swiping/dragging; resume after touch ends.
  track.addEventListener(
    "touchstart",
    function () {
      touching = true;
    },
    { passive: true }
  );
  track.addEventListener(
    "touchend",
    function () {
      touching = false;
    },
    { passive: true }
  );
  track.addEventListener(
    "touchcancel",
    function () {
      touching = false;
    },
    { passive: true }
  );

  track.addEventListener("keydown", function (event) {
    if (event.key === "ArrowLeft") {
      event.preventDefault();
      move(-1);
    } else if (event.key === "ArrowRight") {
      event.preventDefault();
      move(1);
    }
  });

  document.addEventListener("visibilitychange", function () {
    if (document.hidden) {
      stopTimer();
    } else {
      startTimer();
    }
  });

  function onReducedMotionChange() {
    if (rm.matches) {
      stopTimer();
    } else {
      startTimer();
    }
  }

  if (typeof rm.addEventListener === "function") {
    rm.addEventListener("change", onReducedMotionChange);
  } else if (typeof rm.addListener === "function") {
    rm.addListener(onReducedMotionChange);
  }

  startTimer();
})();
