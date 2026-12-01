<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Students land on the course search dashboard; tutors and the adviser keep
     * the shared overview page.
     */
    public function __invoke(Request $request): RedirectResponse|View
    {
        if ($request->user()->isStudent()) {
            return redirect()->route('search.index');
        }

        return view('dashboard');
    }
}
