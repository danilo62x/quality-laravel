<?php

namespace App\Http\Controllers;

use App\Support\QuData;
use Illuminate\View\View;

class AppController extends Controller
{
    public function dashboard(): View
    {
        return view('pages.app.dashboard', ['pageTitle' => 'Visão geral']);
    }

    public function ncList(): View
    {
        return view('pages.app.ncs', ['pageTitle' => 'Não conformidades']);
    }

    public function ncDetail(string $id): View
    {
        $nc = QuData::ncByRef($id);

        return view('pages.app.nc-detail', [
            'pageTitle' => $nc ? $nc['code'] : 'Não conformidade não encontrada',
            'ncRef' => $id,
        ]);
    }

    public function audits(): View
    {
        return view('pages.app.audits', ['pageTitle' => 'Auditorias']);
    }

    public function docs(): View
    {
        return view('pages.app.docs', ['pageTitle' => 'Documentos']);
    }

    public function indicators(): View
    {
        return view('pages.app.indicators', ['pageTitle' => 'Indicadores']);
    }

    public function trainings(): View
    {
        return view('pages.app.trainings', ['pageTitle' => 'Treinamentos']);
    }

    public function settings(): View
    {
        return view('pages.app.settings', ['pageTitle' => 'Configurações']);
    }
}
