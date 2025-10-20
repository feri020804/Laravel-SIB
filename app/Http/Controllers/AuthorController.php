<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class AuthorController extends Controller
{
    public function index() {
        $authors =Author::all();


        if($authors->isEmpty()) {
            return response()->json([
                "success" => true,
                "message" => "Resource data not found"
            ], 200);
        }
        
        return response()->json([
            "success" => true,
            "message" => "get all resource",
            "data" => $authors,
        ]);
    }

    public function store(Request $request) {
        // validator
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'photo' => 'required|image|mimes:jpeg,jpg,png|max:2048',
            'bio' => 'required|string'
        ]);


        // cek validator 
        if ($validator->fails()) {
            return response()->json([
                'success' => true,
                'message' => $validator()->errors()
            ], 422);
        }

        // image
        $image = $request->file('photo');
        $image->store('authors', 'public');

        // inser data
        $author = Author::create([
            'name' => $request->name,
            'photo' => $image->hashName(),
            'bio' => $request->bio,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Resource added succesfully',
            'data' => $author,
        ], 201);

    }

    public function show(string $id) {
        $author = Author::find($id);

        if(!$author) {
            return response()->json([
                'success' => false,
                'message' => 'resource not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Get detail resource',
            'data' => $author,
        ], 200);
    }

    public function update(string $id, Request $request) {
        // mencari data 
        $author = Author::find($id);

        if (!$author) {
            return response()->json([
                'success' => false,
                'message' => 'Resource not found'
            ],404);
        }

        // validator 
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'photo' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'bio' => 'required|string',
        ]);

        if($validator->fails()){
            return response()->json([
                'success' => true,
                'message' => $validator->errors(),
            ],422);
        }

        // sipakan data 
        $data = [
            'name' => $request->name,
            'bio' => $request->bio,
        ];

        // handle data image
        if ($request->hasFile('photo')) {
            $image = $request->file('photo');
            $image->store('books', 'public');

            if($author){
                Storage::disk('authors')->delete('books/' . $author->photo);
            }

            $data['photo'] = $image->hashName();
        }

        $author->update($data);
        return response()->json([
            'success' => true,
            'message' => 'Resource update successfully'
        ], 200);
    }

    public function destroy(string $id) {
        $author = Author::find($id);

        if(!$author){
            return response()->json([
                'success' => true,
                'massage' => 'Resource not found'
            ], 404);
        }

        if ($author->photo){
            Storage::disk('public')->delete('authors/' . $author->photo);
        }
        $author->delete();

        return response()->json([
            'success' => true,
            'massage' => 'Resource delete successfully'
        ], 200);
    }
}
