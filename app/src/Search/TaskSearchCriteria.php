<?php

namespace App\Search;

use App\Enum\TaskCompletionStatus;
use App\Enum\TaskSortMode;

readonly class TaskSearchCriteria
{
//    private string $keyWord;
//    private TaskSortMode $sortMode;
//    private bool $isCompleted = false;
//    private TaskCompletionStatus $taskCompletionStatus;
//    private bool $isLate;

    /**
     * @param string $keyWord
     * @param TaskSortMode $sortMode
     * @param TaskCompletionStatus $completionStatus
     * @param bool $isLate
     */
    public function __construct(
        private string $keyWord = '',
        private TaskSortMode $sortMode = TaskSortMode::CREATED_ASC,
        private TaskCompletionStatus $completionStatus = TaskCompletionStatus::ALL,
        private bool $isLate = false
    )
    {

        if (($completionStatus === TaskCompletionStatus::COMPLETED) && $isLate) {
            throw new \InvalidArgumentException('règle métier non prise en compte.');
        }
    }

    public function getCompletion(): TaskCompletionStatus
    {
        return $this->completionStatus;
    }

    public function getSortMode(): TaskSortMode
    {
        return $this->sortMode;
    }

    public function getKeyWord(): string
    {
        return $this->keyWord;
    }

    public function isLate(): bool
    {
        return $this->isLate;
    }
}
