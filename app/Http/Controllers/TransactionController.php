<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TransactionController extends Controller
{
    // Daftar ID kategori yang diizinkan untuk staff
    private const STAFF_ALLOWED_CATEGORIES = [1, 2, 4];

    // Mengambil user yang sedang login dengan type safety
    private function currentUser(): User
    {
        $user = Auth::user();
        
        // Pastikan user adalah instance dari User model
        if (!$user instanceof User) {
            abort(401); // Unauthorized jika bukan User
        }

        return $user;
    }

    // Mengambil ID user yang sedang login
    private function currentUserId(): int
    {
        $userId = Auth::id();
        
        // Pastikan userId adalah integer
        if (!is_int($userId)) {
            abort(401); // Unauthorized jika bukan integer
        }

        return $userId;
    }

    // Validasi apakah user berhak mengelola transaksi tertentu
    private function ensureCanManage(Transaction $transaction): void
    {
        $user = $this->currentUser();

        // Owner dapat mengelola semua transaksi
        if ($user->isOwner()) {
            return;
        }

        // Staff hanya dapat mengelola transaksi milik sendiri
        $transactionUserId = (int) $transaction->getAttribute('user_id');
        $currentUserId = (int) $user->getKey();

        if ($transactionUserId !== $currentUserId) {
            abort(403); // Forbidden jika bukan milik user
        }
    }

    // Mengambil daftar kategori yang diizinkan berdasarkan role
    private function getAllowedCategories(): array
    {
        $user = $this->currentUser();
        
        // Query kategori dengan sorting
        $query = Category::query()
            ->orderBy('type')
            ->orderBy('name');

        // Filter kategori untuk staff (hanya kategori tertentu)
        if (!$user->isOwner()) {
            $query->whereIn('id', self::STAFF_ALLOWED_CATEGORIES);
        }

        return $query->get()->all();
    }

    // Validasi apakah user memiliki akses ke kategori tertentu
    private function validateCategoryAccess(int $categoryId): bool
    {
        $user = $this->currentUser();
        
        // Owner memiliki akses ke semua kategori
        if ($user->isOwner()) {
            return true;
        }

        // Staff hanya akses ke kategori yang diizinkan
        return in_array($categoryId, self::STAFF_ALLOWED_CATEGORIES, true);
    }

    // Menampilkan daftar transaksi dengan berbagai filter
    public function index(Request $request): View
    {
        // Ambil semua parameter filter dari request
        $search = $request->filled('q') ? (string) $request->input('q') : null;
        $type = $request->filled('type') ? (string) $request->input('type') : null;
        $categoryId = $request->integer('category_id');
        $start = $request->date('start_date');
        $end = $request->date('end_date');

        $user = $this->currentUser();

        // Query transaksi dengan eager loading dan berbagai filter
        $transactions = Transaction::query()
            // Load relasi kategori dan user untuk menghindari N+1 query
            ->with(['category', 'user'])
            // Filter berdasarkan user jika bukan owner
            ->when(
                !$user->isOwner(),
                fn(Builder $q) => $q->where('user_id', $this->currentUserId())
            )
            // Filter berdasarkan tipe transaksi (income/expense)
            ->when(
                in_array($type, ['income', 'expense'], true),
                fn(Builder $q) => $q->where('type', $type)
            )
            // Filter berdasarkan kategori
            ->when(
                $categoryId > 0,
                fn(Builder $q) => $q->where('category_id', $categoryId)
            )
            // Filter berdasarkan tanggal mulai
            ->when(
                $start !== null,
                fn(Builder $q) => $q->whereDate('transaction_date', '>=', $start)
            )
            // Filter berdasarkan tanggal akhir
            ->when(
                $end !== null,
                fn(Builder $q) => $q->whereDate('transaction_date', '<=', $end)
            )
            // Filter berdasarkan pencarian di deskripsi
            ->when(
                $search !== null && $search !== '',
                fn(Builder $q) => $q->where('description', 'like', "%{$search}%")
            )
            // Urutkan dari yang terbaru
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            // Pagination 10 item per halaman
            ->paginate(10)
            // Pertahankan query string saat berpindah halaman
            ->withQueryString();

        // Tampilkan view dengan data transaksi dan filter
        return view('transactions.index', [
            'transactions' => $transactions,
            'categories' => $this->getAllowedCategories(),
            'q' => $search,
            'type' => $type,
            'categoryId' => $categoryId,
            'startDate' => $request->input('start_date'),
            'endDate' => $request->input('end_date'),
        ]);
    }

    // Menampilkan form untuk membuat transaksi baru
    public function create(Request $request): View
    {
        // Ambil parameter tipe dari URL (untuk pre-fill form)
        $type = $request->filled('type') ? (string) $request->input('type') : null;

        return view('transactions.create', [
            'categories' => $this->getAllowedCategories(),
            'type' => $type,
        ]);
    }

    // Menyimpan transaksi baru ke database
    public function store(Request $request): RedirectResponse
    {
        // Validasi input dari form
        $validated = $request->validate([
            'transaction_date' => ['required', 'date'], // Tanggal transaksi wajib
            'type' => ['required', 'in:income,expense'], // Tipe hanya income atau expense
            'amount' => ['required', 'numeric', 'min:0'], // Jumlah harus angka positif
            'description' => ['required', 'string'], // Deskripsi wajib
            'category_id' => ['required', 'integer', 'exists:categories,id'], // Kategori harus ada di database
        ]);

        // Validasi akses kategori untuk staff
        if (!$this->validateCategoryAccess((int) $validated['category_id'])) {
            return back()
                ->withInput()
                ->withErrors(['category_id' => 'Kategori tidak tersedia untuk akun staff.']);
        }

        // Ambil data kategori untuk validasi tipe
        $category = Category::findOrFail($validated['category_id']);
        
        // Validasi kesesuaian tipe kategori dengan tipe transaksi
        if ($category->type !== $validated['type']) {
            return back()
                ->withInput()
                ->withErrors(['category_id' => 'Kategori tidak sesuai dengan tipe transaksi.']);
        }

        // Tambahkan user_id ke data transaksi
        $validated['user_id'] = $this->currentUserId();

        // Simpan transaksi baru ke database
        Transaction::create($validated);

        // Redirect ke halaman index dengan pesan sukses
        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi berhasil ditambahkan.');
    }

    // Menampilkan form edit untuk transaksi tertentu
    public function edit(Transaction $transaction): View
    {
        // Validasi apakah user berhak mengedit transaksi ini
        $this->ensureCanManage($transaction);

        return view('transactions.edit', [
            'transaction' => $transaction,
            'categories' => $this->getAllowedCategories(),
        ]);
    }

    // Memperbarui data transaksi yang sudah ada
    public function update(Request $request, Transaction $transaction): RedirectResponse
    {
        // Validasi apakah user berhak mengupdate transaksi ini
        $this->ensureCanManage($transaction);

        // Validasi input dari form (sama seperti store)
        $validated = $request->validate([
            'transaction_date' => ['required', 'date'],
            'type' => ['required', 'in:income,expense'],
            'amount' => ['required', 'numeric', 'min:0'],
            'description' => ['required', 'string'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
        ]);

        // Validasi akses kategori untuk staff
        if (!$this->validateCategoryAccess((int) $validated['category_id'])) {
            return back()
                ->withInput()
                ->withErrors(['category_id' => 'Kategori tidak tersedia untuk akun staff.']);
        }

        // Ambil data kategori untuk validasi tipe
        $category = Category::findOrFail($validated['category_id']);
        
        // Validasi kesesuaian tipe kategori dengan tipe transaksi
        if ($category->type !== $validated['type']) {
            return back()
                ->withInput()
                ->withErrors(['category_id' => 'Kategori tidak sesuai dengan tipe transaksi.']);
        }

        // Update data transaksi di database
        $transaction->update($validated);

        // Redirect ke halaman index dengan pesan sukses
        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi berhasil diperbarui.');
    }

    // Menghapus transaksi dari database
    public function destroy(Transaction $transaction): RedirectResponse
    {
        // Validasi apakah user berhak menghapus transaksi ini
        $this->ensureCanManage($transaction);

        // Hapus transaksi dari database
        $transaction->delete();

        // Redirect ke halaman index dengan pesan sukses
        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }
}