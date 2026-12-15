<?php

// Copyright 2026 eBay Inc.
//
// Licensed under the Apache License, Version 2.0 (the "License");
// you may not use this file except in compliance with the License.
// You may obtain a copy of the License at
//
//     http://www.apache.org/licenses/LICENSE-2.0
//
// Unless required by applicable law or agreed to in writing, software
// distributed under the License is distributed on an "AS IS" BASIS,
// WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
// See the License for the specific language governing permissions and
// limitations under the License.

declare(strict_types=1);

namespace EBay\OrderManagement\GraphQL\Types\CancellationOperations\CreateOrderCancellation;

readonly class OrderLineItemCancellationIneligibilityReason
{
    public function __construct(
        public ?string $code = null,
        public ?string $displayMessage = null,
        /** @var array<int, mixed> */
        public array $orderLineItemIds = [],
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self|CancellationConflictWithDispute|CancellationConflictWithFulfillment|CancellationConflictWithInquiry|CancellationConflictWithPaymentIssue|CancellationConflictWithRefund|CancellationConflictWithReturn
    {
        return match ($data['__typename'] ?? null) {
            'CancellationConflictWithDispute' => CancellationConflictWithDispute::fromArray($data),
            'CancellationConflictWithFulfillment' => CancellationConflictWithFulfillment::fromArray($data),
            'CancellationConflictWithInquiry' => CancellationConflictWithInquiry::fromArray($data),
            'CancellationConflictWithPaymentIssue' => CancellationConflictWithPaymentIssue::fromArray($data),
            'CancellationConflictWithRefund' => CancellationConflictWithRefund::fromArray($data),
            'CancellationConflictWithReturn' => CancellationConflictWithReturn::fromArray($data),
            default => new self(
                code: $data['code'] ?? null,
                displayMessage: $data['displayMessage'] ?? null,
                orderLineItemIds: $data['orderLineItemIds'] ?? [],
            ),
        };
    }
}
