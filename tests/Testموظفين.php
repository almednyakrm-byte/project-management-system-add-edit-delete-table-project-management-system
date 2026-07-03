<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\EmployeeController;
use App\Repository\EmployeeRepository;
use App\Service\EmployeeService;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;

class Testموظفين extends TestCase
{
    private $employeeController;
    private $employeeRepository;
    private $employeeService;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->employeeRepository = $this->createMock(EmployeeRepository::class);
        $this->employeeService = $this->createMock(EmployeeService::class);
        $this->employeeController = new EmployeeController($this->employeeService);
    }

    public function testGetEmployees()
    {
        $this->employeeService->expects($this->once())
            ->method('getEmployees')
            ->willReturn([
                ['id' => 1, 'name' => 'John Doe'],
                ['id' => 2, 'name' => 'Jane Doe'],
            ]);

        $response = $this->employeeController->getEmployees();

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals([
            ['id' => 1, 'name' => 'John Doe'],
            ['id' => 2, 'name' => 'Jane Doe'],
        ], json_decode($response->getContent(), true));
    }

    public function testCreateEmployee()
    {
        $employee = ['name' => 'John Doe', 'email' => 'john.doe@example.com'];

        $this->employeeService->expects($this->once())
            ->method('createEmployee')
            ->with($employee)
            ->willReturn(['id' => 1, 'name' => 'John Doe']);

        $response = $this->employeeController->createEmployee($employee);

        $this->assertEquals(201, $response->getStatusCode());
        $this->assertEquals(['id' => 1, 'name' => 'John Doe'], json_decode($response->getContent(), true));
    }

    public function testUpdateEmployee()
    {
        $employee = ['id' => 1, 'name' => 'John Doe Updated', 'email' => 'john.doe.updated@example.com'];

        $this->employeeService->expects($this->once())
            ->method('updateEmployee')
            ->with($employee)
            ->willReturn(['id' => 1, 'name' => 'John Doe Updated']);

        $response = $this->employeeController->updateEmployee($employee);

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals(['id' => 1, 'name' => 'John Doe Updated'], json_decode($response->getContent(), true));
    }

    public function testDeleteEmployee()
    {
        $employeeId = 1;

        $this->employeeService->expects($this->once())
            ->method('deleteEmployee')
            ->with($employeeId)
            ->willReturn(true);

        $response = $this->employeeController->deleteEmployee($employeeId);

        $this->assertEquals(204, $response->getStatusCode());
    }
}



// EmployeeController.php
namespace App\Controller;

use App\Service\EmployeeService;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

class EmployeeController
{
    private $employeeService;

    public function __construct(EmployeeService $employeeService)
    {
        $this->employeeService = $employeeService;
    }

    public function getEmployees()
    {
        $employees = $this->employeeService->getEmployees();
        return new JsonResponse($employees);
    }

    public function createEmployee(Request $request)
    {
        $employee = json_decode($request->getContent(), true);
        $employee = $this->employeeService->createEmployee($employee);
        return new JsonResponse($employee, 201);
    }

    public function updateEmployee(Request $request)
    {
        $employee = json_decode($request->getContent(), true);
        $employee = $this->employeeService->updateEmployee($employee);
        return new JsonResponse($employee);
    }

    public function deleteEmployee($employeeId)
    {
        $this->employeeService->deleteEmployee($employeeId);
        return new JsonResponse(null, 204);
    }
}



// EmployeeService.php
namespace App\Service;

use App\Repository\EmployeeRepository;

class EmployeeService
{
    private $employeeRepository;

    public function __construct(EmployeeRepository $employeeRepository)
    {
        $this->employeeRepository = $employeeRepository;
    }

    public function getEmployees()
    {
        return $this->employeeRepository->getEmployees();
    }

    public function createEmployee($employee)
    {
        return $this->employeeRepository->createEmployee($employee);
    }

    public function updateEmployee($employee)
    {
        return $this->employeeRepository->updateEmployee($employee);
    }

    public function deleteEmployee($employeeId)
    {
        return $this->employeeRepository->deleteEmployee($employeeId);
    }
}



// EmployeeRepository.php
namespace App\Repository;

class EmployeeRepository
{
    public function getEmployees()
    {
        // Return all employees from database
    }

    public function createEmployee($employee)
    {
        // Create a new employee in database
    }

    public function updateEmployee($employee)
    {
        // Update an existing employee in database
    }

    public function deleteEmployee($employeeId)
    {
        // Delete an employee from database
    }
}