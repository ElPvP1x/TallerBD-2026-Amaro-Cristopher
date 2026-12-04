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
