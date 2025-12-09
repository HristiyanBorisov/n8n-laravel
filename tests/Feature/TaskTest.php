<?php

namespace Feature;

use App\Jobs\SendToN8nJob;
use App\Models\User;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class TaskTest extends TestCase
{
    public function test_can_create_task_and_dispatch_job()
    {
        $user = User::factory()->create();
        $token = $user->createToken('TestToken')->plainTextToken;

        Queue::fake();

        $payload = [
            'reference_script' => 'Protein bars.',
            'outcome_description' => 'Make it playful',
        ];

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/ad-script', $payload);

        $response->assertStatus(202)
            ->assertJson(['status' => 'pending']);

        Queue::assertPushed(SendToN8nJob::class, function ($job) use ($token) {
            return $job->token === $token;
        });
    }
}
