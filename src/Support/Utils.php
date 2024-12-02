<?php

namespace RalphJSmit\Filament\Notifications\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;

class Utils
{
    /**
     * @return string<Model>
     */
    public static function getMorphClassFrom(string $alias): string
    {
        return Relation::getMorphedModel($alias) ?? $alias;
    }

    public static function getMorphClassOrAliasFrom(string $class): string
    {
        return (new $class())->getMorphClass() ?? $class;
    }
}
