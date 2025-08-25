<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestor de Tareas - Task Manager</title>
    <link rel="stylesheet" href="<?= base_url('css/styles.css') ?>">
</head>
<body>
    <div class="container">
        <header>
            <h1>📝 Gestor de Tareas</h1>
            <p class="subtitle">Administra tus tareas de manera eficiente</p>
        </header>

        <!-- Estadísticas -->
        <div class="stats-container">
            <div class="stat-card">
                <h3 id="total-tasks">0</h3>
                <p>Total</p>
            </div>
            <div class="stat-card">
                <h3 id="completed-tasks">0</h3>
                <p>Completadas</p>
            </div>
            <div class="stat-card">
                <h3 id="pending-tasks">0</h3>
                <p>Pendientes</p>
            </div>
        </div>

        <!-- Formulario para nueva tarea -->
        <div class="form-container">
            <form id="task-form">
                <div class="form-group">
                    <input 
                        type="text" 
                        id="task-title" 
                        name="title" 
                        placeholder="Ingresa el título de la nueva tarea..." 
                        required
                        maxlength="255"
                    >
                    <button type="submit" id="add-btn">
                        <span id="add-btn-text">➕ Agregar Tarea</span>
                        <span id="add-btn-loading" class="hidden">⏳ Agregando...</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Lista de tareas -->
        <div class="tasks-container">
            <div class="tasks-header">
                <h2>📋 Lista de Tareas</h2>
                <button id="refresh-btn" class="secondary-btn">🔄 Actualizar</button>
            </div>
            
            <!-- Loading spinner -->
            <div id="loading" class="loading">
                <div class="spinner"></div>
                <p>Cargando tareas...</p>
            </div>

            <!-- Error message -->
            <div id="error-message" class="error-message hidden">
                <p>❌ <span id="error-text"></span></p>
                <button id="retry-btn" class="retry-btn">🔄 Reintentar</button>
            </div>

            <!-- Empty state -->
            <div id="empty-state" class="empty-state hidden">
                <h3>📝 No hay tareas</h3>
                <p>¡Crea tu primera tarea para comenzar!</p>
            </div>

            <!-- Tasks list -->
            <div id="tasks-list" class="tasks-list"></div>
        </div>

        <!-- Modal para editar tarea -->
        <div id="edit-modal" class="modal hidden">
            <div class="modal-content">
                <div class="modal-header">
                    <h3>✏️ Editar Tarea</h3>
                    <button class="close-btn" id="close-modal">&times;</button>
                </div>
                <form id="edit-form">
                    <input type="hidden" id="edit-task-id">
                    <div class="form-group">
                        <label for="edit-task-title">Título:</label>
                        <input 
                            type="text" 
                            id="edit-task-title" 
                            name="title" 
                            required
                            maxlength="255"
                        >
                    </div>
                    <div class="form-actions">
                        <button type="button" class="secondary-btn" id="cancel-edit">Cancelar</button>
                        <button type="submit" class="primary-btn">
                            <span id="save-btn-text">💾 Guardar</span>
                            <span id="save-btn-loading" class="hidden">⏳ Guardando...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Toast notifications -->
        <div id="toast-container" class="toast-container"></div>
    </div>

    <!-- Footer -->
    <footer>
        <p>&copy; 2024 Task Manager - Prueba Técnica CodeIgniter</p>
    </footer>

    <script src="<?= base_url('js/app.js') ?>"></script>
</body>
</html>