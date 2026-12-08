renderizarNavbar('catalogo');

const filtroEstado = document.getElementById('filtro-estado');
const filtroTemperamento = document.getElementById('filtro-temperamento');

filtroEstado.addEventListener('change', cargarCatalogo);
filtroTemperamento.addEventListener('change', cargarCatalogo);

async function cargarCatalogo() {
    const contenedor = document.getElementById('grid-catalogo');
    const params = new URLSearchParams({ per_page: 50 });

    if (filtroEstado.value) params.append('estado', filtroEstado.value);
    if (filtroTemperamento.value) params.append('temperamento', filtroTemperamento.value);

    try {
        const res = await apiFetch(`/gatos?${params.toString()}`);
        const gatos = res.data.items;

        if (gatos.length === 0) {
            contenedor.innerHTML = '<p>No se encontraron gatitos con esos filtros.</p>';
            return;
        }

        const user = obtenerUsuario();

        contenedor.innerHTML = gatos.map(gato => {
            let botonAccion = '';
            if (gato.estado === 'disponible') {
                if (!user) {
                    botonAccion = `<a href="login.html" class="btn btn-primario btn-block">Inicia sesión para adoptar</a>`;
                } else if (user.rol === 'admin') {
                    botonAccion = `<a href="admin.html" class="btn btn-secundario btn-block">Gestionar en Panel Admin</a>`;
                } else {
                    botonAccion = `<button class="btn btn-primario btn-block" onclick="irASolicitarAdopcion(${gato.id})">Solicitar Adopción</button>`;
                }
            }

            return `
                <article class="gato-card">
                    <img src="${gato.imagen_url || IMAGEN_DEFAULT}" alt="${gato.nombre}" onerror="this.src='${IMAGEN_DEFAULT}'">
                    <div class="gato-card-body">
                        <div class="gato-card-header">
                            <h3>${gato.nombre}</h3>
                            <span class="badge badge-${gato.estado}">${gato.estado.replace('_', ' ')}</span>
                        </div>
                        <p><strong>Pelaje:</strong> ${gato.color_pelaje}</p>
                        <p><strong>Edad:</strong> ${gato.edad_meses} meses</p>
                        <p><strong>Temperamento:</strong> ${gato.temperamento}</p>
                        <p><strong>Salud:</strong> ${gato.esterilizado ? 'Esterilizado' : 'Sin esterilizar'} · ${gato.vacunas_al_dia ? 'Vacunado' : 'Vacunas pendientes'}</p>
                        <div class="gato-card-acciones">${botonAccion}</div>
                    </div>
                </article>
            `;
        }).join('');
    } catch (err) {
        mostrarAlerta(err.message, 'error');
    }
}

function irASolicitarAdopcion(gatoId) {
    window.location.href = `adopcion.html?gato_id=${gatoId}`;
}

cargarCatalogo();
