document.addEventListener("DOMContentLoaded", function(){
    document.getElementById("id_formulario").addEventListener('submit', funcion_validar);
});

function funcion_validar(evento) {
    evento.preventDefault();

    var nombre = document.getElementById('id_nombre').value;
    var telefono = document.getElementById('id_telefono').value;
    var email = document.getElementById('id_email').value;
    var calle = document.getElementById('id_calle').value;
    var pedido = document.getElementById('id_pedido').value;

    if(nombre.length == 0){
        alert('No has escrito nada en el campo nombre');
        return;
    }

    if(telefono.length == 0){
        alert('No has escrito nada en el campo teléfono');
        return;
    }

    if(email.length == 0){
        alert('No has escrito nada en el campo email');
        return;
    }

    if(calle.length == 0){
        alert('No has escrito nada en el campo calle');
        return;
    }

    if(pedido.length == 0){
        alert('No has escrito nada en el campo pedido');
        return;
    }

    this.submit();
}
