<?php

namespace App\Entity;

class InvestorPreferences
{
    public function __construct(
        private array $preferredIndustries,
        private int $minInvestment,
        private int $maxInvestment,
        private array $preferredLocations = []
    ) {}

    public function getPreferredIndustries(): array {
        return $this->preferredIndustries;
    }
    public function getMinInvestment(): int {
        return $this->minInvestment;
    }
    public function getMaxInvestment(): int {
        return $this->maxInvestment;
    }
    public function getPreferredLocations(): array {
        return $this->preferredLocations;
    }
}