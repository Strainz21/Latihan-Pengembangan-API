<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use Illuminate\Http\Request;
use App\Http\Resources\KelasResource;
use Illuminate\Support\Facades\Validator;
class KelasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Kelas::with('siswa','jadwal')->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $validator = Validator::make($request->all(),[
            'nama_kelas'=>'required'
        ]);

        if($validator->fails()){
            return response()->json($validator->errors(),422);
        }

        $kelas = Kelas::create($request->all());

        return response()->json($kelas,201);
    }

    /**
     * Display the specified resource.
     */
   public function show($id)
{
    $kelas = Kelas::findOrFail($id);
    return new KelasResource($kelas);
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kelas $kelas)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kelas $kelas)
    {
        //
    }
}
