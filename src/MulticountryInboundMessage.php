<?php

declare(strict_types=1);

namespace Emanate\BeemSms;

use Illuminate\Contracts\Support\Arrayable;

/**
 * A mobile-originated message forwarded by the Beem Multicountry Messaging Platform.
 *
 * @see https://docs.beem.africa/guides/multicountry-sms/inbound-two-way
 *
 * @implements Arrayable<string, mixed>
 */
class MulticountryInboundMessage implements Arrayable
{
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
     * The original message ID, when the message is a reply to one you sent (ID).
     */
    public function id(): ?string
    {
        return $this->string('ID');
    }

    /**
     * The sender's MSISDN or alphanumeric address (SOURCEADDR).
     */
    public function from(): ?string
    {
        return $this->string('SOURCEADDR');
    }

    /**
     * Your short code or long number that received the message (DESTADDR).
     */
    public function to(): ?string
    {
        return $this->string('DESTADDR');
    }

    /**
     * The message body (MESSAGE).
     */
    public function text(): ?string
    {
        return $this->string('MESSAGE');
    }

    /**
     * The first word of the message (KEYWORD), falling back to parsing the body.
     */
    public function keyword(): ?string
    {
        $keyword = $this->string('KEYWORD');

        if ($keyword !== null && $keyword !== '') {
            return $keyword;
        }

        // Not trim(), which Pint's mb_str_functions rule rewrites to the PHP 8.4-only mb_trim().
        $text = (string) preg_replace('/^\s+|\s+$/u', '', (string) $this->text());

        return $text === '' ? null : explode(' ', $text)[0];
    }

    /**
     * Type of Number of the sender address (SOURCEADDRTON).
     */
    public function sourceAddressTon(): ?int
    {
        return $this->integer('SOURCEADDRTON');
    }

    /**
     * Numbering Plan Indicator of the sender address (SOURCEADDRNPI).
     */
    public function sourceAddressNpi(): ?int
    {
        return $this->integer('SOURCEADDRNPI');
    }

    /**
     * Validity period in seconds (VP).
     */
    public function validityPeriod(): ?int
    {
        return $this->integer('VP');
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

    protected function integer(string $key): ?int
    {
        $value = $this->payload[$key] ?? null;

        return is_numeric($value) ? (int) $value : null;
    }
}
