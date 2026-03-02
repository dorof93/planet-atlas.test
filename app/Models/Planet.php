<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Planet extends Model
{
    // Типы планет
    public const TYPE_ROCKY = 1;
    public const TYPE_GAS_GIANT = 2;
    public const TYPE_ICE_GIANT = 3;
    public const TYPE_DWARF = 4;
    public const TYPE_HYPOTHETICAL = 5;

    public static $types = [
        self::TYPE_ROCKY => 'Скалистая планета',
        self::TYPE_GAS_GIANT => 'Газовый гигант',
        self::TYPE_ICE_GIANT => 'Ледяной гигант',
        self::TYPE_DWARF => 'Карликовая планета',
        self::TYPE_HYPOTHETICAL => 'Гипотетическая планета',
    ];

    /**
     * Получить название типа планеты.
     */
    public function getTypeNameAttribute(): ?string
    {
        return self::$types[$this->type] ?? null;
    }

    public function satellites(): HasMany
    {
        return $this->hasMany(Satellite::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(Image::class, 'entity_id')->where('entity', 'planet');
    }

    public function getRouteKeyName(): string
    {
        return 'slug'; // поле в БД, которое будет использоваться в URL
    }
}
