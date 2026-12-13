<?php

namespace App\Http\Controllers;

use App\Models\Courses;
use App\Models\Student;
use App\Models\Teacher;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GraphController extends Controller
{
    protected array $models = [
        'Students' => Student::class,
        'Teachers' => Teacher::class,
        'Courses'  => Courses::class,
    ];

    public function index(Request $request)
    {
        $period = $request->get('period', 'monthly');
        $schoolId = Auth::user()->school_id;

        if (!$schoolId) {
            return redirect()->route('login');
        }

        $graphs = [];
        foreach ($this->models as $name => $model) {
            $graphs[] = $this->buildGraphData($model, $period, $name, $schoolId);
        }

        return view('graphs.index', compact(
            'graphs',
            'period'
        ));
    }

    private function buildGraphData(
        string $model,
        string $period,
        string $label,
        int $schoolId
    ): array {
        $format = match ($period) {
            'daily'  => 'Y-m-d',
            'yearly' => 'Y',
            default  => 'Y-m',
        };

        $records = $model::query()
            ->where('school_id', $schoolId)
            ->whereNotNull('created_at')
            ->orderBy('created_at')
            ->get(['created_at']);

        if ($records->isEmpty()) {
            return [
                'label'  => $label,
                'type'   => 'line',
                'labels' => [now()->format($format)],
                'values' => [0],
            ];
        }

        $groupedCounts = $records->groupBy(
            fn ($item) => Carbon::parse($item->created_at)->format($format)
        )->map->count();

        $startDate = Carbon::parse($records->first()->created_at);
        $endDate = now();

        $dateRange = match ($period) {
            'daily'  => CarbonPeriod::create($startDate->copy()->startOfDay(), '1 day', $endDate->copy()->endOfDay()),
            'yearly' => CarbonPeriod::create($startDate->copy()->startOfYear(), '1 year', $endDate->copy()->endOfYear()),
            default  => CarbonPeriod::create($startDate->copy()->startOfMonth(), '1 month', $endDate->copy()->endOfMonth()),
        };

        $labels = [];
        $values = [];
        $runningTotal = 0;

        foreach ($dateRange as $date) {
            $key = $date->format($format);
            $runningTotal += $groupedCounts->get($key, 0);
            $labels[] = $key;
            $values[] = $runningTotal;
        }

        return [
            'label'  => $label,
            'type'   => 'line',
            'labels' => $labels,
            'values' => $values,
        ];
    }
}