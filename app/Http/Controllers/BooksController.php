<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use  App\Models\Book;

class BooksController extends Controller
{
    public function show(Request $request) {
      $booksList=Book::all();


      return view("issuedBooks",compact('booksList'));
    }
}
