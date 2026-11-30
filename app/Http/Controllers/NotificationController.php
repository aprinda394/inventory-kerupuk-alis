<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class NotificationController extends Controller
{
    /**
     * Mengambil jumlah dan daftar notifikasi terbaru.
     */
    public function summary(Request $request): JsonResponse
    {
        $user = $request->user();

        // Hitung total notifikasi tanpa mengambil seluruh datanya.
        $total = $user
            ->unreadNotifications()
            ->count();

        // Hitung notifikasi berdasarkan fitur secara bertahap.
        $features = collect();

        $user->unreadNotifications()
            ->select(['data'])
            ->cursor()
            ->each(function ($notification) use ($features) {
                $feature = data_get(
                    $notification->data,
                    'feature',
                    'other'
                );

                $features->put(
                    $feature,
                    $features->get($feature, 0) + 1
                );
            });

        // Ambil hanya 8 notifikasi terbaru.
        $recentNotifications = $user
            ->unreadNotifications()
            ->latest()
            ->limit(8)
            ->get(['id', 'data', 'created_at'])
            ->map(function ($notification) {
                return [
                    'id' => $notification->id,
                    'feature' => data_get(
                        $notification->data,
                        'feature',
                        'other'
                    ),
                    'title' => data_get(
                        $notification->data,
                        'title',
                        'Notifikasi baru'
                    ),
                    'message' => data_get(
                        $notification->data,
                        'message',
                        ''
                    ),
                    'created_at' => $notification->created_at
                        ? $notification->created_at
                            ->timezone('Asia/Jakarta')
                            ->format('d/m/Y H:i') . ' WIB'
                        : '',
                    'open_url' => route(
                        'notifications.open',
                        $notification->id
                    ),
                ];
            })
            ->values();

        return response()->json([
            'total' => $total,
            'features' => $features,
            'notifications' => $recentNotifications,
        ]);
    }

    /**
     * Menampilkan daftar notifikasi yang belum dibaca.
     */
    public function index(Request $request): View
    {
        $notifications = $request->user()
            ->unreadNotifications()
            ->latest()
            ->paginate(20);

        return view('notifications.index', compact('notifications'));
    }

    /**
     * Membuka notifikasi dan menandainya sebagai sudah dibaca.
     */
    public function open(Request $request, string $id): RedirectResponse
    {
        $notification = $request->user()
            ->notifications()
            ->where('id', $id)
            ->firstOrFail();

        $url = $notification->data['url'] ?? null;

        if ($notification->read_at === null) {
            $notification->markAsRead();
        }

        if (is_string($url) && $url !== '') {
            $isRelativeUrl = str_starts_with($url, '/')
                && !str_starts_with($url, '//');

            $parsedUrl = parse_url($url);

            $isSameHostUrl = is_array($parsedUrl)
                && in_array(
                    $parsedUrl['scheme'] ?? '',
                    ['http', 'https'],
                    true
                )
                && isset($parsedUrl['host'])
                && strtolower($parsedUrl['host'])
                    === strtolower($request->getHost())
                && (
                    !isset($parsedUrl['port'])
                    || $parsedUrl['port'] === $request->getPort()
                );

            if ($isRelativeUrl || $isSameHostUrl) {
                return redirect($url);
            }
        }

        return redirect()->route('notifications.index');
    }

    /**
     * Menandai satu notifikasi sebagai sudah dibaca.
     */
    public function markAsRead(
        Request $request,
        string $id
    ): RedirectResponse {
        $notification = $request->user()
            ->notifications()
            ->where('id', $id)
            ->firstOrFail();

        if ($notification->read_at === null) {
            $notification->markAsRead();
        }

        return back();
    }

    /**
     * Menandai seluruh notifikasi sebagai sudah dibaca.
     */
    public function markAllAsRead(Request $request): RedirectResponse
    {
        $request->user()
            ->unreadNotifications()
            ->update([
                'read_at' => now(),
            ]);

        return back();
    }
}
