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

namespace EBay\OrderManagement\Generated\Fulfillment\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * This type is used if the seller wants to identify an order line item using the Item ID and the legacy 'Transaction ID' fields instead of using the <strong>lineitemid</strong> field in an <strong>issueRefund</strong> request.
*/
class LegacyReference implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $legacyItemId The unique identifier of a listing. Both the <strong>legacyItemId</strong> and <strong>legacyTransactionId</strong> fields are needed to identify an order line item.
    */
    private ?string $legacyItemId = null;
    
    /**
     * @var string|null $legacyTransactionId The unique identifier of a sale/transaction in legacy APIs. A 'transaction ID' is created once a buyer either purchases a 'Buy It Now' item or is committed to purchasing the item after winning an auction or having the Best Offer accepted by the seller. This value can be found in the <strong>TransactionID</strong> field under the <strong>Transaction</strong> container in the response of the <strong>GetOrders</strong> call of the Trading API. Both the <strong>legacyItemId</strong> and <strong>legacyTransactionId</strong> fields are needed to identify an order line item.
    */
    private ?string $legacyTransactionId = null;
    
    /**
     * Instantiates a new LegacyReference and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return LegacyReference
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): LegacyReference {
        return new LegacyReference();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'legacyItemId' => fn(ParseNode $n) => $o->setLegacyItemId($n->getStringValue()),
            'legacyTransactionId' => fn(ParseNode $n) => $o->setLegacyTransactionId($n->getStringValue()),
        ];
    }

    /**
     * Gets the legacyItemId property value. The unique identifier of a listing. Both the <strong>legacyItemId</strong> and <strong>legacyTransactionId</strong> fields are needed to identify an order line item.
     * @return string|null
    */
    public function getLegacyItemId(): ?string {
        return $this->legacyItemId;
    }

    /**
     * Gets the legacyTransactionId property value. The unique identifier of a sale/transaction in legacy APIs. A 'transaction ID' is created once a buyer either purchases a 'Buy It Now' item or is committed to purchasing the item after winning an auction or having the Best Offer accepted by the seller. This value can be found in the <strong>TransactionID</strong> field under the <strong>Transaction</strong> container in the response of the <strong>GetOrders</strong> call of the Trading API. Both the <strong>legacyItemId</strong> and <strong>legacyTransactionId</strong> fields are needed to identify an order line item.
     * @return string|null
    */
    public function getLegacyTransactionId(): ?string {
        return $this->legacyTransactionId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('legacyItemId', $this->getLegacyItemId());
        $writer->writeStringValue('legacyTransactionId', $this->getLegacyTransactionId());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the legacyItemId property value. The unique identifier of a listing. Both the <strong>legacyItemId</strong> and <strong>legacyTransactionId</strong> fields are needed to identify an order line item.
     * @param string|null $value Value to set for the legacyItemId property.
    */
    public function setLegacyItemId(?string $value): void {
        $this->legacyItemId = $value;
    }

    /**
     * Sets the legacyTransactionId property value. The unique identifier of a sale/transaction in legacy APIs. A 'transaction ID' is created once a buyer either purchases a 'Buy It Now' item or is committed to purchasing the item after winning an auction or having the Best Offer accepted by the seller. This value can be found in the <strong>TransactionID</strong> field under the <strong>Transaction</strong> container in the response of the <strong>GetOrders</strong> call of the Trading API. Both the <strong>legacyItemId</strong> and <strong>legacyTransactionId</strong> fields are needed to identify an order line item.
     * @param string|null $value Value to set for the legacyTransactionId property.
    */
    public function setLegacyTransactionId(?string $value): void {
        $this->legacyTransactionId = $value;
    }

}
