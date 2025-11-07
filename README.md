# 🍵 Tienda de Café - Proyecto Web

Sitio web de una tienda de café con sistema de gestión de suscripciones (CRUD completo) desarrollado con PHP, MySQL y JavaScript.

---

## 📋 Requisitos del Proyecto

- ✅ Sitio web con conexión a base de datos
- ✅ CRUD completo (Crear, Leer, Actualizar, Eliminar) en PHP
- ✅ Uso de XAMPP (Apache + MySQL)
- ✅ Ejercicio 1: Seleccionar elemento con JavaScript y modificarlo
- ✅ Ejercicio 2: Botón que cambia contenido y color
- ✅ Todas las páginas de desarrollo propio (sin enlaces externos)

---

## 🚀 Pasos para Hacer Funcionar el Proyecto

### **1. Instalar XAMPP**

1. Descarga XAMPP desde: https://www.apachefriends.org/
2. Instala XAMPP en tu computadora
3. Abre el **XAMPP Control Panel**

---

### **2. Configurar el Proyecto**

1. Copia la carpeta completa `TiendaCafe_ProgWeb` 
2. Pégala en: `C:\xampp\htdocs\`
3. La ruta final debe ser: `C:\xampp\htdocs\TiendaCafe_ProgWeb\`

---

### **3. Iniciar los Servicios**

1. Abre **XAMPP Control Panel**
2. Haz clic en **Start** para:
   - ✅ Apache
   - ✅ MySQL
3. Espera a que ambos se pongan en **verde**

---

### **4. Crear la Base de Datos**

1. Abre tu navegador
2. Ve a: `http://localhost/phpmyadmin`
3. Haz clic en la pestaña **"SQL"**
4. Copia y pega el siguiente código SQL:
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

5. Haz clic en **"Continuar"**
6. Verifica que se creó la base de datos **"tienda_cafe"** en el menú izquierdo

---

5. Acceder al Sitio Web

Abre tu navegador y visita:

- Página Principal: `http://localhost/TiendaCafe_ProgWeb/index.php`
- Panel de Administración (CRUD):`http://localhost/TiendaCafe_ProgWeb/admin/index.php`

---

📁 Estructura del Proyecto
```
TiendaCafe_ProgWeb/
├── admin/                          # Panel de administración (CRUD)
│   ├── index.php                   # Listar suscripciones
│   ├── crear.php                   # Crear nueva suscripción
│   ├── editar.php                  # Editar suscripción existente
│   └── eliminar.php                # Eliminar suscripción
├── config/
│   └── conexion.php                # Configuración de conexión a BD
├── js/
│   └── ejercicios.js               # Ejercicios de JavaScript
├── index.php                       # Página principal
├── style.css                       # Estilos CSS
├── procesar_suscripcion.php        # Procesa el formulario de suscripción
└── README.md                       # Este archivo
```



🎯 Funcionalidades

CRUD de Suscripciones
- ✅ Crear: Agregar nuevas suscripciones desde el panel admin
- ✅ Leer: Ver lista completa de suscripciones
- ✅ Actualizar: Editar nombre, email y estado de suscripciones
- ✅ Eliminar: Borrar suscripciones (con confirmación)

 Formulario de Suscripción
- Formulario funcional en el footer de la página principal
- Validación de datos
- Inserción en la base de datos
- Prevención de emails duplicados

Ejercicios JavaScript
- El título del header se modifica automáticamente al cargar la página
-  Botón interactivo que cambia el contenido y colores de la sección hero

---

 🔧 Configuración de la Base de Datos

`config/conexion.php`
```php
define('DB_HOST', 'localhost');      // Servidor
define('DB_USER', 'root');           // Usuario
define('DB_PASS', '');               // Contraseña (vacía por defecto)
define('DB_NAME', 'tienda_cafe');    // Nombre de la BD
```


 📝 Notas Importantes

- Asegúrate de que Apache y MySQL estén **ejecutándose** en XAMPP
- La base de datos debe estar creada **antes** de usar el sitio
- Todos los archivos PHP deben estar en `htdocs` para funcionar
- No es necesario instalar librerías adicionales



 🎓 Desarrollo

Materia: Programación Web  
Proyecto: Tienda de Café con CRUD  
Tecnologías:HTML, CSS, JavaScript, PHP, MySQL  


 📧 Contacto

Para más información sobre el proyecto, visita la página principal del sitio.

¡Disfruta tu café! ☕