<?php

namespace App\Twig\Components;

use App\Enum\TaskCompletionStatus;
use App\Enum\TaskSortMode;
use App\Search\TaskSearchCriteria;
use App\Service\TaskService;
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
        $this->sortMode = $this->taskService->sortByCreatedAt($this->sortMode);
    }

    #[LiveAction]
    public function sortByDeadline(): void {
        $this->sortMode = $this->taskService->sortByDeadline($this->sortMode);
    }

    #[LiveAction]
    public function sortByPriority(): void {
        $this->sortMode = $this->taskService->sortByPriority($this->sortMode);
    }

    #[LiveAction]
    public function getOverdueTasks(): void {
        $this->isLate = $this->taskService->getOverdueTasks($this->isLate);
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
        $taskSearchCriteria = new TaskSearchCriteria(
            $this->keyWord,
            $this->sortMode,
            TaskCompletionStatus::NOT_COMPLETED,
            $this->isLate
        );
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

    public function countNumberOfTasks(string $taskCompletionStatus): int {
        return match ($taskCompletionStatus) {
            TaskCompletionStatus::ALL->value => $this->taskService->getNumberOfTasks(),
            TaskCompletionStatus::COMPLETED->value => $this->taskService->getNumberOfCompletedTasks(),
            TaskCompletionStatus::NOT_COMPLETED->value => $this->taskService->getNumberOfNotCompletedTasks(),
            default => throw new \InvalidArgumentException('Statut de tâche invalide.'),
        };
    }

    public function getNumberOfOverdueTasks (): int
    {
        return $this->taskService->getNumberOfOverdueTasks();
    }
}
