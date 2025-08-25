<?php

namespace App\Controllers;

use App\Models\TaskModel;
use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;

class Tasks extends ResourceController
{
    use ResponseTrait;

    protected $modelName = 'App\Models\TaskModel';
    protected $format = 'json';

    /**
     * GET /tasks - Obtiene todas las tareas
     */
    public function index()
    {
        try {
            $model = new TaskModel();
            $tasks = $model->getAllTasks();

            return $this->respond([
                'status' => 'success',
                'data' => $tasks,
                'message' => 'Tareas obtenidas correctamente'
            ], 200);

        } catch (\Exception $e) {
            return $this->fail([
                'status' => 'error',
                'message' => 'Error al obtener las tareas: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * GET /tasks/{id} - Obtiene una tarea específica
     */
    public function show($id = null)
    {
        try {
            if (!$id || !is_numeric($id)) {
                return $this->failValidationError('ID de tarea inválido');
            }

            $model = new TaskModel();
            $task = $model->getTaskById($id);

            if (!$task) {
                return $this->failNotFound('Tarea no encontrada');
            }

            return $this->respond([
                'status' => 'success',
                'data' => $task,
                'message' => 'Tarea obtenida correctamente'
            ], 200);

        } catch (\Exception $e) {
            return $this->fail([
                'status' => 'error',
                'message' => 'Error al obtener la tarea: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * POST /tasks - Crea una nueva tarea
     */
    public function create()
    {
        try {
            $data = $this->request->getJSON(true) ?? $this->request->getPost();

            if (empty($data['title'])) {
                return $this->failValidationError('El título de la tarea es obligatorio');
            }

            $model = new TaskModel();
            $taskId = $model->createTask($data);

            if (!$taskId) {
                $errors = $model->errors();
                return $this->failValidationError('Error de validación', $errors);
            }

            $newTask = $model->getTaskById($taskId);

            return $this->respondCreated([
                'status' => 'success',
                'data' => $newTask,
                'message' => 'Tarea creada correctamente'
            ]);

        } catch (\Exception $e) {
            return $this->fail([
                'status' => 'error',
                'message' => 'Error al crear la tarea: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * PUT /tasks/{id} - Actualiza una tarea existente
     */
    public function update($id = null)
    {
        try {
            if (!$id || !is_numeric($id)) {
                return $this->failValidationError('ID de tarea inválido');
            }

            $model = new TaskModel();
            $existingTask = $model->getTaskById($id);

            if (!$existingTask) {
                return $this->failNotFound('Tarea no encontrada');
            }

            $data = $this->request->getJSON(true) ?? $this->request->getRawInput();

            if (empty($data)) {
                return $this->failValidationError('No se proporcionaron datos para actualizar');
            }

            $updated = $model->updateTask($id, $data);

            if (!$updated) {
                $errors = $model->errors();
                return $this->failValidationError('Error de validación', $errors);
            }

            $updatedTask = $model->getTaskById($id);

            return $this->respond([
                'status' => 'success',
                'data' => $updatedTask,
                'message' => 'Tarea actualizada correctamente'
            ], 200);

        } catch (\Exception $e) {
            return $this->fail([
                'status' => 'error',
                'message' => 'Error al actualizar la tarea: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * DELETE /tasks/{id} - Elimina una tarea
     */
    public function delete($id = null)
    {
        try {
            if (!$id || !is_numeric($id)) {
                return $this->failValidationError('ID de tarea inválido');
            }

            $model = new TaskModel();
            $existingTask = $model->getTaskById($id);

            if (!$existingTask) {
                return $this->failNotFound('Tarea no encontrada');
            }

            $deleted = $model->deleteTask($id);

            if (!$deleted) {
                return $this->fail('Error al eliminar la tarea', 500);
            }

            return $this->respond([
                'status' => 'success',
                'message' => 'Tarea eliminada correctamente'
            ], 200);

        } catch (\Exception $e) {
            return $this->fail([
                'status' => 'error',
                'message' => 'Error al eliminar la tarea: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * PUT /tasks/{id}/toggle - Cambia el estado de completado de una tarea
     */
    public function toggle($id = null)
    {
        try {
            if (!$id || !is_numeric($id)) {
                return $this->failValidationError('ID de tarea inválido');
            }

            $model = new TaskModel();
            $existingTask = $model->getTaskById($id);

            if (!$existingTask) {
                return $this->failNotFound('Tarea no encontrada');
            }

            $toggled = $model->toggleTaskCompletion($id);

            if (!$toggled) {
                return $this->fail('Error al cambiar el estado de la tarea', 500);
            }

            $updatedTask = $model->getTaskById($id);

            return $this->respond([
                'status' => 'success',
                'data' => $updatedTask,
                'message' => 'Estado de la tarea cambiado correctamente'
            ], 200);

        } catch (\Exception $e) {
            return $this->fail([
                'status' => 'error',
                'message' => 'Error al cambiar el estado de la tarea: ' . $e->getMessage()
            ], 500);
        }
    }
}