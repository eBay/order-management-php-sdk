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

namespace EBay\OrderManagement\Generated\Fulfillment\Payment_dispute_summary;

use EBay\OrderManagement\Generated\Fulfillment\Models\DisputeSummaryResponse;
use EBay\OrderManagement\Generated\Fulfillment\Models\ErrorResponse;
use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Builds and executes requests for operations under /payment_dispute_summary
*/
class Payment_dispute_summaryRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new Payment_dispute_summaryRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/payment_dispute_summary{?buyer_username*,limit*,offset*,open_date_from*,open_date_to*,order_id*,payment_dispute_status*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * This method is used to retrieve one or more payment disputes filed against the seller. These payment disputes can be open or recently closed. The following filter types are available in the request payload to control the payment disputes that are returned:<ul><li>Dispute filed against a specific order (<strong>order_id</strong> parameter is used)</li><li>Dispute(s) filed by a specific buyer (<strong>buyer_username</strong> parameter is used)</li><li>Dispute(s) filed within a specific date range (<strong>open_date_from</strong> and/or <strong>open_date_to</strong> parameters are used)</li><li>Disputes in a specific state (<strong>payment_dispute_status</strong> parameter is used)</li></ul>More than one of these filter types can be used together. See the request payload request fields for more information about how each filter is used.<br><br>If none of the filters are used, all open and recently closed payment disputes are returned.<br><br>Pagination is also available. See the <strong>limit</strong> and <strong>offset</strong> fields for more information on how pagination is used for this method.
     * @param Payment_dispute_summaryRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<DisputeSummaryResponse|null>
     * @throws Exception
    */
    public function get(?Payment_dispute_summaryRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                '400' => [ErrorResponse::class, 'createFromDiscriminatorValue'],
                '500' => [ErrorResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [DisputeSummaryResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * This method is used to retrieve one or more payment disputes filed against the seller. These payment disputes can be open or recently closed. The following filter types are available in the request payload to control the payment disputes that are returned:<ul><li>Dispute filed against a specific order (<strong>order_id</strong> parameter is used)</li><li>Dispute(s) filed by a specific buyer (<strong>buyer_username</strong> parameter is used)</li><li>Dispute(s) filed within a specific date range (<strong>open_date_from</strong> and/or <strong>open_date_to</strong> parameters are used)</li><li>Disputes in a specific state (<strong>payment_dispute_status</strong> parameter is used)</li></ul>More than one of these filter types can be used together. See the request payload request fields for more information about how each filter is used.<br><br>If none of the filters are used, all open and recently closed payment disputes are returned.<br><br>Pagination is also available. See the <strong>limit</strong> and <strong>offset</strong> fields for more information on how pagination is used for this method.
     * @param Payment_dispute_summaryRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?Payment_dispute_summaryRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::GET;
        if ($requestConfiguration !== null) {
            $requestInfo->addHeaders($requestConfiguration->headers);
            if ($requestConfiguration->queryParameters !== null) {
                $requestInfo->setQueryParameters($requestConfiguration->queryParameters);
            }
            $requestInfo->addRequestOptions(...$requestConfiguration->options);
        }
        $requestInfo->tryAddHeader('Accept', "application/json");
        return $requestInfo;
    }

    /**
     * Returns a request builder with the provided arbitrary URL. Using this method means any other path or query parameters are ignored.
     * @param string $rawUrl The raw URL to use for the request builder.
     * @return Payment_dispute_summaryRequestBuilder
    */
    public function withUrl(string $rawUrl): Payment_dispute_summaryRequestBuilder {
        return new Payment_dispute_summaryRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
