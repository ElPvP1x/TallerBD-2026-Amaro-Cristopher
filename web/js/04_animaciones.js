/* ---------- 4. Animaciones al cargar ---------- */

// Los elementos con la clase "aparecer" suben y se hacen visibles uno tras otro
const observador = new IntersectionObserver((entradas) => {
    entradas.forEach((entrada) => {
        if (entrada.isIntersecting) {
            entrada.target.classList.add('visible');
            observador.unobserve(entrada.target);
        }
    });
}, { threshold: 0.1 });

document.querySelectorAll('.aparecer').forEach((elemento, i) => {
    elemento.style.transitionDelay = (i * 70) + 'ms';
    observador.observe(elemento);
});

// Los números del resumen cuentan desde 0 hasta su valor
document.querySelectorAll('[data-contar]').forEach((elemento) => {
    const final = Number(elemento.dataset.contar);
    const duracion = 900;
    const inicio = performance.now();

    function paso(ahora) {
        const avance = Math.min((ahora - inicio) / duracion, 1);
        const suave = 1 - Math.pow(1 - avance, 3);   // empieza rápido y frena al final
        elemento.textContent = Math.round(final * suave);
        if (avance < 1) requestAnimationFrame(paso);
    }
    requestAnimationFrame(paso);
});

// Las barras de ocupación crecen hasta su porcentaje
setTimeout(() => {
    document.querySelectorAll('[data-ancho]').forEach((barra) => {
        barra.style.width = barra.dataset.ancho + '%';
    });
}, 150);
