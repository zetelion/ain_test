<?php

namespace App\Tests\Service;

use App\Entity\Investor;
use App\Entity\InvestorPreferences;
use App\Entity\Pitch;
use App\Service\PitchMatcherService;
use PHPUnit\Framework\TestCase;

class PitchMatcherServiceTest extends TestCase
{
    public function testMatchingLogic(): void
    {
        $pitch = new Pitch(
            1,
            'AIN Technical Task',
            'technology',
            120000,
            'London'
        );

        $matchingInvestor = new Investor(
            1,
            'a@test.com',
            new InvestorPreferences(
                ['technology', 'fintech'],
                50000,
                500000,
                ['London', 'Manchester']
            )
        );

        $nonMatchingInvestor = new Investor(
            2,
            'b@test.com',
            new InvestorPreferences(
                ['healthcare'],
                50000,
                500000,
                ['London']
            )
        );

        $service = new PitchMatcherService();

        $result = $service->match($pitch, [
            $matchingInvestor,
            $nonMatchingInvestor
        ]);

        $this->assertCount(1, $result);
        $this->assertSame($matchingInvestor, array_values($result)[0]);
    }
}