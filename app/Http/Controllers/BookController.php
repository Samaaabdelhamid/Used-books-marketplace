<?php

namespace App\Http\Controllers;
use App\Models\Book;
use App\Models\Category; 

use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
   
    {
       

   $query = Book::with(['user', 'category'])->where('is_sold', false);

    // 2. بنتحقق من وجود كلمة البحث
    if ($request->filled('search')) {
        $search = $request->input('search');
        
        $query->where(function ($q) use ($search) {
            $q->where('title', 'LIKE', '%' . $search . '%')
              ->orWhere('author', 'LIKE', '%' . $search . '%');
        });
    }

    // 3. بنرتب الكتب من الأحدث للأقدم ونقسمهم لصفحات
    $books = $query->latest()->paginate(9)->withQueryString();

    return view('books.index', compact('books'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('books.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

       $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('books', 'public');
        }


        Book::create([
            'title' => $request->title,
            'author' => $request->author,
            'description' => $request->description,
            'price' => $request->price,
            'category_id' => $request->category_id,
            'user_id' => auth()->id(),
            'image' => $imagePath,
        ]);
        return redirect()->route('books.index')->with('success', 'Book listed successfully for sale!.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
        $book->load('user', 'category');
        return view('books.show', compact('book'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Book $book)
    {
        if (auth()->id() !== $book->user_id) {
        abort(403, 'Unauthorized action.');
    }

    $categories = \App\Models\Category::all();
    return view('books.edit', compact('book', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Book $book)
    {
        if (auth()->id() !== $book->user_id) {
        abort(403, 'Unauthorized action.');
    }

    $request->validate([
        'title' => 'required|string|max:255',
        'author' => 'required|string|max:255',
        'description' => 'required|string',
        'price' => 'required|numeric|min:0',
        'category_id' => 'required|exists:categories,id',
        'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    // لو اليوزر رفع صورة جديدة
    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('books', 'public');
        $book->image = $imagePath;
    }

    $book->update([
        'title' => $request->title,
        'author' => $request->author,
        'description' => $request->description,
        'price' => $request->price,
        'category_id' => $request->category_id,
    ]);

    return redirect()->route('books.index')->with('success', 'Book updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        if (auth()->id() !== $book->user_id) {
        abort(403, 'Unauthorized action.');
    }

    $book->delete();

    return redirect()->route('books.index')->with('success', 'Book removed successfully!');
    }



    public function markAsSold(Book $book)
{
    // التأكد إن المستخدم الحالي هو صاحب الكتاب
    if (auth()->id() !== $book->user_id) {
        abort(403, 'Unauthorized action.');
    }

    // تغيير حالة الكتاب إلى تم البيع
    $book->update(['is_sold' => true]);

    return redirect()->route('books.index')->with('success', 'Book marked as sold successfully!');
}
}
