<?php

declare(strict_types=1);

namespace Emanate\BeemSms;

use Illuminate\Contracts\Support\Arrayable;

/**
 * A delivery report (DLR) pushed by the Beem Multicountry Messaging Platform.
 *
 * Delivery reports are requested per message with MulticountrySms::deliveryReport().
 *
 * @see https://docs.beem.africa/guides/multicountry-sms/delivery-reports
 *
 * @implements Arrayable<string, mixed>
 */
class MulticountryDeliveryReport implements Arrayable
{
    public const STATUS_DELIVERED = 1;

    public const STATUS_IN_PROCESS = 2;

    public const STATUS_FAILED = 3;

    public const STATUS_DELETED = 4;

    public const STATUS_EXPIRED = 5;

    public const STATUS_REJECTED = 6;

    public const STATUS_CANCELED = 7;

    public const STATUS_QUEUED = 8;

    public const STATUS_ORPHANED = 9;

    public const STATUS_RELAYED = 10;

    public const STATUS_UNKNOWN = 11;

    /**
     * Every documented DLR status and its meaning.
     *
     * @var array<int, string>
     */
    public const STATUSES = [
        self::STATUS_DELIVERED => 'Delivered',
        self::STATUS_IN_PROCESS => 'In process',
        self::STATUS_FAILED => 'Failed',
        self::STATUS_DELETED => 'Deleted',
        self::STATUS_EXPIRED => 'Expired',
        self::STATUS_REJECTED => 'Rejected',
        self::STATUS_CANCELED => 'Canceled',
        self::STATUS_QUEUED => 'Queued',
        self::STATUS_ORPHANED => 'Orphaned',
        self::STATUS_RELAYED => 'Relayed',
        self::STATUS_UNKNOWN => 'Unknown',
    ];

    /**
     * Statuses after which the message will not be delivered.
     *
     * @var array<int, int>
     */
    public const UNDELIVERABLE_STATUSES = [
        self::STATUS_FAILED,
        self::STATUS_DELETED,
        self::STATUS_EXPIRED,
        self::STATUS_REJECTED,
        self::STATUS_CANCELED,
    ];

    /**
     * The raw callback payload, as received.
     *
     * @var array<string, mixed>
     */
    protected array $payload;

    /**
     * @param  array<string, mixed>  $payload
     */
    public function __construct(array $payload)
    {
        $this->payload = $payload;
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public static function fromPayload(array $payload): self
    {
        return new self($payload);
    }

    /**
     * The ID of the message this report is about: DLRID when present, otherwise ID.
     *
     * This is the `msgid` returned when the message was sent.
     */
    public function messageId(): ?string
    {
        $dlrId = $this->string('DLRID');

        return $dlrId !== null && $dlrId !== '' ? $dlrId : $this->string('ID');
    }

    /**
     * The destination the message was sent to (DESTADDR).
     */
    public function to(): ?string
    {
        return $this->string('DESTADDR');
    }

    /**
     * The sender address the message was sent from (SOURCEADDR).
     */
    public function from(): ?string
    {
        return $this->string('SOURCEADDR');
    }

    /**
     * The numeric DLR status (STATUS). See the STATUS_* constants.
     */
    public function status(): ?int
    {
        $value = $this->payload['STATUS'] ?? null;

        return is_numeric($value) ? (int) $value : null;
    }

    /**
     * A readable description of the status, for example `Delivered`.
     */
    public function statusText(): string
    {
        return self::STATUSES[$this->status() ?? self::STATUS_UNKNOWN] ?? self::STATUSES[self::STATUS_UNKNOWN];
    }

    /**
     * Any status text sent with the report (MESSAGE).
     */
    public function message(): ?string
    {
        return $this->string('MESSAGE');
    }

    public function isDelivered(): bool
    {
        return $this->status() === self::STATUS_DELIVERED;
    }

    /**
     * Whether the message will not be delivered: failed, deleted, expired, rejected or canceled.
     */
    public function isUndeliverable(): bool
    {
        return in_array($this->status(), self::UNDELIVERABLE_STATUSES, true);
    }

    /**
     * Whether the status is final, so no further report is expected.
     */
    public function isFinal(): bool
    {
        return $this->isDelivered() || $this->isUndeliverable();
    }

    /**
     * The raw callback payload, as received.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return $this->payload;
    }

    protected function string(string $key): ?string
    {
        $value = $this->payload[$key] ?? null;

        return is_scalar($value) ? (string) $value : null;
    }
}
