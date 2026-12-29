<?php

namespace App\Entity;

use App\Enum\TaskPriority;
use App\Repository\TaskRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TaskRepository::class)]
class Task
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $title = null;

    #[ORM\ManyToOne(inversedBy: 'tasks')]
    private ?User $user = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $details = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTime $deadline = null;

    #[ORM\Column]
    private bool $completed = false;

    #[ORM\Column(length: 12, nullable: false)]
    private TaskPriority $priority = TaskPriority::LOW;

    /**
     * @param int|null $id
     * @param string|null $title
     * @param User|null $user
     * @param \DateTimeImmutable|null $createdAt
     * @param string|null $details
     * @param \DateTime|null $deadline
     * @param bool $completed
     * @param TaskPriority $priority
     */
    public function __construct(?int $id, ?string $title, ?User $user, ?\DateTimeImmutable $createdAt, ?string $details, ?\DateTime $deadline, bool $completed, TaskPriority $priority)
    {
        $this->id = $id;
        $this->title = $title;
        $this->user = $user;
        $this->createdAt = $createdAt;
        $this->details = $details;
        $this->deadline = $deadline;
        $this->completed = $completed;
        $this->priority = $priority;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;

        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getDetails(): ?string
    {
        return $this->details;
    }

    public function setDetails(?string $details): static
    {
        $this->details = $details;

        return $this;
    }

    public function getDeadline(): ?\DateTime
    {
        return $this->deadline;
    }

    public function setDeadline(?\DateTime $deadline): static
    {
        $this->deadline = $deadline;

        return $this;
    }

    public function isCompleted(): bool
    {
        return $this->completed;
    }

    public function setCompleted(bool $completed): static
    {
        $this->completed = $completed;

        return $this;
    }

    public function toggleStatus(): void {
        $this->completed = !$this->completed;
    }

    public function getPriority(): TaskPriority
    {
        return $this->priority;

    }

    public function setPriority(TaskPriority $priority): static
    {
        $this->priority = $priority;

        return $this;
    }

    public function getDaysLate(): int
    {
        if ($this->deadline === null) {
            return 0;
        }
        $roundedDeadline = $this->deadline->setTime(0,0,0);
        $now = new \DateTimeImmutable()->setTime(0, 0,0);
        if ($roundedDeadline < $now) {
            return $roundedDeadline->diff($now)->days;
        }
        return 0;
    }

    public function isLate(): bool
    {
        $dayLate = $this->getDaysLate();
        return (!$this->completed) && ($dayLate > 0);
    }
}
