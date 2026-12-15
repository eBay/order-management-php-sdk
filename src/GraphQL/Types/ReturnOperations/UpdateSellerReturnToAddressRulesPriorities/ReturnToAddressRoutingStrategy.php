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

namespace EBay\OrderManagement\GraphQL\Types\ReturnOperations\UpdateSellerReturnToAddressRulesPriorities;

readonly class ReturnToAddressRoutingStrategy
{
    public function __construct(
        public ?string $code = null,
        public ?string $displayText = null,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self|ReturnToNearestSellerAddressStrategy|ReturnToOriginalShipFromAddressStrategy|ReturnToSpecificAddressStrategy
    {
        return match ($data['__typename'] ?? null) {
            'ReturnToNearestSellerAddressStrategy' => ReturnToNearestSellerAddressStrategy::fromArray($data),
            'ReturnToOriginalShipFromAddressStrategy' => ReturnToOriginalShipFromAddressStrategy::fromArray($data),
            'ReturnToSpecificAddressStrategy' => ReturnToSpecificAddressStrategy::fromArray($data),
            default => new self(
                code: $data['code'] ?? null,
                displayText: $data['displayText'] ?? null,
            ),
        };
    }
}
