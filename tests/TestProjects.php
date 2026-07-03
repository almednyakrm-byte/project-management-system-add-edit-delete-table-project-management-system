<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\ProjectsController;
use App\Repository\ProjectsRepository;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;

class TestProjects extends TestCase
{
    private $projectsController;
    private $projectsRepository;
    private $pdo;

    protected function setUp(): void
    {
        $this->projectsRepository = $this->createMock(ProjectsRepository::class);
        $this->pdo = $this->createMock(PDO::class);
        $this->projectsController = new ProjectsController($this->projectsRepository, $this->pdo);
    }

    public function testGetProjects(): void
    {
        $expectedResponse = ['projects' => []];
        $this->projectsRepository->expects($this->once())
            ->method('getAllProjects')
            ->willReturn($expectedResponse);

        $response = $this->projectsController->getProjects();
        $this->assertEquals($expectedResponse, $response);
    }

    public function testCreateProject(): void
    {
        $projectData = ['name' => 'Test Project', 'description' => 'Test Project Description'];
        $expectedResponse = ['message' => 'Project created successfully'];
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO projects (name, description) VALUES (:name, :description)');
        $this->pdo->expects($this->once())
            ->method('execute')
            ->with(['name' => $projectData['name'], 'description' => $projectData['description']]);

        $response = $this->projectsController->createProject($projectData);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testUpdateProject(): void
    {
        $projectData = ['id' => 1, 'name' => 'Updated Project', 'description' => 'Updated Project Description'];
        $expectedResponse = ['message' => 'Project updated successfully'];
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE projects SET name = :name, description = :description WHERE id = :id');
        $this->pdo->expects($this->once())
            ->method('execute')
            ->with(['name' => $projectData['name'], 'description' => $projectData['description'], 'id' => $projectData['id']]);

        $response = $this->projectsController->updateProject($projectData);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testDeleteProject(): void
    {
        $projectId = 1;
        $expectedResponse = ['message' => 'Project deleted successfully'];
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM projects WHERE id = :id');
        $this->pdo->expects($this->once())
            ->method('execute')
            ->with(['id' => $projectId]);

        $response = $this->projectsController->deleteProject($projectId);
        $this->assertEquals($expectedResponse, $response);
    }
}


This test file covers the CRUD API operations for the 'projects' module. It uses mocked PDO statements to simulate database interactions. The tests verify the expected responses for GET, POST, PUT, and DELETE requests. 

Please note that you need to replace `App\Controller\ProjectsController` and `App\Repository\ProjectsRepository` with the actual namespace of your controller and repository classes. 

Also, make sure to configure the PHPUnit test environment and run the tests using the PHPUnit command.