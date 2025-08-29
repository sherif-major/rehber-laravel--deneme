<?php

namespace App\Http\Controllers;

use App\Models\Birim;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class BirimController extends Controller
{
    public function index()
    {
        return Birim::paginate(15);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'birim_adi' => ['required', 'string', 'max:150'],
            'konumu' => ['nullable', 'string', 'max:150'],
        ]);

        $birim = Birim::create($data);
        return response()->json($birim, Response::HTTP_CREATED);
    }

    public function show(Birim $birim)
    {
        return $birim;
    }

    public function update(Request $request, Birim $birim)
    {
        $data = $request->validate([
            'birim_adi' => ['sometimes', 'string', 'max:150'],
            'konumu' => ['sometimes', 'nullable', 'string', 'max:150'],
        ]);

        $birim->update($data);
        return $birim;
    }

    public function destroy(Birim $birim)
    {
        $birim->delete();
        return response()->noContent();
    }
}
