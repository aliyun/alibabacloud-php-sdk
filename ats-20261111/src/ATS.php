<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\ATS\V20261111\Models\CancelSessionRunRequest;
use AlibabaCloud\SDK\ATS\V20261111\Models\CancelSessionRunResponse;
use AlibabaCloud\SDK\ATS\V20261111\Models\CompleteUploadRequest;
use AlibabaCloud\SDK\ATS\V20261111\Models\CompleteUploadResponse;
use AlibabaCloud\SDK\ATS\V20261111\Models\CreateKnowledgeFileRequest;
use AlibabaCloud\SDK\ATS\V20261111\Models\CreateKnowledgeFileResponse;
use AlibabaCloud\SDK\ATS\V20261111\Models\CreateSessionRequest;
use AlibabaCloud\SDK\ATS\V20261111\Models\CreateSessionResponse;
use AlibabaCloud\SDK\ATS\V20261111\Models\CreateUploadRequest;
use AlibabaCloud\SDK\ATS\V20261111\Models\CreateUploadResponse;
use AlibabaCloud\SDK\ATS\V20261111\Models\CreateUploadShrinkRequest;
use AlibabaCloud\SDK\ATS\V20261111\Models\CreateWorkspaceRequest;
use AlibabaCloud\SDK\ATS\V20261111\Models\CreateWorkspaceResponse;
use AlibabaCloud\SDK\ATS\V20261111\Models\CreateWorkspaceShrinkRequest;
use AlibabaCloud\SDK\ATS\V20261111\Models\DeleteSessionRequest;
use AlibabaCloud\SDK\ATS\V20261111\Models\DeleteSessionResponse;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetKnowledgeFileRequest;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetKnowledgeFileResponse;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetReportRequest;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetReportResponse;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetReportShrinkRequest;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionRequest;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionResponse;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionRunEventStreamRequest;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionRunEventStreamResponse;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetTestingTaskRequest;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetTestingTaskResponse;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetTestObjectCaseRequest;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetTestObjectCaseResponse;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetTestObjectCaseShrinkRequest;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetTestObjectRequest;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetTestObjectResponse;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetTestObjectShrinkRequest;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetWorkspaceRequest;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetWorkspaceResponse;
use AlibabaCloud\SDK\ATS\V20261111\Models\ListFeatureDesignCasesRequest;
use AlibabaCloud\SDK\ATS\V20261111\Models\ListFeatureDesignCasesResponse;
use AlibabaCloud\SDK\ATS\V20261111\Models\ListFeatureDesignCasesShrinkRequest;
use AlibabaCloud\SDK\ATS\V20261111\Models\ListFeatureTestingReferencesRequest;
use AlibabaCloud\SDK\ATS\V20261111\Models\ListFeatureTestingReferencesResponse;
use AlibabaCloud\SDK\ATS\V20261111\Models\ListFeatureTestingReferencesShrinkRequest;
use AlibabaCloud\SDK\ATS\V20261111\Models\ListKnowledgeBasesRequest;
use AlibabaCloud\SDK\ATS\V20261111\Models\ListKnowledgeBasesResponse;
use AlibabaCloud\SDK\ATS\V20261111\Models\ListKnowledgeFilesRequest;
use AlibabaCloud\SDK\ATS\V20261111\Models\ListKnowledgeFilesResponse;
use AlibabaCloud\SDK\ATS\V20261111\Models\ListSessionMessagesRequest;
use AlibabaCloud\SDK\ATS\V20261111\Models\ListSessionMessagesResponse;
use AlibabaCloud\SDK\ATS\V20261111\Models\ListSessionsRequest;
use AlibabaCloud\SDK\ATS\V20261111\Models\ListSessionsResponse;
use AlibabaCloud\SDK\ATS\V20261111\Models\ListTestObjectCaseSetsRequest;
use AlibabaCloud\SDK\ATS\V20261111\Models\ListTestObjectCaseSetsResponse;
use AlibabaCloud\SDK\ATS\V20261111\Models\ListTestObjectCaseSetsShrinkRequest;
use AlibabaCloud\SDK\ATS\V20261111\Models\ListTestObjectCasesRequest;
use AlibabaCloud\SDK\ATS\V20261111\Models\ListTestObjectCasesResponse;
use AlibabaCloud\SDK\ATS\V20261111\Models\ListTestObjectCasesShrinkRequest;
use AlibabaCloud\SDK\ATS\V20261111\Models\ListTestObjectFeaturesRequest;
use AlibabaCloud\SDK\ATS\V20261111\Models\ListTestObjectFeaturesResponse;
use AlibabaCloud\SDK\ATS\V20261111\Models\ListTestObjectFeaturesShrinkRequest;
use AlibabaCloud\SDK\ATS\V20261111\Models\ListTestObjectsRequest;
use AlibabaCloud\SDK\ATS\V20261111\Models\ListTestObjectsResponse;
use AlibabaCloud\SDK\ATS\V20261111\Models\ListWorkspacesRequest;
use AlibabaCloud\SDK\ATS\V20261111\Models\ListWorkspacesResponse;
use AlibabaCloud\SDK\ATS\V20261111\Models\StartSessionRunRequest;
use AlibabaCloud\SDK\ATS\V20261111\Models\StartSessionRunResponse;
use AlibabaCloud\SDK\ATS\V20261111\Models\StartSessionRunShrinkRequest;
use AlibabaCloud\SDK\ATS\V20261111\Models\SubmitSessionRunInputRequest;
use AlibabaCloud\SDK\ATS\V20261111\Models\SubmitSessionRunInputResponse;
use AlibabaCloud\SDK\ATS\V20261111\Models\SubmitSessionRunInputShrinkRequest;
use AlibabaCloud\SDK\ATS\V20261111\Models\UpdateSessionRequest;
use AlibabaCloud\SDK\ATS\V20261111\Models\UpdateSessionResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class ATS extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'ATS';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = '';
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('ats', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * 按 WorkspaceId、SessionId、RunId 取消指定轮。
     *
     * @remarks
     * 按 WorkspaceId、SessionId、RunId 取消指定轮。返回本次观察到的 Data.Status。重复取消可沿用原标识。cancel_requested 表示已经受理，可用 GetSession(W,S,RunId) 读取 RequestedRun.Status 或接回流观察终态。例：取消当前 ActiveRunId 后查询其最终状态。后台测试另用测试任务操作。 凭证和 RAM 校验失败时检查签名和该 Action 的授权（Unauthenticated、Forbidden）。ResourceNotFound 时核对当前账号、空间和资源标识。 InvalidParameter 时核对必填项、类型和值域。
     *
     * @param request - CancelSessionRunRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CancelSessionRunResponse
     *
     * @param CancelSessionRunRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return CancelSessionRunResponse
     */
    public function cancelSessionRunWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->runId) {
            @$query['RunId'] = $request->runId;
        }

        if (null !== $request->sessionId) {
            @$query['SessionId'] = $request->sessionId;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CancelSessionRun',
            'version' => '2026-11-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CancelSessionRunResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 按 WorkspaceId、SessionId、RunId 取消指定轮。
     *
     * @remarks
     * 按 WorkspaceId、SessionId、RunId 取消指定轮。返回本次观察到的 Data.Status。重复取消可沿用原标识。cancel_requested 表示已经受理，可用 GetSession(W,S,RunId) 读取 RequestedRun.Status 或接回流观察终态。例：取消当前 ActiveRunId 后查询其最终状态。后台测试另用测试任务操作。 凭证和 RAM 校验失败时检查签名和该 Action 的授权（Unauthenticated、Forbidden）。ResourceNotFound 时核对当前账号、空间和资源标识。 InvalidParameter 时核对必填项、类型和值域。
     *
     * @param request - CancelSessionRunRequest
     *
     * @returns CancelSessionRunResponse
     *
     * @param CancelSessionRunRequest $request
     *
     * @return CancelSessionRunResponse
     */
    public function cancelSessionRun($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->cancelSessionRunWithOptions($request, $runtime);
    }

    /**
     * 确认已上传的文件并查询处理状态。
     *
     * @remarks
     * 确认已上传的文件并查询处理状态。使用 CreateUpload 返回的 UploadId 标识本次上传。上传记录不存在时返回 ResourceNotFound（HTTP 404）。上传凭证过期时返回 ResourceNotFound（HTTP 410），请重新申请上传凭证。
     *
     * @param request - CompleteUploadRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CompleteUploadResponse
     *
     * @param CompleteUploadRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return CompleteUploadResponse
     */
    public function completeUploadWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->uploadId) {
            @$query['UploadId'] = $request->uploadId;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CompleteUpload',
            'version' => '2026-11-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CompleteUploadResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 确认已上传的文件并查询处理状态。
     *
     * @remarks
     * 确认已上传的文件并查询处理状态。使用 CreateUpload 返回的 UploadId 标识本次上传。上传记录不存在时返回 ResourceNotFound（HTTP 404）。上传凭证过期时返回 ResourceNotFound（HTTP 410），请重新申请上传凭证。
     *
     * @param request - CompleteUploadRequest
     *
     * @returns CompleteUploadResponse
     *
     * @param CompleteUploadRequest $request
     *
     * @return CompleteUploadResponse
     */
    public function completeUpload($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->completeUploadWithOptions($request, $runtime);
    }

    /**
     * 创建知识文件。
     *
     * @remarks
     * 创建知识文件。
     *
     * @param request - CreateKnowledgeFileRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateKnowledgeFileResponse
     *
     * @param CreateKnowledgeFileRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return CreateKnowledgeFileResponse
     */
    public function createKnowledgeFileWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->knowledgeBaseId) {
            @$query['KnowledgeBaseId'] = $request->knowledgeBaseId;
        }

        if (null !== $request->relativePath) {
            @$query['RelativePath'] = $request->relativePath;
        }

        if (null !== $request->uploadId) {
            @$query['UploadId'] = $request->uploadId;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateKnowledgeFile',
            'version' => '2026-11-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateKnowledgeFileResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 创建知识文件。
     *
     * @remarks
     * 创建知识文件。
     *
     * @param request - CreateKnowledgeFileRequest
     *
     * @returns CreateKnowledgeFileResponse
     *
     * @param CreateKnowledgeFileRequest $request
     *
     * @return CreateKnowledgeFileResponse
     */
    public function createKnowledgeFile($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createKnowledgeFileWithOptions($request, $runtime);
    }

    /**
     * 创建空会话并返回 Data.SessionId。
     *
     * @remarks
     * 创建空会话并返回 Data.SessionId。每次新建生成一个 ClientToken，响应丢失时沿用该 token 和原始标题重试。IdempotencyConflict 表示同一 token 的输入已改变，请核对原请求。示例：以 WorkspaceId 和 ClientToken="create-login-001" 创建，再调用 StartSessionRun。 凭证和 RAM 校验失败时检查签名和该 Action 的授权（Unauthenticated、Forbidden）。ResourceNotFound 时核对当前账号、空间和资源标识。 InvalidParameter 时核对必填项、类型和值域。
     *
     * @param request - CreateSessionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateSessionResponse
     *
     * @param CreateSessionRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return CreateSessionResponse
     */
    public function createSessionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->modelTier) {
            @$query['ModelTier'] = $request->modelTier;
        }

        if (null !== $request->thinkingOption) {
            @$query['ThinkingOption'] = $request->thinkingOption;
        }

        if (null !== $request->title) {
            @$query['Title'] = $request->title;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateSession',
            'version' => '2026-11-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateSessionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 创建空会话并返回 Data.SessionId。
     *
     * @remarks
     * 创建空会话并返回 Data.SessionId。每次新建生成一个 ClientToken，响应丢失时沿用该 token 和原始标题重试。IdempotencyConflict 表示同一 token 的输入已改变，请核对原请求。示例：以 WorkspaceId 和 ClientToken="create-login-001" 创建，再调用 StartSessionRun。 凭证和 RAM 校验失败时检查签名和该 Action 的授权（Unauthenticated、Forbidden）。ResourceNotFound 时核对当前账号、空间和资源标识。 InvalidParameter 时核对必填项、类型和值域。
     *
     * @param request - CreateSessionRequest
     *
     * @returns CreateSessionResponse
     *
     * @param CreateSessionRequest $request
     *
     * @return CreateSessionResponse
     */
    public function createSession($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createSessionWithOptions($request, $runtime);
    }

    /**
     * 申请文件上传授权。
     *
     * @remarks
     * 申请文件上传授权。
     *
     * @param tmpReq - CreateUploadRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateUploadResponse
     *
     * @param CreateUploadRequest $tmpReq
     * @param RuntimeOptions      $runtime
     *
     * @return CreateUploadResponse
     */
    public function createUploadWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateUploadShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->targetRef) {
            $request->targetRefShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->targetRef, 'TargetRef', 'json');
        }

        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->fileName) {
            @$query['FileName'] = $request->fileName;
        }

        if (null !== $request->purpose) {
            @$query['Purpose'] = $request->purpose;
        }

        if (null !== $request->sha256) {
            @$query['Sha256'] = $request->sha256;
        }

        if (null !== $request->sizeBytes) {
            @$query['SizeBytes'] = $request->sizeBytes;
        }

        if (null !== $request->targetRefShrink) {
            @$query['TargetRef'] = $request->targetRefShrink;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateUpload',
            'version' => '2026-11-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateUploadResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 申请文件上传授权。
     *
     * @remarks
     * 申请文件上传授权。
     *
     * @param request - CreateUploadRequest
     *
     * @returns CreateUploadResponse
     *
     * @param CreateUploadRequest $request
     *
     * @return CreateUploadResponse
     */
    public function createUpload($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createUploadWithOptions($request, $runtime);
    }

    /**
     * 创建工作空间.
     *
     * @remarks
     * 创建归属已认证云主账号的 ATS 工作空间及默认知识库。同主体、地域和 ClientToken 重试返回相同结果；不同参数复用 token 返回冲突。
     *
     * @param tmpReq - CreateWorkspaceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateWorkspaceResponse
     *
     * @param CreateWorkspaceRequest $tmpReq
     * @param RuntimeOptions         $runtime
     *
     * @return CreateWorkspaceResponse
     */
    public function createWorkspaceWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateWorkspaceShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->customerVSwitchIds) {
            $request->customerVSwitchIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->customerVSwitchIds, 'CustomerVSwitchIds', 'json');
        }

        if (null !== $tmpReq->probeTargets) {
            $request->probeTargetsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->probeTargets, 'ProbeTargets', 'json');
        }

        if (null !== $tmpReq->securityGroupHintIds) {
            $request->securityGroupHintIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->securityGroupHintIds, 'SecurityGroupHintIds', 'json');
        }

        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->customerVSwitchIdsShrink) {
            @$query['CustomerVSwitchIds'] = $request->customerVSwitchIdsShrink;
        }

        if (null !== $request->customerVpcId) {
            @$query['CustomerVpcId'] = $request->customerVpcId;
        }

        if (null !== $request->customerVpcRegion) {
            @$query['CustomerVpcRegion'] = $request->customerVpcRegion;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->probeTargetsShrink) {
            @$query['ProbeTargets'] = $request->probeTargetsShrink;
        }

        if (null !== $request->securityGroupHintIdsShrink) {
            @$query['SecurityGroupHintIds'] = $request->securityGroupHintIdsShrink;
        }

        if (null !== $request->testSubnetMode) {
            @$query['TestSubnetMode'] = $request->testSubnetMode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateWorkspace',
            'version' => '2026-11-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateWorkspaceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 创建工作空间.
     *
     * @remarks
     * 创建归属已认证云主账号的 ATS 工作空间及默认知识库。同主体、地域和 ClientToken 重试返回相同结果；不同参数复用 token 返回冲突。
     *
     * @param request - CreateWorkspaceRequest
     *
     * @returns CreateWorkspaceResponse
     *
     * @param CreateWorkspaceRequest $request
     *
     * @return CreateWorkspaceResponse
     */
    public function createWorkspace($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createWorkspaceWithOptions($request, $runtime);
    }

    /**
     * 删除已归档且空闲的会话，返回 Data.SessionId。
     *
     * @remarks
     * 删除已归档且空闲的会话，返回 Data.SessionId。同一授权范围内可原样重试。示例：归档后把 UpdateSession 返回的 LifecycleETag 原样作为 ExpectedLifecycleETag。SessionNotArchived（409）时先归档。SessionBusy（409）时等待运行、任务或清理完成。SessionActivityUnknown（409）时检查关联任务。RevisionConflict（412）时刷新状态和 ETag。 凭证和 RAM 校验失败时检查签名和该 Action 的授权（Unauthenticated、Forbidden）。ResourceNotFound 时核对当前账号、空间和资源标识。 InvalidParameter 时核对必填项、类型和值域。
     *
     * @param request - DeleteSessionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteSessionResponse
     *
     * @param DeleteSessionRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return DeleteSessionResponse
     */
    public function deleteSessionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->expectedLifecycleETag) {
            @$query['ExpectedLifecycleETag'] = $request->expectedLifecycleETag;
        }

        if (null !== $request->sessionId) {
            @$query['SessionId'] = $request->sessionId;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteSession',
            'version' => '2026-11-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteSessionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 删除已归档且空闲的会话，返回 Data.SessionId。
     *
     * @remarks
     * 删除已归档且空闲的会话，返回 Data.SessionId。同一授权范围内可原样重试。示例：归档后把 UpdateSession 返回的 LifecycleETag 原样作为 ExpectedLifecycleETag。SessionNotArchived（409）时先归档。SessionBusy（409）时等待运行、任务或清理完成。SessionActivityUnknown（409）时检查关联任务。RevisionConflict（412）时刷新状态和 ETag。 凭证和 RAM 校验失败时检查签名和该 Action 的授权（Unauthenticated、Forbidden）。ResourceNotFound 时核对当前账号、空间和资源标识。 InvalidParameter 时核对必填项、类型和值域。
     *
     * @param request - DeleteSessionRequest
     *
     * @returns DeleteSessionResponse
     *
     * @param DeleteSessionRequest $request
     *
     * @return DeleteSessionResponse
     */
    public function deleteSession($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteSessionWithOptions($request, $runtime);
    }

    /**
     * 查询知识文件。
     *
     * @remarks
     * 查询知识文件。
     *
     * @param request - GetKnowledgeFileRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetKnowledgeFileResponse
     *
     * @param GetKnowledgeFileRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return GetKnowledgeFileResponse
     */
    public function getKnowledgeFileWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->fileId) {
            @$query['FileId'] = $request->fileId;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetKnowledgeFile',
            'version' => '2026-11-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetKnowledgeFileResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查询知识文件。
     *
     * @remarks
     * 查询知识文件。
     *
     * @param request - GetKnowledgeFileRequest
     *
     * @returns GetKnowledgeFileResponse
     *
     * @param GetKnowledgeFileRequest $request
     *
     * @return GetKnowledgeFileResponse
     */
    public function getKnowledgeFile($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getKnowledgeFileWithOptions($request, $runtime);
    }

    /**
     * 查询报告。
     *
     * @remarks
     * 查询报告。
     *
     * @param tmpReq - GetReportRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetReportResponse
     *
     * @param GetReportRequest $tmpReq
     * @param RuntimeOptions   $runtime
     *
     * @return GetReportResponse
     */
    public function getReportWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new GetReportShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->taskRef) {
            $request->taskRefShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->taskRef, 'TaskRef', 'json');
        }

        $query = [];
        if (null !== $request->reportId) {
            @$query['ReportId'] = $request->reportId;
        }

        if (null !== $request->revision) {
            @$query['Revision'] = $request->revision;
        }

        if (null !== $request->taskRefShrink) {
            @$query['TaskRef'] = $request->taskRefShrink;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetReport',
            'version' => '2026-11-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetReportResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查询报告。
     *
     * @remarks
     * 查询报告。
     *
     * @param request - GetReportRequest
     *
     * @returns GetReportResponse
     *
     * @param GetReportRequest $request
     *
     * @return GetReportResponse
     */
    public function getReport($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getReportWithOptions($request, $runtime);
    }

    /**
     * 读取会话和最近消息。
     *
     * @remarks
     * 读取会话和最近消息。传 RunId 取得指定轮的状态及与快照一致的 RequestedRun.LastSequence。顶层 LastSequence 是会话水位。空会话返回 Messages=[]，无值的活动轮、最近轮、指定轮、待确认项及分页游标省略。示例：用 WorkspaceId、SessionId、RunId 和 MessageLimit=10 核对首包丢失的轮次。仅在确认本会话且原轮尚未找到时原样重提。PayloadTooLarge 时减小 MessageLimit，最小页仍超限时报告错误及 RequestId。 凭证和 RAM 校验失败时检查签名和该 Action 的授权（Unauthenticated、Forbidden）。ResourceNotFound 时核对当前账号、空间和资源标识。 InvalidParameter 时核对必填项、类型和值域。
     *
     * @param request - GetSessionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetSessionResponse
     *
     * @param GetSessionRequest $request
     * @param RuntimeOptions    $runtime
     *
     * @return GetSessionResponse
     */
    public function getSessionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->messageLimit) {
            @$query['MessageLimit'] = $request->messageLimit;
        }

        if (null !== $request->runId) {
            @$query['RunId'] = $request->runId;
        }

        if (null !== $request->sessionId) {
            @$query['SessionId'] = $request->sessionId;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetSession',
            'version' => '2026-11-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetSessionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 读取会话和最近消息。
     *
     * @remarks
     * 读取会话和最近消息。传 RunId 取得指定轮的状态及与快照一致的 RequestedRun.LastSequence。顶层 LastSequence 是会话水位。空会话返回 Messages=[]，无值的活动轮、最近轮、指定轮、待确认项及分页游标省略。示例：用 WorkspaceId、SessionId、RunId 和 MessageLimit=10 核对首包丢失的轮次。仅在确认本会话且原轮尚未找到时原样重提。PayloadTooLarge 时减小 MessageLimit，最小页仍超限时报告错误及 RequestId。 凭证和 RAM 校验失败时检查签名和该 Action 的授权（Unauthenticated、Forbidden）。ResourceNotFound 时核对当前账号、空间和资源标识。 InvalidParameter 时核对必填项、类型和值域。
     *
     * @param request - GetSessionRequest
     *
     * @returns GetSessionResponse
     *
     * @param GetSessionRequest $request
     *
     * @return GetSessionResponse
     */
    public function getSession($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getSessionWithOptions($request, $runtime);
    }

    /**
     * 只读回放指定轮并接回活跃事件流。
     *
     * @remarks
     * 只读回放指定轮并接回活跃事件流。已结束的轮回放至业务终态。示例：传 WorkspaceId、原 SessionId、原 RunId 和 AfterSequence="42"，只读大于 42 的帧。无已消费数据帧时省略 AfterSequence。 建流前的错误按 POP 业务错误返回。收到心跳仅保持连接。RUN_FINISHED 或 RUN_ERROR 才表示业务终态。此前 EOF 用最后处理的 Sequence 调 GetSessionRunEventStream。EventCursorExpired 或 CUSTOM/ats.snapshot_required 时用 GetSession 指定同一 RunId 替换快照。该轮仍活跃则传 RequestedRun.LastSequence 续读。快照仍返回 PayloadTooLarge 时减小 MessageLimit。最小页仍超限时向调用方报告并保留 RequestId。 凭证和 RAM 校验失败时检查签名和该 Action 的授权（Unauthenticated、Forbidden）。ResourceNotFound 时核对当前账号、空间和资源标识。 InvalidParameter 时核对必填项、类型和值域。
     *
     * @param request - GetSessionRunEventStreamRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetSessionRunEventStreamResponse
     *
     * @param GetSessionRunEventStreamRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return GetSessionRunEventStreamResponse
     */
    public function getSessionRunEventStreamWithSSE($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->afterSequence) {
            @$query['AfterSequence'] = $request->afterSequence;
        }

        if (null !== $request->runId) {
            @$query['RunId'] = $request->runId;
        }

        if (null !== $request->sessionId) {
            @$query['SessionId'] = $request->sessionId;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetSessionRunEventStream',
            'version' => '2026-11-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);
        $sseResp = $this->callSSEApi($params, $req, $runtime);

        foreach ($sseResp as $resp) {
            if (null !== $resp->event && null !== $resp->event->data) {
                $data = json_decode($resp->event->data, true);

                yield GetSessionRunEventStreamResponse::fromMap([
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
     * 只读回放指定轮并接回活跃事件流。
     *
     * @remarks
     * 只读回放指定轮并接回活跃事件流。已结束的轮回放至业务终态。示例：传 WorkspaceId、原 SessionId、原 RunId 和 AfterSequence="42"，只读大于 42 的帧。无已消费数据帧时省略 AfterSequence。 建流前的错误按 POP 业务错误返回。收到心跳仅保持连接。RUN_FINISHED 或 RUN_ERROR 才表示业务终态。此前 EOF 用最后处理的 Sequence 调 GetSessionRunEventStream。EventCursorExpired 或 CUSTOM/ats.snapshot_required 时用 GetSession 指定同一 RunId 替换快照。该轮仍活跃则传 RequestedRun.LastSequence 续读。快照仍返回 PayloadTooLarge 时减小 MessageLimit。最小页仍超限时向调用方报告并保留 RequestId。 凭证和 RAM 校验失败时检查签名和该 Action 的授权（Unauthenticated、Forbidden）。ResourceNotFound 时核对当前账号、空间和资源标识。 InvalidParameter 时核对必填项、类型和值域。
     *
     * @param request - GetSessionRunEventStreamRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetSessionRunEventStreamResponse
     *
     * @param GetSessionRunEventStreamRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return GetSessionRunEventStreamResponse
     */
    public function getSessionRunEventStreamWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->afterSequence) {
            @$query['AfterSequence'] = $request->afterSequence;
        }

        if (null !== $request->runId) {
            @$query['RunId'] = $request->runId;
        }

        if (null !== $request->sessionId) {
            @$query['SessionId'] = $request->sessionId;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetSessionRunEventStream',
            'version' => '2026-11-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetSessionRunEventStreamResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 只读回放指定轮并接回活跃事件流。
     *
     * @remarks
     * 只读回放指定轮并接回活跃事件流。已结束的轮回放至业务终态。示例：传 WorkspaceId、原 SessionId、原 RunId 和 AfterSequence="42"，只读大于 42 的帧。无已消费数据帧时省略 AfterSequence。 建流前的错误按 POP 业务错误返回。收到心跳仅保持连接。RUN_FINISHED 或 RUN_ERROR 才表示业务终态。此前 EOF 用最后处理的 Sequence 调 GetSessionRunEventStream。EventCursorExpired 或 CUSTOM/ats.snapshot_required 时用 GetSession 指定同一 RunId 替换快照。该轮仍活跃则传 RequestedRun.LastSequence 续读。快照仍返回 PayloadTooLarge 时减小 MessageLimit。最小页仍超限时向调用方报告并保留 RequestId。 凭证和 RAM 校验失败时检查签名和该 Action 的授权（Unauthenticated、Forbidden）。ResourceNotFound 时核对当前账号、空间和资源标识。 InvalidParameter 时核对必填项、类型和值域。
     *
     * @param request - GetSessionRunEventStreamRequest
     *
     * @returns GetSessionRunEventStreamResponse
     *
     * @param GetSessionRunEventStreamRequest $request
     *
     * @return GetSessionRunEventStreamResponse
     */
    public function getSessionRunEventStream($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getSessionRunEventStreamWithOptions($request, $runtime);
    }

    /**
     * 查询工作空间中当前测试对象或指定版本的智能体快照。
     *
     * @remarks
     * 查询工作空间中当前测试对象或指定版本的智能体快照。先通过 ListTestObjects 取得 TestObjectRef，再原样传入。当前对象返回测试范围和接入配置摘要，智能体快照返回关联的知识引用。
     *
     * @param tmpReq - GetTestObjectRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetTestObjectResponse
     *
     * @param GetTestObjectRequest $tmpReq
     * @param RuntimeOptions       $runtime
     *
     * @return GetTestObjectResponse
     */
    public function getTestObjectWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new GetTestObjectShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->testObjectRef) {
            $request->testObjectRefShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->testObjectRef, 'TestObjectRef', 'json');
        }

        $query = [];
        if (null !== $request->includeOverviewMetrics) {
            @$query['IncludeOverviewMetrics'] = $request->includeOverviewMetrics;
        }

        if (null !== $request->testObjectRefShrink) {
            @$query['TestObjectRef'] = $request->testObjectRefShrink;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetTestObject',
            'version' => '2026-11-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetTestObjectResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查询工作空间中当前测试对象或指定版本的智能体快照。
     *
     * @remarks
     * 查询工作空间中当前测试对象或指定版本的智能体快照。先通过 ListTestObjects 取得 TestObjectRef，再原样传入。当前对象返回测试范围和接入配置摘要，智能体快照返回关联的知识引用。
     *
     * @param request - GetTestObjectRequest
     *
     * @returns GetTestObjectResponse
     *
     * @param GetTestObjectRequest $request
     *
     * @return GetTestObjectResponse
     */
    public function getTestObject($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getTestObjectWithOptions($request, $runtime);
    }

    /**
     * 读取测试对象的固定版本用例.
     *
     * @remarks
     * 读取对象管理用例的指定版本，ContentDigest 可用于核对。返回 Git 提交、正文与脚本相对引用。
     *
     * @param tmpReq - GetTestObjectCaseRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetTestObjectCaseResponse
     *
     * @param GetTestObjectCaseRequest $tmpReq
     * @param RuntimeOptions           $runtime
     *
     * @return GetTestObjectCaseResponse
     */
    public function getTestObjectCaseWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new GetTestObjectCaseShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->testObjectRef) {
            $request->testObjectRefShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->testObjectRef, 'TestObjectRef', 'json');
        }

        $query = [];
        if (null !== $request->caseId) {
            @$query['CaseId'] = $request->caseId;
        }

        if (null !== $request->caseVersion) {
            @$query['CaseVersion'] = $request->caseVersion;
        }

        if (null !== $request->contentDigest) {
            @$query['ContentDigest'] = $request->contentDigest;
        }

        if (null !== $request->testObjectRefShrink) {
            @$query['TestObjectRef'] = $request->testObjectRefShrink;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetTestObjectCase',
            'version' => '2026-11-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetTestObjectCaseResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 读取测试对象的固定版本用例.
     *
     * @remarks
     * 读取对象管理用例的指定版本，ContentDigest 可用于核对。返回 Git 提交、正文与脚本相对引用。
     *
     * @param request - GetTestObjectCaseRequest
     *
     * @returns GetTestObjectCaseResponse
     *
     * @param GetTestObjectCaseRequest $request
     *
     * @return GetTestObjectCaseResponse
     */
    public function getTestObjectCase($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getTestObjectCaseWithOptions($request, $runtime);
    }

    /**
     * 查询测试任务。
     *
     * @remarks
     * 查询测试任务。
     *
     * @param request - GetTestingTaskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetTestingTaskResponse
     *
     * @param GetTestingTaskRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return GetTestingTaskResponse
     */
    public function getTestingTaskWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->taskId) {
            @$query['TaskId'] = $request->taskId;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetTestingTask',
            'version' => '2026-11-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetTestingTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查询测试任务。
     *
     * @remarks
     * 查询测试任务。
     *
     * @param request - GetTestingTaskRequest
     *
     * @returns GetTestingTaskResponse
     *
     * @param GetTestingTaskRequest $request
     *
     * @return GetTestingTaskResponse
     */
    public function getTestingTask($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getTestingTaskWithOptions($request, $runtime);
    }

    /**
     * 查询工作空间。
     *
     * @remarks
     * 查询工作空间。
     *
     * @param request - GetWorkspaceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetWorkspaceResponse
     *
     * @param GetWorkspaceRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return GetWorkspaceResponse
     */
    public function getWorkspaceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->refreshRuntime) {
            @$query['RefreshRuntime'] = $request->refreshRuntime;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetWorkspace',
            'version' => '2026-11-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetWorkspaceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查询工作空间。
     *
     * @remarks
     * 查询工作空间。
     *
     * @param request - GetWorkspaceRequest
     *
     * @returns GetWorkspaceResponse
     *
     * @param GetWorkspaceRequest $request
     *
     * @return GetWorkspaceResponse
     */
    public function getWorkspace($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getWorkspaceWithOptions($request, $runtime);
    }

    /**
     * 分页查询功能点关联的设计用例.
     *
     * @remarks
     * 按已存储的明确设计关联查询功能点对应的有效当前用例版本。仅在关联版本和目标匹配时返回。
     *
     * @param tmpReq - ListFeatureDesignCasesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListFeatureDesignCasesResponse
     *
     * @param ListFeatureDesignCasesRequest $tmpReq
     * @param RuntimeOptions                $runtime
     *
     * @return ListFeatureDesignCasesResponse
     */
    public function listFeatureDesignCasesWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListFeatureDesignCasesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->testObjectRef) {
            $request->testObjectRefShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->testObjectRef, 'TestObjectRef', 'json');
        }

        $query = [];
        if (null !== $request->featureId) {
            @$query['FeatureId'] = $request->featureId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->testObjectRefShrink) {
            @$query['TestObjectRef'] = $request->testObjectRefShrink;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListFeatureDesignCases',
            'version' => '2026-11-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListFeatureDesignCasesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 分页查询功能点关联的设计用例.
     *
     * @remarks
     * 按已存储的明确设计关联查询功能点对应的有效当前用例版本。仅在关联版本和目标匹配时返回。
     *
     * @param request - ListFeatureDesignCasesRequest
     *
     * @returns ListFeatureDesignCasesResponse
     *
     * @param ListFeatureDesignCasesRequest $request
     *
     * @return ListFeatureDesignCasesResponse
     */
    public function listFeatureDesignCases($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listFeatureDesignCasesWithOptions($request, $runtime);
    }

    /**
     * 分页查询功能点关联的测试引用.
     *
     * @remarks
     * 按类型读取已确认的任务范围或执行报告中冻结的功能引用。仅限当前可见会话中的同对象、同目标类型记录。
     *
     * @param tmpReq - ListFeatureTestingReferencesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListFeatureTestingReferencesResponse
     *
     * @param ListFeatureTestingReferencesRequest $tmpReq
     * @param RuntimeOptions                      $runtime
     *
     * @return ListFeatureTestingReferencesResponse
     */
    public function listFeatureTestingReferencesWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListFeatureTestingReferencesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->testObjectRef) {
            $request->testObjectRefShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->testObjectRef, 'TestObjectRef', 'json');
        }

        $query = [];
        if (null !== $request->featureId) {
            @$query['FeatureId'] = $request->featureId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->referenceType) {
            @$query['ReferenceType'] = $request->referenceType;
        }

        if (null !== $request->testObjectRefShrink) {
            @$query['TestObjectRef'] = $request->testObjectRefShrink;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListFeatureTestingReferences',
            'version' => '2026-11-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListFeatureTestingReferencesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 分页查询功能点关联的测试引用.
     *
     * @remarks
     * 按类型读取已确认的任务范围或执行报告中冻结的功能引用。仅限当前可见会话中的同对象、同目标类型记录。
     *
     * @param request - ListFeatureTestingReferencesRequest
     *
     * @returns ListFeatureTestingReferencesResponse
     *
     * @param ListFeatureTestingReferencesRequest $request
     *
     * @return ListFeatureTestingReferencesResponse
     */
    public function listFeatureTestingReferences($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listFeatureTestingReferencesWithOptions($request, $runtime);
    }

    /**
     * 查询知识库列表。
     *
     * @remarks
     * 查询知识库列表。
     *
     * @param request - ListKnowledgeBasesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListKnowledgeBasesResponse
     *
     * @param ListKnowledgeBasesRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return ListKnowledgeBasesResponse
     */
    public function listKnowledgeBasesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->keyword) {
            @$query['Keyword'] = $request->keyword;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListKnowledgeBases',
            'version' => '2026-11-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListKnowledgeBasesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查询知识库列表。
     *
     * @remarks
     * 查询知识库列表。
     *
     * @param request - ListKnowledgeBasesRequest
     *
     * @returns ListKnowledgeBasesResponse
     *
     * @param ListKnowledgeBasesRequest $request
     *
     * @return ListKnowledgeBasesResponse
     */
    public function listKnowledgeBases($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listKnowledgeBasesWithOptions($request, $runtime);
    }

    /**
     * 查询知识文件列表。
     *
     * @remarks
     * 查询知识文件列表。
     *
     * @param request - ListKnowledgeFilesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListKnowledgeFilesResponse
     *
     * @param ListKnowledgeFilesRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return ListKnowledgeFilesResponse
     */
    public function listKnowledgeFilesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->directoryPath) {
            @$query['DirectoryPath'] = $request->directoryPath;
        }

        if (null !== $request->keyword) {
            @$query['Keyword'] = $request->keyword;
        }

        if (null !== $request->knowledgeBaseId) {
            @$query['KnowledgeBaseId'] = $request->knowledgeBaseId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListKnowledgeFiles',
            'version' => '2026-11-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListKnowledgeFilesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查询知识文件列表。
     *
     * @remarks
     * 查询知识文件列表。
     *
     * @param request - ListKnowledgeFilesRequest
     *
     * @returns ListKnowledgeFilesResponse
     *
     * @param ListKnowledgeFilesRequest $request
     *
     * @return ListKnowledgeFilesResponse
     */
    public function listKnowledgeFiles($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listKnowledgeFilesWithOptions($request, $runtime);
    }

    /**
     * 省略 NextToken 从最近一页开始。
     *
     * @remarks
     * 省略 NextToken 从最近一页开始。页内按时间顺序展示，下一页包含更早的消息。示例：传 WorkspaceId、SessionId、MaxResults=10，或从 GetSession.Data.NextToken 续页。InvalidParameter 时检查目标会话、游标及分页大小，失效后重新取首页。 凭证和 RAM 校验失败时检查签名和该 Action 的授权（Unauthenticated、Forbidden）。ResourceNotFound 时核对当前账号、空间和资源标识。 InvalidParameter 时核对必填项、类型和值域。
     *
     * @param request - ListSessionMessagesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListSessionMessagesResponse
     *
     * @param ListSessionMessagesRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return ListSessionMessagesResponse
     */
    public function listSessionMessagesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->sessionId) {
            @$query['SessionId'] = $request->sessionId;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListSessionMessages',
            'version' => '2026-11-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListSessionMessagesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 省略 NextToken 从最近一页开始。
     *
     * @remarks
     * 省略 NextToken 从最近一页开始。页内按时间顺序展示，下一页包含更早的消息。示例：传 WorkspaceId、SessionId、MaxResults=10，或从 GetSession.Data.NextToken 续页。InvalidParameter 时检查目标会话、游标及分页大小，失效后重新取首页。 凭证和 RAM 校验失败时检查签名和该 Action 的授权（Unauthenticated、Forbidden）。ResourceNotFound 时核对当前账号、空间和资源标识。 InvalidParameter 时核对必填项、类型和值域。
     *
     * @param request - ListSessionMessagesRequest
     *
     * @returns ListSessionMessagesResponse
     *
     * @param ListSessionMessagesRequest $request
     *
     * @return ListSessionMessagesResponse
     */
    public function listSessionMessages($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listSessionMessagesWithOptions($request, $runtime);
    }

    /**
     * 按归档状态或标题关键字分页列出会话。
     *
     * @remarks
     * 按归档状态或标题关键字分页列出会话。示例：用 WorkspaceId、Archived=true、MaxResults=10 获取归档首页。HasMore 为 true 时携带其 NextToken 和原筛选条件。游标无效或过期返回 InvalidParameter，请从相同筛选的首页重新开始。 凭证和 RAM 校验失败时检查签名和该 Action 的授权（Unauthenticated、Forbidden）。ResourceNotFound 时核对当前账号、空间和资源标识。 InvalidParameter 时核对必填项、类型和值域。
     *
     * @param request - ListSessionsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListSessionsResponse
     *
     * @param ListSessionsRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return ListSessionsResponse
     */
    public function listSessionsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->archived) {
            @$query['Archived'] = $request->archived;
        }

        if (null !== $request->keyword) {
            @$query['Keyword'] = $request->keyword;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListSessions',
            'version' => '2026-11-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListSessionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 按归档状态或标题关键字分页列出会话。
     *
     * @remarks
     * 按归档状态或标题关键字分页列出会话。示例：用 WorkspaceId、Archived=true、MaxResults=10 获取归档首页。HasMore 为 true 时携带其 NextToken 和原筛选条件。游标无效或过期返回 InvalidParameter，请从相同筛选的首页重新开始。 凭证和 RAM 校验失败时检查签名和该 Action 的授权（Unauthenticated、Forbidden）。ResourceNotFound 时核对当前账号、空间和资源标识。 InvalidParameter 时核对必填项、类型和值域。
     *
     * @param request - ListSessionsRequest
     *
     * @returns ListSessionsResponse
     *
     * @param ListSessionsRequest $request
     *
     * @return ListSessionsResponse
     */
    public function listSessions($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listSessionsWithOptions($request, $runtime);
    }

    /**
     * 分页查询测试对象的用例集.
     *
     * @remarks
     * 分页读取对象管理用例集及当前可见成员数。CaseSetId 可用于筛选 ListTestObjectCases。
     *
     * @param tmpReq - ListTestObjectCaseSetsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListTestObjectCaseSetsResponse
     *
     * @param ListTestObjectCaseSetsRequest $tmpReq
     * @param RuntimeOptions                $runtime
     *
     * @return ListTestObjectCaseSetsResponse
     */
    public function listTestObjectCaseSetsWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListTestObjectCaseSetsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->testObjectRef) {
            $request->testObjectRefShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->testObjectRef, 'TestObjectRef', 'json');
        }

        $query = [];
        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->testObjectRefShrink) {
            @$query['TestObjectRef'] = $request->testObjectRefShrink;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListTestObjectCaseSets',
            'version' => '2026-11-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListTestObjectCaseSetsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 分页查询测试对象的用例集.
     *
     * @remarks
     * 分页读取对象管理用例集及当前可见成员数。CaseSetId 可用于筛选 ListTestObjectCases。
     *
     * @param request - ListTestObjectCaseSetsRequest
     *
     * @returns ListTestObjectCaseSetsResponse
     *
     * @param ListTestObjectCaseSetsRequest $request
     *
     * @return ListTestObjectCaseSetsResponse
     */
    public function listTestObjectCaseSets($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listTestObjectCaseSetsWithOptions($request, $runtime);
    }

    /**
     * 分页查询测试对象的用例.
     *
     * @remarks
     * 分页读取对象或指定用例集中的当前固定版本引用；CaseId、CaseVersion、ContentDigest 可传给 GetTestObjectCase。
     *
     * @param tmpReq - ListTestObjectCasesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListTestObjectCasesResponse
     *
     * @param ListTestObjectCasesRequest $tmpReq
     * @param RuntimeOptions             $runtime
     *
     * @return ListTestObjectCasesResponse
     */
    public function listTestObjectCasesWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListTestObjectCasesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->testObjectRef) {
            $request->testObjectRefShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->testObjectRef, 'TestObjectRef', 'json');
        }

        $query = [];
        if (null !== $request->caseSetId) {
            @$query['CaseSetId'] = $request->caseSetId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->testObjectRefShrink) {
            @$query['TestObjectRef'] = $request->testObjectRefShrink;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListTestObjectCases',
            'version' => '2026-11-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListTestObjectCasesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 分页查询测试对象的用例.
     *
     * @remarks
     * 分页读取对象或指定用例集中的当前固定版本引用；CaseId、CaseVersion、ContentDigest 可传给 GetTestObjectCase。
     *
     * @param request - ListTestObjectCasesRequest
     *
     * @returns ListTestObjectCasesResponse
     *
     * @param ListTestObjectCasesRequest $request
     *
     * @return ListTestObjectCasesResponse
     */
    public function listTestObjectCases($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listTestObjectCasesWithOptions($request, $runtime);
    }

    /**
     * 分页查询测试对象的功能目录.
     *
     * @remarks
     * 按对象类型分页读取模块层级、功能修订与适用目标。FeatureMapStatus 返回地图可用性和新鲜度，missing 时仍可查询独立功能目录。
     *
     * @param tmpReq - ListTestObjectFeaturesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListTestObjectFeaturesResponse
     *
     * @param ListTestObjectFeaturesRequest $tmpReq
     * @param RuntimeOptions                $runtime
     *
     * @return ListTestObjectFeaturesResponse
     */
    public function listTestObjectFeaturesWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListTestObjectFeaturesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->testObjectRef) {
            $request->testObjectRefShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->testObjectRef, 'TestObjectRef', 'json');
        }

        $query = [];
        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->moduleId) {
            @$query['ModuleId'] = $request->moduleId;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->targetId) {
            @$query['TargetId'] = $request->targetId;
        }

        if (null !== $request->testObjectRefShrink) {
            @$query['TestObjectRef'] = $request->testObjectRefShrink;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListTestObjectFeatures',
            'version' => '2026-11-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListTestObjectFeaturesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 分页查询测试对象的功能目录.
     *
     * @remarks
     * 按对象类型分页读取模块层级、功能修订与适用目标。FeatureMapStatus 返回地图可用性和新鲜度，missing 时仍可查询独立功能目录。
     *
     * @param request - ListTestObjectFeaturesRequest
     *
     * @returns ListTestObjectFeaturesResponse
     *
     * @param ListTestObjectFeaturesRequest $request
     *
     * @return ListTestObjectFeaturesResponse
     */
    public function listTestObjectFeatures($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listTestObjectFeaturesWithOptions($request, $runtime);
    }

    /**
     * 查询工作空间中的测试对象及智能体快照。
     *
     * @remarks
     * 查询工作空间中的测试对象及智能体快照。可按引用类型、对象类型或关键词筛选，返回的 TestObjectRef 可直接传给 GetTestObject。
     *
     * @param request - ListTestObjectsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListTestObjectsResponse
     *
     * @param ListTestObjectsRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return ListTestObjectsResponse
     */
    public function listTestObjectsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->keyword) {
            @$query['Keyword'] = $request->keyword;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->objectType) {
            @$query['ObjectType'] = $request->objectType;
        }

        if (null !== $request->refType) {
            @$query['RefType'] = $request->refType;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListTestObjects',
            'version' => '2026-11-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListTestObjectsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查询工作空间中的测试对象及智能体快照。
     *
     * @remarks
     * 查询工作空间中的测试对象及智能体快照。可按引用类型、对象类型或关键词筛选，返回的 TestObjectRef 可直接传给 GetTestObject。
     *
     * @param request - ListTestObjectsRequest
     *
     * @returns ListTestObjectsResponse
     *
     * @param ListTestObjectsRequest $request
     *
     * @return ListTestObjectsResponse
     */
    public function listTestObjects($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listTestObjectsWithOptions($request, $runtime);
    }

    /**
     * 查询当前阿里云主账号可用的 ATS 工作空间.
     *
     * @remarks
     * 分页列出当前云账号有权访问的 ATS 工作空间，首次查询省略 NextToken。
     *
     * @param request - ListWorkspacesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListWorkspacesResponse
     *
     * @param ListWorkspacesRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return ListWorkspacesResponse
     */
    public function listWorkspacesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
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
            'action' => 'ListWorkspaces',
            'version' => '2026-11-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListWorkspacesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查询当前阿里云主账号可用的 ATS 工作空间.
     *
     * @remarks
     * 分页列出当前云账号有权访问的 ATS 工作空间，首次查询省略 NextToken。
     *
     * @param request - ListWorkspacesRequest
     *
     * @returns ListWorkspacesResponse
     *
     * @param ListWorkspacesRequest $request
     *
     * @return ListWorkspacesResponse
     */
    public function listWorkspaces($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listWorkspacesWithOptions($request, $runtime);
    }

    /**
     * 在已有 SessionId 中提交一轮并接收 SSE。
     *
     * @remarks
     * 在已有 SessionId 中提交一轮并接收 SSE。Message 和 Resume 恰选一项。每个新问题或中断回复先生成并保存新的 RunId。重试复用原 RunId 和完整输入。示例：传入 WorkspaceId、SessionId、RunId 和 Message={"Text":"生成登录测试用例"}。此权限涵盖已启用的资源准备、材料采用、用例生成和测试编排。IdempotencyConflict 时核对原请求。SessionBusy 时查询 ActiveRunId。SessionArchived 时按需取消归档。InterruptExpired 或 ScopeChanged 时重新读取 PendingInterrupt。 建流前的错误按 POP 业务错误返回。收到心跳仅保持连接。RUN_FINISHED 或 RUN_ERROR 才表示业务终态。此前 EOF 用最后处理的 Sequence 调 GetSessionRunEventStream。EventCursorExpired 或 CUSTOM/ats.snapshot_required 时用 GetSession 指定同一 RunId 替换快照。该轮仍活跃则传 RequestedRun.LastSequence 续读。快照仍返回 PayloadTooLarge 时减小 MessageLimit。最小页仍超限时向调用方报告并保留 RequestId。 凭证和 RAM 校验失败时检查签名和该 Action 的授权（Unauthenticated、Forbidden）。ResourceNotFound 时核对当前账号、空间和资源标识。 InvalidParameter 时核对必填项、类型和值域。
     *
     * @param tmpReq - StartSessionRunRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StartSessionRunResponse
     *
     * @param StartSessionRunRequest $tmpReq
     * @param RuntimeOptions         $runtime
     *
     * @return StartSessionRunResponse
     */
    public function startSessionRunWithSSE($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new StartSessionRunShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->message) {
            $request->messageShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->message, 'Message', 'json');
        }

        if (null !== $tmpReq->resources) {
            $request->resourcesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->resources, 'Resources', 'json');
        }

        if (null !== $tmpReq->resume) {
            $request->resumeShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->resume, 'Resume', 'json');
        }

        $query = [];
        if (null !== $request->resourcesShrink) {
            @$query['Resources'] = $request->resourcesShrink;
        }

        if (null !== $request->resumeShrink) {
            @$query['Resume'] = $request->resumeShrink;
        }

        if (null !== $request->runId) {
            @$query['RunId'] = $request->runId;
        }

        if (null !== $request->sessionId) {
            @$query['SessionId'] = $request->sessionId;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $body = [];
        if (null !== $request->messageShrink) {
            @$body['Message'] = $request->messageShrink;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'StartSessionRun',
            'version' => '2026-11-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);
        $sseResp = $this->callSSEApi($params, $req, $runtime);

        foreach ($sseResp as $resp) {
            if (null !== $resp->event && null !== $resp->event->data) {
                $data = json_decode($resp->event->data, true);

                yield StartSessionRunResponse::fromMap([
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
     * 在已有 SessionId 中提交一轮并接收 SSE。
     *
     * @remarks
     * 在已有 SessionId 中提交一轮并接收 SSE。Message 和 Resume 恰选一项。每个新问题或中断回复先生成并保存新的 RunId。重试复用原 RunId 和完整输入。示例：传入 WorkspaceId、SessionId、RunId 和 Message={"Text":"生成登录测试用例"}。此权限涵盖已启用的资源准备、材料采用、用例生成和测试编排。IdempotencyConflict 时核对原请求。SessionBusy 时查询 ActiveRunId。SessionArchived 时按需取消归档。InterruptExpired 或 ScopeChanged 时重新读取 PendingInterrupt。 建流前的错误按 POP 业务错误返回。收到心跳仅保持连接。RUN_FINISHED 或 RUN_ERROR 才表示业务终态。此前 EOF 用最后处理的 Sequence 调 GetSessionRunEventStream。EventCursorExpired 或 CUSTOM/ats.snapshot_required 时用 GetSession 指定同一 RunId 替换快照。该轮仍活跃则传 RequestedRun.LastSequence 续读。快照仍返回 PayloadTooLarge 时减小 MessageLimit。最小页仍超限时向调用方报告并保留 RequestId。 凭证和 RAM 校验失败时检查签名和该 Action 的授权（Unauthenticated、Forbidden）。ResourceNotFound 时核对当前账号、空间和资源标识。 InvalidParameter 时核对必填项、类型和值域。
     *
     * @param tmpReq - StartSessionRunRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StartSessionRunResponse
     *
     * @param StartSessionRunRequest $tmpReq
     * @param RuntimeOptions         $runtime
     *
     * @return StartSessionRunResponse
     */
    public function startSessionRunWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new StartSessionRunShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->message) {
            $request->messageShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->message, 'Message', 'json');
        }

        if (null !== $tmpReq->resources) {
            $request->resourcesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->resources, 'Resources', 'json');
        }

        if (null !== $tmpReq->resume) {
            $request->resumeShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->resume, 'Resume', 'json');
        }

        $query = [];
        if (null !== $request->resourcesShrink) {
            @$query['Resources'] = $request->resourcesShrink;
        }

        if (null !== $request->resumeShrink) {
            @$query['Resume'] = $request->resumeShrink;
        }

        if (null !== $request->runId) {
            @$query['RunId'] = $request->runId;
        }

        if (null !== $request->sessionId) {
            @$query['SessionId'] = $request->sessionId;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $body = [];
        if (null !== $request->messageShrink) {
            @$body['Message'] = $request->messageShrink;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'StartSessionRun',
            'version' => '2026-11-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return StartSessionRunResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 在已有 SessionId 中提交一轮并接收 SSE。
     *
     * @remarks
     * 在已有 SessionId 中提交一轮并接收 SSE。Message 和 Resume 恰选一项。每个新问题或中断回复先生成并保存新的 RunId。重试复用原 RunId 和完整输入。示例：传入 WorkspaceId、SessionId、RunId 和 Message={"Text":"生成登录测试用例"}。此权限涵盖已启用的资源准备、材料采用、用例生成和测试编排。IdempotencyConflict 时核对原请求。SessionBusy 时查询 ActiveRunId。SessionArchived 时按需取消归档。InterruptExpired 或 ScopeChanged 时重新读取 PendingInterrupt。 建流前的错误按 POP 业务错误返回。收到心跳仅保持连接。RUN_FINISHED 或 RUN_ERROR 才表示业务终态。此前 EOF 用最后处理的 Sequence 调 GetSessionRunEventStream。EventCursorExpired 或 CUSTOM/ats.snapshot_required 时用 GetSession 指定同一 RunId 替换快照。该轮仍活跃则传 RequestedRun.LastSequence 续读。快照仍返回 PayloadTooLarge 时减小 MessageLimit。最小页仍超限时向调用方报告并保留 RequestId。 凭证和 RAM 校验失败时检查签名和该 Action 的授权（Unauthenticated、Forbidden）。ResourceNotFound 时核对当前账号、空间和资源标识。 InvalidParameter 时核对必填项、类型和值域。
     *
     * @param request - StartSessionRunRequest
     *
     * @returns StartSessionRunResponse
     *
     * @param StartSessionRunRequest $request
     *
     * @return StartSessionRunResponse
     */
    public function startSessionRun($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->startSessionRunWithOptions($request, $runtime);
    }

    /**
     * 向当前仍接受补充的 RunId 提交用户消息和可选知识引用，返回 JSON 回执。
     *
     * @remarks
     * 向当前仍接受补充的 RunId 提交用户消息和可选知识引用，返回 JSON 回执。每条补充由调用方分配 InputId，响应丢失时复用原 RunId、InputId 和全部输入原样重试。accepted 表示已受理。通过 GetSession、ListSessionMessages 或原轮 MESSAGES_SNAPSHOT 读取后续状态。IdempotencyConflict 时核对原始标识和内容。RunNotAcceptingInput 时刷新轮次并保留草稿。InputCapacityExceeded 时等待队列有空位再原样提交。CapabilityUnavailable 或 DependencyUnavailable 时查询当前能力。Forbidden 时核对此 Action 的 RAM 权限和工作空间授权。InvalidParameter 时核对字段、长度和知识引用。
     *
     * @param tmpReq - SubmitSessionRunInputRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SubmitSessionRunInputResponse
     *
     * @param SubmitSessionRunInputRequest $tmpReq
     * @param RuntimeOptions               $runtime
     *
     * @return SubmitSessionRunInputResponse
     */
    public function submitSessionRunInputWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new SubmitSessionRunInputShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->knowledgeRefs) {
            $request->knowledgeRefsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->knowledgeRefs, 'KnowledgeRefs', 'json');
        }

        if (null !== $tmpReq->message) {
            $request->messageShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->message, 'Message', 'json');
        }

        $query = [];
        if (null !== $request->inputId) {
            @$query['InputId'] = $request->inputId;
        }

        if (null !== $request->knowledgeRefsShrink) {
            @$query['KnowledgeRefs'] = $request->knowledgeRefsShrink;
        }

        if (null !== $request->messageShrink) {
            @$query['Message'] = $request->messageShrink;
        }

        if (null !== $request->runId) {
            @$query['RunId'] = $request->runId;
        }

        if (null !== $request->sessionId) {
            @$query['SessionId'] = $request->sessionId;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SubmitSessionRunInput',
            'version' => '2026-11-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SubmitSessionRunInputResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 向当前仍接受补充的 RunId 提交用户消息和可选知识引用，返回 JSON 回执。
     *
     * @remarks
     * 向当前仍接受补充的 RunId 提交用户消息和可选知识引用，返回 JSON 回执。每条补充由调用方分配 InputId，响应丢失时复用原 RunId、InputId 和全部输入原样重试。accepted 表示已受理。通过 GetSession、ListSessionMessages 或原轮 MESSAGES_SNAPSHOT 读取后续状态。IdempotencyConflict 时核对原始标识和内容。RunNotAcceptingInput 时刷新轮次并保留草稿。InputCapacityExceeded 时等待队列有空位再原样提交。CapabilityUnavailable 或 DependencyUnavailable 时查询当前能力。Forbidden 时核对此 Action 的 RAM 权限和工作空间授权。InvalidParameter 时核对字段、长度和知识引用。
     *
     * @param request - SubmitSessionRunInputRequest
     *
     * @returns SubmitSessionRunInputResponse
     *
     * @param SubmitSessionRunInputRequest $request
     *
     * @return SubmitSessionRunInputResponse
     */
    public function submitSessionRunInput($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->submitSessionRunInputWithOptions($request, $runtime);
    }

    /**
     * 单次更新 Title 或 Archived，恰选一项。
     *
     * @remarks
     * 单次更新 Title 或 Archived，恰选一项。归档与取消归档须同时提供当前 ExpectedLifecycleETag。返回更新后的元数据。示例：以 GetSession 的 LifecycleETag 和 Archived=true 归档。重命名仅传 Title 和资源标识。InvalidParameter 时检查互斥和条件字段。RevisionConflict（412）时刷新并核对状态后再提交。SessionBusy（409）时等待会话及关联任务空闲。SessionActivityUnknown（409）时刷新关联任务状态后重试。 凭证和 RAM 校验失败时检查签名和该 Action 的授权（Unauthenticated、Forbidden）。ResourceNotFound 时核对当前账号、空间和资源标识。 InvalidParameter 时核对必填项、类型和值域。
     *
     * @param request - UpdateSessionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateSessionResponse
     *
     * @param UpdateSessionRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return UpdateSessionResponse
     */
    public function updateSessionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->archived) {
            @$query['Archived'] = $request->archived;
        }

        if (null !== $request->expectedLifecycleETag) {
            @$query['ExpectedLifecycleETag'] = $request->expectedLifecycleETag;
        }

        if (null !== $request->sessionId) {
            @$query['SessionId'] = $request->sessionId;
        }

        if (null !== $request->title) {
            @$query['Title'] = $request->title;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateSession',
            'version' => '2026-11-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateSessionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 单次更新 Title 或 Archived，恰选一项。
     *
     * @remarks
     * 单次更新 Title 或 Archived，恰选一项。归档与取消归档须同时提供当前 ExpectedLifecycleETag。返回更新后的元数据。示例：以 GetSession 的 LifecycleETag 和 Archived=true 归档。重命名仅传 Title 和资源标识。InvalidParameter 时检查互斥和条件字段。RevisionConflict（412）时刷新并核对状态后再提交。SessionBusy（409）时等待会话及关联任务空闲。SessionActivityUnknown（409）时刷新关联任务状态后重试。 凭证和 RAM 校验失败时检查签名和该 Action 的授权（Unauthenticated、Forbidden）。ResourceNotFound 时核对当前账号、空间和资源标识。 InvalidParameter 时核对必填项、类型和值域。
     *
     * @param request - UpdateSessionRequest
     *
     * @returns UpdateSessionResponse
     *
     * @param UpdateSessionRequest $request
     *
     * @return UpdateSessionResponse
     */
    public function updateSession($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateSessionWithOptions($request, $runtime);
    }
}
