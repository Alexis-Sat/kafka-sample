<?php

namespace App\Console\Commands;

use App\Handlers\KafkaMessageHandler;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Junges\Kafka\Facades\Kafka;

class KafkaReceiver extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:kafka';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Gets messages from Kafka sender service';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        try {
           $data = Kafka::consumer(['test-topic'])
                ->withConsumerGroupId('laravel-kafka-consumer-group')
                ->withHandler(new KafkaMessageHandler)
                ->build();
           $data->consume();
        } catch (Exception $e) {
            Log::critical('Consumer exception: '. $e->getMessage());
        }
    }
}
