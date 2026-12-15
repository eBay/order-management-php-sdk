# ChangeLog

## 0.4.0 (12/15/2026)

### Breaking changes

- `orderReturn()`, `sellerOrderReturns()` and `proposeKeepItemWithPartialRefund()` take the `ExchangeAmountScenario` value as their own `string $scenario` parameter. It is no longer a property of their input classes, and their `toVariables()` methods are removed.
- GraphQL input classes' `fromArray()` no longer unwraps data nested under an `input` key. Pass the input object's fields directly.

- The following operations changed signature on `OrderManagementGraphQLClient`:
| Operation | Previous signature | New signature |
| --- | --- | --- |
| `orderReturn` | `orderReturn(OrderReturnInput input, ?string accessToken, ?RequestOptions requestOptions)` | `orderReturn(OrderReturnInput input, string scenario, ?string accessToken, ?RequestOptions requestOptions)` |
| `proposeKeepItemWithPartialRefund` | `proposeKeepItemWithPartialRefund(ProposeKeepItemWithPartialRefundInput input, ?string accessToken, ?RequestOptions requestOptions)` | `proposeKeepItemWithPartialRefund(ProposeKeepItemWithPartialRefundInput input, string scenario, ?string accessToken, ?RequestOptions requestOptions)` |
| `sellerOrderReturns` | `sellerOrderReturns(SellerOrderReturnsInput input, ?string accessToken, ?RequestOptions requestOptions)` | `sellerOrderReturns(SellerOrderReturnsInput input, string scenario, ?string accessToken, ?RequestOptions requestOptions)` |

### Fixed

- GraphQL fields typed as an interface now decode as the concrete class named by `__typename`. For example, `declineReturn()` returned the base `ReturnStatus` for a closed return; it now returns `ReturnClosed`. This covers the return, cancellation and inquiry status, reason and action types, among others. Data without `__typename`, or with a type the SDK does not know, still decodes as the base class.

## 0.3.1 (12/11/2026)

### Security

- Upgraded `guzzlehttp/guzzle` to `^7.16.5` to fix [CVE-2026-145603](https://www.cve.org/CVERecord?id=CVE-2026-145603), where Guzzle's cURL handlers could silently skip a malformed proxy URL and send requests directly.

## 0.3.0 (11/26/2026)

### Breaking changes

- eBay lists the Post-Order API as legacy, so it is removed. For returns, cancellations and inquiries, use the GraphQL operations.
- The return rule listing group and in-store return operations are no longer in eBay's GraphQL schema, so they are removed.

- The following clients were removed:
  - `PostOrderApiClient`
- The following operations were removed from `OrderManagementGraphQLClient`:
  - `addListingsToReturnRuleListingGroup`
  - `createInStoreReturn`
  - `createReturnRuleListingGroup`
  - `deleteReturnRuleListingGroup`
  - `returnRuleListingGroup`
- The following members were removed from `OrderManagementClient`:
  - `$postOrderApi`
- The following operations changed signature on `FulfillmentClient`:
| Operation | Previous signature | New signature |
| --- | --- | --- |
| `getOrder` | `getOrder(string orderId, ?string fieldGroups, ?string accessToken, ?RequestOptions requestOptions)` | `getOrder(string orderId, ?\EBay\OrderManagement\Generated\Fulfillment\Order\Item\GetFieldGroupsQueryParameterType fieldGroups, ?string accessToken, ?RequestOptions requestOptions)` |
| `getOrders` | `getOrders(?string fieldGroups, ?string filter, ?string limit, ?string offset, ?string orderIds, ?string accessToken, ?RequestOptions requestOptions)` | `getOrders(?\EBay\OrderManagement\Generated\Fulfillment\Order\GetFieldGroupsQueryParameterType fieldGroups, ?string filter, ?string limit, ?string offset, ?string orderIds, ?string accessToken, ?RequestOptions requestOptions)` |

### Security

- `KiotaAuthProvider` created with an empty `$allowedHosts` list no longer returns the access token for every host. It now requires the URL's host to be in the list.

### Added

- The following operations were added to `FulfillmentClient`:
  - `createAdditionalShippingFulfillment`

- Local mock servers: a base URL may use plain `http` when its host is a loopback host (`127.0.0.1`, `::1` or `localhost`) that you also pass in `$allowedHosts`, for example `allowedHosts: ['127.0.0.1']`. Every other host still requires `https`. `OrderManagementConfiguration::LOOPBACK_HOSTS` lists the loopback hosts.
- `OrderManagementConfiguration::untrustedReason()` says why a URL may not receive the access token, and `OrderManagementConfiguration::normalizeHost()` normalizes a host the same way the SDK compares hosts.

### Changed

- Updated the `fulfillment` OpenAPI document to the latest definitions.
- Updated the GraphQL schema to the latest definitions.
- Hosts are compared lowercased and without IPv6 brackets, so `[::1]` and `::1` match.
- A rejected base URL now says whether the scheme or the host is not trusted.
- Fixed multipart uploads so `uploadEvidenceFile` send the file through Kiota.
- Multipart upload methods accept a string or a PSR-7 stream and require `microsoft/kiota-abstractions` 2.3 or later.

## 0.2.0 (09/14/2026)

### Breaking changes

#### Changed signatures

`FulfillmentClient`:

| Operation | Previous parameters | Current parameters |
| --- | --- | --- |
| `uploadEvidenceFile` | `(string $paymentDisputeId, ?string $accessToken, ?RequestOptions $requestOptions)` | `(string $paymentDisputeId, mixed $body, ?string $accessToken, ?RequestOptions $requestOptions)` |

`LogisticsClient`:

| Operation | Previous parameters | Current parameters |
| --- | --- | --- |
| `createFromShippingQuote` | `(CreateShipmentFromQuoteRequest $body, ?string $accessToken, ?RequestOptions $requestOptions)` | `(CreateShipmentFromQuoteRequest $body, ?string $xEBAYCMARKETPLACEID, ?string $accessToken, ?RequestOptions $requestOptions)` |
| `createShippingQuote` | `(ShippingQuoteRequest $body, ?string $accessToken, ?RequestOptions $requestOptions)` | `(ShippingQuoteRequest $body, ?string $xEBAYCMARKETPLACEID, ?string $accessToken, ?RequestOptions $requestOptions)` |

`OrderManagementGraphQLClient`:

| Operation | Previous parameters | Current parameters |
| --- | --- | --- |
| `purchaseQuotes` | `(?string $accessToken, ?RequestOptions $requestOptions)` | `(PurchaseQuotesInput $input, ?string $accessToken, ?RequestOptions $requestOptions)` |

### Added

- REST client `PostOrderApiClient` and its `OrderManagementClient::$postOrderApi` member.
