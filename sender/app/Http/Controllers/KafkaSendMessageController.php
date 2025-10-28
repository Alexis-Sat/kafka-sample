<?php

namespace App\Http\Controllers;

use App\Http\Requests\SendMessageRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Junges\Kafka\Facades\Kafka;

class KafkaSendMessageController extends Controller
{
    public function sendMessage(SendMessageRequest $request): JsonResponse
    {
        try {
            $message = $request->validated();
            Kafka::publish()->onTopic('test-topic')
                ->withBodyKey('message', $message)
                ->withHeaders(['topic-key' => 'topic-header'])
                ->send();

        } catch (\Exception $exception) {
            Log::error('Ошибка публикации сообщения' . $exception->getMessage());
        }
        return response()->json(['message' => 'Сообщение отправлено']);
    }
}
