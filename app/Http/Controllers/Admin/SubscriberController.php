<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscriber;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SubscriberController extends Controller
{
    public function index()
    {
        $subscribers = Subscriber::latest()->get();

        return view('admin.subscribers.index', compact('subscribers'));
    }

    // Export list subscriber ke CSV
    public function export(): StreamedResponse
    {
        $subscribers = Subscriber::latest()->get();

        $callback = function () use ($subscribers) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Email', 'Tanggal Daftar']);

            foreach ($subscribers as $subscriber) {
                fputcsv($handle, [
                    $subscriber->email,
                    $subscriber->created_at->format('Y-m-d H:i'),
                ]);
            }

            fclose($handle);
        };

        return response()->streamDownload($callback, 'subscribers.csv');
    }

    public function destroy(Subscriber $subscriber)
    {
        $subscriber->delete();

        return redirect()->route('admin.subscribers.index')->with('success', 'Subscriber dihapus.');
    }
}
