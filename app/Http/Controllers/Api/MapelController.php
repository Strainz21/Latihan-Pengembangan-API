<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mapel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Resources\MapelResource;
class MapelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Mapel::with('jadwal')->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $validator = Validator::make($request->all(),[
            'nama_mapel'=>'required'
        ]);

        if($validator->fails()){
            return response()->json($validator->errors(),422);
        }

        $mapel = Mapel::create($request->all());

        return response()->json($mapel,201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
{
    $mapel = Mapel::findOrFail($id);
    return new MapelResource($mapel);
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Mapel $mapel)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Mapel $mapel)
    {
        //
    }
}
