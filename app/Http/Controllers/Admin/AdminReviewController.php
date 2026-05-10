<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class AdminReviewController extends Controller
{
    public function index(Request $request)
    {
        $reviews = Review::with(['user', 'logement'])
            ->when($request->visibility === 'visible',  fn($q) => $q->where('is_visible', true))
            ->when($request->visibility === 'hidden',   fn($q) => $q->where('is_visible', false))
            ->when($request->search, fn($q) =>
                $q->whereHas('user', fn($u) =>
                    $u->where('name', 'like', "%{$request->search}%")))
            ->latest()->paginate(15);

        return view('admin.reviews.index', compact('reviews'));
    }

    public function show(Review $review)
    {
        $review->load('user', 'logement');
        return view('admin.reviews.show', compact('review'));
    }

    public function toggle(Review $review)
    {
        $review->update(['is_visible' => !$review->is_visible]);
        return back()->with('success', $review->is_visible ? 'Avis affiché.' : 'Avis masqué.');
    }

    public function destroy(Review $review)
    {
        $review->delete();
        return back()->with('success', 'Avis supprimé.');
    }
}