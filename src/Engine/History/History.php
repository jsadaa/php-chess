<?php

namespace App\Engine\History;

class History
{
    /**
     * @param Entry[] $entries
     */
    private array $entries;

    private function __construct()
    {
        $this->entries = [];
    }

    public static function new(): History
    {
        return new self();
    }

    public function __clone(): void
    {
        $entries = [];
        foreach ($this->entries as $entry) {
            $entries[] = clone $entry;
        }
        $this->entries = $entries;
    }

    public function add(Entry $entry): void
    {
        $this->entries[] = $entry;
    }

    /**
     * @return Entry[]
     */
    public function entries(): array
    {
        return $this->entries;
    }

    public function last(): ?Entry
    {
        return $this->entries[count($this->entries) - 1] ?? null;
    }
}