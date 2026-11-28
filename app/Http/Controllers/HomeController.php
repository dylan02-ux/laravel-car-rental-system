<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Vehicle catalog. Supports ?category=<id> and ?q=<text>
     * (text matches brand, model, color or category name).
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $cars = Car::with('category')
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->where('category_id', $request->query('category'));
            })
            ->when($search !== '', function ($query) use ($search) {
                $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\%', '\_'], $search) . '%';

                $query->where(function ($q) use ($like) {
                    $q->where('brand', 'like', $like)
                        ->orWhere('model', 'like', $like)
                        ->orWhere('color', 'like', $like)
                        ->orWhereRaw("CONCAT(brand, ' ', model) LIKE ?", [$like])
                        ->orWhereHas('category', fn ($c) => $c->where('name', 'like', $like));
                });
            })
            ->get();

        $categories = Category::all();

        return view('home', compact('cars', 'categories', 'search'));
    }

    /**
     * /search uses the same catalog page and filters as the home page.
     */
    public function search(Request $request)
    {
        return $this->index($request);
    }

    public function show(Car $car)
    {
        return view('cars.show', compact('car'));
    }
}
