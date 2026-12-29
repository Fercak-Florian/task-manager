<?php
namespace App\Tests\Unit\Entity;

use App\Entity\Task;
use App\Entity\User;
use App\Enum\TaskPriority;
use PHPUnit\Framework\TestCase;

class TaskTest extends TestCase
{
    public function testToggleStatusFromFalseToTrue(): void {

        // 1. ARRANGE
        $id = 0;
        $title = 'title';
        $user = new User();
        $createdAt = new \DateTimeImmutable();
        $details = 'details';
        $deadline = new \DateTime()->setDate(2000, 01, 01);
        $completed = false;
        $priority = TaskPriority::LOW;

        $task = new Task($id, $title, $user, $createdAt, $details, $deadline, $completed, $priority);

        // 2. ACT
        $task->toggleStatus();
        $result = $task->isCompleted();

            // 3. ASSERT
        $this->assertTrue($result);
    }

    public function testToggleStatusFromTrueToFalse(): void {

        // 1. ARRANGE
        $id = 0;
        $title = 'title';
        $user = new User();
        $createdAt = new \DateTimeImmutable();
        $details = 'details';
        $deadline = new \DateTime()->setDate(2000, 01, 01);
        $completed = true;
        $priority = TaskPriority::LOW;

        $task = new Task($id, $title, $user, $createdAt, $details, $deadline, $completed, $priority);

        // 2. ACT
        $task->toggleStatus();
        $result = $task->isCompleted();

        // 3. ASSERT
        $this->assertFalse($result);
    }
}
