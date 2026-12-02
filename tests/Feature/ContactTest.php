<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactTest extends TestCase
{
    use RefreshDatabase;

    public function test_json_submit_stays_on_page(): void
    {
        Mail::fake();

        $this->postJson('/kontakt', ['name' => 'A'])->assertStatus(422)->assertJsonValidationErrors(['email', 'message', 'consent']);

        $this->postJson('/kontakt', ['name' => 'A', 'email' => 'a@b.ch', 'message' => 'Hallo', 'consent' => '1'])
            ->assertOk()->assertJson(['ok' => true]);

        $this->assertSame(1, ContactMessage::count());
    }
}
