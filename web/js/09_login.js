/* ---------- 9. Portada e inicio de sesión ----------
   La escena se queda fija y el scroll acerca la "cámara" al escritorio.
   Para que sea fluido NO se usan variables CSS que cambian en cada frame (eso obliga al navegador
   a recalcular el estilo de toda la escena); en su lugar se escriben transform y opacity
   directamente en unos pocos elementos, que el navegador mueve en la GPU sin repintar */

const login = document.querySelector('.login');
if (login) {
    const acceso = login.querySelector('.acceso');
    const usuario = login.querySelector('#username');
    const sinMovimiento = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Elementos que se mueven con el scroll
    const capas = login.querySelector('.capas');
    const velo = login.querySelector('.velo-scroll');
    const texto = login.querySelector('.portada-texto');
    const cue = login.querySelector('.deslizar');
    const profundidad = Array.from(login.querySelectorAll('.capa')).map((capa) => ({
        capa: capa,
        movibles: Array.from(capa.querySelectorAll('svg, .colgantes')),
        k: Number(capa.style.getPropertyValue('--k')) || 0,
    }));

    // ¿El navegador mueve la escena con animaciones CSS ligadas al scroll? Si no, lo hace este script
    const nativo = CSS.supports('animation-timeline: scroll()') && !sinMovimiento;

    let alto = window.innerHeight;
    let abierto = false;
    let pendiente = false;
    let ultimoAvance = -1;
    let temporizador = null;

    login.classList.add('modo-scroll');
    acceso.inert = true;   // mientras no se ve, no se puede enfocar con el teclado

    function actualizar() {
        pendiente = false;
        const p = Math.min(Math.max(window.scrollY / alto, 0), 1);
        if (p === ultimoAvance) return;
        ultimoAvance = p;

        if (!nativo) {
            capas.style.transform = 'scale(' + (1 + p * 0.24) + ') translateY(' + (-p * 2.5) + '%)';
            profundidad.forEach((d) => {
                d.capa.style.transform = 'translate3d(0,' + (-p * d.k * 1.6) + 'px,0)';
            });
            velo.style.opacity = p * 0.78;
            texto.style.opacity = Math.max(1 - p * 2.6, 0);
            texto.style.transform = 'translateY(' + (-p * 90) + 'px)';
            cue.style.opacity = Math.max(1 - p * 5, 0);
            acceso.style.opacity = Math.min(Math.max((p - 0.38) * 2.6, 0), 1);
            acceso.style.transform = 'translateY(' + ((1 - p) * 90) + 'px)';
        }

        // Mientras se hace scroll se pausan las animaciones de la escena (ver CSS)
        login.classList.add('scrolleando');
        clearTimeout(temporizador);
        temporizador = setTimeout(() => login.classList.remove('scrolleando'), 160);

        const ahora = p > 0.75;
        if (ahora !== abierto) {
            abierto = ahora;
            login.classList.toggle('abierto', abierto);
            acceso.inert = !abierto;
            // En computadora el cursor queda listo en el campo de usuario
            if (abierto && usuario && !window.matchMedia('(pointer: coarse)').matches) {
                setTimeout(() => { if (abierto) usuario.focus({ preventScroll: true }); }, 250);
            }
        }
    }

    window.addEventListener('scroll', () => {
        if (!pendiente) { pendiente = true; requestAnimationFrame(actualizar); }
    }, { passive: true });
    window.addEventListener('resize', () => { alto = window.innerHeight; ultimoAvance = -1; actualizar(); });

    // Los botones "Iniciar sesión", "Acceso" y "Desliza" bajan suavemente hasta el formulario
    login.querySelectorAll('[data-bajar]').forEach((boton) => {
        boton.addEventListener('click', (e) => {
            e.preventDefault();
            window.scrollTo({ top: alto, behavior: sinMovimiento ? 'auto' : 'smooth' });
        });
    });

    // Si el intento de acceso falló, se vuelve a mostrar el formulario ya abierto
    if (login.dataset.abrir === '1') window.scrollTo(0, alto);
    actualizar();

    if (!sinMovimiento) {
        // El cursor mueve un poco cada capa (efecto de profundidad); se agrupa en un frame por vez
        let mx = 0, my = 0, moviendo = false;
        window.addEventListener('mousemove', (e) => {
            mx = ((e.clientX / window.innerWidth) - 0.5) * 2;
            my = ((e.clientY / window.innerHeight) - 0.5) * 2;
            if (moviendo || abierto) return;
            moviendo = true;
            requestAnimationFrame(() => {
                moviendo = false;
                profundidad.forEach((d) => {
                    const mov = 'translate3d(' + (-mx * d.k) + 'px,' + (-my * d.k * 0.5) + 'px,0)';
                    d.movibles.forEach((el) => { el.style.transform = mov; });
                });
            });
        }, { passive: true });

        // Motas de polvo flotando en el aire (menos que antes: cada una es un elemento animado)
        const polvo = login.querySelector('.polvo');
        for (let i = 0; i < 16; i++) {
            const mota = document.createElement('i');
            mota.style.cssText =
                'left:' + (Math.random() * 100) + '%;top:' + (35 + Math.random() * 65) + '%;' +
                '--t:' + (2 + Math.random() * 4).toFixed(1) + 'px;--d:' + (9 + Math.random() * 14).toFixed(1) + 's;' +
                '--r:-' + (Math.random() * 20).toFixed(1) + 's;--x:' + ((Math.random() - 0.5) * 90).toFixed(0) + 'px';
            polvo.appendChild(mota);
        }
    }
}
