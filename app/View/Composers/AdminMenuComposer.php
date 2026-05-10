<?php

namespace App\View\Composers;

use Illuminate\View\View;
use App\Models\Logement;
use App\Models\Report;

class AdminMenuComposer
{
    public function compose(View $view): void
    {
        $menu = config('adminlte.menu');

        foreach ($menu as &$item) {
            if (isset($item['route'])) {
                if ($item['route'] === 'admin.logements.index' && isset($item['label_color']) && $item['label_color'] === 'warning') {
                    $item['label'] = Logement::where('status', 'pending')->count();
                }
                if ($item['route'] === 'admin.reports.index') {
                    $item['label'] = Report::where('status', 'pending')->count();
                }
            }
        }

        config(['adminlte.menu' => $menu]);
    }
}