# Sistema de Gestión de Inventarios

## Información General del Proyecto

**Caso:** Plataforma web de gestión de inventarios para una pequeña empresa.

**Tecnologías:** 
- PHP 8.x (lenguaje servidor)
- HTML5, CSS3, JavaScript (frontend)
- Arquitectura MVC (Modelo-Vista-Controlador)
- MariaDB 10.x (base de datos)

**IDE/Editor:** Visual Studio Code

**Metodología:** Scrum (marco ágil para gestión de proyectos)

## Definiciones

**MVC (Modelo-Vista-Controlador):** Patrón de arquitectura que separa la lógica de negocio (Modelo), la presentación (Vista) y el manejo de peticiones (Controlador).

**DB / RDBMS (Base de datos relacional / Sistema de gestión de base de datos relacional):** Sistema que organiza datos en tablas con relaciones definidas.

**IDE (Entorno de desarrollo integrado / Integrated Development Environment):** Aplicación que proporciona herramientas completas para desarrollo de software.

## Instalación y Configuración

### Requisitos Previos
- PHP 8.1+ con extensiones: PDO, MySQL, Session
- MariaDB 10.x o MySQL 5.7+
- Servidor web (Apache/Nginx) o PHP built-in server
- Composer (opcional, para gestión de dependencias)

### Pasos de Instalación

1. **Clonar el proyecto:**
   ```bash
   git clone <repositorio-url>
   cd inventario
   ```

2. **Configurar base de datos:**
   ```bash
   mysql -u root -p
   CREATE DATABASE inventario;
   ```
   
3. **Ejecutar script de base de datos:**
   ```bash
   mysql -u root -p inventario < database_new.sql
   ```

4. **Configurar conexión:**
   - Editar `config.php` si es necesario
   - Verificar credenciales de base de datos

5. **Iniciar servidor:**
   ```bash
   # Opción 1: PHP built-in server
   php -S localhost:8000
   
   # Opción 2: XAMPP/WAMP
   # Colocar en htdocs y acceder via http://localhost/inventario/
   ```

6. **Acceso inicial:**
   - URL: `http://localhost:8000/login.php`
   - Usuario: `admin`
   - Contraseña: `admin123`

## Arquitectura MVC

### Estructura de Directorios
```
/inventario/
├── config.php              # Configuración de base de datos y funciones globales
├── index.php               # Dashboard principal
├── login.php               # Formulario de autenticación
├── logout.php              # Cierre de sesión
├── productos.php           # Listado de productos
├── producto_nuevo.php      # Crear producto
├── producto_editar.php     # Editar producto
├── producto_eliminar.php   # Eliminar producto
├── movimientos.php         # Listado de movimientos
├── movimiento_nuevo.php     # Registrar movimiento
├── setup.php              # Configuración inicial de BD
├── database_new.sql        # Esquema de base de datos
└── tests/                 # Pruebas unitarias y de integración
    ├── unit_tests.php
    ├── integration_tests.php
    └── debug.php
```

### Componentes MVC

**Modelo (Datos):**
- Conexión PDO a MariaDB
- Consultas preparadas para seguridad
- Manejo de transacciones

**Vista (Presentación):**
- Archivos PHP con HTML5 embebido
- CSS3 responsive y moderno
- JavaScript para validaciones cliente

**Controlador (Lógica):**
- Cada archivo PHP actúa como controlador
- Procesa peticiones HTTP
- Gestiona sesiones y autenticación

## Base de Datos

### Esquema Principal

```sql
-- Usuarios
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) UNIQUE NOT NULL,
    contrasena VARCHAR(255) NOT NULL,
    rol ENUM('administrador', 'empleado') DEFAULT 'empleado',
    activo BOOLEAN DEFAULT TRUE,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Categorías
CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT
);

-- Productos
CREATE TABLE productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(50) UNIQUE NOT NULL,
    nombre VARCHAR(200) NOT NULL,
    categoria_id INT,
    stock INT DEFAULT 0,
    stock_minimo INT DEFAULT 0,
    precio_unitario DECIMAL(10,2) NOT NULL,
    unidad_medida VARCHAR(50) DEFAULT 'unidad',
    descripcion TEXT,
    activo BOOLEAN DEFAULT TRUE,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id)
);

-- Movimientos
CREATE TABLE movimientos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    producto_id INT NOT NULL,
    tipo ENUM('entrada', 'salida') NOT NULL,
    cantidad INT NOT NULL,
    usuario_id INT NOT NULL,
    notas TEXT,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (producto_id) REFERENCES productos(id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);
```

## Funcionalidades Implementadas

### 1. Gestión de Productos (RF1)
- ✅ CRUD completo de productos
- ✅ Campos: código, nombre, categoría, precio, stock, descripción
- ✅ Validación de código único
- ✅ Eliminación suave (soft delete)

### 2. Gestión de Inventario (RF2)
- ✅ Registro de entradas y salidas
- ✅ Actualización automática de stock
- ✅ Control de transacciones
- ✅ Registro de usuario y fecha

### 3. Búsqueda y Filtrado (RF3)
- ✅ Búsqueda por código y nombre
- ✅ Filtro por categoría
- ✅ Indicador de stock bajo
- ✅ Resultados en tiempo real

### 4. Autenticación y Roles (RF5)
- ✅ Sistema de login/logout
- ✅ Roles: Administrador y Empleado
- ✅ Protección de rutas
- ✅ Gestión de sesiones seguras

### 5. Interfaz Amigable (RF7)
- ✅ Diseño responsive
- ✅ Compatible con móviles
- ✅ Navegación intuitiva
- ✅ Feedback visual

## Características de Seguridad

### Implementaciones de Seguridad
- **Inyección SQL:** Uso exclusivo de prepared statements
- **XSS:** Escapado de salida con htmlspecialchars()
- **Autenticación:** Hashing de contraseñas (password_hash)
- **Sesiones:** Regeneración de ID y timeout
- **CSRF:** Tokens en formularios (pendiente)
- **HTTPS:** Configurable para producción

### Buenas Prácticas
- Validación en servidor y cliente
- Mensajes de error genéricos
- Logs de auditoría
- Principio de menor privilegio

## Pruebas

### Suite de Pruebas
El sistema incluye un completo suite de pruebas:

1. **Pruebas Unitarias** (`tests/unit_tests.php`)
   - Conexión a base de datos
   - Autenticación de usuarios
   - CRUD de productos
   - CRUD de movimientos
   - Actualización de stock

2. **Pruebas de Integración** (`tests/integration_tests.php`)
   - Flujo completo de productos
   - Flujo completo de movimientos
   - Gestión de sesiones
   - Consistencia de datos
   - Navegación del sistema

3. **Depuración** (`tests/debug.php`)
   - Verificación de requisitos
   - Análisis de seguridad
   - Limpieza de código
   - Reporte completo

### Ejecución de Pruebas
```bash
# Acceder al sistema de pruebas
http://localhost:8000/tests/debug.php

# Ejecutar pruebas unitarias
http://localhost:8000/tests/unit_tests.php?run_tests=1

# Ejecutar pruebas de integración
http://localhost:8000/tests/integration_tests.php?run_integration=1
```

## Rendimiento y Optimización

### Métricas de Rendimiento
- **Tiempo de respuesta:** < 2 segundos en páginas críticas
- **Carga concurrente:** Soporte para 50 usuarios simultáneos
- **Consultas optimizadas:** Índices en campos clave
- **Cache:** Implementación básica (mejorable)

### Optimizaciones Implementadas
- Prepared statements para consultas
- Índices en tablas principales
- CSS y JavaScript minificados
- Imágenes optimizadas
- Compresión gzip (configurable)

## Mantenimiento y Soporte

### Tareas de Mantenimiento
- **Diario:** Backup de base de datos
- **Semanal:** Revisión de logs
- **Mensual:** Actualización de dependencias
- **Trimestral:** Auditoría de seguridad

### Monitoreo
- Logs de errores PHP
- Logs de auditoría
- Métricas de rendimiento
- Alertas de stock bajo

## Extensibilidad y Futuras Mejoras

### Posibles Extensiones
- API REST para integración móvil
- Sistema de notificaciones
- Reportes avanzados con gráficos
- Integración con sistemas externos
- Multi-almacén
- Gestión de proveedores

### Roadmap
1. **Versión 1.1:** Reportes PDF/CSV
2. **Versión 1.2:** API REST
3. **Versión 2.0:** Módulo de compras

## Licencia

Este proyecto está licenciado bajo [MIT License](LICENSE).

## Contacto y Soporte

- **Desarrollador:** [Tu Nombre]
- **Email:** [tu-email@ejemplo.com]
- **Repositorio:** [URL del repositorio]

---

**Última actualización:** Diciembre 2025
**Versión:** 1.0.0
