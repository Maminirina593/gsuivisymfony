<?php

namespace App\DBAL\Types;

use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\Type;
use Doctrine\DBAL\Types\StringType;

class CustomEnumType extends StringType
{
    const ENUM = 'enum'; // Définition du type ENUM

    /**
     * Convertit la valeur de la base de données en valeur PHP.
     */
    public function convertToPHPValue($value, AbstractPlatform $platform)
    {
        // Ajouter une validation ici si nécessaire
        if ($value !== 'interne' && $value !== 'externe') {
            throw new \InvalidArgumentException("Invalid value for ENUM type");
        }

        return parent::convertToPHPValue($value, $platform);
    }

    /**
     * Convertit la valeur PHP en valeur de base de données.
     */
    public function convertToDatabaseValue($value, AbstractPlatform $platform)
    {
        // Ajouter une validation ici si nécessaire
        if ($value !== 'interne' && $value !== 'externe') {
            throw new \InvalidArgumentException("Invalid value for ENUM type");
        }

        return parent::convertToDatabaseValue($value, $platform);
    }

    /**
     * Retourne la déclaration SQL pour ce type personnalisé.
     */
    public function getSQLDeclaration(array $fieldDeclaration, AbstractPlatform $platform)
    {
        // Retourne la déclaration SQL pour le type ENUM
        return "ENUM('interne', 'externe')";
    }

    /**
     * Retourne le nom de ce type personnalisé.
     */
    public function getName()
    {
        return self::ENUM; // Retourne le nom de notre type ENUM
    }
}
