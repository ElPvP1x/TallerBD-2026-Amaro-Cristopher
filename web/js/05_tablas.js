/* ---------- 5. Buscador y filtros de las tablas ----------
   El buscador tiene data-tabla="id de la tabla"
   Los chips tienen data-filtro="valor" y se compara con data-estado de cada fila */

function filtrarTabla(idTabla) {
    const tabla = document.getElementById(idTabla);
    if (!tabla) return;

    const buscador = document.querySelector('input[data-tabla="' + idTabla + '"]');
    const chipActivo = document.querySelector('.chips[data-tabla="' + idTabla + '"] .chip.activo');
    const texto = buscador ? buscador.value.trim().toLowerCase() : '';
    const filtro = chipActivo ? chipActivo.dataset.filtro : 'todos';

    let visibles = 0;
    tabla.querySelectorAll('tbody tr:not(.sin-resultados)').forEach((fila) => {
        const coincideTexto = fila.textContent.toLowerCase().includes(texto);
        const coincideFiltro = filtro === 'todos' || (fila.dataset.estado || '').split(' ').includes(filtro);
        const mostrar = coincideTexto && coincideFiltro;
        fila.classList.toggle('oculta', !mostrar);
        if (mostrar) visibles++;
    });

    const vacia = tabla.querySelector('.sin-resultados');
    if (vacia) vacia.classList.toggle('oculta', visibles > 0);

    const conteo = document.querySelector('[data-conteo="' + idTabla + '"]');
    if (conteo) conteo.textContent = visibles;
}

document.querySelectorAll('input[data-tabla]').forEach((buscador) => {
    buscador.addEventListener('input', () => filtrarTabla(buscador.dataset.tabla));
});

document.querySelectorAll('.chips[data-tabla]').forEach((grupo) => {
    grupo.addEventListener('click', (e) => {
        const chip = e.target.closest('.chip');
        if (!chip) return;
        grupo.querySelectorAll('.chip').forEach((c) => {
            c.classList.remove('activo');
            c.setAttribute('aria-pressed', 'false');
        });
        chip.classList.add('activo');
        chip.setAttribute('aria-pressed', 'true');
        filtrarTabla(grupo.dataset.tabla);
    });
});
