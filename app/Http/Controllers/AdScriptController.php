<?php

namespace App\Http\Controllers;

use App\Enums\StatusEnum;
use App\Http\Requests\StoreAdScriptRequest;
use App\Jobs\SendToN8nJob;
use App\Models\AdScriptTasks;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Ramsey\Uuid\Uuid;

class AdScriptController extends Controller
{

    public function store(StoreAdScriptRequest $request): JsonResponse
    {
        $taskId = Uuid::uuid4();

        $task = AdScriptTasks::create([
            'id' => $taskId->toString(),
            'reference_script' => $request->input('reference_script'),
            'outcome_description' => $request->input('outcome_description'),
            'status' => StatusEnum::PENDING->value,
        ]);

        // Dispatch Job (queued)
        SendToN8nJob::dispatch($taskId, $request->bearerToken())
            ->onQueue('n8n');

        return response()->json([
            'id' => $task->id,
            'status' => $task->status,
        ], 202);

    }
}
