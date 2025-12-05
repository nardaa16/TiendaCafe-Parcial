# 🚀 Mi Proyecto de Tienda de Café

Jelouu Soy Narda y este es mi proyecto de Tienda de Café que desarrollé como parte de mi formación en programación web. Implementé un sistema completo con autenticación de usuarios, gestión de productos y pedidos.

## Lo que apliqué

- **PHP y MySQL**: Desarrollé la lógica del servidor y la gestión de la base de datos
- **Frontend**: Creé interfaces responsivas con HTML5, CSS3 y JavaScript puro
- **Seguridad**: Implementé autenticación y protección contra accesos no autorizados
- **Experiencia de Usuario**: Diseñé una interfaz intuitiva y fácil de usar
- **Optimización**: Mejoré el rendimiento de las consultas SQL y el tiempo de carga

---

##  Características implementadas

###  Sistema de Autenticación
- Implementé un sistema de inicio de sesión seguro con dos tipos de usuarios
- Cada tipo de usuario tiene su propio panel personalizado
- Las sesiones están protegidas contra accesos no autorizados

### Panel de Administración
- Gestión completa de productos (CRUD)
- Vista de todos los pedidos realizados
- Control de usuarios y suscripciones
- Interfaz intuitiva para la administración del sitio

###  Para Clientes
- Catálogo de productos con imágenes
- Carrito de compras funcional
- Historial de pedidos con seguimiento
- Perfil de usuario personalizable

###  Diseño Responsivo
- Adaptable a móviles, tablets y escritorio
- Interfaz limpia y moderna
- Navegación intuitiva

###  Ejercicios JavaScript
- Implementé un script que modifica dinámicamente elementos del DOM
- Creé un botón interactivo que cambia contenido y colores
- Validación de formularios en tiempo real

---

## Cómo probar el proyecto

### Requisitos previos
- [XAMPP](https://www.apachefriends.org/) instalado (Apache + MySQL + PHP)
- Navegador web actualizado (Chrome, Firefox o Edge)
- Editor de código (opcional, pero recomendado)

### Instalación paso a paso

1. **Preparar el entorno**
   - Instala XAMPP si no lo tienes
   - Inicia los servicios de Apache y MySQL desde el panel de control

2. **Configurar el proyecto**
   ```bash
   # Clonar el repositorio
   git clone [URL_DEL_REPOSITORIO]
   # Mover a la carpeta de XAMPP
   mv TiendaCafe_ProgWeb C:/xampp/htdocs/
   ```

3. **Base de datos**
   - Accede a phpMyAdmin: [http://localhost/phpmyadmin](http://localhost/phpmyadmin)
   - Crea una nueva base de datos llamada `tienda_cafe`
   - Importa el archivo `database.sql` desde la raíz del proyecto

4. **Iniciar la aplicación**
   - Asegúrate de que Apache y MySQL estén en ejecución
   - Abre: [http://localhost/TiendaCafe_ProgWeb](http://localhost/TiendaCafe_ProgWeb)

###  Acceso de prueba

| Rol | Usuario | Contraseña |
|-----|---------|------------|
| Administrador | admin | 12345 |
| Cliente | cliente | 12345 |

---

##  Estructura del proyecto

```
TiendaCafe_ProgWeb/
├── admin/                    # Panel de administración
│   ├── index.php            # Lista de productos/pedidos
│   ├── crear.php            # Crear nuevo producto
│   ├── editar.php           # Editar producto existente
│   └── eliminar.php         # Eliminar producto
├── config/                  # Configuraciones
│   └── conexion.php         # Conexión a la base de datos
├── includes/                # Archivos incluidos
│   └── auth.php             # Funciones de autenticación
├── js/                      # Scripts JavaScript
│   └── ejercicio.js         # Código de interacción
├── index.php                # Página principal
├── login.php                # Inicio de sesión
├── logout.php               # Cerrar sesión
├── mis_pedidos.php          # Historial de pedidos
├── procesar_suscripcion.php # Manejo de suscripciones
└── README.md                # Este archivo
```

---

##  Características técnicas

### Backend
- **Lenguaje**: PHP 7.4+
- **Base de datos**: MySQL 5.7+
- **Arquitectura**: MVC (Modelo-Vista-Controlador)
- **Seguridad**: 
  - Protección contra inyección SQL
  - Validación de datos de entrada
  - Control de sesiones seguro
  - Hash de contraseñas (en producción)

### Frontend
- **Estructura**: HTML5 semántico
- **Estilos**: CSS3 con Flexbox y Grid
- **Interactividad**: JavaScript vanilla
- **Diseño**: Responsive (mobile-first)
- **Rendimiento**: Optimizado para carga rápida

### Estructura de la base de datos
```sql
-- Ejemplo de la estructura principal
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    contraseña VARCHAR(255) NOT NULL,
    rol ENUM('admin', 'cliente') NOT NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

##  Notas importantes

-  **Seguridad**: 
  - Este proyecto es para fines educativos
  - En producción, implementa HTTPS y protege contra ataques comunes
  - No usar credenciales reales en entornos de desarrollo

-  **Configuración**:
  - Asegúrate de que los permisos de archivos sean correctos
  - Verifica que las extensiones necesarias de PHP estén habilitadas
  - Configura correctamente el archivo `config/conexion.php`

##  Despliegue en producción

1. Configura un servidor web (Apache/Nginx)
2. Instala PHP 7.4+ y MySQL 5.7+
3. Configura una base de datos segura
4. Actualiza las credenciales en `config/conexion.php`
5. Habilita HTTPS con un certificado SSL
6. Configura los permisos de archivos adecuadamente

## Documentación adicional

- [Documentación de PHP](https://www.php.net/docs.php)
- [Guía de MySQL](https://dev.mysql.com/doc/)
- [Referencia de HTML/CSS](https://developer.mozilla.org/es/)


