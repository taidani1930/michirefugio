const usuarioActual = protegerPagina('admin');
renderizarNavbar('admin');

// Navegación entre pestañas del panel admin
document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('activo'));
        btn.classList.add('activo');

        document.querySelectorAll('.panel-seccion').forEach(sec => sec.classList.add('oculto'));
        document.getElementById(`seccion-${btn.dataset.seccion}`).classList.remove('oculto');
    });
});

// ==================== 1. GESTIÓN DE GATOS ====================
const modalGato = document.getElementById('modal-gato');
const formGato = document.getElementById('form-gato');

function abrirModalGato() {
    limpiarErroresFormulario(formGato);
    formGato.reset();
    formGato.gato_id.value = '';
    document.getElementById('titulo-modal-gato').textContent = 'Registrar Gatito';
    modalGato.classList.remove('oculto');
}

function cerrarModalGato() {
    modalGato.classList.add('oculto');
}

async function cargarGatosAdmin() {
    const res = await apiFetch('/gatos?per_page=50');
    const gatos = res.data.items;
    const grid = document.getElementById('grid-gatos-admin');

    grid.innerHTML = gatos.map(gato => `
        <article class="gato-card">
            <img src="${gato.imagen_url || IMAGEN_DEFAULT}" alt="${gato.nombre}" onerror="this.src='${IMAGEN_DEFAULT}'">
            <div class="gato-card-body">
                <div class="gato-card-header">
                    <h3>${gato.nombre}</h3>
                    <span class="badge badge-${gato.estado}">${gato.estado.replace('_', ' ')}</span>
                </div>
                <p><strong>Pelaje:</strong> ${gato.color_pelaje}</p>
                <p><strong>Edad:</strong> ${gato.edad_meses} meses · <strong>Temp:</strong> ${gato.temperamento}</p>
                <p><strong>Salud:</strong> ${gato.esterilizado ? 'Esterilizado' : 'Sin esterilizar'} · ${gato.vacunas_al_dia ? 'Vacunado' : 'Sin vacunas'}</p>
                <div class="gato-card-acciones">
                    <button class="btn btn-secundario btn-sm" onclick='editarGato(${JSON.stringify(gato)})'>Editar</button>
                    <button class="btn btn-peligro btn-sm" onclick="eliminarGato(${gato.id})">Eliminar</button>
                </div>
            </div>
        </article>
    `).join('');
}

function editarGato(gato) {
    limpiarErroresFormulario(formGato);
    document.getElementById('titulo-modal-gato').textContent = `Editar a ${gato.nombre}`;
    formGato.gato_id.value = gato.id;
    formGato.nombre.value = gato.nombre;
    formGato.color_pelaje.value = gato.color_pelaje;
    formGato.edad_meses.value = gato.edad_meses;
    formGato.temperamento.value = gato.temperamento;
    formGato.estado.value = gato.estado;
    formGato.esterilizado.checked = gato.esterilizado;
    formGato.vacunas_al_dia.checked = gato.vacunas_al_dia;
    formGato.imagen.value = '';
    modalGato.classList.remove('oculto');
}

formGato.addEventListener('submit', async (e) => {
    e.preventDefault();
    limpiarErroresFormulario(formGato);

    const nombre = formGato.nombre.value.trim();
    const color_pelaje = formGato.color_pelaje.value.trim();
    const edad = Number(formGato.edad_meses.value);
    const archivo = formGato.imagen.files[0];
    let valido = true;

    if (nombre.length < 2) {
        marcarErrorCampo(formGato.nombre, 'El nombre debe tener al menos 2 caracteres.');
        valido = false;
    }
    if (color_pelaje.length < 3) {
        marcarErrorCampo(formGato.color_pelaje, 'Indica el color de pelaje (mínimo 3 caracteres).');
        valido = false;
    }
    if (isNaN(edad) || edad < 0 || edad > 300) {
        marcarErrorCampo(formGato.edad_meses, 'La edad debe estar entre 0 y 300 meses.');
        valido = false;
    }
    if (archivo) {
        const tiposPermitidos = ['image/jpeg', 'image/png', 'image/webp'];
        if (!tiposPermitidos.includes(archivo.type)) {
            marcarErrorCampo(formGato.imagen, 'Solo se permiten imágenes JPG, PNG o WEBP.');
            valido = false;
        } else if (archivo.size > 2 * 1024 * 1024) {
            marcarErrorCampo(formGato.imagen, 'La imagen no debe superar los 2 MB.');
            valido = false;
        }
    }
    if (!valido) return;

    const id = formGato.gato_id.value;
    const formData = new FormData();
    formData.append('nombre', nombre);
    formData.append('color_pelaje', color_pelaje);
    formData.append('edad_meses', edad);
    formData.append('temperamento', formGato.temperamento.value);
    formData.append('estado', formGato.estado.value);
    formData.append('esterilizado', formGato.esterilizado.checked ? '1' : '0');
    formData.append('vacunas_al_dia', formGato.vacunas_al_dia.checked ? '1' : '0');

    if (archivo) {
        formData.append('imagen', archivo);
    }

    try {
        const endpoint = id ? `/gatos/${id}` : '/gatos';
        const res = await apiFetch(endpoint, { method: 'POST', body: formData });
        mostrarAlerta(res.message, 'exito');
        cerrarModalGato();
        await cargarGatosAdmin();
    } catch (err) {
        mostrarAlerta(err.message, 'error');
    }
});

async function eliminarGato(id) {
    if (!confirm('¿Seguro que deseas eliminar este gatito del sistema?')) return;
    try {
        const res = await apiFetch(`/gatos/${id}`, { method: 'DELETE' });
        mostrarAlerta(res.message, 'exito');
        await cargarGatosAdmin();
    } catch (err) {
        mostrarAlerta(err.message, 'error');
    }
}

// ==================== 2. EVALUACIONES DE HOGAR ====================
async function cargarEvaluacionesAdmin() {
    const res = await apiFetch('/evaluaciones-hogar?per_page=50');
    const evaluaciones = res.data.items;
    const contenedor = document.getElementById('lista-evaluaciones-admin');

    if (evaluaciones.length === 0) {
        contenedor.innerHTML = '<p>No hay evaluaciones de hogar registradas.</p>';
        return;
    }

    contenedor.innerHTML = evaluaciones.map(ev => `
        <article class="tarjeta">
            <div class="gato-card-header">
                <h4>${ev.adoptante ? ev.adoptante.nombre : 'Adoptante #' + ev.adoptante_id}</h4>
                <span class="badge ${ev.aprobado ? 'badge-aprobado' : 'badge-pendiente'}">
                    ${ev.aprobado ? 'Aprobado' : 'Pendiente'}
                </span>
            </div>
            <p><strong>Vivienda:</strong> ${ev.tipo_vivienda}</p>
            <p><strong>Mallas:</strong> ${ev.tiene_mallas_proteccion ? 'Sí' : 'No'} · <strong>Otras mascotas:</strong> ${ev.tiene_otras_mascotas ? 'Sí' : 'No'}</p>
            <p><strong>Horas solo/día:</strong> ${ev.horas_solo_al_dia} hrs</p>
            ${ev.observaciones ? `<p><strong>Notas:</strong> ${ev.observaciones}</p>` : ''}
            <div class="gato-card-acciones">
                ${!ev.aprobado ? `<button class="btn btn-exito btn-sm" onclick='aprobarHogar(${JSON.stringify(ev)})'>Aprobar Hogar</button>` : ''}
                <button class="btn btn-peligro btn-sm" onclick="eliminarEvaluacion(${ev.id})">Eliminar</button>
            </div>
        </article>
    `).join('');
}

async function aprobarHogar(ev) {
    try {
        const res = await apiFetch(`/evaluaciones-hogar/${ev.id}`, {
            method: 'PUT',
            body: JSON.stringify({
                tipo_vivienda: ev.tipo_vivienda,
                tiene_mallas_proteccion: ev.tiene_mallas_proteccion,
                tiene_otras_mascotas: ev.tiene_otras_mascotas,
                horas_solo_al_dia: ev.horas_solo_al_dia,
                aprobado: true,
                observaciones: ev.observaciones
            })
        });
        mostrarAlerta(res.message, 'exito');
        await cargarEvaluacionesAdmin();
    } catch (err) {
        mostrarAlerta(err.message, 'error');
    }
}

async function eliminarEvaluacion(id) {
    if (!confirm('¿Eliminar esta evaluación de hogar?')) return;
    try {
        const res = await apiFetch(`/evaluaciones-hogar/${id}`, { method: 'DELETE' });
        mostrarAlerta(res.message, 'exito');
        await cargarEvaluacionesAdmin();
    } catch (err) {
        mostrarAlerta(err.message, 'error');
    }
}

// ==================== 3. ADOPCIONES ====================
async function cargarAdopcionesAdmin() {
    const res = await apiFetch('/adopciones?per_page=50');
    const adopciones = res.data.items;
    const contenedor = document.getElementById('lista-adopciones-admin');

    if (adopciones.length === 0) {
        contenedor.innerHTML = '<p>No hay solicitudes de adopción registradas.</p>';
        return;
    }

    contenedor.innerHTML = adopciones.map(ad => `
        <article class="tarjeta">
            <div class="gato-card-header">
                <h4>${ad.gato ? ad.gato.nombre : 'Gato #' + ad.gato_id} → ${ad.adoptante ? ad.adoptante.nombre : 'Adoptante #' + ad.adoptante_id}</h4>
                <span class="badge badge-${ad.estado}">${ad.estado}</span>
            </div>
            <p><strong>Solicitud:</strong> ${ad.fecha_solicitud} · <strong>Entrega:</strong> ${ad.fecha_entrega || 'Pendiente'}</p>
            ${ad.notas ? `<p><strong>Notas:</strong> ${ad.notas}</p>` : ''}
            <div class="gato-card-acciones">
                ${ad.estado === 'pendiente' ? `<button class="btn btn-exito btn-sm" onclick="confirmarEntrega(${ad.id})">Confirmar Entrega</button>` : ''}
                <button class="btn btn-peligro btn-sm" onclick="eliminarAdopcion(${ad.id})">Cancelar / Eliminar</button>
            </div>
        </article>
    `).join('');
}

async function confirmarEntrega(id) {
    const hoy = new Date().toISOString().split('T')[0];
    try {
        const res = await apiFetch(`/adopciones/${id}/confirmar`, {
            method: 'PATCH',
            body: JSON.stringify({ fecha_entrega: hoy })
        });
        mostrarAlerta(res.message, 'exito');
        await Promise.all([cargarAdopcionesAdmin(), cargarGatosAdmin()]);
    } catch (err) {
        mostrarAlerta(err.message, 'error');
    }
}

async function eliminarAdopcion(id) {
    if (!confirm('¿Cancelar y eliminar esta adopción?')) return;
    try {
        const res = await apiFetch(`/adopciones/${id}`, { method: 'DELETE' });
        mostrarAlerta(res.message, 'exito');
        await Promise.all([cargarAdopcionesAdmin(), cargarGatosAdmin()]);
    } catch (err) {
        mostrarAlerta(err.message, 'error');
    }
}

// ==================== 4. ADOPTANTES ====================
async function cargarAdoptantesAdmin() {
    const res = await apiFetch('/adoptantes?per_page=50');
    const adoptantes = res.data.items;
    const contenedor = document.getElementById('lista-adoptantes-admin');

    contenedor.innerHTML = adoptantes.map(ad => `
        <article class="tarjeta">
            <h4>${ad.nombre}</h4>
            <p><strong>Correo:</strong> ${ad.correo}</p>
            <p><strong>Teléfono:</strong> ${ad.telefono}</p>
            <p><strong>Dirección:</strong> ${ad.direccion}</p>
            <div class="gato-card-acciones">
                <button class="btn btn-peligro btn-sm" onclick="eliminarAdoptante(${ad.id})">Eliminar</button>
            </div>
        </article>
    `).join('');
}

async function eliminarAdoptante(id) {
    if (!confirm('¿Eliminar este adoptante?')) return;
    try {
        const res = await apiFetch(`/adoptantes/${id}`, { method: 'DELETE' });
        mostrarAlerta(res.message, 'exito');
        await cargarAdoptantesAdmin();
    } catch (err) {
        mostrarAlerta(err.message, 'error');
    }
}

// Inicialización del Panel Admin
if (usuarioActual) {
    Promise.all([
        cargarGatosAdmin(),
        cargarEvaluacionesAdmin(),
        cargarAdopcionesAdmin(),
        cargarAdoptantesAdmin()
    ]).catch(err => mostrarAlerta(err.message, 'error'));
}
