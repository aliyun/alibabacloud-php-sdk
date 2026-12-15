<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AccessAnalyzer\V20240201;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\ApplyArchiveRuleRequest;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\ApplyArchiveRuleResponse;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\CreateAnalyzerRequest;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\CreateAnalyzerResponse;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\CreateArchiveRuleRequest;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\CreateArchiveRuleResponse;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\DeleteAnalyzerRequest;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\DeleteAnalyzerResponse;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\DeleteArchiveRuleRequest;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\DeleteArchiveRuleResponse;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GenerateFindingRecommendationRequest;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GenerateFindingRecommendationResponse;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetAnalyzedResourceRequest;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetAnalyzedResourceResponse;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetAnalyzerRequest;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetAnalyzerResponse;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetArchiveRuleRequest;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetArchiveRuleResponse;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingRecommendationRequest;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingRecommendationResponse;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingRequest;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingResponse;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingsStatisticsRequest;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingsStatisticsResponse;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\ListAnalyzedResourcesRequest;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\ListAnalyzedResourcesResponse;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\ListAnalyzersRequest;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\ListAnalyzersResponse;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\ListArchiveRulesRequest;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\ListArchiveRulesResponse;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\ListFindingsRequest;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\ListFindingsResponse;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\StartResourceScanRequest;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\StartResourceScanResponse;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\UpdateArchiveRuleRequest;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\UpdateArchiveRuleResponse;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\UpdateFindingsRequest;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\UpdateFindingsResponse;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\ValidatePolicyRequest;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\ValidatePolicyResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class AccessAnalyzer extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'AccessAnalyzer';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('accessanalyzer', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
    }

    /**
     * @param string   $productId
     * @param string   $regionId
     * @param string   $endpointRule
     * @param string   $network
     * @param string   $suffix
     * @param string[] $endpointMap
     * @param string   $endpoint
     *
     * @return string
     */
    public function getEndpoint($productId, $regionId, $endpointRule, $network, $suffix, $endpointMap, $endpoint)
    {
        if (null !== $endpoint) {
            return $endpoint;
        }

        if (null !== $endpointMap && null !== @$endpointMap[$regionId]) {
            return @$endpointMap[$regionId];
        }

        return Utils::getEndpointRules($productId, $regionId, $endpointRule, $network, $suffix);
    }

    /**
     * Archives findings that match the specified archive rule.
     *
     * @param request - ApplyArchiveRuleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ApplyArchiveRuleResponse
     *
     * @param ApplyArchiveRuleRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return ApplyArchiveRuleResponse
     */
    public function applyArchiveRuleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->analyzerName) {
            @$query['AnalyzerName'] = $request->analyzerName;
        }

        if (null !== $request->ruleName) {
            @$query['RuleName'] = $request->ruleName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ApplyArchiveRule',
            'version' => '2024-02-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ApplyArchiveRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Archives findings that match the specified archive rule.
     *
     * @param request - ApplyArchiveRuleRequest
     *
     * @returns ApplyArchiveRuleResponse
     *
     * @param ApplyArchiveRuleRequest $request
     *
     * @return ApplyArchiveRuleResponse
     */
    public function applyArchiveRule($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->applyArchiveRuleWithOptions($request, $runtime);
    }

    /**
     * Creates a new Analyzer to analyze over-privileged access or external access for an account or resource directory.
     *
     * @param request - CreateAnalyzerRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAnalyzerResponse
     *
     * @param CreateAnalyzerRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return CreateAnalyzerResponse
     */
    public function createAnalyzerWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->analyzerName) {
            @$body['AnalyzerName'] = $request->analyzerName;
        }

        $bodyFlat = [];
        if (null !== $request->configuration) {
            @$bodyFlat['Configuration'] = $request->configuration;
        }

        if (null !== $request->scope) {
            @$body['Scope'] = $request->scope;
        }

        if (null !== $request->type) {
            @$body['Type'] = $request->type;
        }

        $body = Dara::merge([
        ], $body, Utils::query($bodyFlat));
        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateAnalyzer',
            'version' => '2024-02-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateAnalyzerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a new Analyzer to analyze over-privileged access or external access for an account or resource directory.
     *
     * @param request - CreateAnalyzerRequest
     *
     * @returns CreateAnalyzerResponse
     *
     * @param CreateAnalyzerRequest $request
     *
     * @return CreateAnalyzerResponse
     */
    public function createAnalyzer($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createAnalyzerWithOptions($request, $runtime);
    }

    /**
     * Creates an archive rule for an analyzer to automatically archive findings that meet the specified conditions.
     *
     * @remarks
     * Note: The Filter field does not support Status as a filter key. You can create a maximum of 100 archive rules for each analyzer.
     *
     * @param request - CreateArchiveRuleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateArchiveRuleResponse
     *
     * @param CreateArchiveRuleRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return CreateArchiveRuleResponse
     */
    public function createArchiveRuleWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->analyzerName) {
            @$body['AnalyzerName'] = $request->analyzerName;
        }

        $bodyFlat = [];
        if (null !== $request->filter) {
            @$bodyFlat['Filter'] = $request->filter;
        }

        if (null !== $request->ruleName) {
            @$body['RuleName'] = $request->ruleName;
        }

        $body = Dara::merge([
        ], $body, Utils::query($bodyFlat));
        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateArchiveRule',
            'version' => '2024-02-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateArchiveRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an archive rule for an analyzer to automatically archive findings that meet the specified conditions.
     *
     * @remarks
     * Note: The Filter field does not support Status as a filter key. You can create a maximum of 100 archive rules for each analyzer.
     *
     * @param request - CreateArchiveRuleRequest
     *
     * @returns CreateArchiveRuleResponse
     *
     * @param CreateArchiveRuleRequest $request
     *
     * @return CreateArchiveRuleResponse
     */
    public function createArchiveRule($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createArchiveRuleWithOptions($request, $runtime);
    }

    /**
     * Deletes an Analyzer with the specified name.
     *
     * @param request - DeleteAnalyzerRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteAnalyzerResponse
     *
     * @param DeleteAnalyzerRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return DeleteAnalyzerResponse
     */
    public function deleteAnalyzerWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->analyzerName) {
            @$body['AnalyzerName'] = $request->analyzerName;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteAnalyzer',
            'version' => '2024-02-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteAnalyzerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an Analyzer with the specified name.
     *
     * @param request - DeleteAnalyzerRequest
     *
     * @returns DeleteAnalyzerResponse
     *
     * @param DeleteAnalyzerRequest $request
     *
     * @return DeleteAnalyzerResponse
     */
    public function deleteAnalyzer($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteAnalyzerWithOptions($request, $runtime);
    }

    /**
     * Deletes an archive rule under a specified Analyzer.
     *
     * @param request - DeleteArchiveRuleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteArchiveRuleResponse
     *
     * @param DeleteArchiveRuleRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return DeleteArchiveRuleResponse
     */
    public function deleteArchiveRuleWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->analyzerName) {
            @$body['AnalyzerName'] = $request->analyzerName;
        }

        if (null !== $request->ruleName) {
            @$body['RuleName'] = $request->ruleName;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteArchiveRule',
            'version' => '2024-02-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteArchiveRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an archive rule under a specified Analyzer.
     *
     * @param request - DeleteArchiveRuleRequest
     *
     * @returns DeleteArchiveRuleResponse
     *
     * @param DeleteArchiveRuleRequest $request
     *
     * @return DeleteArchiveRuleResponse
     */
    public function deleteArchiveRule($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteArchiveRuleWithOptions($request, $runtime);
    }

    /**
     * Generates governance recommendations based on the specified analyzer and finding.
     *
     * @param request - GenerateFindingRecommendationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GenerateFindingRecommendationResponse
     *
     * @param GenerateFindingRecommendationRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return GenerateFindingRecommendationResponse
     */
    public function generateFindingRecommendationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->analyzerName) {
            @$query['AnalyzerName'] = $request->analyzerName;
        }

        if (null !== $request->findingId) {
            @$query['FindingId'] = $request->findingId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GenerateFindingRecommendation',
            'version' => '2024-02-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GenerateFindingRecommendationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Generates governance recommendations based on the specified analyzer and finding.
     *
     * @param request - GenerateFindingRecommendationRequest
     *
     * @returns GenerateFindingRecommendationResponse
     *
     * @param GenerateFindingRecommendationRequest $request
     *
     * @return GenerateFindingRecommendationResponse
     */
    public function generateFindingRecommendation($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->generateFindingRecommendationWithOptions($request, $runtime);
    }

    /**
     * Queries the analysis details of a specified resource in Analyzer.
     *
     * @param request - GetAnalyzedResourceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAnalyzedResourceResponse
     *
     * @param GetAnalyzedResourceRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return GetAnalyzedResourceResponse
     */
    public function getAnalyzedResourceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = Utils::query($request->toMap());
        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAnalyzedResource',
            'version' => '2024-02-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAnalyzedResourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the analysis details of a specified resource in Analyzer.
     *
     * @param request - GetAnalyzedResourceRequest
     *
     * @returns GetAnalyzedResourceResponse
     *
     * @param GetAnalyzedResourceRequest $request
     *
     * @return GetAnalyzedResourceResponse
     */
    public function getAnalyzedResource($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAnalyzedResourceWithOptions($request, $runtime);
    }

    /**
     * Queries the details of an Analyzer with the specified name.
     *
     * @param request - GetAnalyzerRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAnalyzerResponse
     *
     * @param GetAnalyzerRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return GetAnalyzerResponse
     */
    public function getAnalyzerWithOptions($request, $runtime)
    {
        $request->validate();
        $query = Utils::query($request->toMap());
        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAnalyzer',
            'version' => '2024-02-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAnalyzerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of an Analyzer with the specified name.
     *
     * @param request - GetAnalyzerRequest
     *
     * @returns GetAnalyzerResponse
     *
     * @param GetAnalyzerRequest $request
     *
     * @return GetAnalyzerResponse
     */
    public function getAnalyzer($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAnalyzerWithOptions($request, $runtime);
    }

    /**
     * Queries the details of an archive rule under a specified analyzer.
     *
     * @param request - GetArchiveRuleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetArchiveRuleResponse
     *
     * @param GetArchiveRuleRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return GetArchiveRuleResponse
     */
    public function getArchiveRuleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = Utils::query($request->toMap());
        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetArchiveRule',
            'version' => '2024-02-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetArchiveRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of an archive rule under a specified analyzer.
     *
     * @param request - GetArchiveRuleRequest
     *
     * @returns GetArchiveRuleResponse
     *
     * @param GetArchiveRuleRequest $request
     *
     * @return GetArchiveRuleResponse
     */
    public function getArchiveRule($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getArchiveRuleWithOptions($request, $runtime);
    }

    /**
     * Queries the details of a specified finding.
     *
     * @param request - GetFindingRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetFindingResponse
     *
     * @param GetFindingRequest $request
     * @param RuntimeOptions    $runtime
     *
     * @return GetFindingResponse
     */
    public function getFindingWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->analyzerName) {
            @$query['AnalyzerName'] = $request->analyzerName;
        }

        if (null !== $request->findingId) {
            @$query['FindingId'] = $request->findingId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetFinding',
            'version' => '2024-02-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetFindingResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a specified finding.
     *
     * @param request - GetFindingRequest
     *
     * @returns GetFindingResponse
     *
     * @param GetFindingRequest $request
     *
     * @return GetFindingResponse
     */
    public function getFinding($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getFindingWithOptions($request, $runtime);
    }

    /**
     * Queries the governance recommendations generated for a specified finding.
     *
     * @param request - GetFindingRecommendationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetFindingRecommendationResponse
     *
     * @param GetFindingRecommendationRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return GetFindingRecommendationResponse
     */
    public function getFindingRecommendationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->analyzerName) {
            @$query['AnalyzerName'] = $request->analyzerName;
        }

        if (null !== $request->findingId) {
            @$query['FindingId'] = $request->findingId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetFindingRecommendation',
            'version' => '2024-02-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetFindingRecommendationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the governance recommendations generated for a specified finding.
     *
     * @param request - GetFindingRecommendationRequest
     *
     * @returns GetFindingRecommendationResponse
     *
     * @param GetFindingRecommendationRequest $request
     *
     * @return GetFindingRecommendationResponse
     */
    public function getFindingRecommendation($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getFindingRecommendationWithOptions($request, $runtime);
    }

    /**
     * Retrieves the statistics information of analysis results for a specified analyzer.
     *
     * @param request - GetFindingsStatisticsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetFindingsStatisticsResponse
     *
     * @param GetFindingsStatisticsRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return GetFindingsStatisticsResponse
     */
    public function getFindingsStatisticsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->analyzerName) {
            @$query['AnalyzerName'] = $request->analyzerName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetFindingsStatistics',
            'version' => '2024-02-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetFindingsStatisticsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the statistics information of analysis results for a specified analyzer.
     *
     * @param request - GetFindingsStatisticsRequest
     *
     * @returns GetFindingsStatisticsResponse
     *
     * @param GetFindingsStatisticsRequest $request
     *
     * @return GetFindingsStatisticsResponse
     */
    public function getFindingsStatistics($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getFindingsStatisticsWithOptions($request, $runtime);
    }

    /**
     * Lists the analyzed resources.
     *
     * @param request - ListAnalyzedResourcesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAnalyzedResourcesResponse
     *
     * @param ListAnalyzedResourcesRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return ListAnalyzedResourcesResponse
     */
    public function listAnalyzedResourcesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = Utils::query($request->toMap());
        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAnalyzedResources',
            'version' => '2024-02-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAnalyzedResourcesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the analyzed resources.
     *
     * @param request - ListAnalyzedResourcesRequest
     *
     * @returns ListAnalyzedResourcesResponse
     *
     * @param ListAnalyzedResourcesRequest $request
     *
     * @return ListAnalyzedResourcesResponse
     */
    public function listAnalyzedResources($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listAnalyzedResourcesWithOptions($request, $runtime);
    }

    /**
     * Lists all analyzers and supports filtering results based on specified conditions.
     *
     * @param request - ListAnalyzersRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAnalyzersResponse
     *
     * @param ListAnalyzersRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return ListAnalyzersResponse
     */
    public function listAnalyzersWithOptions($request, $runtime)
    {
        $request->validate();
        $query = Utils::query($request->toMap());
        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAnalyzers',
            'version' => '2024-02-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAnalyzersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists all analyzers and supports filtering results based on specified conditions.
     *
     * @param request - ListAnalyzersRequest
     *
     * @returns ListAnalyzersResponse
     *
     * @param ListAnalyzersRequest $request
     *
     * @return ListAnalyzersResponse
     */
    public function listAnalyzers($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listAnalyzersWithOptions($request, $runtime);
    }

    /**
     * Queries all archive rules under a specified analyzer.
     *
     * @param request - ListArchiveRulesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListArchiveRulesResponse
     *
     * @param ListArchiveRulesRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return ListArchiveRulesResponse
     */
    public function listArchiveRulesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = Utils::query($request->toMap());
        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListArchiveRules',
            'version' => '2024-02-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListArchiveRulesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries all archive rules under a specified analyzer.
     *
     * @param request - ListArchiveRulesRequest
     *
     * @returns ListArchiveRulesResponse
     *
     * @param ListArchiveRulesRequest $request
     *
     * @return ListArchiveRulesResponse
     */
    public function listArchiveRules($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listArchiveRulesWithOptions($request, $runtime);
    }

    /**
     * Lists all findings under a specified analyzer. You can filter results by specifying filter conditions.
     *
     * @param request - ListFindingsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListFindingsResponse
     *
     * @param ListFindingsRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return ListFindingsResponse
     */
    public function listFindingsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = Utils::query($request->toMap());
        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListFindings',
            'version' => '2024-02-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListFindingsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists all findings under a specified analyzer. You can filter results by specifying filter conditions.
     *
     * @param request - ListFindingsRequest
     *
     * @returns ListFindingsResponse
     *
     * @param ListFindingsRequest $request
     *
     * @return ListFindingsResponse
     */
    public function listFindings($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listFindingsWithOptions($request, $runtime);
    }

    /**
     * Initiates an analysis scan for a specified resource.
     *
     * @param request - StartResourceScanRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StartResourceScanResponse
     *
     * @param StartResourceScanRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return StartResourceScanResponse
     */
    public function startResourceScanWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->analyzerName) {
            @$query['AnalyzerName'] = $request->analyzerName;
        }

        if (null !== $request->resourceArn) {
            @$query['ResourceArn'] = $request->resourceArn;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'StartResourceScan',
            'version' => '2024-02-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return StartResourceScanResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Initiates an analysis scan for a specified resource.
     *
     * @param request - StartResourceScanRequest
     *
     * @returns StartResourceScanResponse
     *
     * @param StartResourceScanRequest $request
     *
     * @return StartResourceScanResponse
     */
    public function startResourceScan($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->startResourceScanWithOptions($request, $runtime);
    }

    /**
     * Updates an existing archive rule.
     *
     * @param request - UpdateArchiveRuleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateArchiveRuleResponse
     *
     * @param UpdateArchiveRuleRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return UpdateArchiveRuleResponse
     */
    public function updateArchiveRuleWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->analyzerName) {
            @$body['AnalyzerName'] = $request->analyzerName;
        }

        $bodyFlat = [];
        if (null !== $request->filter) {
            @$bodyFlat['Filter'] = $request->filter;
        }

        if (null !== $request->ruleName) {
            @$body['RuleName'] = $request->ruleName;
        }

        $body = Dara::merge([
        ], $body, Utils::query($bodyFlat));
        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateArchiveRule',
            'version' => '2024-02-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateArchiveRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates an existing archive rule.
     *
     * @param request - UpdateArchiveRuleRequest
     *
     * @returns UpdateArchiveRuleResponse
     *
     * @param UpdateArchiveRuleRequest $request
     *
     * @return UpdateArchiveRuleResponse
     */
    public function updateArchiveRule($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateArchiveRuleWithOptions($request, $runtime);
    }

    /**
     * Modifies the status of one or more specified findings. Findings with a resolved status cannot be modified.
     *
     * @param request - UpdateFindingsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateFindingsResponse
     *
     * @param UpdateFindingsRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return UpdateFindingsResponse
     */
    public function updateFindingsWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->analyzerName) {
            @$body['AnalyzerName'] = $request->analyzerName;
        }

        $bodyFlat = [];
        if (null !== $request->findingIds) {
            @$bodyFlat['FindingIds'] = $request->findingIds;
        }

        if (null !== $request->resourceArn) {
            @$body['ResourceArn'] = $request->resourceArn;
        }

        if (null !== $request->status) {
            @$body['Status'] = $request->status;
        }

        $body = Dara::merge([
        ], $body, Utils::query($bodyFlat));
        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateFindings',
            'version' => '2024-02-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateFindingsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the status of one or more specified findings. Findings with a resolved status cannot be modified.
     *
     * @param request - UpdateFindingsRequest
     *
     * @returns UpdateFindingsResponse
     *
     * @param UpdateFindingsRequest $request
     *
     * @return UpdateFindingsResponse
     */
    public function updateFindings($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateFindingsWithOptions($request, $runtime);
    }

    /**
     * Validates an access policy and returns a list of analysis results.
     *
     * @param request - ValidatePolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ValidatePolicyResponse
     *
     * @param ValidatePolicyRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return ValidatePolicyResponse
     */
    public function validatePolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->policyDocument) {
            @$body['PolicyDocument'] = $request->policyDocument;
        }

        if (null !== $request->policyType) {
            @$body['PolicyType'] = $request->policyType;
        }

        if (null !== $request->validatePolicyResourceType) {
            @$body['ValidatePolicyResourceType'] = $request->validatePolicyResourceType;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ValidatePolicy',
            'version' => '2024-02-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ValidatePolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Validates an access policy and returns a list of analysis results.
     *
     * @param request - ValidatePolicyRequest
     *
     * @returns ValidatePolicyResponse
     *
     * @param ValidatePolicyRequest $request
     *
     * @return ValidatePolicyResponse
     */
    public function validatePolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->validatePolicyWithOptions($request, $runtime);
    }
}
