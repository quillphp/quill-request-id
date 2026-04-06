<?php

namespace Quill\RequestId\Tests\Feature;

use Quill\RequestId\Tests\TestCase;
use Quill\RequestId\RequestId;

class RequestIdTest extends TestCase
{
    /**
     * Verify that the middleware injects a request ID into the header and context.
     */
    public function test_request_id_injection(): void
    {
        $middleware = RequestId::new();
        $request = $this->createRequest();
        
        $response = $middleware->handle($request, $this->getNextHandler(200, ['status' => 'ok']));
        
        $this->assertEquals(200, $response->status);
        $this->assertNotEmpty($response->headers['X-Request-ID']);
        $this->assertEquals($response->headers['X-Request-ID'], $request->get('request_id'));
    }

    /**
     * Verify that an existing request ID header is preserved.
     */
    public function test_existing_request_id_is_preserved(): void
    {
        $middleware = RequestId::new();
        $request = $this->createRequest('GET', '/', ['X-Request-ID' => 'existing-id-123']);
        
        $response = $middleware->handle($request, $this->getNextHandler());
        
        $this->assertEquals('existing-id-123', $response->headers['X-Request-ID']);
        $this->assertEquals('existing-id-123', $request->get('request_id'));
    }

    /**
     * Verify that custom header and context keys are respected.
     */
    public function test_custom_header_and_context_names(): void
    {
        $middleware = RequestId::new([
            'header'      => 'X-Correlation-ID',
            'context_key' => 'correlation_id'
        ]);
        
        $request = $this->createRequest();
        $response = $middleware->handle($request, $this->getNextHandler());
        
        $correlationId = $request->get('correlation_id');
        $this->assertNotEmpty($correlationId);
        $this->assertEquals($correlationId, $response->headers['X-Correlation-ID']);
    }
}
