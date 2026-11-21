<?php

declare(strict_types=1);

namespace Emanate\BeemSms\Events;

use Emanate\BeemSms\MulticountryDeliveryReport;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Fired when the Multicountry Messaging Platform pushes a delivery report.
 */
class MulticountryDeliveryReportReceived
{
    use Dispatchable;
    use SerializesModels;

    public MulticountryDeliveryReport $report;

    public function __construct(MulticountryDeliveryReport $report)
    {
        $this->report = $report;
    }
}
