<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function __construct()
    {
        $this->middleware('checkauth');
    }

    public function index()
    {
        $employees = Employee::latest()->paginate(10);
        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required',
            'prenom' => 'required',
            'email' => 'required|email|unique:employees',
            'telephone' => 'required',
            'poste' => 'required',
            'departement' => 'required',
            'date_embauche' => 'required|date',
            'salaire' => 'required|numeric|min:0|max:9999999999'
        ]);

        Employee::create($request->all());
        return redirect()->route('employees.index')
            ->with('success', 'Employé ajouté avec succès.');
    }

    public function edit(Employee $employee)
    {
        return view('employees.edit', compact('employee'));
    }

    public function update(Request $request, Employee $employee)
    {
        $request->validate([
            'nom' => 'required',
            'prenom' => 'required',
            'email' => 'required|email|unique:employees,email,'.$employee->id,
            'telephone' => 'required',
            'poste' => 'required',
            'departement' => 'required',
            'date_embauche' => 'required|date',
            'salaire' => 'required|numeric|min:0|max:9999999999'
        ]);

        $employee->update($request->all());
        return redirect()->route('employees.index')
            ->with('success', 'Employé mis à jour avec succès.');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();
        return redirect()->route('employees.index')
            ->with('success', 'Employé supprimé avec succès.');
    }
} 