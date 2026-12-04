/* ---------- 6. Ventanas (dialog) ----------
   Un botón con data-abrir="idVentana" abre esa ventana
   Si el botón está en una fila con data-valores, el formulario se llena con esos datos (editar)
   Si no, el formulario se limpia (nuevo) */

// form.reset() no regresa los campos ocultos a su valor original (por ejemplo accion="crear"),
// así que se guarda su valor inicial al cargar la página
document.querySelectorAll('dialog input[type=hidden]').forEach((campo) => {
    campo.dataset.inicial = campo.value;
});

document.addEventListener('click', (e) => {
    const boton = e.target.closest('[data-abrir]');
    if (!boton) return;

    const ventana = document.getElementById(boton.dataset.abrir);
    if (!ventana) return;

    const formulario = ventana.querySelector('form');
    const titulo = ventana.querySelector('[data-titulo-ventana]');
    const fila = boton.closest('tr[data-valores]');

    if (formulario) {
        formulario.reset();
        formulario.querySelectorAll('input[type=hidden]').forEach((c) => { c.value = c.dataset.inicial || ''; });
        formulario.querySelectorAll('.campo.invalido').forEach((c) => c.classList.remove('invalido'));
        const enviar = formulario.querySelector('[type=submit]');
        if (enviar) enviar.disabled = false;
    }

    if (titulo) {
        if (!titulo.dataset.original) titulo.dataset.original = titulo.textContent;
        titulo.textContent = boton.dataset.titulo || titulo.dataset.original;
    }

    if (formulario && fila) {
        const valores = JSON.parse(fila.dataset.valores);
        for (const nombre in valores) {
            const campo = formulario.elements[nombre];
            if (campo) campo.value = valores[nombre];
        }
    }

    ventana.showModal();
    const primero = ventana.querySelector('input:not([readonly]):not([type=hidden]):not([type=radio]), select, textarea');
    if (primero) primero.focus();
});

// Botones con data-cerrar cierran su ventana
document.addEventListener('click', (e) => {
    const boton = e.target.closest('[data-cerrar]');
    if (boton) boton.closest('dialog').close();
});

// Clic en el fondo oscuro también cierra la ventana
document.querySelectorAll('dialog').forEach((ventana) => {
    ventana.addEventListener('click', (e) => {
        if (e.target === ventana) ventana.close();
    });
});
