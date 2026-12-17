<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Aiad\V20261022;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\Aiad\V20261022\Models\BatchGetMediaInfosRequest;
use AlibabaCloud\SDK\Aiad\V20261022\Models\BatchGetMediaInfosResponse;
use AlibabaCloud\SDK\Aiad\V20261022\Models\BatchGetMediaInfosShrinkRequest;
use AlibabaCloud\SDK\Aiad\V20261022\Models\ConfirmUploadRequest;
use AlibabaCloud\SDK\Aiad\V20261022\Models\ConfirmUploadResponse;
use AlibabaCloud\SDK\Aiad\V20261022\Models\CreateOssUploadRequest;
use AlibabaCloud\SDK\Aiad\V20261022\Models\CreateOssUploadResponse;
use AlibabaCloud\SDK\Aiad\V20261022\Models\GetAiGenerationWithSuperResolutionJobRequest;
use AlibabaCloud\SDK\Aiad\V20261022\Models\GetAiGenerationWithSuperResolutionJobResponse;
use AlibabaCloud\SDK\Aiad\V20261022\Models\GetMediaInfoRequest;
use AlibabaCloud\SDK\Aiad\V20261022\Models\GetMediaInfoResponse;
use AlibabaCloud\SDK\Aiad\V20261022\Models\GetVideoAutoFlipJobRequest;
use AlibabaCloud\SDK\Aiad\V20261022\Models\GetVideoAutoFlipJobResponse;
use AlibabaCloud\SDK\Aiad\V20261022\Models\GetVideoSuperResolutionJobRequest;
use AlibabaCloud\SDK\Aiad\V20261022\Models\GetVideoSuperResolutionJobResponse;
use AlibabaCloud\SDK\Aiad\V20261022\Models\ListAiGenerationWithSuperResolutionJobRequest;
use AlibabaCloud\SDK\Aiad\V20261022\Models\ListAiGenerationWithSuperResolutionJobResponse;
use AlibabaCloud\SDK\Aiad\V20261022\Models\ListAiGenerationWithSuperResolutionJobShrinkRequest;
use AlibabaCloud\SDK\Aiad\V20261022\Models\ListVideoAutoFlipJobRequest;
use AlibabaCloud\SDK\Aiad\V20261022\Models\ListVideoAutoFlipJobResponse;
use AlibabaCloud\SDK\Aiad\V20261022\Models\ListVideoSuperResolutionJobRequest;
use AlibabaCloud\SDK\Aiad\V20261022\Models\ListVideoSuperResolutionJobResponse;
use AlibabaCloud\SDK\Aiad\V20261022\Models\SubmitAiGenerationWithSuperResolutionJobRequest;
use AlibabaCloud\SDK\Aiad\V20261022\Models\SubmitAiGenerationWithSuperResolutionJobResponse;
use AlibabaCloud\SDK\Aiad\V20261022\Models\SubmitAiGenerationWithSuperResolutionJobShrinkRequest;
use AlibabaCloud\SDK\Aiad\V20261022\Models\SubmitVideoAutoFlipJobRequest;
use AlibabaCloud\SDK\Aiad\V20261022\Models\SubmitVideoAutoFlipJobResponse;
use AlibabaCloud\SDK\Aiad\V20261022\Models\SubmitVideoSuperResolutionJobRequest;
use AlibabaCloud\SDK\Aiad\V20261022\Models\SubmitVideoSuperResolutionJobResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class Aiad extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'Aiad';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->_endpointMap = [
            'cn-shanghai' => 'aiadinner-pre.cn-shanghai.aliyuncs.com',
        ];
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('aiad', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * Queries the details of up to 100 media assets in a batch and lists the ignored items.
     *
     * @remarks
     * Queries up to 100 items at a time. If an empty array is passed, both MediaInfos and IgnoredList are empty. If some media assets are not found, deleted, inaccessible, or temporarily unavailable, their IDs may appear in IgnoredList, and the remaining visible results are returned as usual.
     * When the original asset is available and watermark processing information exists, the outer MediaId identifies the original asset, and Watermark.Status indicates whether the watermark is being processed, available, or failed. Read the file URL of the watermarked version only when the status is SUCCESS. File and cover URLs are temporary. Query them again after they expire.
     *
     * @param tmpReq - BatchGetMediaInfosRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns BatchGetMediaInfosResponse
     *
     * @param BatchGetMediaInfosRequest $tmpReq
     * @param RuntimeOptions            $runtime
     *
     * @return BatchGetMediaInfosResponse
     */
    public function batchGetMediaInfosWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new BatchGetMediaInfosShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->mediaIds) {
            $request->mediaIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->mediaIds, 'MediaIds', 'json');
        }

        $query = [];
        if (null !== $request->mediaIdsShrink) {
            @$query['MediaIds'] = $request->mediaIdsShrink;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'BatchGetMediaInfos',
            'version' => '2026-10-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return BatchGetMediaInfosResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of up to 100 media assets in a batch and lists the ignored items.
     *
     * @remarks
     * Queries up to 100 items at a time. If an empty array is passed, both MediaInfos and IgnoredList are empty. If some media assets are not found, deleted, inaccessible, or temporarily unavailable, their IDs may appear in IgnoredList, and the remaining visible results are returned as usual.
     * When the original asset is available and watermark processing information exists, the outer MediaId identifies the original asset, and Watermark.Status indicates whether the watermark is being processed, available, or failed. Read the file URL of the watermarked version only when the status is SUCCESS. File and cover URLs are temporary. Query them again after they expire.
     *
     * @param request - BatchGetMediaInfosRequest
     *
     * @returns BatchGetMediaInfosResponse
     *
     * @param BatchGetMediaInfosRequest $request
     *
     * @return BatchGetMediaInfosResponse
     */
    public function batchGetMediaInfos($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->batchGetMediaInfosWithOptions($request, $runtime);
    }

    /**
     * Confirms a directly uploaded file and registers the uploaded media asset.
     *
     * @remarks
     * After you upload a file to OSS, confirm the upload by using the `UploadRecordId`. The media asset is available for use once it is ready.
     *
     * @param request - ConfirmUploadRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ConfirmUploadResponse
     *
     * @param ConfirmUploadRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return ConfirmUploadResponse
     */
    public function confirmUploadWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->uploadRecordId) {
            @$query['UploadRecordId'] = $request->uploadRecordId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ConfirmUpload',
            'version' => '2026-10-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ConfirmUploadResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Confirms a directly uploaded file and registers the uploaded media asset.
     *
     * @remarks
     * After you upload a file to OSS, confirm the upload by using the `UploadRecordId`. The media asset is available for use once it is ready.
     *
     * @param request - ConfirmUploadRequest
     *
     * @returns ConfirmUploadResponse
     *
     * @param ConfirmUploadRequest $request
     *
     * @return ConfirmUploadResponse
     */
    public function confirmUpload($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->confirmUploadWithOptions($request, $runtime);
    }

    /**
     * Obtains temporary credentials for uploading files directly to OSS.
     *
     * @remarks
     * Use the temporary credentials provided by this operation to upload a file to OSS, and then call ConfirmUpload to confirm the upload.
     *
     * @param request - CreateOssUploadRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateOssUploadResponse
     *
     * @param CreateOssUploadRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return CreateOssUploadResponse
     */
    public function createOssUploadWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->fileExt) {
            @$query['FileExt'] = $request->fileExt;
        }

        if (null !== $request->fileName) {
            @$query['FileName'] = $request->fileName;
        }

        if (null !== $request->fileType) {
            @$query['FileType'] = $request->fileType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateOssUpload',
            'version' => '2026-10-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateOssUploadResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Obtains temporary credentials for uploading files directly to OSS.
     *
     * @remarks
     * Use the temporary credentials provided by this operation to upload a file to OSS, and then call ConfirmUpload to confirm the upload.
     *
     * @param request - CreateOssUploadRequest
     *
     * @returns CreateOssUploadResponse
     *
     * @param CreateOssUploadRequest $request
     *
     * @return CreateOssUploadResponse
     */
    public function createOssUpload($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createOssUploadWithOptions($request, $runtime);
    }

    /**
     * Queries the video generation parameters, super-resolution configurations, task status, and final video by task ID.
     *
     * @remarks
     * Queries a task submitted by calling SubmitAiGenerationWithSuperResolutionJob.
     *
     * @param request - GetAiGenerationWithSuperResolutionJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAiGenerationWithSuperResolutionJobResponse
     *
     * @param GetAiGenerationWithSuperResolutionJobRequest $request
     * @param RuntimeOptions                               $runtime
     *
     * @return GetAiGenerationWithSuperResolutionJobResponse
     */
    public function getAiGenerationWithSuperResolutionJobWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->jobId) {
            @$query['JobId'] = $request->jobId;
        }

        if (null !== $request->teamId) {
            @$query['TeamId'] = $request->teamId;
        }

        if (null !== $request->yikeLang) {
            @$query['YikeLang'] = $request->yikeLang;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAiGenerationWithSuperResolutionJob',
            'version' => '2026-10-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAiGenerationWithSuperResolutionJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the video generation parameters, super-resolution configurations, task status, and final video by task ID.
     *
     * @remarks
     * Queries a task submitted by calling SubmitAiGenerationWithSuperResolutionJob.
     *
     * @param request - GetAiGenerationWithSuperResolutionJobRequest
     *
     * @returns GetAiGenerationWithSuperResolutionJobResponse
     *
     * @param GetAiGenerationWithSuperResolutionJobRequest $request
     *
     * @return GetAiGenerationWithSuperResolutionJobResponse
     */
    public function getAiGenerationWithSuperResolutionJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAiGenerationWithSuperResolutionJobWithOptions($request, $runtime);
    }

    /**
     * Queries the details of a single media asset.
     *
     * @remarks
     * Queries a specified media asset. Returns `ResourceNotFound` if the media asset does not exist or you do not have permission to access it.
     *
     * @param request - GetMediaInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMediaInfoResponse
     *
     * @param GetMediaInfoRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return GetMediaInfoResponse
     */
    public function getMediaInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->mediaId) {
            @$query['MediaId'] = $request->mediaId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetMediaInfo',
            'version' => '2026-10-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetMediaInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a single media asset.
     *
     * @remarks
     * Queries a specified media asset. Returns `ResourceNotFound` if the media asset does not exist or you do not have permission to access it.
     *
     * @param request - GetMediaInfoRequest
     *
     * @returns GetMediaInfoResponse
     *
     * @param GetMediaInfoRequest $request
     *
     * @return GetMediaInfoResponse
     */
    public function getMediaInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getMediaInfoWithOptions($request, $runtime);
    }

    /**
     * Queries video orientation conversion tasks.
     *
     * @remarks
     * Queries the progress and output video of a video orientation conversion task by job ID.
     *
     * @param request - GetVideoAutoFlipJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetVideoAutoFlipJobResponse
     *
     * @param GetVideoAutoFlipJobRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return GetVideoAutoFlipJobResponse
     */
    public function getVideoAutoFlipJobWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->jobId) {
            @$query['JobId'] = $request->jobId;
        }

        if (null !== $request->yikeLang) {
            @$query['YikeLang'] = $request->yikeLang;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetVideoAutoFlipJob',
            'version' => '2026-10-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetVideoAutoFlipJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries video orientation conversion tasks.
     *
     * @remarks
     * Queries the progress and output video of a video orientation conversion task by job ID.
     *
     * @param request - GetVideoAutoFlipJobRequest
     *
     * @returns GetVideoAutoFlipJobResponse
     *
     * @param GetVideoAutoFlipJobRequest $request
     *
     * @return GetVideoAutoFlipJobResponse
     */
    public function getVideoAutoFlipJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getVideoAutoFlipJobWithOptions($request, $runtime);
    }

    /**
     * Queries the super-resolution progress, processing parameters, and output video of an existing video by job ID.
     *
     * @remarks
     * Queries the video super-resolution processing progress and output video by job ID.
     *
     * @param request - GetVideoSuperResolutionJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetVideoSuperResolutionJobResponse
     *
     * @param GetVideoSuperResolutionJobRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return GetVideoSuperResolutionJobResponse
     */
    public function getVideoSuperResolutionJobWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->jobId) {
            @$query['JobId'] = $request->jobId;
        }

        if (null !== $request->teamId) {
            @$query['TeamId'] = $request->teamId;
        }

        if (null !== $request->yikeLang) {
            @$query['YikeLang'] = $request->yikeLang;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetVideoSuperResolutionJob',
            'version' => '2026-10-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetVideoSuperResolutionJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the super-resolution progress, processing parameters, and output video of an existing video by job ID.
     *
     * @remarks
     * Queries the video super-resolution processing progress and output video by job ID.
     *
     * @param request - GetVideoSuperResolutionJobRequest
     *
     * @returns GetVideoSuperResolutionJobResponse
     *
     * @param GetVideoSuperResolutionJobRequest $request
     *
     * @return GetVideoSuperResolutionJobResponse
     */
    public function getVideoSuperResolutionJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getVideoSuperResolutionJobWithOptions($request, $runtime);
    }

    /**
     * Queries video generation and super-resolution tasks filtered by status and creation time, and returns the results in descending order of creation time.
     *
     * @remarks
     * You can filter tasks by multiple statuses simultaneously. To query only completed tasks, set Statuses to ["Finished"].
     *
     * @param tmpReq - ListAiGenerationWithSuperResolutionJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAiGenerationWithSuperResolutionJobResponse
     *
     * @param ListAiGenerationWithSuperResolutionJobRequest $tmpReq
     * @param RuntimeOptions                                $runtime
     *
     * @return ListAiGenerationWithSuperResolutionJobResponse
     */
    public function listAiGenerationWithSuperResolutionJobWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListAiGenerationWithSuperResolutionJobShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->statuses) {
            $request->statusesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->statuses, 'Statuses', 'json');
        }

        $query = [];
        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        if (null !== $request->statusesShrink) {
            @$query['Statuses'] = $request->statusesShrink;
        }

        if (null !== $request->teamId) {
            @$query['TeamId'] = $request->teamId;
        }

        if (null !== $request->yikeLang) {
            @$query['YikeLang'] = $request->yikeLang;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAiGenerationWithSuperResolutionJob',
            'version' => '2026-10-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAiGenerationWithSuperResolutionJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries video generation and super-resolution tasks filtered by status and creation time, and returns the results in descending order of creation time.
     *
     * @remarks
     * You can filter tasks by multiple statuses simultaneously. To query only completed tasks, set Statuses to ["Finished"].
     *
     * @param request - ListAiGenerationWithSuperResolutionJobRequest
     *
     * @returns ListAiGenerationWithSuperResolutionJobResponse
     *
     * @param ListAiGenerationWithSuperResolutionJobRequest $request
     *
     * @return ListAiGenerationWithSuperResolutionJobResponse
     */
    public function listAiGenerationWithSuperResolutionJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listAiGenerationWithSuperResolutionJobWithOptions($request, $runtime);
    }

    /**
     * Performs a paged query on video landscape-to-portrait transform nodes and returns the results with paging.
     *
     * @remarks
     * Filters video landscape-to-portrait conversion tasks by status and returns the results by page.
     *
     * @param request - ListVideoAutoFlipJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListVideoAutoFlipJobResponse
     *
     * @param ListVideoAutoFlipJobRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return ListVideoAutoFlipJobResponse
     */
    public function listVideoAutoFlipJobWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        if (null !== $request->yikeLang) {
            @$query['YikeLang'] = $request->yikeLang;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListVideoAutoFlipJob',
            'version' => '2026-10-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListVideoAutoFlipJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paged query on video landscape-to-portrait transform nodes and returns the results with paging.
     *
     * @remarks
     * Filters video landscape-to-portrait conversion tasks by status and returns the results by page.
     *
     * @param request - ListVideoAutoFlipJobRequest
     *
     * @returns ListVideoAutoFlipJobResponse
     *
     * @param ListVideoAutoFlipJobRequest $request
     *
     * @return ListVideoAutoFlipJobResponse
     */
    public function listVideoAutoFlipJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listVideoAutoFlipJobWithOptions($request, $runtime);
    }

    /**
     * Queries existing super resolution jobs by status with paging and returns them in descending order of creation time.
     *
     * @remarks
     * Filters video super resolution jobs by status and returns the results by paging.
     *
     * @param request - ListVideoSuperResolutionJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListVideoSuperResolutionJobResponse
     *
     * @param ListVideoSuperResolutionJobRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return ListVideoSuperResolutionJobResponse
     */
    public function listVideoSuperResolutionJobWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        if (null !== $request->teamId) {
            @$query['TeamId'] = $request->teamId;
        }

        if (null !== $request->yikeLang) {
            @$query['YikeLang'] = $request->yikeLang;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListVideoSuperResolutionJob',
            'version' => '2026-10-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListVideoSuperResolutionJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries existing super resolution jobs by status with paging and returns them in descending order of creation time.
     *
     * @remarks
     * Filters video super resolution jobs by status and returns the results by paging.
     *
     * @param request - ListVideoSuperResolutionJobRequest
     *
     * @returns ListVideoSuperResolutionJobResponse
     *
     * @param ListVideoSuperResolutionJobRequest $request
     *
     * @return ListVideoSuperResolutionJobResponse
     */
    public function listVideoSuperResolutionJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listVideoSuperResolutionJobWithOptions($request, $runtime);
    }

    /**
     * Generates a video based on a prompt and optional materials, and then applies Video Ultra HD super resolution to the video to a specified short-side resolution.
     *
     * @remarks
     * Select a HappyWan or Wan 3.0 series model to generate the original video. Use Resolution to specify the resolution of the original video, and use SuperResolution.TargetResolution to specify the number of pixels for the short side of the final video.
     *
     * @param tmpReq - SubmitAiGenerationWithSuperResolutionJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SubmitAiGenerationWithSuperResolutionJobResponse
     *
     * @param SubmitAiGenerationWithSuperResolutionJobRequest $tmpReq
     * @param RuntimeOptions                                  $runtime
     *
     * @return SubmitAiGenerationWithSuperResolutionJobResponse
     */
    public function submitAiGenerationWithSuperResolutionJobWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new SubmitAiGenerationWithSuperResolutionJobShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->inputAssets) {
            $request->inputAssetsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->inputAssets, 'InputAssets', 'json');
        }

        if (null !== $tmpReq->jobParams) {
            $request->jobParamsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->jobParams, 'JobParams', 'json');
        }

        if (null !== $tmpReq->superResolution) {
            $request->superResolutionShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->superResolution, 'SuperResolution', 'json');
        }

        $query = [];
        if (null !== $request->aspectRatio) {
            @$query['AspectRatio'] = $request->aspectRatio;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->duration) {
            @$query['Duration'] = $request->duration;
        }

        if (null !== $request->inputAssetsShrink) {
            @$query['InputAssets'] = $request->inputAssetsShrink;
        }

        if (null !== $request->jobParamsShrink) {
            @$query['JobParams'] = $request->jobParamsShrink;
        }

        if (null !== $request->jobType) {
            @$query['JobType'] = $request->jobType;
        }

        if (null !== $request->model) {
            @$query['Model'] = $request->model;
        }

        if (null !== $request->prompt) {
            @$query['Prompt'] = $request->prompt;
        }

        if (null !== $request->resolution) {
            @$query['Resolution'] = $request->resolution;
        }

        if (null !== $request->superResolutionShrink) {
            @$query['SuperResolution'] = $request->superResolutionShrink;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SubmitAiGenerationWithSuperResolutionJob',
            'version' => '2026-10-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SubmitAiGenerationWithSuperResolutionJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Generates a video based on a prompt and optional materials, and then applies Video Ultra HD super resolution to the video to a specified short-side resolution.
     *
     * @remarks
     * Select a HappyWan or Wan 3.0 series model to generate the original video. Use Resolution to specify the resolution of the original video, and use SuperResolution.TargetResolution to specify the number of pixels for the short side of the final video.
     *
     * @param request - SubmitAiGenerationWithSuperResolutionJobRequest
     *
     * @returns SubmitAiGenerationWithSuperResolutionJobResponse
     *
     * @param SubmitAiGenerationWithSuperResolutionJobRequest $request
     *
     * @return SubmitAiGenerationWithSuperResolutionJobResponse
     */
    public function submitAiGenerationWithSuperResolutionJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->submitAiGenerationWithSuperResolutionJobWithOptions($request, $runtime);
    }

    /**
     * Submits an intelligent landscape-to-portrait video conversion job.
     *
     * @remarks
     * Specifies the source video and output dimensions. After the job is completed, you can use the returned media asset ID to query the video.
     *
     * @param request - SubmitVideoAutoFlipJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SubmitVideoAutoFlipJobResponse
     *
     * @param SubmitVideoAutoFlipJobRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return SubmitVideoAutoFlipJobResponse
     */
    public function submitVideoAutoFlipJobWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->mediaId) {
            @$query['MediaId'] = $request->mediaId;
        }

        if (null !== $request->outputHeight) {
            @$query['OutputHeight'] = $request->outputHeight;
        }

        if (null !== $request->outputWidth) {
            @$query['OutputWidth'] = $request->outputWidth;
        }

        if (null !== $request->userData) {
            @$query['UserData'] = $request->userData;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SubmitVideoAutoFlipJob',
            'version' => '2026-10-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SubmitVideoAutoFlipJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Submits an intelligent landscape-to-portrait video conversion job.
     *
     * @remarks
     * Specifies the source video and output dimensions. After the job is completed, you can use the returned media asset ID to query the video.
     *
     * @param request - SubmitVideoAutoFlipJobRequest
     *
     * @returns SubmitVideoAutoFlipJobResponse
     *
     * @param SubmitVideoAutoFlipJobRequest $request
     *
     * @return SubmitVideoAutoFlipJobResponse
     */
    public function submitVideoAutoFlipJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->submitVideoAutoFlipJobWithOptions($request, $runtime);
    }

    /**
     * Submits a super-resolution task for a registered video and returns a task ID for querying the processing progress and the output video.
     *
     * @remarks
     * By default, the short side of the output video is 1080 pixels and the algorithm is standard. If you select pro, you can specify the enhancement strength, which defaults to mid. If you select standard, omit Strength.
     *
     * @param request - SubmitVideoSuperResolutionJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SubmitVideoSuperResolutionJobResponse
     *
     * @param SubmitVideoSuperResolutionJobRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return SubmitVideoSuperResolutionJobResponse
     */
    public function submitVideoSuperResolutionJobWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->algoType) {
            @$query['AlgoType'] = $request->algoType;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->mediaId) {
            @$query['MediaId'] = $request->mediaId;
        }

        if (null !== $request->strength) {
            @$query['Strength'] = $request->strength;
        }

        if (null !== $request->targetResolution) {
            @$query['TargetResolution'] = $request->targetResolution;
        }

        if (null !== $request->userData) {
            @$query['UserData'] = $request->userData;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SubmitVideoSuperResolutionJob',
            'version' => '2026-10-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SubmitVideoSuperResolutionJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Submits a super-resolution task for a registered video and returns a task ID for querying the processing progress and the output video.
     *
     * @remarks
     * By default, the short side of the output video is 1080 pixels and the algorithm is standard. If you select pro, you can specify the enhancement strength, which defaults to mid. If you select standard, omit Strength.
     *
     * @param request - SubmitVideoSuperResolutionJobRequest
     *
     * @returns SubmitVideoSuperResolutionJobResponse
     *
     * @param SubmitVideoSuperResolutionJobRequest $request
     *
     * @return SubmitVideoSuperResolutionJobResponse
     */
    public function submitVideoSuperResolutionJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->submitVideoSuperResolutionJobWithOptions($request, $runtime);
    }
}
