<?php
namespace App\Enums\Products;

enum ProductStatus: string
{
    case AVAILABLE = 'available';
    case UNAVAILABLE = 'unavailable';
    case LAST_UNITS = 'last_units';
    case PROMOTION = 'promotion';

    public function getLabel(): string
    {
        return match($this) {
            self::AVAILABLE => 'Disponível',
            self::UNAVAILABLE => 'Indisponível',
            self::LAST_UNITS => 'Últimas Unidades',
            self::PROMOTION => 'Em Promoção',
        };
    }
}