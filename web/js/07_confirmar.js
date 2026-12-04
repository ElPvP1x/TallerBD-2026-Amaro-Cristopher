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
