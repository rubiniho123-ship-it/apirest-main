<?php

namespace Modules\Establishment\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Brick\Math\BigInteger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Establishment\App\Http\Requests\EstablishmentRequest;
use Modules\Establishment\App\Models\Establishment;

class EstablishmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $establishments = Establishment::where('active', true)->get();
        return response()->json($establishments);
        // return view('establishment::index');
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(EstablishmentRequest $request)
    {
        try {
            $establishment = new Establishment();
            $establishment->description = $request->description;
            $establishment->country_id = $request->country_id;
            $establishment->department_id = $request->department_id;
            $establishment->province_id = $request->province_id;
            $establishment->district_id = $request->district_id;
            $establishment->address = $request->address;
            $establishment->email = $request->email;
            $establishment->telephone = $request->telephone;
            $establishment->code = $request->code;
            $establishment->active = $request->active;


            $establishment->save();

            return response()->json([
                'success' => true,
                'message' => 'Establecimiento creado exitosamente',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear el establecimiento',
                'error' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        $establishment = Establishment::find($id);
        return response()->json($establishment);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            Establishment::where('id', $id)->update([
                'description' => $request->description,
                'country_id' => $request->country_id,
                'department_id' => $request->department_id,
                'province_id' => $request->province_id,
                'district_id' => $request->district_id,
                'address' => $request->address,
                'email' => $request->email,
                'telephone' => $request->telephone,
                'code' => $request->code,
                'active' => $request->active
            ]);
            return response()->json([
                'success' => true,
                'message' => 'Establecimiento actualizado exitosamente',
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar el establecimiento',
                'error' => $th->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $establishment = Establishment::find($id);
            $establishment->active = false;
            $establishment->save(); //logico

            //fisico
            // $establishment->delete();
            return response()->json([
                'success' => true,
                'message' => 'Establecimiento eliminado exitosamente',
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar el establecimiento',
                'error' => $th->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
