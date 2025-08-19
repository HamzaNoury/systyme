<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Display the specified landing page.
     *
     * @param  \App\Models\Product  $product
     * @return \Illuminate\View\View
     */
    public function show(Product $product)
    {
        // This function receives the product based on the ID in the URL.
        // Then, it passes this product's data to the landing page view.
        return view('landingpage', compact('product'));
    }
}
