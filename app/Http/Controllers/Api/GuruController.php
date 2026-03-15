<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use App\Http\Resources\GuruResource;

class GuruController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $guru = Guru::all();
    return GuruResource::collection($guru);
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
    'user_id' => 'required|exists:users,id',
    'nip' => 'nullable|unique:guru,nip',
    'nama' => 'required|string|max:100',
    'gender' => 'required|in:laki-laki,perempuan',
    'email' => 'required|email|unique:guru,email'
]);
    }

    /**
     * Display the specified resource.
     */
   public function show($id)
{
    $guru = Guru::findOrFail($id);
    return new GuruResource($guru);
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Guru $guru)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Guru $guru)
    {
        //
    }
}
