<?php

namespace App\Http\Controllers;
use App\Models\book;
use App\Models\Post;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AllBooksController extends Controller
{
    //
    public function index()
    {
        //
        // $books = Book::all();
        $books = Book::with('post')->get();
        return view('viewBooks',compact('books'));
    }
}
