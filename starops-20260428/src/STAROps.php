<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\STAROps\V20260428;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\Dara\Url;
use AlibabaCloud\Dara\Util\StreamUtil;
use AlibabaCloud\SDK\STAROps\V20260428\Models\CreateArtifactUploadTokenRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\CreateArtifactUploadTokenResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\CreateChatRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\CreateChatResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\CreateDigitalEmployeeRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\CreateDigitalEmployeeResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\CreateDigitalEmployeeSkillRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\CreateDigitalEmployeeSkillResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\CreateMcpServiceRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\CreateMcpServiceResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\CreateMissionRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\CreateMissionResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\CreateSatelliteExtensionRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\CreateSatelliteExtensionResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\CreateSatelliteRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\CreateSatelliteResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\CreateThreadRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\CreateThreadResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\CreateTicketRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\CreateTicketResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\DeleteDigitalEmployeeRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\DeleteDigitalEmployeeResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\DeleteDigitalEmployeeSkillRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\DeleteDigitalEmployeeSkillResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\DeleteDigitalEmployeeUmodelCommonSchemaRefRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\DeleteDigitalEmployeeUmodelCommonSchemaRefResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\DeleteMcpServiceRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\DeleteMcpServiceResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\DeleteMissionRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\DeleteMissionResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\DeleteSatelliteExtensionRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\DeleteSatelliteExtensionResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\DeleteSatelliteRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\DeleteSatelliteResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\DeleteThreadRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\DeleteThreadResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\FetchRemoteMcpToolsRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\FetchRemoteMcpToolsResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\FetchSatelliteExtensionToolsRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\FetchSatelliteExtensionToolsResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\GetArtifactDownloadUrlRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\GetArtifactDownloadUrlResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\GetArtifactRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\GetArtifactResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\GetDigitalEmployeeEntityDataRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\GetDigitalEmployeeEntityDataResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\GetDigitalEmployeeRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\GetDigitalEmployeeResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\GetDigitalEmployeeSkillRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\GetDigitalEmployeeSkillResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\GetDigitalEmployeeUmodelRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\GetDigitalEmployeeUmodelResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\GetMcpServiceRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\GetMcpServiceResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\GetMissionRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\GetMissionResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\GetSatelliteExtensionRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\GetSatelliteExtensionResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\GetSatelliteRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\GetSatelliteResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\GetThreadDataRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\GetThreadDataResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\GetThreadRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\GetThreadResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\ListArtifactsRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\ListArtifactsResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\ListDigitalEmployeeSkillsRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\ListDigitalEmployeeSkillsResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\ListDigitalEmployeeSkillVersionsRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\ListDigitalEmployeeSkillVersionsResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\ListDigitalEmployeesRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\ListDigitalEmployeesResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\ListDigitalEmployeesShrinkRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\ListMcpServicesRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\ListMcpServicesResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\ListMissionsRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\ListMissionsResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\ListSatelliteExtensionsRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\ListSatelliteExtensionsResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\ListSatelliteMachinesRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\ListSatelliteMachinesResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\ListSatellitesRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\ListSatellitesResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\ListTasksRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\ListTasksResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\ListThreadsRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\ListThreadsResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\ListThreadsShrinkRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\RecheckSatelliteExtensionRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\RecheckSatelliteExtensionResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\RunMissionTaskRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\RunMissionTaskResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\UnbindSatelliteMachineRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\UnbindSatelliteMachineResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\UpdateDigitalEmployeeRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\UpdateDigitalEmployeeResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\UpdateDigitalEmployeeSkillRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\UpdateDigitalEmployeeSkillResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\UpdateDigitalEmployeeUmodelRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\UpdateDigitalEmployeeUmodelResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\UpdateMcpServiceRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\UpdateMcpServiceResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\UpdateMissionRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\UpdateMissionResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\UpdateSatelliteExtensionRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\UpdateSatelliteExtensionResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\UpdateSatelliteRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\UpdateSatelliteResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\UpdateThreadRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\UpdateThreadResponse;
use AlibabaCloud\SDK\STAROps\V20260428\Models\UpsertDigitalEmployeeUmodelCommonSchemaRefRequest;
use AlibabaCloud\SDK\STAROps\V20260428\Models\UpsertDigitalEmployeeUmodelCommonSchemaRefResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class STAROps extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'STAROps';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('starops', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * Creates an artifact upload credential.
     *
     * @remarks
     * Obtains the link required to upload content. This operation is applicable to large files.
     *
     * @param request - CreateArtifactUploadTokenRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateArtifactUploadTokenResponse
     *
     * @param string                           $name
     * @param CreateArtifactUploadTokenRequest $request
     * @param string[]                         $headers
     * @param RuntimeOptions                   $runtime
     *
     * @return CreateArtifactUploadTokenResponse
     */
    public function createArtifactUploadTokenWithOptions($name, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->artifactPath) {
            @$query['artifactPath'] = $request->artifactPath;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateArtifactUploadToken',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/artifacts/uploadToken',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateArtifactUploadTokenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an artifact upload credential.
     *
     * @remarks
     * Obtains the link required to upload content. This operation is applicable to large files.
     *
     * @param request - CreateArtifactUploadTokenRequest
     *
     * @returns CreateArtifactUploadTokenResponse
     *
     * @param string                           $name
     * @param CreateArtifactUploadTokenRequest $request
     *
     * @return CreateArtifactUploadTokenResponse
     */
    public function createArtifactUploadToken($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createArtifactUploadTokenWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Creates a conversation.
     *
     * @remarks
     * Initiates a conversation.
     *
     * @param request - CreateChatRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateChatResponse
     *
     * @param CreateChatRequest $request
     * @param string[]          $headers
     * @param RuntimeOptions    $runtime
     *
     * @return CreateChatResponse
     */
    public function createChatWithSSE($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->action) {
            @$body['action'] = $request->action;
        }

        if (null !== $request->digitalEmployeeName) {
            @$body['digitalEmployeeName'] = $request->digitalEmployeeName;
        }

        if (null !== $request->messages) {
            @$body['messages'] = $request->messages;
        }

        if (null !== $request->threadId) {
            @$body['threadId'] = $request->threadId;
        }

        if (null !== $request->variables) {
            @$body['variables'] = $request->variables;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateChat',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/chat',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);
        $sseResp = $this->callSSEApi($params, $req, $runtime);

        foreach ($sseResp as $resp) {
            if (null !== $resp->event && null !== $resp->event->data) {
                $data = json_decode($resp->event->data, true);

                yield CreateChatResponse::fromMap([
                    'statusCode' => $resp->statusCode,
                    'headers' => $resp->headers,
                    'id' => $resp->event->id,
                    'event' => $resp->event->event,
                    'body' => $data,
                ]);
            }
        }
    }

    /**
     * Creates a conversation.
     *
     * @remarks
     * Initiates a conversation.
     *
     * @param request - CreateChatRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateChatResponse
     *
     * @param CreateChatRequest $request
     * @param string[]          $headers
     * @param RuntimeOptions    $runtime
     *
     * @return CreateChatResponse
     */
    public function createChatWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->action) {
            @$body['action'] = $request->action;
        }

        if (null !== $request->digitalEmployeeName) {
            @$body['digitalEmployeeName'] = $request->digitalEmployeeName;
        }

        if (null !== $request->messages) {
            @$body['messages'] = $request->messages;
        }

        if (null !== $request->threadId) {
            @$body['threadId'] = $request->threadId;
        }

        if (null !== $request->variables) {
            @$body['variables'] = $request->variables;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateChat',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/chat',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateChatResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a conversation.
     *
     * @remarks
     * Initiates a conversation.
     *
     * @param request - CreateChatRequest
     *
     * @returns CreateChatResponse
     *
     * @param CreateChatRequest $request
     *
     * @return CreateChatResponse
     */
    public function createChat($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createChatWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a digital employee.
     *
     * @remarks
     * Creates a digital employee.
     *
     * @param request - CreateDigitalEmployeeRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDigitalEmployeeResponse
     *
     * @param CreateDigitalEmployeeRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return CreateDigitalEmployeeResponse
     */
    public function createDigitalEmployeeWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->attributes) {
            @$body['attributes'] = $request->attributes;
        }

        if (null !== $request->channel) {
            @$body['channel'] = $request->channel;
        }

        if (null !== $request->defaultRule) {
            @$body['defaultRule'] = $request->defaultRule;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->knowledges) {
            @$body['knowledges'] = $request->knowledges;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->resourceGroupId) {
            @$body['resourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->roleArn) {
            @$body['roleArn'] = $request->roleArn;
        }

        if (null !== $request->sandboxNetworkPolicy) {
            @$body['sandboxNetworkPolicy'] = $request->sandboxNetworkPolicy;
        }

        if (null !== $request->tags) {
            @$body['tags'] = $request->tags;
        }

        if (null !== $request->toolPolicy) {
            @$body['toolPolicy'] = $request->toolPolicy;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateDigitalEmployee',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/digital-employee',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateDigitalEmployeeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a digital employee.
     *
     * @remarks
     * Creates a digital employee.
     *
     * @param request - CreateDigitalEmployeeRequest
     *
     * @returns CreateDigitalEmployeeResponse
     *
     * @param CreateDigitalEmployeeRequest $request
     *
     * @return CreateDigitalEmployeeResponse
     */
    public function createDigitalEmployee($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createDigitalEmployeeWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a skill for a digital employee.
     *
     * @remarks
     * Creates a new skill for a specified digital employee.
     *
     * @param request - CreateDigitalEmployeeSkillRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDigitalEmployeeSkillResponse
     *
     * @param string                            $name
     * @param CreateDigitalEmployeeSkillRequest $request
     * @param string[]                          $headers
     * @param RuntimeOptions                    $runtime
     *
     * @return CreateDigitalEmployeeSkillResponse
     */
    public function createDigitalEmployeeSkillWithOptions($name, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->enable) {
            @$body['enable'] = $request->enable;
        }

        if (null !== $request->files) {
            @$body['files'] = $request->files;
        }

        if (null !== $request->remark) {
            @$body['remark'] = $request->remark;
        }

        if (null !== $request->skillName) {
            @$body['skillName'] = $request->skillName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateDigitalEmployeeSkill',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/skill',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateDigitalEmployeeSkillResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a skill for a digital employee.
     *
     * @remarks
     * Creates a new skill for a specified digital employee.
     *
     * @param request - CreateDigitalEmployeeSkillRequest
     *
     * @returns CreateDigitalEmployeeSkillResponse
     *
     * @param string                            $name
     * @param CreateDigitalEmployeeSkillRequest $request
     *
     * @return CreateDigitalEmployeeSkillResponse
     */
    public function createDigitalEmployeeSkill($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createDigitalEmployeeSkillWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Creates an MCP service.
     *
     * @remarks
     * Creates an MCP service.
     *
     * @param request - CreateMcpServiceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateMcpServiceResponse
     *
     * @param string                  $name
     * @param CreateMcpServiceRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return CreateMcpServiceResponse
     */
    public function createMcpServiceWithOptions($name, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->connection) {
            @$body['connection'] = $request->connection;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->enable) {
            @$body['enable'] = $request->enable;
        }

        if (null !== $request->mcpServiceName) {
            @$body['mcpServiceName'] = $request->mcpServiceName;
        }

        if (null !== $request->network) {
            @$body['network'] = $request->network;
        }

        if (null !== $request->tools) {
            @$body['tools'] = $request->tools;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateMcpService',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/mcpService',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateMcpServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an MCP service.
     *
     * @remarks
     * Creates an MCP service.
     *
     * @param request - CreateMcpServiceRequest
     *
     * @returns CreateMcpServiceResponse
     *
     * @param string                  $name
     * @param CreateMcpServiceRequest $request
     *
     * @return CreateMcpServiceResponse
     */
    public function createMcpService($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createMcpServiceWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Creates a mission and its scheduling and notification configurations.
     *
     * @remarks
     * Creates a mission under a specified digital employee. You can configure cron-based or event-triggered blueprint scheduling, runtime parameters, and notification channels.
     *
     * @param request - CreateMissionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateMissionResponse
     *
     * @param CreateMissionRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return CreateMissionResponse
     */
    public function createMissionWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->blueprint) {
            @$body['blueprint'] = $request->blueprint;
        }

        if (null !== $request->configuration) {
            @$body['configuration'] = $request->configuration;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->digitalEmployeeName) {
            @$body['digitalEmployeeName'] = $request->digitalEmployeeName;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->enabled) {
            @$body['enabled'] = $request->enabled;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->notification) {
            @$body['notification'] = $request->notification;
        }

        if (null !== $request->notificationPolicy) {
            @$body['notificationPolicy'] = $request->notificationPolicy;
        }

        if (null !== $request->variables) {
            @$body['variables'] = $request->variables;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateMission',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/mission',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateMissionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a mission and its scheduling and notification configurations.
     *
     * @remarks
     * Creates a mission under a specified digital employee. You can configure cron-based or event-triggered blueprint scheduling, runtime parameters, and notification channels.
     *
     * @param request - CreateMissionRequest
     *
     * @returns CreateMissionResponse
     *
     * @param CreateMissionRequest $request
     *
     * @return CreateMissionResponse
     */
    public function createMission($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createMissionWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates an environment agent.
     *
     * @remarks
     * Creates an environment agent (Satellite) under a specified digital worker and returns a token used to bind a machine.
     *
     * @param request - CreateSatelliteRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateSatelliteResponse
     *
     * @param string                 $name
     * @param CreateSatelliteRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return CreateSatelliteResponse
     */
    public function createSatelliteWithOptions($name, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->satelliteName) {
            @$body['satelliteName'] = $request->satelliteName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateSatellite',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/satellites',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateSatelliteResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an environment agent.
     *
     * @remarks
     * Creates an environment agent (Satellite) under a specified digital worker and returns a token used to bind a machine.
     *
     * @param request - CreateSatelliteRequest
     *
     * @returns CreateSatelliteResponse
     *
     * @param string                 $name
     * @param CreateSatelliteRequest $request
     *
     * @return CreateSatelliteResponse
     */
    public function createSatellite($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createSatelliteWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Creates an environment agent extension.
     *
     * @remarks
     * Creates an extension configuration, such as a private HTTP MCP server, and a tool execution policy under a specified environment agent.
     *
     * @param request - CreateSatelliteExtensionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateSatelliteExtensionResponse
     *
     * @param string                          $name
     * @param string                          $satelliteId
     * @param CreateSatelliteExtensionRequest $request
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return CreateSatelliteExtensionResponse
     */
    public function createSatelliteExtensionWithOptions($name, $satelliteId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->defaultToolMode) {
            @$body['defaultToolMode'] = $request->defaultToolMode;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->enabled) {
            @$body['enabled'] = $request->enabled;
        }

        if (null !== $request->extensionName) {
            @$body['extensionName'] = $request->extensionName;
        }

        if (null !== $request->mcp) {
            @$body['mcp'] = $request->mcp;
        }

        if (null !== $request->toolPolicies) {
            @$body['toolPolicies'] = $request->toolPolicies;
        }

        if (null !== $request->type) {
            @$body['type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateSatelliteExtension',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/satellites/' . Url::percentEncode($satelliteId) . '/extensions',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateSatelliteExtensionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an environment agent extension.
     *
     * @remarks
     * Creates an extension configuration, such as a private HTTP MCP server, and a tool execution policy under a specified environment agent.
     *
     * @param request - CreateSatelliteExtensionRequest
     *
     * @returns CreateSatelliteExtensionResponse
     *
     * @param string                          $name
     * @param string                          $satelliteId
     * @param CreateSatelliteExtensionRequest $request
     *
     * @return CreateSatelliteExtensionResponse
     */
    public function createSatelliteExtension($name, $satelliteId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createSatelliteExtensionWithOptions($name, $satelliteId, $request, $headers, $runtime);
    }

    /**
     * Creates a thread.
     *
     * @remarks
     * Creates a thread for a specified digital employee.
     *
     * @param request - CreateThreadRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateThreadResponse
     *
     * @param string              $name
     * @param CreateThreadRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return CreateThreadResponse
     */
    public function createThreadWithOptions($name, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->attributes) {
            @$body['attributes'] = $request->attributes;
        }

        if (null !== $request->title) {
            @$body['title'] = $request->title;
        }

        if (null !== $request->variables) {
            @$body['variables'] = $request->variables;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateThread',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/thread',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateThreadResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a thread.
     *
     * @remarks
     * Creates a thread for a specified digital employee.
     *
     * @param request - CreateThreadRequest
     *
     * @returns CreateThreadResponse
     *
     * @param string              $name
     * @param CreateThreadRequest $request
     *
     * @return CreateThreadResponse
     */
    public function createThread($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createThreadWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Creates a ticket.
     *
     * @param request - CreateTicketRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateTicketResponse
     *
     * @param CreateTicketRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return CreateTicketResponse
     */
    public function createTicketWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accessTokenExpirationTime) {
            @$query['accessTokenExpirationTime'] = $request->accessTokenExpirationTime;
        }

        if (null !== $request->expirationTime) {
            @$query['expirationTime'] = $request->expirationTime;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateTicket',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/tickets',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateTicketResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a ticket.
     *
     * @param request - CreateTicketRequest
     *
     * @returns CreateTicketResponse
     *
     * @param CreateTicketRequest $request
     *
     * @return CreateTicketResponse
     */
    public function createTicket($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createTicketWithOptions($request, $headers, $runtime);
    }

    /**
     * Deletes a digital employee.
     *
     * @remarks
     * Deletes a digital employee.
     *
     * @param request - DeleteDigitalEmployeeRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDigitalEmployeeResponse
     *
     * @param string                       $name
     * @param DeleteDigitalEmployeeRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return DeleteDigitalEmployeeResponse
     */
    public function deleteDigitalEmployeeWithOptions($name, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteDigitalEmployee',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/digital-employee/' . Url::percentEncode($name) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteDigitalEmployeeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a digital employee.
     *
     * @remarks
     * Deletes a digital employee.
     *
     * @param request - DeleteDigitalEmployeeRequest
     *
     * @returns DeleteDigitalEmployeeResponse
     *
     * @param string                       $name
     * @param DeleteDigitalEmployeeRequest $request
     *
     * @return DeleteDigitalEmployeeResponse
     */
    public function deleteDigitalEmployee($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteDigitalEmployeeWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Deletes a skill from a digital employee.
     *
     * @remarks
     * Deletes a skill from the specified digital employee.
     *
     * @param request - DeleteDigitalEmployeeSkillRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDigitalEmployeeSkillResponse
     *
     * @param string                            $name
     * @param string                            $skillName
     * @param DeleteDigitalEmployeeSkillRequest $request
     * @param string[]                          $headers
     * @param RuntimeOptions                    $runtime
     *
     * @return DeleteDigitalEmployeeSkillResponse
     */
    public function deleteDigitalEmployeeSkillWithOptions($name, $skillName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteDigitalEmployeeSkill',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/skill/' . Url::percentEncode($skillName) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteDigitalEmployeeSkillResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a skill from a digital employee.
     *
     * @remarks
     * Deletes a skill from the specified digital employee.
     *
     * @param request - DeleteDigitalEmployeeSkillRequest
     *
     * @returns DeleteDigitalEmployeeSkillResponse
     *
     * @param string                            $name
     * @param string                            $skillName
     * @param DeleteDigitalEmployeeSkillRequest $request
     *
     * @return DeleteDigitalEmployeeSkillResponse
     */
    public function deleteDigitalEmployeeSkill($name, $skillName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteDigitalEmployeeSkillWithOptions($name, $skillName, $request, $headers, $runtime);
    }

    /**
     * Deletes a public schema reference from a digital employee UModel.
     *
     * @param request - DeleteDigitalEmployeeUmodelCommonSchemaRefRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDigitalEmployeeUmodelCommonSchemaRefResponse
     *
     * @param string                                            $name
     * @param string                                            $group
     * @param DeleteDigitalEmployeeUmodelCommonSchemaRefRequest $request
     * @param string[]                                          $headers
     * @param RuntimeOptions                                    $runtime
     *
     * @return DeleteDigitalEmployeeUmodelCommonSchemaRefResponse
     */
    public function deleteDigitalEmployeeUmodelCommonSchemaRefWithOptions($name, $group, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteDigitalEmployeeUmodelCommonSchemaRef',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/umodel/commonSchemaRefs/' . Url::percentEncode($group) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteDigitalEmployeeUmodelCommonSchemaRefResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a public schema reference from a digital employee UModel.
     *
     * @param request - DeleteDigitalEmployeeUmodelCommonSchemaRefRequest
     *
     * @returns DeleteDigitalEmployeeUmodelCommonSchemaRefResponse
     *
     * @param string                                            $name
     * @param string                                            $group
     * @param DeleteDigitalEmployeeUmodelCommonSchemaRefRequest $request
     *
     * @return DeleteDigitalEmployeeUmodelCommonSchemaRefResponse
     */
    public function deleteDigitalEmployeeUmodelCommonSchemaRef($name, $group, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteDigitalEmployeeUmodelCommonSchemaRefWithOptions($name, $group, $request, $headers, $runtime);
    }

    /**
     * Deletes an MCP service.
     *
     * @param request - DeleteMcpServiceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteMcpServiceResponse
     *
     * @param string                  $name
     * @param string                  $mcpServiceName
     * @param DeleteMcpServiceRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return DeleteMcpServiceResponse
     */
    public function deleteMcpServiceWithOptions($name, $mcpServiceName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteMcpService',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/mcpService/' . Url::percentEncode($mcpServiceName) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteMcpServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an MCP service.
     *
     * @param request - DeleteMcpServiceRequest
     *
     * @returns DeleteMcpServiceResponse
     *
     * @param string                  $name
     * @param string                  $mcpServiceName
     * @param DeleteMcpServiceRequest $request
     *
     * @return DeleteMcpServiceResponse
     */
    public function deleteMcpService($name, $mcpServiceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteMcpServiceWithOptions($name, $mcpServiceName, $request, $headers, $runtime);
    }

    /**
     * Deletes a mission.
     *
     * @remarks
     * Deletes the specified mission and its associated scheduling configurations.
     *
     * @param request - DeleteMissionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteMissionResponse
     *
     * @param string               $name
     * @param DeleteMissionRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return DeleteMissionResponse
     */
    public function deleteMissionWithOptions($name, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteMission',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/mission/' . Url::percentEncode($name) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteMissionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a mission.
     *
     * @remarks
     * Deletes the specified mission and its associated scheduling configurations.
     *
     * @param request - DeleteMissionRequest
     *
     * @returns DeleteMissionResponse
     *
     * @param string               $name
     * @param DeleteMissionRequest $request
     *
     * @return DeleteMissionResponse
     */
    public function deleteMission($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteMissionWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Deletes an environment agent.
     *
     * @remarks
     * Deletes an environment agent under a specified digital employee, dissociates the bound machines, and clears the associated extension configurations.
     *
     * @param request - DeleteSatelliteRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteSatelliteResponse
     *
     * @param string                 $name
     * @param string                 $satelliteId
     * @param DeleteSatelliteRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return DeleteSatelliteResponse
     */
    public function deleteSatelliteWithOptions($name, $satelliteId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteSatellite',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/satellites/' . Url::percentEncode($satelliteId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteSatelliteResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an environment agent.
     *
     * @remarks
     * Deletes an environment agent under a specified digital employee, dissociates the bound machines, and clears the associated extension configurations.
     *
     * @param request - DeleteSatelliteRequest
     *
     * @returns DeleteSatelliteResponse
     *
     * @param string                 $name
     * @param string                 $satelliteId
     * @param DeleteSatelliteRequest $request
     *
     * @return DeleteSatelliteResponse
     */
    public function deleteSatellite($name, $satelliteId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteSatelliteWithOptions($name, $satelliteId, $request, $headers, $runtime);
    }

    /**
     * Deletes an environment agent extension.
     *
     * @remarks
     * Deletes the extension configuration and tool policies under a specified environment agent.
     *
     * @param request - DeleteSatelliteExtensionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteSatelliteExtensionResponse
     *
     * @param string                          $name
     * @param string                          $satelliteId
     * @param string                          $extensionName
     * @param DeleteSatelliteExtensionRequest $request
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return DeleteSatelliteExtensionResponse
     */
    public function deleteSatelliteExtensionWithOptions($name, $satelliteId, $extensionName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteSatelliteExtension',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/satellites/' . Url::percentEncode($satelliteId) . '/extension/' . Url::percentEncode($extensionName) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteSatelliteExtensionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an environment agent extension.
     *
     * @remarks
     * Deletes the extension configuration and tool policies under a specified environment agent.
     *
     * @param request - DeleteSatelliteExtensionRequest
     *
     * @returns DeleteSatelliteExtensionResponse
     *
     * @param string                          $name
     * @param string                          $satelliteId
     * @param string                          $extensionName
     * @param DeleteSatelliteExtensionRequest $request
     *
     * @return DeleteSatelliteExtensionResponse
     */
    public function deleteSatelliteExtension($name, $satelliteId, $extensionName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteSatelliteExtensionWithOptions($name, $satelliteId, $extensionName, $request, $headers, $runtime);
    }

    /**
     * This operation deletes a thread.
     *
     * @remarks
     * This operation deletes a specified thread.
     *
     * @param request - DeleteThreadRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteThreadResponse
     *
     * @param string              $name
     * @param string              $threadId
     * @param DeleteThreadRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return DeleteThreadResponse
     */
    public function deleteThreadWithOptions($name, $threadId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteThread',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/thread/' . Url::percentEncode($threadId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteThreadResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * This operation deletes a thread.
     *
     * @remarks
     * This operation deletes a specified thread.
     *
     * @param request - DeleteThreadRequest
     *
     * @returns DeleteThreadResponse
     *
     * @param string              $name
     * @param string              $threadId
     * @param DeleteThreadRequest $request
     *
     * @return DeleteThreadResponse
     */
    public function deleteThread($name, $threadId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteThreadWithOptions($name, $threadId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the tool list from a remote MCP service.
     *
     * @remarks
     * Retrieves the tool list from a remote MCP service.
     *
     * @param request - FetchRemoteMcpToolsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns FetchRemoteMcpToolsResponse
     *
     * @param FetchRemoteMcpToolsRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return FetchRemoteMcpToolsResponse
     */
    public function fetchRemoteMcpToolsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->connection) {
            @$body['connection'] = $request->connection;
        }

        if (null !== $request->network) {
            @$body['network'] = $request->network;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'FetchRemoteMcpTools',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/mcptools',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return FetchRemoteMcpToolsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the tool list from a remote MCP service.
     *
     * @remarks
     * Retrieves the tool list from a remote MCP service.
     *
     * @param request - FetchRemoteMcpToolsRequest
     *
     * @returns FetchRemoteMcpToolsResponse
     *
     * @param FetchRemoteMcpToolsRequest $request
     *
     * @return FetchRemoteMcpToolsResponse
     */
    public function fetchRemoteMcpTools($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->fetchRemoteMcpToolsWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the tool catalog of the environment agent extension by using the connection configuration.
     *
     * @remarks
     * Temporarily connects to a private MCP server and reads the available tool catalog by using the specified connection parameters before saving the configuration.
     *
     * @param request - FetchSatelliteExtensionToolsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns FetchSatelliteExtensionToolsResponse
     *
     * @param string                              $name
     * @param string                              $satelliteId
     * @param FetchSatelliteExtensionToolsRequest $request
     * @param string[]                            $headers
     * @param RuntimeOptions                      $runtime
     *
     * @return FetchSatelliteExtensionToolsResponse
     */
    public function fetchSatelliteExtensionToolsWithOptions($name, $satelliteId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->mcp) {
            @$body['mcp'] = $request->mcp;
        }

        if (null !== $request->type) {
            @$body['type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'FetchSatelliteExtensionTools',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/satellites/' . Url::percentEncode($satelliteId) . '/extensionTools',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return FetchSatelliteExtensionToolsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the tool catalog of the environment agent extension by using the connection configuration.
     *
     * @remarks
     * Temporarily connects to a private MCP server and reads the available tool catalog by using the specified connection parameters before saving the configuration.
     *
     * @param request - FetchSatelliteExtensionToolsRequest
     *
     * @returns FetchSatelliteExtensionToolsResponse
     *
     * @param string                              $name
     * @param string                              $satelliteId
     * @param FetchSatelliteExtensionToolsRequest $request
     *
     * @return FetchSatelliteExtensionToolsResponse
     */
    public function fetchSatelliteExtensionTools($name, $satelliteId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->fetchSatelliteExtensionToolsWithOptions($name, $satelliteId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the content of an artifact.
     *
     * @remarks
     * Retrieves the content of an artifact.
     *
     * @param request - GetArtifactRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetArtifactResponse
     *
     * @param string             $name
     * @param GetArtifactRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return GetArtifactResponse
     */
    public function getArtifactWithOptions($name, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->artifactPath) {
            @$query['artifactPath'] = $request->artifactPath;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetArtifact',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/artifact',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'binary',
        ]);
        $res = new GetArtifactResponse([]);
        $tmp = $this->callApi($params, $req, $runtime);
        if (null !== @$tmp['body']) {
            $respBody = StreamUtil::streamFor(@$tmp['body']);
            $res->body = $respBody;
        }

        if (null !== @$tmp['headers']) {
            $respHeaders = @$tmp['headers'];
            $res->headers = Utils::stringifyMapValue($respHeaders);
        }

        if (null !== @$tmp['statusCode']) {
            $statusCode = (int) (@$tmp['statusCode']);
            $res->statusCode = $statusCode;
        }

        return $res;
    }

    /**
     * Retrieves the content of an artifact.
     *
     * @remarks
     * Retrieves the content of an artifact.
     *
     * @param request - GetArtifactRequest
     *
     * @returns GetArtifactResponse
     *
     * @param string             $name
     * @param GetArtifactRequest $request
     *
     * @return GetArtifactResponse
     */
    public function getArtifact($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getArtifactWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Retrieves the download URL for an artifact.
     *
     * @remarks
     * Retrieves the download URL for artifact content. This operation is suitable for large files.
     *
     * @param request - GetArtifactDownloadUrlRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetArtifactDownloadUrlResponse
     *
     * @param string                        $name
     * @param GetArtifactDownloadUrlRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return GetArtifactDownloadUrlResponse
     */
    public function getArtifactDownloadUrlWithOptions($name, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->artifactPath) {
            @$query['artifactPath'] = $request->artifactPath;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetArtifactDownloadUrl',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/artifacts/downloadUrl',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetArtifactDownloadUrlResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the download URL for an artifact.
     *
     * @remarks
     * Retrieves the download URL for artifact content. This operation is suitable for large files.
     *
     * @param request - GetArtifactDownloadUrlRequest
     *
     * @returns GetArtifactDownloadUrlResponse
     *
     * @param string                        $name
     * @param GetArtifactDownloadUrlRequest $request
     *
     * @return GetArtifactDownloadUrlResponse
     */
    public function getArtifactDownloadUrl($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getArtifactDownloadUrlWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Retrieves a digital employee.
     *
     * @remarks
     * Retrieves a digital employee.
     *
     * @param request - GetDigitalEmployeeRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDigitalEmployeeResponse
     *
     * @param string                    $name
     * @param GetDigitalEmployeeRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return GetDigitalEmployeeResponse
     */
    public function getDigitalEmployeeWithOptions($name, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetDigitalEmployee',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/digital-employee/' . Url::percentEncode($name) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetDigitalEmployeeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a digital employee.
     *
     * @remarks
     * Retrieves a digital employee.
     *
     * @param request - GetDigitalEmployeeRequest
     *
     * @returns GetDigitalEmployeeResponse
     *
     * @param string                    $name
     * @param GetDigitalEmployeeRequest $request
     *
     * @return GetDigitalEmployeeResponse
     */
    public function getDigitalEmployee($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getDigitalEmployeeWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Queries the entity data of a digital human.
     *
     * @remarks
     * Queries the entity data of a digital human.
     *
     * @param request - GetDigitalEmployeeEntityDataRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDigitalEmployeeEntityDataResponse
     *
     * @param string                              $name
     * @param GetDigitalEmployeeEntityDataRequest $request
     * @param string[]                            $headers
     * @param RuntimeOptions                      $runtime
     *
     * @return GetDigitalEmployeeEntityDataResponse
     */
    public function getDigitalEmployeeEntityDataWithOptions($name, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->from) {
            @$body['from'] = $request->from;
        }

        if (null !== $request->query) {
            @$body['query'] = $request->query;
        }

        if (null !== $request->to) {
            @$body['to'] = $request->to;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetDigitalEmployeeEntityData',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/entities/query',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetDigitalEmployeeEntityDataResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the entity data of a digital human.
     *
     * @remarks
     * Queries the entity data of a digital human.
     *
     * @param request - GetDigitalEmployeeEntityDataRequest
     *
     * @returns GetDigitalEmployeeEntityDataResponse
     *
     * @param string                              $name
     * @param GetDigitalEmployeeEntityDataRequest $request
     *
     * @return GetDigitalEmployeeEntityDataResponse
     */
    public function getDigitalEmployeeEntityData($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getDigitalEmployeeEntityDataWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Retrieves the details of a skill.
     *
     * @remarks
     * Retrieves the details of a skill.
     *
     * @param request - GetDigitalEmployeeSkillRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDigitalEmployeeSkillResponse
     *
     * @param string                         $name
     * @param string                         $skillName
     * @param GetDigitalEmployeeSkillRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return GetDigitalEmployeeSkillResponse
     */
    public function getDigitalEmployeeSkillWithOptions($name, $skillName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->version) {
            @$query['version'] = $request->version;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetDigitalEmployeeSkill',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/skill/' . Url::percentEncode($skillName) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetDigitalEmployeeSkillResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a skill.
     *
     * @remarks
     * Retrieves the details of a skill.
     *
     * @param request - GetDigitalEmployeeSkillRequest
     *
     * @returns GetDigitalEmployeeSkillResponse
     *
     * @param string                         $name
     * @param string                         $skillName
     * @param GetDigitalEmployeeSkillRequest $request
     *
     * @return GetDigitalEmployeeSkillResponse
     */
    public function getDigitalEmployeeSkill($name, $skillName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getDigitalEmployeeSkillWithOptions($name, $skillName, $request, $headers, $runtime);
    }

    /**
     * Queries the UModel of a digital employee.
     *
     * @param request - GetDigitalEmployeeUmodelRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDigitalEmployeeUmodelResponse
     *
     * @param string                          $name
     * @param GetDigitalEmployeeUmodelRequest $request
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return GetDigitalEmployeeUmodelResponse
     */
    public function getDigitalEmployeeUmodelWithOptions($name, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetDigitalEmployeeUmodel',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/umodel',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetDigitalEmployeeUmodelResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the UModel of a digital employee.
     *
     * @param request - GetDigitalEmployeeUmodelRequest
     *
     * @returns GetDigitalEmployeeUmodelResponse
     *
     * @param string                          $name
     * @param GetDigitalEmployeeUmodelRequest $request
     *
     * @return GetDigitalEmployeeUmodelResponse
     */
    public function getDigitalEmployeeUmodel($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getDigitalEmployeeUmodelWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Queries an MCP service.
     *
     * @remarks
     * Queries the configuration of an MCP service.
     *
     * @param request - GetMcpServiceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMcpServiceResponse
     *
     * @param string               $name
     * @param string               $mcpServiceName
     * @param GetMcpServiceRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return GetMcpServiceResponse
     */
    public function getMcpServiceWithOptions($name, $mcpServiceName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetMcpService',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/mcpService/' . Url::percentEncode($mcpServiceName) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetMcpServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries an MCP service.
     *
     * @remarks
     * Queries the configuration of an MCP service.
     *
     * @param request - GetMcpServiceRequest
     *
     * @returns GetMcpServiceResponse
     *
     * @param string               $name
     * @param string               $mcpServiceName
     * @param GetMcpServiceRequest $request
     *
     * @return GetMcpServiceResponse
     */
    public function getMcpService($name, $mcpServiceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getMcpServiceWithOptions($name, $mcpServiceName, $request, $headers, $runtime);
    }

    /**
     * Queries the full configuration of a specified mission.
     *
     * @remarks
     * Queries the complete definition of a mission by its name, including the basic information, scheduling blueprint, runtime configuration, variables, and notification policies.
     *
     * @param request - GetMissionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMissionResponse
     *
     * @param string            $name
     * @param GetMissionRequest $request
     * @param string[]          $headers
     * @param RuntimeOptions    $runtime
     *
     * @return GetMissionResponse
     */
    public function getMissionWithOptions($name, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetMission',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/mission/' . Url::percentEncode($name) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetMissionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the full configuration of a specified mission.
     *
     * @remarks
     * Queries the complete definition of a mission by its name, including the basic information, scheduling blueprint, runtime configuration, variables, and notification policies.
     *
     * @param request - GetMissionRequest
     *
     * @returns GetMissionResponse
     *
     * @param string            $name
     * @param GetMissionRequest $request
     *
     * @return GetMissionResponse
     */
    public function getMission($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getMissionWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Queries the details of a specified environment agent.
     *
     * @remarks
     * Queries the configuration information and binding token of an environment agent under a specified digital worker.
     *
     * @param request - GetSatelliteRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetSatelliteResponse
     *
     * @param string              $name
     * @param string              $satelliteId
     * @param GetSatelliteRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return GetSatelliteResponse
     */
    public function getSatelliteWithOptions($name, $satelliteId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetSatellite',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/satellites/' . Url::percentEncode($satelliteId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetSatelliteResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a specified environment agent.
     *
     * @remarks
     * Queries the configuration information and binding token of an environment agent under a specified digital worker.
     *
     * @param request - GetSatelliteRequest
     *
     * @returns GetSatelliteResponse
     *
     * @param string              $name
     * @param string              $satelliteId
     * @param GetSatelliteRequest $request
     *
     * @return GetSatelliteResponse
     */
    public function getSatellite($name, $satelliteId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getSatelliteWithOptions($name, $satelliteId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the details of an environment agent extension.
     *
     * @remarks
     * Queries the configuration information, synchronization status, and runtime reported tool catalog of a specified environment agent extension.
     *
     * @param request - GetSatelliteExtensionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetSatelliteExtensionResponse
     *
     * @param string                       $name
     * @param string                       $satelliteId
     * @param string                       $extensionName
     * @param GetSatelliteExtensionRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return GetSatelliteExtensionResponse
     */
    public function getSatelliteExtensionWithOptions($name, $satelliteId, $extensionName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetSatelliteExtension',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/satellites/' . Url::percentEncode($satelliteId) . '/extension/' . Url::percentEncode($extensionName) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetSatelliteExtensionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of an environment agent extension.
     *
     * @remarks
     * Queries the configuration information, synchronization status, and runtime reported tool catalog of a specified environment agent extension.
     *
     * @param request - GetSatelliteExtensionRequest
     *
     * @returns GetSatelliteExtensionResponse
     *
     * @param string                       $name
     * @param string                       $satelliteId
     * @param string                       $extensionName
     * @param GetSatelliteExtensionRequest $request
     *
     * @return GetSatelliteExtensionResponse
     */
    public function getSatelliteExtension($name, $satelliteId, $extensionName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getSatelliteExtensionWithOptions($name, $satelliteId, $extensionName, $request, $headers, $runtime);
    }

    /**
     * Retrieves a session.
     *
     * @remarks
     * Retrieves a session.
     *
     * @param request - GetThreadRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetThreadResponse
     *
     * @param string           $name
     * @param string           $threadId
     * @param GetThreadRequest $request
     * @param string[]         $headers
     * @param RuntimeOptions   $runtime
     *
     * @return GetThreadResponse
     */
    public function getThreadWithOptions($name, $threadId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetThread',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/thread/' . Url::percentEncode($threadId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetThreadResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a session.
     *
     * @remarks
     * Retrieves a session.
     *
     * @param request - GetThreadRequest
     *
     * @returns GetThreadResponse
     *
     * @param string           $name
     * @param string           $threadId
     * @param GetThreadRequest $request
     *
     * @return GetThreadResponse
     */
    public function getThread($name, $threadId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getThreadWithOptions($name, $threadId, $request, $headers, $runtime);
    }

    /**
     * Retrieves session data.
     *
     * @remarks
     * Retrieves session data.
     *
     * @param request - GetThreadDataRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetThreadDataResponse
     *
     * @param string               $name
     * @param string               $threadId
     * @param GetThreadDataRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return GetThreadDataResponse
     */
    public function getThreadDataWithOptions($name, $threadId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetThreadData',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/thread/' . Url::percentEncode($threadId) . '/data',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetThreadDataResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves session data.
     *
     * @remarks
     * Retrieves session data.
     *
     * @param request - GetThreadDataRequest
     *
     * @returns GetThreadDataResponse
     *
     * @param string               $name
     * @param string               $threadId
     * @param GetThreadDataRequest $request
     *
     * @return GetThreadDataResponse
     */
    public function getThreadData($name, $threadId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getThreadDataWithOptions($name, $threadId, $request, $headers, $runtime);
    }

    /**
     * Lists the artifacts.
     *
     * @remarks
     * Lists the artifacts.
     *
     * @param request - ListArtifactsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListArtifactsResponse
     *
     * @param string               $name
     * @param ListArtifactsRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return ListArtifactsResponse
     */
    public function listArtifactsWithOptions($name, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->artifactPath) {
            @$query['artifactPath'] = $request->artifactPath;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListArtifacts',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/artifacts',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListArtifactsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the artifacts.
     *
     * @remarks
     * Lists the artifacts.
     *
     * @param request - ListArtifactsRequest
     *
     * @returns ListArtifactsResponse
     *
     * @param string               $name
     * @param ListArtifactsRequest $request
     *
     * @return ListArtifactsResponse
     */
    public function listArtifacts($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listArtifactsWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Lists skill versions.
     *
     * @remarks
     * Lists historical versions of a skill.
     *
     * @param request - ListDigitalEmployeeSkillVersionsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDigitalEmployeeSkillVersionsResponse
     *
     * @param string                                  $name
     * @param string                                  $skillName
     * @param ListDigitalEmployeeSkillVersionsRequest $request
     * @param string[]                                $headers
     * @param RuntimeOptions                          $runtime
     *
     * @return ListDigitalEmployeeSkillVersionsResponse
     */
    public function listDigitalEmployeeSkillVersionsWithOptions($name, $skillName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'ListDigitalEmployeeSkillVersions',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/skill/' . Url::percentEncode($skillName) . '/versions',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListDigitalEmployeeSkillVersionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists skill versions.
     *
     * @remarks
     * Lists historical versions of a skill.
     *
     * @param request - ListDigitalEmployeeSkillVersionsRequest
     *
     * @returns ListDigitalEmployeeSkillVersionsResponse
     *
     * @param string                                  $name
     * @param string                                  $skillName
     * @param ListDigitalEmployeeSkillVersionsRequest $request
     *
     * @return ListDigitalEmployeeSkillVersionsResponse
     */
    public function listDigitalEmployeeSkillVersions($name, $skillName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listDigitalEmployeeSkillVersionsWithOptions($name, $skillName, $request, $headers, $runtime);
    }

    /**
     * Lists skills.
     *
     * @remarks
     * Lists skills.
     *
     * @param request - ListDigitalEmployeeSkillsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDigitalEmployeeSkillsResponse
     *
     * @param string                           $name
     * @param ListDigitalEmployeeSkillsRequest $request
     * @param string[]                         $headers
     * @param RuntimeOptions                   $runtime
     *
     * @return ListDigitalEmployeeSkillsResponse
     */
    public function listDigitalEmployeeSkillsWithOptions($name, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->skillName) {
            @$query['skillName'] = $request->skillName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListDigitalEmployeeSkills',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/skills',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListDigitalEmployeeSkillsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists skills.
     *
     * @remarks
     * Lists skills.
     *
     * @param request - ListDigitalEmployeeSkillsRequest
     *
     * @returns ListDigitalEmployeeSkillsResponse
     *
     * @param string                           $name
     * @param ListDigitalEmployeeSkillsRequest $request
     *
     * @return ListDigitalEmployeeSkillsResponse
     */
    public function listDigitalEmployeeSkills($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listDigitalEmployeeSkillsWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Lists digital employees.
     *
     * @remarks
     * Lists digital employees.
     *
     * @param tmpReq - ListDigitalEmployeesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDigitalEmployeesResponse
     *
     * @param ListDigitalEmployeesRequest $tmpReq
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return ListDigitalEmployeesResponse
     */
    public function listDigitalEmployeesWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListDigitalEmployeesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->tags) {
            $request->tagsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->tags, 'tags', 'json');
        }

        $query = [];
        if (null !== $request->channel) {
            @$query['channel'] = $request->channel;
        }

        if (null !== $request->displayName) {
            @$query['displayName'] = $request->displayName;
        }

        if (null !== $request->employeeType) {
            @$query['employeeType'] = $request->employeeType;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->name) {
            @$query['name'] = $request->name;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->resourceGroupId) {
            @$query['resourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->tagsShrink) {
            @$query['tags'] = $request->tagsShrink;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListDigitalEmployees',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/digital-employee',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListDigitalEmployeesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists digital employees.
     *
     * @remarks
     * Lists digital employees.
     *
     * @param request - ListDigitalEmployeesRequest
     *
     * @returns ListDigitalEmployeesResponse
     *
     * @param ListDigitalEmployeesRequest $request
     *
     * @return ListDigitalEmployeesResponse
     */
    public function listDigitalEmployees($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listDigitalEmployeesWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the list of MCP services.
     *
     * @remarks
     * Queries the list of MCP services.
     *
     * @param request - ListMcpServicesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListMcpServicesResponse
     *
     * @param string                 $name
     * @param ListMcpServicesRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return ListMcpServicesResponse
     */
    public function listMcpServicesWithOptions($name, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListMcpServices',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/mcpServices',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListMcpServicesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of MCP services.
     *
     * @remarks
     * Queries the list of MCP services.
     *
     * @param request - ListMcpServicesRequest
     *
     * @returns ListMcpServicesResponse
     *
     * @param string                 $name
     * @param ListMcpServicesRequest $request
     *
     * @return ListMcpServicesResponse
     */
    public function listMcpServices($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listMcpServicesWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Lists missions.
     *
     * @remarks
     * Performs a paged query to list missions under the current account. Supports paging and filtering by digital employee name.
     *
     * @param request - ListMissionsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListMissionsResponse
     *
     * @param ListMissionsRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return ListMissionsResponse
     */
    public function listMissionsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->digitalEmployeeName) {
            @$query['digitalEmployeeName'] = $request->digitalEmployeeName;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListMissions',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/missions',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListMissionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists missions.
     *
     * @remarks
     * Performs a paged query to list missions under the current account. Supports paging and filtering by digital employee name.
     *
     * @param request - ListMissionsRequest
     *
     * @returns ListMissionsResponse
     *
     * @param ListMissionsRequest $request
     *
     * @return ListMissionsResponse
     */
    public function listMissions($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listMissionsWithOptions($request, $headers, $runtime);
    }

    /**
     * Lists all extensions under the environment agent.
     *
     * @remarks
     * Queries the configurations, synchronization progress, and running statuses of all extensions under a specified environment agent.
     *
     * @param request - ListSatelliteExtensionsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListSatelliteExtensionsResponse
     *
     * @param string                         $name
     * @param string                         $satelliteId
     * @param ListSatelliteExtensionsRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return ListSatelliteExtensionsResponse
     */
    public function listSatelliteExtensionsWithOptions($name, $satelliteId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'ListSatelliteExtensions',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/satellites/' . Url::percentEncode($satelliteId) . '/extensions',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListSatelliteExtensionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists all extensions under the environment agent.
     *
     * @remarks
     * Queries the configurations, synchronization progress, and running statuses of all extensions under a specified environment agent.
     *
     * @param request - ListSatelliteExtensionsRequest
     *
     * @returns ListSatelliteExtensionsResponse
     *
     * @param string                         $name
     * @param string                         $satelliteId
     * @param ListSatelliteExtensionsRequest $request
     *
     * @return ListSatelliteExtensionsResponse
     */
    public function listSatelliteExtensions($name, $satelliteId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listSatelliteExtensionsWithOptions($name, $satelliteId, $request, $headers, $runtime);
    }

    /**
     * Lists the machines bound to an environment agent.
     *
     * @remarks
     * Queries the information, capabilities, and online status of the machines bound to a specified environment agent.
     *
     * @param request - ListSatelliteMachinesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListSatelliteMachinesResponse
     *
     * @param string                       $name
     * @param string                       $satelliteId
     * @param ListSatelliteMachinesRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return ListSatelliteMachinesResponse
     */
    public function listSatelliteMachinesWithOptions($name, $satelliteId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListSatelliteMachines',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/satellites/' . Url::percentEncode($satelliteId) . '/machines',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListSatelliteMachinesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the machines bound to an environment agent.
     *
     * @remarks
     * Queries the information, capabilities, and online status of the machines bound to a specified environment agent.
     *
     * @param request - ListSatelliteMachinesRequest
     *
     * @returns ListSatelliteMachinesResponse
     *
     * @param string                       $name
     * @param string                       $satelliteId
     * @param ListSatelliteMachinesRequest $request
     *
     * @return ListSatelliteMachinesResponse
     */
    public function listSatelliteMachines($name, $satelliteId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listSatelliteMachinesWithOptions($name, $satelliteId, $request, $headers, $runtime);
    }

    /**
     * Lists the satellites of a digital employee.
     *
     * @remarks
     * Performs a paged query to list the satellites for a specified digital employee. The list response does not return bound tokens.
     *
     * @param request - ListSatellitesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListSatellitesResponse
     *
     * @param string                $name
     * @param ListSatellitesRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return ListSatellitesResponse
     */
    public function listSatellitesWithOptions($name, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListSatellites',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/satellites',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListSatellitesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the satellites of a digital employee.
     *
     * @remarks
     * Performs a paged query to list the satellites for a specified digital employee. The list response does not return bound tokens.
     *
     * @param request - ListSatellitesRequest
     *
     * @returns ListSatellitesResponse
     *
     * @param string                $name
     * @param ListSatellitesRequest $request
     *
     * @return ListSatellitesResponse
     */
    public function listSatellites($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listSatellitesWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Lists the tasks of a mission.
     *
     * @remarks
     * Performs a paging query for tasks under a specified mission. Supports filtering by blueprint ID, task status, and trigger time range, and summarizes the number of tasks by status. Tasks are returned in descending order of trigger time.
     *
     * @param request - ListTasksRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListTasksResponse
     *
     * @param string           $name
     * @param ListTasksRequest $request
     * @param string[]         $headers
     * @param RuntimeOptions   $runtime
     *
     * @return ListTasksResponse
     */
    public function listTasksWithOptions($name, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->blueprintId) {
            @$query['blueprintId'] = $request->blueprintId;
        }

        if (null !== $request->endTime) {
            @$query['endTime'] = $request->endTime;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->startTime) {
            @$query['startTime'] = $request->startTime;
        }

        if (null !== $request->status) {
            @$query['status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListTasks',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/mission/' . Url::percentEncode($name) . '/tasks',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListTasksResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the tasks of a mission.
     *
     * @remarks
     * Performs a paging query for tasks under a specified mission. Supports filtering by blueprint ID, task status, and trigger time range, and summarizes the number of tasks by status. Tasks are returned in descending order of trigger time.
     *
     * @param request - ListTasksRequest
     *
     * @returns ListTasksResponse
     *
     * @param string           $name
     * @param ListTasksRequest $request
     *
     * @return ListTasksResponse
     */
    public function listTasks($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listTasksWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Lists sessions.
     *
     * @remarks
     * Lists sessions.
     *
     * @param tmpReq - ListThreadsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListThreadsResponse
     *
     * @param string             $name
     * @param ListThreadsRequest $tmpReq
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return ListThreadsResponse
     */
    public function listThreadsWithOptions($name, $tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListThreadsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->filter) {
            $request->filterShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->filter, 'filter', 'json');
        }

        $query = [];
        if (null !== $request->filterShrink) {
            @$query['filter'] = $request->filterShrink;
        }

        if (null !== $request->includeMission) {
            @$query['includeMission'] = $request->includeMission;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->status) {
            @$query['status'] = $request->status;
        }

        if (null !== $request->threadId) {
            @$query['threadId'] = $request->threadId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListThreads',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/threads',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListThreadsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists sessions.
     *
     * @remarks
     * Lists sessions.
     *
     * @param request - ListThreadsRequest
     *
     * @returns ListThreadsResponse
     *
     * @param string             $name
     * @param ListThreadsRequest $request
     *
     * @return ListThreadsResponse
     */
    public function listThreads($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listThreadsWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Triggers a recheck of the environment agent extension.
     *
     * @remarks
     * Notifies the machine to immediately reconnect to the specified environment agent extension, refresh the tool catalog, and report the latest status.
     *
     * @param request - RecheckSatelliteExtensionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RecheckSatelliteExtensionResponse
     *
     * @param string                           $name
     * @param string                           $satelliteId
     * @param string                           $extensionName
     * @param RecheckSatelliteExtensionRequest $request
     * @param string[]                         $headers
     * @param RuntimeOptions                   $runtime
     *
     * @return RecheckSatelliteExtensionResponse
     */
    public function recheckSatelliteExtensionWithOptions($name, $satelliteId, $extensionName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'RecheckSatelliteExtension',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/satellites/' . Url::percentEncode($satelliteId) . '/extension/' . Url::percentEncode($extensionName) . '/recheck',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return RecheckSatelliteExtensionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Triggers a recheck of the environment agent extension.
     *
     * @remarks
     * Notifies the machine to immediately reconnect to the specified environment agent extension, refresh the tool catalog, and report the latest status.
     *
     * @param request - RecheckSatelliteExtensionRequest
     *
     * @returns RecheckSatelliteExtensionResponse
     *
     * @param string                           $name
     * @param string                           $satelliteId
     * @param string                           $extensionName
     * @param RecheckSatelliteExtensionRequest $request
     *
     * @return RecheckSatelliteExtensionResponse
     */
    public function recheckSatelliteExtension($name, $satelliteId, $extensionName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->recheckSatelliteExtensionWithOptions($name, $satelliteId, $extensionName, $request, $headers, $runtime);
    }

    /**
     * Runs a Mission blueprint.
     *
     * @remarks
     * Immediately triggers a task execution for an enabled blueprint under the specified Mission and returns the generated session ID and task ID.
     *
     * @param request - RunMissionTaskRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RunMissionTaskResponse
     *
     * @param string                $name
     * @param string                $blueprintId
     * @param RunMissionTaskRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return RunMissionTaskResponse
     */
    public function runMissionTaskWithOptions($name, $blueprintId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'RunMissionTask',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/mission/' . Url::percentEncode($name) . '/blueprint/' . Url::percentEncode($blueprintId) . '/run',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return RunMissionTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Runs a Mission blueprint.
     *
     * @remarks
     * Immediately triggers a task execution for an enabled blueprint under the specified Mission and returns the generated session ID and task ID.
     *
     * @param request - RunMissionTaskRequest
     *
     * @returns RunMissionTaskResponse
     *
     * @param string                $name
     * @param string                $blueprintId
     * @param RunMissionTaskRequest $request
     *
     * @return RunMissionTaskResponse
     */
    public function runMissionTask($name, $blueprintId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->runMissionTaskWithOptions($name, $blueprintId, $request, $headers, $runtime);
    }

    /**
     * Dissociates a machine from an environment agent.
     *
     * @remarks
     * Dissociates a specified machine from an environment agent.
     *
     * @param request - UnbindSatelliteMachineRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UnbindSatelliteMachineResponse
     *
     * @param string                        $name
     * @param string                        $satelliteId
     * @param string                        $machineId
     * @param UnbindSatelliteMachineRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return UnbindSatelliteMachineResponse
     */
    public function unbindSatelliteMachineWithOptions($name, $satelliteId, $machineId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'UnbindSatelliteMachine',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/satellites/' . Url::percentEncode($satelliteId) . '/machine/' . Url::percentEncode($machineId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UnbindSatelliteMachineResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Dissociates a machine from an environment agent.
     *
     * @remarks
     * Dissociates a specified machine from an environment agent.
     *
     * @param request - UnbindSatelliteMachineRequest
     *
     * @returns UnbindSatelliteMachineResponse
     *
     * @param string                        $name
     * @param string                        $satelliteId
     * @param string                        $machineId
     * @param UnbindSatelliteMachineRequest $request
     *
     * @return UnbindSatelliteMachineResponse
     */
    public function unbindSatelliteMachine($name, $satelliteId, $machineId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->unbindSatelliteMachineWithOptions($name, $satelliteId, $machineId, $request, $headers, $runtime);
    }

    /**
     * Updates a digital employee.
     *
     * @remarks
     * Updates a digital employee.
     *
     * @param request - UpdateDigitalEmployeeRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateDigitalEmployeeResponse
     *
     * @param string                       $name
     * @param UpdateDigitalEmployeeRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return UpdateDigitalEmployeeResponse
     */
    public function updateDigitalEmployeeWithOptions($name, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->attributes) {
            @$body['attributes'] = $request->attributes;
        }

        if (null !== $request->defaultRule) {
            @$body['defaultRule'] = $request->defaultRule;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->knowledges) {
            @$body['knowledges'] = $request->knowledges;
        }

        if (null !== $request->roleArn) {
            @$body['roleArn'] = $request->roleArn;
        }

        if (null !== $request->sandboxNetworkPolicy) {
            @$body['sandboxNetworkPolicy'] = $request->sandboxNetworkPolicy;
        }

        if (null !== $request->toolPolicy) {
            @$body['toolPolicy'] = $request->toolPolicy;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateDigitalEmployee',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/digital-employee/' . Url::percentEncode($name) . '',
            'method' => 'PATCH',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateDigitalEmployeeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a digital employee.
     *
     * @remarks
     * Updates a digital employee.
     *
     * @param request - UpdateDigitalEmployeeRequest
     *
     * @returns UpdateDigitalEmployeeResponse
     *
     * @param string                       $name
     * @param UpdateDigitalEmployeeRequest $request
     *
     * @return UpdateDigitalEmployeeResponse
     */
    public function updateDigitalEmployee($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateDigitalEmployeeWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Updates a skill for a digital employee.
     *
     * @remarks
     * This operation updates a skill for a specified digital employee.
     *
     * @param request - UpdateDigitalEmployeeSkillRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateDigitalEmployeeSkillResponse
     *
     * @param string                            $name
     * @param string                            $skillName
     * @param UpdateDigitalEmployeeSkillRequest $request
     * @param string[]                          $headers
     * @param RuntimeOptions                    $runtime
     *
     * @return UpdateDigitalEmployeeSkillResponse
     */
    public function updateDigitalEmployeeSkillWithOptions($name, $skillName, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->enable) {
            @$body['enable'] = $request->enable;
        }

        if (null !== $request->files) {
            @$body['files'] = $request->files;
        }

        if (null !== $request->remark) {
            @$body['remark'] = $request->remark;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateDigitalEmployeeSkill',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/skill/' . Url::percentEncode($skillName) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateDigitalEmployeeSkillResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a skill for a digital employee.
     *
     * @remarks
     * This operation updates a skill for a specified digital employee.
     *
     * @param request - UpdateDigitalEmployeeSkillRequest
     *
     * @returns UpdateDigitalEmployeeSkillResponse
     *
     * @param string                            $name
     * @param string                            $skillName
     * @param UpdateDigitalEmployeeSkillRequest $request
     *
     * @return UpdateDigitalEmployeeSkillResponse
     */
    public function updateDigitalEmployeeSkill($name, $skillName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateDigitalEmployeeSkillWithOptions($name, $skillName, $request, $headers, $runtime);
    }

    /**
     * Updates the UModel of a digital human.
     *
     * @param request - UpdateDigitalEmployeeUmodelRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateDigitalEmployeeUmodelResponse
     *
     * @param string                             $name
     * @param UpdateDigitalEmployeeUmodelRequest $request
     * @param string[]                           $headers
     * @param RuntimeOptions                     $runtime
     *
     * @return UpdateDigitalEmployeeUmodelResponse
     */
    public function updateDigitalEmployeeUmodelWithOptions($name, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateDigitalEmployeeUmodel',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/umodel',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateDigitalEmployeeUmodelResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the UModel of a digital human.
     *
     * @param request - UpdateDigitalEmployeeUmodelRequest
     *
     * @returns UpdateDigitalEmployeeUmodelResponse
     *
     * @param string                             $name
     * @param UpdateDigitalEmployeeUmodelRequest $request
     *
     * @return UpdateDigitalEmployeeUmodelResponse
     */
    public function updateDigitalEmployeeUmodel($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateDigitalEmployeeUmodelWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Updates an MCP service.
     *
     * @remarks
     * Updates the configuration of an MCP service.
     *
     * @param request - UpdateMcpServiceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateMcpServiceResponse
     *
     * @param string                  $name
     * @param string                  $mcpServiceName
     * @param UpdateMcpServiceRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return UpdateMcpServiceResponse
     */
    public function updateMcpServiceWithOptions($name, $mcpServiceName, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->connection) {
            @$body['connection'] = $request->connection;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->enable) {
            @$body['enable'] = $request->enable;
        }

        if (null !== $request->network) {
            @$body['network'] = $request->network;
        }

        if (null !== $request->tools) {
            @$body['tools'] = $request->tools;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateMcpService',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/mcpService/' . Url::percentEncode($mcpServiceName) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateMcpServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates an MCP service.
     *
     * @remarks
     * Updates the configuration of an MCP service.
     *
     * @param request - UpdateMcpServiceRequest
     *
     * @returns UpdateMcpServiceResponse
     *
     * @param string                  $name
     * @param string                  $mcpServiceName
     * @param UpdateMcpServiceRequest $request
     *
     * @return UpdateMcpServiceResponse
     */
    public function updateMcpService($name, $mcpServiceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateMcpServiceWithOptions($name, $mcpServiceName, $request, $headers, $runtime);
    }

    /**
     * Updates the configuration of a specified mission.
     *
     * @remarks
     * Updates the display name, description, enablement status, scheduling blueprint, runtime configuration, and notification configuration of a specified mission. Top-level configuration objects and subfields under configuration that are not provided retain their original values. The digitalEmployeeName and variables fields cannot be modified.
     *
     * @param request - UpdateMissionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateMissionResponse
     *
     * @param string               $name
     * @param UpdateMissionRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return UpdateMissionResponse
     */
    public function updateMissionWithOptions($name, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->blueprint) {
            @$body['blueprint'] = $request->blueprint;
        }

        if (null !== $request->configuration) {
            @$body['configuration'] = $request->configuration;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->digitalEmployeeName) {
            @$body['digitalEmployeeName'] = $request->digitalEmployeeName;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->enabled) {
            @$body['enabled'] = $request->enabled;
        }

        if (null !== $request->notification) {
            @$body['notification'] = $request->notification;
        }

        if (null !== $request->notificationPolicy) {
            @$body['notificationPolicy'] = $request->notificationPolicy;
        }

        if (null !== $request->variables) {
            @$body['variables'] = $request->variables;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateMission',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/mission/' . Url::percentEncode($name) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateMissionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the configuration of a specified mission.
     *
     * @remarks
     * Updates the display name, description, enablement status, scheduling blueprint, runtime configuration, and notification configuration of a specified mission. Top-level configuration objects and subfields under configuration that are not provided retain their original values. The digitalEmployeeName and variables fields cannot be modified.
     *
     * @param request - UpdateMissionRequest
     *
     * @returns UpdateMissionResponse
     *
     * @param string               $name
     * @param UpdateMissionRequest $request
     *
     * @return UpdateMissionResponse
     */
    public function updateMission($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateMissionWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Updates the name and description of an environment agent.
     *
     * @remarks
     * Modifies the name or description of a specified environment agent. Fields that are not specified remain unchanged.
     *
     * @param request - UpdateSatelliteRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateSatelliteResponse
     *
     * @param string                 $name
     * @param string                 $satelliteId
     * @param UpdateSatelliteRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return UpdateSatelliteResponse
     */
    public function updateSatelliteWithOptions($name, $satelliteId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->satelliteName) {
            @$body['satelliteName'] = $request->satelliteName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateSatellite',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/satellites/' . Url::percentEncode($satelliteId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateSatelliteResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the name and description of an environment agent.
     *
     * @remarks
     * Modifies the name or description of a specified environment agent. Fields that are not specified remain unchanged.
     *
     * @param request - UpdateSatelliteRequest
     *
     * @returns UpdateSatelliteResponse
     *
     * @param string                 $name
     * @param string                 $satelliteId
     * @param UpdateSatelliteRequest $request
     *
     * @return UpdateSatelliteResponse
     */
    public function updateSatellite($name, $satelliteId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateSatelliteWithOptions($name, $satelliteId, $request, $headers, $runtime);
    }

    /**
     * Updates the entire configuration of a satellite extension.
     *
     * @remarks
     * Replaces the entire configuration and tool policies of a specified satellite extension. Optional fields that are not provided are restored to their default values.
     *
     * @param request - UpdateSatelliteExtensionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateSatelliteExtensionResponse
     *
     * @param string                          $name
     * @param string                          $satelliteId
     * @param string                          $extensionName
     * @param UpdateSatelliteExtensionRequest $request
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return UpdateSatelliteExtensionResponse
     */
    public function updateSatelliteExtensionWithOptions($name, $satelliteId, $extensionName, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->defaultToolMode) {
            @$body['defaultToolMode'] = $request->defaultToolMode;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->enabled) {
            @$body['enabled'] = $request->enabled;
        }

        if (null !== $request->extensionName) {
            @$body['extensionName'] = $request->extensionName;
        }

        if (null !== $request->mcp) {
            @$body['mcp'] = $request->mcp;
        }

        if (null !== $request->toolPolicies) {
            @$body['toolPolicies'] = $request->toolPolicies;
        }

        if (null !== $request->type) {
            @$body['type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateSatelliteExtension',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/satellites/' . Url::percentEncode($satelliteId) . '/extension/' . Url::percentEncode($extensionName) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateSatelliteExtensionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the entire configuration of a satellite extension.
     *
     * @remarks
     * Replaces the entire configuration and tool policies of a specified satellite extension. Optional fields that are not provided are restored to their default values.
     *
     * @param request - UpdateSatelliteExtensionRequest
     *
     * @returns UpdateSatelliteExtensionResponse
     *
     * @param string                          $name
     * @param string                          $satelliteId
     * @param string                          $extensionName
     * @param UpdateSatelliteExtensionRequest $request
     *
     * @return UpdateSatelliteExtensionResponse
     */
    public function updateSatelliteExtension($name, $satelliteId, $extensionName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateSatelliteExtensionWithOptions($name, $satelliteId, $extensionName, $request, $headers, $runtime);
    }

    /**
     * Updates a session.
     *
     * @remarks
     * Updates a session.
     *
     * @param request - UpdateThreadRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateThreadResponse
     *
     * @param string              $name
     * @param string              $threadId
     * @param UpdateThreadRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return UpdateThreadResponse
     */
    public function updateThreadWithOptions($name, $threadId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->attributes) {
            @$body['attributes'] = $request->attributes;
        }

        if (null !== $request->status) {
            @$body['status'] = $request->status;
        }

        if (null !== $request->title) {
            @$body['title'] = $request->title;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateThread',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/thread/' . Url::percentEncode($threadId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateThreadResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a session.
     *
     * @remarks
     * Updates a session.
     *
     * @param request - UpdateThreadRequest
     *
     * @returns UpdateThreadResponse
     *
     * @param string              $name
     * @param string              $threadId
     * @param UpdateThreadRequest $request
     *
     * @return UpdateThreadResponse
     */
    public function updateThread($name, $threadId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateThreadWithOptions($name, $threadId, $request, $headers, $runtime);
    }

    /**
     * Creates or updates a public schema reference for a digital employee UModel.
     *
     * @param request - UpsertDigitalEmployeeUmodelCommonSchemaRefRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpsertDigitalEmployeeUmodelCommonSchemaRefResponse
     *
     * @param string                                            $name
     * @param string                                            $group
     * @param UpsertDigitalEmployeeUmodelCommonSchemaRefRequest $request
     * @param string[]                                          $headers
     * @param RuntimeOptions                                    $runtime
     *
     * @return UpsertDigitalEmployeeUmodelCommonSchemaRefResponse
     */
    public function upsertDigitalEmployeeUmodelCommonSchemaRefWithOptions($name, $group, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->version) {
            @$body['version'] = $request->version;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpsertDigitalEmployeeUmodelCommonSchemaRef',
            'version' => '2026-04-28',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/umodel/commonSchemaRefs/' . Url::percentEncode($group) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpsertDigitalEmployeeUmodelCommonSchemaRefResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates or updates a public schema reference for a digital employee UModel.
     *
     * @param request - UpsertDigitalEmployeeUmodelCommonSchemaRefRequest
     *
     * @returns UpsertDigitalEmployeeUmodelCommonSchemaRefResponse
     *
     * @param string                                            $name
     * @param string                                            $group
     * @param UpsertDigitalEmployeeUmodelCommonSchemaRefRequest $request
     *
     * @return UpsertDigitalEmployeeUmodelCommonSchemaRefResponse
     */
    public function upsertDigitalEmployeeUmodelCommonSchemaRef($name, $group, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->upsertDigitalEmployeeUmodelCommonSchemaRefWithOptions($name, $group, $request, $headers, $runtime);
    }
}
