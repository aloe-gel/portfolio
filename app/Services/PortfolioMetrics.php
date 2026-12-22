<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PortfolioMetrics
{
    public function count(Request $request, string $event, bool $oncePerDay = false): void
    {
        if ($request->user()?->is_admin || $request->header('DNT') === '1' || $request->header('Sec-GPC') === '1'
            || $request->isMethod('HEAD') || $request->header('Purpose') === 'prefetch'
            || $request->header('X-Inertia-Partial-Component')) {
            return;
        }

        $day = today()->toDateString();
        if ($oncePerDay && $request->session()->get('portfolio_visitor_day') === $day) {
            return;
        }

        DB::table('portfolio_metrics')->upsert(
            [['day' => $day, 'event' => $event, 'total' => 1]],
            ['day', 'event'],
            ['total' => DB::raw('portfolio_metrics.total + 1')]
        );

        if ($oncePerDay) {
            $request->session()->put('portfolio_visitor_day', $day);
        }
    }
}
