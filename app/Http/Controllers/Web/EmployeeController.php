<?php

namespace App\Http\Controllers\Web;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Web\StoreEmployeeRequest;
use App\Http\Requests\Web\UpdateEmployeeRequest;
use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository
    ) {}

    public function index(Request $request)
    {
        $filters = $request->all();
        $filters['role'] = UserRole::KARYAWAN->value;
        $employees = $this->userRepository->paginate(10, $filters);
        return view('pages.employees.index', compact('employees'));
    }

    public function create()
    {
        return view('pages.employees.create');
    }

    public function store(StoreEmployeeRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);
        $data['role'] = UserRole::KARYAWAN;

        $this->userRepository->create($data);
        return redirect()->route('employees.index')->with('success', 'Karyawan berhasil ditambahkan.');
    }

    public function edit(User $employee)
    {
        return view('pages.employees.edit', compact('employee'));
    }

    public function update(UpdateEmployeeRequest $request, User $employee)
    {
        $data = $request->validated();
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $this->userRepository->update($employee, $data);
        return redirect()->route('employees.index')->with('success', 'Data karyawan berhasil diperbarui.');
    }

    public function destroy(User $employee)
    {
        $this->userRepository->delete($employee);
        return redirect()->route('employees.index')->with('success', 'Karyawan berhasil dihapus.');
    }
}
