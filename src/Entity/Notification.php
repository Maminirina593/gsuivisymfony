<?php

namespace App\Entity;

use App\Repository\NotificationRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: NotificationRepository::class)]
class Notification
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 255)]
    private ?string $message = null;

    #[ORM\Column(type: 'datetime_immutable')]
    private ?\DateTimeImmutable $date = null;

    #[ORM\Column(type: 'boolean')]
    private bool $isRead = false;

    // 👤 Le destinataire de la notification (ex : un admin)
    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'notifications')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    // ✍️ L’utilisateur qui a effectué l’action (facultatif, mais utile pour l’historique)
    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?User $auteur = null;

    // =====================
    // GETTERS ET SETTERS
    // =====================
    public function getId(): ?int { return $this->id; }

    public function getMessage(): ?string { return $this->message; }
    public function setMessage(string $message): self {
        $this->message = $message;
        return $this;
    }

    public function getDate(): ?\DateTimeImmutable { return $this->date; }
    public function setDate(\DateTimeImmutable $date): self {
        $this->date = $date;
        return $this;
    }

    public function isRead(): bool { return $this->isRead; }
    public function setIsRead(bool $isRead): self {
        $this->isRead = $isRead;
        return $this;
    }

    public function getUser(): ?User { return $this->user; }
    public function setUser(?User $user): self {
        $this->user = $user;
        return $this;
    }

    public function getAuteur(): ?User { return $this->auteur; }
    public function setAuteur(?User $auteur): self {
        $this->auteur = $auteur;
        return $this;
    }
}
