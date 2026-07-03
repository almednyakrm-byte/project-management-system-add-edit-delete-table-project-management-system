<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\StudentsController;
use App\Repository\StudentsRepository;
use App\Entity\Student;
use Mockery;
use Mockery\LegacyMockInterface;
use Mockery\MockInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class TestStudents extends TestCase
{
    private $studentsController;
    private $studentsRepository;

    protected function setUp(): void
    {
        $this->studentsRepository = Mockery::mock(StudentsRepository::class);
        $this->studentsController = new StudentsController($this->studentsRepository);
    }

    public function testGetAllStudents()
    {
        $expectedStudents = [
            new Student('John Doe', 20),
            new Student('Jane Doe', 22),
        ];

        $this->studentsRepository
            ->shouldReceive('findAll')
            ->andReturn($expectedStudents);

        $response = $this->studentsController->getAllStudents();

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($expectedStudents), $response->getContent());
    }

    public function testGetStudentById()
    {
        $studentId = 1;
        $expectedStudent = new Student('John Doe', 20);

        $this->studentsRepository
            ->shouldReceive('find')
            ->with($studentId)
            ->andReturn($expectedStudent);

        $response = $this->studentsController->getStudentById($studentId);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($expectedStudent), $response->getContent());
    }

    public function testCreateStudent()
    {
        $studentData = [
            'name' => 'John Doe',
            'age' => 20,
        ];

        $expectedStudent = new Student($studentData['name'], $studentData['age']);

        $this->studentsRepository
            ->shouldReceive('save')
            ->with($expectedStudent)
            ->andReturn($expectedStudent);

        $response = $this->studentsController->createStudent($studentData);

        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals(json_encode($expectedStudent), $response->getContent());
    }

    public function testUpdateStudent()
    {
        $studentId = 1;
        $studentData = [
            'name' => 'Jane Doe',
            'age' => 22,
        ];

        $expectedStudent = new Student($studentData['name'], $studentData['age']);

        $this->studentsRepository
            ->shouldReceive('find')
            ->with($studentId)
            ->andReturn($expectedStudent);

        $this->studentsRepository
            ->shouldReceive('save')
            ->with($expectedStudent)
            ->andReturn($expectedStudent);

        $response = $this->studentsController->updateStudent($studentId, $studentData);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($expectedStudent), $response->getContent());
    }

    public function testDeleteStudent()
    {
        $studentId = 1;

        $this->studentsRepository
            ->shouldReceive('find')
            ->with($studentId)
            ->andReturn(new Student('John Doe', 20));

        $this->studentsRepository
            ->shouldReceive('remove')
            ->with(new Student('John Doe', 20));

        $response = $this->studentsController->deleteStudent($studentId);

        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}



// App\Controller\StudentsController.php

namespace App\Controller;

use App\Repository\StudentsRepository;
use App\Entity\Student;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class StudentsController
{
    private $studentsRepository;

    public function __construct(StudentsRepository $studentsRepository)
    {
        $this->studentsRepository = $studentsRepository;
    }

    public function getAllStudents(): Response
    {
        $students = $this->studentsRepository->findAll();
        return new Response(json_encode($students));
    }

    public function getStudentById(int $studentId): Response
    {
        $student = $this->studentsRepository->find($studentId);
        return new Response(json_encode($student));
    }

    public function createStudent(array $studentData): Response
    {
        $student = new Student($studentData['name'], $studentData['age']);
        $this->studentsRepository->save($student);
        return new Response(json_encode($student), Response::HTTP_CREATED);
    }

    public function updateStudent(int $studentId, array $studentData): Response
    {
        $student = $this->studentsRepository->find($studentId);
        $student->setName($studentData['name']);
        $student->setAge($studentData['age']);
        $this->studentsRepository->save($student);
        return new Response(json_encode($student));
    }

    public function deleteStudent(int $studentId): Response
    {
        $student = $this->studentsRepository->find($studentId);
        $this->studentsRepository->remove($student);
        return new Response('', Response::HTTP_NO_CONTENT);
    }
}