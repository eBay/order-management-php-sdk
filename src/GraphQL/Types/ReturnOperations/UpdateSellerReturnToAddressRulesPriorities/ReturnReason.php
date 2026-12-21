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

readonly class ReturnReason
{
    public function __construct(
        public ?string $displayText = null,
        public ?string $code = null,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self|ArrivedLate|Counterfeit|DamagedItemReceived|Defective|DidNotLikeItem|FitCompatibilityIssue|FoundBetterPrice|ItemMiscategorized|ItemNotPickedUp|MissingParts|NoLongerNeedItem|NotAsDescribed|OrderedAccidentally|OrderedWrongSize|OtherReturnReason|PurchaseContractWithdrawal|ReturnReasonUndisclosed|WrongItemReceived
    {
        return match ($data['__typename'] ?? null) {
            'ArrivedLate' => ArrivedLate::fromArray($data),
            'Counterfeit' => Counterfeit::fromArray($data),
            'DamagedItemReceived' => DamagedItemReceived::fromArray($data),
            'Defective' => Defective::fromArray($data),
            'DidNotLikeItem' => DidNotLikeItem::fromArray($data),
            'FitCompatibilityIssue' => FitCompatibilityIssue::fromArray($data),
            'FoundBetterPrice' => FoundBetterPrice::fromArray($data),
            'ItemMiscategorized' => ItemMiscategorized::fromArray($data),
            'ItemNotPickedUp' => ItemNotPickedUp::fromArray($data),
            'MissingParts' => MissingParts::fromArray($data),
            'NoLongerNeedItem' => NoLongerNeedItem::fromArray($data),
            'NotAsDescribed' => NotAsDescribed::fromArray($data),
            'OrderedAccidentally' => OrderedAccidentally::fromArray($data),
            'OrderedWrongSize' => OrderedWrongSize::fromArray($data),
            'OtherReturnReason' => OtherReturnReason::fromArray($data),
            'PurchaseContractWithdrawal' => PurchaseContractWithdrawal::fromArray($data),
            'ReturnReasonUndisclosed' => ReturnReasonUndisclosed::fromArray($data),
            'WrongItemReceived' => WrongItemReceived::fromArray($data),
            default => new self(
                displayText: $data['displayText'] ?? null,
                code: $data['code'] ?? null,
            ),
        };
    }
}
