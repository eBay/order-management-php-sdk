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
 * This type contains the details on all fulfillments associated with the specified order.
*/
class ShippingFulfillmentPagedCollection implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<ShippingFulfillment>|null $fulfillments This array contains one or more fulfillments associated with the order specified in the path parameter. This is the full list of fulfillments for the order, so it contains multiple fulfillment records if the seller has used <strong>createAdditionalShippingFulfillment</strong> to create additional fulfillments.
    */
    private ?array $fulfillments = null;
    
    /**
     * @var int|null $limit The maximum number of fulfillments that can be returned per page of results.
    */
    private ?int $limit = null;
    
    /**
     * @var string|null $next The URI of the next page of results, if one exists.
    */
    private ?string $next = null;
    
    /**
     * @var int|null $offset The number of fulfillments to skip before rendering this page.
    */
    private ?int $offset = null;
    
    /**
     * @var string|null $prev The URI of the previous page of results, if one exists.
    */
    private ?string $prev = null;
    
    /**
     * @var int|null $total The total number of fulfillments in the specified order.<br><br><span class="tablenote"><strong>Note:</strong> If no fulfillments are found for the order, this field is returned with a value of <code>0</code>.</span>
    */
    private ?int $total = null;
    
    /**
     * @var array<ErrorDetail>|null $warnings This array is only returned if one or more errors or warnings occur with the call request.
    */
    private ?array $warnings = null;
    
    /**
     * Instantiates a new ShippingFulfillmentPagedCollection and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ShippingFulfillmentPagedCollection
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ShippingFulfillmentPagedCollection {
        return new ShippingFulfillmentPagedCollection();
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
            'fulfillments' => fn(ParseNode $n) => $o->setFulfillments($n->getCollectionOfObjectValues([ShippingFulfillment::class, 'createFromDiscriminatorValue'])),
            'limit' => fn(ParseNode $n) => $o->setLimit($n->getIntegerValue()),
            'next' => fn(ParseNode $n) => $o->setNext($n->getStringValue()),
            'offset' => fn(ParseNode $n) => $o->setOffset($n->getIntegerValue()),
            'prev' => fn(ParseNode $n) => $o->setPrev($n->getStringValue()),
            'total' => fn(ParseNode $n) => $o->setTotal($n->getIntegerValue()),
            'warnings' => fn(ParseNode $n) => $o->setWarnings($n->getCollectionOfObjectValues([ErrorDetail::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the fulfillments property value. This array contains one or more fulfillments associated with the order specified in the path parameter. This is the full list of fulfillments for the order, so it contains multiple fulfillment records if the seller has used <strong>createAdditionalShippingFulfillment</strong> to create additional fulfillments.
     * @return array<ShippingFulfillment>|null
    */
    public function getFulfillments(): ?array {
        return $this->fulfillments;
    }

    /**
     * Gets the limit property value. The maximum number of fulfillments that can be returned per page of results.
     * @return int|null
    */
    public function getLimit(): ?int {
        return $this->limit;
    }

    /**
     * Gets the next property value. The URI of the next page of results, if one exists.
     * @return string|null
    */
    public function getNext(): ?string {
        return $this->next;
    }

    /**
     * Gets the offset property value. The number of fulfillments to skip before rendering this page.
     * @return int|null
    */
    public function getOffset(): ?int {
        return $this->offset;
    }

    /**
     * Gets the prev property value. The URI of the previous page of results, if one exists.
     * @return string|null
    */
    public function getPrev(): ?string {
        return $this->prev;
    }

    /**
     * Gets the total property value. The total number of fulfillments in the specified order.<br><br><span class="tablenote"><strong>Note:</strong> If no fulfillments are found for the order, this field is returned with a value of <code>0</code>.</span>
     * @return int|null
    */
    public function getTotal(): ?int {
        return $this->total;
    }

    /**
     * Gets the warnings property value. This array is only returned if one or more errors or warnings occur with the call request.
     * @return array<ErrorDetail>|null
    */
    public function getWarnings(): ?array {
        return $this->warnings;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('fulfillments', $this->getFulfillments());
        $writer->writeIntegerValue('limit', $this->getLimit());
        $writer->writeStringValue('next', $this->getNext());
        $writer->writeIntegerValue('offset', $this->getOffset());
        $writer->writeStringValue('prev', $this->getPrev());
        $writer->writeIntegerValue('total', $this->getTotal());
        $writer->writeCollectionOfObjectValues('warnings', $this->getWarnings());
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
     * Sets the fulfillments property value. This array contains one or more fulfillments associated with the order specified in the path parameter. This is the full list of fulfillments for the order, so it contains multiple fulfillment records if the seller has used <strong>createAdditionalShippingFulfillment</strong> to create additional fulfillments.
     * @param array<ShippingFulfillment>|null $value Value to set for the fulfillments property.
    */
    public function setFulfillments(?array $value): void {
        $this->fulfillments = $value;
    }

    /**
     * Sets the limit property value. The maximum number of fulfillments that can be returned per page of results.
     * @param int|null $value Value to set for the limit property.
    */
    public function setLimit(?int $value): void {
        $this->limit = $value;
    }

    /**
     * Sets the next property value. The URI of the next page of results, if one exists.
     * @param string|null $value Value to set for the next property.
    */
    public function setNext(?string $value): void {
        $this->next = $value;
    }

    /**
     * Sets the offset property value. The number of fulfillments to skip before rendering this page.
     * @param int|null $value Value to set for the offset property.
    */
    public function setOffset(?int $value): void {
        $this->offset = $value;
    }

    /**
     * Sets the prev property value. The URI of the previous page of results, if one exists.
     * @param string|null $value Value to set for the prev property.
    */
    public function setPrev(?string $value): void {
        $this->prev = $value;
    }

    /**
     * Sets the total property value. The total number of fulfillments in the specified order.<br><br><span class="tablenote"><strong>Note:</strong> If no fulfillments are found for the order, this field is returned with a value of <code>0</code>.</span>
     * @param int|null $value Value to set for the total property.
    */
    public function setTotal(?int $value): void {
        $this->total = $value;
    }

    /**
     * Sets the warnings property value. This array is only returned if one or more errors or warnings occur with the call request.
     * @param array<ErrorDetail>|null $value Value to set for the warnings property.
    */
    public function setWarnings(?array $value): void {
        $this->warnings = $value;
    }

}
