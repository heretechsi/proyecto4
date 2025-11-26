document.getElementById('electiveForm').addEventListener('submit', function(event) {
    const electivo1 = document.getElementById('electivo1').value;
    const electivo2 = document.getElementById('electivo2').value;

    if (electivo1 === electivo2 && electivo1 !== "") {
        alert('Por favor, selecciona opciones diferentes para los Electivos de Prioridad 1 y Prioridad 2.');
        event.preventDefault(); // Evita que el formulario se envíe
    }
});