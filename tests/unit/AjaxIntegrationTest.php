<?php

namespace Tests\Unit;

use App\Controllers\Tasks;
use App\Models\TaskModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;
use CodeIgniter\Test\DatabaseTestTrait;

class AjaxIntegrationTest extends CIUnitTestCase
{
    use FeatureTestTrait;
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
     * Test 1: Verificar que las peticiones AJAX devuelven JSON válido
     */
    public function testAjaxRequestsReturnValidJson(): void
    {
        // Test GET /tasks
        $response = $this->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
                         ->get('/tasks');

        $response->assertOK();
        $response->assertHeader('Content-Type', 'application/json');
        
        $data = $response->getJSON(true);
        $this->assertIsArray($data);
        $this->assertArrayHasKey('status', $data);
        $this->assertArrayHasKey('data', $data);

        // Test POST /tasks con AJAX
        $taskData = ['title' => 'Tarea AJAX', 'completed' => false];
        $response = $this->withHeaders([
                            'X-Requested-With' => 'XMLHttpRequest',
                            'Content-Type' => 'application/json'
                        ])
                         ->withBody(json_encode($taskData))
                         ->post('/tasks');

        $response->assertStatus(201); // Created
        $data = $response->getJSON(true);
        $this->assertEquals('success', $data['status']);
        $this->assertEquals('Tarea AJAX', $data['data']['title']);
    }

    /**
     * Test 2: Verificar flujo completo CRUD via AJAX
     */
    public function testCompleteCrudFlowViaAjax(): void
    {
        // 1. Crear tarea via AJAX POST
        $createData = [
            'title' => 'Tarea CRUD completa',
            'completed' => false
        ];

        $createResponse = $this->withHeaders([
                                'X-Requested-With' => 'XMLHttpRequest',
                                'Content-Type' => 'application/json'
                            ])
                               ->withBody(json_encode($createData))
                               ->post('/tasks');

        $createResponse->assertStatus(201);
        $createData = $createResponse->getJSON(true);
        $taskId = $createData['data']['id'];

        // 2. Leer tarea creada via AJAX GET
        $readResponse = $this->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
                             ->get("/tasks/{$taskId}");

        $readResponse->assertOK();
        $readData = $readResponse->getJSON(true);
        $this->assertEquals('Tarea CRUD completa', $readData['data']['title']);
        $this->assertEquals(false, $readData['data']['completed']);

        // 3. Actualizar tarea via AJAX PUT
        $updateData = [
            'title' => 'Tarea CRUD actualizada',
            'completed' => true
        ];

        $updateResponse = $this->withHeaders([
                                'X-Requested-With' => 'XMLHttpRequest',
                                'Content-Type' => 'application/json'
                            ])
                               ->withBody(json_encode($updateData))
                               ->put("/tasks/{$taskId}");

        $updateResponse->assertOK();
        $updatedData = $updateResponse->getJSON(true);
        $this->assertEquals('Tarea CRUD actualizada', $updatedData['data']['title']);
        $this->assertEquals(true, $updatedData['data']['completed']);

        // 4. Toggle estado via AJAX PUT
        $toggleResponse = $this->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
                               ->put("/tasks/{$taskId}/toggle");

        $toggleResponse->assertOK();
        $toggleData = $toggleResponse->getJSON(true);
        $this->assertEquals(false, $toggleData['data']['completed']); // Cambió de true a false

        // 5. Eliminar tarea via AJAX DELETE
        $deleteResponse = $this->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
                               ->delete("/tasks/{$taskId}");

        $deleteResponse->assertOK();
        $deleteData = $deleteResponse->getJSON(true);
        $this->assertEquals('success', $deleteData['status']);

        // 6. Verificar que ya no existe
        $notFoundResponse = $this->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
                                 ->get("/tasks/{$taskId}");

        $notFoundData = $notFoundResponse->getJSON(true);
        $this->assertStringContainsString('no encontrada', $notFoundData['message']);
    }

    /**
     * Test 3: Verificar manejo de errores en peticiones AJAX
     */
    public function testAjaxErrorHandling(): void
    {
        // Test crear tarea sin título (error de validación)
        $invalidData = ['completed' => false];

        $response = $this->withHeaders([
                            'X-Requested-With' => 'XMLHttpRequest',
                            'Content-Type' => 'application/json'
                        ])
                         ->withBody(json_encode($invalidData))
                         ->post('/tasks');

        $data = $response->getJSON(true);
        $this->assertArrayHasKey('message', $data);
        $this->assertStringContainsString('obligatorio', $data['message']);

        // Test obtener tarea inexistente
        $response = $this->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
                         ->get('/tasks/99999');

        $data = $response->getJSON(true);
        $this->assertArrayHasKey('message', $data);
        $this->assertStringContainsString('no encontrada', $data['message']);

        // Test actualizar tarea inexistente
        $updateData = ['title' => 'Título actualizado'];
        $response = $this->withHeaders([
                            'X-Requested-With' => 'XMLHttpRequest',
                            'Content-Type' => 'application/json'
                        ])
                         ->withBody(json_encode($updateData))
                         ->put('/tasks/99999');

        $data = $response->getJSON(true);
        $this->assertArrayHasKey('message', $data);
        $this->assertStringContainsString('no encontrada', $data['message']);
    }

    /**
     * Test 4: Verificar headers CORS para peticiones AJAX
     */
    public function testCorsHeaders(): void
    {
        // Test OPTIONS request
        $response = $this->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
                         ->options('/tasks');

        // Verificar que se permiten los métodos necesarios
        $this->assertTrue(
            $response->hasHeader('Access-Control-Allow-Methods') ||
            $response->isOK()
        );

        // Test que las peticiones normales funcionan
        $response = $this->withHeaders([
                            'X-Requested-With' => 'XMLHttpRequest',
                            'Origin' => 'http://localhost'
                        ])
                         ->get('/tasks');

        $response->assertOK();
        $this->assertIsArray($response->getJSON(true));
    }

    /**
     * Test 5: Verificar consistencia de datos entre peticiones AJAX
     */
    public function testDataConsistencyAcrossAjaxRequests(): void
    {
        // Crear múltiples tareas
        $tasks = [
            ['title' => 'Tarea consistencia 1', 'completed' => false],
            ['title' => 'Tarea consistencia 2', 'completed' => true],
            ['title' => 'Tarea consistencia 3', 'completed' => false]
        ];

        $taskIds = [];
        foreach ($tasks as $taskData) {
            $response = $this->withHeaders([
                                'X-Requested-With' => 'XMLHttpRequest',
                                'Content-Type' => 'application/json'
                            ])
                             ->withBody(json_encode($taskData))
                             ->post('/tasks');

            $response->assertStatus(201);
            $data = $response->getJSON(true);
            $taskIds[] = $data['data']['id'];
        }

        // Obtener todas las tareas y verificar consistencia
        $allTasksResponse = $this->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
                                 ->get('/tasks');

        $allTasksResponse->assertOK();
        $allTasks = $allTasksResponse->getJSON(true);
        
        $this->assertIsArray($allTasks['data']);
        $this->assertGreaterThanOrEqual(3, count($allTasks['data']));

        // Verificar que todas las tareas creadas están presentes
        $retrievedIds = array_column($allTasks['data'], 'id');
        foreach ($taskIds as $taskId) {
            $this->assertContains($taskId, $retrievedIds);
        }

        // Obtener cada tarea individualmente y verificar consistencia
        foreach ($taskIds as $i => $taskId) {
            $taskResponse = $this->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
                                 ->get("/tasks/{$taskId}");

            $taskResponse->assertOK();
            $taskData = $taskResponse->getJSON(true);
            
            $this->assertEquals($tasks[$i]['title'], $taskData['data']['title']);
            $this->assertEquals($tasks[$i]['completed'], $taskData['data']['completed']);
        }
    }

    /**
     * Test 6: Verificar formato de respuesta JSON para frontend
     */
    public function testJsonResponseFormat(): void
    {
        // Crear tarea para probar formato
        $taskData = ['title' => 'Test formato JSON', 'completed' => false];
        
        $response = $this->withHeaders([
                            'X-Requested-With' => 'XMLHttpRequest',
                            'Content-Type' => 'application/json'
                        ])
                         ->withBody(json_encode($taskData))
                         ->post('/tasks');

        $response->assertStatus(201);
        $data = $response->getJSON(true);

        // Verificar estructura de respuesta esperada por el frontend
        $this->assertArrayHasKey('status', $data);
        $this->assertArrayHasKey('data', $data);
        $this->assertArrayHasKey('message', $data);
        
        $this->assertEquals('success', $data['status']);
        $this->assertIsArray($data['data']);
        $this->assertIsString($data['message']);

        // Verificar estructura del objeto tarea
        $taskObject = $data['data'];
        $this->assertArrayHasKey('id', $taskObject);
        $this->assertArrayHasKey('title', $taskObject);
        $this->assertArrayHasKey('completed', $taskObject);
        $this->assertArrayHasKey('created_at', $taskObject);
        
        $this->assertIsInt($taskObject['id']);
        $this->assertIsString($taskObject['title']);
        $this->assertIsBool($taskObject['completed']);
        $this->assertIsString($taskObject['created_at']);
    }
}