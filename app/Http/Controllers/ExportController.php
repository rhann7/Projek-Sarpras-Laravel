<?php

namespace App\Http\Controllers;

use App\Services\ExportService;

class ExportController extends Controller
{
    protected $exportService;

    public function __construct(ExportService $exportService)
    {
        $this->exportService = $exportService;
    }

    public function export($type)
    {
        try {
            return $this->exportService->export($type);
        } catch (\Exception $e) {
            return back()->with('error', 'Export failed: ' . $e->getMessage());
        }
    }

    public function index()
    {
        $exports = $this->exportService->getAvailableExports();
        return view('exports.index', compact('exports'));
    }
}