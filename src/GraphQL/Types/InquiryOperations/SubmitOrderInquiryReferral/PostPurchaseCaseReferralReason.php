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

namespace EBay\OrderManagement\GraphQL\Types\InquiryOperations\SubmitOrderInquiryReferral;

readonly class PostPurchaseCaseReferralReason
{
    public function __construct(
        public ?string $code = null,
        public ?string $displayText = null,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self|BuyerConfirmedDelivery|ConfirmedDelivery|DamagedItemReturned|HeldAtCustoms|NoRefundForReturnShipping|OtherReferral|OtherReferralReason|ReceivedEmptyBox|RefundedBuyer|RefundNotReceived|ReplacementSent|ReturnedWrongItem|ReturnNotReceived|SellerConfirmedShipment|UnableToReachAgreement|UnresponsiveTradingPartner
    {
        return match ($data['__typename'] ?? null) {
            'BuyerConfirmedDelivery' => BuyerConfirmedDelivery::fromArray($data),
            'ConfirmedDelivery' => ConfirmedDelivery::fromArray($data),
            'DamagedItemReturned' => DamagedItemReturned::fromArray($data),
            'HeldAtCustoms' => HeldAtCustoms::fromArray($data),
            'NoRefundForReturnShipping' => NoRefundForReturnShipping::fromArray($data),
            'OtherReferral' => OtherReferral::fromArray($data),
            'OtherReferralReason' => OtherReferralReason::fromArray($data),
            'ReceivedEmptyBox' => ReceivedEmptyBox::fromArray($data),
            'RefundedBuyer' => RefundedBuyer::fromArray($data),
            'RefundNotReceived' => RefundNotReceived::fromArray($data),
            'ReplacementSent' => ReplacementSent::fromArray($data),
            'ReturnedWrongItem' => ReturnedWrongItem::fromArray($data),
            'ReturnNotReceived' => ReturnNotReceived::fromArray($data),
            'SellerConfirmedShipment' => SellerConfirmedShipment::fromArray($data),
            'UnableToReachAgreement' => UnableToReachAgreement::fromArray($data),
            'UnresponsiveTradingPartner' => UnresponsiveTradingPartner::fromArray($data),
            default => new self(
                code: $data['code'] ?? null,
                displayText: $data['displayText'] ?? null,
            ),
        };
    }
}
