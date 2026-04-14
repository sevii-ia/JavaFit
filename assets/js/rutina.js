/* Author: Vsevolod Zyabkin */

// JavaScript para manejar la lógica del generador de rutinas personalizadas en rutina.php
document.addEventListener("DOMContentLoaded", () => {
  const resultEl     = document.querySelector(".routine-result");
  if (!resultEl) return;

  const progressFill = document.querySelector(".routine-progress-fill");
  const stepDots     = document.querySelectorAll(".routine-progress-steps .step");
  const autoAge      = resultEl.dataset.autoAge || '';
  const mainEl       = document.querySelector("main");
  const pageGender   = mainEl ? (mainEl.dataset.gender || 'male') : 'male';

  const sections = Array.from(
    document.querySelectorAll("main > article:not(.routine-result)")
  ).filter(s => !s.hidden);

  const TOTAL_STEPS = sections.length;
  let currentIndex  = 0;
  const selections  = {
    age:      autoAge || null,
    gender:   pageGender,
    days:     null,
    bodyType: null,
    goal:     null
  };

  // Actualiza la barra de progreso y los pasos activos del wizard
  function updateProgress(step) {
    const pct = (step / TOTAL_STEPS) * 100;
    progressFill.style.width = pct + "%";
    stepDots.forEach((dot, i) => {
      dot.classList.toggle("active",   i <= step);
      dot.classList.toggle("complete", i < step);
    });
  }

  // Actualiza las imágenes del wizard según el género seleccionado
  function updateGenderImages() {
    const g = selections.gender || 'male';
    const map = {
      ".routine-body-slim":            ["cuerpo/delgado-masculino",     "cuerpo/delgado-femenino"],
      ".routine-body-average":         ["cuerpo/promedio-masculino",    "cuerpo/promedio-femenino"],
      ".routine-body-large":           ["cuerpo/grande-masculino",      "cuerpo/grande-femenino"],
      ".routine-body-heavy":           ["cuerpo/pesado-masculino",      "cuerpo/pesado-femenino"],
      ".routine-goal-weight-loss":     ["meta/perder-peso-masculino",   "meta/perder-peso-femenino"],
      ".routine-goal-muscle-gain":     ["meta/ganar-musculo-masculino", "meta/ganar-musculo-femenino"],
      ".routine-goal-body-definition": ["meta/definir-cuerpo-masculino","meta/definir-cuerpo-femenino"],
    };
    Object.entries(map).forEach(([sel, [m, f]]) => {
      const img = document.querySelector(sel + " img");
      if (img) img.src = `assets/img/rutina/${g === "male" ? m : f}.webp`;
    });
  }

  // Datos de rutinas predefinidas por objetivo y días de entrenamiento
  const ROUTINES = {
    "weight-loss": {
      name: "Pérdida de Peso",
      icon: "🔥",
      description: "Rutina cardiovascular con entrenamiento funcional para quemar grasa y mejorar tu condición física.",
      splits: {
        3: [
          { day: "Lunes",    focus: "Cardio + Tren Superior",   exercises: ["Jumping jacks: 3×30","Press banca: 3×12","Remo mancuernas: 3×12","Fondos: 3×10","Plancha: 3×45s"] },
          { day: "Miércoles",focus: "HIIT + Core",              exercises: ["Burpees: 4×10","Mountain climbers: 4×20","Sprint 30s / descanso 30s ×8","Abdominales: 3×20","Bicicleta crunch: 3×20"] },
          { day: "Viernes",  focus: "Circuito Cuerpo Completo", exercises: ["Sentadillas con salto: 3×15","Flexiones: 3×12","Remo invertido: 3×12","Escaladores: 3×20","Saltar cuerda: 5 min"] },
        ],
        4: [
          { day: "Lunes",    focus: "Cardio + Tren Superior",   exercises: ["Jumping jacks: 3×30","Press banca: 3×12","Remo mancuernas: 3×12","Fondos: 3×10","Plancha: 3×45s"] },
          { day: "Martes",   focus: "Cardio + Tren Inferior",   exercises: ["Carrera continua: 20 min","Sentadillas: 3×15","Zancadas: 3×12 c/pierna","Peso muerto rumano: 3×12","Saltos de caja: 3×10"] },
          { day: "Jueves",   focus: "HIIT + Core",              exercises: ["Burpees: 4×10","Mountain climbers: 4×20","Sprint 30s / descanso 30s ×8","Abdominales: 3×20","Bicicleta crunch: 3×20"] },
          { day: "Viernes",  focus: "Circuito Cuerpo Completo", exercises: ["Sentadillas con salto: 3×15","Flexiones: 3×12","Remo invertido: 3×12","Escaladores: 3×20","Saltar cuerda: 5 min"] },
        ],
        5: [
          { day: "Lunes",    focus: "Cardio + Tren Superior",   exercises: ["Jumping jacks: 3×30","Press banca: 3×12","Remo mancuernas: 3×12","Fondos: 3×10","Plancha: 3×45s"] },
          { day: "Martes",   focus: "Cardio + Tren Inferior",   exercises: ["Carrera continua: 20 min","Sentadillas: 3×15","Zancadas: 3×12 c/pierna","Peso muerto rumano: 3×12","Saltos de caja: 3×10"] },
          { day: "Miércoles",focus: "Descanso activo",          exercises: ["Caminata: 30-40 min","Estiramientos: 15 min"] },
          { day: "Jueves",   focus: "HIIT + Core",              exercises: ["Burpees: 4×10","Mountain climbers: 4×20","Sprint 30s / descanso 30s ×8","Abdominales: 3×20","Bicicleta crunch: 3×20"] },
          { day: "Viernes",  focus: "Circuito Cuerpo Completo", exercises: ["Sentadillas con salto: 3×15","Flexiones: 3×12","Remo invertido: 3×12","Escaladores: 3×20","Saltar cuerda: 5 min"] },
        ],
        6: [
          { day: "Lunes",    focus: "Cardio + Tren Superior",   exercises: ["Jumping jacks: 3×30","Press banca: 3×12","Remo mancuernas: 3×12","Fondos: 3×10","Plancha: 3×45s"] },
          { day: "Martes",   focus: "Cardio + Tren Inferior",   exercises: ["Carrera continua: 20 min","Sentadillas: 3×15","Zancadas: 3×12 c/pierna","Peso muerto rumano: 3×12","Saltos de caja: 3×10"] },
          { day: "Miércoles",focus: "HIIT + Core",              exercises: ["Burpees: 4×10","Mountain climbers: 4×20","Sprint 30s / descanso 30s ×8","Abdominales: 3×20","Bicicleta crunch: 3×20"] },
          { day: "Jueves",   focus: "Circuito Cuerpo Completo", exercises: ["Sentadillas con salto: 3×15","Flexiones: 3×12","Remo invertido: 3×12","Escaladores: 3×20","Saltar cuerda: 5 min"] },
          { day: "Viernes",  focus: "Cardio Moderado + Core",   exercises: ["Bicicleta o natación: 40 min","Plancha lateral: 3×30s","Russian twist: 3×20","Estiramientos: 10 min"] },
          { day: "Sábado",   focus: "Cardio Ligero",            exercises: ["Caminata rápida: 45 min","Yoga suave: 15 min"] },
        ],
      }
    },
    "muscle-gain": {
      name: "Ganancia Muscular",
      icon: "💪",
      description: "Rutina de fuerza basada en splits por grupos musculares para maximizar la hipertrofia.",
      splits: {
        3: [
          { day: "Lunes",    focus: "Pecho + Tríceps",    exercises: ["Press banca: 4×8","Press inclinado: 3×10","Aperturas: 3×12","Fondos: 3×10","Extensiones tríceps: 3×12"] },
          { day: "Miércoles",focus: "Espalda + Bíceps",   exercises: ["Dominadas: 4×6","Remo con barra: 4×8","Jalón al pecho: 3×10","Curl bíceps: 3×12","Curl martillo: 3×12"] },
          { day: "Viernes",  focus: "Piernas + Hombros",  exercises: ["Sentadilla: 4×8","Prensa: 3×10","Extensiones cuádriceps: 3×12","Press militar: 3×8","Elevaciones laterales: 3×12"] },
        ],
        4: [
          { day: "Lunes",    focus: "Pecho + Tríceps",    exercises: ["Press banca: 4×8","Press inclinado: 3×10","Aperturas: 3×12","Fondos: 3×10","Extensiones tríceps: 3×12"] },
          { day: "Martes",   focus: "Espalda + Bíceps",   exercises: ["Dominadas: 4×6","Remo con barra: 4×8","Jalón al pecho: 3×10","Curl bíceps: 3×12","Curl martillo: 3×12"] },
          { day: "Jueves",   focus: "Piernas",             exercises: ["Sentadilla: 4×8","Prensa: 3×10","Extensiones cuádriceps: 3×12","Curl femoral: 3×12","Pantorrillas: 4×15"] },
          { day: "Viernes",  focus: "Hombros + Core",      exercises: ["Press militar: 4×8","Elevaciones laterales: 3×12","Pájaros: 3×12","Encogimientos: 3×12","Plancha: 3×60s"] },
        ],
        5: [
          { day: "Lunes",    focus: "Pecho + Tríceps",          exercises: ["Press banca: 4×8","Press inclinado: 3×10","Aperturas: 3×12","Fondos: 3×10","Extensiones tríceps: 3×12"] },
          { day: "Martes",   focus: "Espalda + Bíceps",         exercises: ["Dominadas: 4×6","Remo con barra: 4×8","Jalón al pecho: 3×10","Curl bíceps: 3×12","Curl martillo: 3×12"] },
          { day: "Miércoles",focus: "Piernas",                   exercises: ["Sentadilla: 4×8","Prensa: 3×10","Extensiones cuádriceps: 3×12","Curl femoral: 3×12","Pantorrillas: 4×15"] },
          { day: "Jueves",   focus: "Descanso activo",           exercises: ["Caminata: 20-30 min","Estiramientos y movilidad"] },
          { day: "Viernes",  focus: "Hombros + Core",            exercises: ["Press militar: 4×8","Elevaciones laterales: 3×12","Pájaros: 3×12","Encogimientos: 3×12","Plancha: 3×60s"] },
        ],
        6: [
          { day: "Lunes",    focus: "Pecho + Tríceps",          exercises: ["Press banca: 4×8","Press inclinado: 3×10","Aperturas: 3×12","Fondos: 3×10","Extensiones tríceps: 3×12"] },
          { day: "Martes",   focus: "Espalda + Bíceps",         exercises: ["Dominadas: 4×6","Remo con barra: 4×8","Jalón al pecho: 3×10","Curl bíceps: 3×12","Curl martillo: 3×12"] },
          { day: "Miércoles",focus: "Piernas",                   exercises: ["Sentadilla: 4×8","Prensa: 3×10","Extensiones cuádriceps: 3×12","Curl femoral: 3×12","Pantorrillas: 4×15"] },
          { day: "Jueves",   focus: "Hombros + Core",            exercises: ["Press militar: 4×8","Elevaciones laterales: 3×12","Pájaros: 3×12","Encogimientos: 3×12","Plancha: 3×60s"] },
          { day: "Viernes",  focus: "Cuerpo Completo — Fuerza",  exercises: ["Peso muerto: 4×5","Press banca: 3×6","Sentadilla goblet: 3×10","Remo mancuerna: 3×10"] },
          { day: "Sábado",   focus: "Brazos + Movilidad",        exercises: ["Curl bíceps: 4×12","Extensiones tríceps: 4×12","Movilidad articular: 20 min"] },
        ],
      }
    },
    "body-definition": {
      name: "Definición Corporal",
      icon: "⚡",
      description: "Combinación de fuerza y cardio para tonificar músculos y reducir la grasa corporal.",
      splits: {
        3: [
          { day: "Lunes",    focus: "Circuito Tren Superior",    exercises: ["Flexiones: 4×15","Remo mancuerna: 4×12","Elevaciones laterales: 3×15","Curl bíceps: 3×15","Extensiones tríceps: 3×15"] },
          { day: "Miércoles",focus: "Tren Inferior + Cardio",    exercises: ["Sentadillas: 4×15","Zancadas caminando: 3×12","Peso muerto rumano: 3×12","Cardio moderado: 20 min"] },
          { day: "Viernes",  focus: "Core + HIIT",               exercises: ["Plancha: 3×60s","Crunch: 3×20","Oblicuos: 3×15","HIIT: 20 min"] },
        ],
        4: [
          { day: "Lunes",    focus: "Circuito Tren Superior",     exercises: ["Flexiones: 4×15","Remo mancuerna: 4×12","Elevaciones laterales: 3×15","Curl bíceps: 3×15","Extensiones tríceps: 3×15"] },
          { day: "Martes",   focus: "Tren Inferior + Cardio",     exercises: ["Sentadillas: 4×15","Zancadas caminando: 3×12","Peso muerto rumano: 3×12","Cardio moderado: 20 min"] },
          { day: "Jueves",   focus: "Core + HIIT",                exercises: ["Plancha: 3×60s","Crunch: 3×20","Oblicuos: 3×15","HIIT: 20 min"] },
          { day: "Viernes",  focus: "Cuerpo Completo en Circuito",exercises: ["Burpees: 3×10","Sentadilla+press: 3×12","Remo+curl: 3×12","Plancha+rotación: 3×10","Saltos: 3×15"] },
        ],
        5: [
          { day: "Lunes",    focus: "Circuito Tren Superior",     exercises: ["Flexiones: 4×15","Remo mancuerna: 4×12","Elevaciones laterales: 3×15","Curl bíceps: 3×15","Extensiones tríceps: 3×15"] },
          { day: "Martes",   focus: "Tren Inferior + Cardio",     exercises: ["Sentadillas: 4×15","Zancadas caminando: 3×12","Peso muerto rumano: 3×12","Cardio moderado: 20 min"] },
          { day: "Miércoles",focus: "Core + HIIT",                exercises: ["Plancha: 3×60s","Crunch: 3×20","Oblicuos: 3×15","HIIT: 20 min"] },
          { day: "Jueves",   focus: "Descanso activo",            exercises: ["Yoga o pilates: 30 min"] },
          { day: "Viernes",  focus: "Cuerpo Completo en Circuito",exercises: ["Burpees: 3×10","Sentadilla+press: 3×12","Remo+curl: 3×12","Plancha+rotación: 3×10","Saltos: 3×15"] },
        ],
        6: [
          { day: "Lunes",    focus: "Circuito Tren Superior",     exercises: ["Flexiones: 4×15","Remo mancuerna: 4×12","Elevaciones laterales: 3×15","Curl bíceps: 3×15","Extensiones tríceps: 3×15"] },
          { day: "Martes",   focus: "Tren Inferior + Cardio",     exercises: ["Sentadillas: 4×15","Zancadas caminando: 3×12","Peso muerto rumano: 3×12","Cardio moderado: 20 min"] },
          { day: "Miércoles",focus: "Core + HIIT",                exercises: ["Plancha: 3×60s","Crunch: 3×20","Oblicuos: 3×15","HIIT: 20 min"] },
          { day: "Jueves",   focus: "Cuerpo Completo en Circuito",exercises: ["Burpees: 3×10","Sentadilla+press: 3×12","Remo+curl: 3×12","Plancha+rotación: 3×10","Saltos: 3×15"] },
          { day: "Viernes",  focus: "Fuerza + Cardio",            exercises: ["Peso muerto: 3×8","Press banca: 3×10","Remo en máquina: 3×10","Carrera moderada: 20 min"] },
          { day: "Sábado",   focus: "Cardio + Estiramiento",      exercises: ["Carrera moderada: 30-40 min","Estiramientos completos: 15 min"] },
        ],
      }
    }
  };

  const AGE_INFO = {
    "18-29": { intensity: "Alta",       rest: "60-90s entre series", warmup: "5-10 min",  note: "Puedes entrenar con alta intensidad y recuperarte rápido. Aprovecha esta etapa para construir hábitos sólidos." },
    "30-39": { intensity: "Media-Alta", rest: "90s entre series",    warmup: "10 min",    note: "Añade más tiempo de calentamiento y presta atención a la movilidad articular." },
    "40-49": { intensity: "Media",      rest: "90-120s entre series",warmup: "15 min",    note: "Prioriza técnica sobre peso. Incluye trabajo de movilidad. Descansa bien entre sesiones." },
    "50+":   { intensity: "Moderada",   rest: "2 min entre series",  warmup: "15-20 min", note: "Opta por ejercicios de bajo impacto. Consulta con tu médico antes de comenzar un nuevo programa." }
  };

  const BODY_ADVICE = {
    slim:    "Como ectomorfo, enfócate en superávit calórico moderado y series de 8-12 repeticiones. La consistencia es clave para ganar masa.",
    average: "Tu morfología equilibrada responde bien a casi cualquier enfoque. Mantén la consistencia y ajusta según resultados.",
    large:   "Aprovecha tu fuerza natural. Incluye cardio 2-3 veces por semana para mejorar resistencia cardiovascular.",
    heavy:   "Combina déficit calórico moderado con entrenamiento de fuerza para preservar músculo mientras reduces grasa."
  };

  // Modo visualización desde mirutina.php: carga rutina guardada directamente
  if (resultEl.dataset.view === "true") {
    selections.age      = resultEl.dataset.age      || null;
    selections.gender   = resultEl.dataset.gender   || pageGender;
    selections.days     = parseInt(resultEl.dataset.days) || 3;
    selections.bodyType = resultEl.dataset.bodyType || null;
    selections.goal     = resultEl.dataset.goal     || null;
    const bar = document.querySelector(".routine-progress-bar");
    if (bar) bar.style.display = "none";
    showResult(true);
    return;
  }

  // Restaura la rutina pendiente guardada antes de que el usuario iniciara sesión
  const isLoggedIn = !!resultEl.dataset.userId;
  if (isLoggedIn) {
    const pending = localStorage.getItem('pendingRoutine');
    if (pending) {
      try {
        const data = JSON.parse(pending);
        if (data.bodyType && data.goal && data.days) {
          localStorage.removeItem('pendingRoutine');
          selections.age      = data.age      || selections.age;
          selections.gender   = data.gender   || pageGender;
          selections.days     = data.days;
          selections.bodyType = data.bodyType;
          selections.goal     = data.goal;
          const bar = document.querySelector(".routine-progress-bar");
          if (bar) bar.style.display = "none";
          showResult(false);
          return;
        }
      } catch (e) { }
    }
  }

  // Inicializa el wizard mostrando solo el primer paso
  sections.forEach((s, i) => s.style.display = i === 0 ? "block" : "none");
  resultEl.style.display = "none";
  updateGenderImages();

  // Extrae la clave de selección a partir de la clase CSS del elemento
  function classKey(cls, map) {
    for (const [key, test] of Object.entries(map)) {
      if (cls.includes(test)) return key;
    }
    return null;
  }

  // Guarda la rutina generada en la base de datos mediante fetch
  async function saveRoutine() {
    if (!resultEl.dataset.userId) return;
    try {
      const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
      const res = await fetch('assets/php/guardarrutina.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-Token': csrfToken
        },
        body: JSON.stringify({
          edad:        selections.age,
          tipo_cuerpo: selections.bodyType,
          meta:        selections.goal,
          dias:        selections.days
        })
      });

      if (res.status === 403) {
        const data = await res.json().catch(() => ({}));
        const actionsEl = resultEl.querySelector('.routine-result-actions');
        if (actionsEl && data.upgrade) {
          const banner = document.createElement('div');
          banner.className = 'routine-upgrade-banner';
          banner.innerHTML = `
            <p>Tu rutina se ha generado pero <strong>no se ha guardado</strong>.</p>
            <p>${data.error || 'Necesitas un plan para guardar rutinas.'}</p>
            <a href="planes.php" class="restart-btn" style="display:inline-block;margin-top:10px;">Ver planes</a>
          `;
          actionsEl.prepend(banner);
        }
      }
    } catch (e) {
      console.error('Error al guardar rutina:', e);
    }
  }

  // Construye y muestra el HTML del resultado de la rutina personalizada
  function showResult(viewMode = false) {
    const routine    = ROUTINES[selections.goal];
    if (!routine) return;

    const ageInfo    = AGE_INFO[selections.age]        || AGE_INFO['18-29'];
    const bodyAdvice = BODY_ADVICE[selections.bodyType] || BODY_ADVICE['average'];
    const split      = routine.splits[selections.days]  || routine.splits[3];

    const daysHTML = split.map(day => `
      <div class="routine-day ${day.exercises.length === 1 && day.exercises[0].toLowerCase().includes('descanso') ? 'rest-day' : ''}">
        <div class="routine-day-header">
          <h3>${day.day}</h3>
          <span class="routine-day-focus">${day.focus}</span>
        </div>
        <ul>
          ${day.exercises.map(ex => `<li>${ex}</li>`).join("")}
        </ul>
      </div>
    `).join("");

    const weeklyPlanHTML = `
      <div class="routine-weekly-plan">
        <h2>Plan Semanal — ${selections.days} días</h2>
        <div class="routine-days-grid">${daysHTML}</div>
      </div>
      <div class="routine-result-actions">
        ${viewMode
          ? `<a class="restart-btn" href="rutina.php">Generar nueva rutina</a>`
          : `<button class="restart-btn" onclick="location.reload()">Generar otra rutina</button>`
        }
      </div>`;

    resultEl.innerHTML = `
      <div class="routine-result-header">
        <div class="routine-result-icon">${routine.icon}</div>
        <h1>Tu Rutina Personalizada</h1>
        <h2>${routine.name}</h2>
        <p class="routine-description">${routine.description}</p>
      </div>

      <div class="routine-result-cards">
        <div class="info-card">
          <div class="info-card-icon">⚡</div>
          <h4>Intensidad</h4>
          <p>${ageInfo.intensity}</p>
        </div>
        <div class="info-card">
          <div class="info-card-icon">🌡️</div>
          <h4>Calentamiento</h4>
          <p>${ageInfo.warmup}</p>
        </div>
        <div class="info-card">
          <div class="info-card-icon">⏱️</div>
          <h4>Descanso entre series</h4>
          <p>${ageInfo.rest}</p>
        </div>
        <div class="info-card">
          <div class="info-card-icon">📆</div>
          <h4>Días por semana</h4>
          <p>${selections.days}</p>
        </div>
      </div>

      <div class="routine-result-notes">
        <div class="result-note">
          <strong>📅 Nota para tu rango de edad (${selections.age}):</strong>
          <span>${ageInfo.note}</span>
        </div>
        <div class="result-note">
          <strong>🏋️ Consejo para tu tipo de cuerpo:</strong>
          <span>${bodyAdvice}</span>
        </div>
      </div>

      ${weeklyPlanHTML}
    `;

    resultEl.style.display = "block";
    resultEl.scrollIntoView({ behavior: "smooth", block: "start" });

    const loggedIn = !!resultEl.dataset.userId;
    if (!loggedIn && !viewMode) {
      localStorage.setItem('pendingRoutine', JSON.stringify({
        age:      selections.age,
        gender:   selections.gender,
        days:     selections.days,
        bodyType: selections.bodyType,
        goal:     selections.goal
      }));
      document.body.style.overflow = "hidden";
      const paywall = document.createElement("div");
      paywall.className = "routine-paywall";
      paywall.innerHTML = `
        <div class="routine-lock-card">
          <span class="routine-lock-emoji">🔒</span>
          <h3>Desbloquea tu rutina</h3>
          <p>Tu plan personalizado está listo. Crea una cuenta gratis para verlo completo y guardarlo.</p>
          <div class="routine-lock-btns">
            <a href="registrar.php?return=rutina" class="lock-btn lock-btn--primary">Crear cuenta gratis</a>
            <a href="login.php?return=rutina"     class="lock-btn lock-btn--secondary">Ya tengo cuenta</a>
          </div>
        </div>
      `;
      document.body.appendChild(paywall);
    }

    if (!viewMode) saveRoutine();
  }

  // Maneja la selección de opciones en cada paso del wizard
  document.querySelectorAll(".routine-item a").forEach(link => {
    link.addEventListener("click", e => {
      e.preventDefault();
      const section = sections[currentIndex];
      const itemCls = (link.closest(".routine-item")?.className) || "";

      if (section.classList.contains("routine-age-section")) {
        selections.age = classKey(itemCls, {
          "18-29": "age-18-29", "30-39": "age-30-39",
          "40-49": "age-40-49", "50+":   "age-50-plus"
        });
      } else if (section.classList.contains("routine-days-section")) {
        const match = itemCls.match(/routine-days-(\d+)/);
        if (match) selections.days = parseInt(match[1]);
      } else if (section.classList.contains("routine-body-type-section")) {
        selections.bodyType = classKey(itemCls, {
          slim: "body-slim", average: "body-average",
          large: "body-large", heavy: "body-heavy"
        });
      } else if (section.classList.contains("routine-goal-section")) {
        selections.goal = classKey(itemCls, {
          "weight-loss": "weight-loss", "muscle-gain": "muscle-gain",
          "body-definition": "body-definition"
        });
      }

      section.classList.add("slide-out");
      setTimeout(() => {
        section.style.display = "none";
        section.classList.remove("slide-out");
        currentIndex++;
        updateProgress(currentIndex);

        if (currentIndex < sections.length) {
          sections[currentIndex].style.display = "block";
          sections[currentIndex].classList.add("slide-in");
          setTimeout(() => sections[currentIndex].classList.remove("slide-in"), 400);
        } else {
          document.querySelector(".routine-progress-bar").style.display = "none";
          showResult();
        }
      }, 250);
    });
  });
});
