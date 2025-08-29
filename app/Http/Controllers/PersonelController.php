<?php

namespace App\Http\Controllers;

use App\Models\Personel;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PersonelController extends Controller
{
    public function index()
    {
        return Personel::with(['birim', 'unvan'])->paginate(15);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'adi_soyadi' => ['required', 'string', 'max:150'],
            'unvan_id' => ['required', 'integer', 'exists:unvanlar,id'],
            'birim_id' => ['required', 'integer', 'exists:birimler,id'],
            'notlar' => ['nullable', 'string'],
        ]);

        $personel = Personel::create($data);
        return response()->json($personel->load(['birim', 'unvan']), Response::HTTP_CREATED);
    }

    public function show(Personel $personel)
    {
        return $personel->load(['birim', 'unvan']);
    }

    public function update(Request $request, Personel $personel)
    {
        $data = $request->validate([
            'adi_soyadi' => ['sometimes', 'string', 'max:150'],
            'unvan_id' => ['sometimes', 'integer', 'exists:unvanlar,id'],
            'birim_id' => ['sometimes', 'integer', 'exists:birimler,id'],
            'notlar' => ['sometimes', 'nullable', 'string'],
        ]);

        $personel->update($data);
        return $personel->load(['birim', 'unvan']);
    }

    public function destroy(Personel $personel)
    {
        $personel->delete();
        return response()->noContent();
    }
}
