<?php

declare(strict_types=1);

namespace Emanate\BeemSms\Http\Controllers;

use Emanate\BeemSms\Events\MulticountryDeliveryReportReceived;
use Emanate\BeemSms\Events\MulticountryInboundSmsReceived;
use Emanate\BeemSms\MulticountryDeliveryReport;
use Emanate\BeemSms\MulticountryInboundMessage;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Receives inbound messages and delivery reports from the Multicountry Messaging Platform.
 *
 * Both arrive on the same callback as uppercase form fields. A delivery report carries
 * a STATUS field and an inbound message does not, which is how the two are told apart.
 *
 * @see https://docs.beem.africa/api-reference/receive-inbound-message-or-dlr
 */
class MulticountryCallbackController
{
    /**
     * Handle the callback and answer with the empty 200 the platform expects.
     */
    public function __invoke(Request $request): Response
    {
        /** @var array<string, mixed> $payload */
        $payload = $request->except('token');

        if (array_key_exists('STATUS', $payload)) {
            MulticountryDeliveryReportReceived::dispatch(MulticountryDeliveryReport::fromPayload($payload));
        } else {
            MulticountryInboundSmsReceived::dispatch(MulticountryInboundMessage::fromPayload($payload));
        }

        return response('', 200);
    }
}
