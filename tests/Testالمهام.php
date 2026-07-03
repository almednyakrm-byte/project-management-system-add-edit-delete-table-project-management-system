<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use App\Controller\TasksController;
use App\Repository\TasksRepository;
use App\Entity\Task;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\RouterInterface;

class TestTasksController extends TestCase
{
    private $tasksController;
    private $tasksRepository;
    private $entityManager;
    private $router;

    protected function setUp(): void
    {
        $this->tasksRepository = $this->createMock(TasksRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->router = $this->createMock(RouterInterface::class);

        $this->tasksController = new TasksController($this->tasksRepository, $this->entityManager, $this->router);
    }

    public function testGetTasks(): void
    {
        $tasks = [
            new Task('Task 1'),
            new Task('Task 2'),
        ];

        $this->tasksRepository->expects($this->once())
            ->method('findAll')
            ->willReturn($tasks);

        $response = $this->tasksController->getTasks();

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($tasks), $response->getContent());
    }

    public function testGetTask(): void
    {
        $task = new Task('Task 1');

        $this->tasksRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($task);

        $response = $this->tasksController->getTask(1);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($task), $response->getContent());
    }

    public function testGetTaskNotFound(): void
    {
        $this->expectException(NotFoundHttpException::class);

        $this->tasksRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->tasksController->getTask(1);
    }

    public function testCreateTask(): void
    {
        $task = new Task('Task 1');

        $this->tasksRepository->expects($this->once())
            ->method('save')
            ->with($task);

        $request = new Request([], [], ['task' => 'Task 1']);
        $response = $this->tasksController->createTask($request);

        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testUpdateTask(): void
    {
        $task = new Task('Task 1');

        $this->tasksRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($task);

        $this->tasksRepository->expects($this->once())
            ->method('save')
            ->with($task);

        $request = new Request([], [], ['task' => 'Task 2']);
        $response = $this->tasksController->updateTask(1, $request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testUpdateTaskNotFound(): void
    {
        $this->expectException(NotFoundHttpException::class);

        $this->tasksRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $request = new Request([], [], ['task' => 'Task 2']);
        $this->tasksController->updateTask(1, $request);
    }

    public function testDeleteTask(): void
    {
        $task = new Task('Task 1');

        $this->tasksRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($task);

        $this->tasksRepository->expects($this->once())
            ->method('remove')
            ->with($task);

        $response = $this->tasksController->deleteTask(1);

        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }

    public function testDeleteTaskNotFound(): void
    {
        $this->expectException(NotFoundHttpException::class);

        $this->tasksRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->tasksController->deleteTask(1);
    }
}


This test file covers the following scenarios:

1.  **GET /tasks**: Tests that the `getTasks` method returns a list of tasks.
2.  **GET /tasks/{id}**: Tests that the `getTask` method returns a single task by ID. It also tests that a `NotFoundHttpException` is thrown when the task is not found.
3.  **POST /tasks**: Tests that the `createTask` method creates a new task.
4.  **PUT /tasks/{id}**: Tests that the `updateTask` method updates an existing task. It also tests that a `NotFoundHttpException` is thrown when the task is not found.
5.  **DELETE /tasks/{id}**: Tests that the `deleteTask` method deletes a task. It also tests that a `NotFoundHttpException` is thrown when the task is not found.

Note that this test file assumes that the `TasksController` class has the following methods:

*   `getTasks`: Returns a list of tasks.
*   `getTask`: Returns a single task by ID.
*   `createTask`: Creates a new task.
*   `updateTask`: Updates an existing task.
*   `deleteTask`: Deletes a task.

Also, it assumes that the `TasksRepository` class has the following methods:

*   `findAll`: Returns a list of tasks.
*   `find`: Returns a single task by ID.
*   `save`: Saves a task.
*   `remove`: Removes a task.