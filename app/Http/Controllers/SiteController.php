<?php

namespace App\Http\Controllers;

use App\Support\AgronexData;
use Illuminate\Contracts\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'brand' => AgronexData::brand(),
            'foundations' => AgronexData::foundations(),
            'challenges' => AgronexData::challenges(),
            'modules' => AgronexData::modules(),
            'terra' => AgronexData::terra(),
            'applications' => AgronexData::applications(),
            'localKnowledge' => AgronexData::localKnowledge(),
            'impact' => AgronexData::impact(),
            'communityModel' => AgronexData::communityModel(),
            'hakiDocuments' => AgronexData::hakiDocuments(),
            'books' => AgronexData::books(),
            'abstracts' => AgronexData::abstracts(),
            'team' => AgronexData::team(),
        ]);
    }

    public function regen(): View
    {
        return view('pages.regen', [
            'brand' => AgronexData::brand(),
            'foundations' => AgronexData::foundations(),
            'challenges' => AgronexData::challenges(),
            'localKnowledge' => AgronexData::localKnowledge(),
            'communityModel' => AgronexData::communityModel(),
            'comparison' => AgronexData::positioningComparison(),
        ]);
    }

    public function teknologi(): View
    {
        return view('pages.teknologi', [
            'brand' => AgronexData::brand(),
            'modules' => AgronexData::modules(),
            'terra' => AgronexData::terra(),
            'applications' => AgronexData::applications(),
            'comparison' => AgronexData::positioningComparison(),
        ]);
    }

    public function aplikasi(): View
    {
        return view('pages.aplikasi', [
            'brand' => AgronexData::brand(),
            'modules' => AgronexData::modules(),
            'applications' => AgronexData::applications(),
            'terra' => AgronexData::terra(),
        ]);
    }

    public function dampak(): View
    {
        return view('pages.dampak', [
            'brand' => AgronexData::brand(),
            'impact' => AgronexData::impact(),
            'modules' => AgronexData::modules(),
        ]);
    }

    public function tim(): View
    {
        return view('pages.tim', [
            'brand' => AgronexData::brand(),
            'team' => AgronexData::team(),
            'hakiCount' => count(AgronexData::hakiDocuments()),
            'bookCount' => count(AgronexData::books()),
            'abstractCount' => count(AgronexData::abstracts()),
        ]);
    }
}
