<?php

namespace App\Entities;

class Client extends User
{
    public function __construct(
        int $id,
        string $name,
        string $email,
        private string $company = ''
    ) {
        parent::__construct($id, $name, $email);
    }

    public function getCompany(): string
    {
        return $this->company;
    }
}