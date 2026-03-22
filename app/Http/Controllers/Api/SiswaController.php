<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Illuminate\Http\Request;
use App\Http\Resources\SiswaResource;
use Illuminate\Support\Facades\Validator;
class SiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Siswa::with('kelas')->get();
        return SiswaResource::collection($siswa);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $validator = Validator::make($request->all(),[
            'nama'=>'required',
            'kelas_id'=>'required|exists:kelas,id',
            'mapel_id' => 'required|exists:mapel, id'
        ]);

        if($validator->fails()){
            return response()->json($validator->errors(),422);
        }

        $siswa = Siswa::create($request->all());

        return response()->json($siswa,201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
{
    $siswa = Siswa::findOrFail($id);
    return new SiswaResource($siswa);
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Siswa $siswa)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Siswa $siswa)
    {
        //
    }
}
