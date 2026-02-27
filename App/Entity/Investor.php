<?php

namespace App\Entity;

class Investor
{
    public function __construct(
        private int $id,
        private string $email,
        private InvestorPreferences $preferences
    ) {}

    public function getId(): int {
        return $this->id;
    }
    public function getEmail(): string {
        return $this->email;
    }
    public function getPreferences(): InvestorPreferences {
        return $this->preferences;
    }
}