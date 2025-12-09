// Validación del formulario en tiempo real
document.getElementById('formularioRegistro').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Limpiar errores previos
    document.querySelectorAll('.error-mensaje').forEach(msg => {
        msg.classList.remove('visible');
        msg.textContent = '';
    });
    
    // Obtener valores
    const nombre = document.getElementById('nombre').value.trim();
    const correo = document.getElementById('correo').value.trim();
    const telefono = document.getElementById('telefono').value.trim();
    const contrasena = document.getElementById('contrasena').value;
    const confirmarContrasena = document.getElementById('confirmar-contrasena').value;
    
    let hayErrores = false;
    
    // Validar nombre
    if (nombre.length < 3) {
        mostrarError('error-nombre', 'El nombre debe tener al menos 3 caracteres');
        hayErrores = true;
    }
    
    // Validar correo
    const regexCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!regexCorreo.test(correo)) {
        mostrarError('error-correo', 'Ingresa un correo válido');
        hayErrores = true;
    }
    
    // Validar teléfono (mínimo 9 dígitos)
    const regexTelefono = /^\d{9,}$/;
    const telefonoLimpio = telefono.replace(/\D/g, '');
    if (!regexTelefono.test(telefonoLimpio)) {
        mostrarError('error-telefono', 'Ingresa un teléfono válido (mínimo 9 dígitos)');
        hayErrores = true;
    }
    
    // Validar contraseña
    if (contrasena.length < 8) {
        mostrarError('error-contrasena', 'La contraseña debe tener al menos 8 caracteres');
        hayErrores = true;
    }
    
    // Validar coincidencia de contraseñas
    if (contrasena !== confirmarContrasena) {
        mostrarError('error-confirmar', 'Las contraseñas no coinciden');
        hayErrores = true;
    }
    
    // Si no hay errores, enviar formulario
    if (!hayErrores) {
        this.submit();
    }
});

// Función para mostrar errores
function mostrarError(elementoId, mensaje) {
    const elemento = document.getElementById(elementoId);
    elemento.textContent = mensaje;
    elemento.classList.add('visible');
}

// Validación en tiempo real
document.getElementById('nombre').addEventListener('blur', function() {
    if (this.value.trim().length < 3) {
        mostrarError('error-nombre', 'El nombre debe tener al menos 3 caracteres');
    } else {
        document.getElementById('error-nombre').classList.remove('visible');
    }
});

document.getElementById('correo').addEventListener('blur', function() {
    const regexCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!regexCorreo.test(this.value.trim())) {
        mostrarError('error-correo', 'Ingresa un correo válido');
    } else {
        document.getElementById('error-correo').classList.remove('visible');
    }
});

document.getElementById('telefono').addEventListener('blur', function() {
    const telefonoLimpio = this.value.replace(/\D/g, '');
    if (telefonoLimpio.length < 9) {
        mostrarError('error-telefono', 'Ingresa un teléfono válido (mínimo 9 dígitos)');
    } else {
        document.getElementById('error-telefono').classList.remove('visible');
    }
});

document.getElementById('contrasena').addEventListener('blur', function() {
    if (this.value.length < 8) {
        mostrarError('error-contrasena', 'La contraseña debe tener al menos 8 caracteres');
    } else {
        document.getElementById('error-contrasena').classList.remove('visible');
    }
});

document.getElementById('confirmar-contrasena').addEventListener('blur', function() {
    const contrasena = document.getElementById('contrasena').value;
    if (this.value !== contrasena) {
        mostrarError('error-confirmar', 'Las contraseñas no coinciden');
    } else {
        document.getElementById('error-confirmar').classList.remove('visible');
    }
});
