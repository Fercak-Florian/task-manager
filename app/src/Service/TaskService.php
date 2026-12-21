<?php

namespace App\Service;

use App\Entity\Task;
use App\Entity\User;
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
