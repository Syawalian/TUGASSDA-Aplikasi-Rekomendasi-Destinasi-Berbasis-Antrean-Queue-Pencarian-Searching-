<?php

namespace App\Models;

class Queue
{
    /**
     * Menambahkan elemen baru ke akhir antrean (Rear/Tail) dengan status 'pending'.
     */
    public function enqueue($destinationId, $userId, $userName)
    {
        QueueItem::create([
            'destination_id' => $destinationId,
            'user_id' => $userId,
            'user_name' => $userName,
            'status' => 'pending'
        ]);
    }

    /**
     * Setujui (ACC) antrean terdepan. Mengubah status menjadi 'approved'.
     */
    public function accept()
    {
        $oldest = QueueItem::with('destination')
            ->where('status', 'pending')
            ->oldest('id')
            ->first();

        if (!$oldest) {
            return null;
        }
        
        $oldest->update(['status' => 'approved']);

        $destination = $oldest->destination ? $oldest->destination->toArray() : null;
        if ($destination) {
            $destination['ordered_by'] = $oldest->user_name;
            $destination['transaction_time'] = $oldest->updated_at->format('d-m-Y H:i:s');
            $destination['queue_id'] = $oldest->id;
        }
        
        return $destination;
    }

    /**
     * Tolak (Reject) antrean terdepan. Mengubah status menjadi 'rejected'.
     */
    public function reject()
    {
        $oldest = QueueItem::with('destination')
            ->where('status', 'pending')
            ->oldest('id')
            ->first();

        if (!$oldest) {
            return null;
        }
        
        $oldest->update(['status' => 'rejected']);

        $destination = $oldest->destination ? $oldest->destination->toArray() : null;
        if ($destination) {
            $destination['ordered_by'] = $oldest->user_name;
            $destination['transaction_time'] = $oldest->updated_at->format('d-m-Y H:i:s');
            $destination['queue_id'] = $oldest->id;
        }
        
        return $destination;
    }

    /**
     * Mengintip elemen terdepan dalam antrean aktif tanpa mengubah status.
     */
    public function peek()
    {
        $oldest = QueueItem::with('destination')
            ->where('status', 'pending')
            ->oldest('id')
            ->first();

        if (!$oldest || !$oldest->destination) {
            return null;
        }
        
        $dest = $oldest->destination->toArray();
        $dest['ordered_by'] = $oldest->user_name;
        return $dest;
    }

    /**
     * Memeriksa apakah antrean aktif (pending) kosong.
     */
    public function isEmpty()
    {
        return QueueItem::where('status', 'pending')->count() === 0;
    }

    /**
     * Mendapatkan semua antrean aktif (pending) untuk visualisasi FIFO.
     */
    public function getItems()
    {
        return QueueItem::with('destination')
            ->where('status', 'pending')
            ->oldest('id')
            ->get()
            ->map(function($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->destination ? $item->destination->name : 'Wisata Dihapus',
                    'city' => $item->destination ? $item->destination->city : '-',
                    'user_name' => $item->user_name
                ];
            })->toArray();
    }

    /**
     * Menghapus semua antrean aktif (pending).
     */
    public function clear()
    {
        QueueItem::where('status', 'pending')->delete();
    }

    /**
     * Mendapatkan jumlah antrean aktif (pending) saat ini.
     */
    public function size()
    {
        return QueueItem::where('status', 'pending')->count();
    }
}
