/* ==========================================================================
   DRD Backend II — Interactive Fading Dot Grid with Tap Ripples
   Zero external dependencies. DPR-aware Canvas 2D renderer.
   Works on both /backend_II/login and /backend_II/dashboard.
   ========================================================================== */
(function () {
  'use strict';

  const canvas = document.getElementById('iiDotGridCanvas');
  if (!canvas || !canvas.getContext) return;

  const ctx = canvas.getContext('2d', { alpha: true });
  if (!ctx) return;

  const RAW_MODE = canvas.getAttribute('data-dot-mode');
  const MODE = RAW_MODE === 'login' ? 'login' : (RAW_MODE === 'frontend' ? 'frontend' : 'dashboard');
  const REDUCED_MOTION = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const COARSE_POINTER = window.matchMedia && window.matchMedia('(pointer: coarse)').matches;

  // DRD Brand palette (RGB tuples for fast interpolation)
  const C_BASE = MODE === 'frontend' ? [13, 122, 62] : [0, 102, 54]; // Forest / DRD green dots
  const C_GREEN = MODE === 'frontend' ? [13, 148, 68] : [16, 163, 92]; // Crisp emerald wave crest
  const C_ORANGE = [235, 101, 27];  // DRD orange wave crest

  const MAX_RIPPLES = 8;

  let width = 0;
  let height = 0;
  let dpr = 1;
  let dots = [];
  let ripples = [];
  let rippleCount = 0;
  let rafId = null;
  let resizeTimer = null;
  let pointer = { x: -9999, y: -9999, active: false };
  let startTime = performance.now();

  function clamp01(v) {
    return v < 0 ? 0 : v > 1 ? 1 : v;
  }

  function smoothstep(t) {
    const x = clamp01(t);
    return x * x * (3 - 2 * x);
  }

  function lerp(a, b, t) {
    return a + (b - a) * t;
  }

  function computeBaseFade(x, y, w, h) {
    const nx = (x / Math.max(1, w)) * 2 - 1; // -1..1
    const ny = (y / Math.max(1, h)) * 2 - 1; // -1..1

    if (MODE === 'login') {
      // Soft elliptical spotlight centered around the login card, fading cleanly to the edges
      const r = Math.sqrt(nx * nx * 0.92 + ny * ny * 1.12);
      const innerFade = 1 - smoothstep((r - 0.18) / 0.98);
      return 0.08 + innerFade * 0.92;
    }

    if (MODE === 'frontend') {
      // Editorial fade for main website: calmer behind center reading column, clearer along margins & corners
      const sideLift = smoothstep((Math.abs(nx) - 0.22) / 0.78);
      const verticalFade = 1 - smoothstep((Math.abs(ny) - 0.48) / 0.65) * 0.35;
      const cornerWave = 0.5 + 0.5 * Math.sin(nx * 2.1 + ny * 1.7);
      return clamp01((0.30 + sideLift * 0.54 + cornerWave * 0.14) * verticalFade);
    }

    // Dashboard: keep dots softly legible around outer margins & gutters where the backdrop shows,
    // while creating a smooth atmospheric fade across diagonal quadrants
    const d1 = Math.hypot(nx + 0.85, ny + 0.78); // top-left emerald zone
    const d2 = Math.hypot(nx - 0.88, ny + 0.65); // top-right orange zone
    const d3 = Math.hypot(nx - 0.10, ny - 0.90); // bottom amber zone
    const nearGlow =
      clamp01(1 - d1 / 1.55) * 0.75 +
      clamp01(1 - d2 / 1.50) * 0.75 +
      clamp01(1 - d3 / 1.45) * 0.55;
    const edgeLift = clamp01((Math.hypot(nx, ny) - 0.35) / 0.95) * 0.28;
    return clamp01(0.28 + nearGlow * 0.58 + edgeLift);
  }

  function buildGrid() {
    const rect = canvas.getBoundingClientRect();
    width = Math.max(1, Math.round(rect.width || window.innerWidth));
    height = Math.max(1, Math.round(rect.height || window.innerHeight));
    dpr = Math.min(window.devicePixelRatio || 1, 2);

    canvas.width = Math.round(width * dpr);
    canvas.height = Math.round(height * dpr);
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

    const spacing = width < 640 ? 22 : (MODE === 'frontend' ? 28 : (MODE === 'login' ? 26 : 24));
    const cols = Math.floor(width / spacing) + 1;
    const rows = Math.floor(height / spacing) + 1;
    const offsetX = (width - (cols - 1) * spacing) * 0.5;
    const offsetY = (height - (rows - 1) * spacing) * 0.5;

    dots = new Array(cols * rows);
    let idx = 0;

    for (let r = 0; r < rows; r++) {
      const y = offsetY + r * spacing;
      for (let c = 0; c < cols; c++) {
        const x = offsetX + c * spacing;
        const baseFade = computeBaseFade(x, y, width, height);
        const phase = c * 0.34 + r * 0.27;
        // Subtle green/orange spatial bias for ambient harmony
        const warmBias = MODE === 'dashboard'
          ? clamp01((x / width) * 0.75 + (y / height) * 0.25 - 0.22)
          : (MODE === 'frontend'
            ? clamp01((x / width) * 0.65 + (y / height) * 0.2 - 0.36)
            : clamp01((x / width) * 0.5 + (y / height) * 0.5 - 0.3));
        dots[idx++] = { x, y, baseFade, phase, warmBias };
      }
    }
  }

  function addRipple(clientX, clientY) {
    if (REDUCED_MOTION) return;
    const rect = canvas.getBoundingClientRect();
    const x = clientX - rect.left;
    const y = clientY - rect.top;

    // Max radius reaches the farthest corner so the ripple sweeps cleanly across the viewport
    const farX = Math.max(x, width - x);
    const farY = Math.max(y, height - y);
    const maxRadius = Math.hypot(farX, farY) + 90;

    const isOrange = rippleCount % 2 === 1;
    rippleCount++;

    const speed = MODE === 'login' ? 370 : (MODE === 'frontend' ? 440 : 420);
    const bandWidth = MODE === 'login' ? 66 : (MODE === 'frontend' ? 72 : 74);

    ripples.push({
      x,
      y,
      birth: performance.now(),
      speed,     // px/sec
      bandWidth, // half-width of the Gaussian wave ring
      maxRadius,
      duration: Math.max(1150, (maxRadius / speed) * 1000 + 260),
      color: isOrange ? C_ORANGE : C_GREEN,
    });

    if (ripples.length > MAX_RIPPLES) {
      ripples.shift();
    }

    ensureLoop();
  }

  function renderFrame(now) {
    ctx.clearRect(0, 0, width, height);

    const t = (now - startTime) * 0.001;
    const baseRadius = MODE === 'frontend' ? 1.38 : (MODE === 'login' ? 1.45 : 1.5);
    const baseAlphaMax = MODE === 'frontend' ? 0.28 : (MODE === 'login' ? 0.34 : 0.38);

    // Prune expired ripples
    if (ripples.length) {
      const alive = [];
      for (let i = 0; i < ripples.length; i++) {
        const rp = ripples[i];
        const age = (now - rp.birth) * 0.001;
        const radius = age * rp.speed;
        if (radius - rp.bandWidth * 2.2 < rp.maxRadius && (now - rp.birth) < rp.duration) {
          rp._radius = radius;
          rp._life = clamp01(1 - radius / rp.maxRadius);
          rp._echoRadius = Math.max(0, radius - 58);
          alive.push(rp);
        }
      }
      ripples = alive;
    }

    const rLen = ripples.length;
    const usePointer = pointer.active && !COARSE_POINTER && !REDUCED_MOTION;
    const ptrRadius = 110;
    const ptrRadiusSq = ptrRadius * ptrRadius;

    for (let i = 0, len = dots.length; i < len; i++) {
      const d = dots[i];

      // Ambient breathing fade so the dot grid gently shimmers
      const shimmer = REDUCED_MOTION
        ? 0.85
        : 0.72 + 0.28 * Math.sin(t * 1.15 + d.phase + Math.sin(t * 0.42 + d.y * 0.006) * 1.2);

      let alpha = d.baseFade * baseAlphaMax * shimmer;
      let radius = baseRadius * (0.76 + 0.30 * d.baseFade);
      let dx = 0;
      let dy = 0;
      let cr = C_BASE[0];
      let cg = C_BASE[1];
      let cb = C_BASE[2];

      // Soft base tinting toward warm orange on the right/bottom quadrant
      if (d.warmBias > 0.01) {
        const wb = d.warmBias * 0.28;
        cr = lerp(cr, C_ORANGE[0], wb);
        cg = lerp(cg, C_ORANGE[1], wb);
        cb = lerp(cb, C_ORANGE[2], wb);
      }

      // Subtle pointer hover lift (desktop)
      if (usePointer) {
        const px = d.x - pointer.x;
        const py = d.y - pointer.y;
        const pdSq = px * px + py * py;
        if (pdSq < ptrRadiusSq) {
          const pd = Math.sqrt(pdSq);
          const pInf = smoothstep(1 - pd / ptrRadius);
          alpha += pInf * 0.20;
          radius += pInf * 0.85;
          if (pd > 0.5) {
            const push = pInf * 2.1;
            dx += (px / pd) * push;
            dy += (py / pd) * push;
          }
          cr = lerp(cr, C_GREEN[0], pInf * 0.35);
          cg = lerp(cg, C_GREEN[1], pInf * 0.35);
          cb = lerp(cb, C_GREEN[2], pInf * 0.35);
        }
      }

      // Accumulate tap ripple waves
      if (rLen > 0) {
        for (let j = 0; j < rLen; j++) {
          const rp = ripples[j];
          const rx = d.x - rp.x;
          const ry = d.y - rp.y;
          const dist = Math.hypot(rx, ry);

          // Primary wave ring
          const diff = dist - rp._radius;
          let wave = 0;
          if (Math.abs(diff) < rp.bandWidth * 1.45) {
            const norm = diff / rp.bandWidth;
            wave = Math.exp(-norm * norm * 2.6) * rp._life;
          }

          // Subtle trailing echo ring for water-drop realism
          let echo = 0;
          if (rp._echoRadius > 8) {
            const ediff = dist - rp._echoRadius;
            if (Math.abs(ediff) < rp.bandWidth * 1.1) {
              const enorm = ediff / (rp.bandWidth * 0.72);
              echo = Math.exp(-enorm * enorm * 3.0) * rp._life * 0.42;
            }
          }

          const energy = wave + echo;
          if (energy > 0.008) {
            // Boost faded dots along the wavefront so the ripple reads clearly edge-to-edge
            const visibility = (MODE === 'frontend' ? 0.58 : 0.52) + (MODE === 'frontend' ? 0.42 : 0.48) * d.baseFade;
            const eVis = energy * visibility;

            alpha += eVis * (MODE === 'frontend' ? 0.70 : 0.78);
            radius += eVis * (MODE === 'frontend' ? 2.35 : 2.55);

            if (dist > 0.5) {
              // Gentle outward crest push, slight inward pull in the echo trough
              const dispScale = MODE === 'frontend' ? 3.8 : 4.4;
              const disp = (wave * dispScale - echo * 1.6) * visibility;
              dx += (rx / dist) * disp;
              dy += (ry / dist) * disp;
            }

            const mix = clamp01(eVis * 1.15);
            cr = lerp(cr, rp.color[0], mix);
            cg = lerp(cg, rp.color[1], mix);
            cb = lerp(cb, rp.color[2], mix);
          }
        }
      }

      if (alpha < 0.015) continue;
      if (alpha > 0.94) alpha = 0.94;

      ctx.beginPath();
      ctx.arc(d.x + dx, d.y + dy, radius, 0, Math.PI * 2);
      ctx.fillStyle = `rgba(${cr | 0},${cg | 0},${cb | 0},${alpha.toFixed(3)})`;
      ctx.fill();
    }
  }

  function tick(now) {
    if (document.hidden) {
      rafId = null;
      return;
    }
    renderFrame(now);
    rafId = REDUCED_MOTION ? null : requestAnimationFrame(tick);
  }

  function ensureLoop() {
    if (REDUCED_MOTION) {
      renderFrame(performance.now());
      return;
    }
    if (rafId === null && !document.hidden) {
      rafId = requestAnimationFrame(tick);
    }
  }

  // Event bindings
  window.addEventListener('pointerdown', (e) => {
    // Only react to primary button / touch / pen
    if (e.pointerType === 'mouse' && e.button !== 0) return;
    addRipple(e.clientX, e.clientY);
  }, { passive: true });

  if (!COARSE_POINTER) {
    window.addEventListener('pointermove', (e) => {
      if (e.pointerType !== 'mouse') return;
      pointer.x = e.clientX;
      pointer.y = e.clientY;
      pointer.active = true;
    }, { passive: true });

    window.addEventListener('pointerleave', () => {
      pointer.active = false;
    }, { passive: true });
  }

  window.addEventListener('resize', () => {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(() => {
      buildGrid();
      if (REDUCED_MOTION) {
        renderFrame(performance.now());
      } else {
        ensureLoop();
      }
    }, 100);
  }, { passive: true });

  document.addEventListener('visibilitychange', () => {
    if (document.hidden) {
      if (rafId !== null) {
        cancelAnimationFrame(rafId);
        rafId = null;
      }
    } else {
      ensureLoop();
    }
  });

  // Initialize
  buildGrid();
  ensureLoop();
})();
