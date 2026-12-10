<?php

namespace Tests\Unit;

use App\Models\Item;
use App\Models\ItemImage;
use Illuminate\Database\Eloquent\Collection;
use Tests\TestCase;

class ItemImageUrlTest extends TestCase
{
    public function test_item_uses_existing_placeholder_until_an_image_is_available(): void
    {
        $item = (new Item)->setRelation('images', new Collection);
        $this->assertFileExists(public_path(parse_url($item->first_image_url, PHP_URL_PATH)));
        $image = new ItemImage(['path' => 'items/sample.jpg']);
        $item->setRelation('images', new Collection([$image]));
        $this->assertSame($image->url, $item->first_image_url);
    }
}
