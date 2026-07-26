function validarProducto() {

    let nombre = document.getElementById("nombre").value.trim();
    let descripcion = document.getElementById("descripcion").value.trim();
    let precio = document.getElementById("precio").value;
    let stock = document.getElementById("stock").value;

    if (nombre == "") {
        alert("Debe ingresar el nombre del producto");
        return false;
    }

    if (descripcion == "") {
        alert("Debe ingresar una descripción");
        return false;
    }

    if (precio == "" || precio <= 0) {
        alert("El precio debe ser mayor que cero");
        return false;
    }

    if (stock == "" || stock < 0) {
        alert("Stock inválido");
        return false;
    }

    return true;
}

function validarCliente() {

    let nombre = document.getElementById("nombre").value.trim();
    let email = document.getElementById("email").value.trim();
    let direccion = document.getElementById("direccion").value.trim();
    let expresion = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (nombre == "") {
        alert("Debe ingresar el nombre del cliente.");
        return false;
    }

    if (!expresion.test(email)) {
        alert("Debe ingresar un correo válido.");
        return false;
    }

    if (direccion == "") {
        alert("Debe ingresar la dirección.");
        return false;
    }

    return true;
}