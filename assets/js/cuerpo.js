/* Author: Vsevolod Zyabkin, Hector Giner */

document.addEventListener('DOMContentLoaded', function () {
  const img = document.querySelector('.image-map-wrapper img');
  const canvas = document.querySelector('.image-map-wrapper canvas');
  const toggle = document.querySelector('.outline-toggle');
  const tooltip = document.querySelector('.cuerpo-tooltip');
  const idle = document.querySelector('.cuerpo-info-idle');
  const active = document.querySelector('.cuerpo-info-active');
  const nameEl = document.querySelector('.cuerpo-muscle-name');

  if (!img || !canvas || !toggle || !tooltip || !idle || !active || !nameEl) return;

  let hoveredArea = null;

  function getImageMetrics() {
    const rect = img.getBoundingClientRect();
    const styles = getComputedStyle(img);
    const borderLeft = parseFloat(styles.borderLeftWidth) || 0;
    const borderTop = parseFloat(styles.borderTopWidth) || 0;

    return {
      rect,
      borderLeft,
      borderTop,
      width: img.clientWidth,
      height: img.clientHeight
    };
  }

  // Redimensiona el canvas y redibujar los contornos musculares
  function resizeCanvas() {
    const metrics = getImageMetrics();

    canvas.width = metrics.width;
    canvas.height = metrics.height;
    canvas.style.left = metrics.borderLeft + 'px';
    canvas.style.top = metrics.borderTop + 'px';
    canvas.style.width = metrics.width + 'px';
    canvas.style.height = metrics.height + 'px';
    draw();
  }

  // Escala las coordenadas del mapa de imagen al tamaño actual de la imagen
  function scaleCoords(coords) {
    const metrics = getImageMetrics();
    const scaleX = metrics.width / img.naturalWidth;
    const scaleY = metrics.height / img.naturalHeight;
    const out = [];
    for (let i = 0; i < coords.length; i += 2) {
      out.push(coords[i] * scaleX, coords[i + 1] * scaleY);
    }
    return out;
  }

  // Dibuja los contornos de las áreas musculares sobre el canvas
  function draw() {
    const ctx = canvas.getContext('2d');
    ctx.clearRect(0, 0, canvas.width, canvas.height);

    const map = document.querySelector('map[name="cuerpo"]');
    if (!map || !toggle.checked) return;

    map.querySelectorAll('area').forEach(area => {
      const raw = area.coords.split(',').map(Number);
      const coords = scaleCoords(raw);
      const isHov = area === hoveredArea;

      ctx.beginPath();
      for (let i = 0; i < coords.length; i += 2) {
        if (i === 0) ctx.moveTo(coords[i], coords[i + 1]);
        else ctx.lineTo(coords[i], coords[i + 1]);
      }
      ctx.closePath();

      ctx.fillStyle = isHov ? 'rgba(99,102,241,0.25)' : 'rgba(99,102,241,0.07)';
      ctx.strokeStyle = isHov ? 'rgba(99,102,241,1)' : 'rgba(99,102,241,0.5)';
      ctx.lineWidth = isHov ? 2 : 1;
      ctx.fill();
      ctx.stroke();
    });
  }

  // Determina si un punto (px, py) está dentro de un polígono usando ray casting
  function pointInPoly(px, py, coords) {
    let inside = false;
    for (let i = 0, j = coords.length - 2; i < coords.length; j = i, i += 2) {
      const xi = coords[i], yi = coords[i + 1];
      const xj = coords[j], yj = coords[j + 1];
      if (((yi > py) !== (yj > py)) &&
        (px < (xj - xi) * (py - yi) / (yj - yi) + xi)) {
        inside = !inside;
      }
    }
    return inside;
  }

  function polygonArea(coords) {
    let sum = 0;
    for (let i = 0, j = coords.length - 2; i < coords.length; j = i, i += 2) {
      sum += (coords[j] * coords[i + 1]) - (coords[i] * coords[j + 1]);
    }
    return Math.abs(sum / 2);
  }

  function findHoveredArea(mx, my, areas) {
    let found = null;
    let foundAreaSize = Infinity;

    for (const area of areas) {
      const raw = area.coords.split(',').map(Number);
      const scaled = scaleCoords(raw);

      if (pointInPoly(mx, my, scaled)) {
        const areaSize = polygonArea(scaled);
        if (areaSize < foundAreaSize) {
          found = area;
          foundAreaSize = areaSize;
        }
      }
    }

    return found;
  }

  // Configura los eventos de hover sobre el mapa de imagen
  function setupAreaEvents() {
    const map = document.querySelector('map[name="cuerpo"]');
    if (!map) return;
    const areas = Array.from(map.querySelectorAll('area'));

    img.addEventListener('mousemove', function (e) {
      const metrics = getImageMetrics();
      const mx = e.clientX - metrics.rect.left - metrics.borderLeft;
      const my = e.clientY - metrics.rect.top - metrics.borderTop;

      const found = findHoveredArea(mx, my, areas);
      img.style.cursor = found ? 'pointer' : 'default';

      tooltip.style.left = e.clientX + 'px';
      tooltip.style.top = e.clientY + 'px';

      if (found !== hoveredArea) {
        hoveredArea = found;
        if (found) {
          const name = found.getAttribute('title') || '';
          tooltip.textContent = name;
          tooltip.hidden = false;
          idle.hidden = true;
          active.hidden = false;
          nameEl.textContent = name;
        } else {
          tooltip.hidden = true;
          idle.hidden = false;
          active.hidden = true;
        }
        draw();
      }
    });

    img.addEventListener('click', function (e) {
      const metrics = getImageMetrics();
      const mx = e.clientX - metrics.rect.left - metrics.borderLeft;
      const my = e.clientY - metrics.rect.top - metrics.borderTop;
      const found = findHoveredArea(mx, my, areas);

      if (!found) return;

      const href = found.getAttribute('href');
      if (!href) return;

      const target = found.getAttribute('target') || '_self';
      window.open(href, target);
    });

    img.addEventListener('mouseleave', function () {
      if (hoveredArea !== null) {
        hoveredArea = null;
        tooltip.hidden = true;
        idle.hidden = false;
        active.hidden = true;
        img.style.cursor = 'default';
        draw();
      }
    });
  }

  // Inicializa el canvas y los eventos una vez que la imagen esté cargada
  function init() {
    resizeCanvas();
    setupAreaEvents();
  }

  if (img.complete && img.naturalWidth) {
    init();
  } else {
    img.addEventListener('load', init);
  }

  window.addEventListener('resize', resizeCanvas);
  toggle.addEventListener('change', draw);
});
