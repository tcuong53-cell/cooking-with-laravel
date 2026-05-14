<?php

namespace Tests\Unit\Services\RecipeParsing;

use App\Services\RecipeParsing\Exceptions\FirecrawlQuotaExceededException;
use App\Services\RecipeParsing\Services\FirecrawlRecipeParserService;
use Illuminate\Http\Client\Factory as HttpFactory;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class FirecrawlRecipeParserServiceTest extends TestCase
{
    public function test_it_does_not_retry_on_quota_exhaustion_402(): void
    {
        $mockHttp = $this->createMock(HttpFactory::class);
        $mockPendingRequest = $this->createMock(\Illuminate\Http\Client\PendingRequest::class);
        $mockResponse = $this->createMock(Response::class);

        $mockResponse->method('status')->willReturn(402);
        $mockResponse->method('successful')->willReturn(false);
        $mockResponse->method('body')->willReturn('Quota exhausted');
        $mockResponse->method('json')->willReturn(['success' => false, 'error' => 'Quota exceeded']);

        $mockHttp->expects($this->once())
            ->method('__call')
            ->with('withHeaders', $this->anything())
            ->willReturn($mockPendingRequest);

        $mockPendingRequest->method('timeout')->willReturnSelf();
        $mockPendingRequest->method('post')->willReturn($mockResponse);

        $service = new FirecrawlRecipeParserService($mockHttp, 'test-api-key');

        $this->expectException(FirecrawlQuotaExceededException::class);

        $service->parse('https://example.com/recipe');
    }

    public function test_it_does_not_retry_on_quota_exhaustion_keyword(): void
    {
        $mockHttp = $this->createMock(HttpFactory::class);
        $mockPendingRequest = $this->createMock(\Illuminate\Http\Client\PendingRequest::class);
        $mockResponse = $this->createMock(Response::class);

        $mockResponse->method('status')->willReturn(400);
        $mockResponse->method('successful')->willReturn(false);
        $mockResponse->method('body')->willReturn('You have reached your credit limit');
        $mockResponse->method('json')->willReturn([
            'success' => false, 
            'error' => 'You have reached your credit limit'
        ]);

        $mockHttp->expects($this->once())
            ->method('__call')
            ->with('withHeaders', $this->anything())
            ->willReturn($mockPendingRequest);

        $mockPendingRequest->method('timeout')->willReturnSelf();
        $mockPendingRequest->method('post')->willReturn($mockResponse);

        $service = new FirecrawlRecipeParserService($mockHttp, 'test-api-key');

        $this->expectException(FirecrawlQuotaExceededException::class);

        $service->parse('https://example.com/recipe');
    }
}
