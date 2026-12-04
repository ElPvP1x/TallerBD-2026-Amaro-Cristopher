/* Sistema de préstamos de equipo - JavaScript
   Cada archivo de js/ es una parte del comportamiento; el orden en que se cargan
   está en includes/recursos.php. Comparten el mismo ámbito (lo definido en uno
   lo ven los siguientes). Todas las páginas los cargan al final del <body> */

const raiz = document.documentElement;


/* ---------- 1. Modo claro / oscuro ----------
   El modo se guarda en localStorage para que se mantenga al cambiar de página */

function guardarTema(tema) {
    try { localStorage.setItem('tema', tema); } catch (e) { /* si el navegador no deja guardar, no pasa nada */ }
}

document.querySelectorAll('.tema').forEach((boton) => {
    boton.addEventListener('click', () => {
        const oscuro = raiz.dataset.tema !== 'oscuro';
        if (oscuro) {
            raiz.dataset.tema = 'oscuro';
        } else {
            delete raiz.dataset.tema;
        }
        guardarTema(oscuro ? 'oscuro' : 'claro');
    });
});
