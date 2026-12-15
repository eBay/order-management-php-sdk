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

namespace EBay\OrderManagement\GraphQL\Types\CancellationOperations\CreateItemCommitmentCancellation\Output;

readonly class ContractCancellationReason
{
    public function __construct(
        public ?string $code = null,
        public ?string $displayText = null,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self|BuyerRequestedCancellation|ContractPlacedByMistakeCancellation|FoundCheaperPriceCancellation|IncorrectPaymentMethodCancellation|IncorrectShippingAddressCancellation|IncorrectShippingMethodCancellation|LateDeliveryCancellation|NeedItemToBeShippedCancellation|OtherCancellation|OutOfStockCancellation|PickupUnavailableCancellation|RemorseCancellation|ShippingAddressIssuesCancellation|UndisclosedCancellation|UnpaidContractCancellation
    {
        return match ($data['__typename'] ?? null) {
            'BuyerRequestedCancellation' => BuyerRequestedCancellation::fromArray($data),
            'ContractPlacedByMistakeCancellation' => ContractPlacedByMistakeCancellation::fromArray($data),
            'FoundCheaperPriceCancellation' => FoundCheaperPriceCancellation::fromArray($data),
            'IncorrectPaymentMethodCancellation' => IncorrectPaymentMethodCancellation::fromArray($data),
            'IncorrectShippingAddressCancellation' => IncorrectShippingAddressCancellation::fromArray($data),
            'IncorrectShippingMethodCancellation' => IncorrectShippingMethodCancellation::fromArray($data),
            'LateDeliveryCancellation' => LateDeliveryCancellation::fromArray($data),
            'NeedItemToBeShippedCancellation' => NeedItemToBeShippedCancellation::fromArray($data),
            'OtherCancellation' => OtherCancellation::fromArray($data),
            'OutOfStockCancellation' => OutOfStockCancellation::fromArray($data),
            'PickupUnavailableCancellation' => PickupUnavailableCancellation::fromArray($data),
            'RemorseCancellation' => RemorseCancellation::fromArray($data),
            'ShippingAddressIssuesCancellation' => ShippingAddressIssuesCancellation::fromArray($data),
            'UndisclosedCancellation' => UndisclosedCancellation::fromArray($data),
            'UnpaidContractCancellation' => UnpaidContractCancellation::fromArray($data),
            default => new self(
                code: $data['code'] ?? null,
                displayText: $data['displayText'] ?? null,
            ),
        };
    }
}
