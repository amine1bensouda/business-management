<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class EmployeeController extends Controller
{
    /**
     * Display a listing of employees
     */
    public function index(Request $request)
    {
        $query = Employee::query();

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by department
        if ($request->has('department')) {
            $query->where('department', $request->department);
        }

        // Filter by employment type
        if ($request->has('employment_type')) {
            $query->where('employment_type', $request->employment_type);
        }

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('position', 'like', "%{$search}%");
            });
        }

        // Sort
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $employees = $query->paginate(15);

        return view('employees.index', compact('employees'));
    }

    /**
     * Show the form for creating a new employee
     */
    public function create()
    {
        return view('employees.create');
    }

    /**
     * Store a newly created employee
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email',
            'phone' => 'nullable|string|max:20',
            'birth_date' => 'nullable|date',
            'hire_date' => 'required|date',
            'position' => 'required|string|max:255',
            'department' => 'nullable|string|max:255',
            'salary' => 'required|numeric|min:0',
            'employment_type' => 'required|in:full_time,part_time,contract,intern',
            'status' => 'sometimes|in:active,inactive,terminated',
            'address' => 'nullable|string',
            'social_security_number' => 'nullable|string|max:20',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $employee = Employee::create($request->all());

        return redirect()->route('employees.index')
            ->with('success', 'Employé créé avec succès.');
    }

    /**
     * Display the specified employee
     */
    public function show(Employee $employee)
    {
        $employee->load('salaries');
        return view('employees.show', compact('employee'));
    }

    /**
     * Show the form for editing the specified employee
     */
    public function edit(Employee $employee)
    {
        return view('employees.edit', compact('employee'));
    }

    /**
     * Update the specified employee
     */
    public function update(Request $request, Employee $employee)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'sometimes|string|max:255',
            'last_name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:employees,email,' . $employee->id,
            'phone' => 'nullable|string|max:20',
            'birth_date' => 'nullable|date',
            'hire_date' => 'sometimes|date',
            'position' => 'sometimes|string|max:255',
            'department' => 'nullable|string|max:255',
            'salary' => 'sometimes|numeric|min:0',
            'employment_type' => 'sometimes|in:full_time,part_time,contract,intern',
            'status' => 'sometimes|in:active,inactive,terminated',
            'address' => 'nullable|string',
            'social_security_number' => 'nullable|string|max:20',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $employee->update($request->all());

        return redirect()->route('employees.index')
            ->with('success', 'Employé mis à jour avec succès.');
    }

    /**
     * Remove the specified employee
     */
    public function destroy(Employee $employee)
    {
        if ($employee->status === 'active') {
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot delete active employee. Please change status first.'
                ], 403);
            }
            return redirect()->back()
                ->with('error', 'Impossible de supprimer un employé actif. Veuillez changer le statut d\'abord.');
        }

        $employee->delete();

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Employé supprimé avec succès.'
            ]);
        }

        return redirect()->route('employees.index')
            ->with('success', 'Employé supprimé avec succès.');
    }

    /**
     * Change employee status
     */
    public function changeStatus(Request $request, Employee $employee)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:active,inactive,terminated'
        ]);

        if ($validator->fails()) {
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }
            return redirect()->back()
                ->withErrors($validator);
        }

        $employee->update(['status' => $request->status]);

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Statut de l\'employé mis à jour avec succès.',
                'data' => $employee
            ]);
        }

        return redirect()->back()
            ->with('success', 'Statut de l\'employé mis à jour avec succès.');
    }
}