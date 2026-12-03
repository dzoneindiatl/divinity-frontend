<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Category;
use Illuminate\Support\Facades\View;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CategoriesMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $categories = new Category;
        $all_categories = $categories->getAllCategories();
        View::share('all_categories', $all_categories);

        // For Collection Page$categories = new Category;
        $all_collections = $categories->getAllCollections();
        View::share('all_collections', $all_collections);
        return $next($request);
    }
}
