<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Keuangan;
use Illuminate\Support\Facades\Validator;

class KeuanganController extends Controller
{
    public function index(){
        $data = Keuangan::orderBy('id', 'desc')->get();
        return response()->json([
            'success' => true,
            'message' => 'List Data Keuangan',
            'data'    => $data
        ], 200);
    }

    public function store(Request $request){
        $validator = Validator::make($request->all(), [
            'bulan' => 'required',
            'pemasukan' => 'required|numeric',
            'pengeluaran' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation Error.',
                'data'    => $validator->errors()
            ], 422);
        }

        $keuangan = Keuangan::create([
            'bulan' => $request->bulan,
            'pemasukan' => $request->pemasukan,
            'pengeluaran' => $request->pengeluaran,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data Keuangan Created',
            'data'    => $keuangan
        ], 201);
    }

    // buat saja function baru untuk tersambung ke multi platform lewat sini

}
