<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\QuoteRequest;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'counts' => QuoteRequest::selectRaw('status, count(*) c')->groupBy('status')->pluck('c', 'status'),
            'today' => QuoteRequest::whereDate('created_at', today())->count(),
            'latest' => QuoteRequest::with('items')->latest()->limit(8)->get(),
            'topProducts' => DB::table('quote_request_items')->selectRaw('product_name, sum(quantity) q, count(*) n')->groupBy('product_name')->orderByDesc('n')->limit(5)->get(),
            'products' => Product::count(),
        ]);
    }
}
