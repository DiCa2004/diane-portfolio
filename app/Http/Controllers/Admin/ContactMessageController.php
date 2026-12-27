<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class ContactMessageController extends Controller
{
    /**
     * Display submitted contact messages.
     */
    public function index(): Response
    {
        $messages = ContactMessage::query()
            ->orderByDesc('created_at')
            ->paginate(10)
            ->through(fn (ContactMessage $message) => [
                'id' => $message->id,
                'name' => $message->name,
                'email' => $message->email,
                'message' => $message->message,
                'is_read' => $message->is_read,
                'created_at' => $message->created_at->format('M d, Y h:i A'),
            ]);

        return Inertia::render('Admin/ContactMessages/Index', [
            'messages' => $messages,
            'unreadCount' => ContactMessage::query()
                ->where('is_read', false)
                ->count(),
        ]);
    }

    /**
     * Mark a contact message as read.
     */
    public function markAsRead(ContactMessage $contactMessage): RedirectResponse
    {
        if (! $contactMessage->is_read) {
            $contactMessage->update([
                'is_read' => true,
            ]);
        }

        return back()->with('success', 'Message marked as read.');
    }
}
