<?php

class Client extends User
{
    public function __construct(int $id, string $name, string $email)
    {
        parent::__construct($id, $name, $email);
    }

    public function getRole(): string
    {
        return 'Client';
    }
}