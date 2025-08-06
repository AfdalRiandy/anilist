<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'anime_id' => 'required|integer',
            'content' => 'required|string',
            'rating' => 'required|integer|min:1|max:10',
        ]);
        $data['user_id'] = Auth::id();
        $review = Review::create($data);
        return response()->json($review, 201);
    }

    public function update(Request $request, $id)
    {
        $review = Review::findOrFail($id);
        $this->authorize('update', $review);
        $review->update($request->only('content', 'rating'));
        return response()->json($review);
    }

    public function destroy($id)
    {
        $review = Review::findOrFail($id);
        $this->authorize('delete', $review);
        $review->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
