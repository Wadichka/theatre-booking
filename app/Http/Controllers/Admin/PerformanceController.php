<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePerformanceRequest;
use App\Http\Requests\UpdatePerformanceRequest;
use App\Services\Admin\AdminPerformanceService;
use App\Models\Performance;
use Illuminate\Http\Request;

class PerformanceController extends Controller
{
    protected AdminPerformanceService $adminPerformanceService;

    public function __construct(AdminPerformanceService $adminPerformanceService)
    {
        $this->adminPerformanceService = $adminPerformanceService;
    }

    public function index()
    {
        $performances = $this->adminPerformanceService->getAllPerformances();
        return view('admin.performances.index', compact('performances'));
    }

    public function create()
    {
        $totalSeats = $this->adminPerformanceService->getTotalSeatsCount();
        return view('admin.performances.create', compact('totalSeats'));
    }

    public function store(StorePerformanceRequest $request)
    {
        $this->adminPerformanceService->createPerformance($request->validated());

        return redirect()->route('admin.performances.index')
            ->with('success', 'Спектакль добавлен.');
    }

    public function edit(Performance $performance)
    {
        $totalSeats = $this->adminPerformanceService->getTotalSeatsCount();
        return view('admin.performances.edit', compact('performance', 'totalSeats'));
    }

    public function update(UpdatePerformanceRequest $request, Performance $performance)
    {
        $this->adminPerformanceService->updatePerformance($performance, $request->validated());

        return redirect()->route('admin.performances.index')
            ->with('success', 'Спектакль обновлён.');
    }

    public function destroy(Performance $performance)
    {
        $this->adminPerformanceService->deletePerformance($performance);
        return redirect()->route('admin.performances.index')
            ->with('success', 'Спектакль перемещён в архив (брони отменены).');
    }
}
