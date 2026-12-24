<?php

namespace App\Repository;

use App\Entity\Task;
use App\Entity\User;
use App\Enum\TaskCompletionStatus;
use App\Enum\TaskPriority;
use App\Enum\TaskSortMode;
use App\Search\TaskSearchCriteria;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Task>
 */
class TaskRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Task::class);
    }

    /**
     * @return Task[] Returns an array of Task objects
     */
    public function findByCriteria(TaskSearchCriteria $taskSearchCriteria, User $currentUser): array
    {
        $keyword = $taskSearchCriteria->getKeyword();
        $completionStatus = $taskSearchCriteria->getCompletion();
        $sortMode = $taskSearchCriteria->getSortMode();
        $isLate = $taskSearchCriteria->isLate();

        $qb = $this->createQueryBuilder('t')
            ->andWhere('t.user = :user')
            ->setParameter('user', $currentUser);

        if ($keyword !== '') {
            $keyWordWithWildCards = '%' . $taskSearchCriteria->getKeyWord() . '%';
            $qb->andWhere('t.title LIKE :keyWord')
                ->setParameter('keyWord', $keyWordWithWildCards);
        }

        switch ($completionStatus) {
            case TaskCompletionStatus::ALL:
                break;

            case TaskCompletionStatus::COMPLETED:
                $qb->andWhere('t.completed = true');
                break;

            case TaskCompletionStatus::NOT_COMPLETED:
                $qb->andWhere('t.completed = false');
                break;
        }

        if ($isLate) {
            $today = new \DateTimeImmutable()->setTime(0,0,0);
            $qb->setParameter('today', $today)
                ->andWhere('t.deadline IS NOT NULL')
                ->andWhere('t.deadline < :today')
                ->andWhere('t.completed = false');
        }

        $this->applySorting($qb, $sortMode);

        return $qb->getQuery()->getResult();
    }

    private function applySorting(QueryBuilder $qb, TaskSortMode $sortMode): void
    {
        if (in_array($sortMode, [
            TaskSortMode::PRIORITY_ASC,
            TaskSortMode::PRIORITY_DESC,
        ], true)) {
            $qb->addSelect("
        CASE
            WHEN t.priority = :high THEN 1
            WHEN t.priority = :normal THEN 2
            WHEN t.priority = :low THEN 3
            ELSE 4
            END AS HIDDEN priorityOrder
            ")
                ->setParameter('high', TaskPriority::HIGH->value)
                ->setParameter('normal', TaskPriority::NORMAL->value)
                ->setParameter('low', TaskPriority::LOW->value)
                ->orderBy('priorityOrder', $sortMode->getDirection()
            );
        } else {
            $qb->orderBy('t.'.$sortMode->getField(), $sortMode->getDirection());
        }
    }

    public function findUserCompletedTasks(User $currentUser): array {
        return $this->createQueryBuilder('t')
            ->andWhere('t.user = :user')
            ->andWhere('t.completed = true')
            ->setParameter('user', $currentUser)
            ->getQuery()
            ->getResult()
            ;
    }

    /**
     * @param User $user
     * @param int $taskId
     * @return Task|null
     */
    public function findOneByUserAndId(User $user, int $taskId): Task|null
    {
        return $this->createQueryBuilder('t')
            ->andWhere('t.user = :user')
            ->andWhere('t.id = :id')
            ->setParameter('user', $user)
            ->setParameter('id', $taskId)
            ->getQuery()
            ->getOneOrNullResult()
            ;
    }

    public function countUserCompletedTasks(User $user): int
    {
        return $this->createQueryBuilder('t')
            ->select('COUNT(t.id)')
            ->andWhere('t.user = :user')
            ->andWhere('t.completed = :completed')
            ->setParameter('user', $user)
            ->setParameter('completed', true)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countUserNotCompletedTasks(User $user): int
    {
        return $this->createQueryBuilder('t')
            ->select('COUNT(t.id)')
            ->andWhere('t.user = :user')
            ->andWhere('t.completed = :completed')
            ->setParameter('user', $user)
            ->setParameter('completed', false)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countUserOverdueTasks(User $user): int
    {
        $today = new \DateTimeImmutable()->setTime(0,0,0);
        return $this->createQueryBuilder('t')
            ->select('COUNT(t.id)')
            ->andWhere('t.user = :user')
            ->andWhere('t.deadline < :today')
            ->andWhere('t.completed = :completed')
            ->setParameter('user', $user)
            ->setParameter('today', $today)
            ->setParameter('completed', false)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countUserTasks(User $user): int
    {
        return $this->createQueryBuilder('t')
            ->select('COUNT(t.id)')
            ->andWhere('t.user = :user')
            ->setParameter('user', $user)
            ->getQuery()
            ->getSingleScalarResult();
    }
}
