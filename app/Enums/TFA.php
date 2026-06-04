<?php

namespace App\Enums;

enum TFA: int
{
    case ENABLED = 1;
    case DISABLED = 0;

    public function label(): string
    {
        return match ($this) {
            self::ENABLED => 'Açık',
            self::DISABLED => 'Kapalı',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function options(): array
    {
        return array_map(
            static fn (self $case): array => [
                'label' => $case->label(),
                'value' => $case->value,
            ],
            self::cases()
        );
    }
}
