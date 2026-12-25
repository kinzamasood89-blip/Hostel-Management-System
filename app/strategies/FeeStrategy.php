<?php
declare(strict_types=1);

interface FeeStrategy
{
    public function calculate(int $roomCapacity): float;
}

final class StandardFeeStrategy implements FeeStrategy
{
    public function calculate(int $roomCapacity): float
    {
        return (float)(FEE_RATES[$roomCapacity] ?? DEFAULT_FEE_RATE);
    }
}
