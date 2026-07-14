<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesItemPurchase;
use App\Http\Requests\CommentRequest;
use App\Http\Requests\ExhibitionRequest;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Condition;
use App\Models\Item;
use App\Models\Like;
use App\Support\MasterDataDefaults;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    use HandlesItemPurchase;

    public function index(Request $request)
    {
        $requestedTab = $request->query('tab');
        $tab = ($requestedTab === 'mylist' && Auth::check()) ? 'mylist' : 'recommend';
        $keyword = trim((string) $request->query('keyword', ''));

        $items = collect();

        if ($tab === 'mylist') {
            if (Auth::check()) {
                $items = Item::query()
                    ->with('purchase')
                    ->whereHas('likes', function ($query) {
                        $query->where('user_id', Auth::id());
                    })
                    ->when($keyword !== '', function ($query) use ($keyword) {
                        $query->where('name', 'like', '%' . $keyword . '%');
                    })
                    ->latest()
                    ->get();
            }
        } else {
            $items = Item::query()
                ->with('purchase')
                ->when(Auth::check(), function ($query) {
                    $query->where('user_id', '!=', Auth::id());
                })
                ->when($keyword !== '', function ($query) use ($keyword) {
                    $query->where('name', 'like', '%' . $keyword . '%');
                })
                ->latest()
                ->get();
        }

        return view('index', [
            'activeTab' => $tab,
            'keyword' => $keyword,
            'items' => $items,
        ]);
    }

    public function create()
    {
        $this->ensureMasterData();

        $categories = Category::query()
            ->whereIn('name', MasterDataDefaults::CATEGORIES)
            ->get()
            ->sortBy(function ($category) {
                return array_search($category->name, MasterDataDefaults::CATEGORIES, true);
            })
            ->values();

        $conditions = Condition::query()
            ->whereIn('name', MasterDataDefaults::CONDITIONS)
            ->get()
            ->sortBy(function ($condition) {
                return array_search($condition->name, MasterDataDefaults::CONDITIONS, true);
            })
            ->values();

        return view('item.create', [
            'categories' => $categories,
            'conditions' => $conditions,
        ]);
    }

    public function store(ExhibitionRequest $request)
    {
        $this->ensureMasterData();

        $item = Item::create([
            'user_id' => $request->user()->id,
            'condition_id' => $request->condition_id,
            'name' => $request->name,
            'brand_name' => $request->brand_name,
            'description' => $request->description,
            'price' => $request->price,
            'image' => $request->file('image')->store('items', 'public'),
        ]);

        $item->categories()->sync($request->category_ids);

        return redirect()->route('items.show', ['item_id' => $item->id]);
    }

    public function show($item_id)
    {
        $item = Item::query()
            ->with(['user', 'condition', 'categories', 'comments.user', 'purchase'])
            ->withCount(['likes', 'comments'])
            ->findOrFail($item_id);

        $isLiked = Auth::check()
            ? $item->likes()->where('user_id', Auth::id())->exists()
            : false;

        $isOwnItem = Auth::check()
            ? (int) $item->user_id === (int) Auth::id()
            : false;

        return view('item.show', [
            'item' => $item,
            'isLiked' => $isLiked,
            'isOwnItem' => $isOwnItem,
        ]);
    }

    public function toggleLike($item_id)
    {
        $item = Item::findOrFail($item_id);

        if ((int) $item->user_id === (int) Auth::id()) {
            return redirect()
                ->route('items.show', ['item_id' => $item->id])
                ->withErrors(['like' => '自身が出品した商品にはいいねできません。']);
        }

        $like = Like::query()
            ->where('user_id', Auth::id())
            ->where('item_id', $item->id)
            ->first();

        if ($like) {
            $like->delete();
        } else {
            Like::create([
                'user_id' => Auth::id(),
                'item_id' => $item->id,
            ]);
        }

        return redirect()->route('items.show', ['item_id' => $item->id]);
    }

    public function storeComment(CommentRequest $request, $item_id)
    {
        $item = Item::findOrFail($item_id);

        if ((int) $item->user_id === (int) Auth::id()) {
            return redirect()
                ->route('items.show', ['item_id' => $item->id])
                ->withErrors(['comment' => '自身が出品した商品にはコメントできません。']);
        }

        Comment::create([
            'user_id' => Auth::id(),
            'item_id' => $item->id,
            'comment' => $request->comment,
        ]);

        return redirect()->route('items.show', ['item_id' => $item->id]);
    }

    private function ensureMasterData()
    {
        foreach (MasterDataDefaults::CATEGORIES as $name) {
            Category::query()->firstOrCreate(['name' => $name]);
        }

        foreach (MasterDataDefaults::CONDITIONS as $name) {
            Condition::query()->firstOrCreate(['name' => $name]);
        }
    }
}
