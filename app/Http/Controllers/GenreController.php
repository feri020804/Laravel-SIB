<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class GenreController extends Controller
{
    public function index() {
        $genres = Genre::all();

        if($genres->isEmpty()) {
            return response()->json([
                "succes" => true,
                "message" => "resource data not found",
            ], 200);
        }
        
        return response()->json([
            "succes" => true,
            "message" => "get all resource",
            "data" => $genres,
        ], 200);
    }

    public function store(Request $request) {
        // validator
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'description' => 'required|string',
        ]);

        // cek validator
        if ($validator->fails()) {
            return response()->json([
                'success' => true,
                'message' => $validator->errors(),
            ], 422);
        }

        // insert data
        $genre = Genre::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Resource added succesfully',
            'data' => $genre,
        ], 201);
    }
}
