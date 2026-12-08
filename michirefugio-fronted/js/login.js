renderizarNavbar('login');

const usuarioLogueado = obtenerUsuario();
if (usuarioLogueado && obtenerToken()) {
    redirigirSegunRol(usuarioLogueado);
}

function redirigirSegunRol(user) {
    if (user.rol === 'admin') {
        window.location.href = 'admin.html';
    } else {
        window.location.href = 'adopcion.html';
    }
}

document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('activo'));
        btn.classList.add('activo');

        const tab = btn.dataset.tab;
        document.getElementById('form-login').classList.toggle('oculto', tab !== 'login');
        document.getElementById('form-register').classList.toggle('oculto', tab !== 'register');
    });
});

document.getElementById('form-login').addEventListener('submit', async (e) => {
    e.preventDefault();
    const form = e.target;
    limpiarErroresFormulario(form);

    const email = form.email.value.trim();
    const password = form.password.value;
    let valido = true;

    if (!validarEmail(email)) {
        marcarErrorCampo(form.email, 'Ingresa un correo electrónico válido.');
        valido = false;
    }
    if (password.length < 8) {
        marcarErrorCampo(form.password, 'La contraseña debe tener al menos 8 caracteres.');
        valido = false;
    }
    if (!valido) return;

    try {
        const res = await apiFetch('/login', {
            method: 'POST',
            body: JSON.stringify({ email, password })
        });
        const payload = res.data || res;
        const token = payload.token || payload.access_token;
        const user = payload.user || payload.usuario;

        guardarSesion(token, user);
        redirigirSegunRol(user);
    } catch (err) {
        mostrarAlerta(err.message, 'error');
    }
});

document.getElementById('form-register').addEventListener('submit', async (e) => {
    e.preventDefault();
    const form = e.target;
    limpiarErroresFormulario(form);

    const name = form.name.value.trim();
    const email = form.email.value.trim();
    const password = form.password.value;
    const password_confirmation = form.password_confirmation.value;
    let valido = true;

    if (name.length < 3) {
        marcarErrorCampo(form.name, 'El nombre debe tener al menos 3 caracteres.');
        valido = false;
    }
    if (!validarEmail(email)) {
        marcarErrorCampo(form.email, 'Ingresa un correo electrónico válido.');
        valido = false;
    }
    if (password.length < 8) {
        marcarErrorCampo(form.password, 'La contraseña debe tener al menos 8 caracteres.');
        valido = false;
    }
    if (password !== password_confirmation) {
        marcarErrorCampo(form.password_confirmation, 'Las contraseñas no coinciden.');
        valido = false;
    }
    if (!valido) return;

    try {
        const res = await apiFetch('/register', {
            method: 'POST',
            body: JSON.stringify({ name, email, password, password_confirmation })
        });
        const payload = res.data || res;
        const token = payload.token || payload.access_token;
        const user = payload.user || payload.usuario;

        guardarSesion(token, user);
        redirigirSegunRol(user);
    } catch (err) {
        mostrarAlerta(err.message, 'error');
    }
});
