document.addEventListener('DOMContentLoaded', () => {
    const contenido = document.querySelector('.Contenido');
    const contenedorJuegos = document.getElementById('contenedorJuegos');
    const tarjetas = Array.from(document.querySelectorAll('.TarjetaJuego'));

    // ==========================================
    // 1. LÓGICA DE POSICIÓN DEL PANEL FLOTANTE
    // ==========================================
    const ANCHO_PANEL = 260;
    const SOBRESALE_ARRIBA = 20;
    const SOBRESALE_ABAJO = 40;

    tarjetas.forEach(tarjeta => {
        const panel = tarjeta.querySelector('.CapaHoverVertical');
        if (!panel || !contenido) return;

        tarjeta.addEventListener('mouseenter', () => {
            const t = tarjeta.getBoundingClientRect();
            const c = contenido.getBoundingClientRect();

            const limiteDerecho = c.left + contenido.clientWidth;
            const limiteSuperior = c.top;
            const limiteInferior = c.top + contenido.clientHeight;

            const separacion = t.width * 0.05;
            const cabeADerecha = t.right + separacion + ANCHO_PANEL <= limiteDerecho;
            tarjeta.classList.toggle('abre-izquierda', !cabeADerecha);

            const alto = t.height + SOBRESALE_ARRIBA + SOBRESALE_ABAJO;
            let top = t.top - SOBRESALE_ARRIBA;

            if (top + alto > limiteInferior) top = limiteInferior - alto;
            if (top < limiteSuperior) top = limiteSuperior;

            const desplazamiento = (t.top - SOBRESALE_ARRIBA) - top;
            panel.style.setProperty('--dy', desplazamiento + 'px');
        });
    });

    // ==========================================
    // 2. ACORDEÓN DE LA BARRA LATERAL (ABRIR/CERRAR)
    // ==========================================
    const botonesAcordeon = document.querySelectorAll('.filtro-titulo');
    botonesAcordeon.forEach(boton => {
        boton.addEventListener('click', () => {
            const targetId = boton.dataset.target;
            const panelContenido = document.getElementById(targetId);
            if (!panelContenido) return;

            boton.classList.toggle('abierto');
            panelContenido.classList.toggle('abierto');
        });
    });

    // ==========================================
    // 3. BÚSQUEDA POR CERCANÍA + FILTROS (TAGS Y PRECIO)
    // ==========================================
    const inputBusqueda = document.getElementById('inputBusqueda');
    const formBusqueda = document.getElementById('formBusqueda');
    const listaSugerencias = document.getElementById('listaSugerencias');
    const mensajeSinResultados = document.getElementById('mensajeSinResultados');
    const checksTags = Array.from(document.querySelectorAll('.filtro-tag-check'));
    const radiosPrecio = Array.from(document.querySelectorAll('input[name="filtro_precio"]'));
    const btnLimpiarFiltros = document.getElementById('btnLimpiarFiltros');

    if (contenedorJuegos) {
        function normalizar(texto) {
            return texto
                .toLowerCase()
                .normalize("NFD")
                .replace(/[\u0300-\u036f]/g, "");
        }

        function parsearPrecio(textoPrecio) {
            const limpio = normalizar(textoPrecio).trim();
            if (limpio === 'free' || limpio === 'gratis' || limpio === '0' || limpio === '0€') {
                return 0;
            }
            const numero = parseFloat(limpio.replace(/[^0-9.,]/g, '').replace(',', '.'));
            return isNaN(numero) ? 0 : numero;
        }

        const datosJuegos = tarjetas.map((tarjeta, index) => {
            const titulo = tarjeta.querySelector('.TituloJuego')?.textContent.trim() || '';
            const listaTags = Array.from(tarjeta.querySelectorAll('.Tag')).map(t => t.textContent.trim());
            const tagsNormLista = listaTags.map(t => normalizar(t));
            const imagen = tarjeta.querySelector('.ImagenContenedor img')?.src || '';
            const precioTexto = tarjeta.querySelector('.EtiquetaPrecio')?.textContent.trim() || 'Free';
            const precioNum = parsearPrecio(precioTexto);

            return {
                elemento: tarjeta,
                ordenOriginal: index,
                titulo: titulo,
                tituloNorm: normalizar(titulo),
                tagsNormLista: tagsNormLista,
                tagsNormTexto: tagsNormLista.join(' '),
                imagen: imagen,
                precioTexto: precioTexto,
                precioNum: precioNum
            };
        });

        function distanciaLevenshtein(a, b) {
            const matriz = Array.from({ length: a.length + 1 }, () => []);
            for (let i = 0; i <= a.length; i++) matriz[i] = i;
            for (let j = 0; j <= b.length; j++) matriz[j] = j;

            for (let i = 1; i <= a.length; i++) {
                for (let j = 1; j <= b.length; j++) {
                    const costo = a[i - 1] === b[j - 1] ? 0 : 1;
                    matriz[i][j] = Math.min(
                        matriz[i - 1][j] + 1,
                        matriz[i][j - 1] + 1,
                        matriz[i - 1][j - 1] + costo
                    );
                }
            }
            return matriz[a.length][b.length];
        }

        function calcularSimilitud(consulta, juego) {
            const q = normalizar(consulta).trim();
            if (!q) return 100;

            const titulo = juego.tituloNorm;

            if (titulo.startsWith(q)) return 100 - (titulo.length - q.length) * 0.1;
            if (titulo.includes(q)) return 85;
            if (juego.tagsNormTexto.includes(q)) return 70;

            const palabrasTitulo = titulo.split(/\s+/);
            let mejorPuntuacion = 0;
            const candidatos = [titulo, ...palabrasTitulo];

            for (const palabra of candidatos) {
                const recorte = palabra.slice(0, Math.max(q.length, 3));
                const distCompleta = distanciaLevenshtein(q, palabra);
                const distRecorte = distanciaLevenshtein(q, recorte);
                const dist = Math.min(distCompleta, distRecorte);

                const largoMax = Math.max(q.length, recorte.length);
                const porcentaje = 1 - dist / largoMax;

                if (porcentaje >= 0.55) {
                    const puntos = porcentaje * 65;
                    if (puntos > mejorPuntuacion) mejorPuntuacion = puntos;
                }
            }

            return mejorPuntuacion;
        }

        function cumpleFiltrosLaterales(juego, tagsSeleccionados, filtroPrecio) {
            if (tagsSeleccionados.length > 0) {
                const tieneTodosLosTags = tagsSeleccionados.every(tagSel => 
                    juego.tagsNormLista.includes(tagSel)
                );
                if (!tieneTodosLosTags) return false;
            }

            if (filtroPrecio === 'gratis' && juego.precioNum > 0) return false;
            if (filtroPrecio === 'pago' && juego.precioNum <= 0) return false;
            if (filtroPrecio === 'menos5' && (juego.precioNum <= 0 || juego.precioNum >= 5)) return false;
            if (filtroPrecio === 'mas5' && juego.precioNum < 5) return false;

            return true;
        }

        function aplicarTodo(mostrarDesplegable = false) {
            const texto = inputBusqueda ? inputBusqueda.value : '';
            const hayTexto = texto.trim().length > 0;

            const tagsSeleccionados = checksTags
                .filter(chk => chk.checked)
                .map(chk => normalizar(chk.value));

            const radioActivo = radiosPrecio.find(r => r.checked);
            const filtroPrecio = radioActivo ? radioActivo.value : 'todos';

            const hayFiltrosActivos = hayTexto || tagsSeleccionados.length > 0 || filtroPrecio !== 'todos';
            if (btnLimpiarFiltros) {
                btnLimpiarFiltros.style.display = hayFiltrosActivos ? 'block' : 'none';
            }

            const evaluados = datosJuegos.map(juego => {
                const pasaLateral = cumpleFiltrosLaterales(juego, tagsSeleccionados, filtroPrecio);
                const puntos = pasaLateral ? calcularSimilitud(texto, juego) : 0;
                return { ...juego, pasaLateral, puntos };
            });

            if (hayTexto) {
                evaluados.sort((a, b) => b.puntos - a.puntos);
            } else {
                evaluados.sort((a, b) => a.ordenOriginal - b.ordenOriginal);
            }

            let visibles = 0;
            evaluados.forEach(juego => {
                const mostrar = juego.pasaLateral && juego.puntos > 0;
                juego.elemento.style.display = mostrar ? 'flex' : 'none';
                contenedorJuegos.appendChild(juego.elemento);
                if (mostrar) visibles++;
            });

            if (mensajeSinResultados) {
                mensajeSinResultados.style.display = visibles === 0 ? 'block' : 'none';
            }

            if (listaSugerencias) {
                const coincidencias = evaluados.filter(j => j.pasaLateral && j.puntos > 0);
                if (mostrarDesplegable && hayTexto && coincidencias.length > 0) {
                    const top5 = coincidencias.slice(0, 5);
                    listaSugerencias.innerHTML = top5.map(juego => `
                        <div class="sugerencia-item" data-titulo="${juego.titulo.replace(/"/g, '&quot;')}">
                            <img src="${juego.imagen}" alt="">
                            <div class="sugerencia-info">
                                <span class="sugerencia-titulo">${juego.titulo}</span>
                                <span class="sugerencia-precio">${juego.precioTexto}</span>
                            </div>
                        </div>
                        `).join('');
listaSugerencias.style.display = 'block';
} else {
listaSugerencias.style.display = 'none';
}
}
}
if (inputBusqueda) {
inputBusqueda.addEventListener('input', () => aplicarTodo(true));
inputBusqueda.addEventListener('focus', () => {
if (inputBusqueda.value.trim()) aplicarTodo(true);
});
}
if (listaSugerencias) {
listaSugerencias.addEventListener('click', (e) => {
const item = e.target.closest('.sugerencia-item');
if (!item) return;
inputBusqueda.value = item.dataset.titulo;
aplicarTodo(false);
});
}
if (formBusqueda) {
formBusqueda.addEventListener('submit', (e) => {
e.preventDefault();
aplicarTodo(false);
});
}
document.addEventListener('click', (e) => {
if (listaSugerencias && !e.target.closest('.search-container')) {
listaSugerencias.style.display = 'none';
}
});
checksTags.forEach(chk => chk.addEventListener('change', () => aplicarTodo(false)));
// ==========================================
// 4. PRECIO PREDETERMINADO Y DESMARCADO AL REPETIR CLIC
// ==========================================
const radioTodos = radiosPrecio.find(r => r.value === 'todos');
if (radioTodos && !radiosPrecio.some(r => r.checked)) {
radioTodos.checked = true;
}
let precioAnterior = radiosPrecio.find(r => r.checked)?.value || 'todos';
radiosPrecio.forEach(rad => {
rad.addEventListener('click', () => {
if (rad.value === precioAnterior && rad.value !== 'todos') {
if (radioTodos) radioTodos.checked = true;
precioAnterior = 'todos';
} else {
precioAnterior = rad.value;
}
aplicarTodo(false);
});
});
if (btnLimpiarFiltros) {
btnLimpiarFiltros.addEventListener('click', () => {
if (inputBusqueda) inputBusqueda.value = '';
checksTags.forEach(chk => chk.checked = false);
if (radioTodos) radioTodos.checked = true;
precioAnterior = 'todos';
aplicarTodo(false);
});
}
if (inputBusqueda && inputBusqueda.value.trim()) {
aplicarTodo(false);
}
}
// ==========================================
// 5. GESTIÓN DE FAVORITOS (CLIC EN RECUADRO)
// ==========================================
const botonesFavorito = document.querySelectorAll('.BtnFavorito');
botonesFavorito.forEach(btn => {
    btn.addEventListener('click', async (e) => {
        e.stopPropagation();
        const juegoId = btn.dataset.id;
        const formData = new FormData();
        formData.append('juego_id', juegoId);
        try {
            const respuesta = await fetch('/projecta_final/TestPHP/toggle_favorito.php', {
                method: 'POST',
                body: formData
            });
            const datos = await respuesta.json();
            if (datos.status === 'ok') {
                if (datos.accion === 'agregado') {
                    btn.classList.add('activo');
                    btn.title = 'Quitar de favoritos';
                } else {
                    btn.classList.remove('activo');
                    btn.title = 'Añadir a favoritos';
                    if (window.location.pathname.includes('perfil.php') && !window.location.search.includes('vista=publicados')) {
                        btn.closest('.TarjetaJuego').remove();
                    }
                }
            } else {
                alert('Debes iniciar sesión para guardar juegos en favoritos.');
            }
        } catch (error) {
            console.error('Error al actualizar favorito:', error);
        }
    });
});
});
// ==========================================
// 6. VISOR AMPLIADO DE IMÁGENES EXTRA (MODAL)
// ==========================================
const modalImagen = document.getElementById('modalImagen');
const imgAmpliada = document.getElementById('imgAmpliada');
const cerrarModalImagen = document.getElementById('cerrarModalImagen');

if (modalImagen && imgAmpliada) {
    // Abrir al hacer clic en cualquier imagen extra
    document.querySelectorAll('.ImagenesExtraHover img').forEach(img => {
        img.addEventListener('click', (e) => {
            e.stopPropagation(); // Evita disparar clics de la tarjeta padre
            imgAmpliada.src = img.src;
            modalImagen.classList.add('activo');
        });
    });

    // Cerrar con el botón X
    if (cerrarModalImagen) {
        cerrarModalImagen.addEventListener('click', () => {
            modalImagen.classList.remove('activo');
        });
    }

    // Cerrar al hacer clic en el fondo oscuro
    modalImagen.addEventListener('click', (e) => {
        if (e.target === modalImagen) {
            modalImagen.classList.remove('activo');
        }
    });

    // Cerrar con la tecla Escape
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modalImagen.classList.contains('activo')) {
            modalImagen.classList.remove('activo');
        }
    });
}
// ==========================================
// 7. MENÚ DESPLEGABLE DEL USUARIO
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
