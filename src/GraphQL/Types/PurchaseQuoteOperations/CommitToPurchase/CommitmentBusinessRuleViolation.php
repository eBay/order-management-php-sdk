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

namespace EBay\OrderManagement\GraphQL\Types\PurchaseQuoteOperations\CommitToPurchase;

readonly class CommitmentBusinessRuleViolation
{
    public function __construct(
        public ?string $ruleDescription = null,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self|CommitmentAdultVerificationRequiredViolation|CommitmentBuyerAccountPolicyViolation|CommitmentBuyerAccountRestrictionViolation|CommitmentBuyerBlockedBySellerViolation|CommitmentBuyerEligibilityViolation|CommitmentBuyerItemCountLimitViolation|CommitmentBuyerLowFeedbackScoreViolation|CommitmentBuyerUpiStrikeViolation|CommitmentBuyerValidationViolation|CommitmentDailyDealItemLimitReachedViolation|CommitmentDefaultBusinessRuleViolation|CommitmentHoldByResolutionViolation|CommitmentItemNotEligibleViolation|CommitmentItemSalePendingViolation|CommitmentPriceMismatchViolation|CommitmentPrivacyUserAgreementNotAcceptedViolation|CommitmentPrivateSaleViolation|CommitmentSaleHasEndedViolation|CommitmentSelfPurchaseViolation|CommitmentSellerStoreOnVacationViolation|CommitmentShipToLocationExclusionViolation
    {
        return match ($data['__typename'] ?? null) {
            'CommitmentAdultVerificationRequiredViolation' => CommitmentAdultVerificationRequiredViolation::fromArray($data),
            'CommitmentBuyerAccountPolicyViolation' => CommitmentBuyerAccountPolicyViolation::fromArray($data),
            'CommitmentBuyerAccountRestrictionViolation' => CommitmentBuyerAccountRestrictionViolation::fromArray($data),
            'CommitmentBuyerBlockedBySellerViolation' => CommitmentBuyerBlockedBySellerViolation::fromArray($data),
            'CommitmentBuyerEligibilityViolation' => CommitmentBuyerEligibilityViolation::fromArray($data),
            'CommitmentBuyerItemCountLimitViolation' => CommitmentBuyerItemCountLimitViolation::fromArray($data),
            'CommitmentBuyerLowFeedbackScoreViolation' => CommitmentBuyerLowFeedbackScoreViolation::fromArray($data),
            'CommitmentBuyerUpiStrikeViolation' => CommitmentBuyerUpiStrikeViolation::fromArray($data),
            'CommitmentBuyerValidationViolation' => CommitmentBuyerValidationViolation::fromArray($data),
            'CommitmentDailyDealItemLimitReachedViolation' => CommitmentDailyDealItemLimitReachedViolation::fromArray($data),
            'CommitmentDefaultBusinessRuleViolation' => CommitmentDefaultBusinessRuleViolation::fromArray($data),
            'CommitmentHoldByResolutionViolation' => CommitmentHoldByResolutionViolation::fromArray($data),
            'CommitmentItemNotEligibleViolation' => CommitmentItemNotEligibleViolation::fromArray($data),
            'CommitmentItemSalePendingViolation' => CommitmentItemSalePendingViolation::fromArray($data),
            'CommitmentPriceMismatchViolation' => CommitmentPriceMismatchViolation::fromArray($data),
            'CommitmentPrivacyUserAgreementNotAcceptedViolation' => CommitmentPrivacyUserAgreementNotAcceptedViolation::fromArray($data),
            'CommitmentPrivateSaleViolation' => CommitmentPrivateSaleViolation::fromArray($data),
            'CommitmentSaleHasEndedViolation' => CommitmentSaleHasEndedViolation::fromArray($data),
            'CommitmentSelfPurchaseViolation' => CommitmentSelfPurchaseViolation::fromArray($data),
            'CommitmentSellerStoreOnVacationViolation' => CommitmentSellerStoreOnVacationViolation::fromArray($data),
            'CommitmentShipToLocationExclusionViolation' => CommitmentShipToLocationExclusionViolation::fromArray($data),
            default => new self(
                ruleDescription: $data['ruleDescription'] ?? null,
            ),
        };
    }
}
