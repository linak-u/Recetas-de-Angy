

    
let carrito = [];

// elementos del DOM para el carrito de compras (con guards)
const selectorProducto = document.getElementById('producto');
const botonAniadirCarrito = document.getElementById('agregar-carrito');
const contenedorArticulosCarrito = document.getElementById('contenedor-carrito');

if (botonAniadirCarrito && selectorProducto) {
    botonAniadirCarrito.addEventListener('click', () => {
        const productoSeleccionado = selectorProducto.options[selectorProducto.selectedIndex];
        const valorseleccionado = productoSeleccionado ? productoSeleccionado.value : '';

        if (!valorseleccionado) {
            alert('Selecciona un producto válido');
            return;
        }
        const [nombre, precioProducto] = valorseleccionado.split(':');
        const precio = parseFloat(precioProducto) || 0;

        // Agregar el producto al carrito
        carrito.push({ nombre: nombre, precio });
        actualizarCarrito();
    });
}

// actualizar el carrito
function actualizarCarrito() {
    if (!contenedorArticulosCarrito) return;

    // limpiar contenido previo
    contenedorArticulosCarrito.innerHTML = '';

    let totalCarrito = 0;

    // mostrar productos
    carrito.forEach((producto, index) => {
        totalCarrito += producto.precio;

        const articulosCarrito = document.createElement('div');
        articulosCarrito.classList.add('articulos-carrito');

        const texto = document.createElement('span');
        texto.textContent = `${producto.nombre} - ${producto.precio.toFixed(2)}€`;

        const btnEliminar = document.createElement('button');
        btnEliminar.type = 'button';
        btnEliminar.textContent = 'Eliminar';
        btnEliminar.addEventListener('click', () => {
            carrito.splice(index, 1);
            actualizarCarrito();
        });

        articulosCarrito.appendChild(texto);
        articulosCarrito.appendChild(btnEliminar);

        contenedorArticulosCarrito.appendChild(articulosCarrito);
    });

    // (opcional) mostrar total en un elemento si existe
    const totalEl = document.getElementById('total-carrito');
    if (totalEl) totalEl.textContent = totalCarrito.toFixed(2) + '€';
}



    




    