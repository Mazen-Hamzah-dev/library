<?php

namespace App\Http\Controllers;

use App\ResponseHelper;
use Illuminate\Http\Request;
use App\Models\Author;

class AuthorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $authors = Author::all();
        return ResponseHelper::success('جميع المؤلفين', $authors);
    }

    
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'author_name' => 'required|max:70|unique:authors'
        ]);
        $author = new Author();
        $author->author_name = $request->author_name;
        $author->save();
        return ResponseHelper::success("تمت إضافة المؤلف", $author);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'author_name' => "required|max:70|unique:authors,author_name,$id"
        ]);

        $author = Author::find($id);
        $author->author_name = $request->author_name;
        $author->save();
        return ResponseHelper::success("تم تعديل المؤلف", $author);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $author = Author::find($id);
        $author->delete();
        return ResponseHelper::success("تمت حذف المؤلف", $author);
    }
}
