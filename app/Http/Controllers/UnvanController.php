<?php

namespace App\Http\Controllers;

use App\Models\Unvan;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class UnvanController extends Controller
{
    public function index()
    {
        return Unvan::paginate(15);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'unvan_adi' => ['required', 'string', 'max:150'],
        ]);

        $unvan = Unvan::create($data);
        return response()->json($unvan, Response::HTTP_CREATED);
    }

    public function show(Unvan $unvan)
    {
        return $unvan;
    }

    public function update(Request $request, Unvan $unvan)
    {
        $data = $request->validate([
            'unvan_adi' => ['sometimes', 'string', 'max:150'],
        ]);

        $unvan->update($data);
        return $unvan;
    }

    public function destroy(Unvan $unvan)
    {
        $unvan->delete();
        return response()->noContent();
    }
}
