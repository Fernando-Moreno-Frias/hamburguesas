# 🍔 Sistema Completo de Venta de Hamburguesas

## 📋 Descripción General

Sistema web completo de e-commerce para una tienda de hamburguesas con:
- ✅ Registro e inicio de sesión de usuarios
- 🛒 Carrito de compras funcional
- 💳 Checkout con múltiples métodos de pago
- 📦 Historial de pedidos
- 👤 Panel de perfil de usuario
- 📊 Estadísticas de compras
- 🔒 Sistema de seguridad con encriptación Bcrypt

---

## 📁 Archivos del Proyecto

### Archivos HTML/PHP Principales
- **index.html** - Página de registro de nuevos usuarios
- **login.php** - Página de inicio de sesión
- **menu.php** - Catálogo de hamburguesas disponibles
- **carrito.php** - Gestor del carrito de compras
- **checkout.php** - Formulario de confirmación de pedido
- **pedido_confirmado.php** - Confirmación del pedido realizado
- **perfil.php** - Panel de perfil y historial de pedidos
- **logout.php** - Cierre de sesión

### Archivos de Soporte
- **header.php** - Navegación compartida entre páginas
- **conexion.php** - Conexión a la base de datos MySQL
- **estilo.css** - Estilos CSS responsivos
- **validacion.js** - Validación en cliente del formulario
- **agregar_carrito.php** - Procesa agregar productos al carrito
- **base_datos.sql** - Script SQL para crear todas las tablas

---

## 🚀 Instalación Paso a Paso

### 1️⃣ Crear la Base de Datos

```
A) Abre phpMyAdmin: http://localhost/phpmyadmin
B) Haz clic en "Nueva" para crear base de datos
C) Nombre: hamburguesas
D) Clic en "Crear"
E) Selecciona la BD "hamburguesas"
F) Ve a la pestaña "SQL"
G) Copia todo el contenido de base_datos.sql
H) Pégalo en el editor SQL
I) Haz clic en "Ejecutar"
```

### 2️⃣ Acceder al Sistema

```
A) Abre en el navegador: http://localhost/proyecto%20final/index.html
B) Completa el formulario de registro (nombre, correo, teléfono, contraseña)
C) Haz clic en "Registrarse"
D) Se te redirigirá a la página de bienvenida
E) Haz clic en "Ir al Menú de Hamburguesas"
```

---

## 👥 Flujo de Usuario

### 1. Registro
```
index.html → Llenar formulario → registrar.php → Validar datos → Guardar en BD
```

### 2. Login
```
login.php → Ingresar correo/contraseña → Verificar credenciales → Acceso al menú
```

### 3. Compra
```
menu.php (Ver hamburguesas) 
→ Seleccionar cantidad 
→ agregar_carrito.php (Agregar al carrito)
→ carrito.php (Ver carrito y totales)
→ checkout.php (Ingresar datos de entrega)
→ pedido_confirmado.php (Confirmación)
```

### 4. Ver Perfil
```
perfil.php → Ver información personal → Ver historial de pedidos → Estadísticas
```

---

## 🛒 Funcionalidades Principales

### 📝 Registro de Usuarios
- Validación de campos en tiempo real
- Encriptación de contraseña con Bcrypt
- Verificación de correo único
- Datos almacenados en BD

### 🍔 Menú de Hamburguesas
- 8 hamburguesas predefinidas con precios
- Selector de cantidad (+/-)
- Agregar múltiples productos al carrito
- Contador de items en carrito

### 🛒 Carrito de Compras
- Ver todos los productos agregados
- Actualizar cantidad de cada producto
- Eliminar productos individuales
- Vaciar carrito
- Cálculo automático de impuestos (10%)

### 💳 Checkout
- Confirmación de datos del usuario
- Selección de dirección de entrega
- Múltiples métodos de pago:
  - Tarjeta de Crédito
  - Tarjeta de Débito
  - PayPal
  - Transferencia Bancaria
  - Pago en Efectivo
- Notas adicionales (sin cebolla, etc.)

### 📦 Historial de Pedidos
- Ver todos los pedidos realizados
- Estado de cada pedido
- Total gastado por pedido
- Número de items por pedido
- Estadísticas totales

---

## 🔒 Seguridad

### Implementado:
✅ Encriptación de contraseñas (Bcrypt)
✅ Sesiones de PHP
✅ Sanitización de datos (htmlspecialchars)
✅ Validación en servidor
✅ PDO para prevenir SQL Injection
✅ Verificación de autenticación en cada página

### Datos Protegidos:
- Contraseñas encriptadas
- Información personal encriptada
- Validación de correo único

---

## 📊 Base de Datos

### Tablas Creadas:

#### usuarios
```
- id (PK)
- nombre
- correo (UNIQUE)
- telefono
- contrasena (encriptada)
- fecha_registro
- activo
```

#### menu_hamburguesas
```
- id (PK)
- nombre
- descripcion
- precio
- imagen
- disponible
- fecha_creacion
```

#### pedidos
```
- id (PK)
- usuario_id (FK)
- total
- estado (confirmado/entregado/cancelado)
- fecha_pedido
- direccion
- metodo_pago
- notas
```

#### detalles_pedidos
```
- id (PK)
- pedido_id (FK)
- producto_id (FK)
- cantidad
- precio
```

---

## 🎨 Diseño y Estilos

### Características:
- ✅ Diseño completamente responsivo
- ✅ Funciona en desktop, tablet y móvil
- ✅ Colores temáticos (naranja para hamburguesas)
- ✅ Animaciones suaves
- ✅ Interfaz moderna y atractiva
- ✅ Iconos emoji para mejor UX

### Paleta de Colores:
- Principal: #f5a623 (Naranja)
- Oscuro: #d35400 (Naranja Oscuro)
- Éxito: #27ae60 (Verde)
- Error: #e74c3c (Rojo)
- Secundario: #3498db (Azul)

---

## 🔧 Personalización

### Cambiar Datos de la Tienda
En `index.html`, `login.php`, `menu.php`:
```html
<!-- Cambiar de:
🍔 Hamburguesas Deliciosas
-->
<!-- A tu nombre de tienda -->
```

### Cambiar Colores
En `estilo.css`:
```css
/* Buscar y cambiar estos valores */
#f5a623  /* Color principal */
#d35400  /* Color secundario */
```

### Agregar Hamburguesas
En phpMyAdmin:
```sql
INSERT INTO menu_hamburguesas (nombre, descripcion, precio, disponible) 
VALUES ('Mi Hamburguesa', 'Descripción', 9.99, TRUE);
```

---

## ⚠️ Requisitos del Sistema

- **XAMPP** instalado y corriendo
- **PHP** 7.2 o superior
- **MySQL/MariaDB** activo
- **Navegador** moderno (Chrome, Firefox, Edge, Safari)
- **Permiso de escritura** en la carpeta del proyecto

---

## 🐛 Solución de Problemas

### Error: "Error de conexión a la base de datos"
```
Solución:
1. Verifica que MySQL esté corriendo en XAMPP
2. Verifica el nombre de la BD: "hamburguesas"
3. Revisa los datos de conexión en conexion.php
```

### Error: "El correo ya está registrado"
```
Solución:
- Usa un correo diferente
- O reseta la BD ejecutando base_datos.sql de nuevo
```

### Error: "Credenciales inválidas"
```
Solución:
1. Verifica que escribas el correo correctamente
2. La contraseña es sensible a mayúsculas/minúsculas
3. Asegúrate de estar registrado primero
```

### Carrito vacío
```
Solución:
1. Recarga la página
2. Verifica que estés logueado
3. Limpia las cookies del navegador
```

---

## 📱 Características Responsive

El sitio se adapta automáticamente a:
- 📱 Smartphones (320px - 480px)
- 📱 Tablets (481px - 768px)
- 🖥️ Laptops (769px - 1024px)
- 🖥️ Desktops (1025px+)

---

## 🚀 Próximas Mejoras Sugeridas

1. **Sistema de comentarios** - Reseñas de productos
2. **Cupones de descuento** - Códigos promocionales
3. **Favoritos** - Guardar productos favoritos
4. **Pago integrado** - Integrar Stripe o PayPal real
5. **Rastreo de pedidos** - Ubicación en tiempo real
6. **Email de confirmación** - Enviar confirmación por correo
7. **Admin panel** - Panel de administrador
8. **Búsqueda avanzada** - Filtros de hamburguesas
9. **Recomendaciones** - Sistema de recomendación basado en compras
10. **Chat en vivo** - Atención al cliente

---

## 📞 Contacto y Soporte

Para problemas o sugerencias, verifica:
1. Que la BD "hamburguesas" exista
2. Que XAMPP esté corriendo
3. Que los archivos estén en: `c:\xampp\htdocs\proyecto final\`
4. Que los permisos de carpeta sean correctos

---

## 📄 Licencia

Este proyecto es de código abierto y puede ser usado libremente.

---

## ✅ Checklist de Validación

Antes de usar en producción:
- [ ] Base de datos creada
- [ ] Todos los archivos PHP en su lugar
- [ ] Estilos CSS cargando correctamente
- [ ] Registro funcionando
- [ ] Login funcionando
- [ ] Carrito agregando productos
- [ ] Checkout procesando pedidos
- [ ] Perfil mostrando historial
- [ ] Logout funcionando
- [ ] Responsive en móvil

---

¡Disfruta tu tienda de hamburguesas! 🍔🍟🥤
