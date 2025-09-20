<?php

namespace App\Twig;

use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

class AppExtension extends AbstractExtension
{
    public function getFunctions(): array
    {
        return [
            new TwigFunction('pluralize', [$this, 'pluralize']),
            new TwigFunction('appreciation', [$this, 'getAppreciation']),
        ];
    }

    public function pluralize(int $count, string $suffix = 's'): string
    {
        return $count > 1 ? $suffix : '';
    }

    public function getAppreciation(float $average): string
    {
        return match (true) {
            $average < 10 => 'INSUFFISANT',
            $average == 10 => 'PASSABLE',
            $average >= 11 && $average <= 12 => 'ASSEZ BIEN',
            $average > 12 && $average <= 14 => 'BIEN',
            $average > 14 && $average <= 16 => 'TRÈS BIEN',
            $average > 16 => 'EXCELLENT',
            default => '',
        };
    }
}

