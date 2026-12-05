<?php

declare(strict_types=1);

namespace IngestVault\Tests;

use GuzzleHttp\Psr7\Response;

final class ApplicationsTest extends TestCase
{
    private const REQUEST_ID = 'req_3f9a1c2b7d4e8f6051a2b3c4d5e6f708';

    public function test_reads_the_current_application_with_the_expected_request(): void
    {
        $this->client([self::applicationResponse()])->applications->current();

        $this->assertCount(1, $this->history);
        $this->assertSentRequest('GET', 'https://api.example.test/v1/applications/current', null);
    }

    public function test_returns_the_application_from_the_answer(): void
    {
        $application = $this->client([self::applicationResponse()])->applications->current();

        $this->assertSame('0199b2c4-9999-7a3b-9c4d-5e6f7a8b9c09', $application->id);
        $this->assertSame('Default', $application->name);
        $this->assertInstanceOf(\DateTimeImmutable::class, $application->createdAt);
        $this->assertEquals(new \DateTimeImmutable('2026-09-01T10:00:00Z'), $application->createdAt);
        $this->assertSame('active', $application->state);
    }

    public function test_returns_an_over_limit_application(): void
    {
        $application = $this->client([self::applicationResponse(overrides: ['state' => 'over_limit'])])->applications->current();

        $this->assertSame('over_limit', $application->state);
    }

    public function test_a_state_the_client_does_not_know_yet_is_returned_as_received(): void
    {
        $application = $this->client([self::applicationResponse(overrides: ['state' => 'archived'])])->applications->current();

        $this->assertSame('archived', $application->state);
    }

    public function test_unknown_members_in_the_application_are_ignored(): void
    {
        $application = $this->client([self::applicationResponse(overrides: ['updated_at' => '2026-10-01T00:00:00Z', 'organization_id' => 'o1'])])
            ->applications->current();

        $this->assertSame('Default', $application->name);
        $this->assertSame('active', $application->state);
    }

    public function test_the_application_carries_the_request_id_of_the_answer(): void
    {
        $application = $this->client([self::applicationResponse()->withHeader('Request-Id', self::REQUEST_ID)])->applications->current();

        $this->assertSame(self::REQUEST_ID, $application->requestId);
    }

    public function test_the_application_without_a_request_id_header_has_none(): void
    {
        $application = $this->client([new Response(200, ['Content-Type' => 'application/json'], json_encode(self::application(), JSON_THROW_ON_ERROR))])
            ->applications->current();

        $this->assertNull($application->requestId);
    }
}
