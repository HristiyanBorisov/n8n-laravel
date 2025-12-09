<?php

namespace App\Http\Controllers;

use App\Enums\StatusEnum;
use App\Models\AdScriptTasks;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AdScriptResultController extends Controller
{
    public function receive(string $id, Request $request): JsonResponse
    {
        $task = AdScriptTasks::find($id);

        if (!$task) {
            return response()->json(['message' => 'Task not found'], 404);
        }

        $payload = $request->only(['task_id', 'new_script', 'analysis', 'error']);

        if (!empty($payload['error'])) {
            $task->update(
                [
                    'status' => StatusEnum::FAILED->value,
                    'error' => $payload['error']
                ]
            );

            return response()->json(['status' => StatusEnum::FAILED->value], 200);
        }

        $task->update(
            [
                'new_script' => $payload['new_script'] ?? null,
                'analysis' => $payload['analysis'] ?? null,
                'status' => StatusEnum::COMPLETED->value,
            ]
        );

        Log::info('AdScriptTask completed', ['id' => $task->id]);

        return response()->json(['status' => 'ok'], 200);
    }
}
