<?php

declare(strict_types=1);

namespace Emanate\BeemSms\Events;

use Emanate\BeemSms\MulticountryInboundMessage;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Fired when the Multicountry Messaging Platform forwards a mobile-originated message.
 */
class MulticountryInboundSmsReceived
{
    use Dispatchable;
    use SerializesModels;

    public MulticountryInboundMessage $message;

    public function __construct(MulticountryInboundMessage $message)
    {
        $this->message = $message;
    }
}
