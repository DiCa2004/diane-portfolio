<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Models\PortfolioProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactController extends Controller
{
    public function store(StoreContactMessageRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $recipient = PortfolioProfile::query()
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->value('email');

        if (! $recipient) {
            return back()->withErrors([
                'message' => 'The contact email address is not configured.',
            ]);
        }

        try {
            Mail::raw($validated['message'], function ($mail) use ($recipient) {
                $mail->to($recipient)
                    ->subject('New Message from Your Portfolio');
            });
        } catch (Throwable $exception) {
            report($exception);

            return back()->withErrors([
                'message' => 'Unable to send your message right now. Please try again later.',
            ]);
        }

        return back()->with('success', 'Your message has been sent successfully!');
    }
}
