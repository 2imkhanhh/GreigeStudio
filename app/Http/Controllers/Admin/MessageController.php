<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class MessageController extends Controller
{
    public function index(Request $request): Response
    {
        $status = $request->query('status', 'all');
        $search = trim((string) $request->query('search', ''));

        $baseQuery = ContactMessage::query();
        if ($search !== '') {
            $baseQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%");
            });
        }

        $query = (clone $baseQuery)->latest();
        if (in_array($status, ['unread', 'replied'], true)) {
            $query->where('status', $status);
        }

        return Inertia::render('Admin/Messages/Index', [
            'messages' => $query->paginate(10)->withQueryString(),
            'filterStatus' => $status,
            'search' => $search,
            'counts' => [
                'all' => (clone $baseQuery)->count(),
                'unread' => (clone $baseQuery)->where('status', 'unread')->count(),
                'replied' => (clone $baseQuery)->where('status', 'replied')->count(),
            ],
        ]);
    }

    public function update(Request $request, ContactMessage $message): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:unread,replied'],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $readAt = $message->read_at;
        if ($validated['status'] === 'replied' && ! $readAt) {
            $readAt = now();
        } elseif ($validated['status'] === 'unread') {
            $readAt = null;
        }

        $message->update([
            'status' => $validated['status'],
            'admin_notes' => $validated['admin_notes'] ?? $message->admin_notes,
            'read_at' => $readAt,
        ]);

        return back()->with('success', 'Đã cập nhật trạng thái tin nhắn.');
    }

    public function destroy(ContactMessage $message): RedirectResponse
    {
        $message->delete();

        return back()->with('success', 'Đã xóa tin nhắn liên hệ.');
    }
}
