<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\StoreCageRequest;
use App\Http\Requests\Web\UpdateCageRequest;
use App\Models\Cage;
use App\Repositories\Interfaces\CageRepositoryInterface;
use Illuminate\Http\Request;

class CageController extends Controller
{
    public function __construct(
        private readonly CageRepositoryInterface $cageRepository
    ) {}

    public function index()
    {
        $cages = $this->cageRepository->paginate(10);
        return view('pages.cages.index', compact('cages'));
    }

    public function create()
    {
        return view('pages.cages.create');
    }

    public function store(StoreCageRequest $request)
    {
        $this->cageRepository->create($request->validated());
        return redirect()->route('cages.index')->with('success', 'Kandang berhasil ditambahkan.');
    }

    public function edit(Cage $cage)
    {
        return view('pages.cages.edit', compact('cage'));
    }

    public function update(UpdateCageRequest $request, Cage $cage)
    {
        $this->cageRepository->update($cage, $request->validated());
        return redirect()->route('cages.index')->with('success', 'Data kandang berhasil diperbarui.');
    }

    public function destroy(Cage $cage)
    {
        $this->cageRepository->delete($cage);
        return redirect()->route('cages.index')->with('success', 'Kandang berhasil dihapus.');
    }
}
