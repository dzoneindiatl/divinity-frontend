<?php

namespace Tests\Unit;

use App\Models\ProductVariantCombination;
use PHPUnit\Framework\TestCase;

class ProductVariantCombinationTest extends TestCase
{
    public function test_variant_value_ids_are_normalized_for_matching(): void
    {
        $combination = new ProductVariantCombination();
        $combination->combination_id = '[31, 12, 31]';

        $this->assertSame([12, 31], $combination->variantValueIds());
    }

    public function test_invalid_combination_json_returns_no_variant_values(): void
    {
        $combination = new ProductVariantCombination();
        $combination->combination_id = 'invalid';

        $this->assertSame([], $combination->variantValueIds());
    }
}
