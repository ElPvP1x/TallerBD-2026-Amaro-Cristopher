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
