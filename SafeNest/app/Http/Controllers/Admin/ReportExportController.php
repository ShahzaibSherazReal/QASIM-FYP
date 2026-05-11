<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportExportController extends Controller
{
    public function ordersCsv(): StreamedResponse
    {
        $filename = 'safenest-orders.csv';

        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['reference', 'email', 'status', 'total', 'placed_at']);

            Order::query()
                ->with('user')
                ->orderByDesc('id')
                ->chunk(200, function ($orders) use ($out) {
                    foreach ($orders as $o) {
                        fputcsv($out, [
                            $o->reference,
                            $o->user?->email,
                            $o->status,
                            (string) $o->total,
                            optional($o->placed_at)->toDateTimeString(),
                        ]);
                    }
                });

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}

