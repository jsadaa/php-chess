<?php

namespace App\Engine\History;

class History
{
    /**
     * @param Record[] $entries
     */
    private array $records;

    private function __construct()
    {
        $this->records = [];
    }

    public static function new(): History
    {
        return new self();
    }

    public function __clone(): void
    {
        $entries = [];
        foreach ($this->records as $entry) {
            $entries[] = clone $entry;
        }
        $this->records = $entries;
    }

    public function add(Record $record): void
    {
        $this->records[] = $record;
    }

    /**
     * @return Record[]
     */
    public function records(): array
    {
        return $this->records;
    }

    public function last(): ?Record
    {
        return $this->records[count($this->records) - 1] ?? null;
    }
}