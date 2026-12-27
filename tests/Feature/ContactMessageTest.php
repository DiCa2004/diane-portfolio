<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ContactMessageTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitors_can_submit_a_contact_message(): void
    {
        $response = $this->from('/')->post(route('contact.store'), [
            'name' => 'Demo Visitor',
            'email' => 'demo.visitor@example.com',
            'message' => 'This is a test message for the portfolio inbox.',
        ]);

        $response
            ->assertRedirect('/')
            ->assertSessionHas(
                'success',
                'Your message has been submitted successfully!'
            );

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Demo Visitor',
            'email' => 'demo.visitor@example.com',
            'message' => 'This is a test message for the portfolio inbox.',
            'is_read' => false,
        ]);
    }

    public function test_contact_message_requires_name_email_and_message(): void
    {
        $response = $this->from('/')->post(route('contact.store'), []);

        $response
            ->assertRedirect('/')
            ->assertSessionHasErrors([
                'name',
                'email',
                'message',
            ]);

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_contact_message_requires_a_valid_email_address(): void
    {
        $response = $this->from('/')->post(route('contact.store'), [
            'name' => 'Demo Visitor',
            'email' => 'not-a-valid-email',
            'message' => 'This is a test message.',
        ]);

        $response
            ->assertRedirect('/')
            ->assertSessionHasErrors('email');

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_guests_are_redirected_to_login_when_accessing_the_inbox(): void
    {
        $response = $this->get(route('admin.messages.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_portfolio_owner_can_view_the_contact_inbox(): void
    {
        config([
            'portfolio.owner_email' => 'owner@example.com',
        ]);

        $user = User::factory()->create([
            'email' => 'owner@example.com',
        ]);

        ContactMessage::create([
            'name' => 'Demo Visitor',
            'email' => 'demo.visitor@example.com',
            'message' => 'This is a test message.',
        ]);

        $this->actingAs($user);

        $response = $this->get(route('admin.messages.index'));

        $response
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/ContactMessages/Index')
                ->has('messages.data', 1)
                ->where('messages.data.0.name', 'Demo Visitor')
                ->where('messages.data.0.email', 'demo.visitor@example.com')
                ->where('unreadCount', 1)
            );
    }

    public function test_authenticated_non_owner_cannot_access_the_inbox(): void
    {
        config([
            'portfolio.owner_email' => 'owner@example.com',
        ]);

        $user = User::factory()->create([
            'email' => 'nonowner@example.com',
        ]);

        $message = ContactMessage::create([
            'name' => 'Demo Visitor',
            'email' => 'demo.visitor@example.com',
            'message' => 'This is a test message.',
        ]);

        $this->actingAs($user);

        $this->get(route('admin.messages.index'))
            ->assertForbidden();

        $this->patch(route('admin.messages.read', $message))
            ->assertForbidden();

        $this->assertDatabaseHas('contact_messages', [
            'id' => $message->id,
            'is_read' => false,
        ]);
    }

    public function test_portfolio_owner_can_mark_a_message_as_read(): void
    {
        config([
            'portfolio.owner_email' => 'owner@example.com',
        ]);

        $user = User::factory()->create([
            'email' => 'owner@example.com',
        ]);

        $message = ContactMessage::create([
            'name' => 'Demo Visitor',
            'email' => 'demo.visitor@example.com',
            'message' => 'This is a test message.',
        ]);

        $this->actingAs($user);

        $this->from(route('admin.messages.index'))
            ->patch(route('admin.messages.read', $message))
            ->assertRedirect(route('admin.messages.index'));

        $this->assertDatabaseHas('contact_messages', [
            'id' => $message->id,
            'is_read' => true,
        ]);

        $response = $this->get(route('admin.messages.index'));

        $response->assertInertia(fn (Assert $page) => $page
            ->component('Admin/ContactMessages/Index')
            ->where('unreadCount', 0)
        );
    }
}
