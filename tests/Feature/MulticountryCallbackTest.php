<?php

declare(strict_types=1);

namespace Emanate\BeemSms\Tests\Feature;

use Emanate\BeemSms\Events\MulticountryDeliveryReportReceived;
use Emanate\BeemSms\Events\MulticountryInboundSmsReceived;
use Emanate\BeemSms\MulticountryDeliveryReport;
use Emanate\BeemSms\MulticountryInboundMessage;
use Emanate\BeemSms\Tests\TestCase;
use Illuminate\Support\Facades\Event;

class MulticountryCallbackTest extends TestCase
{
    /**
     * @var array<string, string>
     */
    protected array $inbound = [
        'ID' => '124365',
        'SOURCEADDR' => '255650000001',
        'SOURCEADDRTON' => '1',
        'SOURCEADDRNPI' => '1',
        'DESTADDR' => '15550',
        'MESSAGE' => 'JOIN news',
        'KEYWORD' => 'JOIN',
        'VP' => '3600',
    ];

    /**
     * @var array<string, string>
     */
    protected array $deliveryReport = [
        'ID' => '900001',
        'DLRID' => '124365',
        'SOURCEADDR' => 'MyApp',
        'DESTADDR' => '255650000001',
        'STATUS' => '1',
        'MESSAGE' => 'Delivered',
    ];

    public function testAnInboundMessageDispatchesTheInboundEvent(): void
    {
        Event::fake();

        $this->post('beem/multicountry?token=secret', $this->inbound)
            ->assertOk()
            ->assertContent('');

        Event::assertDispatched(
            MulticountryInboundSmsReceived::class,
            fn (MulticountryInboundSmsReceived $event) => $event->message->from() === '255650000001'
                && $event->message->text() === 'JOIN news'
                && ! array_key_exists('token', $event->message->toArray())
        );
        Event::assertNotDispatched(MulticountryDeliveryReportReceived::class);
    }

    public function testADeliveryReportDispatchesTheDeliveryReportEvent(): void
    {
        Event::fake();

        $this->post('beem/multicountry?token=secret', $this->deliveryReport)->assertOk();

        Event::assertDispatched(
            MulticountryDeliveryReportReceived::class,
            fn (MulticountryDeliveryReportReceived $event) => $event->report->messageId() === '124365'
                && $event->report->isDelivered()
        );
        Event::assertNotDispatched(MulticountryInboundSmsReceived::class);
    }

    public function testAGetCallbackIsAccepted(): void
    {
        Event::fake();

        $this->get('beem/multicountry?token=secret&' . http_build_query($this->deliveryReport))->assertOk();

        Event::assertDispatched(MulticountryDeliveryReportReceived::class);
    }

    public function testTheTokenMayBeSentInTheAuthorizationHeader(): void
    {
        $this->post('beem/multicountry', $this->inbound, ['Authorization' => 'Bearer secret'])->assertOk();
    }

    public function testAMissingTokenIsRejected(): void
    {
        Event::fake();

        $this->post('beem/multicountry', $this->inbound)->assertStatus(401);

        Event::assertNotDispatched(MulticountryInboundSmsReceived::class);
        Event::assertNotDispatched(MulticountryDeliveryReportReceived::class);
    }

    public function testAWrongTokenIsRejected(): void
    {
        $this->post('beem/multicountry?token=wrong', $this->inbound)->assertStatus(401);
    }

    public function testEveryRequestIsRejectedWhenNoTokenIsConfigured(): void
    {
        config()->set('beem.multicountry.callback.token', null);

        $this->post('beem/multicountry?token=', $this->inbound)->assertStatus(401);
    }

    public function testVerificationCanBeTurnedOff(): void
    {
        config()->set('beem.multicountry.callback.verify_token', false);

        $this->post('beem/multicountry', $this->inbound)->assertOk();
    }

    public function testTheRouteIsRegisteredWhenEnabled(): void
    {
        $this->assertTrue($this->app['router']->has('beem.multicountry.callback'));
    }

    public function testTheInboundMessageExposesTheDocumentedFields(): void
    {
        $message = MulticountryInboundMessage::fromPayload($this->inbound);

        $this->assertSame('124365', $message->id());
        $this->assertSame('255650000001', $message->from());
        $this->assertSame('15550', $message->to());
        $this->assertSame('JOIN news', $message->text());
        $this->assertSame('JOIN', $message->keyword());
        $this->assertSame(1, $message->sourceAddressTon());
        $this->assertSame(1, $message->sourceAddressNpi());
        $this->assertSame(3600, $message->validityPeriod());
    }

    public function testTheKeywordFallsBackToTheFirstWord(): void
    {
        $message = MulticountryInboundMessage::fromPayload(['MESSAGE' => '  stop now ']);

        $this->assertSame('stop', $message->keyword());
    }

    public function testTheDeliveryReportExposesTheDocumentedFields(): void
    {
        $report = MulticountryDeliveryReport::fromPayload($this->deliveryReport);

        $this->assertSame('124365', $report->messageId());
        $this->assertSame('255650000001', $report->to());
        $this->assertSame('MyApp', $report->from());
        $this->assertSame(MulticountryDeliveryReport::STATUS_DELIVERED, $report->status());
        $this->assertSame('Delivered', $report->statusText());
        $this->assertTrue($report->isFinal());
        $this->assertFalse($report->isUndeliverable());
    }

    public function testTheMessageIdFallsBackToId(): void
    {
        $report = MulticountryDeliveryReport::fromPayload(['ID' => '124365', 'STATUS' => '2']);

        $this->assertSame('124365', $report->messageId());
        $this->assertSame('In process', $report->statusText());
        $this->assertFalse($report->isFinal());
    }

    public function testUndeliverableStatuses(): void
    {
        foreach ([3, 4, 5, 6, 7] as $status) {
            $report = MulticountryDeliveryReport::fromPayload(['STATUS' => (string) $status]);

            $this->assertTrue($report->isUndeliverable(), "Status {$status}");
            $this->assertTrue($report->isFinal(), "Status {$status}");
        }
    }

    public function testAnUnknownStatusIsDescribedAsUnknown(): void
    {
        $this->assertSame('Unknown', MulticountryDeliveryReport::fromPayload(['STATUS' => '99'])->statusText());
        $this->assertSame('Unknown', MulticountryDeliveryReport::fromPayload([])->statusText());
    }

    protected function getEnvironmentSetUp($app): void
    {
        $app['config']->set('beem.multicountry.callback.enabled', true);
        $app['config']->set('beem.multicountry.callback.path', 'beem/multicountry');
        $app['config']->set('beem.multicountry.callback.middleware', []);
        $app['config']->set('beem.multicountry.callback.verify_token', true);
        $app['config']->set('beem.multicountry.callback.token', 'secret');
    }
}
