<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    /**
     * Display the FAQ page for clients.
     */
    public function faq()
    {
        return view('client.faq.faq');
    }
}
