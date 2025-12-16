<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\DB;

class ExistsInStoreOrFoods implements Rule
{
    public function passes($attribute, $value)
    {
        // Cast $value to integer if it's a string
        $storeId = is_numeric($value) ? intval($value) : null;

        // Check if the store_item_id exists in either store_items or foods table
        $exists = DB::table('store_items')->where('id', $storeId)
            ->orWhere(function ($query) use ($storeId) {
                $query->from('foods')
                    ->select(DB::raw("LPAD(foods.id, 3, '0') as id"))
                    ->where('id', $storeId);
            })
            ->exists();

        if (!$exists) {
            // Debugging information
            info("Validation failed for store_item_id: $value");
        }

        return $exists;
    }

    public function message()
    {
        return 'The selected :attribute is invalid.';
    }
}

