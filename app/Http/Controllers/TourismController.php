<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Queue;
use App\Models\QueueItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TourismController extends Controller
{
    /**
     * Halaman Utama Dashboard (Satu Dashboard Dinamis)
     */
    public function index(Request $request)
    {
        $query = $request->input('search');
        $category = $request->input('category');
        $sortBy = $request->input('sort_by');
        $sortDir = $request->input('sort_dir', 'asc');

        // Ambil semua data destinasi dari database SQLite
        $allDestinations = Destination::all()->toArray();

        // 1. Jalankan Algoritma Searching (Linear Search)
        $searchData = $this->linearSearch($allDestinations, $query, $category);
        $destinationsList = $searchData['results'];

        // 2. Jalankan Algoritma Sorting (Bubble Sort) jika dipilih
        $sortData = null;
        if ($sortBy && in_array($sortBy, ['price', 'rating'])) {
            $sortData = $this->bubbleSort($destinationsList, $sortBy, $sortDir);
            $destinationsList = $sortData['sorted'];
        }

        // 3. Ambil Informasi Antrean (Queue) dari database
        $queueModel = new Queue();
        $queueItems = $queueModel->getItems();
        $queueSize = $queueModel->size();
        $frontItem = $queueModel->peek();

        // 4. Ambil Riwayat Pemesanan Milik Pengguna Saat Ini
        $myBookings = QueueItem::with('destination')
            ->where('user_id', Auth::id())
            ->latest('id')
            ->get();

        // 5. Ambil Semua Transaksi Tiket yang Sudah Disetujui (Approved) secara Global
        $approvedBookings = QueueItem::with('destination')
            ->where('status', 'approved')
            ->latest('updated_at')
            ->get();

        // 6. Ambil Tiket Terakhir yang Disetujui Khusus Untuk User yang Sedang Login
        $latestApproved = null;
        if (Auth::user()->role === 'user') {
            $latestApproved = QueueItem::with('destination')
                ->where('user_id', Auth::id())
                ->where('status', 'approved')
                ->latest('updated_at')
                ->first();
        }

        return view('tourism.index', [
            'destinations' => $destinationsList,
            'allDestinations' => $allDestinations,
            'searchQuery' => $query,
            'selectedCategory' => $category,
            'sortBy' => $sortBy,
            'sortDir' => $sortDir,
            
            // Metrik Algoritma Searching
            'searchComparisons' => $searchData['comparisons'],
            'searchTime' => $searchData['execution_time'],
            'totalData' => count($allDestinations),
            
            // Metrik Algoritma Sorting
            'sortComparisons' => $sortData ? $sortData['comparisons'] : 0,
            'sortSwaps' => $sortData ? $sortData['swaps'] : 0,
            'sortTime' => $sortData ? $sortData['execution_time'] : 0.0,
            'isSorted' => !is_null($sortData),

            // Data Antrean (Queue) & Riwayat User
            'queueItems' => $queueItems,
            'queueSize' => $queueSize,
            'frontItem' => $frontItem,
            'myBookings' => $myBookings,
            'approvedBookings' => $approvedBookings,
            'latestApproved' => $latestApproved
        ]);
    }

    /**
     * Implementasi Linear Search kustom dalam PHP
     */
    private function linearSearch($data, $query, $category)
    {
        $results = [];
        $comparisons = 0;
        $startTime = microtime(true);

        foreach ($data as $item) {
            $comparisons++;
            
            // 1. Filter Kategori (jika dipilih)
            if ($category && strtolower($item['category']) !== strtolower($category)) {
                continue;
            }

            // 2. Pencocokan Kata Kunci (jika ada)
            if ($query) {
                $q = strtolower($query);
                $nameMatch = str_contains(strtolower($item['name']), $q);
                $cityMatch = str_contains(strtolower($item['city']), $q);
                $descMatch = str_contains(strtolower($item['description']), $q);

                if ($nameMatch || $cityMatch || $descMatch) {
                    $results[] = $item;
                }
            } else {
                $results[] = $item;
            }
        }

        $endTime = microtime(true);
        $timeTaken = ($endTime - $startTime) * 1000; // milidetik

        return [
            'results' => $results,
            'comparisons' => $comparisons,
            'execution_time' => round($timeTaken, 4)
        ];
    }

    /**
     * Implementasi Bubble Sort kustom dalam PHP
     */
    private function bubbleSort($data, $key, $direction)
    {
        $n = count($data);
        $comparisons = 0;
        $swaps = 0;
        $startTime = microtime(true);

        for ($i = 0; $i < $n - 1; $i++) {
            for ($j = 0; $j < $n - $i - 1; $j++) {
                $comparisons++;
                
                $val1 = $data[$j][$key];
                $val2 = $data[$j + 1][$key];

                $shouldSwap = false;
                if ($direction === 'asc') {
                    if ($val1 > $val2) {
                        $shouldSwap = true;
                    }
                } else {
                    if ($val1 < $val2) {
                        $shouldSwap = true;
                    }
                }

                if ($shouldSwap) {
                    $swaps++;
                    $temp = $data[$j];
                    $data[$j] = $data[$j + 1];
                    $data[$j + 1] = $temp;
                }
            }
        }

        $endTime = microtime(true);
        $timeTaken = ($endTime - $startTime) * 1000; // milidetik

        return [
            'sorted' => $data,
            'comparisons' => $comparisons,
            'swaps' => $swaps,
            'execution_time' => round($timeTaken, 4)
        ];
    }

    /**
     * Enqueue: Pengguna (User/Admin) memesan destinasi dan masuk ke antrean
     */
    public function enqueue(Request $request)
    {
        $id = $request->input('id');
        $destination = Destination::find($id);

        if ($destination) {
            $queue = new Queue();
            // Masukkan ID wisata, ID user, dan Nama user saat ini
            $queue->enqueue($destination->id, Auth::id(), Auth::user()->name);
            return redirect()->route('tourism.index')->with('success', "Berhasil memesan tiket '{$destination->name}'. Silakan pantau status antrean Anda!");
        }

        return redirect()->route('tourism.index')->with('error', 'Destinasi wisata tidak ditemukan.');
    }

    /**
     * ACC / Setujui: Admin menyetujui antrean paling depan (FIFO)
     */
    public function acceptQueue()
    {
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('tourism.index')->with('error', 'Akses ditolak! Hanya Administrator yang dapat memproses transaksi tiket.');
        }

        $queue = new Queue();
        if ($queue->isEmpty()) {
            return redirect()->route('tourism.index')->with('error', 'Antrean kosong! Tidak ada pemesanan tiket yang perlu disetujui.');
        }

        $processedItem = $queue->accept();

        return redirect()->route('tourism.index')
            ->with('success', "Pemesanan tiket berhasil DISETUJUI (ACC) oleh Admin!")
            ->with('processedItem', $processedItem);
    }

    /**
     * Reject / Tolak: Admin menolak antrean paling depan (FIFO)
     */
    public function rejectQueue()
    {
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('tourism.index')->with('error', 'Akses ditolak! Hanya Administrator yang dapat memproses transaksi tiket.');
        }

        $queue = new Queue();
        if ($queue->isEmpty()) {
            return redirect()->route('tourism.index')->with('error', 'Antrean kosong! Tidak ada pemesanan tiket yang perlu ditolak.');
        }

        $processedItem = $queue->reject();

        return redirect()->route('tourism.index')
            ->with('warning', "Pemesanan tiket untuk '{$processedItem['name']}' telah DITOLAK oleh Admin.")
            ->with('rejectedItem', $processedItem);
    }

    /**
     * Clear: Admin membersihkan semua antrean yang masih pending
     */
    public function clearQueue()
    {
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('tourism.index')->with('error', 'Akses ditolak! Hanya Administrator yang dapat membersihkan antrean.');
        }

        $queue = new Queue();
        $queue->clear();
        return redirect()->route('tourism.index')->with('success', 'Seluruh antrean aktif (pending) telah dikosongkan.');
    }

    /**
     * CRUD: Admin menambah wisata baru (Store)
     */
    public function store(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('tourism.index')->with('error', 'Akses ditolak! Hanya admin yang dapat menambah destinasi wisata.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'category' => 'required|string|in:Nature,Adventure,Culture,Culinary',
            'rating' => 'required|numeric|min:0|max:5',
            'price' => 'required|integer|min:0',
            'image' => 'nullable|url',
            'description' => 'required|string'
        ]);

        Destination::create([
            'name' => $request->name,
            'city' => $request->city,
            'category' => $request->category,
            'rating' => $request->rating,
            'price' => $request->price,
            'image' => $request->image ?? 'https://images.unsplash.com/photo-1506973035872-a4ec16b8e8d9?auto=format&fit=crop&w=600&q=80',
            'description' => $request->description
        ]);

        return redirect()->route('tourism.index')->with('success', 'Destinasi wisata baru berhasil ditambahkan ke database!');
    }

    /**
     * CRUD: Admin mengedit wisata (Update)
     */
    public function update(Request $request, $id)
    {
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('tourism.index')->with('error', 'Akses ditolak! Hanya admin yang dapat mengedit destinasi wisata.');
        }

        $destination = Destination::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'category' => 'required|string|in:Nature,Adventure,Culture,Culinary',
            'rating' => 'required|numeric|min:0|max:5',
            'price' => 'required|integer|min:0',
            'image' => 'nullable|url',
            'description' => 'required|string'
        ]);

        $destination->update([
            'name' => $request->name,
            'city' => $request->city,
            'category' => $request->category,
            'rating' => $request->rating,
            'price' => $request->price,
            'image' => $request->image ?? $destination->image,
            'description' => $request->description
        ]);

        return redirect()->route('tourism.index')->with('success', "Destinasi '{$destination->name}' berhasil diperbarui!");
    }

    /**
     * CRUD: Admin menghapus wisata (Destroy)
     */
    public function destroy($id)
    {
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('tourism.index')->with('error', 'Akses ditolak! Hanya admin yang dapat menghapus destinasi wisata.');
        }

        $destination = Destination::findOrFail($id);
        $name = $destination->name;
        $destination->delete();

        return redirect()->route('tourism.index')->with('success', "Destinasi '{$name}' telah dihapus dari database!");
    }
}
