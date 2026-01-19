<?php

declare(strict_types=1);

namespace Webed\SeedFlow\Enums;

use InvalidArgumentException;

enum SeedFlowEnv: string
{
    case Dev = 'dev';
    case Test = 'test';
    case Stage = 'stage';
    case Prod = 'prod';

    public static function fromString(string $value): self
    {
        $value = strtolower(trim($value));

        foreach (self::cases() as $case) {
            if ($case->value === $value) {
                return $case;
            }
        }

        throw new InvalidArgumentException("Unsupported env: {$value}");
    }

    /**
     * @return list<self>
     */
    public static function parseMany(?string $csvOrSingle): array
    {
        if ($csvOrSingle === null || trim($csvOrSingle) === '') {
            return [];
        }

        $parts = preg_split('/[,\s]+/', $csvOrSingle) ?: [];

        $envs = [];
        foreach ($parts as $part) {
            if ($part === null || trim($part) === '') {
                continue;
            }

            $envs[] = self::fromString($part);
        }

        return array_values(array_unique($envs, SORT_REGULAR));
    }
}

