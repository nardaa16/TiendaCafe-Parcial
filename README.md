# 🍵 Tienda de Café - Proyecto Web

Desarrollé este sitio web de una tienda de café con un sistema de gestión de suscripciones (CRUD completo) usando PHP, MySQL y JavaScript.

---

## 📋 Requisitos del Proyecto

- ✅ Sitio web con conexión a base de datos
- ✅ CRUD completo (Crear, Leer, Actualizar, Eliminar) en PHP
- ✅ Uso de XAMPP (Apache + MySQL)
- ✅ Ejercicio 1: Seleccionar elemento con JavaScript y modificarlo
- ✅ Ejercicio 2: Botón que cambia contenido y color

---

## 🚀 Pasos para Hacer Funcionar el Proyecto

### **1. Instalar XAMPP**

1. Descargo XAMPP desde: https://www.apachefriends.org/
2. Lo instalo en mi computadora.
3. Abro el **XAMPP Control Panel**.

---

### 2. Configurar el Proyecto

1. Copio la carpeta completa `TiendaCafe_ProgWeb`.
2. La pego en: `C:\xampp\htdocs\`.
3. Verifico que la ruta final sea: `C:\xampp\htdocs\TiendaCafe_ProgWeb\`.

---

### 3. Iniciar los Servicios

1. Abro **XAMPP Control Panel**.
2. Inicio con **Start**:
   - Apache
   - MySQL
3. Espero a que ambos queden en **verde**.

---

### 4. Crear la Base de Datos

1. Abro el navegador.
2. Voy a: `http://localhost/phpmyadmin`.
3. Hago clic en la pestaña **"SQL"**.
4. Copio y pego el siguiente código SQL:
```sql
CREATE DATABASE IF NOT EXISTS tienda_cafe;
USE tienda_cafe;

CREATE TABLE suscripciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    fecha_suscripcion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    activo TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO suscripciones (nombre, email) VALUES
('María González', 'maria.gonzalez@email.com'),
('Juan Pérez', 'juan.perez@email.com'),
('Ana Martínez', 'ana.martinez@email.com'),
('Carlos López', 'carlos.lopez@email.com');
```

5. Hago clic en **"Continuar"**.
6. Verifico que se creó la base de datos **"tienda_cafe"** en el menú izquierdo.

---

### 5. Acceder al Sitio Web

Abro el navegador y visito:

- Página Principal: `http://localhost/TiendaCafe_ProgWeb/index.php`
- Panel de Administración (CRUD): `http://localhost/TiendaCafe_ProgWeb/admin/index.php`

---

### 6. Flujo de Uso / Redirecciones

- Configuré el formulario del footer para que, al suscribirse con éxito, redirija automáticamente a `admin/index.php?exito=1`.
- Si el email ya existe, el sitio vuelve a `index.php?error=email_existente`.
- Si faltan datos: `index.php?error=campos_vacios`.
- Si ocurre un error de BD: `index.php?error=bd`.

---

 Estructura del Proyecto
```
TiendaCafe_ProgWeb/
├── admin/
│   ├── crear.php
│   ├── editar.php
│   ├── eliminar.php
│   └── index.php
├── config/
│   └── conexion.php
├── js/
│   └── ejercicio.js
├── index.php
├── procesar_suscripcion.php
├── style.css
└── README.md
```



 Funcionalidades

CRUD de Suscripciones
- Implementé la creación de nuevas suscripciones desde el panel admin
- Implementé la lectura/listado con orden por fecha
- Implementé la edición de nombre, email y estado
- Implementé el borrado con confirmación

 Formulario de Suscripción
- El formulario está en el footer de la página principal
- Validación básica lado servidor
- Inserción en la base de datos
- Prevención de emails duplicados

 Ejercicios JavaScript
- Modifico el título del header automáticamente al cargar la página
- Agregué un botón que cambia el contenido y colores de la sección hero

---

 Configuración de la Base de Datos

`config/conexion.php`
```php
define('DB_HOST', 'localhost');      // Servidor
define('DB_USER', 'root');           // Usuario
define('DB_PASS', '');               // Contraseña (vacía por defecto)
define('DB_NAME', 'tienda_cafe');    // Nombre de la BD
```


 Notas Importantes

- Siempre inicio Apache y MySQL en XAMPP antes de trabajar.
- Creo la base de datos primero y luego pruebo el sitio.
- Mantengo todos los archivos PHP dentro de `htdocs` para que Apache los sirva.
- No utilicé librerías externas adicionales para este proyecto.

---

 Solución de Problemas

- Si veo un 404 a `index.html`, reviso y corrijo para usar `index.php` en enlaces y redirecciones.
- Si hay error de conexión MySQL, reviso `config/conexion.php` y que MySQL esté en ejecución en XAMPP.
- Si al enviar el formulario no pasa nada, verifico la tabla `suscripciones` y que el `action` sea `procesar_suscripcion.php`.
- Si los cambios de JS no se reflejan, hago Ctrl+F5 y confirmo la ruta `js/ejercicio.js`.


 Desarrollo

Proyecto realizado para la cátedra de Programación Web.  
Tecnologías: HTML, CSS, JavaScript, PHP, MySQL  


 📧 Contacto

Para más información sobre el proyecto, visita la página principal del sitio.

¡Disfruta tu café! ☕