<?php

namespace App\Enums;

/**
 * Orders the menu browse can use in place of its default.
 *
 * The default leads with the drinks on the most curated lists, which is the
 * right answer to "what's good?" and the wrong one to "what's the strongest
 * thing you make?". Both of these order by the site's estimated ABV, and a
 * drink the site could not measure goes last either way, as it does in the
 * site's own table.
 */
enum MenuSort: string
{
    case Strongest = 'strongest';
    case Lightest = 'lightest';

    /**
     * The ORDER BY for this sort.
     *
     * Postgres puts nulls first in a descending sort, so "nulls last" is
     * spelled out rather than left to the default.
     */
    public function orderBy(): string
    {
        return match ($this) {
            self::Strongest => 'abv desc nulls last',
            self::Lightest => 'abv asc nulls last',
        };
    }
}
