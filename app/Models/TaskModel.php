<?php

namespace App\Models;

use CodeIgniter\Model;

class TaskModel extends Model
{
    protected $table = 'tasks';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['title', 'completed'];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    // Validation
    protected $validationRules = [
        'title' => 'required|min_length[1]|max_length[255]',
        'completed' => 'permit_empty|in_list[0,1]'
    ];

    protected $validationMessages = [
        'title' => [
            'required' => 'El título de la tarea es obligatorio',
            'min_length' => 'El título debe tener al menos 1 carácter',
            'max_length' => 'El título no puede exceder los 255 caracteres'
        ]
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert = [];
    protected $afterInsert = [];
    protected $beforeUpdate = [];
    protected $afterUpdate = [];
    protected $beforeFind = [];
    protected $afterFind = [];
    protected $beforeDelete = [];
    protected $afterDelete = [];

    /**
     * Get all tasks with proper formatting
     */
    public function getAllTasks(): array
    {
        $tasks = $this->findAll();
        
        // Convert completed field to proper boolean
        foreach ($tasks as &$task) {
            $task['completed'] = (bool) $task['completed'];
        }
        
        return $tasks;
    }

    /**
     * Get a single task by ID
     */
    public function getTaskById(int $id): ?array
    {
        $task = $this->find($id);
        
        if ($task) {
            $task['completed'] = (bool) $task['completed'];
        }
        
        return $task;
    }

    /**
     * Create a new task
     */
    public function createTask(array $data): int|bool
    {
        $taskData = [
            'title' => trim($data['title']),
            'completed' => $data['completed'] ?? false
        ];

        return $this->insert($taskData);
    }

    /**
     * Update an existing task
     */
    public function updateTask(int $id, array $data): bool
    {
        $updateData = [];
        
        if (isset($data['title'])) {
            $updateData['title'] = trim($data['title']);
        }
        
        if (isset($data['completed'])) {
            $updateData['completed'] = (bool) $data['completed'];
        }

        return $this->update($id, $updateData);
    }

    /**
     * Delete a task
     */
    public function deleteTask(int $id): bool
    {
        return $this->delete($id);
    }

    /**
     * Toggle task completion status
     */
    public function toggleTaskCompletion(int $id): bool
    {
        $task = $this->find($id);
        if (!$task) {
            return false;
        }

        // Convert string to boolean, then toggle
        $currentStatus = (bool) $task['completed'];
        $newStatus = !$currentStatus;

        return $this->update($id, ['completed' => $newStatus ? 1 : 0]);
    }

    /**
     * Get completed tasks count
     */
    public function getCompletedTasksCount(): int
    {
        return $this->where('completed', true)->countAllResults();
    }

    /**
     * Get pending tasks count
     */
    public function getPendingTasksCount(): int
    {
        return $this->where('completed', false)->countAllResults();
    }
}