<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use App\Support\ProviderStats;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $overview = ProviderStats::range($request->query('range'));
        $chart = ProviderStats::range($request->query('chart'));

        return view('provider.dashboard', [
            'provider' => $request->user(),
            'overview' => $overview,
            'cards' => ProviderStats::cards($overview),
            'chartRange' => $chart,
            'chart' => ProviderStats::chart($chart),
            'example' => ProviderStats::isExample(),
        ]);
    }

    /** CSV of what the dashboard shows. */
    public function export(Request $request): StreamedResponse
    {
        $range = ProviderStats::range($request->query('range'));
        $daily = $request->query('type') === 'daily';
        $rows = $daily
            ? [['Date', 'Orders'], ...array_map(fn (array $d) => [$d['date']->format('Y-m-d'), $d['orders']], ProviderStats::daily($range))]
            : [['Figure', 'Value'], ...array_map(fn (array $c) => [$c['label'], $c['value']], ProviderStats::cards($range))];
        if (ProviderStats::isExample()) {
            array_unshift($rows, ['EXAMPLE DATA - not real orders']);
        }
        $name = ($daily ? 'orders-per-day' : 'overview').'-'.$range['from']->format('Ymd').'-'.$range['to']->format('Ymd').'.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            foreach ($rows as $row) {
                fputcsv($out, $row, escape: '');
            }
            fclose($out);
        }, $name, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
