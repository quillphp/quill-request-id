# Quill Request ID Middleware

Request ID middleware for the [Quill PHP Framework](https://quillphp.com). Injects a unique identifier into every request/response for distributed tracing and log correlation.

## Installation

```bash
composer require quillphp/request-id
```

## Usage

```php
use Quill\RequestId\RequestId;

$app->use(RequestId::new([
    'header' => 'X-API-Request-ID',
    'context_key' => 'trace_id',
]));
```

## Configuration

| Option | Default | Description |
|---|---|---|
| \`context_key\` | \`'request_id'\` | Context key to store the ID in the Request object. |
| \`generator\` | \`callable\` | Optional: custom UUID generator. |

## License

MIT
