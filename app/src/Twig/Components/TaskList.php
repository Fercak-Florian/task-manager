<?php

namespace App\Twig\Components;

use App\Entity\User;
use App\Enum\TaskSortMode;
use App\Service\TaskService;
use App\Utils\TaskSearchCriteria;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveAction;
use Symfony\UX\LiveComponent\Attribute\LiveArg;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent]
final class TaskList extends AbstractController
{
    use DefaultActionTrait;

    #[LiveProp(writable: true, url: true)]
    public string $keyWord = '';

    #[LiveProp(writable: false, url: true)]
    public TaskSortMode $sortMode = TaskSortMode::CREATED_ASC;

    #[LiveProp(writable: true, url: true)]
    public bool $isLate = false;

    public function __construct(private TaskService $taskService)
    {
    }

    #[LiveAction]
    public function sortByCreatedAt(): void {
        if ($this->sortMode === TaskSortMode::CREATED_ASC) {
            $direction = 'desc';
        } else {
            $direction = 'asc';
        }
        $this->updateSortMode('created', $direction);
    }

    #[LiveAction]
    public function sortByDeadline(): void {
        if ($this->sortMode === TaskSortMode::DEADLINE_ASC) {
            $direction = 'desc';
        } else {
            $direction = 'asc';
        }
        $this->updateSortMode('deadline', $direction);
    }

    #[LiveAction]
    public function sortByPriority(): void {
        if ($this->sortMode === TaskSortMode::PRIORITY_ASC) {
            $direction = 'desc';
        } else {
            $direction = 'asc';
        }
        $this->updateSortMode('priority', $direction);
    }

    #[LiveAction]
    public function getOverdueTasks(): void {
        if ($this->isLate) {
            $this->isLate = false;
        } else {
            $this->isLate = true;
        }
    }

    private function updateSortMode(string $criteriaName, string $direction): void {
        match ($criteriaName.'_'.$direction) {
            'created_asc' => $this->sortMode = TaskSortMode::CREATED_ASC,
            'created_desc' => $this->sortMode = TaskSortMode::CREATED_DESC,
            'deadline_asc' => $this->sortMode = TaskSortMode::DEADLINE_ASC,
            'deadline_desc' => $this->sortMode = TaskSortMode::DEADLINE_DESC,
            'priority_asc' => $this->sortMode = TaskSortMode::PRIORITY_ASC,
            'priority_desc' => $this->sortMode = TaskSortMode::PRIORITY_DESC,
        };
    }

    #[LiveAction]
    public function resetFilters(): void
    {
        $this->keyWord = '';
        $this->sortMode = TaskSortMode::CREATED_ASC;
        $this->isLate = false;
    }

    public function getTasksByCriteria(): array
    {
        $taskSearchCriteria = new TaskSearchCriteria($this->keyWord, $this->sortMode, false, $this->isLate);
        return $this->taskService->getTasksByCriteria($taskSearchCriteria);
    }

    public function getCompletedTasks(): array
    {
        return $this->taskService->getCompletedTasks();
    }

    #[LiveAction]
    public function toggleCompletedStatus(#[LiveArg] int $id): void
    {
        $task = $this->taskService->toggleCompletedStatus($id);
        $this->addFlash('success', $task->isCompleted() ? 'Tâche complétée !' : 'Tâche rouverte.');
    }

    public function getNumberOfCompletedTasks(): int
    {
        return $this->taskService->getNumberOfCompletedTasks();
    }

    public function getNumberOfNotCompletedTasks(): int
    {
        return $this->taskService->getNumberOfNotCompletedTasks();
    }

    public function getNumberOfOverdueTasks (): int
    {
        return $this->taskService->getNumberOfOverdueTasks();
    }

    public function getNumberOfTasks(): int
    {
        return $this->taskService->getNumberOfTasks();
    }

    private function getAuthenticatedUser(): User {
        $currentUser = $this->security->getUser();
        if (!$currentUser instanceof User) {
//            throw new AccessDeniedException('Utilisateur non authentifié.');
            $this->addFlash('error', 'Veuillez-vous authentifier');
        }
        return $currentUser;
    }
}
