<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Http\Resources\BookResource;
use App\ResponseHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $books = Book::with('category')->get();
        //return view('books.index', compact('books'));
        return ResponseHelper::success(' جميع الكتب', $books);
    }


    /**
     * Store a newly created resource in storage.
     */
   
    public function store(StoreBookRequest $request)
    {
        //  return $request->all();
        $book = Book::create($request->all());

        if ($request->hasFile('cover')){
            $file = $request->file('cover');
            $filename = "$request->ISBN." . $file->extension();
            Storage::putFileAs('book-images', $file ,$filename );
            $book->cover = $filename;
            $book->save();
        }
        return ResponseHelper::success("تمت إضافة الكتاب", $book);
    }
  
    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
            //
    }


    /**
     * Update the specified resource in storage.
     */
 
     public function update(UpdateBookRequest $request, Book $book)
     {
         $book->update($request->all());
         return ResponseHelper::success("تمت تعديل الكتاب", $book);
 
     }
    
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $book = Book::findOrFail($id) ;
        $book->delete();
        return ResponseHelper::success('تم حذف الكتاب بنجاح', $book);
    }
    
}
