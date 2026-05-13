document.addEventListener('DOMContentLoaded', function() {
    
    const nombre = document.getElementById('nombre');
    const email = document.getElementById('email');
    const mensaje = document.getElementById('mensaje');
    const boton = document.getElementById('boton');
    const formulario = document.getElementById('formulario');
    const respuestaDiv = document.getElementById('respuesta');
    
    function emailValido(email) {
        return email.includes('@') && email.split('@')[1].includes('.') && !email.includes(' ');
    }
    
    function longitudValida(texto, minimo) {
        return texto.trim().length >= minimo;
    }
    
    function verificarFormulario() {
        let todoValido = true;
        
        if (longitudValida(nombre.value, 3)) {
            nombre.classList.remove('invalido');
            nombre.classList.add('valido');
            document.getElementById('error_nombre').textContent = '';
        } else {
            nombre.classList.remove('valido');
            nombre.classList.add('invalido');
            document.getElementById('error_nombre').textContent = 'El nombre debe tener al menos 3 caracteres';
            todoValido = false;
        }
        
        if (emailValido(email.value)) {
            email.classList.remove('invalido');
            email.classList.add('valido');
            document.getElementById('error_email').textContent = '';
        } else {
            email.classList.remove('valido');
            email.classList.add('invalido');
            document.getElementById('error_email').textContent = 'Email válido requerido (ejemplo@email.com)';
            todoValido = false;
        }
        
        if (longitudValida(mensaje.value, 10)) {
            mensaje.classList.remove('invalido');
            mensaje.classList.add('valido');
            document.getElementById('error_mensaje').textContent = '';
        } else {
            mensaje.classList.remove('valido');
            mensaje.classList.add('invalido');
            document.getElementById('error_mensaje').textContent = 'El mensaje debe tener al menos 10 caracteres';
            todoValido = false;
        }
        
        boton.disabled = !todoValido;
    }
    
    nombre.addEventListener('input', verificarFormulario);
    email.addEventListener('input', verificarFormulario);
    mensaje.addEventListener('input', verificarFormulario);
    
    formulario.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        respuestaDiv.style.display = 'block';
        respuestaDiv.className = '';
        respuestaDiv.innerHTML = '⏳ Conectando con el servidor...';
        
        const datos = {
            nombre: nombre.value.trim(),
            email: email.value.trim(),
            mensaje: mensaje.value.trim()
        };
        
        console.log('Enviando:', datos);
        
        try {
            const respuesta = await fetch('guardar.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(datos)
            });
            
            console.log('Respuesta recibida:', respuesta.status);
            
            const resultado = await respuesta.json();
            console.log('Resultado:', resultado);
            
            if (resultado.estado === 'éxito') {
                respuestaDiv.className = 'exito';
                respuestaDiv.innerHTML = '✅ ' + resultado.mensaje;
                formulario.reset();
                nombre.classList.remove('valido', 'invalido');
                email.classList.remove('valido', 'invalido');
                mensaje.classList.remove('valido', 'invalido');
                boton.disabled = true;
            } else {
                respuestaDiv.className = 'error';
                respuestaDiv.innerHTML = '❌ ' + resultado.mensaje;
            }
        } catch (error) {
            console.error('Error completo:', error);
            respuestaDiv.className = 'error';
            respuestaDiv.innerHTML = '❌ Error de conexión. Verificá que:<br>- XAMPP esté corriendo<br>- La URL sea http://localhost/...<br>- Guardar.php exista';
        }
    });
});