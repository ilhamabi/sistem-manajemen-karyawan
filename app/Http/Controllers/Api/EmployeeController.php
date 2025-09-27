<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Employee;

class EmployeeController extends Controller
{
     // GET /api/employees
    public function index()
    {
        // ikutkan relasi jabatan
        return response()->json(Employee::with('position')->get());
    }

    // POST /api/employees
    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string',
            'email'      => 'required|email|unique:employees,email',
            'phone'      => 'required|string',
            'address'    => 'required|string',
            'position_id'=> 'required|exists:positions,id',
        ]);

        $employee = Employee::create($request->all());

        return response()->json($employee, 201);
    }

    // GET /api/employees/{id}
    public function show($id)
    {
        $employee = Employee::with('position')->findOrFail($id);
        return response()->json($employee);
    }

    // PUT /api/employees/{id}
    public function update(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);

        $request->validate([
            'name'       => 'required|string',
            'email'      => 'required|email|unique:employees,email,' . $id,
            'phone'      => 'required|string',
            'address'    => 'required|string',
            'position_id'=> 'required|exists:positions,id',
        ]);

        $employee->update($request->all());

        return response()->json($employee);
    }

    // DELETE /api/employees/{id}
    public function destroy($id)
    {
        $employee = Employee::findOrFail($id);
        $employee->delete();

        return response()->json(null, 204);
    }
}
