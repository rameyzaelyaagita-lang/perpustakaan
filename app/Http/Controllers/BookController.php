<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookController extends Controller
{
    // ===============================
    // INDEX (Tampilkan + Search Buku)
    // ===============================
    public function index(Request $request)
    {
        $query = Book::query();

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('author', 'like', '%' . $request->search . '%')
                  ->orWhere('publisher', 'like', '%' . $request->search . '%');
            });
        }

        $books = $query->latest()->get();

        return view('books.index', compact('books'));
    }

    // ===============================
    // CREATE
    // ===============================
    public function create()
    {
        return view('books.create');
    }

    // ===============================
    // STORE
    // ===============================
    public function store(Request $request)
    {
        $request->validate([
            'book_code' => 'required|string|max:50',
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publisher' => 'required|string|max:255',
            'year' => 'required|digits:4',
        ]);

        Book::create([
            'book_code' => $request->book_code,
            'title' => $request->title,
            'author' => $request->author,
            'publisher' => $request->publisher,
            'year' => $request->year,
            'is_borrowed' => false,
        ]);

        return redirect()->route('books.index')
            ->with('success', 'Book berhasil ditambahkan');
    }

    // ===============================
    // EDIT
    // ===============================
    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    // ===============================
    // UPDATE
    // ===============================
    public function update(Request $request, Book $book)
    {
        $request->validate([
            'book_code' => 'required|string|max:50',
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publisher' => 'required|string|max:255',
            'year' => 'required|digits:4',
        ]);

        $book->update([
            'book_code' => $request->book_code,
            'title' => $request->title,
            'author' => $request->author,
            'publisher' => $request->publisher,
            'year' => $request->year,
        ]);

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil diperbarui');
    }

    // ===============================
    // BORROW
    // ===============================
    public function borrow(Book $book)
    {
        Transaction::create([
            'user_id'     => Auth::id(),
            'book_id'     => $book->id,
            'borrowed_at' => now(),
            'status'      => 'borrowed',
        ]);

        $book->update([
            'is_borrowed' => true,
        ]);

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil dipinjam');
    }

    // ===============================
    // DELETE
    // ===============================
    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()->route('books.index')
            ->with('success', 'Book berhasil dihapus');
    }
}