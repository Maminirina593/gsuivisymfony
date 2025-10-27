<?php
namespace App\Enum;

enum ExecutionType: string
{
    case INDIVIDU = 'individu'; // Valeur stockée en BDD
    case EQUIPE = 'equipe';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}