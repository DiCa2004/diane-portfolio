<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Models\ContactMessage;
use App\Models\PortfolioProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactController extends Controller
{
    public function store(StoreContactMessageRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $contactMessage = ContactMessage::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'message' => $validated['message'],
        ]);

        $recipient = PortfolioProfile::query()
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->value('email');

        if ($recipient) {
            try {
                Mail::raw(
                    "Name: {$contactMessage->name}\n".
                    "Email: {$contactMessage->email}\n\n".
                    "Message:\n{$contactMessage->message}",
                    function ($mail) use ($recipient, $contactMessage) {
                        $mail->to($recipient)
                            ->replyTo(
                                $contactMessage->email,
                                $contactMessage->name
                            )
                            ->subject('New Message from Your Portfolio');
                    }
                );
            } catch (Throwable $exception) {
                report($exception);
            }
        }

        return back()->with(
            'success',
            'Your message has been submitted successfully!'
        );
    }
}
