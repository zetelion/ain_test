<?php

namespace App\Entity;

class Pitch
{
    public function __construct(
        private int $id,
        private string $title,
        private string $industry,
        private int $fundingAmount,
        private string $location
    ) {}

    public function getId(): int {
        return $this->id;
    }
    public function getIndustry(): string {
        return $this->industry;
    }
    public function getFundingAmount(): int {
        return $this->fundingAmount;
    }
    public function getLocation(): string {
        return $this->location;
    }
    public function getTitle(): string {
        return $this->title;
    }
}