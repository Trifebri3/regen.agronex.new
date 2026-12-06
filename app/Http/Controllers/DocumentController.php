<?php

namespace App\Http\Controllers;

use App\Support\AgronexData;
use Illuminate\Contracts\View\View;

class DocumentController extends Controller
{
    public function haki(): View
    {
        return view('pages.haki', [
            'brand' => AgronexData::brand(),
            'documents' => AgronexData::hakiDocuments(),
        ]);
    }

    public function buku(): View
    {
        return view('pages.buku', [
            'brand' => AgronexData::brand(),
            'books' => AgronexData::books(),
        ]);
    }

    public function abstrak(): View
    {
        return view('pages.abstrak', [
            'brand' => AgronexData::brand(),
            'abstracts' => AgronexData::abstracts(),
        ]);
    }
}
