# Task Manager - Prueba Técnica Fullstack Backend

## 📋 Descripción

Sistema completo de gestión de tareas (To-Do List) desarrollado en PHP utilizando el framework CodeIgniter 4. La aplicación es monolítica, con el backend (API REST) y frontend (HTML/CSS/JavaScript) integrados en una sola base de código.

## 🚀 Características

- ✅ **CRUD completo de tareas**: Crear, leer, actualizar y eliminar tareas
- 🔄 **API REST**: Endpoints JSON para todas las operaciones
- 💻 **Interfaz responsive**: Frontend desarrollado con HTML, CSS y JavaScript puro
- 📡 **AJAX**: Todas las interacciones utilizan peticiones asíncronas
- 🐳 **Docker**: Aplicación completamente containerizada
- 🧪 **Pruebas unitarias**: Cobertura de tests con PHPUnit
- 📊 **Base de datos**: MySQL con estructura optimizada
- 🎨 **UI moderna**: Interfaz intuitiva con estadísticas en tiempo real

## 🛠️ Stack Tecnológico

- **Backend**: PHP 8.2 + CodeIgniter 4
- **Frontend**: HTML5 + CSS3 + JavaScript ES6 (Vanilla)
- **Base de datos**: MySQL 8.0
- **Containerización**: Docker + Docker Compose
- **Testing**: PHPUnit
- **Web Server**: Apache 2.4

## 📁 Estructura del Proyecto

```
task-manager/
├── app/
│   ├── Controllers/
│   │   ├── Home.php          # Controlador principal
│   │   └── Tasks.php         # API REST para tareas
│   ├── Models/
│   │   └── TaskModel.php     # Modelo de datos para tareas
│   ├── Views/
│   │   └── task_manager.php  # Vista principal del frontend
│   └── Config/
│       ├── Database.php      # Configuración de BD
│       └── Routes.php        # Rutas de la aplicación
├── public/
│   ├── css/
│   │   └── styles.css        # Estilos CSS
│   ├── js/
│   │   └── app.js           # Lógica JavaScript + AJAX
│   └── index.php            # Front controller
├── tests/
│   └── unit/
│       ├── TaskModelTest.php        # Tests del modelo
│       ├── TasksControllerTest.php  # Tests del controlador
│       └── AjaxIntegrationTest.php  # Tests de integración AJAX
├── database/
│   └── init.sql             # Script inicial de BD
├── docker/
│   └── apache/              # Configuración Apache
├── docker-compose.yml       # Orquestación de contenedores
├── Dockerfile              # Imagen de la aplicación
├── phpunit.xml             # Configuración de pruebas
└── README.md               # Este archivo
```

## 🔗 API Endpoints

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| `GET` | `/tasks` | Obtiene todas las tareas |
| `GET` | `/tasks/{id}` | Obtiene una tarea específica |
| `POST` | `/tasks` | Crea una nueva tarea |
| `PUT` | `/tasks/{id}` | Actualiza una tarea existente |
| `DELETE` | `/tasks/{id}` | Elimina una tarea |
| `PUT` | `/tasks/{id}/toggle` | Cambia el estado de completado |

### Formato de respuesta JSON

```json
{
  "status": "success",
  "data": {
    "id": 1,
    "title": "Ejemplo de tarea",
    "completed": false,
    "created_at": "2024-01-15 10:30:00"
  },
  "message": "Operación exitosa"
}
```

## 🗄️ Estructura de Base de Datos

```sql
CREATE TABLE tasks (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  completed BOOLEAN DEFAULT FALSE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

## 🐳 Instalación y Ejecución con Docker

### Prerrequisitos

- Docker
- Docker Compose
- Git

### 1. Clonar el repositorio

```bash
git clone <url-del-repositorio>
cd task-manager
```

### 2. Levantar el proyecto

```bash
# Construir y levantar todos los servicios
docker-compose up -d --build
```

### 3. Verificar que los servicios estén corriendo

```bash
# Ver estado de los contenedores
docker-compose ps
```

### 4. Acceder a la aplicación

- **Aplicación principal**: http://localhost:8080
- **phpMyAdmin**: http://localhost:8081
  - Usuario: `root`
  - Contraseña: `password`

### 5. Detener los servicios

```bash
docker-compose down
```

## 🧪 Ejecutar Pruebas Unitarias

### Dentro del contenedor

```bash
# Acceder al contenedor
docker-compose exec app bash

# Ejecutar todas las pruebas
./vendor/bin/phpunit

# Ejecutar pruebas específicas
./vendor/bin/phpunit tests/unit/TaskModelTest.php
./vendor/bin/phpunit tests/unit/TasksControllerTest.php
./vendor/bin/phpunit tests/unit/AjaxIntegrationTest.php
```

### Desde el host (si tienes PHP local)

```bash
# Instalar dependencias
composer install

# Ejecutar pruebas
./vendor/bin/phpunit
```

## 📊 Cobertura de Pruebas

Las pruebas incluyen:

1. **TaskModelTest.php**:
   - ✅ Obtención de todas las tareas
   - ✅ Creación de nuevas tareas
   - ✅ Validación de datos de entrada
   - ✅ Actualización de tareas existentes
   - ✅ Eliminación de tareas
   - ✅ Toggle de estado completado
   - ✅ Conteo de tareas completadas/pendientes

2. **TasksControllerTest.php**:
   - ✅ Todos los endpoints de la API REST
   - ✅ Validación de parámetros
   - ✅ Manejo de errores HTTP
   - ✅ Respuestas JSON correctas

3. **AjaxIntegrationTest.php**:
   - ✅ Peticiones AJAX completas
   - ✅ Flujo CRUD end-to-end
   - ✅ Manejo de errores en frontend
   - ✅ Consistencia de datos
   - ✅ Formato de respuestas para JavaScript

## 🌐 Uso de la Aplicación

### Interfaz de Usuario

1. **Dashboard**: Muestra estadísticas de tareas (total, completadas, pendientes)
2. **Agregar tarea**: Formulario para crear nuevas tareas
3. **Lista de tareas**: Visualización con opciones para:
   - ✏️ Editar título
   - ✅ Marcar como completada/pendiente
   - 🗑️ Eliminar tarea
4. **Notificaciones**: Mensajes toast para feedback de operaciones

### Funcionalidades AJAX

- **Carga dinámica**: Las tareas se cargan sin recargar la página
- **Actualización en tiempo real**: Cambios inmediatos en la interfaz
- **Validación**: Mensajes de error y validación instantánea
- **Loading states**: Indicadores visuales durante las operaciones

## 🔧 Desarrollo Local

### Sin Docker (desarrollo tradicional)

```bash
# 1. Instalar dependencias
composer install

# 2. Configurar base de datos
# Crear BD MySQL y ejecutar database/init.sql

# 3. Configurar .env
cp env .env
# Editar configuración de BD

# 4. Servidor de desarrollo
php spark serve --port=8080
```

### Estructura de ramas Git

```bash
# Rama principal
main

# Rama de desarrollo
develop

# Ramas de features
feature/backend-api
feature/frontend-ui
feature/docker-setup
feature/unit-tests
```

## 🔍 Características Técnicas

### Backend (CodeIgniter 4)

- **RESTful API**: Implementación completa de REST
- **Validación**: Reglas de validación robustas
- **Modelos**: Eloquent-style con relaciones
- **Middleware**: CORS y validación de peticiones
- **Error handling**: Manejo consistente de errores
- **Database migrations**: Scripts para estructura de BD

### Frontend (Vanilla JavaScript)

- **ES6+**: Sintaxis moderna de JavaScript
- **Classes**: Arquitectura orientada a objetos
- **Async/Await**: Manejo asíncrono elegante
- **DOM manipulation**: Manipulación eficiente del DOM
- **Event handling**: Sistema de eventos robusto
- **Local storage**: Persistencia de estado (opcional)

### Seguridad

- **XSS Protection**: Escape de HTML en frontend
- **CSRF**: Protección contra ataques CSRF
- **SQL Injection**: Prepared statements en queries
- **Input validation**: Validación en backend y frontend
- **HTTP Headers**: Headers de seguridad configurados

## 📈 Optimizaciones

- **CSS**: Diseño responsivo con Flexbox y Grid
- **JavaScript**: Código modular y reutilizable
- **Database**: Índices optimizados en BD
- **Docker**: Multi-stage builds para producción
- **Apache**: Configuración de performance

## 🐛 Solución de Problemas

### Error de conexión a BD

```bash
# Verificar que MySQL esté corriendo
docker-compose logs mysql

# Reiniciar servicios
docker-compose restart
```

### Permisos de archivos

```bash
# Dentro del contenedor
docker-compose exec app bash
chown -R www-data:www-data /var/www/html/writable
chmod -R 777 /var/www/html/writable
```

### Limpiar cache de Docker

```bash
# Eliminar contenedores e imágenes
docker-compose down --rmi all --volumes
docker system prune -f
```

## 📝 Notas de Desarrollo

- **PHP**: Versión 8.2+ requerida
- **CodeIgniter**: Framework 4.4+
- **MySQL**: Versión 8.0 recomendada
- **Apache**: Mod_rewrite habilitado
- **Composer**: Para manejo de dependencias

## 🤝 Contribuciones

Este es un proyecto de prueba técnica. Para contribuciones:

1. Fork del proyecto
2. Crear rama feature (`git checkout -b feature/AmazingFeature`)
3. Commit cambios (`git commit -m 'Add AmazingFeature'`)
4. Push a la rama (`git push origin feature/AmazingFeature`)
5. Abrir Pull Request

## 📄 Licencia

Este proyecto está bajo la licencia MIT. Ver `LICENSE` para más detalles.

## 👨‍💻 Autor

**Desarrollador**: [Tu Nombre]
**Email**: [tu-email@ejemplo.com]
**Fecha**: 2024

---

## ⚡ Quick Start

```bash
# Clonar e iniciar en 3 comandos
git clone <repository-url>
cd task-manager
docker-compose up -d --build

# Acceder a: http://localhost:8080
```

## 📞 Soporte

Para dudas o problemas:
1. Revisar la documentación
2. Verificar logs: `docker-compose logs`
3. Abrir issue en el repositorio

---

*Desarrollado con ❤️ como parte de la Prueba Técnica Fullstack Backend*