<?php

namespace Quill\RequestId;

use Quill\Contracts\MiddlewareInterface;
use Quill\Contracts\ConfigurableMiddleware;
use Quill\Http\Request;
use Quill\Http\HttpResponse;

/**
 * Request ID Injection middleware.
 */
class RequestId implements MiddlewareInterface
{
    use ConfigurableMiddleware;

    /** @var array<string, mixed> */
    protected array $config = [];



    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $this->config = $config;
    }

    /**
     * @return array<string, mixed>
     */
    protected static function defaults(): array
    {
        return [
            'header'      => 'X-Request-ID',
            'context_key' => 'request_id',
            'generator'   => function () {
                return bin2hex(random_bytes(16));
            },
        ];
    }

    public function handle(Request $request, callable $next): mixed
    {
        $header = $this->config['header'];
        $requestId = $request->header($header) ?: ($this->config['generator'])();

        // Inject into request context for logging/tracing
        $request->set($this->config['context_key'], $requestId);

        /** @var mixed $response */
        $response = $next($request);

        if ($response instanceof HttpResponse) {
            $response->header($header, $requestId);
        }

        return $response;
    }
}
