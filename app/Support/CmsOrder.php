<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class CmsOrder
{
    // Call within a transaction after locking the owning page.
    public static function place(Builder $query, Model $record, int $position): void
    {
        $ids = (clone $query)->reorder()->whereKeyNot($record->getKey())
            ->orderBy('display_order')->orderBy('id')->pluck('id')->all();
        if (count($ids) >= 999) {
            throw ValidationException::withMessages(['display_order' => 'This collection has reached its maximum number of records.']);
        }
        array_splice($ids, min($position - 1, count($ids)), 0, [$record->getKey()]);
        self::write($query, $ids);
    }

    public static function normalize(Builder $query): void
    {
        self::write($query, (clone $query)->reorder()->orderBy('display_order')->orderBy('id')->pluck('id')->all());
    }

    public static function reorder(Builder $query, array $order): void
    {
        $ids = (clone $query)->pluck('id')->sort()->values()->all();
        $requested = array_map('intval', $order);
        $sorted = $requested;
        sort($sorted);
        if ($sorted !== $ids) {
            throw ValidationException::withMessages(['order' => 'Submit every record in this collection exactly once.']);
        }
        self::write($query, $requested);
    }

    private static function write(Builder $query, array $ids): void
    {
        foreach ($ids as $position => $id) {
            (clone $query)->whereKey($id)->where('display_order', '!=', $position + 1)
                ->update(['display_order' => $position + 1]);
        }
    }
}
