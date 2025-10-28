
## Проект тестовая работа с Kafka

### Информация о проекте
- Создано 2 сервиса: sender, receiver на laravel.
- Сервисы связаны между собой через docker.
- Во внешний мир настроен контейнер с nginx (порт 8000).

### Запуск проекта
- Склонировать себе проект.
- Добавить в .env файлы ключи-значения для каждого сервиса:
`KAFKA_BROKERS=laravel-kafka:9092`, 
`KAFKA_PROCESS_ROLES=consumer` для receiver, `KAFKA_PROCESS_ROLES=producer` для sender,
`KAFKA_CONSUMER_GROUP_ID=laravel-kafka-consumer-group`
- Сервисы связаны между собой через docker - запуск через `docker-compose up -d --build`.
- Во внешний мир настроен контейнер с nginx (порт 8000), проверка отправки сообщения через Postman на `http://localhost:8000/send`, метод `POST`. 
Пример сообщения `{
  "message": "Hello, it's test message"
  }`
.


