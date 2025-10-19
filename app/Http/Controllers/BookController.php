<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BookController extends Controller
{
    public function index() {
        $books = Book::all();

        if($books->isEmpty()) {
            return response()->json([
                "succes" => true,
                "message" => "resource data not found",
            ], 200);
        }

        return response()->json([
            "succes" => true,
            "message" => "get all resource",
            "data" => $books,
        ], 200);
    }

    public function store(Request $request) {
        // validator
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:100',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'cover_photo' => 'required|image|mimes:jpeg,jpg,png|max:2048',
            'genre_id' => 'required|exists:genres,id',
            'author_id' => 'required|exists:authors,id',
        ]);

        // cek validator
        if($validator->fails()) {
            return response()->json([
                'success' => true,
                'message' => $validator->errors()
            ], 422);
        }

        // image
        $image = $request->file('cover_photo');
        $image->store('books', 'public');

        // inser data
        $book = Book::create([
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'cover_photo' => $image->hashName(),
            'genre_id' => $request->genre_id,
            'author_id' => $request->author_id,
        ]);

        // response
        return response()->json([
            'success' => true,
            'message' => 'resource added succesfully',
            'data' => $book,
        ], 201); 
    }
}
