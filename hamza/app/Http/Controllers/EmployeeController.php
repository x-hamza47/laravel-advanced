<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $emps = Employee::paginate(10);
        $emps = Employee::all();
        return view('index',compact('emps'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $employee = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:employees,email',
            'department' => 'required|in:HR,QA,Networking,Development',
            'salary' => 'required|numeric|min:0',
            'city' => 'required|in:Karachi,Lahore,Islamabad'
        ]);

        Employee::create([
            'employee_name' => $employee['name'],
            'email' => $employee['email'],
            'department' => $employee['department'],
            'salary' => $employee['salary'],
            'city' => $employee['city'],
        ]);

        return redirect()->route('employee.index')->with('success', 'Employee added Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $employee = Employee::find($id);
        return view('view', compact('employee'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $employee = Employee::find($id);
        return view('edit', compact('employee'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:employees,email,' . $id . ',employee_id',
            'department' => 'required|in:HR,QA,Networking,Development',
            'salary' => 'required|numeric|min:0',
            'city' => 'required|in:Karachi,Lahore,Islamabad'
        ]);

        $employee = Employee::find($id);
        $employee->update([
            'employee_name' => $validated['name'],
            'email' => $validated['email'],
            'department' => $validated['department'],
            'salary' => $validated['salary'],
            'city' => $validated['city'],
        ]);

        return redirect()->route('employee.index')->with('success', 'Employee updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Employee::destroy($id);
        return redirect()->route('employee.index')->with('success', 'Employee Deleted Successfully');
    }
}
