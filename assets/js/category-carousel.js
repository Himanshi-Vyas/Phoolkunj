/**
 * Horizontal category strip: auto-advance every 5s by one item,
 * pause on hover, loop with smooth scroll, counter sync.
 */
(function () {
  'use strict';

  var INTERVAL_MS = 5000;

  /**
   * Parse horizontal gap from grid/flex computed styles (handles "122px", "12px 24px", etc.).
   * @param {CSSStyleDeclaration} cs
   * @returns {number}
   */
  function parseHorizontalGapPx(cs) {
    var raw = cs.columnGap || cs.gap || '0';
    var token = String(raw).trim().split(/\s+/)[0];
    var px = parseFloat(token);
    return Number.isFinite(px) ? px : 0;
  }

  /**
   * One horizontal step = item width + gap (from computed style). Falls back to measured sibling delta.
   * @param {HTMLElement} container
   * @param {HTMLElement[]} items
   * @returns {number}
   */
  function computeScrollStridePx(container, items) {
    if (!items.length) return 0;
    if (items.length < 2) return items[0].offsetWidth;

    var cs = getComputedStyle(container);
    var gapPx = parseHorizontalGapPx(cs);
    var w = items[0].offsetWidth;
    var strideFromComputed = w + gapPx;

    var measured = items[1].offsetLeft - items[0].offsetLeft;
    if (!Number.isFinite(measured) || measured <= 0) return strideFromComputed;

    // Prefer measured when grid rounds differently; stay close to computed expectation
    if (Math.abs(measured - strideFromComputed) <= 2) return measured;
    return strideFromComputed;
  }

  function maxScrollLeft(container) {
    return Math.max(0, container.scrollWidth - container.clientWidth);
  }

  function allSameRow(items) {
    if (!items.length) return true;
    var top = items[0].offsetTop;
    return items.every(function (el) {
      return el.offsetTop === top;
    });
  }

  /**
   * @param {HTMLElement} container
   * @param {HTMLElement[]} items
   * @param {number} index
   */
  function scrollToIndex(container, items, index, smooth) {
    const behavior = smooth ? 'smooth' : 'auto';
  
    const target = items[index].offsetLeft;
  
    container.scrollTo({
      left: target,
      behavior: behavior
    });
  }

  /**
   * Which category is closest to the visual center of the scrollport (works when grid wraps).
   * @param {HTMLElement} container
   * @param {HTMLElement[]} items
   */
  function nearestIndexByViewport(container, items) {
    var cr = container.getBoundingClientRect();
    var cx = cr.left + cr.width / 2;
    var cy = cr.top + cr.height / 2;
    var best = 0;
    var bestDist = Infinity;

    items.forEach(function (el, i) {
      var r = el.getBoundingClientRect();
      var ix = r.left + r.width / 2;
      var iy = r.top + r.height / 2;
      var d = (ix - cx) * (ix - cx) + (iy - cy) * (iy - cy);
      if (d < bestDist) {
        bestDist = d;
        best = i;
      }
    });

    return best;
  }
  function getVisibleCount(container, items) {
    if (!items.length) return 1;
  
    var first = items[0];
    var second = items[1];
  
    if (!second) return 1;
  
    var stride = second.offsetLeft - first.offsetLeft;
    if (stride <= 0) return 1;
  
    return Math.max(1, Math.round(container.clientWidth / stride));
  }
  /**
   * @param {HTMLElement} container
   * @param {HTMLElement[]} items
   */
  function nearestIndexFromScroll(container, items) {
    if (!allSameRow(items)) {
      return nearestIndexByViewport(container, items);
    }

    var sl = container.scrollLeft;
    var best = 0;
    var bestDist = Infinity;

    items.forEach(function (el, i) {
      var d = Math.abs(el.offsetLeft - sl);
      if (d < bestDist) {
        bestDist = d;
        best = i;
      }
    });

    return best;
  }

  function initCategoryCarousel() {
    var container = document.querySelector('.categories');
    var counterEl = document.getElementById('categoryCounter');
    if (!container || !counterEl) return;

    var items = Array.prototype.slice.call(container.querySelectorAll(':scope > .category'));
    var total = items.length;
    if (!total) return;

    var currentIndex = 0;
    var timerId = null;
    var hovered = false;
    var programmaticScroll = false;

    function updateCounter() {
      var visible = getVisibleCount(container, items);
      var end = Math.min(currentIndex + visible, total);
    
      counterEl.textContent = (currentIndex + 1) + '-' + end + '/' + total;
    }

    function clearTimer() {
      if (timerId !== null) {
        window.clearInterval(timerId);
        timerId = null;
      }
    }

    function startTimer() {
      clearTimer();
      timerId = window.setInterval(tick, INTERVAL_MS);
    }

    function canScrollMeaningfully() {
      return maxScrollLeft(container) > 1 || !allSameRow(items);
    }

    function tick() {
      if (hovered) return;

      var visible = getVisibleCount(container, items);

      // stop before blank space
      var maxStartIndex = Math.max(0, total - visible);

      var next = currentIndex >= maxStartIndex ? 0 : currentIndex + 1;
      currentIndex = next;

      if (canScrollMeaningfully()) {
        programmaticScroll = true;
        scrollToIndex(container, items, currentIndex, true);
        window.setTimeout(function () {
          programmaticScroll = false;
        }, 800);
      }

      updateCounter();
    }

    function onScroll() {
      if (programmaticScroll) return;
      currentIndex = nearestIndexFromScroll(container, items);
      updateCounter();
    }

    var scrollTid = null;
    container.addEventListener(
      'scroll',
      function () {
        if (programmaticScroll) return;
        window.clearTimeout(scrollTid);
        scrollTid = window.setTimeout(onScroll, 80);
      },
      { passive: true },
    );

    container.addEventListener('scrollend', function () {
      programmaticScroll = false;
    });

    container.addEventListener('mouseenter', function () {
      hovered = true;
    });

    container.addEventListener('mouseleave', function () {
      hovered = false;
    });

    function onResizeOrReflow() {
      // Keep counter aligned after layout changes
      if (!programmaticScroll) {
        currentIndex = nearestIndexFromScroll(container, items);
        updateCounter();
      }
    }

    if (typeof ResizeObserver !== 'undefined') {
      var ro = new ResizeObserver(function () {
        onResizeOrReflow();
      });
      ro.observe(container);
    }

    window.addEventListener('resize', function () {
      onResizeOrReflow();
    });

    updateCounter();
    startTimer();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initCategoryCarousel);
  } else {
    initCategoryCarousel();
  }
})();
