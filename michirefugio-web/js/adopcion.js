const usuarioActual = protegerPagina();
if (usuarioActual && usuarioActual.rol === 'admin') {
    window.location.href = 'admin.html';
}
renderizarNavbar('adopcion');

let miAdoptante = null;

const inputFecha = document.getElementById('input-fecha-solicitud');
inputFecha.value = new Date().toISOString().split('T')[0];

function cambiarPestana(paso) {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('activo'));
    const btnActivo = document.querySelector(`.tab-btn[data-paso="${paso}"]`);
    if (btnActivo) btnActivo.classList.add('activo');

    document.querySelectorAll('.vista-paso').forEach(v => v.classList.add('oculto'));
    const vistaActiva = document.getElementById(`vista-paso-${paso}`);
    if (vistaActiva) vistaActiva.classList.remove('oculto');
}

document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', () => cambiarPestana(btn.dataset.paso));
});

async function inicializarPanelUsuario(mantenerPestana = false) {
    if (!usuarioActual) return;

    const formPerfil = document.getElementById('form-perfil-adoptante');
    formPerfil.nombre.value = usuarioActual.name;
    formPerfil.correo.value = usuarioActual.email;

    try {
        const resPerfil = await apiFetch('/mi-perfil-adoptante');
        miAdoptante = resPerfil.data;

        const urlParams = new URLSearchParams(window.location.search);
        const gatoPreseleccionado = urlParams.get('gato_id');

        if (miAdoptante) {
            formPerfil.nombre.value = miAdoptante.nombre;
            formPerfil.telefono.value = miAdoptante.telefono;
            formPerfil.direccion.value = miAdoptante.direccion;

            document.getElementById('badge-paso1').textContent = 'Listo';
            document.getElementById('badge-paso1').className = 'badge badge-aprobado';
            document.getElementById('btn-guardar-adoptante').textContent = 'Actualizar Mis Datos';

            configurarEstadoEvaluacion(miAdoptante.evaluacion_hogar);

            if (!mantenerPestana) {
                if (!miAdoptante.evaluacion_hogar) {
                    cambiarPestana('2');
                } else if (miAdoptante.evaluacion_hogar.aprobado || gatoPreseleccionado) {
                    cambiarPestana('3');
                } else {
                    cambiarPestana('2');
                }
            }
        } else if (!mantenerPestana) {
            cambiarPestana('1');
        }

        const resGatos = await apiFetch('/gatos?estado=disponible&per_page=50');
        const gatos = resGatos.data.items;
        const selectGato = document.getElementById('select-gato-usuario');

        selectGato.innerHTML = gatos.length
            ? gatos.map(g => `<option value="${g.id}">${g.nombre} (${g.color_pelaje} · ${g.edad_meses} meses)</option>`).join('')
            : '<option value="">No hay gatitos disponibles por ahora</option>';

        if (gatoPreseleccionado) selectGato.value = gatoPreseleccionado;

        await cargarMisAdopciones();
    } catch (err) {
        mostrarAlerta(err.message, 'error');
    }
}

function configurarEstadoEvaluacion(evaluacion) {
    const formEval = document.getElementById('form-mi-evaluacion');
    const msgEval = document.getElementById('msg-eval-estado');
    const badge2 = document.getElementById('badge-paso2');
    const badge3 = document.getElementById('badge-paso3');
    const avisoAdop = document.getElementById('aviso-requisito-adopcion');
    const formAdop = document.getElementById('form-solicitar-adopcion');

    if (!evaluacion) {
        formEval.classList.remove('oculto');
        msgEval.textContent = 'Llena el cuestionario de tu vivienda para que el administrador lo revise.';
        return;
    }

    formEval.classList.add('oculto');
    if (evaluacion.aprobado) {
        badge2.textContent = 'Aprobado';
        badge2.className = 'badge badge-aprobado';
        msgEval.innerHTML = '✅ <strong>¡Tu hogar fue aprobado!</strong> Ya puedes pasar a la pestaña <strong>3. Solicitar Adopción</strong>.';

        badge3.textContent = 'Disponible';
        badge3.className = 'badge badge-aprobado';
        avisoAdop.classList.add('oculto');
        formAdop.classList.remove('oculto');
    } else {
        badge2.textContent = 'En Revisión';
        badge2.className = 'badge badge-pendiente';
        msgEval.innerHTML = '⏳ <strong>Ya enviaste tu evaluación de hogar.</strong> Espera a que un administrador la apruebe para desbloquear el Paso 3.';
    }
}

document.getElementById('form-perfil-adoptante').addEventListener('submit', async (e) => {
    e.preventDefault();
    const form = e.target;
    limpiarErroresFormulario(form);

    const nombre = form.nombre.value.trim();
    const correo = form.correo.value.trim();
    const telefono = form.telefono.value.trim();
    const direccion = form.direccion.value.trim();
    let valido = true;

    if (nombre.length < 3) {
        marcarErrorCampo(form.nombre, 'El nombre debe tener al menos 3 caracteres.');
        valido = false;
    }
    if (!validarTelefono(telefono)) {
        marcarErrorCampo(form.telefono, 'Ingresa un teléfono válido (7 a 20 dígitos).');
        valido = false;
    }
    if (direccion.length < 10) {
        marcarErrorCampo(form.direccion, 'Ingresa una dirección detallada (mínimo 10 caracteres).');
        valido = false;
    }
    if (!valido) return;

    try {
        const ruta = miAdoptante ? `/adoptantes/${miAdoptante.id}` : '/adoptantes';
        const metodo = miAdoptante ? 'PUT' : 'POST';

        const res = await apiFetch(ruta, {
            method: metodo,
            body: JSON.stringify({ nombre, correo, telefono, direccion })
        });

        mostrarAlerta(res.message, 'exito');
        await inicializarPanelUsuario(false);
    } catch (err) {
        mostrarAlerta(err.message, 'error');
    }
});

document.getElementById('form-mi-evaluacion').addEventListener('submit', async (e) => {
    e.preventDefault();
    if (!miAdoptante) return;

    const form = e.target;
    limpiarErroresFormulario(form);

    const horas = Number(form.horas_solo_al_dia.value);
    if (isNaN(horas) || horas < 0 || horas > 24) {
        marcarErrorCampo(form.horas_solo_al_dia, 'Las horas deben estar entre 0 y 24.');
        return;
    }

    const datos = {
        adoptante_id: miAdoptante.id,
        tipo_vivienda: form.tipo_vivienda.value,
        horas_solo_al_dia: horas,
        tiene_mallas_proteccion: form.tiene_mallas_proteccion.checked,
        tiene_otras_mascotas: form.tiene_otras_mascotas.checked,
        observaciones: form.observaciones.value.trim() || null
    };

    try {
        const res = await apiFetch('/evaluaciones-hogar', {
            method: 'POST',
            body: JSON.stringify(datos)
        });
        mostrarAlerta(res.message, 'exito');
        await inicializarPanelUsuario(true);
    } catch (err) {
        mostrarAlerta(err.message, 'error');
    }
});

document.getElementById('form-solicitar-adopcion').addEventListener('submit', async (e) => {
    e.preventDefault();
    const form = e.target;
    limpiarErroresFormulario(form);

    const gato_id = Number(form.gato_id.value);
    const fecha_solicitud = form.fecha_solicitud.value;
    let valido = true;

    if (!gato_id) {
        marcarErrorCampo(form.gato_id, 'Selecciona un gatito disponible.');
        valido = false;
    }
    if (!fecha_solicitud) {
        marcarErrorCampo(form.fecha_solicitud, 'Selecciona la fecha de solicitud.');
        valido = false;
    }
    if (!valido) return;

    try {
        const res = await apiFetch('/adopciones', {
            method: 'POST',
            body: JSON.stringify({
                adoptante_id: miAdoptante.id,
                gato_id,
                fecha_solicitud,
                notas: form.notas.value.trim() || null
            })
        });
        mostrarAlerta(res.message, 'exito');
        form.notas.value = '';
        await inicializarPanelUsuario(true);
        cambiarPestana('historial');
    } catch (err) {
        mostrarAlerta(err.message, 'error');
    }
});

async function cargarMisAdopciones() {
    const res = await apiFetch('/adopciones?per_page=50');
    const adopciones = res.data.items;
    const contenedor = document.getElementById('mis-adopciones-lista');

    if (adopciones.length === 0) {
        contenedor.innerHTML = '<p>Aún no has realizado solicitudes de adopción.</p>';
        return;
    }

    contenedor.innerHTML = adopciones.map(ad => `
        <article class="tarjeta">
            <div class="gato-card-header">
                <h4>${ad.gato ? ad.gato.nombre : 'Gatito #' + ad.gato_id}</h4>
                <span class="badge badge-${ad.estado}">${ad.estado}</span>
            </div>
            <p><strong>Fecha solicitud:</strong> ${ad.fecha_solicitud}</p>
            <p><strong>Fecha entrega:</strong> ${ad.fecha_entrega || 'Pendiente de confirmación'}</p>
            ${ad.notas ? `<p><strong>Notas:</strong> ${ad.notas}</p>` : ''}
        </article>
    `).join('');
}

inicializarPanelUsuario();
