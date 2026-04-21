/* Author: Vsevolod Zyabkin */

document.addEventListener("DOMContentLoaded", () => {
  const resultEl     = document.querySelector(".routine-result");
  if (!resultEl) return;

  const progressFill = document.querySelector(".routine-progress-fill");
  const stepDots     = document.querySelectorAll(".routine-progress-steps .step");
  const autoAge      = resultEl.dataset.autoAge || '';
  const mainEl       = document.querySelector("main");
  const pageGender   = mainEl ? (mainEl.dataset.gender || 'male') : 'male';
  const lang         = document.documentElement.lang === 'en' ? 'en' : 'es';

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

  function updateProgress(step) {
    const pct = (step / TOTAL_STEPS) * 100;
    progressFill.style.width = pct + "%";
    stepDots.forEach((dot, i) => {
      dot.classList.toggle("active",   i <= step);
      dot.classList.toggle("complete", i < step);
    });
  }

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

  // ── UI strings ────────────────────────────────────────────────────────────
  const UI = {
    es: {
      personalTitle:    "Tu Rutina Personalizada",
      intensity:        "Intensidad",
      warmup:           "Calentamiento",
      restBetween:      "Descanso entre series",
      daysPerWeek:      "Días por semana",
      ageNote:          (age) => `📅 Nota para tu rango de edad (${age}):`,
      bodyAdviceTitle:  "🏋️ Consejo para tu tipo de cuerpo:",
      weeklyPlan:       (days) => `Plan Semanal — ${days} días`,
      generateNew:      "Generar nueva rutina",
      generateAnother:  "Generar otra rutina",
      notSaved:         "Tu rutina se ha generado pero <strong>no se ha guardado</strong>.",
      viewPlans:        "Ver planes",
      unlockTitle:      "Desbloquea tu rutina",
      unlockBody:       "Tu plan personalizado está listo. Crea una cuenta gratis para verlo completo y guardarlo.",
      createAccount:    "Crear cuenta gratis",
      haveAccount:      "Ya tengo cuenta",
    },
    en: {
      personalTitle:    "Your Personalised Routine",
      intensity:        "Intensity",
      warmup:           "Warm-up",
      restBetween:      "Rest between sets",
      daysPerWeek:      "Days per week",
      ageNote:          (age) => `📅 Note for your age range (${age}):`,
      bodyAdviceTitle:  "🏋️ Advice for your body type:",
      weeklyPlan:       (days) => `Weekly Plan — ${days} days`,
      generateNew:      "Generate new routine",
      generateAnother:  "Generate another routine",
      notSaved:         "Your routine has been generated but <strong>not saved</strong>.",
      viewPlans:        "View plans",
      unlockTitle:      "Unlock your routine",
      unlockBody:       "Your personalised plan is ready. Create a free account to view it in full and save it.",
      createAccount:    "Create free account",
      haveAccount:      "I already have an account",
    }
  };
  const ui = UI[lang];

  // ── Routine data ──────────────────────────────────────────────────────────
  const ROUTINES = {
    es: {
      "weight-loss": {
        name: "Pérdida de Peso", icon: "🔥",
        description: "Rutina cardiovascular con entrenamiento funcional para quemar grasa y mejorar tu condición física.",
        splits: {
          3: [
            { day: "Lunes",     focus: "Cardio + Tren Superior",    exercises: ["Jumping jacks: 3×30","Press banca: 3×12","Remo mancuernas: 3×12","Fondos: 3×10","Plancha: 3×45s"] },
            { day: "Miércoles", focus: "HIIT + Core",               exercises: ["Burpees: 4×10","Mountain climbers: 4×20","Sprint 30s / descanso 30s ×8","Abdominales: 3×20","Bicicleta crunch: 3×20"] },
            { day: "Viernes",   focus: "Circuito Cuerpo Completo",  exercises: ["Sentadillas con salto: 3×15","Flexiones: 3×12","Remo invertido: 3×12","Escaladores: 3×20","Saltar cuerda: 5 min"] },
          ],
          4: [
            { day: "Lunes",    focus: "Cardio + Tren Superior",    exercises: ["Jumping jacks: 3×30","Press banca: 3×12","Remo mancuernas: 3×12","Fondos: 3×10","Plancha: 3×45s"] },
            { day: "Martes",   focus: "Cardio + Tren Inferior",    exercises: ["Carrera continua: 20 min","Sentadillas: 3×15","Zancadas: 3×12 c/pierna","Peso muerto rumano: 3×12","Saltos de caja: 3×10"] },
            { day: "Jueves",   focus: "HIIT + Core",               exercises: ["Burpees: 4×10","Mountain climbers: 4×20","Sprint 30s / descanso 30s ×8","Abdominales: 3×20","Bicicleta crunch: 3×20"] },
            { day: "Viernes",  focus: "Circuito Cuerpo Completo",  exercises: ["Sentadillas con salto: 3×15","Flexiones: 3×12","Remo invertido: 3×12","Escaladores: 3×20","Saltar cuerda: 5 min"] },
          ],
          5: [
            { day: "Lunes",     focus: "Cardio + Tren Superior",    exercises: ["Jumping jacks: 3×30","Press banca: 3×12","Remo mancuernas: 3×12","Fondos: 3×10","Plancha: 3×45s"] },
            { day: "Martes",    focus: "Cardio + Tren Inferior",    exercises: ["Carrera continua: 20 min","Sentadillas: 3×15","Zancadas: 3×12 c/pierna","Peso muerto rumano: 3×12","Saltos de caja: 3×10"] },
            { day: "Miércoles", focus: "Descanso activo",           exercises: ["Caminata: 30-40 min","Estiramientos: 15 min"] },
            { day: "Jueves",    focus: "HIIT + Core",               exercises: ["Burpees: 4×10","Mountain climbers: 4×20","Sprint 30s / descanso 30s ×8","Abdominales: 3×20","Bicicleta crunch: 3×20"] },
            { day: "Viernes",   focus: "Circuito Cuerpo Completo",  exercises: ["Sentadillas con salto: 3×15","Flexiones: 3×12","Remo invertido: 3×12","Escaladores: 3×20","Saltar cuerda: 5 min"] },
          ],
          6: [
            { day: "Lunes",     focus: "Cardio + Tren Superior",    exercises: ["Jumping jacks: 3×30","Press banca: 3×12","Remo mancuernas: 3×12","Fondos: 3×10","Plancha: 3×45s"] },
            { day: "Martes",    focus: "Cardio + Tren Inferior",    exercises: ["Carrera continua: 20 min","Sentadillas: 3×15","Zancadas: 3×12 c/pierna","Peso muerto rumano: 3×12","Saltos de caja: 3×10"] },
            { day: "Miércoles", focus: "HIIT + Core",               exercises: ["Burpees: 4×10","Mountain climbers: 4×20","Sprint 30s / descanso 30s ×8","Abdominales: 3×20","Bicicleta crunch: 3×20"] },
            { day: "Jueves",    focus: "Circuito Cuerpo Completo",  exercises: ["Sentadillas con salto: 3×15","Flexiones: 3×12","Remo invertido: 3×12","Escaladores: 3×20","Saltar cuerda: 5 min"] },
            { day: "Viernes",   focus: "Cardio Moderado + Core",    exercises: ["Bicicleta o natación: 40 min","Plancha lateral: 3×30s","Russian twist: 3×20","Estiramientos: 10 min"] },
            { day: "Sábado",    focus: "Cardio Ligero",             exercises: ["Caminata rápida: 45 min","Yoga suave: 15 min"] },
          ],
        }
      },
      "muscle-gain": {
        name: "Ganancia Muscular", icon: "💪",
        description: "Rutina de fuerza basada en splits por grupos musculares para maximizar la hipertrofia.",
        splits: {
          3: [
            { day: "Lunes",     focus: "Pecho + Tríceps",   exercises: ["Press banca: 4×8","Press inclinado: 3×10","Aperturas: 3×12","Fondos: 3×10","Extensiones tríceps: 3×12"] },
            { day: "Miércoles", focus: "Espalda + Bíceps",  exercises: ["Dominadas: 4×6","Remo con barra: 4×8","Jalón al pecho: 3×10","Curl bíceps: 3×12","Curl martillo: 3×12"] },
            { day: "Viernes",   focus: "Piernas + Hombros", exercises: ["Sentadilla: 4×8","Prensa: 3×10","Extensiones cuádriceps: 3×12","Press militar: 3×8","Elevaciones laterales: 3×12"] },
          ],
          4: [
            { day: "Lunes",   focus: "Pecho + Tríceps",   exercises: ["Press banca: 4×8","Press inclinado: 3×10","Aperturas: 3×12","Fondos: 3×10","Extensiones tríceps: 3×12"] },
            { day: "Martes",  focus: "Espalda + Bíceps",  exercises: ["Dominadas: 4×6","Remo con barra: 4×8","Jalón al pecho: 3×10","Curl bíceps: 3×12","Curl martillo: 3×12"] },
            { day: "Jueves",  focus: "Piernas",            exercises: ["Sentadilla: 4×8","Prensa: 3×10","Extensiones cuádriceps: 3×12","Curl femoral: 3×12","Pantorrillas: 4×15"] },
            { day: "Viernes", focus: "Hombros + Core",    exercises: ["Press militar: 4×8","Elevaciones laterales: 3×12","Pájaros: 3×12","Encogimientos: 3×12","Plancha: 3×60s"] },
          ],
          5: [
            { day: "Lunes",     focus: "Pecho + Tríceps",  exercises: ["Press banca: 4×8","Press inclinado: 3×10","Aperturas: 3×12","Fondos: 3×10","Extensiones tríceps: 3×12"] },
            { day: "Martes",    focus: "Espalda + Bíceps", exercises: ["Dominadas: 4×6","Remo con barra: 4×8","Jalón al pecho: 3×10","Curl bíceps: 3×12","Curl martillo: 3×12"] },
            { day: "Miércoles", focus: "Piernas",           exercises: ["Sentadilla: 4×8","Prensa: 3×10","Extensiones cuádriceps: 3×12","Curl femoral: 3×12","Pantorrillas: 4×15"] },
            { day: "Jueves",    focus: "Descanso activo",  exercises: ["Caminata: 20-30 min","Estiramientos y movilidad"] },
            { day: "Viernes",   focus: "Hombros + Core",   exercises: ["Press militar: 4×8","Elevaciones laterales: 3×12","Pájaros: 3×12","Encogimientos: 3×12","Plancha: 3×60s"] },
          ],
          6: [
            { day: "Lunes",     focus: "Pecho + Tríceps",         exercises: ["Press banca: 4×8","Press inclinado: 3×10","Aperturas: 3×12","Fondos: 3×10","Extensiones tríceps: 3×12"] },
            { day: "Martes",    focus: "Espalda + Bíceps",        exercises: ["Dominadas: 4×6","Remo con barra: 4×8","Jalón al pecho: 3×10","Curl bíceps: 3×12","Curl martillo: 3×12"] },
            { day: "Miércoles", focus: "Piernas",                  exercises: ["Sentadilla: 4×8","Prensa: 3×10","Extensiones cuádriceps: 3×12","Curl femoral: 3×12","Pantorrillas: 4×15"] },
            { day: "Jueves",    focus: "Hombros + Core",           exercises: ["Press militar: 4×8","Elevaciones laterales: 3×12","Pájaros: 3×12","Encogimientos: 3×12","Plancha: 3×60s"] },
            { day: "Viernes",   focus: "Cuerpo Completo — Fuerza", exercises: ["Peso muerto: 4×5","Press banca: 3×6","Sentadilla goblet: 3×10","Remo mancuerna: 3×10"] },
            { day: "Sábado",    focus: "Brazos + Movilidad",       exercises: ["Curl bíceps: 4×12","Extensiones tríceps: 4×12","Movilidad articular: 20 min"] },
          ],
        }
      },
      "body-definition": {
        name: "Definición Corporal", icon: "⚡",
        description: "Combinación de fuerza y cardio para tonificar músculos y reducir la grasa corporal.",
        splits: {
          3: [
            { day: "Lunes",     focus: "Circuito Tren Superior",  exercises: ["Flexiones: 4×15","Remo mancuerna: 4×12","Elevaciones laterales: 3×15","Curl bíceps: 3×15","Extensiones tríceps: 3×15"] },
            { day: "Miércoles", focus: "Tren Inferior + Cardio",  exercises: ["Sentadillas: 4×15","Zancadas caminando: 3×12","Peso muerto rumano: 3×12","Cardio moderado: 20 min"] },
            { day: "Viernes",   focus: "Core + HIIT",             exercises: ["Plancha: 3×60s","Crunch: 3×20","Oblicuos: 3×15","HIIT: 20 min"] },
          ],
          4: [
            { day: "Lunes",   focus: "Circuito Tren Superior",     exercises: ["Flexiones: 4×15","Remo mancuerna: 4×12","Elevaciones laterales: 3×15","Curl bíceps: 3×15","Extensiones tríceps: 3×15"] },
            { day: "Martes",  focus: "Tren Inferior + Cardio",     exercises: ["Sentadillas: 4×15","Zancadas caminando: 3×12","Peso muerto rumano: 3×12","Cardio moderado: 20 min"] },
            { day: "Jueves",  focus: "Core + HIIT",                exercises: ["Plancha: 3×60s","Crunch: 3×20","Oblicuos: 3×15","HIIT: 20 min"] },
            { day: "Viernes", focus: "Cuerpo Completo en Circuito",exercises: ["Burpees: 3×10","Sentadilla+press: 3×12","Remo+curl: 3×12","Plancha+rotación: 3×10","Saltos: 3×15"] },
          ],
          5: [
            { day: "Lunes",     focus: "Circuito Tren Superior",     exercises: ["Flexiones: 4×15","Remo mancuerna: 4×12","Elevaciones laterales: 3×15","Curl bíceps: 3×15","Extensiones tríceps: 3×15"] },
            { day: "Martes",    focus: "Tren Inferior + Cardio",     exercises: ["Sentadillas: 4×15","Zancadas caminando: 3×12","Peso muerto rumano: 3×12","Cardio moderado: 20 min"] },
            { day: "Miércoles", focus: "Core + HIIT",                exercises: ["Plancha: 3×60s","Crunch: 3×20","Oblicuos: 3×15","HIIT: 20 min"] },
            { day: "Jueves",    focus: "Descanso activo",            exercises: ["Yoga o pilates: 30 min"] },
            { day: "Viernes",   focus: "Cuerpo Completo en Circuito",exercises: ["Burpees: 3×10","Sentadilla+press: 3×12","Remo+curl: 3×12","Plancha+rotación: 3×10","Saltos: 3×15"] },
          ],
          6: [
            { day: "Lunes",     focus: "Circuito Tren Superior",     exercises: ["Flexiones: 4×15","Remo mancuerna: 4×12","Elevaciones laterales: 3×15","Curl bíceps: 3×15","Extensiones tríceps: 3×15"] },
            { day: "Martes",    focus: "Tren Inferior + Cardio",     exercises: ["Sentadillas: 4×15","Zancadas caminando: 3×12","Peso muerto rumano: 3×12","Cardio moderado: 20 min"] },
            { day: "Miércoles", focus: "Core + HIIT",                exercises: ["Plancha: 3×60s","Crunch: 3×20","Oblicuos: 3×15","HIIT: 20 min"] },
            { day: "Jueves",    focus: "Cuerpo Completo en Circuito",exercises: ["Burpees: 3×10","Sentadilla+press: 3×12","Remo+curl: 3×12","Plancha+rotación: 3×10","Saltos: 3×15"] },
            { day: "Viernes",   focus: "Fuerza + Cardio",            exercises: ["Peso muerto: 3×8","Press banca: 3×10","Remo en máquina: 3×10","Carrera moderada: 20 min"] },
            { day: "Sábado",    focus: "Cardio + Estiramiento",      exercises: ["Carrera moderada: 30-40 min","Estiramientos completos: 15 min"] },
          ],
        }
      }
    },
    en: {
      "weight-loss": {
        name: "Weight Loss", icon: "🔥",
        description: "Cardiovascular routine with functional training to burn fat and improve your fitness.",
        splits: {
          3: [
            { day: "Monday",    focus: "Cardio + Upper Body",      exercises: ["Jumping jacks: 3×30","Bench press: 3×12","Dumbbell rows: 3×12","Dips: 3×10","Plank: 3×45s"] },
            { day: "Wednesday", focus: "HIIT + Core",              exercises: ["Burpees: 4×10","Mountain climbers: 4×20","Sprint 30s / rest 30s ×8","Crunches: 3×20","Bicycle crunch: 3×20"] },
            { day: "Friday",    focus: "Full-Body Circuit",        exercises: ["Jump squats: 3×15","Push-ups: 3×12","Inverted rows: 3×12","Climbers: 3×20","Jump rope: 5 min"] },
          ],
          4: [
            { day: "Monday",    focus: "Cardio + Upper Body",      exercises: ["Jumping jacks: 3×30","Bench press: 3×12","Dumbbell rows: 3×12","Dips: 3×10","Plank: 3×45s"] },
            { day: "Tuesday",   focus: "Cardio + Lower Body",      exercises: ["Steady run: 20 min","Squats: 3×15","Lunges: 3×12 each leg","Romanian deadlift: 3×12","Box jumps: 3×10"] },
            { day: "Thursday",  focus: "HIIT + Core",              exercises: ["Burpees: 4×10","Mountain climbers: 4×20","Sprint 30s / rest 30s ×8","Crunches: 3×20","Bicycle crunch: 3×20"] },
            { day: "Friday",    focus: "Full-Body Circuit",        exercises: ["Jump squats: 3×15","Push-ups: 3×12","Inverted rows: 3×12","Climbers: 3×20","Jump rope: 5 min"] },
          ],
          5: [
            { day: "Monday",    focus: "Cardio + Upper Body",      exercises: ["Jumping jacks: 3×30","Bench press: 3×12","Dumbbell rows: 3×12","Dips: 3×10","Plank: 3×45s"] },
            { day: "Tuesday",   focus: "Cardio + Lower Body",      exercises: ["Steady run: 20 min","Squats: 3×15","Lunges: 3×12 each leg","Romanian deadlift: 3×12","Box jumps: 3×10"] },
            { day: "Wednesday", focus: "Active rest",              exercises: ["Walk: 30-40 min","Stretching: 15 min"] },
            { day: "Thursday",  focus: "HIIT + Core",              exercises: ["Burpees: 4×10","Mountain climbers: 4×20","Sprint 30s / rest 30s ×8","Crunches: 3×20","Bicycle crunch: 3×20"] },
            { day: "Friday",    focus: "Full-Body Circuit",        exercises: ["Jump squats: 3×15","Push-ups: 3×12","Inverted rows: 3×12","Climbers: 3×20","Jump rope: 5 min"] },
          ],
          6: [
            { day: "Monday",    focus: "Cardio + Upper Body",      exercises: ["Jumping jacks: 3×30","Bench press: 3×12","Dumbbell rows: 3×12","Dips: 3×10","Plank: 3×45s"] },
            { day: "Tuesday",   focus: "Cardio + Lower Body",      exercises: ["Steady run: 20 min","Squats: 3×15","Lunges: 3×12 each leg","Romanian deadlift: 3×12","Box jumps: 3×10"] },
            { day: "Wednesday", focus: "HIIT + Core",              exercises: ["Burpees: 4×10","Mountain climbers: 4×20","Sprint 30s / rest 30s ×8","Crunches: 3×20","Bicycle crunch: 3×20"] },
            { day: "Thursday",  focus: "Full-Body Circuit",        exercises: ["Jump squats: 3×15","Push-ups: 3×12","Inverted rows: 3×12","Climbers: 3×20","Jump rope: 5 min"] },
            { day: "Friday",    focus: "Moderate Cardio + Core",   exercises: ["Cycling or swimming: 40 min","Side plank: 3×30s","Russian twist: 3×20","Stretching: 10 min"] },
            { day: "Saturday",  focus: "Light Cardio",             exercises: ["Brisk walk: 45 min","Gentle yoga: 15 min"] },
          ],
        }
      },
      "muscle-gain": {
        name: "Muscle Gain", icon: "💪",
        description: "Strength routine based on muscle-group splits to maximise hypertrophy.",
        splits: {
          3: [
            { day: "Monday",    focus: "Chest + Triceps",   exercises: ["Bench press: 4×8","Incline press: 3×10","Flyes: 3×12","Dips: 3×10","Triceps extensions: 3×12"] },
            { day: "Wednesday", focus: "Back + Biceps",     exercises: ["Pull-ups: 4×6","Barbell rows: 4×8","Lat pulldown: 3×10","Bicep curls: 3×12","Hammer curls: 3×12"] },
            { day: "Friday",    focus: "Legs + Shoulders",  exercises: ["Squat: 4×8","Leg press: 3×10","Quad extensions: 3×12","Military press: 3×8","Lateral raises: 3×12"] },
          ],
          4: [
            { day: "Monday",    focus: "Chest + Triceps",   exercises: ["Bench press: 4×8","Incline press: 3×10","Flyes: 3×12","Dips: 3×10","Triceps extensions: 3×12"] },
            { day: "Tuesday",   focus: "Back + Biceps",     exercises: ["Pull-ups: 4×6","Barbell rows: 4×8","Lat pulldown: 3×10","Bicep curls: 3×12","Hammer curls: 3×12"] },
            { day: "Thursday",  focus: "Legs",              exercises: ["Squat: 4×8","Leg press: 3×10","Quad extensions: 3×12","Leg curls: 3×12","Calf raises: 4×15"] },
            { day: "Friday",    focus: "Shoulders + Core",  exercises: ["Military press: 4×8","Lateral raises: 3×12","Rear flyes: 3×12","Shrugs: 3×12","Plank: 3×60s"] },
          ],
          5: [
            { day: "Monday",    focus: "Chest + Triceps",   exercises: ["Bench press: 4×8","Incline press: 3×10","Flyes: 3×12","Dips: 3×10","Triceps extensions: 3×12"] },
            { day: "Tuesday",   focus: "Back + Biceps",     exercises: ["Pull-ups: 4×6","Barbell rows: 4×8","Lat pulldown: 3×10","Bicep curls: 3×12","Hammer curls: 3×12"] },
            { day: "Wednesday", focus: "Legs",              exercises: ["Squat: 4×8","Leg press: 3×10","Quad extensions: 3×12","Leg curls: 3×12","Calf raises: 4×15"] },
            { day: "Thursday",  focus: "Active rest",       exercises: ["Walk: 20-30 min","Stretching & mobility"] },
            { day: "Friday",    focus: "Shoulders + Core",  exercises: ["Military press: 4×8","Lateral raises: 3×12","Rear flyes: 3×12","Shrugs: 3×12","Plank: 3×60s"] },
          ],
          6: [
            { day: "Monday",    focus: "Chest + Triceps",          exercises: ["Bench press: 4×8","Incline press: 3×10","Flyes: 3×12","Dips: 3×10","Triceps extensions: 3×12"] },
            { day: "Tuesday",   focus: "Back + Biceps",            exercises: ["Pull-ups: 4×6","Barbell rows: 4×8","Lat pulldown: 3×10","Bicep curls: 3×12","Hammer curls: 3×12"] },
            { day: "Wednesday", focus: "Legs",                     exercises: ["Squat: 4×8","Leg press: 3×10","Quad extensions: 3×12","Leg curls: 3×12","Calf raises: 4×15"] },
            { day: "Thursday",  focus: "Shoulders + Core",         exercises: ["Military press: 4×8","Lateral raises: 3×12","Rear flyes: 3×12","Shrugs: 3×12","Plank: 3×60s"] },
            { day: "Friday",    focus: "Full Body — Strength",     exercises: ["Deadlift: 4×5","Bench press: 3×6","Goblet squat: 3×10","Dumbbell rows: 3×10"] },
            { day: "Saturday",  focus: "Arms + Mobility",          exercises: ["Bicep curls: 4×12","Triceps extensions: 4×12","Joint mobility: 20 min"] },
          ],
        }
      },
      "body-definition": {
        name: "Body Definition", icon: "⚡",
        description: "Combination of strength and cardio to tone muscles and reduce body fat.",
        splits: {
          3: [
            { day: "Monday",    focus: "Upper Body Circuit",        exercises: ["Push-ups: 4×15","Dumbbell rows: 4×12","Lateral raises: 3×15","Bicep curls: 3×15","Triceps extensions: 3×15"] },
            { day: "Wednesday", focus: "Lower Body + Cardio",       exercises: ["Squats: 4×15","Walking lunges: 3×12","Romanian deadlift: 3×12","Moderate cardio: 20 min"] },
            { day: "Friday",    focus: "Core + HIIT",               exercises: ["Plank: 3×60s","Crunches: 3×20","Obliques: 3×15","HIIT: 20 min"] },
          ],
          4: [
            { day: "Monday",    focus: "Upper Body Circuit",        exercises: ["Push-ups: 4×15","Dumbbell rows: 4×12","Lateral raises: 3×15","Bicep curls: 3×15","Triceps extensions: 3×15"] },
            { day: "Tuesday",   focus: "Lower Body + Cardio",       exercises: ["Squats: 4×15","Walking lunges: 3×12","Romanian deadlift: 3×12","Moderate cardio: 20 min"] },
            { day: "Thursday",  focus: "Core + HIIT",               exercises: ["Plank: 3×60s","Crunches: 3×20","Obliques: 3×15","HIIT: 20 min"] },
            { day: "Friday",    focus: "Full-Body Circuit",         exercises: ["Burpees: 3×10","Squat+press: 3×12","Row+curl: 3×12","Plank+rotation: 3×10","Jumps: 3×15"] },
          ],
          5: [
            { day: "Monday",    focus: "Upper Body Circuit",        exercises: ["Push-ups: 4×15","Dumbbell rows: 4×12","Lateral raises: 3×15","Bicep curls: 3×15","Triceps extensions: 3×15"] },
            { day: "Tuesday",   focus: "Lower Body + Cardio",       exercises: ["Squats: 4×15","Walking lunges: 3×12","Romanian deadlift: 3×12","Moderate cardio: 20 min"] },
            { day: "Wednesday", focus: "Core + HIIT",               exercises: ["Plank: 3×60s","Crunches: 3×20","Obliques: 3×15","HIIT: 20 min"] },
            { day: "Thursday",  focus: "Active rest",               exercises: ["Yoga or pilates: 30 min"] },
            { day: "Friday",    focus: "Full-Body Circuit",         exercises: ["Burpees: 3×10","Squat+press: 3×12","Row+curl: 3×12","Plank+rotation: 3×10","Jumps: 3×15"] },
          ],
          6: [
            { day: "Monday",    focus: "Upper Body Circuit",        exercises: ["Push-ups: 4×15","Dumbbell rows: 4×12","Lateral raises: 3×15","Bicep curls: 3×15","Triceps extensions: 3×15"] },
            { day: "Tuesday",   focus: "Lower Body + Cardio",       exercises: ["Squats: 4×15","Walking lunges: 3×12","Romanian deadlift: 3×12","Moderate cardio: 20 min"] },
            { day: "Wednesday", focus: "Core + HIIT",               exercises: ["Plank: 3×60s","Crunches: 3×20","Obliques: 3×15","HIIT: 20 min"] },
            { day: "Thursday",  focus: "Full-Body Circuit",         exercises: ["Burpees: 3×10","Squat+press: 3×12","Row+curl: 3×12","Plank+rotation: 3×10","Jumps: 3×15"] },
            { day: "Friday",    focus: "Strength + Cardio",         exercises: ["Deadlift: 3×8","Bench press: 3×10","Machine rows: 3×10","Moderate run: 20 min"] },
            { day: "Saturday",  focus: "Cardio + Stretching",       exercises: ["Moderate run: 30-40 min","Full stretching: 15 min"] },
          ],
        }
      }
    }
  };

  const AGE_INFO = {
    es: {
      "18-29": { intensity: "Alta",       rest: "60-90s entre series",  warmup: "5-10 min",  note: "Puedes entrenar con alta intensidad y recuperarte rápido. Aprovecha esta etapa para construir hábitos sólidos." },
      "30-39": { intensity: "Media-Alta", rest: "90s entre series",     warmup: "10 min",    note: "Añade más tiempo de calentamiento y presta atención a la movilidad articular." },
      "40-49": { intensity: "Media",      rest: "90-120s entre series", warmup: "15 min",    note: "Prioriza técnica sobre peso. Incluye trabajo de movilidad. Descansa bien entre sesiones." },
      "50+":   { intensity: "Moderada",   rest: "2 min entre series",   warmup: "15-20 min", note: "Opta por ejercicios de bajo impacto. Consulta con tu médico antes de comenzar un nuevo programa." }
    },
    en: {
      "18-29": { intensity: "High",         rest: "60-90s between sets",  warmup: "5-10 min",  note: "You can train at high intensity and recover quickly. Use this stage to build solid habits." },
      "30-39": { intensity: "Medium-High",  rest: "90s between sets",     warmup: "10 min",    note: "Add more warm-up time and pay attention to joint mobility." },
      "40-49": { intensity: "Medium",       rest: "90-120s between sets", warmup: "15 min",    note: "Prioritise technique over weight. Include mobility work. Rest well between sessions." },
      "50+":   { intensity: "Moderate",     rest: "2 min between sets",   warmup: "15-20 min", note: "Choose low-impact exercises. Consult your doctor before starting a new programme." }
    }
  };

  const BODY_ADVICE = {
    es: {
      slim:    "Como ectomorfo, enfócate en superávit calórico moderado y series de 8-12 repeticiones. La consistencia es clave para ganar masa.",
      average: "Tu morfología equilibrada responde bien a casi cualquier enfoque. Mantén la consistencia y ajusta según resultados.",
      large:   "Aprovecha tu fuerza natural. Incluye cardio 2-3 veces por semana para mejorar resistencia cardiovascular.",
      heavy:   "Combina déficit calórico moderado con entrenamiento de fuerza para preservar músculo mientras reduces grasa."
    },
    en: {
      slim:    "As an ectomorph, focus on a moderate caloric surplus and sets of 8-12 reps. Consistency is key to gaining mass.",
      average: "Your balanced physique responds well to almost any approach. Stay consistent and adjust based on results.",
      large:   "Take advantage of your natural strength. Include cardio 2-3 times a week to improve cardiovascular endurance.",
      heavy:   "Combine a moderate caloric deficit with strength training to preserve muscle while reducing fat."
    }
  };

  const routines   = ROUTINES[lang];
  const ageInfo    = AGE_INFO[lang];
  const bodyAdvice = BODY_ADVICE[lang];

  // Hide all sections upfront so early-return paths don't leave them visible
  sections.forEach(s => s.style.display = "none");
  resultEl.style.display = "none";
  updateGenderImages();

  // ── View mode (mirutina.php) ───────────────────────────────────────────────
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

  // Restaurar rutina pendiente guardada antes de iniciar sesión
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

  sections[0].style.display = "block";

  function classKey(cls, map) {
    for (const [key, test] of Object.entries(map)) {
      if (cls.includes(test)) return key;
    }
    return null;
  }

  async function saveRoutine() {
    if (!resultEl.dataset.userId) return;
    try {
      const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
      const res = await fetch('assets/php/guardarrutina.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrfToken },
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
            <p>${ui.notSaved}</p>
            <p>${data.error || (lang === 'en' ? 'You need a plan to save routines.' : 'Necesitas un plan para guardar rutinas.')}</p>
            <a href="planes.php" class="restart-btn" style="display:inline-block;margin-top:10px;">${ui.viewPlans}</a>
          `;
          actionsEl.prepend(banner);
        }
      }
    } catch (e) {
      console.error('Error saving routine:', e);
    }
  }

  function showResult(viewMode = false) {
    const routine = routines[selections.goal];
    if (!routine) return;

    const loggedIn = !!resultEl.dataset.userId;
    if (!loggedIn && !viewMode) {
      localStorage.setItem('pendingRoutine', JSON.stringify({
        age:      selections.age,
        gender:   selections.gender,
        days:     selections.days,
        bodyType: selections.bodyType,
        goal:     selections.goal
      }));

      const fakeDays = [1,2,3,4,5,6].slice(0, selections.days || 3);
      const fakeDaysHTML = fakeDays.map(() => `
        <div class="routine-day">
          <div class="routine-day-header">
            <h3 class="placeholder-text">██████ ████</h3>
            <span class="routine-day-focus placeholder-text">████████ ██████</span>
          </div>
          <ul>
            <li class="placeholder-text">████████████ ██ ████ × ██</li>
            <li class="placeholder-text">█████████ ██ × ██</li>
            <li class="placeholder-text">████████████ ██ × ██</li>
            <li class="placeholder-text">███████ ██████ × ██</li>
          </ul>
        </div>
      `).join('');

      resultEl.innerHTML = `
        <div class="routine-result-header">
          <div class="routine-result-icon">🏋️</div>
          <h1 style="color:var(--accent)">${lang === 'en' ? 'YOUR PERSONALISED PLAN' : 'TU PLAN PERSONALIZADO'}</h1>
          <h2 class="placeholder-text" style="font-size:2rem;font-weight:800;color:var(--text)">████████ ██████████</h2>
          <p class="placeholder-text routine-description">████████████ ████ ██████ ████████ ██ ████████████ ██████ ████████████ ██ ████.</p>
        </div>
        <div class="routine-result-cards">
          ${[1,2,3,4].map(() => `
            <div class="info-card">
              <div class="info-card-icon">██</div>
              <h4 class="placeholder-text">████████</h4>
              <p class="placeholder-text">██████</p>
            </div>
          `).join('')}
        </div>
        <div class="routine-weekly-plan">
          <h2 class="placeholder-text" style="font-size:1.6rem;font-weight:800;color:var(--text)">████ ██████████</h2>
          <div class="routine-days-grid">${fakeDaysHTML}</div>
        </div>
      `;
      resultEl.style.display = "block";
      resultEl.style.filter = "blur(6px)";
      resultEl.style.userSelect = "none";
      resultEl.style.pointerEvents = "none";

      document.body.style.overflow = "hidden";
      const paywall = document.createElement("div");
      paywall.className = "routine-paywall";
      paywall.innerHTML = `
        <div class="routine-lock-card">
          <span class="routine-lock-emoji">🔒</span>
          <h3>${ui.unlockTitle}</h3>
          <p>${ui.unlockBody}</p>
          <div class="routine-lock-btns">
            <a href="registrar.php?return=rutina" class="lock-btn lock-btn--primary">${ui.createAccount}</a>
            <a href="login.php?return=rutina"     class="lock-btn lock-btn--secondary">${ui.haveAccount}</a>
          </div>
        </div>
      `;
      document.body.appendChild(paywall);
      return;
    }

    const age      = ageInfo[selections.age]         || ageInfo['18-29'];
    const advice   = bodyAdvice[selections.bodyType]  || bodyAdvice['average'];
    const split    = routine.splits[selections.days]  || routine.splits[3];

    const daysHTML = split.map(day => `
      <div class="routine-day ${day.exercises.length === 1 && day.exercises[0].toLowerCase().includes('rest') || day.exercises[0].toLowerCase().includes('descanso') ? 'rest-day' : ''}">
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
        <h2>${ui.weeklyPlan(selections.days)}</h2>
        <div class="routine-days-grid">${daysHTML}</div>
      </div>
      <div class="routine-result-actions">
        ${viewMode
          ? `<a class="restart-btn" href="rutina.php">${ui.generateNew}</a>`
          : `<button class="restart-btn" onclick="location.reload()">${ui.generateAnother}</button>`
        }
      </div>`;

    resultEl.innerHTML = `
      <div class="routine-result-header">
        <div class="routine-result-icon">${routine.icon}</div>
        <h1>${ui.personalTitle}</h1>
        <h2>${routine.name}</h2>
        <p class="routine-description">${routine.description}</p>
      </div>

      <div class="routine-result-cards">
        <div class="info-card">
          <div class="info-card-icon">⚡</div>
          <h4>${ui.intensity}</h4>
          <p>${age.intensity}</p>
        </div>
        <div class="info-card">
          <div class="info-card-icon">🌡️</div>
          <h4>${ui.warmup}</h4>
          <p>${age.warmup}</p>
        </div>
        <div class="info-card">
          <div class="info-card-icon">⏱️</div>
          <h4>${ui.restBetween}</h4>
          <p>${age.rest}</p>
        </div>
        <div class="info-card">
          <div class="info-card-icon">📆</div>
          <h4>${ui.daysPerWeek}</h4>
          <p>${selections.days}</p>
        </div>
      </div>

      <div class="routine-result-notes">
        <div class="result-note">
          <strong>${ui.ageNote(selections.age)}:</strong>
          <span>${age.note}</span>
        </div>
        <div class="result-note">
          <strong>${ui.bodyAdviceTitle}</strong>
          <span>${advice}</span>
        </div>
      </div>

      ${weeklyPlanHTML}
    `;

    resultEl.style.display = "block";
    mainEl.scrollIntoView({ behavior: "smooth", block: "start" });

    if (!viewMode) saveRoutine();
  }

  document.querySelectorAll(".routine-item a").forEach(link => {
    link.addEventListener("click", e => {
      e.preventDefault();
      const section = sections[currentIndex];
      const itemCls = (link.closest(".routine-item")?.className) || "";

      if (section.classList.contains("routine-gender-section")) {
        selections.gender = itemCls.includes("gender-female") ? "female" : "male";
        updateGenderImages();
      } else if (section.classList.contains("routine-age-section")) {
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
