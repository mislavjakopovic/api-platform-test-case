<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * This is a dummy entity. Remove it!
 */
#[ApiResource]
#[ORM\Entity]
class Greeting
{
    /**
     * The entity ID
     */
    #[ORM\Id]
    #[ORM\Column(type: 'integer')]
    #[ORM\GeneratedValue(strategy: 'SEQUENCE')]
    private ?int $id = null;

    /**
     * A nice person
     */
    #[ORM\Column]
    #[Assert\NotBlank]
    private string $name = '';

    #[ORM\OneToMany(targetEntity: GreetingItem::class, mappedBy: 'greeting')]
    private Collection $items;

    public function __construct()
    {
        $this->items = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getItems(): Collection
    {
        return $this->items;
    }

    public function addItem(GreetingItem $item): self
    {
        if (!$this->items->contains($item)) {
            $this->items[] = $item;
            $item->setGreeting($this);
        }

        return $this;
    }

    public function removeItem(GreetingItem $item): self
    {
        if ($this->items->contains($item)) {
            if ($item->getGreeting() === $this) {
                $item->setGreeting(null);
            }
        }

        return $this;
    }
}
