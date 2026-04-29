<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\StoreBirdRequest;
use App\Http\Requests\Web\UpdateBirdRequest;
use App\Models\Bird;
use App\Repositories\Interfaces\BirdRepositoryInterface;
use App\Repositories\Interfaces\BirdTypeRepositoryInterface;
use App\Repositories\Interfaces\CageRepositoryInterface;
use Illuminate\Http\Request;

class BirdController extends Controller
{
    public function __construct(
        private readonly BirdRepositoryInterface $birdRepository,
        private readonly BirdTypeRepositoryInterface $birdTypeRepository,
        private readonly CageRepositoryInterface $cageRepository
    ) {}

    public function index(Request $request)
    {
        $birds = $this->birdRepository->paginate(10, $request->all());
        return view('pages.birds.index', compact('birds'));
    }

    public function create()
    {
        $birdTypes = $this->birdTypeRepository->all();
        $cages = $this->cageRepository->all();
        return view('pages.birds.create', compact('birdTypes', 'cages'));
    }

    public function store(StoreBirdRequest $request)
    {
        $this->birdRepository->create($request->validated());
        return redirect()->route('birds.index')->with('success', 'Burung berhasil ditambahkan.');
    }

    public function edit(Bird $bird)
    {
        $birdTypes = $this->birdTypeRepository->all();
        $cages = $this->cageRepository->all();
        return view('pages.birds.edit', compact('bird', 'birdTypes', 'cages'));
    }

    public function update(UpdateBirdRequest $request, Bird $bird)
    {
        $this->birdRepository->update($bird, $request->validated());
        return redirect()->route('birds.index')->with('success', 'Data burung berhasil diperbarui.');
    }

    public function destroy(Bird $bird)
    {
        $this->birdRepository->delete($bird);
        return redirect()->route('birds.index')->with('success', 'Burung berhasil dihapus.');
    }
}
