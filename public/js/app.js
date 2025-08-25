/**
 * Task Manager - JavaScript Application
 * Maneja todas las interacciones AJAX con el backend de CodeIgniter
 */

class TaskManager {
    constructor() {
        this.baseURL = window.location.origin;
        this.tasksEndpoint = `${this.baseURL}/tasks`;
        this.tasks = [];
        this.isLoading = false;
        
        this.initializeElements();
        this.bindEvents();
        this.loadTasks();
    }

    /**
     * Inicializar referencias a elementos del DOM
     */
    initializeElements() {
        // Forms
        this.taskForm = document.getElementById('task-form');
        this.editForm = document.getElementById('edit-form');
        
        // Inputs
        this.taskTitleInput = document.getElementById('task-title');
        this.editTaskIdInput = document.getElementById('edit-task-id');
        this.editTaskTitleInput = document.getElementById('edit-task-title');
        
        // Buttons
        this.addBtn = document.getElementById('add-btn');
        this.addBtnText = document.getElementById('add-btn-text');
        this.addBtnLoading = document.getElementById('add-btn-loading');
        this.refreshBtn = document.getElementById('refresh-btn');
        this.retryBtn = document.getElementById('retry-btn');
        this.saveBtnText = document.getElementById('save-btn-text');
        this.saveBtnLoading = document.getElementById('save-btn-loading');
        
        // Containers
        this.tasksListContainer = document.getElementById('tasks-list');
        this.loadingContainer = document.getElementById('loading');
        this.errorContainer = document.getElementById('error-message');
        this.errorText = document.getElementById('error-text');
        this.emptyStateContainer = document.getElementById('empty-state');
        
        // Modal
        this.editModal = document.getElementById('edit-modal');
        this.closeModalBtn = document.getElementById('close-modal');
        this.cancelEditBtn = document.getElementById('cancel-edit');
        
        // Stats
        this.totalTasksElement = document.getElementById('total-tasks');
        this.completedTasksElement = document.getElementById('completed-tasks');
        this.pendingTasksElement = document.getElementById('pending-tasks');
        
        // Toast container
        this.toastContainer = document.getElementById('toast-container');
    }

    /**
     * Vincular eventos a elementos del DOM
     */
    bindEvents() {
        // Form submissions
        this.taskForm.addEventListener('submit', (e) => this.handleAddTask(e));
        this.editForm.addEventListener('submit', (e) => this.handleEditTask(e));
        
        // Button clicks
        this.refreshBtn.addEventListener('click', () => this.loadTasks());
        this.retryBtn.addEventListener('click', () => this.loadTasks());
        
        // Modal events
        this.closeModalBtn.addEventListener('click', () => this.closeEditModal());
        this.cancelEditBtn.addEventListener('click', () => this.closeEditModal());
        this.editModal.addEventListener('click', (e) => {
            if (e.target === this.editModal) this.closeEditModal();
        });
        
        // Keyboard events
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') this.closeEditModal();
        });
    }

    /**
     * Realizar petición AJAX
     */
    async makeRequest(url, options = {}) {
        const defaultOptions = {
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        };

        const config = { ...defaultOptions, ...options };
        
        if (config.body && typeof config.body === 'object') {
            config.body = JSON.stringify(config.body);
        }

        try {
            const response = await fetch(url, config);
            const data = await response.json();
            
            if (!response.ok) {
                throw new Error(data.message || `HTTP Error ${response.status}`);
            }
            
            return data;
        } catch (error) {
            console.error('Request failed:', error);
            throw error;
        }
    }

    /**
     * Cargar todas las tareas
     */
    async loadTasks() {
        if (this.isLoading) return;
        
        this.showLoading();
        this.isLoading = true;

        try {
            const response = await this.makeRequest(this.tasksEndpoint);
            this.tasks = response.data || [];
            this.renderTasks();
            this.updateStats();
            this.hideLoading();
        } catch (error) {
            this.showError(`Error al cargar las tareas: ${error.message}`);
        } finally {
            this.isLoading = false;
        }
    }

    /**
     * Agregar nueva tarea
     */
    async handleAddTask(e) {
        e.preventDefault();
        
        const title = this.taskTitleInput.value.trim();
        if (!title) {
            this.showToast('El título de la tarea es obligatorio', 'error');
            return;
        }

        this.setAddButtonLoading(true);

        try {
            const response = await this.makeRequest(this.tasksEndpoint, {
                method: 'POST',
                body: { title, completed: false }
            });

            this.tasks.push(response.data);
            this.renderTasks();
            this.updateStats();
            this.taskTitleInput.value = '';
            this.showToast('Tarea creada correctamente', 'success');
        } catch (error) {
            this.showToast(`Error al crear la tarea: ${error.message}`, 'error');
        } finally {
            this.setAddButtonLoading(false);
        }
    }

    /**
     * Editar tarea existente
     */
    async handleEditTask(e) {
        e.preventDefault();
        
        const id = parseInt(this.editTaskIdInput.value);
        const title = this.editTaskTitleInput.value.trim();
        
        if (!title) {
            this.showToast('El título de la tarea es obligatorio', 'error');
            return;
        }

        this.setSaveButtonLoading(true);

        try {
            const response = await this.makeRequest(`${this.tasksEndpoint}/${id}`, {
                method: 'PUT',
                body: { title }
            });

            const taskIndex = this.tasks.findIndex(task => task.id == id);
            if (taskIndex !== -1) {
                this.tasks[taskIndex] = response.data;
            }
            
            this.renderTasks();
            this.closeEditModal();
            this.showToast('Tarea actualizada correctamente', 'success');
        } catch (error) {
            this.showToast(`Error al actualizar la tarea: ${error.message}`, 'error');
        } finally {
            this.setSaveButtonLoading(false);
        }
    }

    /**
     * Cambiar estado de completado de una tarea
     */
    async toggleTaskCompletion(id) {
        try {
            const response = await this.makeRequest(`${this.tasksEndpoint}/${id}/toggle`, {
                method: 'PUT'
            });

            const taskIndex = this.tasks.findIndex(task => task.id == id);
            if (taskIndex !== -1) {
                this.tasks[taskIndex] = response.data;
            }
            
            this.renderTasks();
            this.updateStats();
            
            const status = response.data.completed ? 'completada' : 'marcada como pendiente';
            this.showToast(`Tarea ${status}`, 'success');
        } catch (error) {
            this.showToast(`Error al cambiar el estado: ${error.message}`, 'error');
        }
    }

    /**
     * Eliminar tarea
     */
    async deleteTask(id, title) {
        if (!confirm(`¿Estás seguro de que quieres eliminar la tarea "${title}"?`)) {
            return;
        }

        try {
            await this.makeRequest(`${this.tasksEndpoint}/${id}`, {
                method: 'DELETE'
            });

            this.tasks = this.tasks.filter(task => task.id != id);
            this.renderTasks();
            this.updateStats();
            this.showToast('Tarea eliminada correctamente', 'success');
        } catch (error) {
            this.showToast(`Error al eliminar la tarea: ${error.message}`, 'error');
        }
    }

    /**
     * Renderizar lista de tareas
     */
    renderTasks() {
        this.tasksListContainer.innerHTML = '';
        
        if (this.tasks.length === 0) {
            this.emptyStateContainer.classList.remove('hidden');
            return;
        }
        
        this.emptyStateContainer.classList.add('hidden');
        
        this.tasks.forEach(task => {
            const taskElement = this.createTaskElement(task);
            this.tasksListContainer.appendChild(taskElement);
        });
    }

    /**
     * Crear elemento HTML para una tarea
     */
    createTaskElement(task) {
        const taskDiv = document.createElement('div');
        taskDiv.className = `task-item ${task.completed ? 'completed' : ''}`;
        taskDiv.dataset.taskId = task.id;

        const createdDate = new Date(task.created_at).toLocaleDateString('es-ES', {
            year: 'numeric',
            month: 'short',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });

        taskDiv.innerHTML = `
            <div class="task-content">
                <div class="task-checkbox ${task.completed ? 'completed' : ''}" 
                     onclick="taskManager.toggleTaskCompletion(${task.id})">
                    ${task.completed ? '✓' : ''}
                </div>
                <div class="task-title">${this.escapeHtml(task.title)}</div>
            </div>
            <div class="task-meta">
                ${createdDate}
            </div>
            <div class="task-actions">
                <button class="success-btn" onclick="taskManager.openEditModal(${task.id})">
                    ✏️ Editar
                </button>
                <button class="danger-btn" onclick="taskManager.deleteTask(${task.id}, '${this.escapeHtml(task.title)}')">
                    🗑️ Eliminar
                </button>
            </div>
        `;

        return taskDiv;
    }

    /**
     * Abrir modal de edición
     */
    openEditModal(id) {
        const task = this.tasks.find(t => t.id == id);
        if (!task) return;

        this.editTaskIdInput.value = task.id;
        this.editTaskTitleInput.value = task.title;
        this.editModal.classList.remove('hidden');
        this.editTaskTitleInput.focus();
    }

    /**
     * Cerrar modal de edición
     */
    closeEditModal() {
        this.editModal.classList.add('hidden');
        this.editForm.reset();
    }

    /**
     * Actualizar estadísticas
     */
    updateStats() {
        const total = this.tasks.length;
        const completed = this.tasks.filter(task => task.completed).length;
        const pending = total - completed;

        this.totalTasksElement.textContent = total;
        this.completedTasksElement.textContent = completed;
        this.pendingTasksElement.textContent = pending;
    }

    /**
     * Mostrar estado de carga
     */
    showLoading() {
        this.loadingContainer.classList.remove('hidden');
        this.errorContainer.classList.add('hidden');
        this.emptyStateContainer.classList.add('hidden');
        this.tasksListContainer.innerHTML = '';
    }

    /**
     * Ocultar estado de carga
     */
    hideLoading() {
        this.loadingContainer.classList.add('hidden');
    }

    /**
     * Mostrar mensaje de error
     */
    showError(message) {
        this.hideLoading();
        this.errorText.textContent = message;
        this.errorContainer.classList.remove('hidden');
        this.emptyStateContainer.classList.add('hidden');
    }

    /**
     * Establecer estado de carga del botón agregar
     */
    setAddButtonLoading(loading) {
        if (loading) {
            this.addBtnText.classList.add('hidden');
            this.addBtnLoading.classList.remove('hidden');
            this.addBtn.disabled = true;
        } else {
            this.addBtnText.classList.remove('hidden');
            this.addBtnLoading.classList.add('hidden');
            this.addBtn.disabled = false;
        }
    }

    /**
     * Establecer estado de carga del botón guardar
     */
    setSaveButtonLoading(loading) {
        if (loading) {
            this.saveBtnText.classList.add('hidden');
            this.saveBtnLoading.classList.remove('hidden');
        } else {
            this.saveBtnText.classList.remove('hidden');
            this.saveBtnLoading.classList.add('hidden');
        }
    }

    /**
     * Mostrar notificación toast
     */
    showToast(message, type = 'success') {
        const toast = document.createElement('div');
        toast.className = `toast ${type}`;
        toast.textContent = message;

        this.toastContainer.appendChild(toast);

        // Mostrar toast con animación
        setTimeout(() => toast.classList.add('show'), 100);

        // Ocultar y eliminar toast
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => {
                if (toast.parentNode) {
                    toast.parentNode.removeChild(toast);
                }
            }, 300);
        }, 3000);
    }

    /**
     * Escapar HTML para prevenir XSS
     */
    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
}

// Inicializar la aplicación cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', () => {
    window.taskManager = new TaskManager();
});

// Manejo de errores globales
window.addEventListener('error', (event) => {
    console.error('Error global:', event.error);
});

window.addEventListener('unhandledrejection', (event) => {
    console.error('Promise rechazada:', event.reason);
});