<?php

namespace App\Http\Controllers;

use App\Models\UserAnimeList;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserListController extends Controller
{
    public function index()
    {
        $lists = UserAnimeList::where('user_id', Auth::id())->get();
        return response()->json($lists);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'anime_id' => 'required|integer',
            'status' => 'required|string',
        ]);
        $data['user_id'] = Auth::id();
        $item = UserAnimeList::create($data);
        return response()->json($item, 201);
    }

    public function destroy($id)
    {
        $item = UserAnimeList::where('user_id', Auth::id())->findOrFail($id);
        $item->delete();
        return response()->json(['message' => 'Deleted']);
    }
}