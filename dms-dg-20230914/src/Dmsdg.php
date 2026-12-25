<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dmsdg\V20230914;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\Dmsdg\V20230914\Models\AddDatabaseListRequest;
use AlibabaCloud\SDK\Dmsdg\V20230914\Models\AddDatabaseListResponse;
use AlibabaCloud\SDK\Dmsdg\V20230914\Models\AddDatabaseRequest;
use AlibabaCloud\SDK\Dmsdg\V20230914\Models\AddDatabaseResponse;
use AlibabaCloud\SDK\Dmsdg\V20230914\Models\CheckDGEnabledResponse;
use AlibabaCloud\SDK\Dmsdg\V20230914\Models\ConnectDatabaseRequest;
use AlibabaCloud\SDK\Dmsdg\V20230914\Models\ConnectDatabaseResponse;
use AlibabaCloud\SDK\Dmsdg\V20230914\Models\CreateGatewayRequest;
use AlibabaCloud\SDK\Dmsdg\V20230914\Models\CreateGatewayResponse;
use AlibabaCloud\SDK\Dmsdg\V20230914\Models\CreateGatewayVerifyCodeRequest;
use AlibabaCloud\SDK\Dmsdg\V20230914\Models\CreateGatewayVerifyCodeResponse;
use AlibabaCloud\SDK\Dmsdg\V20230914\Models\DeleteDatabaseRequest;
use AlibabaCloud\SDK\Dmsdg\V20230914\Models\DeleteDatabaseResponse;
use AlibabaCloud\SDK\Dmsdg\V20230914\Models\DeleteGatewayInstanceRequest;
use AlibabaCloud\SDK\Dmsdg\V20230914\Models\DeleteGatewayInstanceResponse;
use AlibabaCloud\SDK\Dmsdg\V20230914\Models\DeleteGatewayRequest;
use AlibabaCloud\SDK\Dmsdg\V20230914\Models\DeleteGatewayResponse;
use AlibabaCloud\SDK\Dmsdg\V20230914\Models\DescribeRegionsRequest;
use AlibabaCloud\SDK\Dmsdg\V20230914\Models\DescribeRegionsResponse;
use AlibabaCloud\SDK\Dmsdg\V20230914\Models\DownloadGatewayProgramRequest;
use AlibabaCloud\SDK\Dmsdg\V20230914\Models\DownloadGatewayProgramResponse;
use AlibabaCloud\SDK\Dmsdg\V20230914\Models\FindUserGatewayByIdRequest;
use AlibabaCloud\SDK\Dmsdg\V20230914\Models\FindUserGatewayByIdResponse;
use AlibabaCloud\SDK\Dmsdg\V20230914\Models\GetUserDatabasesRequest;
use AlibabaCloud\SDK\Dmsdg\V20230914\Models\GetUserDatabasesResponse;
use AlibabaCloud\SDK\Dmsdg\V20230914\Models\GetUserGatewayInstancesRequest;
use AlibabaCloud\SDK\Dmsdg\V20230914\Models\GetUserGatewayInstancesResponse;
use AlibabaCloud\SDK\Dmsdg\V20230914\Models\GetUserGatewaysRequest;
use AlibabaCloud\SDK\Dmsdg\V20230914\Models\GetUserGatewaysResponse;
use AlibabaCloud\SDK\Dmsdg\V20230914\Models\ListDatabaseAccessPointRequest;
use AlibabaCloud\SDK\Dmsdg\V20230914\Models\ListDatabaseAccessPointResponse;
use AlibabaCloud\SDK\Dmsdg\V20230914\Models\ModifyDatabaseRequest;
use AlibabaCloud\SDK\Dmsdg\V20230914\Models\ModifyDatabaseResponse;
use AlibabaCloud\SDK\Dmsdg\V20230914\Models\ModifyGatewayRequest;
use AlibabaCloud\SDK\Dmsdg\V20230914\Models\ModifyGatewayResponse;
use AlibabaCloud\SDK\Dmsdg\V20230914\Models\RetryDatabaseRequest;
use AlibabaCloud\SDK\Dmsdg\V20230914\Models\RetryDatabaseResponse;
use AlibabaCloud\SDK\Dmsdg\V20230914\Models\StopGatewayRequest;
use AlibabaCloud\SDK\Dmsdg\V20230914\Models\StopGatewayResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class Dmsdg extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'dms-dg';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('dms-dg', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * Connects databases from other cloud providers or on-premises environments to Alibaba Cloud.
     *
     * @param request - AddDatabaseRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddDatabaseResponse
     *
     * @param AddDatabaseRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return AddDatabaseResponse
     */
    public function addDatabaseWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dbDescription) {
            @$body['DbDescription'] = $request->dbDescription;
        }

        if (null !== $request->dbName) {
            @$body['DbName'] = $request->dbName;
        }

        if (null !== $request->dbPassword) {
            @$body['DbPassword'] = $request->dbPassword;
        }

        if (null !== $request->dbType) {
            @$body['DbType'] = $request->dbType;
        }

        if (null !== $request->dbUserName) {
            @$body['DbUserName'] = $request->dbUserName;
        }

        if (null !== $request->gatewayId) {
            @$body['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->host) {
            @$body['Host'] = $request->host;
        }

        if (null !== $request->port) {
            @$body['Port'] = $request->port;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'AddDatabase',
            'version' => '2023-09-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddDatabaseResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Connects databases from other cloud providers or on-premises environments to Alibaba Cloud.
     *
     * @param request - AddDatabaseRequest
     *
     * @returns AddDatabaseResponse
     *
     * @param AddDatabaseRequest $request
     *
     * @return AddDatabaseResponse
     */
    public function addDatabase($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addDatabaseWithOptions($request, $runtime);
    }

    /**
     * Adds multiple databases to a database gateway.
     *
     * @param request - AddDatabaseListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddDatabaseListResponse
     *
     * @param AddDatabaseListRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return AddDatabaseListResponse
     */
    public function addDatabaseListWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->databaseString) {
            @$body['DatabaseString'] = $request->databaseString;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'AddDatabaseList',
            'version' => '2023-09-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddDatabaseListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds multiple databases to a database gateway.
     *
     * @param request - AddDatabaseListRequest
     *
     * @returns AddDatabaseListResponse
     *
     * @param AddDatabaseListRequest $request
     *
     * @return AddDatabaseListResponse
     */
    public function addDatabaseList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addDatabaseListWithOptions($request, $runtime);
    }

    /**
     * Checks whether the current user has activated Database Gateway.
     *
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CheckDGEnabledResponse
     *
     * @param RuntimeOptions $runtime
     *
     * @return CheckDGEnabledResponse
     */
    public function checkDGEnabledWithOptions($runtime)
    {
        $req = new OpenApiRequest([]);
        $params = new Params([
            'action' => 'CheckDGEnabled',
            'version' => '2023-09-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CheckDGEnabledResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Checks whether the current user has activated Database Gateway.
     *
     * @returns CheckDGEnabledResponse
     *
     * @return CheckDGEnabledResponse
     */
    public function checkDGEnabled()
    {
        $runtime = new RuntimeOptions([]);

        return $this->checkDGEnabledWithOptions($runtime);
    }

    /**
     * Tests database connectivity.
     *
     * @param request - ConnectDatabaseRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ConnectDatabaseResponse
     *
     * @param ConnectDatabaseRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return ConnectDatabaseResponse
     */
    public function connectDatabaseWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->dbName) {
            @$body['DbName'] = $request->dbName;
        }

        if (null !== $request->dbPassword) {
            @$body['DbPassword'] = $request->dbPassword;
        }

        if (null !== $request->dbType) {
            @$body['DbType'] = $request->dbType;
        }

        if (null !== $request->dbUserName) {
            @$body['DbUserName'] = $request->dbUserName;
        }

        if (null !== $request->gatewayId) {
            @$body['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->host) {
            @$body['Host'] = $request->host;
        }

        if (null !== $request->port) {
            @$body['Port'] = $request->port;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ConnectDatabase',
            'version' => '2023-09-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ConnectDatabaseResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Tests database connectivity.
     *
     * @param request - ConnectDatabaseRequest
     *
     * @returns ConnectDatabaseResponse
     *
     * @param ConnectDatabaseRequest $request
     *
     * @return ConnectDatabaseResponse
     */
    public function connectDatabase($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->connectDatabaseWithOptions($request, $runtime);
    }

    /**
     * Creates a database gateway.
     *
     * @param request - CreateGatewayRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateGatewayResponse
     *
     * @param CreateGatewayRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return CreateGatewayResponse
     */
    public function createGatewayWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->gatewayDesc) {
            @$body['GatewayDesc'] = $request->gatewayDesc;
        }

        if (null !== $request->gatewayName) {
            @$body['GatewayName'] = $request->gatewayName;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateGateway',
            'version' => '2023-09-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateGatewayResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a database gateway.
     *
     * @param request - CreateGatewayRequest
     *
     * @returns CreateGatewayResponse
     *
     * @param CreateGatewayRequest $request
     *
     * @return CreateGatewayResponse
     */
    public function createGateway($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createGatewayWithOptions($request, $runtime);
    }

    /**
     * Generates the verification code required for on-premises gateway installation. This verification code corresponds to the gateway created in the cloud.
     *
     * @param request - CreateGatewayVerifyCodeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateGatewayVerifyCodeResponse
     *
     * @param CreateGatewayVerifyCodeRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return CreateGatewayVerifyCodeResponse
     */
    public function createGatewayVerifyCodeWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->gatewayId) {
            @$body['GatewayId'] = $request->gatewayId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateGatewayVerifyCode',
            'version' => '2023-09-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateGatewayVerifyCodeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Generates the verification code required for on-premises gateway installation. This verification code corresponds to the gateway created in the cloud.
     *
     * @param request - CreateGatewayVerifyCodeRequest
     *
     * @returns CreateGatewayVerifyCodeResponse
     *
     * @param CreateGatewayVerifyCodeRequest $request
     *
     * @return CreateGatewayVerifyCodeResponse
     */
    public function createGatewayVerifyCode($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createGatewayVerifyCodeWithOptions($request, $runtime);
    }

    /**
     * Deletes a database added to a Database Gateway.
     *
     * @param request - DeleteDatabaseRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDatabaseResponse
     *
     * @param DeleteDatabaseRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return DeleteDatabaseResponse
     */
    public function deleteDatabaseWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->instanceId) {
            @$body['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteDatabase',
            'version' => '2023-09-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteDatabaseResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a database added to a Database Gateway.
     *
     * @param request - DeleteDatabaseRequest
     *
     * @returns DeleteDatabaseResponse
     *
     * @param DeleteDatabaseRequest $request
     *
     * @return DeleteDatabaseResponse
     */
    public function deleteDatabase($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteDatabaseWithOptions($request, $runtime);
    }

    /**
     * Deletes a specified gateway.
     *
     * @param request - DeleteGatewayRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteGatewayResponse
     *
     * @param DeleteGatewayRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return DeleteGatewayResponse
     */
    public function deleteGatewayWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->gatewayId) {
            @$body['GatewayId'] = $request->gatewayId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteGateway',
            'version' => '2023-09-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteGatewayResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a specified gateway.
     *
     * @param request - DeleteGatewayRequest
     *
     * @returns DeleteGatewayResponse
     *
     * @param DeleteGatewayRequest $request
     *
     * @return DeleteGatewayResponse
     */
    public function deleteGateway($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteGatewayWithOptions($request, $runtime);
    }

    /**
     * Deletes a specified database gateway node.
     *
     * @param request - DeleteGatewayInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteGatewayInstanceResponse
     *
     * @param DeleteGatewayInstanceRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DeleteGatewayInstanceResponse
     */
    public function deleteGatewayInstanceWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->gatewayId) {
            @$body['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->gatewayInstanceId) {
            @$body['GatewayInstanceId'] = $request->gatewayInstanceId;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteGatewayInstance',
            'version' => '2023-09-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteGatewayInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a specified database gateway node.
     *
     * @param request - DeleteGatewayInstanceRequest
     *
     * @returns DeleteGatewayInstanceResponse
     *
     * @param DeleteGatewayInstanceRequest $request
     *
     * @return DeleteGatewayInstanceResponse
     */
    public function deleteGatewayInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteGatewayInstanceWithOptions($request, $runtime);
    }

    /**
     * Retrieves the regions where Database Gateway can be created.
     *
     * @param request - DescribeRegionsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeRegionsResponse
     *
     * @param DescribeRegionsRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return DescribeRegionsResponse
     */
    public function describeRegionsWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DescribeRegions',
            'version' => '2023-09-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeRegionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the regions where Database Gateway can be created.
     *
     * @param request - DescribeRegionsRequest
     *
     * @returns DescribeRegionsResponse
     *
     * @param DescribeRegionsRequest $request
     *
     * @return DescribeRegionsResponse
     */
    public function describeRegions($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeRegionsWithOptions($request, $runtime);
    }

    /**
     * Retrieves the download URL of the gateway program. Any Alibaba Cloud user can download the program without authentication.
     *
     * @param request - DownloadGatewayProgramRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DownloadGatewayProgramResponse
     *
     * @param DownloadGatewayProgramRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DownloadGatewayProgramResponse
     */
    public function downloadGatewayProgramWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->dgVersion) {
            @$body['DgVersion'] = $request->dgVersion;
        }

        if (null !== $request->userOS) {
            @$body['UserOS'] = $request->userOS;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DownloadGatewayProgram',
            'version' => '2023-09-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DownloadGatewayProgramResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the download URL of the gateway program. Any Alibaba Cloud user can download the program without authentication.
     *
     * @param request - DownloadGatewayProgramRequest
     *
     * @returns DownloadGatewayProgramResponse
     *
     * @param DownloadGatewayProgramRequest $request
     *
     * @return DownloadGatewayProgramResponse
     */
    public function downloadGatewayProgram($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->downloadGatewayProgramWithOptions($request, $runtime);
    }

    /**
     * Retrieves the details of a gateway, including the creator of the gateway and the number of running gateway nodes.
     *
     * @param request - FindUserGatewayByIdRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns FindUserGatewayByIdResponse
     *
     * @param FindUserGatewayByIdRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return FindUserGatewayByIdResponse
     */
    public function findUserGatewayByIdWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->gatewayId) {
            @$body['GatewayId'] = $request->gatewayId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'FindUserGatewayById',
            'version' => '2023-09-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return FindUserGatewayByIdResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a gateway, including the creator of the gateway and the number of running gateway nodes.
     *
     * @param request - FindUserGatewayByIdRequest
     *
     * @returns FindUserGatewayByIdResponse
     *
     * @param FindUserGatewayByIdRequest $request
     *
     * @return FindUserGatewayByIdResponse
     */
    public function findUserGatewayById($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->findUserGatewayByIdWithOptions($request, $runtime);
    }

    /**
     * Queries the list of databases added to a specified gateway.
     *
     * @param request - GetUserDatabasesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetUserDatabasesResponse
     *
     * @param GetUserDatabasesRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return GetUserDatabasesResponse
     */
    public function getUserDatabasesWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->dbType) {
            @$body['DbType'] = $request->dbType;
        }

        if (null !== $request->gatewayId) {
            @$body['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->host) {
            @$body['Host'] = $request->host;
        }

        if (null !== $request->instanceId) {
            @$body['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->pageNumber) {
            @$body['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$body['PageSize'] = $request->pageSize;
        }

        if (null !== $request->port) {
            @$body['Port'] = $request->port;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->searchKey) {
            @$body['SearchKey'] = $request->searchKey;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetUserDatabases',
            'version' => '2023-09-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetUserDatabasesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of databases added to a specified gateway.
     *
     * @param request - GetUserDatabasesRequest
     *
     * @returns GetUserDatabasesResponse
     *
     * @param GetUserDatabasesRequest $request
     *
     * @return GetUserDatabasesResponse
     */
    public function getUserDatabases($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getUserDatabasesWithOptions($request, $runtime);
    }

    /**
     * Retrieves the details of a gateway node.
     *
     * @param request - GetUserGatewayInstancesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetUserGatewayInstancesResponse
     *
     * @param GetUserGatewayInstancesRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return GetUserGatewayInstancesResponse
     */
    public function getUserGatewayInstancesWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->gatewayId) {
            @$body['GatewayId'] = $request->gatewayId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetUserGatewayInstances',
            'version' => '2023-09-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetUserGatewayInstancesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a gateway node.
     *
     * @param request - GetUserGatewayInstancesRequest
     *
     * @returns GetUserGatewayInstancesResponse
     *
     * @param GetUserGatewayInstancesRequest $request
     *
     * @return GetUserGatewayInstancesResponse
     */
    public function getUserGatewayInstances($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getUserGatewayInstancesWithOptions($request, $runtime);
    }

    /**
     * Retrieves the list of DG gateways created by the user.
     *
     * @param request - GetUserGatewaysRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetUserGatewaysResponse
     *
     * @param GetUserGatewaysRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return GetUserGatewaysResponse
     */
    public function getUserGatewaysWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->pageNumber) {
            @$body['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$body['PageSize'] = $request->pageSize;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->searchKey) {
            @$body['SearchKey'] = $request->searchKey;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetUserGateways',
            'version' => '2023-09-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetUserGatewaysResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the list of DG gateways created by the user.
     *
     * @param request - GetUserGatewaysRequest
     *
     * @returns GetUserGatewaysResponse
     *
     * @param GetUserGatewaysRequest $request
     *
     * @return GetUserGatewaysResponse
     */
    public function getUserGateways($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getUserGatewaysWithOptions($request, $runtime);
    }

    /**
     * Retrieves a list of database access points.
     *
     * @param request - ListDatabaseAccessPointRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDatabaseAccessPointResponse
     *
     * @param ListDatabaseAccessPointRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return ListDatabaseAccessPointResponse
     */
    public function listDatabaseAccessPointWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->dbInstanceId) {
            @$body['DbInstanceId'] = $request->dbInstanceId;
        }

        if (null !== $request->gatewayId) {
            @$body['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->host) {
            @$body['Host'] = $request->host;
        }

        if (null !== $request->pageNumber) {
            @$body['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$body['PageSize'] = $request->pageSize;
        }

        if (null !== $request->port) {
            @$body['Port'] = $request->port;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->searchKey) {
            @$body['SearchKey'] = $request->searchKey;
        }

        if (null !== $request->vpcId) {
            @$body['VpcId'] = $request->vpcId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListDatabaseAccessPoint',
            'version' => '2023-09-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListDatabaseAccessPointResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of database access points.
     *
     * @param request - ListDatabaseAccessPointRequest
     *
     * @returns ListDatabaseAccessPointResponse
     *
     * @param ListDatabaseAccessPointRequest $request
     *
     * @return ListDatabaseAccessPointResponse
     */
    public function listDatabaseAccessPoint($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listDatabaseAccessPointWithOptions($request, $runtime);
    }

    /**
     * Modifies the description and other information of a database.
     *
     * @param request - ModifyDatabaseRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyDatabaseResponse
     *
     * @param ModifyDatabaseRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return ModifyDatabaseResponse
     */
    public function modifyDatabaseWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->dbDescription) {
            @$body['DbDescription'] = $request->dbDescription;
        }

        if (null !== $request->dbName) {
            @$body['DbName'] = $request->dbName;
        }

        if (null !== $request->dbPassword) {
            @$body['DbPassword'] = $request->dbPassword;
        }

        if (null !== $request->dbType) {
            @$body['DbType'] = $request->dbType;
        }

        if (null !== $request->dbUserName) {
            @$body['DbUserName'] = $request->dbUserName;
        }

        if (null !== $request->host) {
            @$body['Host'] = $request->host;
        }

        if (null !== $request->instanceId) {
            @$body['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->port) {
            @$body['Port'] = $request->port;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ModifyDatabase',
            'version' => '2023-09-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyDatabaseResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the description and other information of a database.
     *
     * @param request - ModifyDatabaseRequest
     *
     * @returns ModifyDatabaseResponse
     *
     * @param ModifyDatabaseRequest $request
     *
     * @return ModifyDatabaseResponse
     */
    public function modifyDatabase($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyDatabaseWithOptions($request, $runtime);
    }

    /**
     * Call this API to modify the basic information of a gateway, including the gateway name and gateway description.
     *
     * @param request - ModifyGatewayRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyGatewayResponse
     *
     * @param ModifyGatewayRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return ModifyGatewayResponse
     */
    public function modifyGatewayWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->gatewayDesc) {
            @$body['GatewayDesc'] = $request->gatewayDesc;
        }

        if (null !== $request->gatewayId) {
            @$body['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->gatewayName) {
            @$body['GatewayName'] = $request->gatewayName;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ModifyGateway',
            'version' => '2023-09-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyGatewayResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Call this API to modify the basic information of a gateway, including the gateway name and gateway description.
     *
     * @param request - ModifyGatewayRequest
     *
     * @returns ModifyGatewayResponse
     *
     * @param ModifyGatewayRequest $request
     *
     * @return ModifyGatewayResponse
     */
    public function modifyGateway($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyGatewayWithOptions($request, $runtime);
    }

    /**
     * Call this API operation to reconnect a database gateway to a database.
     *
     * @param request - RetryDatabaseRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RetryDatabaseResponse
     *
     * @param RetryDatabaseRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return RetryDatabaseResponse
     */
    public function retryDatabaseWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dbDescription) {
            @$body['DbDescription'] = $request->dbDescription;
        }

        if (null !== $request->dbName) {
            @$body['DbName'] = $request->dbName;
        }

        if (null !== $request->dbPassword) {
            @$body['DbPassword'] = $request->dbPassword;
        }

        if (null !== $request->dbType) {
            @$body['DbType'] = $request->dbType;
        }

        if (null !== $request->dbUserName) {
            @$body['DbUserName'] = $request->dbUserName;
        }

        if (null !== $request->gatewayId) {
            @$body['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->host) {
            @$body['Host'] = $request->host;
        }

        if (null !== $request->port) {
            @$body['Port'] = $request->port;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'RetryDatabase',
            'version' => '2023-09-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RetryDatabaseResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Call this API operation to reconnect a database gateway to a database.
     *
     * @param request - RetryDatabaseRequest
     *
     * @returns RetryDatabaseResponse
     *
     * @param RetryDatabaseRequest $request
     *
     * @return RetryDatabaseResponse
     */
    public function retryDatabase($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->retryDatabaseWithOptions($request, $runtime);
    }

    /**
     * Stops a gateway.
     *
     * @param request - StopGatewayRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StopGatewayResponse
     *
     * @param StopGatewayRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return StopGatewayResponse
     */
    public function stopGatewayWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->gatewayId) {
            @$body['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->gatewayInstanceId) {
            @$body['GatewayInstanceId'] = $request->gatewayInstanceId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'StopGateway',
            'version' => '2023-09-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return StopGatewayResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Stops a gateway.
     *
     * @param request - StopGatewayRequest
     *
     * @returns StopGatewayResponse
     *
     * @param StopGatewayRequest $request
     *
     * @return StopGatewayResponse
     */
    public function stopGateway($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->stopGatewayWithOptions($request, $runtime);
    }
}
