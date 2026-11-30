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
use AlibabaCloud\SDK\Aiad\V20261022\Models\GetMediaInfoRequest;
use AlibabaCloud\SDK\Aiad\V20261022\Models\GetMediaInfoResponse;
use AlibabaCloud\SDK\Aiad\V20261022\Models\GetVideoAutoFlipJobRequest;
use AlibabaCloud\SDK\Aiad\V20261022\Models\GetVideoAutoFlipJobResponse;
use AlibabaCloud\SDK\Aiad\V20261022\Models\ListVideoAutoFlipJobRequest;
use AlibabaCloud\SDK\Aiad\V20261022\Models\ListVideoAutoFlipJobResponse;
use AlibabaCloud\SDK\Aiad\V20261022\Models\SubmitVideoAutoFlipJobRequest;
use AlibabaCloud\SDK\Aiad\V20261022\Models\SubmitVideoAutoFlipJobResponse;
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
        $this->_endpointRule = '';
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
     * 批量查询媒资详情并列出忽略项.
     *
     * @remarks
     * MediaIds 可为空列表；最多 100 个。不可见、无效或已删除的媒资进入 IgnoredList，不代表整次请求失败。 水印功能启用且有记录时，POP 保留原始媒资/原始 MediaId，并可能附加 Watermark 状态与可用水印信息；无记录或未启用时不出现 Watermark。GetCreativeJob 的 Watermark 仅含状态/媒资 ID/错误，不交付 URL。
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
     * 批量查询媒资详情并列出忽略项.
     *
     * @remarks
     * MediaIds 可为空列表；最多 100 个。不可见、无效或已删除的媒资进入 IgnoredList，不代表整次请求失败。 水印功能启用且有记录时，POP 保留原始媒资/原始 MediaId，并可能附加 Watermark 状态与可用水印信息；无记录或未启用时不出现 Watermark。GetCreativeJob 的 Watermark 仅含状态/媒资 ID/错误，不交付 URL。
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
     * 确认直传文件并登记上传媒资.
     *
     * @remarks
     * 必须先完成实际 OSS 上传。服务端验证文件并登记媒资；成功返回不等于所有异步媒资处理已完成。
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
     * 确认直传文件并登记上传媒资.
     *
     * @remarks
     * 必须先完成实际 OSS 上传。服务端验证文件并登记媒资；成功返回不等于所有异步媒资处理已完成。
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
     * 申请文件直传 OSS 的临时凭证
     *
     * @remarks
     * 只返回临时上传凭证及 UploadRecordId，不代表文件已上传。前端/客户端直传完成后调用 ConfirmUpload。响应含临时 AK/SK/STS，沿用旧包 responseLog=false。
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
     * 申请文件直传 OSS 的临时凭证
     *
     * @remarks
     * 只返回临时上传凭证及 UploadRecordId，不代表文件已上传。前端/客户端直传完成后调用 ConfirmUpload。响应含临时 AK/SK/STS，沿用旧包 responseLog=false。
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
     * 查询单个媒资详细信息.
     *
     * @remarks
     * 按 ID 查询详情；不存在或不可访问时 ResourceNotFound。与列表查询不同，不能以列表曾出现推断详情必然存在。 水印功能启用且有记录时，POP 保留原始媒资/原始 MediaId，并可能附加 Watermark 状态与可用水印信息；无记录或未启用时不出现 Watermark。GetCreativeJob 的 Watermark 仅含状态/媒资 ID/错误，不交付 URL。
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
     * 查询单个媒资详细信息.
     *
     * @remarks
     * 按 ID 查询详情；不存在或不可访问时 ResourceNotFound。与列表查询不同，不能以列表曾出现推断详情必然存在。 水印功能启用且有记录时，POP 保留原始媒资/原始 MediaId，并可能附加 Watermark 状态与可用水印信息；无记录或未启用时不出现 Watermark。GetCreativeJob 的 Watermark 仅含状态/媒资 ID/错误，不交付 URL。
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
     * 查询视频横竖屏转换任务
     *
     * @remarks
     * 查询视频横竖屏转换任务。字段结构以本页契约为准；请求成功与异步业务成功需分别判断。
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
     * 查询视频横竖屏转换任务
     *
     * @remarks
     * 查询视频横竖屏转换任务。字段结构以本页契约为准；请求成功与异步业务成功需分别判断。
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
     * 分页查询视频横竖屏转换任务
     *
     * @remarks
     * 分页查询视频横竖屏转换任务。字段结构以本页契约为准；请求成功与异步业务成功需分别判断。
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
     * 分页查询视频横竖屏转换任务
     *
     * @remarks
     * 分页查询视频横竖屏转换任务。字段结构以本页契约为准；请求成功与异步业务成功需分别判断。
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
     * 提交视频智能横竖屏转换.
     *
     * @remarks
     * 输入 MediaId，OutputWidth/OutputHeight 为必填正整数。UserData 不支持 NotifyAddress。任务完成后输出媒资仍应按媒资可用状态使用。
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
     * 提交视频智能横竖屏转换.
     *
     * @remarks
     * 输入 MediaId，OutputWidth/OutputHeight 为必填正整数。UserData 不支持 NotifyAddress。任务完成后输出媒资仍应按媒资可用状态使用。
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
}
