<?php

namespace App\Entity;

use App\Repository\RucheRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: RucheRepository::class)]
class Ruche
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'Le nom de la ruche est obligatoire.')]
    #[Assert\Length(max: 100, maxMessage: 'Le nom ne doit pas dépasser {{ limit }} caractères.')]
    private ?string $nom = null;

    // Latitude : entre -90 (pôle Sud) et 90 (pôle Nord)
    #[ORM\Column]
    #[Assert\NotNull(message: 'La latitude est obligatoire.')]
    #[Assert\Range(min: -90, max: 90, notInRangeMessage: 'La latitude doit être entre {{ min }} et {{ max }}.')]
    private ?float $latitude = null;

    // Longitude : entre -180 et 180
    #[ORM\Column]
    #[Assert\NotNull(message: 'La longitude est obligatoire.')]
    #[Assert\Range(min: -180, max: 180, notInRangeMessage: 'La longitude doit être entre {{ min }} et {{ max }}.')]
    private ?float $longitude = null;

    #[ORM\ManyToOne(inversedBy: 'ruches')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Apiculteur $apiculteur = null;

    /**
     * Interventions de la ruche, de la plus récente à la plus ancienne.
     *
     * @var Collection<int, Intervention>
     */
    #[ORM\OneToMany(targetEntity: Intervention::class, mappedBy: 'ruche', orphanRemoval: true)]
    #[ORM\OrderBy(['date' => 'DESC'])]
    private Collection $interventions;

    /**
     * @var Collection<int, Recolte>
     */
    #[ORM\OneToMany(targetEntity: Recolte::class, mappedBy: 'ruche', orphanRemoval: true)]
    #[ORM\OrderBy(['date' => 'ASC'])]
    private Collection $recoltes;

    public function __construct()
    {
        $this->interventions = new ArrayCollection();
        $this->recoltes = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(?string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getLatitude(): ?float
    {
        return $this->latitude;
    }

    public function setLatitude(?float $latitude): static
    {
        $this->latitude = $latitude;

        return $this;
    }

    public function getLongitude(): ?float
    {
        return $this->longitude;
    }

    public function setLongitude(?float $longitude): static
    {
        $this->longitude = $longitude;

        return $this;
    }

    public function getApiculteur(): ?Apiculteur
    {
        return $this->apiculteur;
    }

    public function setApiculteur(?Apiculteur $apiculteur): static
    {
        $this->apiculteur = $apiculteur;

        return $this;
    }

    /**
     * @return Collection<int, Intervention>
     */
    public function getInterventions(): Collection
    {
        return $this->interventions;
    }

    public function addIntervention(Intervention $intervention): static
    {
        if (!$this->interventions->contains($intervention)) {
            $this->interventions->add($intervention);
            $intervention->setRuche($this);
        }

        return $this;
    }

    /**
     * @return Collection<int, Recolte>
     */
    public function getRecoltes(): Collection
    {
        return $this->recoltes;
    }

    public function addRecolte(Recolte $recolte): static
    {
        if (!$this->recoltes->contains($recolte)) {
            $this->recoltes->add($recolte);
            $recolte->setRuche($this);
        }

        return $this;
    }
}
