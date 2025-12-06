<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Http\Resources\BookResource;
use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::latest()->paginate(10);
        return BookResource::collection($books);
    }

    public function store(StoreBookRequest $request)
    {
        $book = Book::create($request->validated());
        
        return (new BookResource($book))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Book $book) // Route model binding
    {
        return new BookResource($book);
    }

    public function update(UpdateBookRequest $request, Book $book)
    {
        $book->update($request->validated());
        
        return new BookResource($book);
    }

    public function destroy(Book $book)
    {
        $book->delete();
        
        return response()->json([
            'status' => true,
            'message' => 'Buku berhasil dihapus'
        ], 200);
    }
}