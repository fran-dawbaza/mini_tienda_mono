document.addEventListener('DOMContentLoaded', () => {
    // Estado local del carrito
    let carrito = JSON.parse(localStorage.getItem('carrito')) || [];

    // Referencias DOM
    const contenedorProductos = document.getElementById('lista-productos');
    const contenedorCarrito = document.getElementById('items-carrito');
    const spanTotal = document.getElementById('total-carrito');
    const btnComprar = document.getElementById('btn-comprar');
    const formPedido = document.getElementById('form-pedido');
    const inputCarrito = document.getElementById('input-carrito-json');
    const inputTotal = document.getElementById('input-total');

    // Formateador moneda
    const formateadorEuro = new Intl.NumberFormat('es-ES', {
        style: 'currency',
        currency: 'EUR'
    });

    // --- 1. LÓGICA DE AÑADIR (Leyendo atributos data- del HTML) ---
    contenedorProductos.addEventListener('click', (e) => {
        if (e.target.classList.contains('btn-agregar')) {
            // Leemos los datos directamente del botón que renderizó PHP
            const dataset = e.target.dataset;
            
            const producto = {
                id: parseInt(dataset.id),
                nombre: dataset.nombre,
                precio: parseFloat(dataset.precio)
            };
            
            anadirAlCarrito(producto);
        }
    });

    // --- 2. LÓGICA DE ELIMINAR ---
    contenedorCarrito.addEventListener('click', (e) => {
        if (e.target.classList.contains('btn-eliminar')) {
            const id = parseInt(e.target.dataset.id);
            carrito = carrito.filter(item => item.id !== id);
            actualizarVistaCarrito();
        }
    });

    function anadirAlCarrito(producto) {
        const existe = carrito.find(item => item.id === producto.id);
        if (existe) {
            existe.cantidad++;
        } else {
            carrito.push({
                id: producto.id,
                nombre: producto.nombre,
                precio: producto.precio,
                cantidad: 1
            });
        }
        actualizarVistaCarrito();
    }

    function actualizarVistaCarrito() {
        localStorage.setItem('carrito', JSON.stringify(carrito));
        
        if (carrito.length === 0) {
            contenedorCarrito.innerHTML = "<p>Vacío</p>";
            spanTotal.innerText = formateadorEuro.format(0);
            return;
        }

        contenedorCarrito.innerHTML = '';
        let total = 0;

        carrito.forEach(item => {
            const subtotal = item.precio * item.cantidad;
            total += subtotal;

            const div = document.createElement('div');
            div.className = 'item-carrito';
            div.innerHTML = `
                <div>${item.nombre} x${item.cantidad}</div>
                <div style="display:flex; align-items:center;">
                    <span style="margin-right:10px;">${formateadorEuro.format(subtotal)}</span>
                    <button class="btn-eliminar" data-id="${item.id}">✕</button>
                </div>
            `;
            contenedorCarrito.appendChild(div);
        });

        spanTotal.innerText = formateadorEuro.format(total);
    }

    // --- 3. FINALIZAR COMPRA (Envío de Formulario) ---
    btnComprar.addEventListener('click', () => {
        if (carrito.length === 0) return alert("Carrito vacío");

        // Calculamos total
        const total = carrito.reduce((sum, i) => sum + (i.precio * i.cantidad), 0);

        // A. Rellenamos los inputs ocultos
        inputCarrito.value = JSON.stringify(carrito);
        inputTotal.value = total;

        // B. Enviamos el formulario clásico
        // Esto recargará la página llevando los datos a procesar_pedido.php
        formPedido.submit(); 
        
        // C. Limpiamos carrito local (opcional, ya que al volver estará la página recargada)
        // Lo ideal es limpiarlo SOLO si el servidor confirma éxito, 
        // pero en este flujo simple lo limpiamos ahora o confiamos en 
        // que procesar_pedido redirija a una página que limpie localStorage.
        localStorage.removeItem('carrito');
    });

    // Inicializar vista
    actualizarVistaCarrito();
});