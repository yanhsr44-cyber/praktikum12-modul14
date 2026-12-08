<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Employee;
use App\Models\Position;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pageTitle = 'Employee List';

        $employees = Employee::with('position')->get();

        return view('employee.index', [
            'pageTitle' => $pageTitle,
            'employees' => $employees
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pageTitle = 'Add Employee';

        $positions = Position::all();

        return view('employee.create', [
            'pageTitle' => $pageTitle,
            'positions' => $positions
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'nullable|string|max:255',
            'email' => 'required|email|unique:employees,email',
            'age' => 'required|integer|min:1',
            'position_id' => 'required|exists:positions,id',
            'cv' => 'nullable|file|mimes:pdf|max:2048',
        ]);

        $employee = new Employee();

        $employee->firstname = $validated['firstname'];
        $employee->lastname = $validated['lastname'] ?? null;
        $employee->email = $validated['email'];
        $employee->age = $validated['age'];
        $employee->position_id = $validated['position_id'];

        // Upload CV
        if ($request->hasFile('cv')) {
            $file = $request->file('cv');

            $storedPath = $file->store('files');

            $employee->original_filename = $file->getClientOriginalName();
            $employee->encrypted_filename = basename($storedPath);
        }

        $employee->save();

        return redirect()->route('employees.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $pageTitle = 'Employee Detail';

        $employee = Employee::with('position')->findOrFail($id);

        return view('employee.show', compact(
            'pageTitle',
            'employee'
        ));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $pageTitle = 'Edit Employee';

        $employee = Employee::findOrFail($id);

        $positions = Position::all();

        return view('employee.edit', compact(
            'pageTitle',
            'employee',
            'positions'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $employee = Employee::findOrFail($id);

        $validated = $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'nullable|string|max:255',
            'email' => 'required|email|unique:employees,email,' . $id,
            'age' => 'required|integer|min:1',
            'position_id' => 'required|exists:positions,id',
            'cv' => 'nullable|file|mimes:pdf|max:2048',
        ]);

        $employee->firstname = $validated['firstname'];
        $employee->lastname = $validated['lastname'] ?? null;
        $employee->email = $validated['email'];
        $employee->age = $validated['age'];
        $employee->position_id = $validated['position_id'];

        // Replace CV if a new file is uploaded
        if ($request->hasFile('cv')) {

            // Delete old CV
            if ($employee->encrypted_filename) {
                Storage::delete(
                    'files/' . $employee->encrypted_filename
                );
            }

            // Store new CV
            $file = $request->file('cv');

            $storedPath = $file->store('files');

            $employee->original_filename = $file->getClientOriginalName();
            $employee->encrypted_filename = basename($storedPath);
        }

        $employee->save();

        return redirect()->route('employees.index');
    }

    /**
     * Download employee CV.
     */
    public function downloadFile(string $employeeId)
    {
        $employee = Employee::findOrFail($employeeId);

        if (!$employee->encrypted_filename) {
            abort(404, 'CV file not found.');
        }

        $path = 'files/' . $employee->encrypted_filename;

        if (!Storage::exists($path)) {
            abort(404, 'CV file not found.');
        }

        $downloadFilename = Str::lower(
            $employee->firstname . '_' .
            $employee->lastname . '_cv.pdf'
        );

        return Storage::download($path, $downloadFilename);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $employee = Employee::findOrFail($id);

        // Delete employee CV before deleting employee data
        if ($employee->encrypted_filename) {
            Storage::delete(
                'files/' . $employee->encrypted_filename
            );
        }

        $employee->delete();

        return redirect()->route('employees.index');
    }
}
