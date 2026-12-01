/* =========================================================
   Sistema de préstamos de equipo - JavaScript compartido
   Todas las páginas cargan este archivo al final del <body>
   ========================================================= */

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


/* ---------- 2. Menú lateral en celular ---------- */

const btnMenu = document.getElementById('btnMenu');
const velo = document.getElementById('velo');

function menu(abrir) {
    document.body.classList.toggle('menu-abierto', abrir);
    if (btnMenu) btnMenu.setAttribute('aria-expanded', abrir);
}

if (btnMenu) {
    btnMenu.addEventListener('click', () => menu(!document.body.classList.contains('menu-abierto')));
}
if (velo) {
    velo.addEventListener('click', () => menu(false));
}
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') menu(false);
});


/* ---------- 3. Avisos flotantes ----------
   aviso('Préstamo registrado') muestra un mensaje abajo a la derecha por unos segundos
   aviso('No se pudo guardar', 'error') lo muestra como error */

function aviso(texto, tipo) {
    let caja = document.querySelector('.avisos');
    if (!caja) {
        caja = document.createElement('div');
        caja.className = 'avisos';
        caja.setAttribute('aria-live', 'polite');
        document.body.appendChild(caja);
    }
    const elemento = document.createElement('div');
    const esError = tipo === 'error';
    elemento.className = esError ? 'aviso error' : 'aviso';
    elemento.innerHTML = esError ? '<span class="icono i-alerta"></span>' : '<span class="icono i-check"></span>';
    elemento.append(texto);
    caja.appendChild(elemento);

    setTimeout(() => {
        elemento.classList.add('saliendo');
        setTimeout(() => elemento.remove(), 300);
    }, esError ? 6000 : 3500);
}

// PHP deja el resultado de la última acción en un elemento data-aviso y aquí se muestra
const avisoServidor = document.querySelector('[data-aviso]');
if (avisoServidor) {
    aviso(avisoServidor.dataset.aviso, avisoServidor.dataset.avisoTipo);
}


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


/* ---------- 7. Confirmar antes de borrar o dar de baja ----------
   Un botón con data-confirmar="pregunta" muestra una ventana de confirmación
   y si se acepta, se envía el formulario donde está el botón */

let ventanaConfirmar = null;

function crearVentanaConfirmar() {
    ventanaConfirmar = document.createElement('dialog');
    ventanaConfirmar.className = 'ventana chica';
    ventanaConfirmar.innerHTML =
        '<div class="ventana-cuerpo">' +
            '<div class="aviso-icono"><span class="icono i-alerta"></span></div>' +
            '<h2 style="font-size:18px">¿Estás seguro?</h2>' +
            '<p class="pregunta" style="margin-top:6px;color:var(--texto-2)"></p>' +
        '</div>' +
        '<div class="ventana-pie">' +
            '<button type="button" class="btn btn-secundario" data-cerrar>Cancelar</button>' +
            '<button type="button" class="btn btn-peligro aceptar">Sí, continuar</button>' +
        '</div>';
    document.body.appendChild(ventanaConfirmar);
    ventanaConfirmar.addEventListener('click', (e) => {
        if (e.target === ventanaConfirmar) ventanaConfirmar.close();
    });
}

document.addEventListener('click', (e) => {
    const boton = e.target.closest('[data-confirmar]');
    if (!boton) return;
    e.preventDefault();   // no se envía hasta que la persona confirme

    if (!ventanaConfirmar) crearVentanaConfirmar();
    ventanaConfirmar.querySelector('.pregunta').textContent = boton.dataset.confirmar;
    ventanaConfirmar.querySelector('.aceptar').onclick = () => {
        ventanaConfirmar.close();
        if (boton.form) boton.form.submit();
    };
    ventanaConfirmar.showModal();
});


/* ---------- 8. Validación de formularios ----------
   Se usan las reglas de HTML (required, minlength, pattern, min...)
   y aquí solo se muestran los mensajes debajo de cada campo */

// Fecha de hoy en formato AAAA-MM-DD, la usan los campos de fecha
const hoy = new Date();
const textoHoy = hoy.getFullYear() + '-' +
    String(hoy.getMonth() + 1).padStart(2, '0') + '-' +
    String(hoy.getDate()).padStart(2, '0');

// La fecha prevista de devolución no puede ser antes de hoy
document.querySelectorAll('input[data-desde-hoy]').forEach((campo) => {
    campo.min = textoHoy;
});

// Escribe la fecha de hoy en palabras, por ejemplo "miércoles 18 de noviembre"
document.querySelectorAll('[data-fecha-hoy]').forEach((elemento) => {
    elemento.textContent = hoy.toLocaleDateString('es-MX', { weekday: 'long', day: 'numeric', month: 'long' });
});

// Si la dirección termina en #idVentana (por ejemplo prestamos.html#ventanaPrestamo),
// esa ventana se abre al cargar la página
if (location.hash) {
    const ventana = document.getElementById(location.hash.slice(1));
    if (ventana && ventana.tagName === 'DIALOG') {
        ventana.showModal();
        history.replaceState(null, '', location.pathname);
    }
}

function revisarCampo(campo) {
    const caja = campo.closest('.campo');
    if (!caja) return true;
    const valido = campo.checkValidity();
    caja.classList.toggle('invalido', !valido);
    const error = caja.querySelector('.error');
    if (error && !valido) {
        // Primero el mensaje propio del campo (data-error); en los radios puede estar en otro de su grupo
        const conMensaje = campo.dataset.error ? campo : caja.querySelector('[data-error]');
        error.textContent = conMensaje ? conMensaje.dataset.error : campo.validationMessage;
    }
    return valido;
}

// Los formularios con data-validar se revisan antes de mandarse al servidor
// (PHP vuelve a validar todo, esto solo es para avisar rápido a la persona)
document.querySelectorAll('form[data-validar]').forEach((formulario) => {
    // Quita el globo de error del navegador para usar el mensaje propio
    formulario.noValidate = true;

    formulario.addEventListener('input', (e) => {
        if (e.target.closest('.campo.invalido')) revisarCampo(e.target);
    });
    formulario.addEventListener('change', (e) => {
        if (e.target.closest('.campo.invalido')) revisarCampo(e.target);
    });

    formulario.addEventListener('submit', (e) => {
        let primeroMal = null;
        Array.from(formulario.elements).forEach((campo) => {
            if (!campo.willValidate) return;
            if (!revisarCampo(campo) && !primeroMal) primeroMal = campo;
        });

        if (primeroMal) {
            e.preventDefault();   // hay errores: no se manda
            primeroMal.focus();
            return;
        }

        // Todo bien: se manda a PHP. Se desactiva el botón para no registrar dos veces
        const enviar = formulario.querySelector('[type=submit]');
        if (enviar) setTimeout(() => { enviar.disabled = true; }, 0);
    });
});
