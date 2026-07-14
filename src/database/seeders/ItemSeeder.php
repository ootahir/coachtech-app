<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Condition;
use App\Models\Item;
use App\Models\Like;
use App\Models\Purchase;
use App\Models\User;
use App\Support\MasterDataDefaults;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $dummyItems = $this->dummyItems();

        $this->seedMasterData();
        $seller = $this->firstOrCreateSeller();
        $this->cleanupExistingDummyItems($dummyItems, $seller);
        $this->seedDummyItems($dummyItems, $seller);
    }

    private function seedMasterData(): void
    {
        foreach (MasterDataDefaults::CATEGORIES as $name) {
            Category::query()->firstOrCreate(['name' => $name]);
        }

        foreach (MasterDataDefaults::CONDITIONS as $name) {
            Condition::query()->firstOrCreate(['name' => $name]);
        }
    }

    private function firstOrCreateSeller(): User
    {
        return User::query()->firstOrCreate(
            ['email' => 'dummy-seller@example.com'],
            [
                'name' => 'ダミー出品者',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'profile_image' => null,
                'postal_code' => '150-0000',
                'address' => '東京都渋谷区',
                'building' => 'ダミービル101',
            ]
        );
    }

    private function cleanupExistingDummyItems(array $dummyItems, User $seller): void
    {
        $dummyNames = array_column($dummyItems, 'name');

        $targetItemIds = Item::query()
            ->where('user_id', $seller->id)
            ->where(function ($query) use ($dummyNames) {
                $query->whereIn('name', $dummyNames)
                    ->orWhere('image', 'like', 'items/dummy-%');
            })
            ->pluck('id');

        if ($targetItemIds->isEmpty()) {
            return;
        }

        DB::transaction(function () use ($targetItemIds) {
            Purchase::query()->whereIn('item_id', $targetItemIds)->delete();
            Like::query()->whereIn('item_id', $targetItemIds)->delete();
            Comment::query()->whereIn('item_id', $targetItemIds)->delete();
            DB::table('category_item')->whereIn('item_id', $targetItemIds)->delete();
            Item::query()->whereIn('id', $targetItemIds)->delete();
        });
    }

    private function seedDummyItems(array $dummyItems, User $seller): void
    {
        foreach ($dummyItems as $dummyItem) {
            $condition = Condition::query()->where('name', $dummyItem['condition'])->first();
            if (! $condition) {
                continue;
            }

            $this->putItemImageToStorage($dummyItem);

            $categoryIds = Category::query()
                ->whereIn('name', $dummyItem['categories'])
                ->pluck('id')
                ->all();

            $item = Item::factory()->create([
                'user_id' => $seller->id,
                'condition_id' => $condition->id,
                'name' => $dummyItem['name'],
                'brand_name' => $dummyItem['brand_name'],
                'description' => $dummyItem['description'],
                'price' => $dummyItem['price'],
                'image' => $dummyItem['image'],
            ]);

            $item->categories()->sync($categoryIds);
        }
    }

    private function putItemImageToStorage(array $dummyItem): void
    {
        $sourceImagePath = public_path('images/items/' . $dummyItem['source_image']);
        $legacySourceImagePath = public_path('images/' . $dummyItem['source_image']);

        if (! File::exists($sourceImagePath) && File::exists($legacySourceImagePath)) {
            $sourceImagePath = $legacySourceImagePath;
        }

        if (! File::exists($sourceImagePath)) {
            return;
        }

        Storage::disk('public')->put($dummyItem['image'], File::get($sourceImagePath));
    }

    private function dummyItems(): array
    {
        return require __DIR__ . '/data/dummy_items.php';
    }
}
