<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\ProjectsController;
use App\Repository\ProjectsRepository;
use App\Entity\Project;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\DBAL\DriverManager;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class Testمشاريع extends TestCase
{
    private $controller;
    private $repository;
    private $entityManager;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = DriverManager::getConnection([
            'dbname' => 'test',
            'user' => 'root',
            'password' => 'root',
            'host' => 'localhost',
            'driver' => 'pdo_mysql',
        ]);

        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->repository = $this->createMock(ProjectsRepository::class);
        $this->controller = new ProjectsController($this->repository, $this->entityManager);
    }

    public function testGetProjects()
    {
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([new Project()]);

        $request = new Request();
        $response = $this->controller->getProjects($request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testCreateProject()
    {
        $project = new Project();
        $project->setName('Test Project');

        $this->repository->expects($this->once())
            ->method('save')
            ->with($project)
            ->willReturn($project);

        $request = new Request([], [], ['name' => 'Test Project']);
        $response = $this->controller->createProject($request);

        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testUpdateProject()
    {
        $project = new Project();
        $project->setId(1);
        $project->setName('Test Project');

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($project);

        $this->repository->expects($this->once())
            ->method('save')
            ->with($project)
            ->willReturn($project);

        $request = new Request([], [], ['id' => 1, 'name' => 'Updated Test Project']);
        $response = $this->controller->updateProject($request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testDeleteProject()
    {
        $project = new Project();
        $project->setId(1);

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($project);

        $this->repository->expects($this->once())
            ->method('remove')
            ->with($project);

        $request = new Request([], [], ['id' => 1]);
        $response = $this->controller->deleteProject($request);

        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}


This test file uses PHPUnit to test the CRUD API operations on the 'مشاريع' module. It uses mocked PDO statements to simulate database interactions. The tests cover the following scenarios:

- `testGetProjects`: Tests the GET request to retrieve all projects.
- `testCreateProject`: Tests the POST request to create a new project.
- `testUpdateProject`: Tests the PUT request to update an existing project.
- `testDeleteProject`: Tests the DELETE request to delete a project.

Each test method sets up the necessary mocks and calls the corresponding method on the `ProjectsController` instance. The test then asserts that the response status code and content type are as expected.