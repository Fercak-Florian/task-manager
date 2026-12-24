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

    #[LiveProp(writable: false, url: true)]
    public TaskCompletionStatus $taskCompletionStatus = TaskCompletionStatus::NOT_COMPLETED;

    #[LiveProp(writable: true, url: true)]
    public bool $isOverdue = false;

    public function __construct(private TaskService $taskService)
    {
    }

    #[LiveAction]
    public function getAllTasks(): void {
        $this->taskCompletionStatus = TaskCompletionStatus::ALL;
        $this->isOverdue = false;
        /*Amelioration ?*/
    }

    // RENVOIE LES TACHES COMPLETES POUR AFFICHAGE DESKTOP
    public function getCompletedTasks(): array
    {
//        $this->taskCompletionStatus = TaskCompletionStatus::COMPLETED;
        return $this->taskService->getCompletedTasks();
    }

    #[LiveAction]
    public function getNotCompletedTasks(): void
    {
//        return $this->taskService->getCompletedTasks();
        $this->taskCompletionStatus = TaskCompletionStatus::NOT_COMPLETED;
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
        $this->isOverdue = $this->taskService->getOverdueTasks($this->isOverdue);
    }

    #[LiveAction]
    public function resetFilters(): void
    {
        $this->keyWord = '';
        $this->sortMode = TaskSortMode::CREATED_ASC;
        $this->isOverdue = false;
    }

    public function getTasksByCriteria(): array
    {
        $taskSearchCriteria = new TaskSearchCriteria(
            $this->keyWord,
            $this->sortMode,
            $this->taskCompletionStatus,
            $this->isOverdue
        );
        return $this->taskService->getTasksByCriteria($taskSearchCriteria);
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
