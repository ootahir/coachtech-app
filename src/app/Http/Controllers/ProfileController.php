<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileRequest;
use App\Models\Item;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $activeTab = $request->query('tab') === 'buy' ? 'buy' : 'sell';

        $sellItems = Item::query()
            ->with('purchase')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $buyItems = Item::query()
            ->with('purchase')
            ->whereHas('purchase', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->latest()
            ->get();

        return view('mypage.index', [
            'user' => $user,
            'activeTab' => $activeTab,
            'items' => $activeTab === 'sell' ? $sellItems : $buyItems,
        ]);
    }

    public function edit(Request $request)
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    public function update(ProfileRequest $request)
    {
        $data = $request->validated();

        $user = $request->user();

        if ($request->hasFile('profile_image')) {
            $data['profile_image'] = $request->file('profile_image')->store('profiles', 'public');
        } else {
            unset($data['profile_image']);
        }

        $user->update($data);

        return redirect()->route('items.index', ['tab' => 'mylist']);
    }
}