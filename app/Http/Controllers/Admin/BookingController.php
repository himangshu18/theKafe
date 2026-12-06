<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\AdminNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'status' => ['nullable', 'in:pending,confirmed,completed,cancelled'],
            'q' => ['nullable', 'string', 'max:120'],
        ]);

        $activeStatus = $validated['status'] ?? null;
        $search = trim((string) ($validated['q'] ?? ''));

        $statusCounts = Booking::query()
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->all();

        $bookings = Booking::query()
            ->when($activeStatus, fn ($query, $status) => $query->where('status', $status))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('customer_name', 'like', "%{$search}%")
                        ->orWhere('customer_phone', 'like', "%{$search}%")
                        ->orWhere('customer_email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.bookings.index', [
            'bookings' => $bookings,
            'statusCounts' => $statusCounts,
            'totalBookingsCount' => array_sum($statusCounts),
            'activeStatus' => $activeStatus,
            'search' => $search,
        ]);
    }

    public function updateStatus(Request $request, Booking $booking, AdminNotificationService $notifications): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,confirmed,completed,cancelled'],
        ]);

        DB::transaction(function () use ($booking, $validated, $notifications): void {
            $oldStatus = $booking->status;
            $booking->update(['status' => $validated['status']]);

            if ($oldStatus !== $booking->status) {
                $notifications->notifyBooking(
                    $booking,
                    $booking->status === 'cancelled' ? 'booking_cancelled' : 'booking_status_changed',
                    $booking->status === 'cancelled' ? 'Booking cancelled' : 'Booking status updated',
                    sprintf('Booking %d is now %s.', $booking->id, $booking->status)
                );
            }
        });

        return back()->with('success', 'Booking status updated.');
    }
}
