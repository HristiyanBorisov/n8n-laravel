<?php

namespace App\Jobs;

use App\Enums\StatusEnum;
use App\Models\AdScriptTasks;
use App\Services\N8nService;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Ramsey\Uuid\UuidInterface;

class SendToN8nJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private int $tries = 3;

    private int $backoff = 30; // seconds

    private int $timeout = 30; // seconds


    /**
     * Create a new job instance.
     */
    public function __construct(
        public readonly UuidInterface $id,
        public readonly string $token
    ) {}


    /**
     * @throws GuzzleException
     */
    public function handle(N8nService $n8nService): void
    {
        $task = AdScriptTasks::findOrFail($this->id);

        $task->update([
            'status' => StatusEnum::PROCESSING->value,
        ]);

        $payload = [
            'task_id' => $task->id,
            'reference_script' => $task->reference_script,
            'outcome_description' => $task->outcome_description,
        ];

        try {
            $response = $n8nService->send($payload, $this->token);
            $result = json_decode($response->getBody()->getContents(), true);

            if (! empty($result['new_script'])) {
                $task->update([
                    'new_script' => $result['new_script'],
                    'analysis' => $result['analysis'] ?? null,
                    'status' => StatusEnum::COMPLETED->value,
                ]);
            }
        } catch (GuzzleException $exception) {
            Log::error('Sending task to N8n failed', [
                'task_id' => $task->id,
                'error' => $exception->getMessage(),
            ]);

            throw $exception;
        }
    }
}
