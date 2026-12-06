renderizarNavbar('inicio');

(function configurarHero() {
    const user = obtenerUsuario();
    const contenedorBotones = document.getElementById('hero-botones');
    if (!user) return;

    if (user.role === 'admin') {
        contenedorBotones.innerHTML = `
            <a href="admin.html" class="btn btn-primario">Ir al Panel de Administración</a>
            <a href="catalogo.html" class="btn btn-secundario">Ver Catálogo Público</a>
        `;
    } else {
        contenedorBotones.innerHTML = `
            <a href="catalogo.html" class="btn btn-primario">Explorar Gatitos Disponibles</a>
            <a href="adopcion.html" class="btn btn-secundario">Mi Trámite de Adopción</a>
        `;
    }
})();

async function cargarDestacados() {
    const contenedor = document.getElementById('destacados-gatos');
    try {
        const res = await apiFetch('/gatos?estado=disponible&per_page=3');
        const gatos = res.data.items;

        if (gatos.length === 0) {
            contenedor.innerHTML = '<p>Por el momento no hay gatitos disponibles en catálogo.</p>';
            return;
        }

        contenedor.innerHTML = gatos.map(gato => `
            <article class="gato-card">
                <img src="${gato.imagen_url || IMAGEN_DEFAULT}" alt="${gato.nombre}" onerror="this.src='${IMAGEN_DEFAULT}'">
                <div class="gato-card-body">
                    <div class="gato-card-header">
                        <h3>${gato.nombre}</h3>
                        <span class="badge badge-disponible">Disponible</span>
                    </div>
                    <p><strong>Pelaje:</strong> ${gato.color_pelaje}</p>
                    <p><strong>Edad:</strong> ${gato.edad_meses} meses · <strong>Carácter:</strong> ${gato.temperamento}</p>
                    <div class="gato-card-acciones">
                        <a href="catalogo.html" class="btn btn-primario btn-block">Conocer a ${gato.nombre}</a>
                    </div>
                </div>
            </article>
        `).join('');
    } catch (err) {
        contenedor.innerHTML = '<p>No se pudieron cargar los gatitos destacados. Verifica que el servidor API esté activo.</p>';
    }
}

cargarDestacados();
