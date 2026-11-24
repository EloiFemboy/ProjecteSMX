document.addEventListener('DOMContentLoaded', () => {
    const tabLogin = document.getElementById('tabLogin');
    const tabRegistro = document.getElementById('tabRegistro');
    const formLogin = document.getElementById('formLogin');
    const formRegistro = document.getElementById('formRegistro');

    if (!tabLogin || !tabRegistro || !formLogin || !formRegistro) return;

    tabLogin.addEventListener('click', () => {
        tabLogin.classList.add('activa');
        tabRegistro.classList.remove('activa');
        formLogin.classList.add('activo');
        formRegistro.classList.remove('activo');
    });

    tabRegistro.addEventListener('click', () => {
        tabRegistro.classList.add('activa');
        tabLogin.classList.remove('activa');
        formRegistro.classList.add('activo');
        formLogin.classList.remove('activo');
    });
});
