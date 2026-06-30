<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class CategoryController extends Controller
{
    // Menampilkan daftar kategori dengan filter dan pagination
    public function index(Request $request): View
    {
        // Ambil parameter filter tipe dari request (income/expense)
        $type = $request->input('type');

        // Query kategori dengan filter dan sorting
        $categories = Category::query()
            // Filter berdasarkan tipe jika valid (income atau expense)
            ->when(
                in_array($type, ['income', 'expense'], true),
                fn($query) => $query->where('type', $type)
            )
            // Urutkan berdasarkan tipe terlebih dahulu
            ->orderBy('type')
            // Kemudian urutkan berdasarkan nama
            ->orderBy('name')
            // Pagination 10 item per halaman
            ->paginate(10)->withQueryString();

        // Tampilkan view dengan data kategori dan filter
        return view('categories.index', compact('categories', 'type'));
    }

    // Menampilkan form untuk membuat kategori baru
    public function create(): View
    {
        return view('categories.create');
    }

    // Menyimpan kategori baru ke database
    public function store(Request $request): RedirectResponse
    {
        // Validasi input dari form
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'], // Nama kategori wajib, maksimal 100 karakter
            'type' => ['required', 'in:income,expense'], // Tipe hanya boleh income atau expense
            'description' => ['nullable', 'string'], // Deskripsi opsional
        ]);

        // Simpan kategori baru ke database
        Category::create($validated);

        // Redirect ke halaman index dengan pesan sukses
        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    // Menampilkan form edit untuk kategori tertentu
    public function edit(Category $category): View
    {
        // Route model binding otomatis mengambil data kategori berdasarkan ID
        return view('categories.edit', compact('category'));
    }

    // Memperbarui data kategori yang sudah ada
    public function update(Request $request, Category $category): RedirectResponse
    {
        // Validasi input dari form (sama seperti store)
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', 'in:income,expense'],
            'description' => ['nullable', 'string'],
        ]);

        // Update data kategori di database
        $category->update($validated);

        // Redirect ke halaman index dengan pesan sukses
        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    // Menghapus kategori dari database
    public function destroy(Category $category): RedirectResponse
    {
        // Cek apakah kategori sudah digunakan di transaksi
        if ($category->transactions()->exists()) {
            // Jika sudah digunakan, tidak bisa dihapus
            return back()->with('error', 'Kategori tidak bisa dihapus karena sudah dipakai transaksi.');
        }

        // Hapus kategori jika tidak digunakan
        $category->delete();

        // Redirect ke halaman index dengan pesan sukses
        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}