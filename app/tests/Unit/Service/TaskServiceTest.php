<?php
namespace App\Tests\Unit\Service;

use App\Entity\Task;
use App\Entity\User;
use App\Enum\TaskPriority;
use App\Enum\TaskSortMode;
use App\Repository\TaskRepository;
use App\Search\TaskSearchCriteria;
use App\Service\TaskService;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\MockObject\Stub;
use PHPUnit\Framework\TestCase;
use Symfony\Bundle\SecurityBundle\Security;

class TaskServiceTest extends TestCase
{
    private TaskService $taskService;
    private Security $securityStub;
    private EntityManagerInterface&Stub $entityManagerStub;
    private User $user;
    private Task $task;

    protected function setUp(): void
    {
        $this->user = new User();
        $this->task = new Task(
            0,
            'title',
            $this->user,
            new \DateTimeImmutable(),
            'details',
            new \DateTime(),
            false,
            TaskPriority::LOW,
        );

        $this->securityStub = $this->createStub(Security::class);
        $taskRepositoryStub = $this->createStub(TaskRepository::class);
        $this->entityManagerStub = $this->createStub(EntityManagerInterface::class);

        $this->securityStub
            ->method('getUser')
            ->willReturn($this->user);

        $this->taskService = new TaskService(
            $taskRepositoryStub,
            $this->securityStub,
            $this->entityManagerStub
        );
    }
    public function testGetTasksByCriteria(): void {
        // 1. ARRANGE
        $tasks = [$this->task];
        $tasksSearchCriteria = new TaskSearchCriteria();
        $taskRepositoryMockObject = $this->createMock(TaskRepository::class);
        $taskRepositoryMockObject
            ->expects($this->once())
            ->method('findByCriteria')
            ->with($tasksSearchCriteria, $this->user)
            ->willReturn($tasks);

        $taskService = new TaskService(
            $taskRepositoryMockObject,
            $this->securityStub,
            $this->entityManagerStub
        );
        // 2. ACT
        $result = $taskService->getTasksByCriteria($tasksSearchCriteria);
        // 3. ASSERT
        $this->assertEquals($tasks, $result);
    }

    public function testSortByCreatedAtWithCreatedAsc(): void {
        // 1. ARRANGE
        $sortMode = TaskSortMode::CREATED_ASC;
        // 2. ACT
        $result = $this->taskService->sortByCreatedAt($sortMode);
        // 3. ASSERT
        $this->assertEquals(TaskSortMode::CREATED_DESC, $result);
    }

    public function testSortByCreatedAtWithCreatedDesc(): void {
        // 1. ARRANGE
        $sortMode = TaskSortMode::CREATED_DESC;
        // 2. ACT
        $result = $this->taskService->sortByCreatedAt($sortMode);
        // 3. ASSERT
        $this->assertEquals(TaskSortMode::CREATED_ASC, $result);
    }

    public function testSortByDeadlineWithDeadlineAsc(): void {
        // 1. ARRANGE
        $sortMode = TaskSortMode::DEADLINE_ASC;
        // 2. ACT
        $result = $this->taskService->sortByDeadline($sortMode);
        // 3. ASSERT
        $this->assertEquals(TaskSortMode::DEADLINE_DESC, $result);
    }

    public function testSortByDeadlineWithDeadlineDesc(): void {
        // 1. ARRANGE
        $sortMode = TaskSortMode::DEADLINE_DESC;
        // 2. ACT
        $result = $this->taskService->sortByDeadline($sortMode);
        // 3. ASSERT
        $this->assertEquals(TaskSortMode::DEADLINE_ASC, $result);
    }

    public function testSortByPriorityWithPriorityAsc(): void {
        // 1. ARRANGE
        $sortMode = TaskSortMode::PRIORITY_ASC;
        // 2. ACT
        $result = $this->taskService->sortByPriority($sortMode);
        // 3. ASSERT
        $this->assertEquals(TaskSortMode::PRIORITY_DESC, $result);
    }

    public function testSortByPriorityWithPriorityDesc(): void {
        // 1. ARRANGE
        $sortMode = TaskSortMode::PRIORITY_DESC;
        // 2. ACT
        $result = $this->taskService->sortByPriority($sortMode);
        // 3. ASSERT
        $this->assertEquals(TaskSortMode::PRIORITY_ASC, $result);
    }

    public function testGetCompletedTasks(): void {
        // 1. ARRANGE
        $tasks = [$this->task];
        $taskRepositoryMockObject = $this->createMock(TaskRepository::class);
        $taskRepositoryMockObject
            ->expects($this->once())
            ->method('findUserCompletedTasks')
            ->with($this->user)
            ->willReturn($tasks);

        $taskService = new TaskService(
            $taskRepositoryMockObject,
            $this->securityStub,
            $this->entityManagerStub
        );
        // 2. ACT
        $result = $taskService->getCompletedTasks();
        // 3. ASSERT
        $this->assertEquals($tasks, $result);
    }

    public function testToggleCompletedStatusWithFalse(): void {
        // 1. ARRANGE
        $entityManagerMockObject = $this->createMock(EntityManagerInterface::class);
        $taskRepositoryMockObject = $this->createMock(TaskRepository::class);
        $taskRepositoryMockObject
            ->expects($this->once())
            ->method('findOneByUserAndId')
            ->willReturn($this->task);

        $entityManagerMockObject
            ->expects($this->once())
            ->method('flush');

        $taskService = new TaskService(
            $taskRepositoryMockObject,
            $this->securityStub,
            $entityManagerMockObject
        );
        // 2. ACT
        $result = $taskService->toggleCompletedStatus($this->task->getId());
        $expected = true;
        // 3. ASSERT
        $this->assertEquals($expected, $result->isCompleted());
    }

    public function testGetNumberOfCompletedTasks(): void {
        // 1. ARRANGE
        $taskRepositoryMockObject = $this->createMock(TaskRepository::class);
        $taskRepositoryMockObject
            ->expects($this->once())
            ->method('countUserCompletedTasks')
            ->willReturn(1);

        $taskService = new TaskService(
            $taskRepositoryMockObject,
            $this->securityStub,
            $this->entityManagerStub
        );
        // 2. ACT
        $result = $taskService->getNumberOfCompletedTasks();
        // 3. ASSERT
        $this->assertEquals(1, $result);
    }

    public function testGetNumberOfNotCompletedTasks(): void {
        // 1. ARRANGE
        $taskRepositoryMockObject = $this->createMock(TaskRepository::class);
        $taskRepositoryMockObject
            ->expects($this->once())
            ->method('countUserNotCompletedTasks')
            ->willReturn(1);

        $taskService = new TaskService(
            $taskRepositoryMockObject,
            $this->securityStub,
            $this->entityManagerStub
        );
        // 2. ACT
        $result = $taskService->getNumberOfNotCompletedTasks();
        // 3. ASSERT
        $this->assertEquals(1, $result);
    }

    public function testGetNumberOfOverdueTasks(): void {
        // 1. ARRANGE
        $taskRepositoryMockObject = $this->createMock(TaskRepository::class);
        $taskRepositoryMockObject
            ->expects($this->once())
            ->method('countUserOverdueTasks')
            ->willReturn(1);

        $taskService = new TaskService(
            $taskRepositoryMockObject,
            $this->securityStub,
            $this->entityManagerStub
        );
        // 2. ACT
        $result = $taskService->getNumberOfOverdueTasks();
        // 3. ASSERT
        $this->assertEquals(1, $result);
    }

    public function testGetNumberOfTasks(): void {
        // 1. ARRANGE
        $taskRepositoryMockObject = $this->createMock(TaskRepository::class);
        $taskRepositoryMockObject
            ->expects($this->once())
            ->method('countUserTasks')
            ->willReturn(1);

        $taskService = new TaskService(
            $taskRepositoryMockObject,
            $this->securityStub,
            $this->entityManagerStub
        );
        // 2. ACT
        $result = $taskService->getNumberOfTasks();
        // 3. ASSERT
        $this->assertEquals(1, $result);
    }
}
