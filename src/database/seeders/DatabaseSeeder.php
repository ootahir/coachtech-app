<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Condition;
use App\Models\Item;
use App\Models\Purchase;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $memberEmail = 'sample@docomo.ne.jp';
        $profileImagePath = 'profiles/profile.png';
        $sourceImage = public_path('images/profiles/profile.png');
        $legacySourceImage = public_path('images/profile.png');
        $canonicalImage = storage_path('app/public/' . $profileImagePath);

        if (! File::exists($sourceImage) && File::exists($legacySourceImage)) {
            $sourceImage = $legacySourceImage;
        }

        if (File::exists($sourceImage)) {
            Storage::disk('public')->put($profileImagePath, File::get($sourceImage));
        }

        User::query()->updateOrCreate(
            ['email' => $memberEmail],
            [
                'name' => '太田 太郎',
                'email_verified_at' => now(),
                'password' => Hash::make('sample2026'),
                'profile_image' => File::exists($canonicalImage) ? $profileImagePath : null,
                'postal_code' => '000-0001',
                'address' => '埼玉県浦和市',
                'building' => 'サンプルビル101',
            ]
        );

        $this->call(ItemSeeder::class);

        $memberUser = User::query()->where('email', $memberEmail)->first();

        User::query()
            ->whereIn('email', ['member1@example.com', 'mypage-buyer@example.com'])
            ->delete();

        User::query()
            ->where('email', 'ootahir0417@gmail.com')
            ->whereDoesntHave('items')
            ->whereDoesntHave('purchases')
            ->delete();

        if (! $memberUser) {
            return;
        }

        $condition = Condition::query()->where('name', '良好')->first();
        if (! $condition) {
            $condition = Condition::query()->first();
        }

        if (! $condition) {
            return;
        }

        $categories = Category::query()
            ->whereIn('name', ['キッチン', 'ファッション'])
            ->pluck('id')
            ->all();

        $sellingItem = Item::query()->updateOrCreate(
            [
                'user_id' => $memberUser->id,
                'name' => '【マイページ確認用】出品中商品',
            ],
            [
                'condition_id' => $condition->id,
                'brand_name' => '確認用',
                'description' => 'マイページの出品一覧（出品中）確認用データです。',
                'price' => 1200,
                'image' => 'items/dummy-08-tumbler.jpg',
            ]
        );

        if (! empty($categories)) {
            $sellingItem->categories()->sync($categories);
        }

        Purchase::query()->where('item_id', $sellingItem->id)->delete();

        $soldItemIds = Item::query()
            ->where('user_id', $memberUser->id)
            ->where('name', '【マイページ確認用】売却済み商品')
            ->pluck('id');

        if ($soldItemIds->isNotEmpty()) {
            Purchase::query()->whereIn('item_id', $soldItemIds)->delete();
            Item::query()->whereIn('id', $soldItemIds)->delete();
        }
    }
}
