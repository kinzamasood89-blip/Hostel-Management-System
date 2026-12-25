<?php
declare(strict_types=1);

interface RoomAllotmentStrategy
{
    public function suggest(array $availableRooms): ?array;
}

final class FirstAvailableStrategy implements RoomAllotmentStrategy
{
    public function suggest(array $availableRooms): ?array
    {
        foreach ($availableRooms as $room) {
            if ($room['status'] === 'Available' && (int)$room['occupied_beds'] < (int)$room['capacity']) {
                return $room;
            }
        }
        return null;
    }
}

final class LeastOccupiedStrategy implements RoomAllotmentStrategy
{
    public function suggest(array $availableRooms): ?array
    {
        $best = null;
        $bestRatio = 2.0;
        foreach ($availableRooms as $room) {
            if ($room['status'] !== 'Available' || (int)$room['occupied_beds'] >= (int)$room['capacity']) {
                continue;
            }
            $ratio = (int)$room['occupied_beds'] / max(1, (int)$room['capacity']);
            if ($best === null || $ratio < $bestRatio) {
                $best = $room;
                $bestRatio = $ratio;
            }
        }
        return $best;
    }
}
