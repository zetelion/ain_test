<?php

namespace App\Service;

use App\Entity\Pitch;
use App\Entity\Investor;

class PitchMatcherService
{
    /**
     * @param Investor[] $investors
     * @return Investor[]
     */
    public function match(Pitch $pitch, array $investors): array
    {
        return array_filter($investors, function (Investor $investor) use ($pitch) {
            $prefs = $investor->getPreferences();

            // Industry match
            if (!in_array($pitch->getIndustry(), $prefs->getPreferredIndustries(), true)) {
                return false;
            }

            // Investment range match
            if (
                $pitch->getFundingAmount() < $prefs->getMinInvestment() ||
                $pitch->getFundingAmount() > $prefs->getMaxInvestment()
            ) {
                return false;
            }

            // Location match
            $locations = $prefs->getPreferredLocations();
            if (!empty($locations) && !in_array($pitch->getLocation(), $locations, true)) {
                return false;
            }

            return true;
        });
    }
}