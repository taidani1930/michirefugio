const API_URL = 'http://127.0.0.1:8000/api';

const IMAGEN_DEFAULT = "data:image/svg+xml;charset=UTF-8," + encodeURIComponent(
    '<svg xmlns="http://www.w3.org/2000/svg" width="400" height="300" viewBox="0 0 400 300">' +
    '<defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1">' +
    '<stop offset="0%" stop-color="#9b59b6"/><stop offset="100%" stop-color="#6c3483"/>' +
    '</linearGradient></defs>' +
    '<rect width="400" height="300" fill="url(#g)"/>' +
    '<text x="50%" y="44%" dominant-baseline="middle" text-anchor="middle" fill="#f5eef8" font-family="sans-serif" font-size="34">🐾</text>' +
    '<text x="50%" y="58%" dominant-baseline="middle" text-anchor="middle" fill="#ffffff" font-family="sans-serif" font-size="24" font-weight="bold">MichiRefugio</text>' +
    '</svg>'
);

function obtenerImagenGato(url) {
    if (!url || url.includes('e67e22') || url.includes('data:image/svg+xml')) {
        return IMAGEN_DEFAULT;
    }
    return url;
}

function obtenerToken() {
    return localStorage.getItem('token');
}

function obtenerUsuario() {
    const raw = localStorage.getItem('user');
    return raw ? JSON.parse(raw) : null;
}

function guardarSesion(token, user) {
    localStorage.setItem('token', token);
    localStorage.setItem('user', JSON.stringify(user));
}

function cerrarSesionLocal() {
    localStorage.removeItem('token');
    localStorage.removeItem('user');
}

async function cerrarSesion() {
    try {
        await apiFetch('/logout', { method: 'POST' });
    } catch (_) {
        // Ignorar error si el token ya expiró
    }
    cerrarSesionLocal();
    window.location.href = 'login.html';
}

function protegerPagina(rolRequerido = null) {
    const token = obtenerToken();
    const user = obtenerUsuario();

    if (!token || !user) {
        window.location.href = 'login.html';
        return null;
    }

    if (rolRequerido && user.rol !== rolRequerido) {
        window.location.href = user.rol === 'admin' ? 'admin.html' : 'adopcion.html';
        return null;
    }

    return user;
}

function renderizarNavbar(paginaActiva = '') {
    const nav = document.getElementById('navbar');
    if (!nav) return;

    const user = obtenerUsuario();
    let enlaces = `
        <a href="index.html" class="nav-link ${paginaActiva === 'inicio' ? 'activo' : ''}">Inicio</a>
        <a href="catalogo.html" class="nav-link ${paginaActiva === 'catalogo' ? 'activo' : ''}">Catálogo de Michis</a>
    `;

    if (user) {
        if (user.rol === 'admin') {
            enlaces += `<a href="admin.html" class="nav-link ${paginaActiva === 'admin' ? 'activo' : ''}">Panel Admin</a>`;
        } else {
            enlaces += `<a href="adopcion.html" class="nav-link ${paginaActiva === 'adopcion' ? 'activo' : ''}">Mis Adopciones</a>`;
        }

        enlaces += `
            <span class="nav-usuario">🐾 ${user.name}</span>
            <button type="button" class="btn-nav-salir" onclick="cerrarSesion()">Cerrar sesión</button>
        `;
    } else {
        enlaces += `<a href="login.html" class="nav-link ${paginaActiva === 'login' ? 'activo' : ''}">Iniciar Sesión / Registro</a>`;
    }

    nav.innerHTML = `
        <div class="nav-contenedor">
            <a href="index.html" class="nav-marca">🐱 MichiRefugio</a>
            <div class="nav-enlaces">${enlaces}</div>
        </div>
    `;
}

async function apiFetch(endpoint, options = {}) {
    const headers = {
        'Accept': 'application/json',
        ...(options.headers || {})
    };

    if (!(options.body instanceof FormData)) {
        headers['Content-Type'] = 'application/json';
    }

    const token = obtenerToken();
    if (token) {
        headers['Authorization'] = `Bearer ${token}`;
    }

    const response = await fetch(`${API_URL}${endpoint}`, {
        ...options,
        headers
    });

    const data = await response.json();

    if (!response.ok) {
        if (response.status === 401 && !endpoint.includes('/login')) {
            cerrarSesionLocal();
            window.location.href = 'login.html';
        }
        const mensaje = data.errors
            ? Object.values(data.errors).flat().join(' | ')
            : (data.message || 'Ocurrió un error en la petición.');
        throw new Error(mensaje);
    }

    return data;
}

function mostrarAlerta(mensaje, tipo = 'exito') {
    const alerta = document.getElementById('alerta');
    if (!alerta) return;

    alerta.textContent = mensaje;
    alerta.className = `alerta ${tipo}`;
    alerta.classList.remove('oculto');
    window.scrollTo({ top: 0, behavior: 'smooth' });

    setTimeout(() => {
        alerta.classList.add('oculto');
    }, 5000);
}

function marcarErrorCampo(input, mensaje) {
    input.classList.add('input-invalido');
    const span = input.parentElement.querySelector('.error-campo');
    if (span) span.textContent = mensaje;
}

function limpiarErroresFormulario(form) {
    form.querySelectorAll('.input-invalido').forEach(el => el.classList.remove('input-invalido'));
    form.querySelectorAll('.error-campo').forEach(el => el.textContent = '');
}

function validarEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

function validarTelefono(telefono) {
    return /^[0-9+\-\s()]{7,20}$/.test(telefono);
}
