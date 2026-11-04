document.addEventListener('DOMContentLoaded', () => {
    // Buscamos todos los campos que tengan la clase contador-input
    const campos = document.querySelectorAll('.contador-input');

    campos.forEach(campo => {
        // Buscamos el div de información que está justo debajo de este campo específico
        const resultado = campo.nextElementSibling;
        const limite = campo.getAttribute('maxlength');

        if (campo && resultado && limite) {
            campo.addEventListener('input', () => {
                let texto = campo.value;
                const actual = texto.length;

                // Actualizar el texto del label/div correspondiente
                resultado.textContent = `Caracteres: ${actual} / ${limite}`;

                // Si llegó al límite exacto establecido en su maxlength
                if (actual < parseInt(limite)) {
                    resultado.className = "info error"; // Incompleto
                } else {
                    resultado.className = "info exito"; // Límite alcanzado
                }
            });
        }
    });
});