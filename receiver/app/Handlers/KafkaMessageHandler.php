<?php
namespace App\Handlers;

use Illuminate\Support\Facades\Log;
use Junges\Kafka\Contracts\ConsumerMessage;

class KafkaMessageHandler
{
    public function __invoke(ConsumerMessage $message): void
    {
        try {
            echo "Получено сообщение.\n";
            echo "Headers: " . json_encode($message->getHeaders()) . "\n";
            echo "Body: " . json_encode($message->getBody()) . "\n";
            echo "Timestamp: " . $message->getTimestamp() . "\n";
            echo "---\n";
        } catch (\Exception $exception) {
            Log::error('Ошибка обработки сообщения' . $exception->getMessage());
            echo ('Ошибка обработки сообщения' . $exception->getMessage());

        }
    }
}
