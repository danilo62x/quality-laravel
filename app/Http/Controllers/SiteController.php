<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        return view('pages.home', ['pageTitle' => null]);
    }

    public function certifications(): View
    {
        return view('pages.certifications', ['pageTitle' => 'Certificações']);
    }

    public function policy(): View
    {
        return view('pages.policy', ['pageTitle' => 'Política da qualidade']);
    }

    public function report(): View
    {
        return view('pages.report', ['pageTitle' => 'Reportar']);
    }

    public function contact(): View
    {
        return view('pages.contact', ['pageTitle' => 'Contato']);
    }
}
