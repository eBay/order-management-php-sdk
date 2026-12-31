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

namespace EBay\OrderManagement\Generated\Fulfillment\Order\Item\Shipping_fulfillment;

use EBay\OrderManagement\Generated\Fulfillment\Models\ErrorResponse;
use EBay\OrderManagement\Generated\Fulfillment\Models\ShippingFulfillmentDetails;
use EBay\OrderManagement\Generated\Fulfillment\Models\ShippingFulfillmentPagedCollection;
use EBay\OrderManagement\Generated\Fulfillment\Order\Item\Shipping_fulfillment\Create_additional\Create_additionalRequestBuilder;
use EBay\OrderManagement\Generated\Fulfillment\Order\Item\Shipping_fulfillment\Item\WithFulfillmentItemRequestBuilder;
use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Builds and executes requests for operations under /order/{order-id}/shipping_fulfillment
*/
class Shipping_fulfillmentRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The create_additional property
    */
    public function create_additional(): Create_additionalRequestBuilder {
        return new Create_additionalRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Gets an item from the EBay/OrderManagement/Generated/Fulfillment.order.item.shipping_fulfillment.item collection
     * @param string $fulfillmentId This path parameter is used to specify the unique identifier of the shipping fulfillment being retrieved.<br><br>Use the <a href="/develop/api/sell/fulfillment_api#sell-fulfillment_api-shipping_fulfillment-getshippingfulfillments" target="_blank">getShippingFulfillments</a> method to retrieve fulfillment IDs.
     * @return WithFulfillmentItemRequestBuilder
    */
    public function byFulfillmentId(string $fulfillmentId): WithFulfillmentItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['fulfillmentId'] = $fulfillmentId;
        return new WithFulfillmentItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new Shipping_fulfillmentRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/order/{order%2Did}/shipping_fulfillment');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Use this method to retrieve the contents of all fulfillments currently defined for a specified order based on the order's unique identifier, <strong>orderId</strong>. This value is returned in the <a href="/develop/api/sell/fulfillment_api#sell-fulfillment_api-order-getorders" target="_blank">getOrders</a> method's <strong>members.orderId</strong> field when you search for orders by creation date or shipment status.<p>An order can have multiple fulfillment IDs, and each fulfillment ID represents a separately created fulfillment/package. This method returns the full list of fulfillments for the order, including those created with <a href="/develop/api/sell/fulfillment_api#sell-fulfillment_api-shipping_fulfillment-createshippingfulfillment" target="_blank">createShippingFulfillment</a> and those created with <a href="/develop/api/sell/fulfillment_api#sell-fulfillment_api-shipping_fulfillment-createadditionalshippingfulfillment" target="_blank">createAdditionalShippingFulfillment</a>. Sellers should expect multiple fulfillment records when they use <a href="/develop/api/sell/fulfillment_api#sell-fulfillment_api-shipping_fulfillment-createadditionalshippingfulfillment" target="_blank">createAdditionalShippingFulfillment</a>, and should read every record in the <strong>fulfillments</strong> array to see all packages and tracking numbers for the order.</p>
     * @param Shipping_fulfillmentRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<ShippingFulfillmentPagedCollection|null>
     * @throws Exception
    */
    public function get(?Shipping_fulfillmentRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                '400' => [ErrorResponse::class, 'createFromDiscriminatorValue'],
                '500' => [ErrorResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [ShippingFulfillmentPagedCollection::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * This method is used by sellers to create the initial shipping fulfillment for the specified order line items.<p>When you group an order's line items into one or more packages, each package requires a corresponding plan for handling, addressing, and shipping; this is shipping fulfillment. Use this method for the first fulfillment created for a shipment/package context: specify the line items (and quantities) included in the package, along with the shipping carrier and tracking number, and eBay associates that package with its tracking information. This method creates one shipping fulfillment for the specified order line items.</p><p>Before using this method, determine which line items are included in the package. If the package has already shipped, you should provide the date of shipment in the request. If no shipment date is provided, the current date and time is used.</p><p><strong>Correcting or replacing fulfillment details:</strong> This method is also appropriate for replace-style corrections and updates. If you call this method again for line items that already have a fulfillment created by a previous <b>createShippingFulfillment</b> call (for example, to submit a corrected tracking number), the new fulfillment supersedes the earlier fulfillment state for those line items instead of being added alongside it. Use this method when you are replacing the originally submitted fulfillment details, not when you are adding another package that must coexist separately.</p><div class="msgbox_important"><p class="msgbox_importantInDiv" data-mc-autonum="&lt;b&gt;&lt;span style=&quot;color: #dd1e31;&quot; class=&quot;mcFormatColor&quot;&gt;Important! &lt;/span&gt;&lt;/b&gt;"><span class="autonumber"><span><strong><span style="color: #dd1e31;" class="mcFormatColor">Important!</span></strong></span></span> Do not use <b>createShippingFulfillment</b> when the seller needs another package to remain separate from the original shipment. Calling this method again with a different tracking number replaces the previous tracking number; it does not add a second one. Use <a href="/develop/api/sell/fulfillment_api#sell-fulfillment_api-shipping_fulfillment-createadditionalshippingfulfillment" target="_blank">createAdditionalShippingFulfillment</a> for additional-package scenarios.</p></div><p><strong>Shipping in multiple packages:</strong> If the same line item must be shipped across multiple packages (including split quantities of a line item or a product shipped as separate physical components), you must use <a href="/develop/api/sell/fulfillment_api#sell-fulfillment_api-shipping_fulfillment-createadditionalshippingfulfillment" target="_blank">createAdditionalShippingFulfillment</a> for each additional package. For different line items in a second package, either method will work, but <a href="/develop/api/sell/fulfillment_api#sell-fulfillment_api-shipping_fulfillment-createadditionalshippingfulfillment" target="_blank">createAdditionalShippingFulfillment</a> is the recommended method for every package after the first, since it keeps the workflow simple and never overwrites an existing fulfillment. See that method for scenario-based call sequence examples.</p><p><strong>Which method should I use?</strong></p><table border="1" cellpadding="4"><tr><th>Seller scenario</th><th>Recommended method</th></tr><tr><td>First shipment/package for an order</td><td>createShippingFulfillment</td></tr><tr><td>Seller wants to correct or replace the original fulfillment details</td><td>createShippingFulfillment</td></tr><tr><td>Seller needs another package/tracking number while preserving the original fulfillment</td><td>createAdditionalShippingFulfillment</td></tr><tr><td>Seller ships the same line item across multiple packages</td><td>createAdditionalShippingFulfillment</td></tr><tr><td>Seller splits quantities of one or more line items across packages</td><td>createAdditionalShippingFulfillment</td></tr><tr><td>Seller regroups quantities from different line items into a new package</td><td>createAdditionalShippingFulfillment</td></tr></table><p><strong>Retrieving the resulting fulfillments:</strong> An order can have multiple fulfillment IDs. Each fulfillment ID represents a separately created fulfillment/package. Use <a href="/develop/api/sell/fulfillment_api#sell-fulfillment_api-shipping_fulfillment-getshippingfulfillments" target="_blank">getShippingFulfillments</a> to retrieve the full list of fulfillments for the order, or <a href="/develop/api/sell/fulfillment_api#sell-fulfillment_api-shipping_fulfillment-getshippingfulfillment" target="_blank">getShippingFulfillment</a> to retrieve one fulfillment by its <code>fulfillmentId</code>. Sellers should expect multiple fulfillment records for an order whenever they use <a href="/develop/api/sell/fulfillment_api#sell-fulfillment_api-shipping_fulfillment-createadditionalshippingfulfillment" target="_blank">createAdditionalShippingFulfillment</a>.</p><p>This method can also be used to provide proof of delivery for contested payment disputes. To do so, create a shipping fulfillment and provide shipment tracking information for all line items involved in the dispute. eBay will then pick up this information for the dispute directly.</p>
     * @param ShippingFulfillmentDetails $body fulfillment payload
     * @param Shipping_fulfillmentRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<Shipping_fulfillmentPostResponse|null>
     * @throws Exception
    */
    public function post(ShippingFulfillmentDetails $body, ?Shipping_fulfillmentRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPostRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                '400' => [ErrorResponse::class, 'createFromDiscriminatorValue'],
                '409' => [ErrorResponse::class, 'createFromDiscriminatorValue'],
                '500' => [ErrorResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [Shipping_fulfillmentPostResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Use this method to retrieve the contents of all fulfillments currently defined for a specified order based on the order's unique identifier, <strong>orderId</strong>. This value is returned in the <a href="/develop/api/sell/fulfillment_api#sell-fulfillment_api-order-getorders" target="_blank">getOrders</a> method's <strong>members.orderId</strong> field when you search for orders by creation date or shipment status.<p>An order can have multiple fulfillment IDs, and each fulfillment ID represents a separately created fulfillment/package. This method returns the full list of fulfillments for the order, including those created with <a href="/develop/api/sell/fulfillment_api#sell-fulfillment_api-shipping_fulfillment-createshippingfulfillment" target="_blank">createShippingFulfillment</a> and those created with <a href="/develop/api/sell/fulfillment_api#sell-fulfillment_api-shipping_fulfillment-createadditionalshippingfulfillment" target="_blank">createAdditionalShippingFulfillment</a>. Sellers should expect multiple fulfillment records when they use <a href="/develop/api/sell/fulfillment_api#sell-fulfillment_api-shipping_fulfillment-createadditionalshippingfulfillment" target="_blank">createAdditionalShippingFulfillment</a>, and should read every record in the <strong>fulfillments</strong> array to see all packages and tracking numbers for the order.</p>
     * @param Shipping_fulfillmentRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?Shipping_fulfillmentRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::GET;
        if ($requestConfiguration !== null) {
            $requestInfo->addHeaders($requestConfiguration->headers);
            $requestInfo->addRequestOptions(...$requestConfiguration->options);
        }
        $requestInfo->tryAddHeader('Accept', "application/json");
        return $requestInfo;
    }

    /**
     * This method is used by sellers to create the initial shipping fulfillment for the specified order line items.<p>When you group an order's line items into one or more packages, each package requires a corresponding plan for handling, addressing, and shipping; this is shipping fulfillment. Use this method for the first fulfillment created for a shipment/package context: specify the line items (and quantities) included in the package, along with the shipping carrier and tracking number, and eBay associates that package with its tracking information. This method creates one shipping fulfillment for the specified order line items.</p><p>Before using this method, determine which line items are included in the package. If the package has already shipped, you should provide the date of shipment in the request. If no shipment date is provided, the current date and time is used.</p><p><strong>Correcting or replacing fulfillment details:</strong> This method is also appropriate for replace-style corrections and updates. If you call this method again for line items that already have a fulfillment created by a previous <b>createShippingFulfillment</b> call (for example, to submit a corrected tracking number), the new fulfillment supersedes the earlier fulfillment state for those line items instead of being added alongside it. Use this method when you are replacing the originally submitted fulfillment details, not when you are adding another package that must coexist separately.</p><div class="msgbox_important"><p class="msgbox_importantInDiv" data-mc-autonum="&lt;b&gt;&lt;span style=&quot;color: #dd1e31;&quot; class=&quot;mcFormatColor&quot;&gt;Important! &lt;/span&gt;&lt;/b&gt;"><span class="autonumber"><span><strong><span style="color: #dd1e31;" class="mcFormatColor">Important!</span></strong></span></span> Do not use <b>createShippingFulfillment</b> when the seller needs another package to remain separate from the original shipment. Calling this method again with a different tracking number replaces the previous tracking number; it does not add a second one. Use <a href="/develop/api/sell/fulfillment_api#sell-fulfillment_api-shipping_fulfillment-createadditionalshippingfulfillment" target="_blank">createAdditionalShippingFulfillment</a> for additional-package scenarios.</p></div><p><strong>Shipping in multiple packages:</strong> If the same line item must be shipped across multiple packages (including split quantities of a line item or a product shipped as separate physical components), you must use <a href="/develop/api/sell/fulfillment_api#sell-fulfillment_api-shipping_fulfillment-createadditionalshippingfulfillment" target="_blank">createAdditionalShippingFulfillment</a> for each additional package. For different line items in a second package, either method will work, but <a href="/develop/api/sell/fulfillment_api#sell-fulfillment_api-shipping_fulfillment-createadditionalshippingfulfillment" target="_blank">createAdditionalShippingFulfillment</a> is the recommended method for every package after the first, since it keeps the workflow simple and never overwrites an existing fulfillment. See that method for scenario-based call sequence examples.</p><p><strong>Which method should I use?</strong></p><table border="1" cellpadding="4"><tr><th>Seller scenario</th><th>Recommended method</th></tr><tr><td>First shipment/package for an order</td><td>createShippingFulfillment</td></tr><tr><td>Seller wants to correct or replace the original fulfillment details</td><td>createShippingFulfillment</td></tr><tr><td>Seller needs another package/tracking number while preserving the original fulfillment</td><td>createAdditionalShippingFulfillment</td></tr><tr><td>Seller ships the same line item across multiple packages</td><td>createAdditionalShippingFulfillment</td></tr><tr><td>Seller splits quantities of one or more line items across packages</td><td>createAdditionalShippingFulfillment</td></tr><tr><td>Seller regroups quantities from different line items into a new package</td><td>createAdditionalShippingFulfillment</td></tr></table><p><strong>Retrieving the resulting fulfillments:</strong> An order can have multiple fulfillment IDs. Each fulfillment ID represents a separately created fulfillment/package. Use <a href="/develop/api/sell/fulfillment_api#sell-fulfillment_api-shipping_fulfillment-getshippingfulfillments" target="_blank">getShippingFulfillments</a> to retrieve the full list of fulfillments for the order, or <a href="/develop/api/sell/fulfillment_api#sell-fulfillment_api-shipping_fulfillment-getshippingfulfillment" target="_blank">getShippingFulfillment</a> to retrieve one fulfillment by its <code>fulfillmentId</code>. Sellers should expect multiple fulfillment records for an order whenever they use <a href="/develop/api/sell/fulfillment_api#sell-fulfillment_api-shipping_fulfillment-createadditionalshippingfulfillment" target="_blank">createAdditionalShippingFulfillment</a>.</p><p>This method can also be used to provide proof of delivery for contested payment disputes. To do so, create a shipping fulfillment and provide shipment tracking information for all line items involved in the dispute. eBay will then pick up this information for the dispute directly.</p>
     * @param ShippingFulfillmentDetails $body fulfillment payload
     * @param Shipping_fulfillmentRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(ShippingFulfillmentDetails $body, ?Shipping_fulfillmentRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::POST;
        if ($requestConfiguration !== null) {
            $requestInfo->addHeaders($requestConfiguration->headers);
            $requestInfo->addRequestOptions(...$requestConfiguration->options);
        }
        $requestInfo->tryAddHeader('Accept', "application/json");
        $requestInfo->setContentFromParsable($this->requestAdapter, "application/json", $body);
        return $requestInfo;
    }

    /**
     * Returns a request builder with the provided arbitrary URL. Using this method means any other path or query parameters are ignored.
     * @param string $rawUrl The raw URL to use for the request builder.
     * @return Shipping_fulfillmentRequestBuilder
    */
    public function withUrl(string $rawUrl): Shipping_fulfillmentRequestBuilder {
        return new Shipping_fulfillmentRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
