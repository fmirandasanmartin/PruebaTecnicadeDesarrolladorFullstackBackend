<?php

namespace Tests\Unit;

use App\Controllers\Tasks;
use App\Models\TaskModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\ControllerTestTrait;
use CodeIgniter\Test\DatabaseTestTrait;

class TasksControllerTest extends CIUnitTestCase
{
    use ControllerTestTrait;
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
     * Test 1: Verificar endpoint GET /tasks - obtener todas las tareas
     */
    public function testIndexEndpoint(): void
    {
        // Crear algunas tareas de prueba
        $testTasks = [
            ['title' => 'Tarea API 1', 'completed' => false],
            ['title' => 'Tarea API 2', 'completed' => true]
        ];

        foreach ($testTasks as $task) {
            $this->taskModel->createTask($task);
        }

        // Hacer petición al endpoint
        $result = $this->withURI('http://localhost/tasks')
                       ->controller(Tasks::class)
                       ->execute('index');

        // Verificar respuesta
        $this->assertTrue($result->isOK());
        
        $response = $result->getJSON(true);
        $this->assertEquals('success', $response['status']);
        $this->assertArrayHasKey('data', $response);
        $this->assertIsArray($response['data']);
        $this->assertGreaterThanOrEqual(2, count($response['data']));
    }

    /**
     * Test 2: Verificar endpoint POST /tasks - crear nueva tarea
     */
    public function testCreateEndpoint(): void
    {
        $taskData = [
            'title' => 'Nueva tarea desde API',
            'completed' => false
        ];

        // Simular petición POST
        $result = $this->withURI('http://localhost/tasks')
                       ->withBody(json_encode($taskData))
                       ->controller(Tasks::class)
                       ->execute('create');

        // Verificar respuesta
        $this->assertTrue($result->isOK());
        
        $response = $result->getJSON(true);
        $this->assertEquals('success', $response['status']);
        $this->assertArrayHasKey('data', $response);
        $this->assertEquals('Nueva tarea desde API', $response['data']['title']);
        $this->assertEquals(false, $response['data']['completed']);

        // Verificar que se creó en la base de datos
        $taskId = $response['data']['id'];
        $createdTask = $this->taskModel->getTaskById($taskId);
        $this->assertIsArray($createdTask);
        $this->assertEquals('Nueva tarea desde API', $createdTask['title']);
    }

    /**
     * Test 3: Verificar validación en endpoint POST /tasks
     */
    public function testCreateEndpointValidation(): void
    {
        // Test con título vacío
        $invalidData = ['title' => ''];

        $result = $this->withURI('http://localhost/tasks')
                       ->withBody(json_encode($invalidData))
                       ->controller(Tasks::class)
                       ->execute('create');

        // Verificar que devuelve error de validación
        $response = $result->getJSON(true);
        $this->assertArrayHasKey('message', $response);
        $this->assertStringContainsString('obligatorio', $response['message']);

        // Test sin datos
        $result = $this->withURI('http://localhost/tasks')
                       ->withBody('{}')
                       ->controller(Tasks::class)
                       ->execute('create');

        $response = $result->getJSON(true);
        $this->assertArrayHasKey('message', $response);
        $this->assertStringContainsString('obligatorio', $response['message']);
    }

    /**
     * Test 4: Verificar endpoint GET /tasks/{id} - obtener tarea específica
     */
    public function testShowEndpoint(): void
    {
        // Crear tarea de prueba
        $taskData = ['title' => 'Tarea específica', 'completed' => false];
        $taskId = $this->taskModel->createTask($taskData);

        // Hacer petición al endpoint
        $result = $this->withURI("http://localhost/tasks/{$taskId}")
                       ->controller(Tasks::class)
                       ->execute('show', $taskId);

        // Verificar respuesta
        $this->assertTrue($result->isOK());
        
        $response = $result->getJSON(true);
        $this->assertEquals('success', $response['status']);
        $this->assertArrayHasKey('data', $response);
        $this->assertEquals($taskId, $response['data']['id']);
        $this->assertEquals('Tarea específica', $response['data']['title']);
    }

    /**
     * Test 5: Verificar endpoint GET /tasks/{id} con ID inexistente
     */
    public function testShowEndpointNotFound(): void
    {
        $nonExistentId = 99999;

        $result = $this->withURI("http://localhost/tasks/{$nonExistentId}")
                       ->controller(Tasks::class)
                       ->execute('show', $nonExistentId);

        // Verificar que devuelve 404
        $response = $result->getJSON(true);
        $this->assertArrayHasKey('message', $response);
        $this->assertStringContainsString('no encontrada', $response['message']);
    }

    /**
     * Test 6: Verificar endpoint PUT /tasks/{id} - actualizar tarea
     */
    public function testUpdateEndpoint(): void
    {
        // Crear tarea de prueba
        $taskData = ['title' => 'Tarea original', 'completed' => false];
        $taskId = $this->taskModel->createTask($taskData);

        // Datos de actualización
        $updateData = [
            'title' => 'Tarea actualizada desde API',
            'completed' => true
        ];

        // Hacer petición PUT
        $result = $this->withURI("http://localhost/tasks/{$taskId}")
                       ->withBody(json_encode($updateData))
                       ->controller(Tasks::class)
                       ->execute('update', $taskId);

        // Verificar respuesta
        $this->assertTrue($result->isOK());
        
        $response = $result->getJSON(true);
        $this->assertEquals('success', $response['status']);
        $this->assertEquals('Tarea actualizada desde API', $response['data']['title']);
        $this->assertEquals(true, $response['data']['completed']);

        // Verificar en base de datos
        $updatedTask = $this->taskModel->getTaskById($taskId);
        $this->assertEquals('Tarea actualizada desde API', $updatedTask['title']);
        $this->assertEquals(true, $updatedTask['completed']);
    }

    /**
     * Test 7: Verificar endpoint DELETE /tasks/{id} - eliminar tarea
     */
    public function testDeleteEndpoint(): void
    {
        // Crear tarea de prueba
        $taskData = ['title' => 'Tarea para eliminar', 'completed' => false];
        $taskId = $this->taskModel->createTask($taskData);

        // Verificar que existe
        $existingTask = $this->taskModel->getTaskById($taskId);
        $this->assertIsArray($existingTask);

        // Hacer petición DELETE
        $result = $this->withURI("http://localhost/tasks/{$taskId}")
                       ->controller(Tasks::class)
                       ->execute('delete', $taskId);

        // Verificar respuesta
        $this->assertTrue($result->isOK());
        
        $response = $result->getJSON(true);
        $this->assertEquals('success', $response['status']);
        $this->assertStringContainsString('eliminada', $response['message']);

        // Verificar que ya no existe en base de datos
        $deletedTask = $this->taskModel->getTaskById($taskId);
        $this->assertNull($deletedTask);
    }

    /**
     * Test 8: Verificar endpoint PUT /tasks/{id}/toggle - cambiar estado completado
     */
    public function testToggleEndpoint(): void
    {
        // Crear tarea de prueba no completada
        $taskData = ['title' => 'Tarea para toggle', 'completed' => false];
        $taskId = $this->taskModel->createTask($taskData);

        // Hacer petición toggle
        $result = $this->withURI("http://localhost/tasks/{$taskId}/toggle")
                       ->controller(Tasks::class)
                       ->execute('toggle', $taskId);

        // Verificar respuesta
        $this->assertTrue($result->isOK());
        
        $response = $result->getJSON(true);
        $this->assertEquals('success', $response['status']);
        $this->assertEquals(true, $response['data']['completed']);

        // Verificar en base de datos
        $toggledTask = $this->taskModel->getTaskById($taskId);
        $this->assertEquals(true, $toggledTask['completed']);

        // Hacer toggle de vuelta
        $result = $this->withURI("http://localhost/tasks/{$taskId}/toggle")
                       ->controller(Tasks::class)
                       ->execute('toggle', $taskId);

        $response = $result->getJSON(true);
        $this->assertEquals(false, $response['data']['completed']);
    }

    /**
     * Test 9: Verificar manejo de errores con IDs inválidos
     */
    public function testInvalidIdHandling(): void
    {
        $invalidIds = ['abc', '0', '-1', ''];

        foreach ($invalidIds as $invalidId) {
            // Test show con ID inválido
            $result = $this->withURI("http://localhost/tasks/{$invalidId}")
                           ->controller(Tasks::class)
                           ->execute('show', $invalidId);

            $response = $result->getJSON(true);
            $this->assertArrayHasKey('message', $response);
            $this->assertStringContainsString('inválido', $response['message']);
        }
    }
}