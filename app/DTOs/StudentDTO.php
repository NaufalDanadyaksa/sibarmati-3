<?php

namespace App\DTOs;

class StudentDTO
{
    public function __construct(
        public readonly string $name,
        public readonly string $nim,
        public readonly string $status = "active",
    ) {}

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "nim" => $this->nim,
            "status" => $this->status,
        ];
    }
}