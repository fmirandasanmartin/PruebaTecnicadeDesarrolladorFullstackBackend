<?php

namespace Tests\Unit;

use App\Models\TaskModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

class TaskModelTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $migrate = true;
    protected $refresh = true;
    protected $seed = 'TaskSeeder';
    protected $basePath = 'app/Database/';
    protected $namespace = 'App';

    protected TaskModel $taskModel;

    protected function setUp(): void
    {
        parent::setUp();
        $this->taskModel = new TaskModel();
    }

    protected function tearDown(): void
    {
        parent::tearDown();
    }

    /**
     * Test 1: Verificar que se pueden obtener todas las tareas
     */
    public function testGetAllTasks(): void
    {
        // Insertar datos de prueba
        $testData = [
            ['title' => 'Tarea de prueba 1', 'completed' => false],
            ['title' => 'Tarea de prueba 2', 'completed' => true],
            ['title' => 'Tarea de prueba 3', 'completed' => false]
        ];

        foreach ($testData as $data) {
            $this->taskModel->insert($data);
        }

        // Obtener todas las tareas
        $tasks = $this->taskModel->getAllTasks();

        // Verificaciones
        $this->assertIsArray($tasks);
        $this->assertGreaterThanOrEqual(3, count($tasks));
        
        // Verificar que contiene las tareas insertadas
        $titles = array_column($tasks, 'title');
        $this->assertContains('Tarea de prueba 1', $titles);
        $this->assertContains('Tarea de prueba 2', $titles);
        $this->assertContains('Tarea de prueba 3', $titles);
    }

    /**
     * Test 2: Verificar la creación de nuevas tareas
     */
    public function testCreateTask(): void
    {
        $taskData = [
            'title' => 'Nueva tarea de prueba',
            'completed' => false
        ];

        // Crear tarea
        $taskId = $this->taskModel->createTask($taskData);

        // Verificar que se creó correctamente
        $this->assertIsInt($taskId);
        $this->assertGreaterThan(0, $taskId);

        // Verificar que la tarea existe en la base de datos
        $createdTask = $this->taskModel->getTaskById($taskId);
        $this->assertIsArray($createdTask);
        $this->assertEquals('Nueva tarea de prueba', $createdTask['title']);
        $this->assertEquals(false, $createdTask['completed']);
        $this->assertArrayHasKey('created_at', $createdTask);
    }

    /**
     * Test 3: Verificar la validación de datos al crear tareas
     */
    public function testCreateTaskValidation(): void
    {
        // Test con título vacío
        $invalidData = [
            'title' => '',
            'completed' => false
        ];

        $result = $this->taskModel->createTask($invalidData);
        $this->assertFalse($result);
        
        $errors = $this->taskModel->errors();
        $this->assertNotEmpty($errors);
        $this->assertArrayHasKey('title', $errors);

        // Test con título demasiado largo
        $longTitleData = [
            'title' => str_repeat('a', 256), // 256 caracteres, excede el límite de 255
            'completed' => false
        ];

        $result = $this->taskModel->createTask($longTitleData);
        $this->assertFalse($result);
        
        $errors = $this->taskModel->errors();
        $this->assertNotEmpty($errors);
        $this->assertArrayHasKey('title', $errors);

        // Test con datos válidos mínimos
        $validData = [
            'title' => 'T', // 1 caracter, mínimo válido
            'completed' => false
        ];

        $result = $this->taskModel->createTask($validData);
        $this->assertIsInt($result);
        $this->assertGreaterThan(0, $result);
    }

    /**
     * Test 4: Verificar la actualización de tareas
     */
    public function testUpdateTask(): void
    {
        // Crear tarea inicial
        $initialData = [
            'title' => 'Tarea inicial',
            'completed' => false
        ];
        $taskId = $this->taskModel->createTask($initialData);

        // Actualizar tarea
        $updateData = [
            'title' => 'Tarea actualizada',
            'completed' => true
        ];
        $result = $this->taskModel->updateTask($taskId, $updateData);

        // Verificar actualización
        $this->assertTrue($result);

        $updatedTask = $this->taskModel->getTaskById($taskId);
        $this->assertEquals('Tarea actualizada', $updatedTask['title']);
        $this->assertEquals(true, $updatedTask['completed']);
    }

    /**
     * Test 5: Verificar la eliminación de tareas
     */
    public function testDeleteTask(): void
    {
        // Crear tarea
        $taskData = [
            'title' => 'Tarea para eliminar',
            'completed' => false
        ];
        $taskId = $this->taskModel->createTask($taskData);

        // Verificar que existe
        $task = $this->taskModel->getTaskById($taskId);
        $this->assertIsArray($task);

        // Eliminar tarea
        $result = $this->taskModel->deleteTask($taskId);
        $this->assertTrue($result);

        // Verificar que ya no existe
        $deletedTask = $this->taskModel->getTaskById($taskId);
        $this->assertNull($deletedTask);
    }

    /**
     * Test 6: Verificar el toggle de completado de tareas
     */
    public function testToggleTaskCompletion(): void
    {
        // Crear tarea sin completar
        $taskData = [
            'title' => 'Tarea para toggle',
            'completed' => false
        ];
        $taskId = $this->taskModel->createTask($taskData);

        // Verificar estado inicial
        $task = $this->taskModel->getTaskById($taskId);
        $this->assertEquals(false, $task['completed']);

        // Toggle a completado
        $result = $this->taskModel->toggleTaskCompletion($taskId);
        $this->assertTrue($result);

        $task = $this->taskModel->getTaskById($taskId);
        $this->assertEquals(true, $task['completed']);

        // Toggle de vuelta a no completado
        $result = $this->taskModel->toggleTaskCompletion($taskId);
        $this->assertTrue($result);

        $task = $this->taskModel->getTaskById($taskId);
        $this->assertEquals(false, $task['completed']);
    }

    /**
     * Test 7: Verificar conteo de tareas completadas y pendientes
     */
    public function testTaskCounts(): void
    {
        // Limpiar tabla y agregar tareas de prueba
        $this->taskModel->truncate();

        $testTasks = [
            ['title' => 'Tarea completada 1', 'completed' => true],
            ['title' => 'Tarea completada 2', 'completed' => true],
            ['title' => 'Tarea pendiente 1', 'completed' => false],
            ['title' => 'Tarea pendiente 2', 'completed' => false],
            ['title' => 'Tarea pendiente 3', 'completed' => false]
        ];

        foreach ($testTasks as $task) {
            $this->taskModel->createTask($task);
        }

        // Verificar conteos
        $completedCount = $this->taskModel->getCompletedTasksCount();
        $pendingCount = $this->taskModel->getPendingTasksCount();

        $this->assertEquals(2, $completedCount);
        $this->assertEquals(3, $pendingCount);
    }
}