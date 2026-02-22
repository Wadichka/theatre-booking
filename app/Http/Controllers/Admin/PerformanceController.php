<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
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

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date' => 'required|date|after:now',
            'price' => 'required|numeric|min:0',
        ]);

        $this->adminPerformanceService->createPerformance($request->all());

        return redirect()->route('admin.performances.index')
            ->with('success', 'Спектакль добавлен.');
    }

    public function edit(Performance $performance)
    {
        $totalSeats = $this->adminPerformanceService->getTotalSeatsCount();
        return view('admin.performances.edit', compact('performance', 'totalSeats'));
    }

    public function update(Request $request, Performance $performance)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date' => 'required|date|after:now',
            'price' => 'required|numeric|min:0',
        ]);

        $this->adminPerformanceService->updatePerformance($performance, $request->all());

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
