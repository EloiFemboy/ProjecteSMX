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
                let texto = campo.value;
                const actual = texto.length;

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
});
