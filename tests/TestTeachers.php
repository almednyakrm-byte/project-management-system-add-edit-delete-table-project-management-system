<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\TeachersController;
use App\Repository\TeachersRepository;
use App\Entity\Teacher;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;

class TestTeachers extends TestCase
{
    private $teachersController;
    private $teachersRepository;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->teachersRepository = $this->createMock(TeachersRepository::class);
        $this->teachersController = new TeachersController($this->teachersRepository);
    }

    public function testGetTeachers()
    {
        $teachers = [
            new Teacher('John Doe', 'john@example.com'),
            new Teacher('Jane Doe', 'jane@example.com'),
        ];

        $this->teachersRepository->expects($this->once())
            ->method('findAll')
            ->willReturn($teachers);

        $response = $this->teachersController->getTeachers();

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals(json_encode($teachers), $response->getBody()->getContents());
    }

    public function testCreateTeacher()
    {
        $teacher = new Teacher('John Doe', 'john@example.com');
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO teachers (name, email) VALUES (:name, :email)')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->pdo->expects($this->once())
            ->method('execute')
            ->with(['name' => $teacher->getName(), 'email' => $teacher->getEmail()]);

        $response = $this->teachersController->createTeacher($teacher);

        $this->assertEquals(201, $response->getStatusCode());
    }

    public function testUpdateTeacher()
    {
        $teacher = new Teacher('John Doe', 'john@example.com');
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE teachers SET name = :name, email = :email WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->pdo->expects($this->once())
            ->method('execute')
            ->with(['name' => $teacher->getName(), 'email' => $teacher->getEmail(), 'id' => 1]);

        $response = $this->teachersController->updateTeacher(1, $teacher);

        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testDeleteTeacher()
    {
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM teachers WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->pdo->expects($this->once())
            ->method('execute')
            ->with(['id' => 1]);

        $response = $this->teachersController->deleteTeacher(1);

        $this->assertEquals(200, $response->getStatusCode());
    }
}



// TeachersController.php
namespace App\Controller;

use App\Repository\TeachersRepository;
use App\Entity\Teacher;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class TeachersController
{
    private $teachersRepository;

    public function __construct(TeachersRepository $teachersRepository)
    {
        $this->teachersRepository = $teachersRepository;
    }

    public function getTeachers(): Response
    {
        $teachers = $this->teachersRepository->findAll();
        return new JsonResponse($teachers);
    }

    public function createTeacher(Teacher $teacher): Response
    {
        $this->pdo->prepare('INSERT INTO teachers (name, email) VALUES (:name, :email)')->execute(['name' => $teacher->getName(), 'email' => $teacher->getEmail()]);
        return new JsonResponse(null, 201);
    }

    public function updateTeacher(int $id, Teacher $teacher): Response
    {
        $this->pdo->prepare('UPDATE teachers SET name = :name, email = :email WHERE id = :id')->execute(['name' => $teacher->getName(), 'email' => $teacher->getEmail(), 'id' => $id]);
        return new JsonResponse(null, 200);
    }

    public function deleteTeacher(int $id): Response
    {
        $this->pdo->prepare('DELETE FROM teachers WHERE id = :id')->execute(['id' => $id]);
        return new JsonResponse(null, 200);
    }
}