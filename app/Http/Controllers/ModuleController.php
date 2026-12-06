<?php

namespace App\Http\Controllers;

use App\Support\AgronexData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ModuleController extends Controller
{
    public function show(string $module): View|RedirectResponse
    {
        $aliases = [
            'watersense' => 'water',
            'envirosense' => 'enviro',
            'energysense' => 'energy',
            'solar' => 'energy',
        ];

        if (isset($aliases[$module])) {
            return redirect()->route('modul.show', ['module' => $aliases[$module]], 301);
        }

        $modules = AgronexData::modules();

        if (! isset($modules[$module])) {
            abort(404);
        }

        return view('pages.module', [
            'brand' => AgronexData::brand(),
            'module' => $modules[$module],
            'allModules' => $modules,
            'terra' => AgronexData::terra(),
        ]);
    }
}
