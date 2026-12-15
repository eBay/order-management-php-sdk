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

readonly class PostPurchaseCase
{
    public function __construct(
        public ?string $caseId = null,
        public PostPurchaseCaseStatus|PostPurchaseCaseClosed|PostPurchaseCaseOnHold|PostPurchaseCaseOpen|null $status = null,
        public ?string $initiator = null,
        public PostPurchaseCaseReferralReason|BuyerConfirmedDelivery|ConfirmedDelivery|DamagedItemReturned|HeldAtCustoms|NoRefundForReturnShipping|OtherReferral|OtherReferralReason|ReceivedEmptyBox|RefundedBuyer|RefundNotReceived|ReplacementSent|ReturnedWrongItem|ReturnNotReceived|SellerConfirmedShipment|UnableToReachAgreement|UnresponsiveTradingPartner|null $reason = null,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            caseId: $data['caseId'] ?? null,
            status: isset($data['status']) ? PostPurchaseCaseStatus::fromArray($data['status']) : null,
            initiator: $data['initiator'] ?? null,
            reason: isset($data['reason']) ? PostPurchaseCaseReferralReason::fromArray($data['reason']) : null,
        );
    }
}
