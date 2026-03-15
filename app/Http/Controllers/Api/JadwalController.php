<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use Illuminate\Http\Request;
use App\Http\Resources\JadwalResource;
use Illuminate\Support\Facades\Validator;
class JadwalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $jadwal = Jadwal::all();
    return JadwalResource::collection($jadwal);
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $validator = Validator::make($request->all(),[
            'guru_id'=>'required|exists:table_guru,id',
            'mapel_id'=>'required|exists:mapel,id',
            'kelas_id'=>'required|exists:kelas,id'
        ]);

        if($validator->fails()){
            return response()->json($validator->errors(),422);
        }

        $jadwal = Jadwal::create($request->all());

        return response()->json($jadwal,201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
{
    $jadwal = Jadwal::findOrFail($id);
    return new JadwalResource($jadwal);
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Jadwal $jadwal)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Jadwal $jadwal)
    {
        //
    }
}
