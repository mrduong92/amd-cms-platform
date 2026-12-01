<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Document;

class DocumentController extends Controller
{
    public function index()
    {
        return view('frontend.site.documents', ['groups' => Document::with('product')->where('type', '!=', 'pricelist')->orderBy('sort')->get()->groupBy('type')]);
    }
}
