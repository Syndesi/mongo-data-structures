<?php

declare(strict_types=1);

namespace Syndesi\MongoDataStructures\Type;

use Syndesi\MongoDataStructures\Contract\DocumentInterface;

class Document implements DocumentInterface
{
    private ?string $collection = null;

    /**
     * @var array<string, mixed>
     */
    private array $properties = [];

    #[\Override]
    public function getCollection(): ?string
    {
        return $this->collection;
    }

    #[\Override]
    public function setCollection(?string $collection): DocumentInterface
    {
        $this->collection = $collection;

        return $this;
    }

    #[\Override]
    public function getIdentifier(): mixed
    {
        if (array_key_exists('_id', $this->properties)) {
            return $this->properties['_id'];
        }

        return null;
    }

    #[\Override]
    public function setIdentifier(mixed $identifier): DocumentInterface
    {
        $this->properties['_id'] = $identifier;

        return $this;
    }

    #[\Override]
    public function addProperty(string $name, mixed $value = null): self
    {
        $this->properties[$name] = $value;

        return $this;
    }

    #[\Override]
    public function addProperties(iterable $properties): self
    {
        foreach ($properties as $name => $value) {
            $this->properties[$name] = $value;
        }

        return $this;
    }

    #[\Override]
    public function hasProperty(string $name): bool
    {
        return array_key_exists($name, $this->properties);
    }

    #[\Override]
    public function getProperty(string $name): mixed
    {
        return $this->properties[$name];
    }

    /**
     * @return array<string, mixed>
     */
    #[\Override]
    public function getProperties(): array
    {
        return $this->properties;
    }

    #[\Override]
    public function removeProperty(string $name): self
    {
        unset($this->properties[$name]);

        return $this;
    }

    #[\Override]
    public function removeProperties(): self
    {
        $this->properties = [];

        return $this;
    }
}
