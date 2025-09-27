<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Attendance;

class AttendanceController extends Controller
{
    // GET /api/attendances
    public function index(Request $request)
    {
        // Bisa filter by tanggal atau karyawan
        $query = Attendance::with('employee');

        if ($request->has('date')) {
            $query->where('date', $request->date);
        }

        if ($request->has('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        return response()->json($query->get());
    }

    // POST /api/attendances
    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'date'        => 'required|date',
            'status'      => 'required|in:hadir,izin,sakit,alfa',
        ]);

        // Cek double absensi
        $exists = Attendance::where('employee_id', $request->employee_id)
            ->where('date', $request->date)
            ->exists();

        if ($exists) {
            return response()->json(['error' => 'Absensi sudah tercatat'], 400);
        }

        $attendance = Attendance::create($request->all());

        return response()->json($attendance, 201);
    }

    // GET /api/attendances/{id}
    public function show($id)
    {
        $attendance = Attendance::with('employee')->findOrFail($id);
        return response()->json($attendance);
    }

    // PUT /api/attendances/{id}
    public function update(Request $request, $id)
    {
        $attendance = Attendance::findOrFail($id);

        $request->validate([
            'status' => 'required|in:hadir,izin,sakit,alfa',
        ]);

        $attendance->update($request->all());

        return response()->json($attendance);
    }

    // DELETE /api/attendances/{id}
    public function destroy($id)
    {
        $attendance = Attendance::findOrFail($id);
        $attendance->delete();

        return response()->json(null, 204);
    }
}
