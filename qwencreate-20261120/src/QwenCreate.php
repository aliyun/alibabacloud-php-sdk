<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\QwenCreate\V20261120;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\QwenCreate\V20261120\Models\ActivateQwenCreateApiRequest;
use AlibabaCloud\SDK\QwenCreate\V20261120\Models\ActivateQwenCreateApiResponse;
use AlibabaCloud\SDK\QwenCreate\V20261120\Models\CreateVideoTaskRequest;
use AlibabaCloud\SDK\QwenCreate\V20261120\Models\CreateVideoTaskResponse;
use AlibabaCloud\SDK\QwenCreate\V20261120\Models\CreateViralReplicaTaskRequest;
use AlibabaCloud\SDK\QwenCreate\V20261120\Models\CreateViralReplicaTaskResponse;
use AlibabaCloud\SDK\QwenCreate\V20261120\Models\GetGenerationTaskRequest;
use AlibabaCloud\SDK\QwenCreate\V20261120\Models\GetGenerationTaskResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class QwenCreate extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'QwenCreate';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('qwencreate', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * Activates the Qwen Creation API service.
     *
     * @remarks
     * Activates the pay-as-you-go Qwen Creation API service for the current Alibaba Cloud account or queries the activation status of the current request. Authorized RAM users activate the service for their parent Alibaba Cloud accounts. The service becomes available after ACTIVE is returned.
     *
     * @param request - ActivateQwenCreateApiRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ActivateQwenCreateApiResponse
     *
     * @param ActivateQwenCreateApiRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return ActivateQwenCreateApiResponse
     */
    public function activateQwenCreateApiWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'ActivateQwenCreateApi',
            'version' => '2026-11-20',
            'protocol' => 'HTTPS',
            'pathname' => '/qwensuitecre/v1/service/activate',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ActivateQwenCreateApiResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Activates the Qwen Creation API service.
     *
     * @remarks
     * Activates the pay-as-you-go Qwen Creation API service for the current Alibaba Cloud account or queries the activation status of the current request. Authorized RAM users activate the service for their parent Alibaba Cloud accounts. The service becomes available after ACTIVE is returned.
     *
     * @param request - ActivateQwenCreateApiRequest
     *
     * @returns ActivateQwenCreateApiResponse
     *
     * @param ActivateQwenCreateApiRequest $request
     *
     * @return ActivateQwenCreateApiResponse
     */
    public function activateQwenCreateApi($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->activateQwenCreateApiWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a video generation task.
     *
     * @remarks
     * Creates a video generation task by submitting a JSON body through a POST request. This operation supports calls from Alibaba Cloud accounts and RAM users. The task ownership is determined by the verified x-acs-account-id. Before creation, the system verifies the activated instances of the account. Use the returned taskId to query the progress and results. For accepted tasks that fail during preparation, refer to data.code and data.message for the cause of failure.
     *
     * @param request - CreateVideoTaskRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateVideoTaskResponse
     *
     * @param CreateVideoTaskRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return CreateVideoTaskResponse
     */
    public function createVideoTaskWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->input) {
            @$body['input'] = $request->input;
        }

        if (null !== $request->model) {
            @$body['model'] = $request->model;
        }

        if (null !== $request->parameters) {
            @$body['parameters'] = $request->parameters;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateVideoTask',
            'version' => '2026-11-20',
            'protocol' => 'HTTPS',
            'pathname' => '/qwensuitecre/v1/video/create',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateVideoTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a video generation task.
     *
     * @remarks
     * Creates a video generation task by submitting a JSON body through a POST request. This operation supports calls from Alibaba Cloud accounts and RAM users. The task ownership is determined by the verified x-acs-account-id. Before creation, the system verifies the activated instances of the account. Use the returned taskId to query the progress and results. For accepted tasks that fail during preparation, refer to data.code and data.message for the cause of failure.
     *
     * @param request - CreateVideoTaskRequest
     *
     * @returns CreateVideoTaskResponse
     *
     * @param CreateVideoTaskRequest $request
     *
     * @return CreateVideoTaskResponse
     */
    public function createVideoTask($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createVideoTaskWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a viral video replication task.
     *
     * @remarks
     * Creates a viral video replication task by submitting a JSON payload in a POST request. This operation supports calls from Alibaba Cloud accounts and RAM users. The task ownership is determined by the verified x-acs-account-id. Before creation, the system verifies the activated instance of the Alibaba Cloud account. After the task is created, use the taskId to call GetGenerationTask. If task preparation fails, the response may still return HTTP 200 and a top-level OK status. Check data.taskStatus, data.code, and data.message for details. Each submission generates a unique task ID.
     *
     * @param request - CreateViralReplicaTaskRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateViralReplicaTaskResponse
     *
     * @param CreateViralReplicaTaskRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return CreateViralReplicaTaskResponse
     */
    public function createViralReplicaTaskWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->input) {
            @$body['input'] = $request->input;
        }

        if (null !== $request->parameters) {
            @$body['parameters'] = $request->parameters;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateViralReplicaTask',
            'version' => '2026-11-20',
            'protocol' => 'HTTPS',
            'pathname' => '/qwensuitecre/v1/replica/create',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateViralReplicaTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a viral video replication task.
     *
     * @remarks
     * Creates a viral video replication task by submitting a JSON payload in a POST request. This operation supports calls from Alibaba Cloud accounts and RAM users. The task ownership is determined by the verified x-acs-account-id. Before creation, the system verifies the activated instance of the Alibaba Cloud account. After the task is created, use the taskId to call GetGenerationTask. If task preparation fails, the response may still return HTTP 200 and a top-level OK status. Check data.taskStatus, data.code, and data.message for details. Each submission generates a unique task ID.
     *
     * @param request - CreateViralReplicaTaskRequest
     *
     * @returns CreateViralReplicaTaskResponse
     *
     * @param CreateViralReplicaTaskRequest $request
     *
     * @return CreateViralReplicaTaskResponse
     */
    public function createViralReplicaTask($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createViralReplicaTaskWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the details of a production task.
     *
     * @remarks
     * Queries video generation or viral video replica tasks under the current Alibaba Cloud account by using the taskId returned by the create operation. This operation supports both the Alibaba Cloud account and RAM users. It uses a GET request without a body, and the taskId is passed once as a query parameter. If the task is not found, HTTP 404 and TaskNotFound are returned.
     *
     * @param request - GetGenerationTaskRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetGenerationTaskResponse
     *
     * @param GetGenerationTaskRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return GetGenerationTaskResponse
     */
    public function getGenerationTaskWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->taskId) {
            @$query['taskId'] = $request->taskId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetGenerationTask',
            'version' => '2026-11-20',
            'protocol' => 'HTTPS',
            'pathname' => '/qwensuitecre/v1/task/query',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetGenerationTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a production task.
     *
     * @remarks
     * Queries video generation or viral video replica tasks under the current Alibaba Cloud account by using the taskId returned by the create operation. This operation supports both the Alibaba Cloud account and RAM users. It uses a GET request without a body, and the taskId is passed once as a query parameter. If the task is not found, HTTP 404 and TaskNotFound are returned.
     *
     * @param request - GetGenerationTaskRequest
     *
     * @returns GetGenerationTaskResponse
     *
     * @param GetGenerationTaskRequest $request
     *
     * @return GetGenerationTaskResponse
     */
    public function getGenerationTask($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getGenerationTaskWithOptions($request, $headers, $runtime);
    }
}
