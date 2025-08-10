<?php

namespace App\Services;

use App\DTOs\Hotel;

class HotelDeduplicationService
{
    public function deduplicate(array $hotels): array
    {
        if (empty($hotels)) {
            return [];
        }

        $nameLocationGroups = $this->groupByNameLocation($hotels);
        $nameLocationDeduped = $this->selectBestFromGroups($nameLocationGroups);

        $coordinateGroups = $this->groupByCoordinates($nameLocationDeduped);
        $finalDeduped = $this->selectBestFromGroups($coordinateGroups);

        return array_values($finalDeduped);
    }

    private function groupByNameLocation(array $hotels): array
    {
        $groups = [];
        
        foreach ($hotels as $hotel) {
            $key = $hotel->getDeduplicationKey();
            if (!isset($groups[$key])) {
                $groups[$key] = [];
            }
            $groups[$key][] = $hotel;
        }

        return $groups;
    }

    private function groupByCoordinates(array $hotels): array
    {
        $groups = [];
        
        foreach ($hotels as $hotel) {
            $key = $hotel->getLocationKey();
            if (!isset($groups[$key])) {
                $groups[$key] = [];
            }
            $groups[$key][] = $hotel;
        }

        return $groups;
    }

    private function selectBestFromGroups(array $groups): array
    {
        $selected = [];

        foreach ($groups as $group) {
            if (count($group) === 1) {
                $selected[] = $group[0];
                continue;
            }

            usort($group, function (Hotel $a, Hotel $b) {
                $priceDiff = $a->price <=> $b->price;
                if ($priceDiff !== 0) {
                    return $priceDiff;
                }
                
                return $b->rating <=> $a->rating;
            });

            $selected[] = $group[0];
        }

        return $selected;
    }
} 