<?php

namespace SparkPost\Test;

use PHPUnit\Framework\TestCase;
use SparkPost\SparkPostResponse;
use Mockery;

class SparkPostResponseTest extends TestCase
{
    /** @var Mockery\MockInterface|\Psr\Http\Message\ResponseInterface */
    private $responseMock;

    public function setUp(): void
    {
        $this->responseMock = Mockery::mock('Psr\Http\Message\ResponseInterface');
    }

    public function testGetProtocolVersion()
    {
        $this->responseMock->shouldReceive('getProtocolVersion')->andReturn('1.1');
        $sparkpostResponse = new SparkPostResponse($this->responseMock);
        $this->assertEquals('1.1', $sparkpostResponse->getProtocolVersion());
    }

    public function testWithProtocolVersion()
    {
        $param = '2.0';
        $newResponse = Mockery::mock('Psr\Http\Message\ResponseInterface');

        $this->responseMock->shouldReceive('withProtocolVersion')->with($param)->andReturn($newResponse);
        $sparkpostResponse = new SparkPostResponse($this->responseMock);
        $this->assertSame($newResponse, $sparkpostResponse->withProtocolVersion($param));
    }

    public function testGetHeaders()
    {
        $headers = ['Content-Type' => ['application/json']];
        $this->responseMock->shouldReceive('getHeaders')->andReturn($headers);
        $sparkpostResponse = new SparkPostResponse($this->responseMock);
        $this->assertEquals($headers, $sparkpostResponse->getHeaders());
    }

    public function testHasHeader()
    {
        $param = 'Content-Type';

        $this->responseMock->shouldReceive('hasHeader')->with($param)->andReturn(true);
        $sparkpostResponse = new SparkPostResponse($this->responseMock);
        $this->assertTrue($sparkpostResponse->hasHeader($param));
    }

    public function testGetHeader()
    {
        $param = 'Content-Type';

        $this->responseMock->shouldReceive('getHeader')->with($param)->andReturn(['application/json']);
        $sparkpostResponse = new SparkPostResponse($this->responseMock);
        $this->assertEquals(['application/json'], $sparkpostResponse->getHeader($param));
    }

    public function testGetHeaderLine()
    {
        $param = 'Content-Type';

        $this->responseMock->shouldReceive('getHeaderLine')->with($param)->andReturn('application/json');
        $sparkpostResponse = new SparkPostResponse($this->responseMock);
        $this->assertEquals('application/json', $sparkpostResponse->getHeaderLine($param));
    }

    public function testWithHeader()
    {
        $param = 'Content-Type';
        $param2 = 'application/json';
        $newResponse = Mockery::mock('Psr\Http\Message\ResponseInterface');

        $this->responseMock->shouldReceive('withHeader')->with($param, $param2)->andReturn($newResponse);
        $sparkpostResponse = new SparkPostResponse($this->responseMock);
        $this->assertSame($newResponse, $sparkpostResponse->withHeader($param, $param2));
    }

    public function testWithAddedHeader()
    {
        $param = 'X-Custom';
        $param2 = 'value';
        $newResponse = Mockery::mock('Psr\Http\Message\ResponseInterface');

        $this->responseMock->shouldReceive('withAddedHeader')->with($param, $param2)->andReturn($newResponse);
        $sparkpostResponse = new SparkPostResponse($this->responseMock);
        $this->assertSame($newResponse, $sparkpostResponse->withAddedHeader($param, $param2));
    }

    public function testWithoutHeader()
    {
        $param = 'Content-Type';
        $newResponse = Mockery::mock('Psr\Http\Message\ResponseInterface');

        $this->responseMock->shouldReceive('withoutHeader')->with($param)->andReturn($newResponse);
        $sparkpostResponse = new SparkPostResponse($this->responseMock);
        $this->assertSame($newResponse, $sparkpostResponse->withoutHeader($param));
    }

    public function testGetRequest()
    {
        $request = ['some' => 'request'];
        $sparkpostResponse = new SparkPostResponse($this->responseMock, $request);
        $this->assertEquals($request, $sparkpostResponse->getRequest());
    }

    public function testWithBody()
    {
        $param = Mockery::mock('Psr\Http\Message\StreamInterface');
        $newResponse = Mockery::mock('Psr\Http\Message\ResponseInterface');

        $this->responseMock->shouldReceive('withBody')->with($param)->andReturn($newResponse);
        $sparkpostResponse = new SparkPostResponse($this->responseMock);
        $this->assertSame($newResponse, $sparkpostResponse->withBody($param));
    }

    public function testGetBody()
    {
        $streamMock = Mockery::mock('Psr\Http\Message\StreamInterface');
        $this->responseMock->shouldReceive('getBody')->andReturn($streamMock);
        $sparkpostResponse = new SparkPostResponse($this->responseMock);
        $this->assertSame($streamMock, $sparkpostResponse->getBody());
    }

    public function testGetBodyAsJson()
    {
        $streamMock = Mockery::mock('Psr\Http\Message\StreamInterface');
        $streamMock->shouldReceive('__toString')->andReturn('{"results":"yay"}');
        $this->responseMock->shouldReceive('getBody')->andReturn($streamMock);
        $sparkpostResponse = new SparkPostResponse($this->responseMock);
        $this->assertEquals(['results' => 'yay'], $sparkpostResponse->getBodyAsJson());
    }

    public function testGetStatusCode()
    {
        $this->responseMock->shouldReceive('getStatusCode')->andReturn(200);
        $sparkpostResponse = new SparkPostResponse($this->responseMock);
        $this->assertEquals(200, $sparkpostResponse->getStatusCode());
    }

    public function testWithStatus()
    {
        $param = 404;
        $newResponse = Mockery::mock('Psr\Http\Message\ResponseInterface');

        $this->responseMock->shouldReceive('withStatus')->with($param, '')->andReturn($newResponse);
        $sparkpostResponse = new SparkPostResponse($this->responseMock);
        $this->assertSame($newResponse, $sparkpostResponse->withStatus($param));
    }

    public function testGetReasonPhrase()
    {
        $this->responseMock->shouldReceive('getReasonPhrase')->andReturn('OK');
        $sparkpostResponse = new SparkPostResponse($this->responseMock);
        $this->assertEquals('OK', $sparkpostResponse->getReasonPhrase());
    }
}
