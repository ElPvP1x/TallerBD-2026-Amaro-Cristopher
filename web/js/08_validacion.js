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

// Y tampoco más de un año después (el servidor también lo revisa)
document.querySelectorAll('input[data-hasta-un-anio]').forEach((campo) => {
    const limite = new Date(hoy);
    limite.setFullYear(limite.getFullYear() + 1);
    campo.max = limite.getFullYear() + '-' + String(limite.getMonth() + 1).padStart(2, '0') + '-' + String(limite.getDate()).padStart(2, '0');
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

/* Filtros de teclado: los campos con data-filtro no dejan escribir (ni pegar) lo que no corresponde.
   Cada carácter se acepta o se descarta según el que lo antecede, así un signo nunca queda al inicio
   ni pegado a otro (no se puede escribir ".-.-..." ni "Ana--"). PHP vuelve a revisar con las mismas
   reglas (REGLAS_TEXTO en includes/sesion.php) */
const esLetra = (c) => /[A-Za-zÁÉÍÓÚÜÑáéíóúüñ]/.test(c);
const esAlnum = (c) => esLetra(c) || /[0-9]/.test(c);
const esAscii = (c) => /[A-Za-z0-9]/.test(c);

// Cada regla responde: ¿se acepta el carácter c, dado el anterior p y lo ya escrito s?
const FILTROS = {
    // Letras; punto, apóstrofo o guion solo después de una letra; espacio después de letra o punto
    nombre: (c, p, s) => {
        if (esLetra(c)) return p !== '.';   // después de un punto va espacio, no otra letra
        if (s === '') return false;
        if (c === ' ') return esLetra(p) || p === '.';
        return (c === '.' || c === "'" || c === '-') && esLetra(p);
    },
    // Letras y números; " & " y " - " con espacios; punto, guion o diagonal pegados a una palabra
    catalogo: (c, p, s) => {
        if (esAlnum(c)) return p !== '&' && p !== '.' && !(p === '-' && s.slice(-2, -1) === ' ');
        if (s === '') return false;
        if (c === ' ') return esAlnum(p) || p === '.' || p === '&' || (p === '-' && s.slice(-2, -1) === ' ');
        if (c === '.') return esAlnum(p);
        if (c === '-') return esAlnum(p) || p === ' ';
        if (c === '/') return esAlnum(p);
        if (c === '&') return p === ' ';
        return false;
    },
    // Descripción, marca y modelo: ( solo después de espacio, ) sin espacio antes, nunca dos signos juntos
    texto: (c, p, s) => {
        if (esAlnum(c)) return true;
        if (s === '') return false;
        if (c === ' ') return p !== ' ' && p !== '(';
        if (c === '(') return p === ' ';
        if (c === ')') return p !== ' ' && s.includes('(');
        if (c === '#' || c === '&') return p === ' ';
        if (/[.,\/+'-]/.test(c)) return esAlnum(p) || p === ')';
        return false;
    },
    // Observaciones: puntuación normal, sin empezar con signo ni repetir uno más de 3 veces
    notas: (c, p, s) => {
        const signos = /[.,;:¿?¡!()\/#%+&"'-]/;
        if (s === '' && !(esAlnum(c) || '¿¡("'.includes(c))) return false;
        if (esAlnum(c)) return true;
        if (c === ' ') return p !== ' ';
        if (c === '\n') return true;
        return signos.test(c) && !s.endsWith(c.repeat(3));
    },
    // Inventario y número institucional: LAP-001 o LAP.001, un solo punto o guion entre grupos
    clave: (c, p) => esAscii(c) || ((c === '-' || c === '.') && esAscii(p)),
    // Correo: letras y números; . _ % + - solo después de un carácter válido; una sola @
    correo: (c, p, s) => {
        if (esAscii(c)) return true;
        if (s === '' || !esAscii(p)) return false;
        if (c === '@') return !s.includes('@');
        return /[._%+-]/.test(c);
    },
    // Buscadores: letras, números, espacio y puntuación básica (sin símbolos raros)
    buscar: (c) => esAlnum(c) || /[ .,\-_'\/#&@()]/.test(c),

    // Usuario: letras y números separados por un solo punto o guion bajo
    usuario: (c, p) => esAscii(c) || ((c === '.' || c === '_') && esAscii(p)),
};

// Al salir del campo se quitan los separadores que hayan quedado al final ("Ana-" -> "Ana")
const SOBRAN_AL_FINAL = /[ '\-.&,\/#+(]+$/;

function limpiarTexto(valor, tipo) {
    const acepta = FILTROS[tipo];
    let salida = '';
    for (const c of valor) {
        if (acepta(c, salida.slice(-1), salida)) salida += c;
    }
    return salida;
}

document.querySelectorAll('[data-filtro]').forEach((campo) => {
    const tipo = campo.dataset.filtro;
    if (!FILTROS[tipo]) return;

    campo.addEventListener('input', () => {
        const antes = campo.value;
        const limpio = limpiarTexto(antes, tipo);
        if (limpio === antes) return;

        // El cursor se queda donde estaba (menos lo que se borró antes de él)
        const cursor = campo.selectionStart;
        campo.value = limpio;
        const nueva = Math.max(0, cursor - (antes.length - limpio.length));
        campo.setSelectionRange(nueva, nueva);

        // Pequeño temblor para que se note que ese signo no se acepta
        campo.classList.remove('rechazado');
        void campo.offsetWidth;
        campo.classList.add('rechazado');
    });

    campo.addEventListener('change', () => {
        campo.value = campo.value.replace(SOBRAN_AL_FINAL, '');
        if (tipo === 'correo') campo.value = campo.value.replace(/[._%+@-]+$/, '').toLowerCase();
        if (tipo === 'usuario') campo.value = campo.value.replace(/[._]+$/, '');   // un usuario no termina en . o _
    });
});
// Contador de caracteres debajo de las áreas de texto (data-contador)
document.querySelectorAll('textarea[data-contador]').forEach((campo) => {
    const contador = document.createElement('span');
    contador.className = 'contador';
    campo.insertAdjacentElement('afterend', contador);
    const actualizar = () => { contador.textContent = campo.value.length + ' / ' + campo.maxLength; };
    campo.addEventListener('input', actualizar);
    campo.addEventListener('focus', actualizar);
    campo.form?.addEventListener('reset', () => setTimeout(actualizar, 0));
    // Cuando se llena al editar o se abre la ventana también se actualiza
    new MutationObserver(actualizar).observe(campo, { attributes: true });
    campo.closest('dialog')?.addEventListener('toggle', actualizar);
    actualizar();
});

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
