document.addEventListener('DOMContentLoaded', () => {
    // ==========================================
    // 1. CONTADORES DE CARACTERES
    // ==========================================
    const campos = document.querySelectorAll('.contador-input');

    campos.forEach(campo => {
        const resultado = campo.nextElementSibling;
        const limite = campo.getAttribute('maxlength');

        if (campo && resultado && limite) {
            campo.addEventListener('input', () => {
                const actual = campo.value.length;
                resultado.textContent = `Caracteres: ${actual} / ${limite}`;

                if (actual < parseInt(limite)) {
                    resultado.className = "info error";
                } else {
                    resultado.className = "info exito";
                }
            });
        }
    });

    // ==========================================
    // 2. BOTONES DE PRECIO (GRATIS / DE PAGO €)
    // ==========================================
    const radioGratis = document.getElementById('precio-gratis');
    const radioPago = document.getElementById('precio-pago');
    const contenedorPrecio = document.getElementById('contenedor-input-precio');
    const inputPrecioValor = document.getElementById('input-precio-valor');

    if (radioGratis && radioPago) {
        radioGratis.addEventListener('change', () => {
            if (radioGratis.checked) {
                contenedorPrecio.style.display = 'none';
                inputPrecioValor.required = false;
                inputPrecioValor.value = '';
            }
        });

        radioPago.addEventListener('change', () => {
            if (radioPago.checked) {
                contenedorPrecio.style.display = 'flex';
                inputPrecioValor.required = true;
                inputPrecioValor.focus();
            }
        });
    }

    // ==========================================
    // 3. LÍMITE DE MÁXIMO 2 TAGS (CHECKBOXES)
    // ==========================================
    const checksTags = document.querySelectorAll('#grupo-tags input[type="checkbox"]');
    const infoTags = document.getElementById('info-tags');
    const MAX_TAGS = 2;

    if (checksTags.length && infoTags) {
        const actualizarTags = () => {
            const marcados = document.querySelectorAll('#grupo-tags input:checked').length;

            infoTags.textContent = `Tags: ${marcados} / ${MAX_TAGS}`;
            infoTags.className = marcados > 0 ? "info exito" : "info";

            checksTags.forEach(check => {
                const bloquear = marcados >= MAX_TAGS && !check.checked;
                check.disabled = bloquear;
                check.nextElementSibling.classList.toggle('bloqueado', bloquear);
            });
        };

        checksTags.forEach(check => check.addEventListener('change', actualizarTags));
    }

    // ==========================================
    // 4. MOSTRAR NOMBRE DE IMAGEN SELECCIONADA
    // ==========================================
    const inputsImagen = [
        { inputId: 'imagen_portada', textoDefecto: 'Seleccionar Imagen' },
        { inputId: 'imagen_extra1', textoDefecto: 'Imagen Extra 1' },
        { inputId: 'imagen_extra2', textoDefecto: 'Imagen Extra 2' }
    ];

    inputsImagen.forEach(item => {
        const inputEl = document.getElementById(item.inputId);
        if (inputEl) {
            inputEl.addEventListener('change', () => {
                const labelEl = inputEl.nextElementSibling;
                if (inputEl.files && inputEl.files.length > 0) {
                    labelEl.textContent = "✔ " + inputEl.files[0].name;
                    labelEl.style.color = "#2ecc71";
                } else {
                    labelEl.textContent = item.textoDefecto;
                    labelEl.style.color = "";
                }
            });
        }
    });

    // ==========================================
    // 5. VALIDACIÓN DE ARCHIVO .ZIP SEGÚN PLATAFORMA (PC / WEB GODOT)
    // ==========================================
    const inputJuego = document.getElementById('archivo_juego');
    const infoZip = document.getElementById('info-zip');
    const labelArchivo = document.getElementById('label-archivo-juego');
    const radioPC = document.getElementById('plat-pc');
    const radioWEB = document.getElementById('plat-web');
    const MAX_BYTES_JUEGO = 4096 * 1024 * 1024; // 4 GB

    const actualizarModoPlataforma = () => {
        if (!inputJuego || !infoZip || !labelArchivo) return;
        inputJuego.value = '';

        if (radioWEB && radioWEB.checked) {
            labelArchivo.textContent = 'Subir Archivo del Juego WEB:';
            infoZip.textContent = 'Sube un .html o un .zip con la exportación Web de Unity/Godot (debe incluir index.html)';
            infoZip.className = 'info';
        } else {
            labelArchivo.textContent = 'Subir Archivo del Juego PC:';
            infoZip.textContent = 'Solo archivos .zip (para descargar en PC)';
            infoZip.className = 'info';
        }
    };

    if (radioPC && radioWEB) {
        radioPC.addEventListener('change', actualizarModoPlataforma);
        radioWEB.addEventListener('change', actualizarModoPlataforma);
    }

    if (inputJuego && infoZip) {
        inputJuego.addEventListener('change', () => {
            if (!inputJuego.files || inputJuego.files.length === 0) {
                actualizarModoPlataforma();
                return;
            }

            const archivo = inputJuego.files[0];
            const nombre = archivo.name.toLowerCase();
            const tamanoMB = (archivo.size / (1024 * 1024)).toFixed(2);

            if (!nombre.endsWith('.zip')) {
                infoZip.textContent = 'Error: El archivo debe estar comprimido en formato .zip';
                infoZip.className = 'info error';
                inputJuego.value = '';
            } else if (archivo.size > MAX_BYTES_JUEGO) {
                infoZip.textContent = `Error: El archivo (${tamanoMB} MB) supera el máximo de 4 GB.`;
                infoZip.className = 'info error';
                inputJuego.value = '';
            } else {
                infoZip.textContent = `✔ Listo para subir: ${archivo.name} (${tamanoMB} MB)`;
                infoZip.className = 'info exito';
            }
        });
    }

    // ==========================================
    // 6. MENÚ DESPLEGABLE DEL USUARIO
    // ==========================================
    const usuarioDropdown = document.getElementById('usuarioDropdown');
    const btnUsuarioMenu = document.getElementById('btnUsuarioMenu');

    if (usuarioDropdown && btnUsuarioMenu) {
        btnUsuarioMenu.addEventListener('click', (e) => {
            e.stopPropagation();
            usuarioDropdown.classList.toggle('abierto');
        });

        document.addEventListener('click', (e) => {
            if (!usuarioDropdown.contains(e.target)) {
                usuarioDropdown.classList.remove('abierto');
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                usuarioDropdown.classList.remove('abierto');
            }
        });
    }
});
