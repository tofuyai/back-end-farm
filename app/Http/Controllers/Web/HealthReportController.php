<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Bird;
use App\Models\Cage;
use App\Models\HealthReport;
use Illuminate\Http\Request;

class HealthReportController extends Controller
{
    public function index()
    {
        $reports = HealthReport::with(['bird', 'cage', 'reporter'])->latest()->paginate(20);
        return view('pages.health_reports.index', compact('reports'));
    }

    public function create()
    {
        $birds = Bird::where('health_status', '!=', 'mati')->get();
        $cages = Cage::all();
        return view('pages.health_reports.create', compact('birds', 'cages'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'bird_id' => 'required|exists:birds,id',
            'cage_id' => 'required|exists:cages,id',
            'condition' => 'required|in:sakit,cedera,mati',
            'notes' => 'required|string',
        ]);

        $validated['reported_by'] = auth()->id();
        $validated['status'] = 'pending';

        HealthReport::create($validated);

        // Update bird status automatically
        $bird = Bird::find($validated['bird_id']);
        $bird->update(['health_status' => $validated['condition']]);

        return redirect()->route('dashboard')->with('success', 'Laporan kesehatan berhasil dikirim.');
    }

    public function show(HealthReport $healthReport)
    {
        $healthReport->load(['bird', 'cage', 'reporter']);
        return view('pages.health_reports.show', compact('healthReport'));
    }

    public function edit(HealthReport $healthReport)
    {
        $birds = Bird::where('health_status', '!=', 'mati')->orWhere('id', $healthReport->bird_id)->get();
        $cages = Cage::all();
        return view('pages.health_reports.edit', compact('healthReport', 'birds', 'cages'));
    }

    public function update(Request $request, HealthReport $healthReport)
    {
        $validated = $request->validate([
            'bird_id' => 'required|exists:birds,id',
            'cage_id' => 'required|exists:cages,id',
            'condition' => 'required|in:sakit,cedera,mati',
            'notes' => 'required|string',
            'status' => 'nullable|in:pending,proses,selesai',
        ]);

        $healthReport->update($validated);

        // Logic flow for Bird Health Status
        $bird = Bird::find($validated['bird_id']);
        
        if (($validated['status'] ?? '') === 'selesai') {
            // If report is resolved, bird is now healthy
            $bird->update(['health_status' => 'sehat']);
        } elseif (($validated['status'] ?? '') === 'proses') {
            // If being treated, bird is in "perawatan"
            $bird->update(['health_status' => 'perawatan']);
        } else {
            // Otherwise follow the reported condition
            $bird->update(['health_status' => $validated['condition']]);
        }

        return redirect()->route('health-reports.index')->with('success', 'Laporan kesehatan berhasil diperbarui.');
    }

    public function destroy(HealthReport $healthReport)
    {
        $healthReport->delete();
        return redirect()->route('health-reports.index')->with('success', 'Laporan kesehatan berhasil dihapus.');
    }
}
