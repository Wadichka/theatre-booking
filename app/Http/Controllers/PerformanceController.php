<?php

namespace App\Http\Controllers;

use App\Services\PerformanceService;
use App\Models\Performance;
use Illuminate\Http\Request;

class PerformanceController extends Controller
{
    protected PerformanceService $performanceService;

    public function __construct(PerformanceService $performanceService)
    {
        $this->performanceService = $performanceService;
    }

    public function index(Request $request)
    {
        $performances = $this->performanceService->getUpcomingPerformances($request);
        return view('performances.index', compact('performances'));
    }

    public function show(Performance $performance)
    {
        $data = $this->performanceService->getPerformanceWithOccupiedSeats($performance);
        return view('performances.show', array_merge(
            compact('performance'),
            $data
        ));
    }
}
