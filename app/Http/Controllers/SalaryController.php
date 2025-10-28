<?php

namespace App\Http\Controllers;

use App\Models\Salary;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class SalaryController extends Controller
{
    /**
     * Display a listing of salaries
     */
    public function index(Request $request)
    {
        $query = Salary::with('employee');

        // Filter by employee
        if ($request->has('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        // Filter by payment method
        if ($request->has('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        // Date range filter
        if ($request->has('date_from')) {
            $query->where('payment_date', '>=', $request->date_from);
        }
        if ($request->has('date_to')) {
            $query->where('payment_date', '<=', $request->date_to);
        }

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->whereHas('employee', function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%");
            });
        }

        $salaries = $query->orderBy('payment_date', 'desc')->paginate(15);
        $employees = Employee::where('status', 'active')->get();

        return view('salaries.index', compact('salaries', 'employees'));
    }

    /**
     * Show the form for creating a new salary
     */
    public function create(Request $request)
    {
        $employees = Employee::where('status', 'active')->get();
        $selectedEmployeeId = $request->get('employee_id');

        return view('salaries.create', compact('employees', 'selectedEmployeeId'));
    }

    /**
     * Store a newly created salary
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'employee_id' => 'required|exists:employees,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'payment_method' => 'required|string|in:cash,bank_transfer,check,credit_card,other',
            'reference' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Calculer les valeurs manquantes
        $baseSalary = $request->amount; // Utiliser amount comme base_salary
        $bonus = $request->bonus ?? 0;
        $overtime = $request->overtime ?? 0;
        $deductions = $request->deductions ?? 0;
        $netSalary = $baseSalary + $bonus + $overtime - $deductions;
        
        $salary = Salary::create([
            'employee_id' => $request->employee_id,
            'amount' => $request->amount,
            'payment_date' => $request->payment_date,
            'payment_method' => $request->payment_method,
            'reference' => $request->reference,
            'notes' => $request->notes,
            'base_salary' => $baseSalary,
            'bonus' => $bonus,
            'overtime' => $overtime,
            'deductions' => $deductions,
            'net_salary' => $netSalary,
            'status' => 'pending'
        ]);

        return redirect()->route('salaries.index')
            ->with('success', 'Salaire enregistré avec succès.');
    }

    /**
     * Display the specified salary
     */
    public function show(Salary $salary)
    {
        $salary->load('employee');
        return view('salaries.show', compact('salary'));
    }

    /**
     * Show the form for editing the specified salary
     */
    public function edit(Salary $salary)
    {
        $employees = Employee::where('status', 'active')->get();
        return view('salaries.edit', compact('salary', 'employees'));
    }

    /**
     * Update the specified salary
     */
    public function update(Request $request, Salary $salary)
    {
        $validator = Validator::make($request->all(), [
            'employee_id' => 'required|exists:employees,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'payment_method' => 'required|string|in:cash,bank_transfer,check,credit_card,other',
            'reference' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $salary->update($request->all());

        return redirect()->route('salaries.index')
            ->with('success', 'Salaire mis à jour avec succès.');
    }

    /**
     * Remove the specified salary
     */
    public function destroy(Salary $salary)
    {
        $salary->delete();

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Salaire supprimé avec succès.'
            ]);
        }

        return redirect()->route('salaries.index')
            ->with('success', 'Salaire supprimé avec succès.');
    }
}