<?php

namespace App\Entities;

class Technician extends User
{
    public function __construct(
        int $id,
        string $name,
        string $email,
        private string $specialty = ''
    ) {
        parent::__construct($id, $name, $email);
    }

    public function getSpecialty(): string
    {
        return $this->specialty;
    }
}