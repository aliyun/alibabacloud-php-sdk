<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\OssSddp\V20240222;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\GetSddpVersionRequest;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\GetSddpVersionResponse;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpBatchCreateTasksRequest;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpBatchCreateTasksResponse;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpCheckServiceLinkedRoleRequest;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpCheckServiceLinkedRoleResponse;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpCreateServiceLinkedRoleRequest;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpCreateServiceLinkedRoleResponse;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpCreateTaskRequest;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpCreateTaskResponse;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpDeleteTaskRequest;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpDeleteTaskResponse;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpDetectOssObjectRequest;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpDetectOssObjectResponse;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpGetBucketInfoRequest;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpGetBucketInfoResponse;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpGetBucketStatisticsRequest;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpGetBucketStatisticsResponse;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpGetDataDashboardRequest;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpGetDataDashboardResponse;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpGetObjectRequest;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpGetObjectResponse;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpGetTaskRequest;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpGetTaskResponse;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpGetTemplateRequest;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpGetTemplateResponse;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpListBucketStatusRequest;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpListBucketStatusResponse;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpListDashboardBucketsRequest;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpListDashboardBucketsResponse;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpListFileCategoriesRequest;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpListFileCategoriesResponse;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpListObjectsRequest;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpListObjectsResponse;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpListRegionRequest;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpListRegionResponse;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpListTasksRequest;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpListTasksResponse;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpModifyTaskRequest;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpModifyTaskResponse;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpSyncAssetsRequest;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpSyncAssetsResponse;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpUpdateTaskStatusRequest;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpUpdateTaskStatusResponse;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpUpdateTemplateRuleStatusRequest;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpUpdateTemplateRuleStatusResponse;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\UpgradeSddpVersionRequest;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\UpgradeSddpVersionResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class OssSddp extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'OssSddp';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('osssddp', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * Queries the version information of Sensitive Data Discovery and Protection (SDDP).
     *
     * @param request - GetSddpVersionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetSddpVersionResponse
     *
     * @param GetSddpVersionRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return GetSddpVersionResponse
     */
    public function getSddpVersionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetSddpVersion',
            'version' => '2024-02-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetSddpVersionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the version information of Sensitive Data Discovery and Protection (SDDP).
     *
     * @param request - GetSddpVersionRequest
     *
     * @returns GetSddpVersionResponse
     *
     * @param GetSddpVersionRequest $request
     *
     * @return GetSddpVersionResponse
     */
    public function getSddpVersion($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getSddpVersionWithOptions($request, $runtime);
    }

    /**
     * Creates multiple OSS console recognition tasks.
     *
     * @param request - SddpBatchCreateTasksRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SddpBatchCreateTasksResponse
     *
     * @param SddpBatchCreateTasksRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return SddpBatchCreateTasksResponse
     */
    public function sddpBatchCreateTasksWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bucketList) {
            @$query['BucketList'] = $request->bucketList;
        }

        if (null !== $request->bucketRegionId) {
            @$query['BucketRegionId'] = $request->bucketRegionId;
        }

        if (null !== $request->concurrency) {
            @$query['Concurrency'] = $request->concurrency;
        }

        if (null !== $request->incrementScan) {
            @$query['IncrementScan'] = $request->incrementScan;
        }

        if (null !== $request->instantlyScan) {
            @$query['InstantlyScan'] = $request->instantlyScan;
        }

        if (null !== $request->lang) {
            @$query['Lang'] = $request->lang;
        }

        if (null !== $request->scanPeriodConfig) {
            @$query['ScanPeriodConfig'] = $request->scanPeriodConfig;
        }

        if (null !== $request->unStructIdentifyRange) {
            @$query['UnStructIdentifyRange'] = $request->unStructIdentifyRange;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SddpBatchCreateTasks',
            'version' => '2024-02-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SddpBatchCreateTasksResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates multiple OSS console recognition tasks.
     *
     * @param request - SddpBatchCreateTasksRequest
     *
     * @returns SddpBatchCreateTasksResponse
     *
     * @param SddpBatchCreateTasksRequest $request
     *
     * @return SddpBatchCreateTasksResponse
     */
    public function sddpBatchCreateTasks($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->sddpBatchCreateTasksWithOptions($request, $runtime);
    }

    /**
     * Checks whether a service-linked role for Sensitive Data Discovery and Protection has been created for the current account.
     *
     * @remarks
     * If the role does not exist, Exists returns false. Call SddpCreateServiceLinkedRole to create the role.
     *
     * @param request - SddpCheckServiceLinkedRoleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SddpCheckServiceLinkedRoleResponse
     *
     * @param SddpCheckServiceLinkedRoleRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return SddpCheckServiceLinkedRoleResponse
     */
    public function sddpCheckServiceLinkedRoleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->lang) {
            @$query['Lang'] = $request->lang;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SddpCheckServiceLinkedRole',
            'version' => '2024-02-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SddpCheckServiceLinkedRoleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Checks whether a service-linked role for Sensitive Data Discovery and Protection has been created for the current account.
     *
     * @remarks
     * If the role does not exist, Exists returns false. Call SddpCreateServiceLinkedRole to create the role.
     *
     * @param request - SddpCheckServiceLinkedRoleRequest
     *
     * @returns SddpCheckServiceLinkedRoleResponse
     *
     * @param SddpCheckServiceLinkedRoleRequest $request
     *
     * @return SddpCheckServiceLinkedRoleResponse
     */
    public function sddpCheckServiceLinkedRole($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->sddpCheckServiceLinkedRoleWithOptions($request, $runtime);
    }

    /**
     * Creates a service-linked role for Sensitive Data Discovery and Protection for the current account to allow the service to access authorized OSS resources.
     *
     * @remarks
     * The caller must have the permissions to create the service-linked role. You can call SddpCheckServiceLinkedRole to check whether the role already exists.
     *
     * @param request - SddpCreateServiceLinkedRoleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SddpCreateServiceLinkedRoleResponse
     *
     * @param SddpCreateServiceLinkedRoleRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return SddpCreateServiceLinkedRoleResponse
     */
    public function sddpCreateServiceLinkedRoleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->lang) {
            @$query['Lang'] = $request->lang;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SddpCreateServiceLinkedRole',
            'version' => '2024-02-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SddpCreateServiceLinkedRoleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a service-linked role for Sensitive Data Discovery and Protection for the current account to allow the service to access authorized OSS resources.
     *
     * @remarks
     * The caller must have the permissions to create the service-linked role. You can call SddpCheckServiceLinkedRole to check whether the role already exists.
     *
     * @param request - SddpCreateServiceLinkedRoleRequest
     *
     * @returns SddpCreateServiceLinkedRoleResponse
     *
     * @param SddpCreateServiceLinkedRoleRequest $request
     *
     * @return SddpCreateServiceLinkedRoleResponse
     */
    public function sddpCreateServiceLinkedRole($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->sddpCreateServiceLinkedRoleWithOptions($request, $runtime);
    }

    /**
     * Creates a periodic sensitive data detection task for a specified OSS bucket and returns the task ID.
     *
     * @remarks
     * The scan configuration applies to the bucket specified in the request. If the bucket already has a task of this type, the operation returns the existing task ID. You can call SddpGetTask to query the task or call SddpModifyTask to modify the scan scope and scheduling configuration.
     *
     * @param request - SddpCreateTaskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SddpCreateTaskResponse
     *
     * @param SddpCreateTaskRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return SddpCreateTaskResponse
     */
    public function sddpCreateTaskWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bucketName) {
            @$query['BucketName'] = $request->bucketName;
        }

        if (null !== $request->bucketRegionId) {
            @$query['BucketRegionId'] = $request->bucketRegionId;
        }

        if (null !== $request->concurrency) {
            @$query['Concurrency'] = $request->concurrency;
        }

        if (null !== $request->incrementScan) {
            @$query['IncrementScan'] = $request->incrementScan;
        }

        if (null !== $request->instantlyScan) {
            @$query['InstantlyScan'] = $request->instantlyScan;
        }

        if (null !== $request->lang) {
            @$query['Lang'] = $request->lang;
        }

        if (null !== $request->scanPeriodConfig) {
            @$query['ScanPeriodConfig'] = $request->scanPeriodConfig;
        }

        if (null !== $request->unStructIdentifyRange) {
            @$query['UnStructIdentifyRange'] = $request->unStructIdentifyRange;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SddpCreateTask',
            'version' => '2024-02-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SddpCreateTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a periodic sensitive data detection task for a specified OSS bucket and returns the task ID.
     *
     * @remarks
     * The scan configuration applies to the bucket specified in the request. If the bucket already has a task of this type, the operation returns the existing task ID. You can call SddpGetTask to query the task or call SddpModifyTask to modify the scan scope and scheduling configuration.
     *
     * @param request - SddpCreateTaskRequest
     *
     * @returns SddpCreateTaskResponse
     *
     * @param SddpCreateTaskRequest $request
     *
     * @return SddpCreateTaskResponse
     */
    public function sddpCreateTask($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->sddpCreateTaskWithOptions($request, $runtime);
    }

    /**
     * Deletes the periodic recognition task for a specified OSS bucket and revokes the data security authorization for the bucket.
     *
     * @remarks
     * Deleting a task also clears associated subtasks and execution records. If the bucket does not have a corresponding task, the API operation still returns a success response. To temporarily suspend scheduling, use SddpUpdateTaskStatus.
     *
     * @param request - SddpDeleteTaskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SddpDeleteTaskResponse
     *
     * @param SddpDeleteTaskRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return SddpDeleteTaskResponse
     */
    public function sddpDeleteTaskWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bucketName) {
            @$query['BucketName'] = $request->bucketName;
        }

        if (null !== $request->bucketRegionId) {
            @$query['BucketRegionId'] = $request->bucketRegionId;
        }

        if (null !== $request->id) {
            @$query['Id'] = $request->id;
        }

        if (null !== $request->lang) {
            @$query['Lang'] = $request->lang;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SddpDeleteTask',
            'version' => '2024-02-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SddpDeleteTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes the periodic recognition task for a specified OSS bucket and revokes the data security authorization for the bucket.
     *
     * @remarks
     * Deleting a task also clears associated subtasks and execution records. If the bucket does not have a corresponding task, the API operation still returns a success response. To temporarily suspend scheduling, use SddpUpdateTaskStatus.
     *
     * @param request - SddpDeleteTaskRequest
     *
     * @returns SddpDeleteTaskResponse
     *
     * @param SddpDeleteTaskRequest $request
     *
     * @return SddpDeleteTaskResponse
     */
    public function sddpDeleteTask($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->sddpDeleteTaskWithOptions($request, $runtime);
    }

    /**
     * Initiates an asynchronous commit for sensitive data recognition on a specified OSS object, or queries the recognition results of a previous commit by result ID.
     *
     * @remarks
     * When submitting a task, specify BucketRegionId, BucketName, and ObjectKey, and omit ResultId. Save the returned ResultId and call this operation to query the results by using the same account, region, bucket, and object name. You can continue to query the results when State is PROCESSING, read Result when State is SUCCESS, and read ErrorMessage when State is FAILED. Result status records are retained for 24 hours.
     *
     * @param request - SddpDetectOssObjectRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SddpDetectOssObjectResponse
     *
     * @param SddpDetectOssObjectRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return SddpDetectOssObjectResponse
     */
    public function sddpDetectOssObjectWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bucketName) {
            @$query['BucketName'] = $request->bucketName;
        }

        if (null !== $request->bucketRegionId) {
            @$query['BucketRegionId'] = $request->bucketRegionId;
        }

        if (null !== $request->lang) {
            @$query['Lang'] = $request->lang;
        }

        if (null !== $request->objectKey) {
            @$query['ObjectKey'] = $request->objectKey;
        }

        if (null !== $request->resultId) {
            @$query['ResultId'] = $request->resultId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SddpDetectOssObject',
            'version' => '2024-02-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SddpDetectOssObjectResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Initiates an asynchronous commit for sensitive data recognition on a specified OSS object, or queries the recognition results of a previous commit by result ID.
     *
     * @remarks
     * When submitting a task, specify BucketRegionId, BucketName, and ObjectKey, and omit ResultId. Save the returned ResultId and call this operation to query the results by using the same account, region, bucket, and object name. You can continue to query the results when State is PROCESSING, read Result when State is SUCCESS, and read ErrorMessage when State is FAILED. Result status records are retained for 24 hours.
     *
     * @param request - SddpDetectOssObjectRequest
     *
     * @returns SddpDetectOssObjectResponse
     *
     * @param SddpDetectOssObjectRequest $request
     *
     * @return SddpDetectOssObjectResponse
     */
    public function sddpDetectOssObject($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->sddpDetectOssObjectWithOptions($request, $runtime);
    }

    /**
     * Queries the name and actual region of a specified OSS bucket in the current account.
     *
     * @remarks
     * This operation queries bucket metadata from OSS by using a service-linked role. Use the returned RegionId to call subsequent recognition tasks or dashboard operations.
     *
     * @param request - SddpGetBucketInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SddpGetBucketInfoResponse
     *
     * @param SddpGetBucketInfoRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return SddpGetBucketInfoResponse
     */
    public function sddpGetBucketInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bucketName) {
            @$query['BucketName'] = $request->bucketName;
        }

        if (null !== $request->bucketRegionId) {
            @$query['BucketRegionId'] = $request->bucketRegionId;
        }

        if (null !== $request->lang) {
            @$query['Lang'] = $request->lang;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SddpGetBucketInfo',
            'version' => '2024-02-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SddpGetBucketInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the name and actual region of a specified OSS bucket in the current account.
     *
     * @remarks
     * This operation queries bucket metadata from OSS by using a service-linked role. Use the returned RegionId to call subsequent recognition tasks or dashboard operations.
     *
     * @param request - SddpGetBucketInfoRequest
     *
     * @returns SddpGetBucketInfoResponse
     *
     * @param SddpGetBucketInfoRequest $request
     *
     * @return SddpGetBucketInfoResponse
     */
    public function sddpGetBucketInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->sddpGetBucketInfoWithOptions($request, $runtime);
    }

    /**
     * Queries the recognition summary of a specified OSS bucket, including the number of objects, sensitive data, rule hits, model tags, and scan usage.
     *
     * @remarks
     * Calculated based on the OSS recognition results in the specified region, where each object is subject to its latest recognition result. Usage is calculated in UTC+8, comparing the cumulative usage of the current month with that of the previous full calendar month. The unit of textDetectSize is bytes, and the units of aiTextUsed and aiImageUsed are the number of calls. If available is false, the usage data is temporarily unavailable.
     *
     * @param request - SddpGetBucketStatisticsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SddpGetBucketStatisticsResponse
     *
     * @param SddpGetBucketStatisticsRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return SddpGetBucketStatisticsResponse
     */
    public function sddpGetBucketStatisticsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->asyncQuery) {
            @$query['AsyncQuery'] = $request->asyncQuery;
        }

        if (null !== $request->bucketName) {
            @$query['BucketName'] = $request->bucketName;
        }

        if (null !== $request->bucketRegionId) {
            @$query['BucketRegionId'] = $request->bucketRegionId;
        }

        if (null !== $request->lang) {
            @$query['Lang'] = $request->lang;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SddpGetBucketStatistics',
            'version' => '2024-02-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SddpGetBucketStatisticsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the recognition summary of a specified OSS bucket, including the number of objects, sensitive data, rule hits, model tags, and scan usage.
     *
     * @remarks
     * Calculated based on the OSS recognition results in the specified region, where each object is subject to its latest recognition result. Usage is calculated in UTC+8, comparing the cumulative usage of the current month with that of the previous full calendar month. The unit of textDetectSize is bytes, and the units of aiTextUsed and aiImageUsed are the number of calls. If available is false, the usage data is temporarily unavailable.
     *
     * @param request - SddpGetBucketStatisticsRequest
     *
     * @returns SddpGetBucketStatisticsResponse
     *
     * @param SddpGetBucketStatisticsRequest $request
     *
     * @return SddpGetBucketStatisticsResponse
     */
    public function sddpGetBucketStatistics($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->sddpGetBucketStatisticsWithOptions($request, $runtime);
    }

    /**
     * Queries the OSS recognition overview for a specified region of the current account, including asset counts, rule hits, file categorization, trends, and recognition usage.
     *
     * @remarks
     * Calculates data based on OSS recognition results in the specified region. Each object is evaluated based on its latest recognition result. The aggregation scope is the specified region. Usage is calculated in UTC+8, comparing the cumulative usage of the current month with that of the previous full calendar month. The unit of textDetectSize is bytes. The units of aiTextUsed and aiImageUsed are API calls. If available is false, usage data is temporarily unavailable.
     *
     * @param request - SddpGetDataDashboardRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SddpGetDataDashboardResponse
     *
     * @param SddpGetDataDashboardRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return SddpGetDataDashboardResponse
     */
    public function sddpGetDataDashboardWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->asyncQuery) {
            @$query['AsyncQuery'] = $request->asyncQuery;
        }

        if (null !== $request->bucketName) {
            @$query['BucketName'] = $request->bucketName;
        }

        if (null !== $request->bucketRegionId) {
            @$query['BucketRegionId'] = $request->bucketRegionId;
        }

        if (null !== $request->lang) {
            @$query['Lang'] = $request->lang;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SddpGetDataDashboard',
            'version' => '2024-02-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SddpGetDataDashboardResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the OSS recognition overview for a specified region of the current account, including asset counts, rule hits, file categorization, trends, and recognition usage.
     *
     * @remarks
     * Calculates data based on OSS recognition results in the specified region. Each object is evaluated based on its latest recognition result. The aggregation scope is the specified region. Usage is calculated in UTC+8, comparing the cumulative usage of the current month with that of the previous full calendar month. The unit of textDetectSize is bytes. The units of aiTextUsed and aiImageUsed are API calls. If available is false, usage data is temporarily unavailable.
     *
     * @param request - SddpGetDataDashboardRequest
     *
     * @returns SddpGetDataDashboardResponse
     *
     * @param SddpGetDataDashboardRequest $request
     *
     * @return SddpGetDataDashboardResponse
     */
    public function sddpGetDataDashboard($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->sddpGetDataDashboardWithOptions($request, $runtime);
    }

    /**
     * Queries the details of rule hits in the latest recognition result of a specified OSS object.
     *
     * @remarks
     * You can obtain the object name by calling SddpListObjects. This operation reads existing results. To submit a new single-file recognition task, call SddpDetectOssObject.
     *
     * @param request - SddpGetObjectRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SddpGetObjectResponse
     *
     * @param SddpGetObjectRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return SddpGetObjectResponse
     */
    public function sddpGetObjectWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bucketName) {
            @$query['BucketName'] = $request->bucketName;
        }

        if (null !== $request->bucketRegionId) {
            @$query['BucketRegionId'] = $request->bucketRegionId;
        }

        if (null !== $request->lang) {
            @$query['Lang'] = $request->lang;
        }

        if (null !== $request->objectName) {
            @$query['ObjectName'] = $request->objectName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SddpGetObject',
            'version' => '2024-02-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SddpGetObjectResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of rule hits in the latest recognition result of a specified OSS object.
     *
     * @remarks
     * You can obtain the object name by calling SddpListObjects. This operation reads existing results. To submit a new single-file recognition task, call SddpDetectOssObject.
     *
     * @param request - SddpGetObjectRequest
     *
     * @returns SddpGetObjectResponse
     *
     * @param SddpGetObjectRequest $request
     *
     * @return SddpGetObjectResponse
     */
    public function sddpGetObject($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->sddpGetObjectWithOptions($request, $runtime);
    }

    /**
     * Queries the configuration and last run time of a recognition task for a specified OSS bucket.
     *
     * @remarks
     * Locates a recognition task by region and bucket. If no corresponding task is created, the task details are empty. If an ID is provided, it must match the task of the specified bucket.
     *
     * @param request - SddpGetTaskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SddpGetTaskResponse
     *
     * @param SddpGetTaskRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return SddpGetTaskResponse
     */
    public function sddpGetTaskWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bucketName) {
            @$query['BucketName'] = $request->bucketName;
        }

        if (null !== $request->bucketRegionId) {
            @$query['BucketRegionId'] = $request->bucketRegionId;
        }

        if (null !== $request->id) {
            @$query['Id'] = $request->id;
        }

        if (null !== $request->lang) {
            @$query['Lang'] = $request->lang;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SddpGetTask',
            'version' => '2024-02-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SddpGetTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the configuration and last run time of a recognition task for a specified OSS bucket.
     *
     * @remarks
     * Locates a recognition task by region and bucket. If no corresponding task is created, the task details are empty. If an ID is provided, it must match the task of the specified bucket.
     *
     * @param request - SddpGetTaskRequest
     *
     * @returns SddpGetTaskResponse
     *
     * @param SddpGetTaskRequest $request
     *
     * @return SddpGetTaskResponse
     */
    public function sddpGetTask($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->sddpGetTaskWithOptions($request, $runtime);
    }

    /**
     * Queries the categories, recognition models, and model switches of the built-in new national standard recognition template for OSS for the current account.
     *
     * @remarks
     * Returns the categories and recognition models in the fixed OSS template. You can call SddpUpdateTemplateRuleStatus by using a model ID to modify the model switch or the AI recognition switch.
     *
     * @param request - SddpGetTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SddpGetTemplateResponse
     *
     * @param SddpGetTemplateRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return SddpGetTemplateResponse
     */
    public function sddpGetTemplateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->lang) {
            @$query['Lang'] = $request->lang;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SddpGetTemplate',
            'version' => '2024-02-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SddpGetTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the categories, recognition models, and model switches of the built-in new national standard recognition template for OSS for the current account.
     *
     * @remarks
     * Returns the categories and recognition models in the fixed OSS template. You can call SddpUpdateTemplateRuleStatus by using a model ID to modify the model switch or the AI recognition switch.
     *
     * @param request - SddpGetTemplateRequest
     *
     * @returns SddpGetTemplateResponse
     *
     * @param SddpGetTemplateRequest $request
     *
     * @return SddpGetTemplateResponse
     */
    public function sddpGetTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->sddpGetTemplateWithOptions($request, $runtime);
    }

    /**
     * Performs a paging query of OSS buckets that have been synchronized in a specified region and filters the results by name and Data Security Center authorization status.
     *
     * @remarks
     * The authorization status is based on whether an OSS identification task exists for the bucket. Paused tasks still retain authorization. For newly created buckets, you can call SddpSyncAssets to trigger asset synchronization and then query the synchronized records.
     *
     * @param request - SddpListBucketStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SddpListBucketStatusResponse
     *
     * @param SddpListBucketStatusRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return SddpListBucketStatusResponse
     */
    public function sddpListBucketStatusWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->authStatus) {
            @$query['AuthStatus'] = $request->authStatus;
        }

        if (null !== $request->bucketName) {
            @$query['BucketName'] = $request->bucketName;
        }

        if (null !== $request->bucketRegionId) {
            @$query['BucketRegionId'] = $request->bucketRegionId;
        }

        if (null !== $request->currentPage) {
            @$query['CurrentPage'] = $request->currentPage;
        }

        if (null !== $request->lang) {
            @$query['Lang'] = $request->lang;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SddpListBucketStatus',
            'version' => '2024-02-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SddpListBucketStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paging query of OSS buckets that have been synchronized in a specified region and filters the results by name and Data Security Center authorization status.
     *
     * @remarks
     * The authorization status is based on whether an OSS identification task exists for the bucket. Paused tasks still retain authorization. For newly created buckets, you can call SddpSyncAssets to trigger asset synchronization and then query the synchronized records.
     *
     * @param request - SddpListBucketStatusRequest
     *
     * @returns SddpListBucketStatusResponse
     *
     * @param SddpListBucketStatusRequest $request
     *
     * @return SddpListBucketStatusResponse
     */
    public function sddpListBucketStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->sddpListBucketStatusWithOptions($request, $runtime);
    }

    /**
     * Performs a paging query to retrieve OSS buckets that have recognition results in a specified region, including the number of objects, the highest risk level, and the latest scan time.
     *
     * @remarks
     * Calculates based on the OSS recognition results in the specified region. Each object is subject to its latest recognition result. Filters are applied after aggregation by bucket. The pagination offset, which is calculated by subtracting 1 from CurrentPage and then multiplying by PageSize, must not exceed 1,000,000.
     *
     * @param request - SddpListDashboardBucketsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SddpListDashboardBucketsResponse
     *
     * @param SddpListDashboardBucketsRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return SddpListDashboardBucketsResponse
     */
    public function sddpListDashboardBucketsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->asyncQuery) {
            @$query['AsyncQuery'] = $request->asyncQuery;
        }

        if (null !== $request->bucketName) {
            @$query['BucketName'] = $request->bucketName;
        }

        if (null !== $request->bucketRegionId) {
            @$query['BucketRegionId'] = $request->bucketRegionId;
        }

        if (null !== $request->currentPage) {
            @$query['CurrentPage'] = $request->currentPage;
        }

        if (null !== $request->lang) {
            @$query['Lang'] = $request->lang;
        }

        if (null !== $request->orderBy) {
            @$query['OrderBy'] = $request->orderBy;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->riskLevels) {
            @$query['RiskLevels'] = $request->riskLevels;
        }

        if (null !== $request->searchKey) {
            @$query['SearchKey'] = $request->searchKey;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SddpListDashboardBuckets',
            'version' => '2024-02-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SddpListDashboardBucketsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paging query to retrieve OSS buckets that have recognition results in a specified region, including the number of objects, the highest risk level, and the latest scan time.
     *
     * @remarks
     * Calculates based on the OSS recognition results in the specified region. Each object is subject to its latest recognition result. Filters are applied after aggregation by bucket. The pagination offset, which is calculated by subtracting 1 from CurrentPage and then multiplying by PageSize, must not exceed 1,000,000.
     *
     * @param request - SddpListDashboardBucketsRequest
     *
     * @returns SddpListDashboardBucketsResponse
     *
     * @param SddpListDashboardBucketsRequest $request
     *
     * @return SddpListDashboardBucketsResponse
     */
    public function sddpListDashboardBuckets($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->sddpListDashboardBucketsWithOptions($request, $runtime);
    }

    /**
     * Queries the file category codes and names that can be used to filter OSS object recognition results.
     *
     * @remarks
     * Use the returned Code as the FileCategoryCode for SddpListObjects to filter objects by file category.
     *
     * @param request - SddpListFileCategoriesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SddpListFileCategoriesResponse
     *
     * @param SddpListFileCategoriesRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return SddpListFileCategoriesResponse
     */
    public function sddpListFileCategoriesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bucketName) {
            @$query['BucketName'] = $request->bucketName;
        }

        if (null !== $request->bucketRegionId) {
            @$query['BucketRegionId'] = $request->bucketRegionId;
        }

        if (null !== $request->lang) {
            @$query['Lang'] = $request->lang;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SddpListFileCategories',
            'version' => '2024-02-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SddpListFileCategoriesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the file category codes and names that can be used to filter OSS object recognition results.
     *
     * @remarks
     * Use the returned Code as the FileCategoryCode for SddpListObjects to filter objects by file category.
     *
     * @param request - SddpListFileCategoriesRequest
     *
     * @returns SddpListFileCategoriesResponse
     *
     * @param SddpListFileCategoriesRequest $request
     *
     * @return SddpListFileCategoriesResponse
     */
    public function sddpListFileCategories($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->sddpListFileCategoriesWithOptions($request, $runtime);
    }

    /**
     * Performs a paged query on the object recognition results of a specified Object Storage Service (OSS) bucket. Supports paging. You can filter the results by object name, risk level, rule, or file categorization.
     *
     * @remarks
     * The results are calculated based on the OSS recognition results in the specified region. For each object, the latest recognition result prevails. If no sort field is specified, the results are sorted in descending order by scan time. Objects with the same scan time are sorted in ascending order by object name. If Truncated is true, you can add 1 to CurrentPage to query the next page. The pagination offset, which is calculated by subtracting 1 from CurrentPage and then multiplying the result by PageSize, must not exceed 1,000,000.
     *
     * @param request - SddpListObjectsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SddpListObjectsResponse
     *
     * @param SddpListObjectsRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return SddpListObjectsResponse
     */
    public function sddpListObjectsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bucketName) {
            @$query['BucketName'] = $request->bucketName;
        }

        if (null !== $request->bucketRegionId) {
            @$query['BucketRegionId'] = $request->bucketRegionId;
        }

        if (null !== $request->currentPage) {
            @$query['CurrentPage'] = $request->currentPage;
        }

        if (null !== $request->fileCategoryCode) {
            @$query['FileCategoryCode'] = $request->fileCategoryCode;
        }

        if (null !== $request->lang) {
            @$query['Lang'] = $request->lang;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->orderBy) {
            @$query['OrderBy'] = $request->orderBy;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->riskLevels) {
            @$query['RiskLevels'] = $request->riskLevels;
        }

        if (null !== $request->ruleIds) {
            @$query['RuleIds'] = $request->ruleIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SddpListObjects',
            'version' => '2024-02-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SddpListObjectsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paged query on the object recognition results of a specified Object Storage Service (OSS) bucket. Supports paging. You can filter the results by object name, risk level, rule, or file categorization.
     *
     * @remarks
     * The results are calculated based on the OSS recognition results in the specified region. For each object, the latest recognition result prevails. If no sort field is specified, the results are sorted in descending order by scan time. Objects with the same scan time are sorted in ascending order by object name. If Truncated is true, you can add 1 to CurrentPage to query the next page. The pagination offset, which is calculated by subtracting 1 from CurrentPage and then multiplying the result by PageSize, must not exceed 1,000,000.
     *
     * @param request - SddpListObjectsRequest
     *
     * @returns SddpListObjectsResponse
     *
     * @param SddpListObjectsRequest $request
     *
     * @return SddpListObjectsResponse
     */
    public function sddpListObjects($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->sddpListObjectsWithOptions($request, $runtime);
    }

    /**
     * Queries the regions where OSS assets of the current account are synchronized, and the number of buckets in each region.
     *
     * @remarks
     * Results are sorted in descending order by bucket count. If the bucket count is the same, results are sorted in ascending order by region ID. Regions without synchronized asset records are not included in the results.
     *
     * @param request - SddpListRegionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SddpListRegionResponse
     *
     * @param SddpListRegionRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return SddpListRegionResponse
     */
    public function sddpListRegionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->lang) {
            @$query['Lang'] = $request->lang;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SddpListRegion',
            'version' => '2024-02-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SddpListRegionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the regions where OSS assets of the current account are synchronized, and the number of buckets in each region.
     *
     * @remarks
     * Results are sorted in descending order by bucket count. If the bucket count is the same, results are sorted in ascending order by region ID. Regions without synchronized asset records are not included in the results.
     *
     * @param request - SddpListRegionRequest
     *
     * @returns SddpListRegionResponse
     *
     * @param SddpListRegionRequest $request
     *
     * @return SddpListRegionResponse
     */
    public function sddpListRegion($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->sddpListRegionWithOptions($request, $runtime);
    }

    /**
     * Queries OSS epoch identification nodes in a specified region by paging. You can filter the results by node name.
     *
     * @param request - SddpListTasksRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SddpListTasksResponse
     *
     * @param SddpListTasksRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return SddpListTasksResponse
     */
    public function sddpListTasksWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bucketRegionId) {
            @$query['BucketRegionId'] = $request->bucketRegionId;
        }

        if (null !== $request->currentPage) {
            @$query['CurrentPage'] = $request->currentPage;
        }

        if (null !== $request->lang) {
            @$query['Lang'] = $request->lang;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SddpListTasks',
            'version' => '2024-02-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SddpListTasksResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries OSS epoch identification nodes in a specified region by paging. You can filter the results by node name.
     *
     * @param request - SddpListTasksRequest
     *
     * @returns SddpListTasksResponse
     *
     * @param SddpListTasksRequest $request
     *
     * @return SddpListTasksResponse
     */
    public function sddpListTasks($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->sddpListTasksWithOptions($request, $runtime);
    }

    /**
     * Modifies the periodic identification task for a specified OSS bucket, including the scheduling cycle, scan scope, and scan concurrency.
     *
     * @remarks
     * The bucket must have an existing identification task. The request must include the complete periodic configuration and scan scope. To pause or resume the task, call SddpUpdateTaskStatus.
     *
     * @param request - SddpModifyTaskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SddpModifyTaskResponse
     *
     * @param SddpModifyTaskRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return SddpModifyTaskResponse
     */
    public function sddpModifyTaskWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bucketName) {
            @$query['BucketName'] = $request->bucketName;
        }

        if (null !== $request->bucketRegionId) {
            @$query['BucketRegionId'] = $request->bucketRegionId;
        }

        if (null !== $request->concurrency) {
            @$query['Concurrency'] = $request->concurrency;
        }

        if (null !== $request->id) {
            @$query['Id'] = $request->id;
        }

        if (null !== $request->incrementScan) {
            @$query['IncrementScan'] = $request->incrementScan;
        }

        if (null !== $request->instantlyScan) {
            @$query['InstantlyScan'] = $request->instantlyScan;
        }

        if (null !== $request->lang) {
            @$query['Lang'] = $request->lang;
        }

        if (null !== $request->scanPeriodConfig) {
            @$query['ScanPeriodConfig'] = $request->scanPeriodConfig;
        }

        if (null !== $request->unStructIdentifyRange) {
            @$query['UnStructIdentifyRange'] = $request->unStructIdentifyRange;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SddpModifyTask',
            'version' => '2024-02-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SddpModifyTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the periodic identification task for a specified OSS bucket, including the scheduling cycle, scan scope, and scan concurrency.
     *
     * @remarks
     * The bucket must have an existing identification task. The request must include the complete periodic configuration and scan scope. To pause or resume the task, call SddpUpdateTaskStatus.
     *
     * @param request - SddpModifyTaskRequest
     *
     * @returns SddpModifyTaskResponse
     *
     * @param SddpModifyTaskRequest $request
     *
     * @return SddpModifyTaskResponse
     */
    public function sddpModifyTask($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->sddpModifyTaskWithOptions($request, $runtime);
    }

    /**
     * Triggers asynchronous OSS bucket asset synchronization for the current account. You can query the synchronized asset records after the request is accepted.
     *
     * @remarks
     * Accepted indicates that the synchronization request is accepted. You can call SddpListRegion to view the regions of existing assets, and then call SddpListBucketStatus to query the buckets in each region.
     *
     * @param request - SddpSyncAssetsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SddpSyncAssetsResponse
     *
     * @param SddpSyncAssetsRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return SddpSyncAssetsResponse
     */
    public function sddpSyncAssetsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->lang) {
            @$query['Lang'] = $request->lang;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SddpSyncAssets',
            'version' => '2024-02-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SddpSyncAssetsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Triggers asynchronous OSS bucket asset synchronization for the current account. You can query the synchronized asset records after the request is accepted.
     *
     * @remarks
     * Accepted indicates that the synchronization request is accepted. You can call SddpListRegion to view the regions of existing assets, and then call SddpListBucketStatus to query the buckets in each region.
     *
     * @param request - SddpSyncAssetsRequest
     *
     * @returns SddpSyncAssetsResponse
     *
     * @param SddpSyncAssetsRequest $request
     *
     * @return SddpSyncAssetsResponse
     */
    public function sddpSyncAssets($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->sddpSyncAssetsWithOptions($request, $runtime);
    }

    /**
     * Pauses or resumes the periodic recognition task for a specified OSS bucket.
     *
     * @remarks
     * Pausing prevents subsequent periodic runs and stops subtasks that are still being created or running. After resumption, subsequent tasks continue to be scheduled based on the original cycle.
     *
     * @param request - SddpUpdateTaskStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SddpUpdateTaskStatusResponse
     *
     * @param SddpUpdateTaskStatusRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return SddpUpdateTaskStatusResponse
     */
    public function sddpUpdateTaskStatusWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bucketName) {
            @$query['BucketName'] = $request->bucketName;
        }

        if (null !== $request->bucketRegionId) {
            @$query['BucketRegionId'] = $request->bucketRegionId;
        }

        if (null !== $request->id) {
            @$query['Id'] = $request->id;
        }

        if (null !== $request->lang) {
            @$query['Lang'] = $request->lang;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SddpUpdateTaskStatus',
            'version' => '2024-02-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SddpUpdateTaskStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Pauses or resumes the periodic recognition task for a specified OSS bucket.
     *
     * @remarks
     * Pausing prevents subsequent periodic runs and stops subtasks that are still being created or running. After resumption, subsequent tasks continue to be scheduled based on the original cycle.
     *
     * @param request - SddpUpdateTaskStatusRequest
     *
     * @returns SddpUpdateTaskStatusResponse
     *
     * @param SddpUpdateTaskStatusRequest $request
     *
     * @return SddpUpdateTaskStatusResponse
     */
    public function sddpUpdateTaskStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->sddpUpdateTaskStatusWithOptions($request, $runtime);
    }

    /**
     * Modifies the model switch or AI recognition switch for a specified recognition model in the built-in new national standard template for OSS for the current account.
     *
     * @remarks
     * Call SddpGetTemplate to obtain the model ID whose CategoryType is 1. You must specify at least one of Status and LlmStatus. If you specify only one of them, the other switch retains its existing setting.
     *
     * @param request - SddpUpdateTemplateRuleStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SddpUpdateTemplateRuleStatusResponse
     *
     * @param SddpUpdateTemplateRuleStatusRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return SddpUpdateTemplateRuleStatusResponse
     */
    public function sddpUpdateTemplateRuleStatusWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->id) {
            @$query['Id'] = $request->id;
        }

        if (null !== $request->lang) {
            @$query['Lang'] = $request->lang;
        }

        if (null !== $request->llmStatus) {
            @$query['LlmStatus'] = $request->llmStatus;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SddpUpdateTemplateRuleStatus',
            'version' => '2024-02-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SddpUpdateTemplateRuleStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the model switch or AI recognition switch for a specified recognition model in the built-in new national standard template for OSS for the current account.
     *
     * @remarks
     * Call SddpGetTemplate to obtain the model ID whose CategoryType is 1. You must specify at least one of Status and LlmStatus. If you specify only one of them, the other switch retains its existing setting.
     *
     * @param request - SddpUpdateTemplateRuleStatusRequest
     *
     * @returns SddpUpdateTemplateRuleStatusResponse
     *
     * @param SddpUpdateTemplateRuleStatusRequest $request
     *
     * @return SddpUpdateTemplateRuleStatusResponse
     */
    public function sddpUpdateTemplateRuleStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->sddpUpdateTemplateRuleStatusWithOptions($request, $runtime);
    }

    /**
     * Upgrades the Sensitive Data Protection version.
     *
     * @param request - UpgradeSddpVersionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpgradeSddpVersionResponse
     *
     * @param UpgradeSddpVersionRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return UpgradeSddpVersionResponse
     */
    public function upgradeSddpVersionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->ossVersion) {
            @$query['OssVersion'] = $request->ossVersion;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpgradeSddpVersion',
            'version' => '2024-02-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpgradeSddpVersionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Upgrades the Sensitive Data Protection version.
     *
     * @param request - UpgradeSddpVersionRequest
     *
     * @returns UpgradeSddpVersionResponse
     *
     * @param UpgradeSddpVersionRequest $request
     *
     * @return UpgradeSddpVersionResponse
     */
    public function upgradeSddpVersion($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->upgradeSddpVersionWithOptions($request, $runtime);
    }
}
