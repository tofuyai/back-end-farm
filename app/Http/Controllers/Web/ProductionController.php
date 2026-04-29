<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Cage;
use App\Models\ProductionRecord;
use App\Repositories\Interfaces\ProductionRecordRepositoryInterface;
use Illuminate\Http\Request;

class ProductionController extends Controller
{
    public function __construct(
        private readonly ProductionRecordRepositoryInterface $productionRepository
    ) {}

    public function index()
    {
        $records = ProductionRecord::with(['cage', 'recorder'])->latest()->paginate(20);
        return view('pages.production.index', compact('records'));
    }

    public function create()
    {
        $cages = Cage::all();
        return view('pages.production.create', compact('cages'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'cage_id' => 'required|exists:cages,id',
            'date' => 'required|date',
            'egg_count' => 'required|integer|min:0',
            'notes' => 'nullable|string',
        ]);

        $validated['recorded_by'] = auth()->id();

        ProductionRecord::create($validated);

        return redirect()->route('dashboard')->with('success', 'Data produksi berhasil disimpan.');
    }

    public function edit(ProductionRecord $production)
    {
        $cages = Cage::all();
        return view('pages.production.edit', compact('production', 'cages'));
    }

    public function update(Request $request, ProductionRecord $production)
    {
        $validated = $request->validate([
            'cage_id' => 'required|exists:cages,id',
            'date' => 'required|date',
            'egg_count' => 'required|integer|min:0',
            'notes' => 'nullable|string',
        ]);

        $production->update($validated);

        return redirect()->route('production.index')->with('success', 'Data produksi berhasil diperbarui.');
    }

    public function destroy(ProductionRecord $production)
    {
        $production->delete();
        return redirect()->route('production.index')->with('success', 'Data produksi berhasil dihapus.');
    }
}
