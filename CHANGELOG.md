# Changelog

All notable changes to `beem` will be documented in this file.

## Unreleased (v1.1.0)

### Added

- Multicountry SMS callback route. Inbound messages dispatch `MulticountryInboundSmsReceived`, and delivery reports dispatch `MulticountryDeliveryReportReceived`. The route is protected by a token in the callback URL.
- `MulticountryDeliveryReport` with `STATUS_*` constants (1–11), `statusText()`, `isDelivered()`, `isUndeliverable()` and `isFinal()`.
- The Two-Way SMS callback accepts the dedicated `BEEM_TWO_WAY_TOKEN` as a `?token=` query parameter, because Beem does not document which credentials it sends.

### Changed

- README rewritten, with requirements, a contents list and a full `.env` reference.
- Composer description and keywords updated.
- Issue template links point to `wao1ook/beem`.

## v1.0 - 2026-10-29

### Added

- Full SMS API coverage: scheduling, encoding, delivery reports, sender names and templates.
- Access token authentication.
- Multicountry SMS support.
- OTP support.
- Two-Way SMS inbound callbacks.

### Changed

- Requires PHP 8.2 or later and Laravel 12 or 13.

## v0.1.3 - 2022-11-21

### What's Changed

- build(deps): bump dependabot/fetch-metadata from 1.3.3 to 1.3.4 by @dependabot in https://github.com/wao1ook/beem/pull/6
- build(deps): bump dependabot/fetch-metadata from 1.3.4 to 1.3.5 by @dependabot in https://github.com/wao1ook/beem/pull/7
- formating recipient number

**Full Changelog**: https://github.com/wao1ook/beem/compare/v0.1.2...v0.1.3

## v0.1.2 - 2022-08-26

### What's Changed

- Error Handling and two new methods by @LogicSatinn in https://github.com/wao1ook/beem/pull/4
- chore: update README.md by @JemCdo in https://github.com/wao1ook/beem/pull/5

### New Contributors

- @JemCdo made their first contribution in https://github.com/wao1ook/beem/pull/5

**Full Changelog**: https://github.com/wao1ook/beem/compare/v0.1.1...v0.1.2
