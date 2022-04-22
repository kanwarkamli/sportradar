<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Author;

class AuthorBookController extends Controller
{
    public function index()
    {
        return view('form');
    }

    public function view()
    {
        $books = Book::with('author')->paginate(10);

        return view('view', compact('books'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'address' => 'required',
            'age' => 'required|numeric',
            'title' => 'required',
            'release_date' => 'required|date_format:m/d/Y',
        ]);

        $author = new Author;
        $author->name = $request->name;
        $author->address = $request->address;
        $author->age = $request->age;
        $author->save();

        $book = new Book;
        $book->author_id = $author->id;
        $book->name = $request->title;
        $book->release_date = Carbon::createFromFormat('m/d/Y', $request->release_date)->toDateTimeString();
        $book->save();

        return redirect('form')->with('success', 'Form Data Has Been Inserted');
    }
}
