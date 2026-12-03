<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductVariantCombination extends Model
{
    protected $table = 'product_variant_combinations';

    public function variantValueIds(): array
    {
        $ids = json_decode((string) $this->combination_id, true);

        if (! is_array($ids)) {
            return [];
        }

        $ids = array_values(array_unique(array_filter(array_map('intval', $ids))));
        sort($ids);

        return $ids;
    }

    public function variantSelections(): array
    {
        $selections = [];

        foreach (VariantValue::with('variant')->whereIn('id', $this->variantValueIds())->get() as $value) {
            if ($value->variant) {
                $selections[strtolower($value->variant->name)] = $value->name;
            }
        }

        return $selections;
    }

    public static function findForProductAndVariantValues(int $productId, array $variantValueIds): ?self
    {
        $variantValueIds = array_values(array_unique(array_filter(array_map('intval', $variantValueIds))));
        sort($variantValueIds);

        if ($variantValueIds === []) {
            return null;
        }

        return static::where('product_id', $productId)
            ->get()
            ->first(fn (self $combination) => $combination->variantValueIds() === $variantValueIds);
    }

    public static function findForProductAndSelections(int $productId, array $selections): ?self
    {
        $selections = array_change_key_case($selections, CASE_LOWER);
        $selectedByProductVariant = [];

        $productVariantValues = ProductVariantValue::with('variant_value.variant')
            ->where('product_id', $productId)
            ->get();

        foreach ($productVariantValues as $productVariantValue) {
            $variant = $productVariantValue->variant_value?->variant;
            $value = $productVariantValue->variant_value;
            if (! $variant || ! $value) {
                continue;
            }

            $variantName = mb_strtolower($variant->name);
            $valueName = mb_strtolower($value->name);
            if (isset($selections[$variantName]) && mb_strtolower((string) $selections[$variantName]) === $valueName) {
                $selectedByProductVariant[$productVariantValue->product_variant_id] = (int) $value->id;
            }
        }

        $productVariantCount = ProductVariant::where('product_id', $productId)->count();
        if (count($selectedByProductVariant) !== $productVariantCount) {
            return null;
        }

        return static::findForProductAndVariantValues($productId, array_values($selectedByProductVariant));
    }
}
