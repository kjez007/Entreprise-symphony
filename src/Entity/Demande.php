<?php

namespace App\Entity;

use App\Repository\DemandeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DemandeRepository::class)]
class Demande
{
    public const TYPE_CONGE = 'conge';
    public const TYPE_PERMISSION_ABSENCE = 'permission_absence';
    public const TYPE_AUGMENTATION = 'augmentation';
    public const TYPE_FIN_TACHE = 'fin_tache';

    public const STATUT_EN_ATTENTE = 'en_attente';
    public const STATUT_APPROUVE = 'approuve';
    public const STATUT_REJETE = 'rejete';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'demandes')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Employee $employee = null;

    #[ORM\ManyToMany(targetEntity: Superior::class)]
    private Collection $superiors;

    #[ORM\Column(length: 50)]
    private ?string $type = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $justification = null;

    #[ORM\Column(length: 20)]
    private ?string $statut = self::STATUT_EN_ATTENTE;

    #[ORM\Column(type: 'datetime')]
    private ?\DateTimeInterface $dateCreation = null;

    #[ORM\Column(type: 'datetime', nullable: true)]
    private ?\DateTimeInterface $dateReponse = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $reponseSuperieur = null;

    public function __construct()
    {
        $this->superiors = new ArrayCollection();
        $this->dateCreation = new \DateTime();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmployee(): ?Employee
    {
        return $this->employee;
    }

    public function setEmployee(?Employee $employee): static
    {
        $this->employee = $employee;

        return $this;
    }

    /**
     * @return Collection<int, Superior>
     */
    public function getSuperiors(): Collection
    {
        return $this->superiors;
    }

    public function addSuperior(Superior $superior): static
    {
        if (!$this->superiors->contains($superior)) {
            $this->superiors->add($superior);
        }

        return $this;
    }

    public function removeSuperior(Superior $superior): static
    {
        $this->superiors->removeElement($superior);

        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(string $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function getJustification(): ?string
    {
        return $this->justification;
    }

    public function setJustification(?string $justification): static
    {
        $this->justification = $justification;

        return $this;
    }

    public function getStatut(): ?string
    {
        return $this->statut;
    }

    public function setStatut(string $statut): static
    {
        $this->statut = $statut;

        return $this;
    }

    public function getDateCreation(): ?\DateTimeInterface
    {
        return $this->dateCreation;
    }

    public function setDateCreation(\DateTimeInterface $dateCreation): static
    {
        $this->dateCreation = $dateCreation;

        return $this;
    }

    public function getDateReponse(): ?\DateTimeInterface
    {
        return $this->dateReponse;
    }

    public function setDateReponse(?\DateTimeInterface $dateReponse): static
    {
        $this->dateReponse = $dateReponse;

        return $this;
    }

    public function getReponseSuperieur(): ?string
    {
        return $this->reponseSuperieur;
    }

    public function setReponseSuperieur(?string $reponseSuperieur): static
    {
        $this->reponseSuperieur = $reponseSuperieur;

        return $this;
    }

    public function getTypeLabel(): string
    {
        return match($this->type) {
            self::TYPE_CONGE => 'Demande de congé',
            self::TYPE_PERMISSION_ABSENCE => 'Permission d\'absence',
            self::TYPE_AUGMENTATION => 'Demande d\'augmentation',
            self::TYPE_FIN_TACHE => 'Fin de tâches journalières',
            default => 'Type inconnu'
        };
    }

    public function getStatutLabel(): string
    {
        return match($this->statut) {
            self::STATUT_EN_ATTENTE => 'En attente',
            self::STATUT_APPROUVE => 'Approuvé',
            self::STATUT_REJETE => 'Rejeté',
            default => 'Statut inconnu'
        };
    }
}
