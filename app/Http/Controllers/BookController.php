<?php

namespace App\Http\Controllers;

use App\Models\book;
use App\Models\Post;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        // $books = Book::all();
        $books = Book::with('post')->get();
        return view('viweproduct',compact('books'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $post = Post::all();
        return view('addproduct',compact('post'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        if($request->hasFile('Image')){
            $imgName= time().'.'.$request->Image->extension();
            $request->Image->move(public_path('Image'),$imgName);
        }
        Book::create([
            'Title'=>$request->Title,
            'Description'=>$request->Description,
            'Price'=>$request->Price,
            'Image'=>$imgName,
            'post_id'=>$request->post_id,
        ]);
        return redirect()->route('book.create');
    }

    /**
     * Display the specified resource.
     */
    public function show(book $book)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(book $book)
    {
        //
        return view('editimage',compact('book'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, book $book)
    {
        //
        if($request->hasFile('Image')){
            $imgName= time().'.'.$request->Image->extension();
            $request->Image->move(public_path('Image'),$imgName);
            $book->image = $imgName;
        }
       $book->update([
            'Title'=>$request->Title,
            'Description'=>$request->Description,
            'Price'=>$request->Price,
        ]);
        return redirect()->route('book.index');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(book $book)
    {
        //
        $book->delete();
        return redirect()->route('book.index');
    }
// For user 
    public function userindex()
    {
        //
        // $books = Book::all();
        $books = Book::with('post')->get();
        return view('shop',compact('books'));
    }
// For user 

}
