const APP_KEY = "labtrack_demo_v2"
const SESSION_KEY = "labtrack_session_v2"

const roleInfo = {
  paciente: {
    label: "Paciente",
    example: "nombre@gmail.com",
    explanation:
      "Ingresa tu correo personal, por ejemplo, nombre@gmail.com. Debes utilizar el mismo correo con el que registraste tu cuenta en LAB-TRACK.",
    prefix: "PAC",
  },
  odontologo: {
    label: "Odontólogo",
    example: "nombre@odontologo.com",
    explanation:
      "Ingresa el correo asociado a tu cuenta de odontólogo. Para ingresar, debes estar previamente registrado o autorizado por una clínica en LAB-TRACK.",
    prefix: "ODO",
  },
  clinica: {
    label: "Clínica odontológica",
    example: "contacto@clinica.com",
    explanation:
      "Ingresa el correo institucional asociado a la cuenta de tu clínica, por ejemplo, contacto@clinica.com.",
    prefix: "CLI",
  },
}

const stages = [
  "Solicitud registrada",
  "Información revisada",
  "Registros recibidos",
  "Diseño o modelado",
  "Fabricación",
  "Control de calidad",
  "Prueba clínica",
  "Finalizada",
  "Entregada",
]

const initialState = {
  users: [
    {
      id: "PAC-001",
      role: "paciente",
      name: "Valentina Rojas",
      email: "valentina@gmail.com",
      phone: "300 555 0121",
      passwordHash:
        "b22f213ec710f0b0e86297d10279d69171f50f01a04edf40f472a563e7ad8576",
      active: true,
    },
    {
      id: "ODO-001",
      role: "odontologo",
      name: "Dr. Santiago Mora",
      email: "santiago@odontologo.com",
      phone: "301 555 0188",
      license: "RO-45821",
      specialty: "Rehabilitación oral",
      passwordHash:
        "b22f213ec710f0b0e86297d10279d69171f50f01a04edf40f472a563e7ad8576",
      active: true,
    },
    {
      id: "ODO-002",
      role: "odontologo",
      name: "Dra. Elena Páez",
      email: "elena@odontologo.com",
      phone: "302 555 0177",
      license: "RO-51022",
      specialty: "Prostodoncia",
      passwordHash:
        "b22f213ec710f0b0e86297d10279d69171f50f01a04edf40f472a563e7ad8576",
      active: true,
    },
    {
      id: "CLI-001",
      role: "clinica",
      name: "Clínica Sonrisa",
      email: "contacto@clinica.com",
      phone: "601 555 0100",
      nit: "901.458.220-1",
      address: "Calle 85 # 14-20",
      passwordHash:
        "b22f213ec710f0b0e86297d10279d69171f50f01a04edf40f472a563e7ad8576",
      active: true,
    },
    {
      id: "CLI-002",
      role: "clinica",
      name: "Centro Oral Norte",
      email: "info@centrooral.co",
      phone: "601 555 0190",
      nit: "901.881.120-2",
      address: "Carrera 19 # 120-30",
      passwordHash:
        "b22f213ec710f0b0e86297d10279d69171f50f01a04edf40f472a563e7ad8576",
      active: true,
    },
  ],
  links: [
    {
      id: "VIN-001",
      clinicId: "CLI-001",
      doctorId: "ODO-001",
      status: "Activo",
      requestedAt: "2025-05-04T10:00:00",
    },
    {
      id: "VIN-002",
      clinicId: "CLI-002",
      doctorId: "ODO-001",
      status: "Activo",
      requestedAt: "2025-05-12T10:00:00",
    },
    {
      id: "VIN-003",
      clinicId: "CLI-001",
      doctorId: "ODO-002",
      status: "Pendiente",
      requestedAt: "2025-06-10T09:20:00",
    },
  ],
  patients: [
    {
      id: "PAC-001",
      userId: "PAC-001",
      name: "Valentina Rojas",
      document: "CC 1020458812",
      email: "valentina@gmail.com",
      phone: "300 555 0121",
      doctorId: "ODO-001",
      clinicId: "CLI-001",
      createdAt: "2025-05-20",
    },
    {
      id: "PAC-002",
      userId: null,
      name: "Mateo Castillo",
      document: "CC 1012882210",
      email: "mateo@gmail.com",
      phone: "311 555 0129",
      doctorId: "ODO-001",
      clinicId: "CLI-001",
      createdAt: "2025-05-22",
    },
    {
      id: "PAC-003",
      userId: null,
      name: "Laura Méndez",
      document: "CC 52344190",
      email: "laura@gmail.com",
      phone: "315 555 0144",
      doctorId: "ODO-001",
      clinicId: "CLI-001",
      createdAt: "2025-05-15",
    },
    {
      id: "PAC-004",
      userId: null,
      name: "Andrés López",
      document: "CC 79440112",
      email: "andres@gmail.com",
      phone: "320 555 0105",
      doctorId: "ODO-001",
      clinicId: "CLI-002",
      createdAt: "2025-06-06",
    },
  ],
  orders: [
    {
      id: "LT-001",
      patientId: "PAC-001",
      doctorId: "ODO-001",
      clinicId: "CLI-001",
      type: "Corona dental",
      description: "Corona unitaria en zirconio, pieza 24, tono A2.",
      createdAt: "2025-06-02",
      delivery: "2025-06-20",
      status: "En proceso",
      stage: "Fabricación",
      progress: 58,
      observations: "Diseño aprobado. Fabricación en curso.",
      incomplete: false,
      history: [
        {
          date: "2025-06-12T08:42:00",
          user: "Dr. Santiago Mora",
          role: "Odontólogo",
          action: "Actualizó la etapa",
          from: "Diseño o modelado",
          to: "Fabricación",
          note: "Diseño validado para continuar.",
        },
        {
          date: "2025-06-10T16:18:00",
          user: "Dr. Santiago Mora",
          role: "Odontólogo",
          action: "Aprobó el diseño",
          from: "Registros recibidos",
          to: "Diseño o modelado",
          note: "Se verificó ajuste y tono.",
        },
      ],
    },
    {
      id: "LT-002",
      patientId: "PAC-002",
      doctorId: "ODO-001",
      clinicId: "CLI-001",
      type: "Prótesis parcial removible",
      description: "Prótesis parcial removible inferior en resina acrílica.",
      createdAt: "2025-05-27",
      delivery: "2025-06-18",
      status: "Requiere revisión",
      stage: "Prueba clínica",
      progress: 72,
      observations: "Pendiente prueba clínica y registro de ajustes.",
      incomplete: false,
      history: [
        {
          date: "2025-06-11T14:20:00",
          user: "Dr. Santiago Mora",
          role: "Odontólogo",
          action: "Solicitó revisión clínica",
          from: "Control de calidad",
          to: "Prueba clínica",
          note: "Programar prueba antes de continuar.",
        },
      ],
    },
    {
      id: "LT-003",
      patientId: "PAC-003",
      doctorId: "ODO-001",
      clinicId: "CLI-001",
      type: "Puente dental",
      description: "Puente de tres unidades metal-cerámica.",
      createdAt: "2025-05-15",
      delivery: "2025-06-14",
      status: "Finalizada",
      stage: "Finalizada",
      progress: 92,
      observations: "Lista para entrega en clínica.",
      incomplete: false,
      history: [
        {
          date: "2025-06-12T11:10:00",
          user: "Dr. Santiago Mora",
          role: "Odontólogo",
          action: "Marcó la orden como finalizada",
          from: "Control de calidad",
          to: "Finalizada",
          note: "Control clínico satisfactorio.",
        },
      ],
    },
    {
      id: "LT-004",
      patientId: "PAC-004",
      doctorId: "ODO-001",
      clinicId: "CLI-002",
      type: "Corona sobre implante",
      description: "Corona sobre implante en zirconio.",
      createdAt: "2025-06-06",
      delivery: "2025-06-27",
      status: "En proceso",
      stage: "Diseño o modelado",
      progress: 38,
      observations: "Pendiente confirmación del tono.",
      incomplete: true,
      history: [
        {
          date: "2025-06-09T09:00:00",
          user: "Dr. Santiago Mora",
          role: "Odontólogo",
          action: "Registró el diseño",
          from: "Registros recibidos",
          to: "Diseño o modelado",
          note: "Se requiere confirmar el tono.",
        },
      ],
    },
  ],
  notifications: [
    {
      id: "NOT-001",
      roles: ["paciente", "odontologo", "clinica"],
      userIds: ["PAC-001", "ODO-001", "CLI-001"],
      title: "La orden LT-001 avanzó a fabricación",
      message: "La etapa fue actualizada por el Dr. Santiago Mora.",
      orderId: "LT-001",
      date: "2025-06-12T08:42:00",
      readBy: [],
    },
    {
      id: "NOT-002",
      roles: ["odontologo", "clinica"],
      userIds: ["ODO-001", "CLI-001"],
      title: "LT-002 requiere revisión",
      message: "La prueba clínica está pendiente de registro.",
      orderId: "LT-002",
      date: "2025-06-11T14:20:00",
      readBy: [],
    },
    {
      id: "NOT-003",
      roles: ["clinica"],
      userIds: ["CLI-001"],
      title: "Nueva solicitud de vinculación",
      message: "Dra. Elena Páez solicita acceso a Clínica Sonrisa.",
      orderId: null,
      date: "2025-06-10T09:20:00",
      readBy: [],
    },
  ],
}

let state = loadState()
let session = loadSession()
let ui = {
  authMode: "login",
  authRole: "paciente",
  view: "dashboard",
  activeClinic: null,
  filter: "",
  statusFilter: "",
  stageFilter: "",
  menuOpen: false,
  profileEditing: false,
}

const app = document.querySelector("#app")
const modalRoot = document.querySelector("#modal-root")
const toastRoot = document.querySelector("#toast-root")

function loadState() {
  try {
    const saved = localStorage.getItem(APP_KEY)
    return saved ? JSON.parse(saved) : structuredClone(initialState)
  } catch {
    return structuredClone(initialState)
  }
}

function saveState() {
  localStorage.setItem(APP_KEY, JSON.stringify(state))
}

function loadSession() {
  try {
    return JSON.parse(sessionStorage.getItem(SESSION_KEY)) || null
  } catch {
    return null
  }
}

function saveSession() {
  if (session) sessionStorage.setItem(SESSION_KEY, JSON.stringify(session))
  else sessionStorage.removeItem(SESSION_KEY)
}

async function hashPassword(value) {
  const bytes = new TextEncoder().encode(value)
  const digest = await crypto.subtle.digest("SHA-256", bytes)
  return [...new Uint8Array(digest)]
    .map((byte) => byte.toString(16).padStart(2, "0"))
    .join("")
}

function escapeHtml(value = "") {
  return String(value)
    .replaceAll("&", "&amp;")
    .replaceAll("<", "&lt;")
    .replaceAll(">", "&gt;")
    .replaceAll('"', "&quot;")
    .replaceAll("'", "&#039;")
}

function uid(prefix, items) {
  const highest = items.reduce((max, item) => {
    const number = Number.parseInt(item.id?.split("-")[1], 10)
    return Number.isNaN(number) ? max : Math.max(max, number)
  }, 0)
  return `${prefix}-${String(highest + 1).padStart(3, "0")}`
}

function userById(id) {
  return state.users.find((user) => user.id === id)
}

function patientById(id) {
  return state.patients.find((patient) => patient.id === id)
}

function currentUser() {
  if (window.labTrackAuthenticatedUser) {
    return window.labTrackAuthenticatedUser
  }

  return session ? userById(session.userId) : null
}

function nowLabel(value) {
  return new Intl.DateTimeFormat("es-CO", {
    day: "2-digit",
    month: "short",
    year: "numeric",
    hour: "2-digit",
    minute: "2-digit",
  }).format(new Date(value))
}

function dateLabel(value) {
  if (!value) return "Sin definir"
  return new Intl.DateTimeFormat("es-CO", {
    day: "2-digit",
    month: "short",
    year: "numeric",
  }).format(new Date(`${value}T12:00:00`))
}

function initials(name) {
  return name
    .replace(/Dr(a)?\.\s/, "")
    .split(" ")
    .map((part) => part[0])
    .slice(0, 2)
    .join("")
    .toUpperCase()
}

function icon(name) {
  const paths = {
    dashboard: '<path d="M4 4h6v6H4zM14 4h6v4h-6zM14 12h6v8h-6zM4 14h6v6H4z"/>',
    users:
      '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
    tooth:
      '<path d="M12 3c-1.7 0-2.4-1-4.4-1C4.5 2 3 4.8 3 7.5c0 4.6 2.2 6.1 3.1 10.1.4 1.7.9 4.4 2.5 4.4 2 0 1.5-6 3.4-6s1.4 6 3.4 6c1.6 0 2.1-2.7 2.5-4.4.9-4 3.1-5.5 3.1-10.1C21 4.8 19.5 2 16.4 2 14.4 2 13.7 3 12 3Z"/>',
    history:
      '<path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5M12 7v5l3 2"/>',
    bell: '<path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/>',
    profile: '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
    search: '<circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>',
    plus: '<path d="M12 5v14M5 12h14"/>',
    building:
      '<path d="M4 21V5l8-3 8 3v16M8 8h2M14 8h2M8 12h2M14 12h2M9 21v-5h6v5"/>',
    link: '<path d="M10 13a5 5 0 0 0 7.5.5l2-2a5 5 0 0 0-7-7l-1.1 1.1"/><path d="M14 11a5 5 0 0 0-7.5-.5l-2 2a5 5 0 0 0 7 7l1.1-1.1"/>',
    alert: '<path d="M12 3 2 21h20L12 3Z"/><path d="M12 9v5M12 18h.01"/>',
    check: '<path d="m5 12 4 4L19 6"/>',
    menu: '<path d="M4 7h16M4 12h16M4 17h16"/>',
    more: '<circle cx="12" cy="5" r="1.5" fill="currentColor" stroke="none"/><circle cx="12" cy="12" r="1.5" fill="currentColor" stroke="none"/><circle cx="12" cy="19" r="1.5" fill="currentColor" stroke="none"/>',
    close: '<path d="m6 6 12 12M18 6 6 18"/>',
    logout:
      '<path d="M10 17l5-5-5-5M15 12H3M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>',
    reports: '<path d="M4 19V9M10 19V5M16 19v-7M22 19H2"/>',
    edit: '<path d="m12 20 9-9-4-4-9 9-1 5 5-1ZM14 6l4 4"/>',
  }
  return `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${paths[name] || paths.dashboard}</svg>`
}

function statusTone(value) {
  const text = value.toLowerCase()
  if (
    text.includes("final") ||
    text.includes("entreg") ||
    text.includes("activo") ||
    text.includes("aprob")
  )
    return "green"
  if (
    text.includes("retras") ||
    text.includes("rechaz") ||
    text.includes("desactiv")
  )
    return "red"
  if (
    text.includes("requiere") ||
    text.includes("pendiente") ||
    text.includes("incomplet")
  )
    return "orange"
  if (text.includes("revisión")) return "purple"
  return "blue"
}

function status(value) {
  return `<span class="status ${statusTone(value)}">${escapeHtml(value)}</span>`
}

function toast(message, type = "success") {
  toastRoot.innerHTML = `<div class="toast ${
    type === "error" ? "error" : ""
  }">${icon(type === "error" ? "alert" : "check")}<span>${escapeHtml(message)}</span></div>`
  window.clearTimeout(toast.timer)
  toast.timer = window.setTimeout(() => (toastRoot.innerHTML = ""), 3000)
}

function emailTip(role) {
  const info = roleInfo[role]
  return `<div class="email-tip"><b>@</b><div><strong>Ejemplo: ${info.example}</strong><p>${info.explanation}</p></div></div>`
}

function renderAuth(message = "") {
  const role = ui.authRole
  const mode = ui.authMode
  const titles = {
    login: ["Bienvenido a LAB-TRACK", "Ingresa con tu cuenta para continuar."],
    register: [
      "Crea tu cuenta",
      "Completa los datos correspondientes a tu perfil.",
    ],
    forgot: [
      "Recuperar contraseña",
      "Te mostraremos el flujo de recuperación de demostración.",
    ],
    reset: [
      "Restablecer contraseña",
      "Define una contraseña nueva de al menos ocho caracteres.",
    ],
  }
  app.innerHTML = `
    <main class="auth">
      <section class="auth-brand">
        <div class="brand-logo-shell"><img class="logo large" src="/lab-track-logo.jpg" alt="LAB-TRACK" /></div>
        <div class="auth-copy">
          <span>TRAZABILIDAD ODONTOLÓGICA</span>
          <h1>Cada prótesis.<br />Cada etapa.<br /><em>Siempre visible.</em></h1>
          <p>Gestiona pacientes, órdenes y autorizaciones con una experiencia clara para pacientes, odontólogos y clínicas.</p>
          <ul class="auth-points"><li><i>✓</i> Seguimiento visual y trazable</li><li><i>✓</i> Información separada por clínica</li><li><i>✓</i> Acceso según cuenta y autorización</li></ul>
        </div>
      </section>
      <section class="auth-panel">
        <div class="auth-card">
          <div class="mobile-auth-logo"><img class="logo" src="/lab-track-logo.jpg" alt="LAB-TRACK" /></div>
          <span class="eyebrow">Acceso seguro de demostración</span>
          <h2>${titles[mode][0]}</h2>
          <p>${titles[mode][1]}</p>
          ${
            mode === "login" || mode === "register"
              ? `<div class="auth-tabs"><button class="${
                  mode === "login" ? "active" : ""
                }" data-auth-mode="login">Iniciar sesión</button><button class="${
                  mode === "register" ? "active" : ""
                }" data-auth-mode="register">Registrarse</button></div>`
              : ""
          }
          ${
            message
              ? `<div class="status-message ${
                  message.startsWith("✓") ? "success" : "error"
                }">${escapeHtml(message.replace(/^✓\s*/, ""))}</div>`
              : ""
          }
          ${authForm(mode, role)}
          <div class="auth-note">Demostración local: los datos se guardan en este navegador. Un sistema real requiere backend, autenticación segura y permisos verificados en servidor.</div>
        </div>
      </section>
    </main>`
  bindAuthEvents()
}

function authForm(mode, role) {
  if (mode === "forgot") {
    return `<form id="forgot-form">
      <div class="field"><label for="forgot-email">Correo electrónico *</label><input id="forgot-email" name="email" type="email" autocomplete="email" placeholder="tu@correo.com" /><span class="field-error"></span></div>
      <button class="primary full" type="submit">Enviar instrucciones</button>
      <div class="form-options"><button class="link-button" type="button" data-auth-mode="login">Volver al inicio de sesión</button></div>
    </form>`
  }
  if (mode === "reset") {
    return `<form id="reset-form">
      <div class="field"><label for="reset-password">Nueva contraseña *</label><div class="password-wrap"><input id="reset-password" name="password" type="password" minlength="8" /><button type="button" data-toggle-password="reset-password">Mostrar</button></div><span class="field-error"></span></div>
      <div class="field"><label for="reset-confirm">Confirmar contraseña *</label><div class="password-wrap"><input id="reset-confirm" name="confirm" type="password" minlength="8" /><button type="button" data-toggle-password="reset-confirm">Mostrar</button></div><span class="field-error"></span></div>
      <button class="primary full" type="submit">Guardar nueva contraseña</button>
      <div class="form-options"><button class="link-button" type="button" data-auth-mode="login">Cancelar</button></div>
    </form>`
  }
        const registrationFields = {
          paciente: `
            <div class="field-row">
              <div class="field">
                <label>Nombre *</label>
                <input name="nombre" placeholder="Tu nombre" />
                <span class="field-error"></span>
              </div>
              <div class="field">
                <label>Apellido *</label>
                <input name="apellido" placeholder="Tus apellidos" />
                <span class="field-error"></span>
              </div>
            </div>
            <div class="field-row">
              <div class="field">
                <label>Documento *</label>
                <input name="document" type="text" placeholder="Número de documento" />
                <span class="field-error"></span>
              </div>
              <div class="field">
                <label>Teléfono *</label>
                <input name="phone" type="tel" placeholder="300 000 0000" />
                <span class="field-error"></span>
              </div>
            </div>
          `,
          odontologo: `
            <div class="field-row">
              <div class="field">
                <label>Nombre *</label>
                <input name="nombre" placeholder="Tu nombre" />
                <span class="field-error"></span>
              </div>
              <div class="field">
                <label>Apellido *</label>
                <input name="apellido" placeholder="Tus apellidos" />
                <span class="field-error"></span>
              </div>
            </div>
            <div class="field-row">
              <div class="field">
                <label>Documento *</label>
                <input name="document" type="text" placeholder="Número de documento" />
                <span class="field-error"></span>
              </div>
              <div class="field">
                <label>Teléfono *</label>
                <input name="phone" type="tel" placeholder="300 000 0000" />
                <span class="field-error"></span>
              </div>
            </div>
          `
        };
  return `
    ${
  mode === "login"
    ? `<div class="role-tabs" aria-label="Tipo de acceso">
        <button
          type="button"
          class="${role !== "odontologo" ? "active" : ""}"
          data-login-access="usuario"
        >Usuario</button>
        <button
          type="button"
          class="${role === "odontologo" ? "active" : ""}"
          data-login-access="odontologo"
        >Odontólogo</button>
      </div>`
    : `<div class="role-tabs" aria-label="Tipo de cuenta">
        ${Object.entries(roleInfo)
          .filter(([key]) => key !== "clinica")
          .map(
            ([key, info]) =>
              `<button type="button" class="${
                key === role ? "active" : ""
              }" data-role="${key}">${info.label.replace(" odontológica", "")}</button>`,
          )
          .join("")}
      </div>`
}
    <form id="${mode}-form">
    ${mode === "register" ? `<input type="hidden" name="role" value="${role}" />` : ""}
      ${mode === "register" ? registrationFields[role] : ""}
      <div class="field"><label for="auth-email">Correo electrónico *</label><input id="auth-email" name="email" type="email" autocomplete="email" placeholder="${roleInfo[role].example}" /><span class="field-error"></span></div>
      ${emailTip(role)}
      <div class="field"><label for="auth-password">Contraseña *</label><div class="password-wrap"><input id="auth-password" name="password" type="password" autocomplete="${
        mode === "login" ? "current-password" : "new-password"
      }" placeholder="Mínimo 8 caracteres" /><button type="button" data-toggle-password="auth-password">Mostrar</button></div><span class="field-error"></span></div>
      ${
        mode === "login"
          ? `<div class="form-options"><label class="check"><input type="checkbox" /> Recordarme</label><button class="link-button" type="button" data-auth-mode="forgot">¿Olvidaste tu contraseña?</button></div>`
          : `<div class="field"><label class="check"><input name="terms" type="checkbox" /> Acepto el uso local de datos para esta demostración *</label><span class="field-error"></span></div>`
      }
      <button class="primary full" type="submit">${
        mode === "login" ? "Iniciar sesión" : "Crear cuenta"
      }</button>
      ${
        mode === "login"
          ? `<div class="auth-demo"><strong>Cuentas de prueba</strong><br />Paciente: valentina@gmail.com · Odontólogo: santiago@odontologo.com · Clínica: contacto@clinica.com<br />Contraseña para todas: <strong>Demo1234</strong></div>`
          : ""
      }
    </form>`
}


function bindAuthEvents() {
  document.querySelectorAll("[data-auth-mode]").forEach((button) => {
    button.addEventListener("click", () => {
      ui.authMode = button.dataset.authMode;
      renderAuth();
    });
  });

  document.querySelectorAll("[data-login-access]").forEach((button) => {
    button.addEventListener("click", () => {
      ui.authRole =
        button.dataset.loginAccess === "odontologo"
          ? "odontologo"
          : "paciente";

      renderAuth();
    });
  });

  document.querySelectorAll("[data-role]").forEach((button) => {
    button.addEventListener("click", () => {
      ui.authRole = button.dataset.role;
      renderAuth();
    });
  });

  document.querySelectorAll("[data-toggle-password]").forEach((button) => {
    button.addEventListener("click", () => {
      const input = document.querySelector(
        `#${button.dataset.togglePassword}`
      );
      input.type = input.type === "password" ? "text" : "password";
      button.textContent =
        input.type === "password" ? "Mostrar" : "Ocultar";
    });
  });

  document.querySelector("#login-form")?.addEventListener("submit", handleLogin);

  document
    .querySelector("#register-form")
    ?.addEventListener("submit", handleRegister);

  document
    .querySelector("#forgot-form")
    ?.addEventListener("submit", handleForgot);

  document
    .querySelector("#reset-form")
    ?.addEventListener("submit", handleReset);


}


function fieldError(form, name, message) {
  const input = form.elements[name]
  if (!input) return
  const field = input.closest(".field")
  field?.classList.toggle("invalid", Boolean(message))
  const error = field?.querySelector(".field-error")
  if (error) error.textContent = message || ""
}

function validEmail(value) {
  return /^[^\s@]+@[^\s@]+\.[a-zA-Z]{2,}$/.test(value)
}



async function handleLogin(event) {
  console.log("LA FUNCIÓN HANDLELOGIN SE ESTÁ EJECUTANDO");
  event.preventDefault();

  const form = event.currentTarget;
  const email = form.elements.email.value.trim().toLowerCase();
  const password = form.elements.password.value;

  fieldError(form, "email", "");
  fieldError(form, "password", "");

  if (!validEmail(email)) {
    return fieldError(form, "email", "Ingresa un correo válido.");
  }

  if (password.length < 8) {
    return fieldError(
      form,
      "password",
      "La contraseña debe tener al menos 8 caracteres."
    );
  }

  try {
    const csrfToken = document
      .querySelector('meta[name="csrf-token"]')
      .getAttribute("content");

    const response = await fetch("/login", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "X-CSRF-TOKEN": csrfToken,
        "Accept": "application/json",
      },
      body: JSON.stringify({
        correo: email,
        password: password
      })
});
console.log("RESPUESTA DEL LOGIN:", await response.clone().text());

console.log("¿Hubo redirección?:", response.redirected);
console.log("URL final:", response.url);
console.log("Estado HTTP:", response.status);
console.log("Tipo de respuesta:", response.type);


if (response.redirected) {
    window.location.assign(response.url);
    return;
}

    console.log("URL recibida:", response.url);
    console.log("Estado HTTP:", response.status);
    console.log("Respuesta redirigida:", response.redirected);

    if (!response.ok) {
      return renderAuth(
        "Correo o contraseña incorrectos. Revisa los datos e intenta nuevamente."
      );
    }

    renderAuth(
      "La respuesta del servidor no contiene una redirección."
    );

  } catch (error) {
    console.error("Error al iniciar sesión:", error);

    renderAuth(
      "No fue posible conectar con el servidor. Intenta nuevamente."
    );
  }
}

async function handleRegister(event) {
  event.preventDefault();

  const form = event.currentTarget;
  const data = Object.fromEntries(new FormData(form).entries());

  form.querySelectorAll(".field-error").forEach((error) => {
    error.textContent = "";
  });

  try {
    const csrfToken = document
      .querySelector('meta[name="csrf-token"]')
      .getAttribute("content");

    const response = await fetch("/register", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "X-CSRF-TOKEN": csrfToken,
        "Accept": "application/json",
      },
      body: JSON.stringify(data),
    });

  if (response.redirected) {
    window.location.assign(response.url);
    return;
  }

  const result = await response.json();

  if (response.ok) {
    window.location.assign(response.url || "/");
    return;
  }

    if (response.status === 422 && result.errors) {
      Object.entries(result.errors).forEach(([field, messages]) => {
        const input = form.elements.namedItem(field);

        if (input) {
          const container = input.closest(".field");
          const error = container?.querySelector(".field-error");

          if (error) {
            error.textContent = messages[0];
          }
        }
      });

      return;
    }

    renderAuth(
      result.message || "No fue posible crear la cuenta. Intenta nuevamente."
    );

  } catch (error) {
    console.error("Error al registrar:", error);

    renderAuth(
      "No fue posible conectar con el servidor. Intenta nuevamente."
    );
  }
}



function navigation(role) {
  if (role === "paciente")
    return [
      ["dashboard", "Inicio", "dashboard"],
      ["orders", "Mis prótesis", "tooth"],
      ["tracking", "Seguimiento", "history"],
      ["notifications", "Notificaciones", "bell"],
      ["profile", "Mi perfil", "profile"],
    ]
  if (role === "odontologo")
    return [
      ["dashboard", "Panel principal", "dashboard"],
      ["patients", "Mis pacientes", "users"],
      ["orders", "Órdenes de prótesis", "tooth"],
      ["tracking", "Seguimiento y fases", "history"],
      ["notifications", "Notificaciones", "bell"],
      ["profile", "Mi perfil", "profile"],
    ]
  return [
    ["dashboard", "Panel principal", "dashboard"],
    ["team", "Odontólogos", "users"],
    ["links", "Vinculaciones", "link"],
    ["patients", "Pacientes", "profile"],
    ["orders", "Órdenes", "tooth"],
    ["reports", "Supervisión", "reports"],
    ["notifications", "Notificaciones", "bell"],
    ["profile", "Mi perfil", "profile"],
  ]
}

function visibleOrders(user) {
  if (user.role === "paciente") {
    const patient = state.patients.find((item) => item.userId === user.id)
    return patient
      ? state.orders.filter((order) => order.patientId === patient.id)
      : []
  }
  if (user.role === "odontologo")
    return state.orders.filter(
      (order) =>
        order.doctorId === user.id &&
        (!ui.activeClinic || order.clinicId === ui.activeClinic),
    )
  return state.orders.filter((order) => order.clinicId === user.id)
}

function visiblePatients(user) {
  if (user.role === "paciente")
    return state.patients.filter((patient) => patient.userId === user.id)
  if (user.role === "odontologo")
    return state.patients.filter(
      (patient) =>
        patient.doctorId === user.id &&
        (!ui.activeClinic || patient.clinicId === ui.activeClinic),
    )
  return state.patients.filter((patient) => patient.clinicId === user.id)
}

function unreadNotifications(user) {
  return state.notifications.filter(
    (item) =>
      (item.userIds.includes(user.id) ||
        (item.roles.includes(user.role) && item.userIds.length === 0)) &&
      !item.readBy.includes(user.id),
  )
}

function addNotification({ roles, userIds, title, message, orderId = null }) {
  state.notifications.unshift({
    id: uid("NOT", state.notifications),
    roles,
    userIds,
    title,
    message,
    orderId,
    date: new Date().toISOString(),
    readBy: [],
  })
}

function renderApp() {
  const user = currentUser()
  if (!user) {
    session = null
    saveSession()
    return renderAuth()
  }
  const unread = unreadNotifications(user).length
  const clinics = activeClinicIds(user).map(userById).filter(Boolean)
  app.innerHTML = `
    <div class="shell">
      ${ui.menuOpen ? '<div class="nav-overlay" data-close-menu></div>' : ""}
      <aside id="main-navigation" class="sidebar ${ui.menuOpen ? "open" : ""}" aria-label="Navegación principal">
        <button class="sidebar-close" type="button" data-close-menu aria-label="Cerrar menú">${icon("close")}</button>
        <div class="sidebar-logo"><img class="logo" src="/lab-track-logo.jpg" alt="LAB-TRACK" /></div>
        <div class="sidebar-role"><i>${initials(user.name)}</i><div><strong>${escapeHtml(user.name)}</strong><span>${user.id} · ${roleInfo[user.role].label}</span></div></div>
        <nav>
          <span class="nav-label">MENÚ PRINCIPAL</span>
          ${navigation(user.role)
            .map(
              ([view, label, iconName]) =>
                `<button class="${
                  ui.view === view ? "active" : ""
                }" data-view="${view}">${icon(iconName)}<span>${label}</span>${
                  view === "notifications" && unread ? `<b>${unread}</b>` : ""
                }</button>`,
            )
            .join("")}
        </nav>
        <div class="sidebar-footer"><button data-action="logout">${icon("logout")} Cerrar sesión</button></div>
      </aside>
      <button class="menu-toggle" type="button" data-action="menu" aria-label="Abrir menú de navegación" aria-controls="main-navigation" aria-expanded="${ui.menuOpen}">${icon("more")}<span>Menú</span></button>
      <section class="main">
        <div class="demo-banner">Modo demostración local: no use datos clínicos reales. La autenticación y los permisos definitivos requieren un backend seguro.</div>
        <header class="topbar">
          <label class="global-search">${icon("search")}<input id="global-search" placeholder="Buscar paciente u orden..." /></label>
          ${
            user.role === "odontologo" && clinics.length
              ? `<div class="clinic-context"><label>Clínica activa</label><select id="clinic-switch">${clinics.map((clinic) => `<option value="${clinic.id}" ${clinic.id === ui.activeClinic ? "selected" : ""}>${escapeHtml(clinic.name)} · ${clinic.id}</option>`).join("")}</select></div>`
              : ""
          }
          <button class="icon-button" data-view="notifications" aria-label="Notificaciones">${icon("bell")}${
            unread ? `<b>${unread}</b>` : ""
          }</button>
          <div class="top-user"><i>${initials(user.name)}</i><span><strong>${escapeHtml(user.name)}</strong><small>${roleInfo[user.role].label}</small></span></div>
        </header>
        <main class="view">${renderView(user)}</main>
      </section>
    </div>`
  labelResponsiveTables(app)
  bindAppEvents()
}

function labelResponsiveTables(root) {
  root.querySelectorAll("table").forEach((table) => {
    const labels = [...table.querySelectorAll("thead th")].map((header) =>
      header.textContent.trim(),
    )
    table.querySelectorAll("tbody tr").forEach((row) => {
      ;[...row.children].forEach((cell, index) => {
        cell.dataset.label = labels[index] || "Información"
      })
    })
  })
}

function renderView(user) {
  switch (ui.view) {
    case "patients":
      return renderPatients(user)
    case "orders":
      return renderOrders(user)
    case "tracking":
      return renderTracking(user)
    case "notifications":
      return renderNotifications(user)
    case "team":
    case "links":
      return renderTeam(user)
    case "reports":
      return renderReports(user)
    case "profile":
      return renderProfile(user)
    default:
      return renderDashboard(user)
  }
}

function metric(label, value, note, iconName, tone) {
  return `<article class="metric"><span class="metric-icon ${tone}">${icon(iconName)}</span><div><p>${label}</p><strong>${value}</strong><small>${note}</small></div></article>`
}

function pageHead(eyebrow, title, description, actions = "") {
  return `<div class="page-head"><div><span class="eyebrow">${eyebrow}</span><h1>${title}</h1><p>${description}</p></div>${
    actions ? `<div class="head-actions">${actions}</div>` : ""
  }</div>`
}

function renderDashboard(user) {
  const orders = visibleOrders(user)
  const patients = visiblePatients(user)
  if (user.role === "paciente") {
    const order = orders[0]
    return `${pageHead("Mi seguimiento", `Hola, ${escapeHtml(user.name.split(" ")[0])}`, "Consulta el avance de tus prótesis y las actualizaciones autorizadas.")}
      ${
        order
          ? `<section class="patient-hero">${status(order.status)}<h2>${escapeHtml(order.type)} · ${order.id}</h2><p>${escapeHtml(order.observations)}</p><div class="patient-progress"><header><span>Avance según etapas confirmadas</span><strong>${order.progress}%</strong></header><div class="progress"><i style="width:${order.progress}%"></i></div></div>${phaseStrip(order)}<button class="primary" style="margin-top:20px" data-order="${order.id}">Ver seguimiento completo</button></section>`
          : `<div class="panel empty"><i>${icon("tooth")}</i><h3>Aún no tienes órdenes vinculadas</h3><p>Cuando tu odontólogo registre una orden aparecerá aquí.</p></div>`
      }
      <div class="grid-2"><section class="panel"><div class="panel-header"><div><h2>Mis prótesis</h2><p>Órdenes asociadas exclusivamente a tu cuenta</p></div></div>${orderCards(orders)}</section><aside class="panel"><div class="panel-header"><div><h2>Últimas novedades</h2><p>Movimientos autorizados</p></div></div>${activityList(orders.flatMap((item) => item.history).slice(0, 4))}</aside></div>`
  }
  if (user.role === "odontologo") {
    return `${pageHead("Panel principal", `Buenos días, ${escapeHtml(user.name)}`, "Gestiona pacientes y órdenes de la clínica activa.", `<button class="secondary" data-action="new-patient">${icon("users")} Registrar paciente</button><button class="primary" data-action="new-order">${icon("plus")} Nueva orden</button>`)}
      <section class="metrics">${metric("Pacientes", patients.length, "En la clínica activa", "users", "cyan")}${metric("Órdenes activas", orders.filter((o) => !["Finalizada", "Entregada"].includes(o.status)).length, "Procesos a tu cargo", "tooth", "blue")}${metric("Por revisar", orders.filter((o) => o.status.includes("Revisión") || o.status.includes("Requiere")).length, "Necesitan validación", "history", "orange")}${metric("Con alertas", orders.filter((o) => isLate(o) || o.incomplete).length, "Revisa inconsistencias", "alert", "red")}</section>
      <div class="grid-2"><section class="panel"><div class="panel-header"><div><h2>Órdenes recientes</h2><p>Seguimiento de procesos asignados</p></div><button class="link-button" data-view="orders">Ver todas</button></div>${ordersTable(orders.slice(0, 5), user)}</section><aside class="panel"><div class="panel-header"><div><h2>Alertas de trabajo</h2><p>Acciones recomendadas</p></div></div>${alertsHtml(orders)}</aside></div>`
  }
  const clinicOrders = orders
  const doctors = clinicDoctors(user.id)
  return `${pageHead("Vista institucional", escapeHtml(user.name), "Supervisa odontólogos, pacientes y órdenes de tu institución.", `<button class="primary" data-action="invite-doctor">${icon("plus")} Registrar odontólogo</button>`)}
    <section class="metrics five">${metric("Odontólogos", doctors.filter((d) => d.link.status === "Activo").length, `${doctors.filter((d) => d.link.status === "Pendiente").length} solicitudes pendientes`, "users", "cyan")}${metric("Pacientes", patients.length, "Vinculados a la clínica", "profile", "blue")}${metric("Órdenes activas", clinicOrders.filter((o) => !["Finalizada", "Entregada"].includes(o.status)).length, "Procesos en seguimiento", "tooth", "blue")}${metric("Finalizadas", clinicOrders.filter((o) => o.status === "Finalizada").length, "Pendientes de entrega", "check", "green")}${metric("Con alerta", clinicOrders.filter((o) => isLate(o) || o.incomplete).length, "Requieren supervisión", "alert", "red")}</section>
    <div class="grid-2"><section class="panel"><div class="panel-header"><div><h2>Seguimiento general</h2><p>Órdenes actualizadas recientemente</p></div><button class="link-button" data-view="orders">Ver todas</button></div>${ordersTable(clinicOrders.slice(0, 6), user)}</section><aside class="panel"><div class="panel-header"><div><h2>Alertas de supervisión</h2><p>Problemas detectados</p></div></div>${alertsHtml(clinicOrders)}</aside></div>`
}

function phaseStrip(order) {
  const shortStages = stages.slice(0, 7)
  const currentIndex = Math.max(0, stages.indexOf(order.stage))
  return `<div class="phase-strip">${shortStages.map((stage, index) => `<div class="${index < currentIndex ? "done" : index === currentIndex ? "current" : ""}"><i>${index < currentIndex ? "✓" : index + 1}</i><span>${stage.replace("Información ", "").replace(" o modelado", "")}</span></div>`).join("")}</div>`
}

function orderCards(orders) {
  if (!orders.length)
    return `<div class="empty"><i>${icon("tooth")}</i><h3>Sin órdenes</h3><p>No hay registros disponibles.</p></div>`
  return `<div class="cards" style="padding:16px">${orders.map((order) => `<article class="order-card"><header><strong>${order.id}</strong>${status(order.status)}</header><h3>${escapeHtml(order.type)}</h3><p>${escapeHtml(order.stage)}</p><div class="progress"><i style="width:${order.progress}%"></i></div><footer><span>Entrega estimada: ${dateLabel(order.delivery)}</span><button class="mini-button" data-order="${order.id}">Ver detalle</button></footer></article>`).join("")}</div>`
}

function activityList(items) {
  if (!items.length)
    return `<div class="empty"><p>No hay movimientos registrados.</p></div>`
  return `<div class="activity-list">${items
    .sort((a, b) => new Date(b.date) - new Date(a.date))
    .map(
      (item) =>
        `<div class="activity-item"><i>${icon("history")}</i><div><strong>${escapeHtml(item.action)}</strong><p>${escapeHtml(item.from)} → ${escapeHtml(item.to)} · ${escapeHtml(item.user)}</p><time>${nowLabel(item.date)}</time></div></div>`,
    )
    .join("")}</div>`
}

function alertsHtml(orders) {
  const alerts = orders
    .filter(
      (order) =>
        isLate(order) || order.incomplete || order.status.includes("Requiere"),
    )
    .slice(0, 4)
  if (!alerts.length)
    return `<div class="empty"><i>${icon("check")}</i><h3>Todo en orden</h3><p>No se detectaron alertas.</p></div>`
  return alerts
    .map(
      (order) =>
        `<div class="alert-card ${
          isLate(order) ? "red" : ""
        }"><strong>${order.id} · ${escapeHtml(order.type)}</strong><p>${
          isLate(order)
            ? "La fecha estimada ya pasó."
            : order.incomplete
              ? "La orden tiene información pendiente."
              : "La orden requiere revisión profesional."
        }</p><button class="mini-button" data-order="${order.id}">Revisar orden</button></div>`,
    )
    .join("")
}

function isLate(order) {
  return (
    new Date(`${order.delivery}T23:59:59`) < new Date() &&
    !["Entregada"].includes(order.status)
  )
}

function filteredOrders(user) {
  return visibleOrders(user).filter((order) => {
    const patient = patientById(order.patientId)
    const text =
      `${order.id} ${order.type} ${patient?.name || ""}`.toLowerCase()
    return (
      text.includes(ui.filter.toLowerCase()) &&
      (!ui.statusFilter || order.status === ui.statusFilter) &&
      (!ui.stageFilter || order.stage === ui.stageFilter)
    )
  })
}

function renderOrders(user) {
  const orders = filteredOrders(user)
  const canCreate = user.role === "odontologo"
  return `${pageHead("Gestión de órdenes", user.role === "paciente" ? "Mis prótesis" : "Órdenes de prótesis", `${orders.length} registros visibles según tus permisos.`, canCreate ? `<button class="primary" data-action="new-order">${icon("plus")} Nueva orden</button>` : "")}
    <div class="table-tools"><input id="filter-text" value="${escapeHtml(ui.filter)}" placeholder="Buscar por orden, paciente o prótesis" /><select id="filter-status"><option value="">Todos los estados</option>${[...new Set(visibleOrders(user).map((o) => o.status))].map((value) => `<option ${ui.statusFilter === value ? "selected" : ""}>${value}</option>`).join("")}</select><select id="filter-stage"><option value="">Todas las etapas</option>${stages.map((value) => `<option ${ui.stageFilter === value ? "selected" : ""}>${value}</option>`).join("")}</select><button class="secondary" data-action="clear-filters">Limpiar</button></div>
    <section class="panel">${ordersTable(orders, user)}</section>`
}

function ordersTable(orders, user) {
  if (!orders.length)
    return `<div class="empty"><i>${icon("search")}</i><h3>No encontramos resultados</h3><p>Ajusta los filtros o crea un nuevo registro.</p></div>`
  return `<div class="table-wrap"><table><thead><tr><th>Orden</th><th>Paciente / prótesis</th><th>Responsable</th><th>Etapa actual</th><th>Entrega</th><th>Estado</th><th>Acciones</th></tr></thead><tbody>${orders
    .map((order) => {
      const patient = patientById(order.patientId)
      const doctor = userById(order.doctorId)
      return `<tr><td><strong>${order.id}</strong><small>${dateLabel(order.createdAt)}</small></td><td><strong>${escapeHtml(patient?.name || "Sin paciente")}</strong><small>${escapeHtml(order.type)}</small></td><td><strong>${escapeHtml(doctor?.name || "Sin responsable")}</strong><small>${order.doctorId}</small></td><td><strong>${escapeHtml(order.stage)}</strong><div class="progress"><i style="width:${order.progress}%"></i></div></td><td>${dateLabel(order.delivery)}${
        isLate(order)
          ? '<small style="color:#dc3545">Fecha superada</small>'
          : ""
      }</td><td>${status(order.status)}</td><td><div class="table-actions"><button class="mini-button" data-order="${order.id}">Detalle</button>${
        user.role === "odontologo"
          ? `<button class="mini-button" data-update-order="${order.id}">Actualizar</button>`
          : ""
      }</div></td></tr>`
    })
    .join("")}</tbody></table></div>`
}

function renderPatients(user) {
  const patients = visiblePatients(user).filter((patient) =>
    `${patient.name} ${patient.id} ${patient.document}`
      .toLowerCase()
      .includes(ui.filter.toLowerCase()),
  )
  return `${pageHead("Gestión de pacientes", user.role === "clinica" ? "Pacientes de la clínica" : "Mis pacientes", "La información se limita a la relación y los permisos vigentes.", user.role === "odontologo" ? `<button class="primary" data-action="new-patient">${icon("plus")} Registrar paciente</button>` : "")}
    <div class="table-tools" style="grid-template-columns:1fr auto"><input id="filter-text" value="${escapeHtml(ui.filter)}" placeholder="Buscar por nombre, código o documento" /><button class="secondary" data-action="clear-filters">Limpiar búsqueda</button></div>
    <section class="panel"><div class="table-wrap"><table><thead><tr><th>Código</th><th>Paciente</th><th>Contacto</th><th>Odontólogo</th><th>Órdenes</th><th>Registro</th><th>Acciones</th></tr></thead><tbody>${patients
      .map((patient) => {
        const doctor = userById(patient.doctorId)
        const count = state.orders.filter(
          (order) => order.patientId === patient.id,
        ).length
        return `<tr><td><strong>${patient.id}</strong></td><td><strong>${escapeHtml(patient.name)}</strong><small>${escapeHtml(patient.document)}</small></td><td><strong>${escapeHtml(patient.email)}</strong><small>${escapeHtml(patient.phone)}</small></td><td><strong>${escapeHtml(doctor?.name || "Sin asignar")}</strong><small>${patient.doctorId}</small></td><td><strong>${count}</strong><small>órdenes asociadas</small></td><td>${dateLabel(patient.createdAt)}</td><td><div class="table-actions"><button class="mini-button" data-patient="${patient.id}">Ver ficha</button>${
          user.role === "odontologo"
            ? `<button class="mini-button" data-new-order-patient="${patient.id}">Nueva orden</button>`
            : ""
        }</div></td></tr>`
      })
      .join("")}</tbody></table></div>${
      patients.length
        ? ""
        : '<div class="empty"><p>No hay pacientes que coincidan.</p></div>'
    }</section>`
}

function renderTracking(user) {
  const orders = visibleOrders(user)
  return `${pageHead("Trazabilidad", "Seguimiento y etapas", "Selecciona una orden para consultar su proceso e historial completo.")}
    <section class="cards">${orders.map((order) => `<article class="order-card"><header><strong>${order.id}</strong>${status(order.status)}</header><h3>${escapeHtml(order.type)}</h3><p>${escapeHtml(patientById(order.patientId)?.name || "")}</p><div class="progress" style="width:100%"><i style="width:${order.progress}%"></i></div><footer><span>${order.progress}% confirmado</span><button class="mini-button" data-order="${order.id}">Abrir trazabilidad</button></footer></article>`).join("")}</section>`
}

function renderNotifications(user) {
  const items = state.notifications.filter(
    (item) =>
      item.userIds.includes(user.id) ||
      (item.roles.includes(user.role) && !item.userIds.length),
  )
  return `${pageHead("Centro de avisos", "Notificaciones", "Consulta actualizaciones reales de los registros visibles.", `<button class="secondary" data-action="mark-all">Marcar todas como leídas</button>`)}
    <section class="panel">${
      items.length
        ? items
            .map(
              (item) =>
                `<article class="notification ${
                  item.readBy.includes(user.id) ? "" : "unread"
                }"><i>${icon(item.orderId ? "tooth" : "bell")}</i><div><strong>${escapeHtml(item.title)}</strong><p>${escapeHtml(item.message)}</p><time>${nowLabel(item.date)}</time></div><div class="notification-actions">${
                  item.orderId
                    ? `<button class="mini-button" data-order="${item.orderId}" data-read="${item.id}">Ver orden</button>`
                    : ""
                }${
                  !item.readBy.includes(user.id)
                    ? `<button class="mini-button" data-read="${item.id}">Marcar leída</button>`
                    : ""
                }</div></article>`,
            )
            .join("")
        : '<div class="empty"><p>No tienes notificaciones.</p></div>'
    }</section>`
}

function clinicDoctors(clinicId) {
  return state.links
    .filter((link) => link.clinicId === clinicId)
    .map((link) => ({ link, doctor: userById(link.doctorId) }))
    .filter((item) => item.doctor)
}

function renderTeam(user) {
  const doctors = clinicDoctors(user.id)
  return `${pageHead("Equipo profesional", "Odontólogos y vinculaciones", "Autoriza, rechaza o desactiva accesos sin eliminar el historial.", `<button class="primary" data-action="invite-doctor">${icon("plus")} Registrar odontólogo</button>`)}
    <section class="panel"><div class="table-wrap"><table><thead><tr><th>Profesional</th><th>Contacto</th><th>Registro</th><th>Estado del vínculo</th><th>Pacientes</th><th>Órdenes activas</th><th>Acciones</th></tr></thead><tbody>${doctors
      .map(({ doctor, link }) => {
        const patientCount = state.patients.filter(
          (p) => p.doctorId === doctor.id && p.clinicId === user.id,
        ).length
        const orderCount = state.orders.filter(
          (o) =>
            o.doctorId === doctor.id &&
            o.clinicId === user.id &&
            !["Finalizada", "Entregada"].includes(o.status),
        ).length
        let actions = ""
        if (link.status === "Pendiente")
          actions = `<button class="mini-button" data-link="${link.id}" data-link-action="Activo">Aprobar</button><button class="mini-button danger-text" data-link="${link.id}" data-link-action="Rechazado">Rechazar</button>`
        else if (link.status === "Activo")
          actions = `<button class="mini-button danger-text" data-link="${link.id}" data-link-action="Desactivado">Desactivar</button>`
        else
          actions = `<button class="mini-button" data-link="${link.id}" data-link-action="Activo">Reactivar</button>`
        return `<tr><td><strong>${escapeHtml(doctor.name)}</strong><small>${doctor.id} · ${escapeHtml(doctor.specialty || "Odontología")}</small></td><td><strong>${escapeHtml(doctor.email)}</strong><small>${escapeHtml(doctor.phone || "")}</small></td><td>${escapeHtml(doctor.license || "Por verificar")}</td><td>${status(link.status)}</td><td>${patientCount}</td><td>${orderCount}</td><td><div class="table-actions">${actions}</div></td></tr>`
      })
      .join("")}</tbody></table></div></section>`
}

function renderReports(user) {
  const orders = visibleOrders(user)
  const doctors = clinicDoctors(user.id).filter(
    (item) => item.link.status === "Activo",
  )
  return `${pageHead("Supervisión de procesos", "Reportes y consistencia", "Indicadores calculados a partir de las órdenes de tu institución.")}
    <section class="metrics">${metric("Pendientes", orders.filter((o) => o.status === "En proceso").length, "Órdenes en curso", "history", "blue")}${metric("Atrasadas", orders.filter(isLate).length, "Fecha estimada superada", "alert", "red")}${metric("Incompletas", orders.filter((o) => o.incomplete).length, "Falta información esencial", "edit", "orange")}${metric("Finalizadas", orders.filter((o) => o.status === "Finalizada").length, "Listas para siguiente acción", "check", "green")}</section>
    <div class="grid-2"><section class="panel"><div class="panel-header"><div><h2>Actividad por odontólogo</h2><p>Pacientes y órdenes de la clínica</p></div></div><div class="table-wrap"><table><thead><tr><th>Odontólogo</th><th>Pacientes</th><th>Activas</th><th>Alertas</th><th>Finalizadas</th></tr></thead><tbody>${doctors
      .map(({ doctor }) => {
        const own = orders.filter((o) => o.doctorId === doctor.id)
        return `<tr><td><strong>${escapeHtml(doctor.name)}</strong><small>${doctor.id}</small></td><td>${visiblePatients(user).filter((p) => p.doctorId === doctor.id).length}</td><td>${own.filter((o) => !["Finalizada", "Entregada"].includes(o.status)).length}</td><td>${own.filter((o) => o.incomplete || isLate(o)).length}</td><td>${own.filter((o) => o.status === "Finalizada").length}</td></tr>`
      })
      .join(
        "",
      )}</tbody></table></div></section><aside class="panel"><div class="panel-header"><div><h2>Problemas detectados</h2><p>Requieren revisión documentada</p></div></div>${alertsHtml(orders)}</aside></div>`
}

function renderProfile(user) {
  const readOnly = ui.profileEditing ? "" : "readonly"
  return `${pageHead("Cuenta", "Mi perfil", ui.profileEditing ? "Edita los datos permitidos y guarda los cambios." : "Consulta los datos de tu cuenta. Pulsa Editar perfil para modificarlos.")}
    <div class="profile-grid"><aside class="panel profile-card"><div class="profile-avatar">${initials(user.name)}</div><h2>${escapeHtml(user.name)}</h2><p>${roleInfo[user.role].label}</p>${status(user.active ? "Activo" : "Desactivado")}<p style="margin-top:14px">${user.id}</p></aside><section class="panel profile-form"><div class="profile-form-header"><div><span class="eyebrow">Información personal</span><h2>Datos del perfil</h2></div>${
      ui.profileEditing
        ? ""
        : `<button class="secondary" type="button" data-action="edit-profile">${icon("edit")} Editar perfil</button>`
    }</div><form id="profile-form"><div class="field-row"><div class="field"><label>Nombre *</label><input name="name" value="${escapeHtml(user.name)}" ${readOnly} /><span class="field-error"></span></div><div class="field"><label>Correo identificador</label><input value="${escapeHtml(user.email)}" disabled /></div></div><div class="field-row"><div class="field"><label>Teléfono</label><input name="phone" value="${escapeHtml(user.phone || "")}" ${readOnly} /></div>${
      user.role === "clinica"
        ? `<div class="field"><label>Dirección</label><input name="address" value="${escapeHtml(user.address || "")}" ${readOnly} /></div>`
        : `<div class="field"><label>${
            user.role === "odontologo"
              ? "Registro profesional"
              : "Código interno"
          }</label><input value="${escapeHtml(user.license || user.id)}" disabled /></div>`
    }</div>${
      ui.profileEditing
        ? `<div class="profile-form-actions"><button class="ghost" type="button" data-action="cancel-profile-edit">Cancelar</button><button class="primary" type="submit">Guardar cambios</button></div>`
        : ""
    }</form></section></div>`
}

function bindAppEvents() {
  document.querySelectorAll("[data-view]").forEach((button) => {
    button.addEventListener("click", () => {
      ui.view = button.dataset.view
      ui.menuOpen = false
      ui.profileEditing = false
      ui.filter = ""
      renderApp()
    })
  })
  document
    .querySelector("[data-action='menu']")
    ?.addEventListener("click", () => {
      ui.menuOpen = true
      renderApp()
    })
  document.querySelectorAll("[data-close-menu]").forEach((button) => {
    button.addEventListener("click", () => {
      ui.menuOpen = false
      renderApp()
    })
  })
  document
    .querySelector("[data-action='logout']")
    ?.addEventListener("click", () =>
      confirmAction("Cerrar sesión", "¿Deseas cerrar la sesión actual?", () => {
        session = null
        saveSession()
        ui.authMode = "login"
        renderAuth()
      }),
    )
  document
    .querySelector("[data-action='edit-profile']")
    ?.addEventListener("click", () => {
      ui.profileEditing = true
      renderApp()
    })
  document
    .querySelector("[data-action='cancel-profile-edit']")
    ?.addEventListener("click", () => {
      ui.profileEditing = false
      renderApp()
    })
  document
    .querySelector("#clinic-switch")
    ?.addEventListener("change", (event) => {
      ui.activeClinic = event.target.value
      toast(`Clínica activa: ${userById(ui.activeClinic).name}`)
      renderApp()
    })
  document
    .querySelector("#global-search")
    ?.addEventListener("keydown", (event) => {
      if (event.key !== "Enter") return
      const value = event.target.value.trim().toLowerCase()
      const order = visibleOrders(currentUser()).find(
        (item) => item.id.toLowerCase() === value,
      )
      const patient = visiblePatients(currentUser()).find(
        (item) =>
          item.name.toLowerCase().includes(value) ||
          item.id.toLowerCase() === value,
      )
      if (order) openOrder(order.id)
      else if (patient) openPatient(patient.id)
      else
        toast("No encontramos un registro visible con esa búsqueda.", "error")
    })
  document.querySelectorAll("[data-order]").forEach((button) =>
    button.addEventListener("click", () => {
      if (button.dataset.read) markRead(button.dataset.read, false)
      openOrder(button.dataset.order)
    }),
  )
  document
    .querySelectorAll("[data-update-order]")
    .forEach((button) =>
      button.addEventListener("click", () =>
        openUpdateOrder(button.dataset.updateOrder),
      ),
    )
  document
    .querySelectorAll("[data-patient]")
    .forEach((button) =>
      button.addEventListener("click", () =>
        openPatient(button.dataset.patient),
      ),
    )
  document
    .querySelectorAll("[data-new-order-patient]")
    .forEach((button) =>
      button.addEventListener("click", () =>
        openOrderForm(button.dataset.newOrderPatient),
      ),
    )
  document
    .querySelector("[data-action='new-patient']")
    ?.addEventListener("click", openPatientForm)
  document
    .querySelector("[data-action='new-order']")
    ?.addEventListener("click", () => openOrderForm())
  document
    .querySelector("[data-action='invite-doctor']")
    ?.addEventListener("click", openDoctorForm)
  document
    .querySelector("[data-action='clear-filters']")
    ?.addEventListener("click", () => {
      ui.filter = ""
      ui.statusFilter = ""
      ui.stageFilter = ""
      renderApp()
    })
  document.querySelector("#filter-text")?.addEventListener("input", (event) => {
    ui.filter = event.target.value
    renderApp()
    document.querySelector("#filter-text")?.focus()
  })
  document
    .querySelector("#filter-status")
    ?.addEventListener("change", (event) => {
      ui.statusFilter = event.target.value
      renderApp()
    })
  document
    .querySelector("#filter-stage")
    ?.addEventListener("change", (event) => {
      ui.stageFilter = event.target.value
      renderApp()
    })
  document
    .querySelectorAll("[data-read]")
    .forEach((button) =>
      button.addEventListener("click", () => markRead(button.dataset.read)),
    )
  document
    .querySelector("[data-action='mark-all']")
    ?.addEventListener("click", () => {
      const user = currentUser()
      state.notifications.forEach((item) => {
        if (
          (item.userIds.includes(user.id) || item.roles.includes(user.role)) &&
          !item.readBy.includes(user.id)
        )
          item.readBy.push(user.id)
      })
      saveState()
      toast("Todas las notificaciones se marcaron como leídas.")
      renderApp()
    })
  document
    .querySelectorAll("[data-link-action]")
    .forEach((button) =>
      button.addEventListener("click", () =>
        updateLink(button.dataset.link, button.dataset.linkAction),
      ),
    )
  document
    .querySelector("#profile-form")
    ?.addEventListener("submit", saveProfile)
}

function modal(title, eyebrow, body, footer = "", wide = false) {
  modalRoot.innerHTML = `<div class="modal-backdrop"><section class="modal ${
    wide ? "wide" : ""
  }" role="dialog" aria-modal="true"><header class="modal-header"><div><span class="eyebrow">${eyebrow}</span><h2>${title}</h2></div><button class="icon-button" data-close-modal aria-label="Cerrar">${icon("close")}</button></header><div class="modal-body">${body}</div>${
    footer ? `<footer class="modal-footer">${footer}</footer>` : ""
  }</section></div>`
  labelResponsiveTables(modalRoot)
  modalRoot
    .querySelector("[data-close-modal]")
    ?.addEventListener("click", closeModal)
  modalRoot
    .querySelector(".modal-backdrop")
    ?.addEventListener("mousedown", (event) => {
      if (event.target === event.currentTarget) closeModal()
    })
}

function closeModal() {
  modalRoot.innerHTML = ""
}

function confirmAction(title, message, callback) {
  modal(
    title,
    "Confirmación",
    `<p style="margin:0;color:#64748b;font-size:10px;line-height:1.6">${escapeHtml(message)}</p>`,
    `<button class="ghost" data-close-confirm>Cancelar</button><button class="primary" data-confirm>Aceptar</button>`,
  )
  modalRoot
    .querySelector("[data-close-confirm]")
    ?.addEventListener("click", closeModal)
  modalRoot.querySelector("[data-confirm]")?.addEventListener("click", () => {
    closeModal()
    callback()
  })
}

function openOrder(id) {
  const order = visibleOrders(currentUser()).find((item) => item.id === id)
  if (!order)
    return toast("No tienes permiso para consultar esta orden.", "error")
  const patient = patientById(order.patientId)
  const doctor = userById(order.doctorId)
  const clinic = userById(order.clinicId)
  const currentIndex = stages.indexOf(order.stage)
  modal(
    `${order.id} · ${escapeHtml(order.type)}`,
    "Detalle y trazabilidad",
    `<div class="detail-summary"><div><span>Paciente</span><strong>${escapeHtml(patient?.name || "")}</strong></div><div><span>Responsable</span><strong>${escapeHtml(doctor?.name || "")}</strong></div><div><span>Clínica</span><strong>${escapeHtml(clinic?.name || "")}</strong></div><div><span>Entrega estimada</span><strong>${dateLabel(order.delivery)}</strong></div></div><div class="status-message ${
      order.incomplete ? "warning" : "success"
    }">${
      order.incomplete
        ? "Esta orden tiene información pendiente de completar."
        : escapeHtml(order.observations)
    }</div><section class="timeline"><h3>Etapas del proceso</h3>${stages.map((stage, index) => `<div class="timeline-row ${index < currentIndex ? "done" : index === currentIndex ? "current" : ""}"><i>${index < currentIndex ? "✓" : index + 1}</i><div><strong>${stage}</strong><small>${index < currentIndex ? "Etapa confirmada" : index === currentIndex ? `Etapa actual · ${order.status}` : "Pendiente"}</small></div>${index === currentIndex ? status("Actual") : ""}</div>`).join("")}</section><section class="history-block"><h3>Historial inalterable de demostración</h3>${order.history.map((item) => `<article class="history-entry"><time>${nowLabel(item.date)}</time><div><strong>${escapeHtml(item.action)} · ${escapeHtml(item.user)} (${escapeHtml(item.role)})</strong><p>${escapeHtml(item.from)} → ${escapeHtml(item.to)}. ${escapeHtml(item.note)}</p></div></article>`).join("")}</section>`,
    currentUser().role === "odontologo"
      ? `<button class="ghost" data-close-detail>Cerrar</button><button class="primary" data-detail-update>Actualizar etapa</button>`
      : `<button class="primary" data-close-detail>Cerrar</button>`,
    true,
  )
  modalRoot
    .querySelector("[data-close-detail]")
    ?.addEventListener("click", closeModal)
  modalRoot
    .querySelector("[data-detail-update]")
    ?.addEventListener("click", () => {
      closeModal()
      openUpdateOrder(id)
    })
}

function openPatientForm() {
  const user = currentUser()
  if (user.role !== "odontologo")
    return toast("Solo el odontólogo puede registrar pacientes.", "error")
  modal(
    "Registrar paciente",
    "Nueva ficha",
    `<form id="patient-form"><div class="field-row"><div class="field"><label>Nombre completo *</label><input name="name" /><span class="field-error"></span></div><div class="field"><label>Documento *</label><input name="document" /><span class="field-error"></span></div></div><div class="field-row"><div class="field"><label>Correo *</label><input name="email" type="email" /><span class="field-error"></span></div><div class="field"><label>Teléfono *</label><input name="phone" /><span class="field-error"></span></div></div><div class="status-message warning">El paciente quedará vinculado al odontólogo y a la clínica activa: ${escapeHtml(userById(ui.activeClinic)?.name || "")}.</div></form>`,
    `<button class="ghost" data-cancel>Cancelar</button><button class="primary" data-save>Guardar paciente</button>`,
  )
  modalRoot
    .querySelector("[data-cancel]")
    ?.addEventListener("click", closeModal)
  modalRoot.querySelector("[data-save]")?.addEventListener("click", () => {
    const form = modalRoot.querySelector("#patient-form")
    const data = Object.fromEntries(new FormData(form))
    let invalid = false
    ;["name", "document", "email", "phone"].forEach((name) => {
      const message = !data[name]?.trim()
        ? "Campo obligatorio."
        : name === "email" && !validEmail(data[name])
          ? "Correo inválido."
          : ""
      fieldError(form, name, message)
      if (message) invalid = true
    })
    if (invalid) return
    if (
      state.patients.some(
        (patient) =>
          patient.document.toLowerCase() === data.document.toLowerCase(),
      )
    )
      return fieldError(
        form,
        "document",
        "Ya existe un paciente con este documento.",
      )
    const patient = {
      id: uid("PAC", state.patients),
      userId: null,
      name: data.name.trim(),
      document: data.document.trim(),
      email: data.email.trim().toLowerCase(),
      phone: data.phone.trim(),
      doctorId: user.id,
      clinicId: ui.activeClinic,
      createdAt: new Date().toISOString().slice(0, 10),
    }
    state.patients.push(patient)
    saveState()
    closeModal()
    toast(`Paciente ${patient.id} registrado correctamente.`)
    ui.view = "patients"
    renderApp()
  })
}

function openPatient(id) {
  const patient = visiblePatients(currentUser()).find((item) => item.id === id)
  if (!patient)
    return toast("No tienes permiso para consultar este paciente.", "error")
  const orders = state.orders.filter(
    (order) =>
      order.patientId === id &&
      visibleOrders(currentUser()).some((visible) => visible.id === order.id),
  )
  modal(
    escapeHtml(patient.name),
    `Ficha de paciente · ${patient.id}`,
    `<div class="detail-summary"><div><span>Documento</span><strong>${escapeHtml(patient.document)}</strong></div><div><span>Correo</span><strong>${escapeHtml(patient.email)}</strong></div><div><span>Teléfono</span><strong>${escapeHtml(patient.phone)}</strong></div><div><span>Registro</span><strong>${dateLabel(patient.createdAt)}</strong></div></div><section class="panel"><div class="panel-header"><div><h2>Órdenes asociadas</h2><p>${orders.length} registros</p></div></div>${ordersTable(orders, currentUser())}</section>`,
    `<button class="primary" data-close-patient>Cerrar</button>`,
    true,
  )
  modalRoot
    .querySelector("[data-close-patient]")
    ?.addEventListener("click", closeModal)
  modalRoot
    .querySelectorAll("[data-order]")
    .forEach((button) =>
      button.addEventListener("click", () => openOrder(button.dataset.order)),
    )
}

function openOrderForm(preselectedPatient = "") {
  const user = currentUser()
  if (user.role !== "odontologo")
    return toast("Solo el odontólogo puede crear órdenes.", "error")
  const patients = visiblePatients(user)
  if (!patients.length)
    return toast("Primero registra un paciente en la clínica activa.", "error")
  const minDate = new Date().toISOString().slice(0, 10)
  modal(
    "Registrar nueva prótesis",
    "Nueva orden",
    `<form id="order-form"><div class="field-row"><div class="field"><label>Paciente *</label><select name="patientId"><option value="">Selecciona un paciente</option>${patients.map((patient) => `<option value="${patient.id}" ${patient.id === preselectedPatient ? "selected" : ""}>${patient.id} · ${escapeHtml(patient.name)}</option>`).join("")}</select><span class="field-error"></span></div><div class="field"><label>Tipo de prótesis *</label><select name="type"><option value="">Selecciona</option><option>Corona dental</option><option>Puente dental</option><option>Corona sobre implante</option><option>Prótesis parcial removible</option><option>Prótesis completa removible</option><option>Reparación o ajuste</option></select><span class="field-error"></span></div></div><div class="field"><label>Descripción del pedido *</label><textarea name="description" placeholder="Material, zona, tono y especificaciones relevantes"></textarea><span class="field-error"></span></div><div class="field-row"><div class="field"><label>Fecha estimada de entrega *</label><input name="delivery" type="date" min="${minDate}" /><span class="field-error"></span></div><div class="field"><label>Etapa inicial *</label><select name="stage"><option>Solicitud registrada</option><option>Información revisada</option></select><span class="field-error"></span></div></div><div class="field"><label>Observaciones</label><textarea name="observations" placeholder="Observaciones visibles y autorizadas"></textarea></div></form>`,
    `<button class="ghost" data-cancel>Cancelar</button><button class="primary" data-save>Registrar orden</button>`,
    true,
  )
  modalRoot
    .querySelector("[data-cancel]")
    ?.addEventListener("click", closeModal)
  modalRoot.querySelector("[data-save]")?.addEventListener("click", () => {
    const form = modalRoot.querySelector("#order-form")
    const data = Object.fromEntries(new FormData(form))
    let invalid = false
    ;["patientId", "type", "description", "delivery", "stage"].forEach(
      (name) => {
        const message = !data[name]?.trim() ? "Campo obligatorio." : ""
        fieldError(form, name, message)
        if (message) invalid = true
      },
    )
    if (data.delivery && data.delivery < minDate) {
      fieldError(form, "delivery", "La entrega no puede estar en el pasado.")
      invalid = true
    }
    if (
      state.orders.some(
        (order) =>
          order.patientId === data.patientId &&
          order.type === data.type &&
          !["Finalizada", "Entregada"].includes(order.status),
      )
    ) {
      fieldError(
        form,
        "type",
        "Ya existe una orden activa del mismo tipo para este paciente.",
      )
      invalid = true
    }
    if (invalid) return
    const order = {
      id: uid("LT", state.orders),
      patientId: data.patientId,
      doctorId: user.id,
      clinicId: ui.activeClinic,
      type: data.type,
      description: data.description.trim(),
      createdAt: minDate,
      delivery: data.delivery,
      status: "Registrada",
      stage: data.stage,
      progress: 10,
      observations:
        data.observations.trim() || "Sin observaciones adicionales.",
      incomplete: false,
      history: [
        {
          date: new Date().toISOString(),
          user: user.name,
          role: "Odontólogo",
          action: "Creó la orden",
          from: "Sin registro",
          to: data.stage,
          note: "Orden registrada en LAB-TRACK.",
        },
      ],
    }
    state.orders.push(order)
    const patient = patientById(order.patientId)
    const recipients = [user.id, ui.activeClinic]
    if (patient?.userId) recipients.push(patient.userId)
    addNotification({
      roles: ["paciente", "odontologo", "clinica"],
      userIds: recipients,
      title: `Nueva orden ${order.id}`,
      message: `${order.type} registrada para ${patient?.name || "el paciente"}.`,
      orderId: order.id,
    })
    saveState()
    closeModal()
    toast(`Orden ${order.id} registrada correctamente.`)
    ui.view = "orders"
    renderApp()
  })
}

function openUpdateOrder(id) {
  const user = currentUser()
  const order = visibleOrders(user).find((item) => item.id === id)
  if (!order || user.role !== "odontologo")
    return toast("No tienes permiso para actualizar esta orden.", "error")
  const currentIndex = stages.indexOf(order.stage)
  const available = stages.filter(
    (_, index) => index === currentIndex || index === currentIndex + 1,
  )
  modal(
    `Actualizar ${order.id}`,
    "Cambio autorizado de etapa",
    `<form id="update-form"><div class="status-message warning">No se permiten saltos de etapas. Cada cambio quedará registrado con usuario, fecha, clínica y estados anterior/nuevo.</div><div class="field-row"><div class="field"><label>Etapa actual</label><input value="${escapeHtml(order.stage)}" disabled /></div><div class="field"><label>Nueva etapa *</label><select name="stage">${available.map((stage) => `<option ${stage === order.stage ? "selected" : ""}>${stage}</option>`).join("")}</select></div></div><div class="field-row"><div class="field"><label>Estado *</label><select name="status"><option>En proceso</option><option>Requiere revisión</option><option>Finalizada</option><option>Entregada</option></select></div><div class="field"><label>Nueva fecha estimada</label><input name="delivery" type="date" value="${order.delivery}" /></div></div><div class="field"><label>Observación del cambio *</label><textarea name="note" placeholder="Describe el avance, revisión o ajuste"></textarea><span class="field-error"></span></div><label class="check"><input name="complete" type="checkbox" ${
      order.incomplete ? "" : "checked"
    } /> La información esencial de la orden está completa</label></form>`,
    `<button class="ghost" data-cancel>Cancelar</button><button class="primary" data-save>Guardar actualización</button>`,
  )
  modalRoot
    .querySelector("[data-cancel]")
    ?.addEventListener("click", closeModal)
  modalRoot.querySelector("[data-save]")?.addEventListener("click", () => {
    const form = modalRoot.querySelector("#update-form")
    const data = Object.fromEntries(new FormData(form))
    if (!data.note?.trim())
      return fieldError(form, "note", "Explica el cambio realizado.")
    const oldStage = order.stage
    order.stage = data.stage
    order.status = data.status
    order.delivery = data.delivery
    order.incomplete = !data.complete
    order.progress = Math.min(
      100,
      Math.round(((stages.indexOf(order.stage) + 1) / stages.length) * 100),
    )
    order.observations = data.note.trim()
    order.history.unshift({
      date: new Date().toISOString(),
      user: user.name,
      role: "Odontólogo",
      action: "Actualizó la orden",
      from: oldStage,
      to: order.stage,
      note: data.note.trim(),
    })
    const patient = patientById(order.patientId)
    const recipients = [user.id, order.clinicId]
    if (patient?.userId) recipients.push(patient.userId)
    addNotification({
      roles: ["paciente", "odontologo", "clinica"],
      userIds: recipients,
      title: `${order.id} cambió a ${order.stage}`,
      message: data.note.trim(),
      orderId: order.id,
    })
    saveState()
    closeModal()
    toast("La etapa, el historial y las notificaciones se actualizaron.")
    renderApp()
  })
}

function openDoctorForm() {
  const clinic = currentUser()
  modal(
    "Registrar o vincular odontólogo",
    "Gestión de profesionales",
    `<form id="doctor-form"><div class="field"><label>Correo del odontólogo *</label><input name="email" type="email" placeholder="nombre@odontologo.com" /><span class="field-error"></span></div><div class="field-row"><div class="field"><label>Nombre completo *</label><input name="name" placeholder="Se usará si la cuenta no existe" /><span class="field-error"></span></div><div class="field"><label>Registro profesional *</label><input name="license" placeholder="RO-00000" /><span class="field-error"></span></div></div><div class="status-message warning">Si el correo ya corresponde a una cuenta, se creará una solicitud sin duplicarla. Si no existe, se registrará una cuenta pendiente para que el profesional complete su acceso.</div></form>`,
    `<button class="ghost" data-cancel>Cancelar</button><button class="primary" data-save>Enviar solicitud</button>`,
  )
  modalRoot
    .querySelector("[data-cancel]")
    ?.addEventListener("click", closeModal)
  modalRoot
    .querySelector("[data-save]")
    ?.addEventListener("click", async () => {
      const form = modalRoot.querySelector("#doctor-form")
      const data = Object.fromEntries(new FormData(form))
      let invalid = false
      ;["email", "name", "license"].forEach((name) => {
        const message = !data[name]?.trim()
          ? "Campo obligatorio."
          : name === "email" && !validEmail(data[name])
            ? "Correo inválido."
            : ""
        fieldError(form, name, message)
        if (message) invalid = true
      })
      if (invalid) return
      let doctor = state.users.find(
        (user) => user.email.toLowerCase() === data.email.toLowerCase(),
      )
      if (doctor && doctor.role !== "odontologo")
        return fieldError(
          form,
          "email",
          "Este correo pertenece a otro tipo de cuenta.",
        )
      if (!doctor) {
        doctor = {
          id: uid(
            "ODO",
            state.users.filter((item) => item.role === "odontologo"),
          ),
          role: "odontologo",
          name: data.name.trim(),
          email: data.email.trim().toLowerCase(),
          phone: "",
          license: data.license.trim(),
          passwordHash: "",
          active: true,
        }
        state.users.push(doctor)
      }
      if (
        state.links.some(
          (link) => link.doctorId === doctor.id && link.clinicId === clinic.id,
        )
      )
        return fieldError(
          form,
          "email",
          "Este odontólogo ya tiene una vinculación con la clínica.",
        )
      state.links.push({
        id: uid("VIN", state.links),
        clinicId: clinic.id,
        doctorId: doctor.id,
        status: "Pendiente",
        requestedAt: new Date().toISOString(),
      })
      addNotification({
        roles: ["odontologo"],
        userIds: [doctor.id],
        title: "Nueva invitación de clínica",
        message: `${clinic.name} envió una solicitud de vinculación.`,
      })
      saveState()
      closeModal()
      toast("La solicitud quedó pendiente de aceptación y autorización.")
      ui.view = "team"
      renderApp()
    })
}

function updateLink(id, nextStatus) {
  const link = state.links.find((item) => item.id === id)
  if (!link || currentUser().role !== "clinica") return
  const doctor = userById(link.doctorId)
  confirmAction(
    `${
      nextStatus === "Activo"
        ? "Aprobar"
        : nextStatus === "Rechazado"
          ? "Rechazar"
          : "Desactivar"
    } vinculación`,
    `¿Confirmas el cambio para ${doctor.name}? El historial de sus procesos no se eliminará.`,
    () => {
      const previous = link.status
      link.status = nextStatus
      link.updatedAt = new Date().toISOString()
      addNotification({
        roles: ["odontologo"],
        userIds: [doctor.id],
        title: `Vinculación ${nextStatus.toLowerCase()}`,
        message: `${currentUser().name} cambió tu vínculo de ${previous} a ${nextStatus}.`,
      })
      saveState()
      toast(`Vinculación actualizada a ${nextStatus}.`)
      renderApp()
    },
  )
}

function markRead(id, rerender = true) {
  const item = state.notifications.find(
    (notification) => notification.id === id,
  )
  const user = currentUser()
  if (item && !item.readBy.includes(user.id)) item.readBy.push(user.id)
  saveState()
  if (rerender) renderApp()
}

function saveProfile(event) {
  event.preventDefault()
  const form = event.currentTarget
  const data = Object.fromEntries(new FormData(form))
  const user = currentUser()
  if (!data.name?.trim())
    return fieldError(form, "name", "El nombre es obligatorio.")
  user.name = data.name.trim()
  user.phone = data.phone?.trim() || ""
  if (user.role === "clinica") user.address = data.address?.trim() || ""
  saveState()
  ui.profileEditing = false
  toast("Perfil actualizado correctamente.")
  renderApp()
}

document.addEventListener("keydown", (event) => {
  if (event.key === "Escape") closeModal()
})

if (session && currentUser()) {
  ui.activeClinic = activeClinicIds(currentUser())[0] || null
  renderApp()
} else {
  renderAuth()
}
