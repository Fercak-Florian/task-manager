<?php

namespace App\Service;

use App\Entity\Task;
use App\Entity\User;
use App\Enum\TaskSortMode;
use App\Repository\TaskRepository;
use App\Utils\TaskSearchCriteria;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use function PHPUnit\Framework\throwException;

class TaskService
{
    public function __construct(private TaskRepository $taskRepository,
                                private Security $security,
                                private EntityManagerInterface $entityManager )
    {
    }

    public function getTasksByCriteria(TaskSearchCriteria $taskSearchCriteria): array {
        $currentUser = $this->getAuthenticatedUser();
        return $this->taskRepository->findByCriteria($taskSearchCriteria, $currentUser);
    }

    public function sortByCreatedAt(TaskSortMode $sortMode): TaskSortMode {
        if ($sortMode === TaskSortMode::CREATED_ASC) {
            $direction = 'desc';
        } else {
            $direction = 'asc';
        }
        return $this->updateSortMode('created', $direction);
    }

    public function sortByDeadline(TaskSortMode $sortMode): TaskSortMode {
        if ($sortMode === TaskSortMode::DEADLINE_ASC) {
            $direction = 'desc';
        } else {
            $direction = 'asc';
        }
        return $this->updateSortMode('deadline', $direction);
    }

    public function sortByPriority(TaskSortMode $sortMode): TaskSortMode {
        if ($sortMode === TaskSortMode::PRIORITY_ASC) {
            $direction = 'desc';
        } else {
            $direction = 'asc';
        }
        return $this->updateSortMode('priority', $direction);
    }

    public function getOverdueTasks(bool $isLate): bool {
        if ($isLate) {
            $isLate = false;
        } else {
            $isLate = true;
        }
        return $isLate;
    }

    private function updateSortMode(string $criteriaName, string $direction): TaskSortMode {
        return match ($criteriaName.'_'.$direction) {
            'created_asc' => TaskSortMode::CREATED_ASC,
            'created_desc' => TaskSortMode::CREATED_DESC,
            'deadline_asc' => TaskSortMode::DEADLINE_ASC,
            'deadline_desc' => TaskSortMode::DEADLINE_DESC,
            'priority_asc' => TaskSortMode::PRIORITY_ASC,
            'priority_desc' => TaskSortMode::PRIORITY_DESC,
        };
    }

    public function getCompletedTasks(): array
    {
        $currentUser = $this->getAuthenticatedUser();
        return $this->taskRepository->findUserCompletedTasks($currentUser);
    }

    public function toggleCompletedStatus(int $taskId): Task {
        $currentUser = $this->getAuthenticatedUser();
        $task = $this->taskRepository->findOneByUserAndId($currentUser, $taskId);
        if($task === null) {
//            throwException();
        }
        $task->toggleStatus();
        $this->entityManager->flush();
        return $task;
    }

    public function getNumberOfCompletedTasks(): int
    {
        $currentUser = $this->getAuthenticatedUser();
        return $this->taskRepository->countUserCompletedTasks($currentUser);
    }

    public function getNumberOfNotCompletedTasks(): int
    {
        $currentUser = $this->getAuthenticatedUser();
        return $this->taskRepository->countUserNotCompletedTasks($currentUser);
    }

    public function getNumberOfOverdueTasks (): int
    {
        $currentUser = $this->getAuthenticatedUser();
        return $this->taskRepository->countUserOverdueTasks($currentUser);
    }

    public function getNumberOfTasks(): int
    {
        $currentUser = $this->getAuthenticatedUser();
        return $this->taskRepository->countUserTasks($currentUser);
    }

    private function getAuthenticatedUser(): User {
        $currentUser = $this->security->getUser();
        if (!$currentUser instanceof User) {
            throw new AccessDeniedException('Utilisateur non authentifié.');
        }
        return $currentUser;
    }
}
