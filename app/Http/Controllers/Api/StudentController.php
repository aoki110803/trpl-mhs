<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StudentController extends Controller
{
    // ── GET /api/student ─────────────────────────────
    public function index()
    {
        $data = Student::orderBy('nim', 'asc')->paginate(10);

        return response()->json([
            'status'  => true,
            'message' => 'Data ditemukan',
            'data'    => $data,
        ], 200);
    }

    // ── GET /api/student/{id} ─────────────────────────
    public function show(string $id)
    {
        $data = Student::find($id);

        if ($data) {
            return response()->json([
                'status'  => true,
                'message' => 'Data ditemukan',
                'data'    => $data,
            ], 200);
        }

        return response()->json([
            'status'  => false,
            'message' => 'Data tidak ditemukan',
        ], 404);
    }

    // ── POST /api/student ────────────────────────────
    public function store(Request $request)
    {
        $rules = [
            'nim'   => 'required',
            'nama'  => 'required',
            'prodi' => 'required',
            'tanggal_lahir' => 'date|nullable',
            'email' => 'email|nullable',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Gagal simpan data',
                'data'    => $validator->errors(),
            ], 422);
        }

        $student = new Student;
        $student->nim           = $request->nim;
        $student->nama          = $request->nama;
        $student->prodi         = $request->prodi;
        $student->tanggal_lahir = $request->tanggal_lahir;
        $student->email         = $request->email;
        $student->alamat        = $request->alamat;
        $student->save();

        return response()->json([
            'status'  => true,
            'message' => 'Sukses menyimpan data',
        ], 201);
    }

    // ── PUT /api/student/{id} ─────────────────────────
    public function update(Request $request, string $id)
    {
        $student = Student::find($id);

        if (empty($student)) {
            return response()->json([
                'status'  => false,
                'message' => 'Data tidak ditemukan',
            ], 404);
        }

        $rules = [
            'nim'   => 'required',
            'nama'  => 'required',
            'prodi' => 'required',
            'tanggal_lahir' => 'date|nullable',
            'email' => 'email|nullable',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Gagal update data',
                'data'    => $validator->errors(),
            ], 422);
        }

        $student->nim           = $request->nim;
        $student->nama          = $request->nama;
        $student->prodi         = $request->prodi;
        $student->tanggal_lahir = $request->tanggal_lahir;
        $student->email         = $request->email;
        $student->alamat        = $request->alamat;
        $student->save();

        return response()->json([
            'status'  => true,
            'message' => 'Sukses update data',
        ], 200);
    }

    // ── DELETE /api/student/{id} ──────────────────────
    public function destroy(string $id)
    {
        $student = Student::find($id);

        if (empty($student)) {
            return response()->json([
                'status'  => false,
                'message' => 'Data tidak ditemukan',
            ], 404);
        }

        $student->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Sukses hapus data',
        ], 200);
    }
}