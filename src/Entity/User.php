<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: '`user`')]
#[UniqueEntity(fields: ['email'], message: 'Un compte existe déjà avec cet email')]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 180, unique: true)]
    private ?string $email = null;

    #[ORM\Column(type: 'json')]
    private array $roles = ['ROLE_USER'];

    #[ORM\Column(type: 'string')]
    private ?string $password = null;

    #[ORM\Column(type: 'string', nullable: true)]
    private ?string $profileImage = null; // Nouveau champ pour l'image de profil

    private ?string $plainPassword = null;

    // ========================
    // 🔔 Relations avec Notification
    // ========================

    #[ORM\OneToMany(mappedBy: 'user', targetEntity: Notification::class, orphanRemoval: true)]
    private Collection $notificationsRecues;

    #[ORM\OneToMany(mappedBy: 'auteur', targetEntity: Notification::class)]
    private Collection $notificationsCreees;

    public function __construct()
    {
        $this->notificationsRecues = new ArrayCollection();
        $this->notificationsCreees = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }

    public function getEmail(): ?string { return $this->email; }
    public function setEmail(string $email): static { $this->email = $email; return $this; }

    public function getUserIdentifier(): string { return (string) $this->email; }

    public function getRoles(): array { return $this->roles; }
    public function setRoles(array $roles): static { $this->roles = $roles; return $this; }

    public function addRole(string $role): static {
        if (!in_array($role, $this->roles, true)) {
            $this->roles[] = $role;
        }
        return $this;
    }

    public function removeRole(string $role): static {
        if (($key = array_search($role, $this->roles, true)) !== false) {
            unset($this->roles[$key]);
        }
        return $this;
    }

    public function getPassword(): string { return $this->password; }
    public function setPassword(string $password): static { $this->password = $password; return $this; }

    public function getPlainPassword(): ?string { return $this->plainPassword; }
    public function setPlainPassword(?string $plainPassword): static {
        $this->plainPassword = $plainPassword;
        return $this;
    }

    public function eraseCredentials(): void { $this->plainPassword = null; }

    public function isAdmin(): bool { return in_array('ROLE_ADMIN', $this->roles, true); }

    public function promoteToAdmin(): void { $this->addRole('ROLE_ADMIN'); }
    public function demoteFromAdmin(): void { $this->removeRole('ROLE_ADMIN'); }

    // Nouveau getter et setter pour l'image de profil
    public function getProfileImage(): ?string { return $this->profileImage; }
    public function setProfileImage(?string $profileImage): static {
        $this->profileImage = $profileImage;
        return $this;
    }

    // ========================
    // 🔔 Getters & setters pour les notifications
    // ========================
    
    /**
     * @return Collection<int, Notification>
     */
    public function getNotificationsRecues(): Collection
    {
        return $this->notificationsRecues;
    }

    public function addNotificationRecue(Notification $notification): static
    {
        if (!$this->notificationsRecues->contains($notification)) {
            $this->notificationsRecues[] = $notification;
            $notification->setUser($this);
        }
        return $this;
    }

    public function removeNotificationRecue(Notification $notification): static
    {
        if ($this->notificationsRecues->removeElement($notification)) {
            if ($notification->getUser() === $this) {
                $notification->setUser(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection<int, Notification>
     */
    public function getNotificationsCreees(): Collection
    {
        return $this->notificationsCreees;
    }

    public function addNotificationCreee(Notification $notification): static
    {
        if (!$this->notificationsCreees->contains($notification)) {
            $this->notificationsCreees[] = $notification;
            $notification->setAuteur($this);
        }
        return $this;
    }

    public function removeNotificationCreee(Notification $notification): static
    {
        if ($this->notificationsCreees->removeElement($notification)) {
            if ($notification->getAuteur() === $this) {
                $notification->setAuteur(null);
            }
        }
        return $this;
    }
}