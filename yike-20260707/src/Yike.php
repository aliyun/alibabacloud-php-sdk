<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Yike\V20260707;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\Yike\V20260707\Models\AddProjectMembersRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\AddProjectMembersResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\BatchGetMediasRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\BatchGetMediasResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\BatchGetVideoCharacterReplaceJobsRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\BatchGetVideoCharacterReplaceJobsResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\CancelGenerationJobRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\CancelGenerationJobResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\CreateAssetCategoryRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\CreateAssetCategoryResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\CreateInfiniteCanvasRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\CreateInfiniteCanvasResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\CreateOssUploadRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\CreateOssUploadResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\CreateProjectRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\CreateProjectResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\CreateStoryboardRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\CreateStoryboardResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\CreateUploadMediaRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\CreateUploadMediaResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\CreateWorkspaceRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\CreateWorkspaceResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\DeleteAssetCategoryRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\DeleteAssetCategoryResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\DeleteInfiniteCanvasRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\DeleteInfiniteCanvasResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\DeleteMediasRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\DeleteMediasResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\DeleteProjectRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\DeleteProjectResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\GenerateYikeLoginTokenRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\GenerateYikeLoginTokenResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\GetAgentJobRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\GetAgentJobResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\GetAIAppJobRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\GetAIAppJobResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\GetAssetCategoryRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\GetAssetCategoryResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\GetImageGenerationJobRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\GetImageGenerationJobResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\GetInfiniteCanvasRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\GetInfiniteCanvasResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\GetMediaComprehensionJobRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\GetMediaComprehensionJobResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\GetMediaRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\GetMediaResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\GetMontageJobRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\GetMontageJobResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\GetProjectRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\GetProjectResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\GetStoryboardRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\GetStoryboardResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\GetStoryboardTaskStatusRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\GetStoryboardTaskStatusResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\GetVideoCharacterReplaceJobRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\GetVideoCharacterReplaceJobResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\GetVideoCreativeGenerationJobRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\GetVideoCreativeGenerationJobResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\GetVideoDetextJobRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\GetVideoDetextJobResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\GetVideoEnhanceJobRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\GetVideoEnhanceJobResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\GetVideoGenerationJobRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\GetVideoGenerationJobResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\GetVideoRemakeRenderJobRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\GetVideoRemakeRenderJobResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\GetVideoTranslationJobRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\GetVideoTranslationJobResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\GetYikeAccountCreditRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\GetYikeAccountCreditResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\GetYikeJobCreditRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\GetYikeJobCreditResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\ImportMediaRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\ImportMediaResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\ListAssetCategoriesRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\ListAssetCategoriesResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\ListInfiniteCanvasesRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\ListInfiniteCanvasesResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\ListMediaFoldersRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\ListMediaFoldersResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\ListProjectsRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\ListProjectsResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\ListWorkspacesRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\ListWorkspacesResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\PrecheckVideoCharacterReplaceJobRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\PrecheckVideoCharacterReplaceJobResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\SearchMediaRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\SearchMediaResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\SubmitAgentJobRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\SubmitAgentJobResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\SubmitAIAppJobRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\SubmitAIAppJobResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\SubmitImageGenerationJobRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\SubmitImageGenerationJobResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\SubmitMediaComprehensionJobRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\SubmitMediaComprehensionJobResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\SubmitMontageJobRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\SubmitMontageJobResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\SubmitStoryboardComposeRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\SubmitStoryboardComposeResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\SubmitStoryboardMaterialGenerateRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\SubmitStoryboardMaterialGenerateResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\SubmitStoryboardScriptGenerateRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\SubmitStoryboardScriptGenerateResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\SubmitStoryboardShotGenerateRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\SubmitStoryboardShotGenerateResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\SubmitVideoCharacterReplaceJobRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\SubmitVideoCharacterReplaceJobResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\SubmitVideoCreativeGenerationJobRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\SubmitVideoCreativeGenerationJobResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\SubmitVideoDetextJobRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\SubmitVideoDetextJobResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\SubmitVideoEnhanceJobRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\SubmitVideoEnhanceJobResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\SubmitVideoGenerationJobRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\SubmitVideoGenerationJobResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\SubmitVideoRemakeRenderJobRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\SubmitVideoRemakeRenderJobResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\SubmitVideoTranslationJobRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\SubmitVideoTranslationJobResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\UpdateAssetCategoryRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\UpdateAssetCategoryResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\UpdateInfiniteCanvasRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\UpdateInfiniteCanvasResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\UpdateMediaRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\UpdateMediaResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\UpdateProjectRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\UpdateProjectResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\UpdateStoryboardMaterialRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\UpdateStoryboardMaterialResponse;
use AlibabaCloud\SDK\Yike\V20260707\Models\UpdateStoryboardShotRequest;
use AlibabaCloud\SDK\Yike\V20260707\Models\UpdateStoryboardShotResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class Yike extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'Yike';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('yike', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * Adds members to a project.
     *
     * @remarks
     * Adds users under the same Alibaba Cloud account to a specified project in the default workspace of the Alibaba Cloud account, and grants the Edit permission by default. ProjectId specifies the project ID. YikeUserIds specifies a comma-separated list of Yike user IDs, which are not Alibaba Cloud UIDs. Currently, only the default workspace of the Alibaba Cloud account is supported, and projects in newly created workspaces are not supported. This operation follows the behavior of the original member API operation: adding an existing member resets the project permissions. Regular members are assigned the Edit permission, and SuperAdmins of the default workspace retain the Manage permission. Only Alibaba Cloud accounts that have activated ProductionOpenAPI are supported. Default Alibaba Cloud account projects (pd_Alibaba Cloud account ID) are not supported.
     *
     * @param request - AddProjectMembersRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddProjectMembersResponse
     *
     * @param AddProjectMembersRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return AddProjectMembersResponse
     */
    public function addProjectMembersWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->projectId) {
            @$query['ProjectId'] = $request->projectId;
        }

        if (null !== $request->yikeUserIds) {
            @$query['YikeUserIds'] = $request->yikeUserIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AddProjectMembers',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddProjectMembersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds members to a project.
     *
     * @remarks
     * Adds users under the same Alibaba Cloud account to a specified project in the default workspace of the Alibaba Cloud account, and grants the Edit permission by default. ProjectId specifies the project ID. YikeUserIds specifies a comma-separated list of Yike user IDs, which are not Alibaba Cloud UIDs. Currently, only the default workspace of the Alibaba Cloud account is supported, and projects in newly created workspaces are not supported. This operation follows the behavior of the original member API operation: adding an existing member resets the project permissions. Regular members are assigned the Edit permission, and SuperAdmins of the default workspace retain the Manage permission. Only Alibaba Cloud accounts that have activated ProductionOpenAPI are supported. Default Alibaba Cloud account projects (pd_Alibaba Cloud account ID) are not supported.
     *
     * @param request - AddProjectMembersRequest
     *
     * @returns AddProjectMembersResponse
     *
     * @param AddProjectMembersRequest $request
     *
     * @return AddProjectMembersResponse
     */
    public function addProjectMembers($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addProjectMembersWithOptions($request, $runtime);
    }

    /**
     * Retrieves the information of multiple media assets.
     *
     * @remarks
     * ## Request description
     * This API operation queries media asset content understanding jobs.
     *
     * @param request - BatchGetMediasRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns BatchGetMediasResponse
     *
     * @param BatchGetMediasRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return BatchGetMediasResponse
     */
    public function batchGetMediasWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->authTimeout) {
            @$query['AuthTimeout'] = $request->authTimeout;
        }

        if (null !== $request->bizConfig) {
            @$query['BizConfig'] = $request->bizConfig;
        }

        if (null !== $request->isPublicAsset) {
            @$query['IsPublicAsset'] = $request->isPublicAsset;
        }

        if (null !== $request->mediaIds) {
            @$query['MediaIds'] = $request->mediaIds;
        }

        if (null !== $request->projectId) {
            @$query['ProjectId'] = $request->projectId;
        }

        if (null !== $request->referenceIds) {
            @$query['ReferenceIds'] = $request->referenceIds;
        }

        if (null !== $request->returnDynamicMeta) {
            @$query['ReturnDynamicMeta'] = $request->returnDynamicMeta;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'BatchGetMedias',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return BatchGetMediasResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the information of multiple media assets.
     *
     * @remarks
     * ## Request description
     * This API operation queries media asset content understanding jobs.
     *
     * @param request - BatchGetMediasRequest
     *
     * @returns BatchGetMediasResponse
     *
     * @param BatchGetMediasRequest $request
     *
     * @return BatchGetMediasResponse
     */
    public function batchGetMedias($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->batchGetMediasWithOptions($request, $runtime);
    }

    /**
     * Queries multiple video character replacement jobs.
     *
     * @remarks
     * Queries the status and results of multiple video character replacement jobs. JobIds is a comma-separated string of job IDs. The response includes a JobList. The input parameters for each job are located in the AppInputConfig field. For the single query operation GetVideoCharacterReplaceJob, the corresponding field is AppParams. When the Status is Finished, you can retrieve the output media assets from the Result field.
     *
     * @param request - BatchGetVideoCharacterReplaceJobsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns BatchGetVideoCharacterReplaceJobsResponse
     *
     * @param BatchGetVideoCharacterReplaceJobsRequest $request
     * @param RuntimeOptions                           $runtime
     *
     * @return BatchGetVideoCharacterReplaceJobsResponse
     */
    public function batchGetVideoCharacterReplaceJobsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->jobIds) {
            @$query['JobIds'] = $request->jobIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'BatchGetVideoCharacterReplaceJobs',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return BatchGetVideoCharacterReplaceJobsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries multiple video character replacement jobs.
     *
     * @remarks
     * Queries the status and results of multiple video character replacement jobs. JobIds is a comma-separated string of job IDs. The response includes a JobList. The input parameters for each job are located in the AppInputConfig field. For the single query operation GetVideoCharacterReplaceJob, the corresponding field is AppParams. When the Status is Finished, you can retrieve the output media assets from the Result field.
     *
     * @param request - BatchGetVideoCharacterReplaceJobsRequest
     *
     * @returns BatchGetVideoCharacterReplaceJobsResponse
     *
     * @param BatchGetVideoCharacterReplaceJobsRequest $request
     *
     * @return BatchGetVideoCharacterReplaceJobsResponse
     */
    public function batchGetVideoCharacterReplaceJobs($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->batchGetVideoCharacterReplaceJobsWithOptions($request, $runtime);
    }

    /**
     * Cancels a generation task.
     *
     * @param request - CancelGenerationJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CancelGenerationJobResponse
     *
     * @param CancelGenerationJobRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return CancelGenerationJobResponse
     */
    public function cancelGenerationJobWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->jobId) {
            @$query['JobId'] = $request->jobId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CancelGenerationJob',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CancelGenerationJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Cancels a generation task.
     *
     * @param request - CancelGenerationJobRequest
     *
     * @returns CancelGenerationJobResponse
     *
     * @param CancelGenerationJobRequest $request
     *
     * @return CancelGenerationJobResponse
     */
    public function cancelGenerationJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->cancelGenerationJobWithOptions($request, $runtime);
    }

    /**
     * Creates a media asset category.
     *
     * @remarks
     * Categories support up to three levels of hierarchy, and each level supports up to 100 subcategories.
     *
     * @param request - CreateAssetCategoryRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAssetCategoryResponse
     *
     * @param CreateAssetCategoryRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return CreateAssetCategoryResponse
     */
    public function createAssetCategoryWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->categoryName) {
            @$query['CategoryName'] = $request->categoryName;
        }

        if (null !== $request->parentId) {
            @$query['ParentId'] = $request->parentId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateAssetCategory',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateAssetCategoryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a media asset category.
     *
     * @remarks
     * Categories support up to three levels of hierarchy, and each level supports up to 100 subcategories.
     *
     * @param request - CreateAssetCategoryRequest
     *
     * @returns CreateAssetCategoryResponse
     *
     * @param CreateAssetCategoryRequest $request
     *
     * @return CreateAssetCategoryResponse
     */
    public function createAssetCategory($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createAssetCategoryWithOptions($request, $runtime);
    }

    /**
     * Creates an infinite canvas.
     *
     * @remarks
     * ## Request description
     * This API queries media asset content understanding jobs.
     *
     * @param request - CreateInfiniteCanvasRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateInfiniteCanvasResponse
     *
     * @param CreateInfiniteCanvasRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return CreateInfiniteCanvasResponse
     */
    public function createInfiniteCanvasWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->coverUrl) {
            @$query['CoverUrl'] = $request->coverUrl;
        }

        if (null !== $request->productionId) {
            @$query['ProductionId'] = $request->productionId;
        }

        if (null !== $request->projectId) {
            @$query['ProjectId'] = $request->projectId;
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
            'action' => 'CreateInfiniteCanvas',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateInfiniteCanvasResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an infinite canvas.
     *
     * @remarks
     * ## Request description
     * This API queries media asset content understanding jobs.
     *
     * @param request - CreateInfiniteCanvasRequest
     *
     * @returns CreateInfiniteCanvasResponse
     *
     * @param CreateInfiniteCanvasRequest $request
     *
     * @return CreateInfiniteCanvasResponse
     */
    public function createInfiniteCanvas($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createInfiniteCanvasWithOptions($request, $runtime);
    }

    /**
     * Generates Object Storage Service (OSS) upload credentials for client-side direct upload without registering media assets or creating media asset records.
     *
     * @remarks
     * ## Request description
     * - This operation generates temporary OSS upload credentials to allow clients to upload files directly to a specified OSS bucket.
     * - The FileExt parameter is required. It specifies the extension of the file to upload, such as mp4 or wav. Do not include a period.
     * - The FileType parameter is optional. The default value is Media. It affects the path segment in the returned ObjectKey.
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
        if (null !== $request->bizConfig) {
            @$query['BizConfig'] = $request->bizConfig;
        }

        if (null !== $request->credentialType) {
            @$query['CredentialType'] = $request->credentialType;
        }

        if (null !== $request->fileExt) {
            @$query['FileExt'] = $request->fileExt;
        }

        if (null !== $request->fileType) {
            @$query['FileType'] = $request->fileType;
        }

        if (null !== $request->targetBucket) {
            @$query['TargetBucket'] = $request->targetBucket;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateOssUpload',
            'version' => '2026-07-07',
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
     * Generates Object Storage Service (OSS) upload credentials for client-side direct upload without registering media assets or creating media asset records.
     *
     * @remarks
     * ## Request description
     * - This operation generates temporary OSS upload credentials to allow clients to upload files directly to a specified OSS bucket.
     * - The FileExt parameter is required. It specifies the extension of the file to upload, such as mp4 or wav. Do not include a period.
     * - The FileType parameter is optional. The default value is Media. It affects the path segment in the returned ObjectKey.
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
     * Creates a project.
     *
     * @remarks
     * Creates a project in a specified workspace and returns the project ID. If WorkspaceId is not specified, the default workspace of the current account is used. After the project is created, you can call GetProject to query the details or call ListProjects to list projects.
     *
     * @param request - CreateProjectRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateProjectResponse
     *
     * @param CreateProjectRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return CreateProjectResponse
     */
    public function createProjectWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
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
            'action' => 'CreateProject',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateProjectResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a project.
     *
     * @remarks
     * Creates a project in a specified workspace and returns the project ID. If WorkspaceId is not specified, the default workspace of the current account is used. After the project is created, you can call GetProject to query the details or call ListProjects to list projects.
     *
     * @param request - CreateProjectRequest
     *
     * @returns CreateProjectResponse
     *
     * @param CreateProjectRequest $request
     *
     * @return CreateProjectResponse
     */
    public function createProject($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createProjectWithOptions($request, $runtime);
    }

    /**
     * Creates a storyboard and saves it to the database. A storyboard serves as a container for the entire video production workflow, storing basic information such as the type, name, resolution, aspect ratio, style, and description, along with material lists, shot lists, and status nodes for script generation and final video synthesis. Upon successful creation, a storyboard ID is returned as the unique credential for all subsequent operations, including script generation, shot generation, synthesis, and querying.
     *
     * @param request - CreateStoryboardRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateStoryboardResponse
     *
     * @param CreateStoryboardRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return CreateStoryboardResponse
     */
    public function createStoryboardWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->aspectRatio) {
            @$query['AspectRatio'] = $request->aspectRatio;
        }

        if (null !== $request->customParams) {
            @$query['CustomParams'] = $request->customParams;
        }

        if (null !== $request->language) {
            @$query['Language'] = $request->language;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->resolution) {
            @$query['Resolution'] = $request->resolution;
        }

        if (null !== $request->scriptType) {
            @$query['ScriptType'] = $request->scriptType;
        }

        if (null !== $request->scriptUrl) {
            @$query['ScriptUrl'] = $request->scriptUrl;
        }

        if (null !== $request->storyboardType) {
            @$query['StoryboardType'] = $request->storyboardType;
        }

        if (null !== $request->style) {
            @$query['Style'] = $request->style;
        }

        if (null !== $request->userData) {
            @$query['UserData'] = $request->userData;
        }

        if (null !== $request->videoModel) {
            @$query['VideoModel'] = $request->videoModel;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateStoryboard',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateStoryboardResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a storyboard and saves it to the database. A storyboard serves as a container for the entire video production workflow, storing basic information such as the type, name, resolution, aspect ratio, style, and description, along with material lists, shot lists, and status nodes for script generation and final video synthesis. Upon successful creation, a storyboard ID is returned as the unique credential for all subsequent operations, including script generation, shot generation, synthesis, and querying.
     *
     * @param request - CreateStoryboardRequest
     *
     * @returns CreateStoryboardResponse
     *
     * @param CreateStoryboardRequest $request
     *
     * @return CreateStoryboardResponse
     */
    public function createStoryboard($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createStoryboardWithOptions($request, $runtime);
    }

    /**
     * Creates or overwrites a media asset for upload and retrieves upload credentials.
     *
     * @remarks
     * ## Request description
     * - This operation supports two modes: creating a new media asset and overwriting an existing one.
     * - When creating a new media asset, the FileInfo and MediaMetaData parameters are required.
     * - When overwriting an existing media asset, set Overwrite to true and provide MediaId.
     * - You can specify the credential type by using CredentialType. The default value is STS_TOKEN.
     *
     * @param request - CreateUploadMediaRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateUploadMediaResponse
     *
     * @param CreateUploadMediaRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return CreateUploadMediaResponse
     */
    public function createUploadMediaWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizConfig) {
            @$query['BizConfig'] = $request->bizConfig;
        }

        if (null !== $request->credentialType) {
            @$query['CredentialType'] = $request->credentialType;
        }

        if (null !== $request->entityId) {
            @$query['EntityId'] = $request->entityId;
        }

        if (null !== $request->fileInfo) {
            @$query['FileInfo'] = $request->fileInfo;
        }

        if (null !== $request->mediaId) {
            @$query['MediaId'] = $request->mediaId;
        }

        if (null !== $request->mediaMetaData) {
            @$query['MediaMetaData'] = $request->mediaMetaData;
        }

        if (null !== $request->overwrite) {
            @$query['Overwrite'] = $request->overwrite;
        }

        if (null !== $request->projectId) {
            @$query['ProjectId'] = $request->projectId;
        }

        if (null !== $request->storageLocation) {
            @$query['StorageLocation'] = $request->storageLocation;
        }

        if (null !== $request->userData) {
            @$query['UserData'] = $request->userData;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateUploadMedia',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateUploadMediaResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates or overwrites a media asset for upload and retrieves upload credentials.
     *
     * @remarks
     * ## Request description
     * - This operation supports two modes: creating a new media asset and overwriting an existing one.
     * - When creating a new media asset, the FileInfo and MediaMetaData parameters are required.
     * - When overwriting an existing media asset, set Overwrite to true and provide MediaId.
     * - You can specify the credential type by using CredentialType. The default value is STS_TOKEN.
     *
     * @param request - CreateUploadMediaRequest
     *
     * @returns CreateUploadMediaResponse
     *
     * @param CreateUploadMediaRequest $request
     *
     * @return CreateUploadMediaResponse
     */
    public function createUploadMedia($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createUploadMediaWithOptions($request, $runtime);
    }

    /**
     * Creates a studio.
     *
     * @remarks
     * Creates a studio and triggers the automatic creation of a default project for the studio. Returns the WorkspaceId and the ProjectId of the default project. You can use the ProjectId directly without creating the default project again.
     *
     * @param request - CreateWorkspaceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateWorkspaceResponse
     *
     * @param CreateWorkspaceRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return CreateWorkspaceResponse
     */
    public function createWorkspaceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->title) {
            @$query['Title'] = $request->title;
        }

        if (null !== $request->userCountLimit) {
            @$query['UserCountLimit'] = $request->userCountLimit;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateWorkspace',
            'version' => '2026-07-07',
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
     * Creates a studio.
     *
     * @remarks
     * Creates a studio and triggers the automatic creation of a default project for the studio. Returns the WorkspaceId and the ProjectId of the default project. You can use the ProjectId directly without creating the default project again.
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
     * Deletes a media asset category.
     *
     * @remarks
     * This operation also deletes its subcategories, including level-2 and level-3 subcategories. Proceed with caution.
     *
     * @param request - DeleteAssetCategoryRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteAssetCategoryResponse
     *
     * @param DeleteAssetCategoryRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return DeleteAssetCategoryResponse
     */
    public function deleteAssetCategoryWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->categoryId) {
            @$query['CategoryId'] = $request->categoryId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteAssetCategory',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteAssetCategoryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a media asset category.
     *
     * @remarks
     * This operation also deletes its subcategories, including level-2 and level-3 subcategories. Proceed with caution.
     *
     * @param request - DeleteAssetCategoryRequest
     *
     * @returns DeleteAssetCategoryResponse
     *
     * @param DeleteAssetCategoryRequest $request
     *
     * @return DeleteAssetCategoryResponse
     */
    public function deleteAssetCategory($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteAssetCategoryWithOptions($request, $runtime);
    }

    /**
     * Deletes an infinite canvas.
     *
     * @remarks
     * ## Request description
     * This API operation queries media asset content understanding jobs.
     *
     * @param request - DeleteInfiniteCanvasRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteInfiniteCanvasResponse
     *
     * @param DeleteInfiniteCanvasRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DeleteInfiniteCanvasResponse
     */
    public function deleteInfiniteCanvasWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->canvasId) {
            @$query['CanvasId'] = $request->canvasId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteInfiniteCanvas',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteInfiniteCanvasResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an infinite canvas.
     *
     * @remarks
     * ## Request description
     * This API operation queries media asset content understanding jobs.
     *
     * @param request - DeleteInfiniteCanvasRequest
     *
     * @returns DeleteInfiniteCanvasResponse
     *
     * @param DeleteInfiniteCanvasRequest $request
     *
     * @return DeleteInfiniteCanvasResponse
     */
    public function deleteInfiniteCanvas($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteInfiniteCanvasWithOptions($request, $runtime);
    }

    /**
     * Deletes media asset information.
     *
     * @param request - DeleteMediasRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteMediasResponse
     *
     * @param DeleteMediasRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return DeleteMediasResponse
     */
    public function deleteMediasWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizConfig) {
            @$query['BizConfig'] = $request->bizConfig;
        }

        if (null !== $request->deletePhysicalFiles) {
            @$query['DeletePhysicalFiles'] = $request->deletePhysicalFiles;
        }

        if (null !== $request->inputURLs) {
            @$query['InputURLs'] = $request->inputURLs;
        }

        if (null !== $request->mediaIds) {
            @$query['MediaIds'] = $request->mediaIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteMedias',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteMediasResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes media asset information.
     *
     * @param request - DeleteMediasRequest
     *
     * @returns DeleteMediasResponse
     *
     * @param DeleteMediasRequest $request
     *
     * @return DeleteMediasResponse
     */
    public function deleteMedias($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteMediasWithOptions($request, $runtime);
    }

    /**
     * Deletes a project.
     *
     * @remarks
     * Deletes a project by ProjectId. The caller must have project management permissions.
     * Default projects cannot be deleted. If you attempt to delete a default project, DefaultProductionNotSupported is returned. This operation marks the project as deleted and does not physically delete all assets in the project.
     *
     * @param request - DeleteProjectRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteProjectResponse
     *
     * @param DeleteProjectRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return DeleteProjectResponse
     */
    public function deleteProjectWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->projectId) {
            @$query['ProjectId'] = $request->projectId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteProject',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteProjectResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a project.
     *
     * @remarks
     * Deletes a project by ProjectId. The caller must have project management permissions.
     * Default projects cannot be deleted. If you attempt to delete a default project, DefaultProductionNotSupported is returned. This operation marks the project as deleted and does not physically delete all assets in the project.
     *
     * @param request - DeleteProjectRequest
     *
     * @returns DeleteProjectResponse
     *
     * @param DeleteProjectRequest $request
     *
     * @return DeleteProjectResponse
     */
    public function deleteProject($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteProjectWithOptions($request, $runtime);
    }

    /**
     * Retrieves the logon token for an enterprise account.
     *
     * @remarks
     * >Notice:  The AI generation-related API operations in the current 2026-03-19 API version will be retired soon. Upgrade to the 2026-07-07 API version.
     *
     * @param request - GenerateYikeLoginTokenRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GenerateYikeLoginTokenResponse
     *
     * @param GenerateYikeLoginTokenRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return GenerateYikeLoginTokenResponse
     */
    public function generateYikeLoginTokenWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->autoCreateProduction) {
            @$query['AutoCreateProduction'] = $request->autoCreateProduction;
        }

        if (null !== $request->expires) {
            @$query['Expires'] = $request->expires;
        }

        if (null !== $request->nickName) {
            @$query['NickName'] = $request->nickName;
        }

        if (null !== $request->productionAuth) {
            @$query['ProductionAuth'] = $request->productionAuth;
        }

        if (null !== $request->subUserCredit) {
            @$query['SubUserCredit'] = $request->subUserCredit;
        }

        if (null !== $request->tenant) {
            @$query['Tenant'] = $request->tenant;
        }

        if (null !== $request->userName) {
            @$query['UserName'] = $request->userName;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GenerateYikeLoginToken',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GenerateYikeLoginTokenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the logon token for an enterprise account.
     *
     * @remarks
     * >Notice:  The AI generation-related API operations in the current 2026-03-19 API version will be retired soon. Upgrade to the 2026-07-07 API version.
     *
     * @param request - GenerateYikeLoginTokenRequest
     *
     * @returns GenerateYikeLoginTokenResponse
     *
     * @param GenerateYikeLoginTokenRequest $request
     *
     * @return GenerateYikeLoginTokenResponse
     */
    public function generateYikeLoginToken($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->generateYikeLoginTokenWithOptions($request, $runtime);
    }

    /**
     * Retrieves an intelligent workflow task.
     *
     * @param request - GetAIAppJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAIAppJobResponse
     *
     * @param GetAIAppJobRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return GetAIAppJobResponse
     */
    public function getAIAppJobWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->jobId) {
            @$query['JobId'] = $request->jobId;
        }

        if (null !== $request->onlyOutputs) {
            @$query['OnlyOutputs'] = $request->onlyOutputs;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAIAppJob',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAIAppJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves an intelligent workflow task.
     *
     * @param request - GetAIAppJobRequest
     *
     * @returns GetAIAppJobResponse
     *
     * @param GetAIAppJobRequest $request
     *
     * @return GetAIAppJobResponse
     */
    public function getAIAppJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAIAppJobWithOptions($request, $runtime);
    }

    /**
     * Queries an asynchronous task of the agent node.
     *
     * @param request - GetAgentJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAgentJobResponse
     *
     * @param GetAgentJobRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return GetAgentJobResponse
     */
    public function getAgentJobWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->jobId) {
            @$query['JobId'] = $request->jobId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAgentJob',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAgentJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries an asynchronous task of the agent node.
     *
     * @param request - GetAgentJobRequest
     *
     * @returns GetAgentJobResponse
     *
     * @param GetAgentJobRequest $request
     *
     * @return GetAgentJobResponse
     */
    public function getAgentJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAgentJobWithOptions($request, $runtime);
    }

    /**
     * Retrieves the details of a specified category and a list of its subcategories.
     *
     * @param request - GetAssetCategoryRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAssetCategoryResponse
     *
     * @param GetAssetCategoryRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return GetAssetCategoryResponse
     */
    public function getAssetCategoryWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->categoryId) {
            @$query['CategoryId'] = $request->categoryId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAssetCategory',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAssetCategoryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a specified category and a list of its subcategories.
     *
     * @param request - GetAssetCategoryRequest
     *
     * @returns GetAssetCategoryResponse
     *
     * @param GetAssetCategoryRequest $request
     *
     * @return GetAssetCategoryResponse
     */
    public function getAssetCategory($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAssetCategoryWithOptions($request, $runtime);
    }

    /**
     * Queries an image generation task.
     *
     * @param request - GetImageGenerationJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetImageGenerationJobResponse
     *
     * @param GetImageGenerationJobRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return GetImageGenerationJobResponse
     */
    public function getImageGenerationJobWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->jobId) {
            @$query['JobId'] = $request->jobId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetImageGenerationJob',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetImageGenerationJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries an image generation task.
     *
     * @param request - GetImageGenerationJobRequest
     *
     * @returns GetImageGenerationJobResponse
     *
     * @param GetImageGenerationJobRequest $request
     *
     * @return GetImageGenerationJobResponse
     */
    public function getImageGenerationJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getImageGenerationJobWithOptions($request, $runtime);
    }

    /**
     * Queries an infinite canvas.
     *
     * @remarks
     * ## Request description
     * This API queries media asset content understanding jobs.
     *
     * @param request - GetInfiniteCanvasRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetInfiniteCanvasResponse
     *
     * @param GetInfiniteCanvasRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return GetInfiniteCanvasResponse
     */
    public function getInfiniteCanvasWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->canvasId) {
            @$query['CanvasId'] = $request->canvasId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetInfiniteCanvas',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetInfiniteCanvasResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries an infinite canvas.
     *
     * @remarks
     * ## Request description
     * This API queries media asset content understanding jobs.
     *
     * @param request - GetInfiniteCanvasRequest
     *
     * @returns GetInfiniteCanvasResponse
     *
     * @param GetInfiniteCanvasRequest $request
     *
     * @return GetInfiniteCanvasResponse
     */
    public function getInfiniteCanvas($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getInfiniteCanvasWithOptions($request, $runtime);
    }

    /**
     * Queries media assets.
     *
     * @remarks
     * ## Request description
     * This API operation queries media asset content understanding jobs.
     *
     * @param request - GetMediaRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMediaResponse
     *
     * @param GetMediaRequest $request
     * @param RuntimeOptions  $runtime
     *
     * @return GetMediaResponse
     */
    public function getMediaWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->authTimeout) {
            @$query['AuthTimeout'] = $request->authTimeout;
        }

        if (null !== $request->bizConfig) {
            @$query['BizConfig'] = $request->bizConfig;
        }

        if (null !== $request->inputURL) {
            @$query['InputURL'] = $request->inputURL;
        }

        if (null !== $request->isPublicAsset) {
            @$query['IsPublicAsset'] = $request->isPublicAsset;
        }

        if (null !== $request->mediaId) {
            @$query['MediaId'] = $request->mediaId;
        }

        if (null !== $request->projectId) {
            @$query['ProjectId'] = $request->projectId;
        }

        if (null !== $request->referenceId) {
            @$query['ReferenceId'] = $request->referenceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetMedia',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetMediaResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries media assets.
     *
     * @remarks
     * ## Request description
     * This API operation queries media asset content understanding jobs.
     *
     * @param request - GetMediaRequest
     *
     * @returns GetMediaResponse
     *
     * @param GetMediaRequest $request
     *
     * @return GetMediaResponse
     */
    public function getMedia($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getMediaWithOptions($request, $runtime);
    }

    /**
     * Queries media content comprehension jobs.
     *
     * @remarks
     * ## Request description
     * This operation queries media content comprehension jobs.
     *
     * @param request - GetMediaComprehensionJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMediaComprehensionJobResponse
     *
     * @param GetMediaComprehensionJobRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return GetMediaComprehensionJobResponse
     */
    public function getMediaComprehensionJobWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->jobId) {
            @$query['JobId'] = $request->jobId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetMediaComprehensionJob',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetMediaComprehensionJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries media content comprehension jobs.
     *
     * @remarks
     * ## Request description
     * This operation queries media content comprehension jobs.
     *
     * @param request - GetMediaComprehensionJobRequest
     *
     * @returns GetMediaComprehensionJobResponse
     *
     * @param GetMediaComprehensionJobRequest $request
     *
     * @return GetMediaComprehensionJobResponse
     */
    public function getMediaComprehensionJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getMediaComprehensionJobWithOptions($request, $runtime);
    }

    /**
     * Queries an intelligent video montage task.
     *
     * @remarks
     * The IDs in the examples are masked. When querying, use the complete JobId returned when the task is submitted. Do not pass example values that contain `****`. Pass the JobId returned by SubmitMontageJob to query the task progress and delivery results. Query the task every 5 to 10 seconds until the task succeeds or fails.
     * ### Determine task status
     * - When MontageJob.Status is Queued or Running, the task is queued or running. You can check the current stage through MontageJob.Stage. ShotsScript indicates generating the shot script, MaterialSupplement indicates supplementing materials, EditAssemble indicates assembling the timeline and rendering based on the configuration, and Completed indicates completion.
     * - When Status is Succeeded, you can obtain the results. When Status is Failed, stop polling. When troubleshooting a failed task, keep the JobId, RequestId, and Stage.
     * ### Obtain results
     * The following fields show examples of two delivery modes. The actual return depends on the configuration during submission.
     * - By default, a final video is generated. Parse MontageJob.ResultUrls from a JSON string into an array, and read the Url of each item to obtain the final video. MediaId indicates the media asset ID of the final video, and Duration indicates the duration of the final video in seconds.
     * - If you set Config.Assemble.RenderEnabled to false during submission, only the timeline is output. Parse MontageJob.Timelines from a JSON string into an array, and read TimelineId and DownloadURL.
     * If the download URL expires, you can use the same JobId to query again.
     *
     * @param request - GetMontageJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMontageJobResponse
     *
     * @param GetMontageJobRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return GetMontageJobResponse
     */
    public function getMontageJobWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->jobId) {
            @$query['JobId'] = $request->jobId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetMontageJob',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetMontageJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries an intelligent video montage task.
     *
     * @remarks
     * The IDs in the examples are masked. When querying, use the complete JobId returned when the task is submitted. Do not pass example values that contain `****`. Pass the JobId returned by SubmitMontageJob to query the task progress and delivery results. Query the task every 5 to 10 seconds until the task succeeds or fails.
     * ### Determine task status
     * - When MontageJob.Status is Queued or Running, the task is queued or running. You can check the current stage through MontageJob.Stage. ShotsScript indicates generating the shot script, MaterialSupplement indicates supplementing materials, EditAssemble indicates assembling the timeline and rendering based on the configuration, and Completed indicates completion.
     * - When Status is Succeeded, you can obtain the results. When Status is Failed, stop polling. When troubleshooting a failed task, keep the JobId, RequestId, and Stage.
     * ### Obtain results
     * The following fields show examples of two delivery modes. The actual return depends on the configuration during submission.
     * - By default, a final video is generated. Parse MontageJob.ResultUrls from a JSON string into an array, and read the Url of each item to obtain the final video. MediaId indicates the media asset ID of the final video, and Duration indicates the duration of the final video in seconds.
     * - If you set Config.Assemble.RenderEnabled to false during submission, only the timeline is output. Parse MontageJob.Timelines from a JSON string into an array, and read TimelineId and DownloadURL.
     * If the download URL expires, you can use the same JobId to query again.
     *
     * @param request - GetMontageJobRequest
     *
     * @returns GetMontageJobResponse
     *
     * @param GetMontageJobRequest $request
     *
     * @return GetMontageJobResponse
     */
    public function getMontageJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getMontageJobWithOptions($request, $runtime);
    }

    /**
     * Queries the details of a project.
     *
     * @remarks
     * Queries the basic information of a project and the permissions of the current caller on the project based on the ProjectId. The project information is contained in the Project object of the response and does not include the list of project assets.
     *
     * @param request - GetProjectRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetProjectResponse
     *
     * @param GetProjectRequest $request
     * @param RuntimeOptions    $runtime
     *
     * @return GetProjectResponse
     */
    public function getProjectWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->projectId) {
            @$query['ProjectId'] = $request->projectId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetProject',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetProjectResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a project.
     *
     * @remarks
     * Queries the basic information of a project and the permissions of the current caller on the project based on the ProjectId. The project information is contained in the Project object of the response and does not include the list of project assets.
     *
     * @param request - GetProjectRequest
     *
     * @returns GetProjectResponse
     *
     * @param GetProjectRequest $request
     *
     * @return GetProjectResponse
     */
    public function getProject($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getProjectWithOptions($request, $runtime);
    }

    /**
     * Queries the complete JSON of a storyboard, including the latest generation status (init, generating, completed, or failed) of each node such as materials, shots, final video composition, and script generation, as well as the exact echo of the UserData provided during creation.
     *
     * @param request - GetStoryboardRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetStoryboardResponse
     *
     * @param GetStoryboardRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return GetStoryboardResponse
     */
    public function getStoryboardWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->storyboardId) {
            @$query['StoryboardId'] = $request->storyboardId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetStoryboard',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetStoryboardResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the complete JSON of a storyboard, including the latest generation status (init, generating, completed, or failed) of each node such as materials, shots, final video composition, and script generation, as well as the exact echo of the UserData provided during creation.
     *
     * @param request - GetStoryboardRequest
     *
     * @returns GetStoryboardResponse
     *
     * @param GetStoryboardRequest $request
     *
     * @return GetStoryboardResponse
     */
    public function getStoryboard($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getStoryboardWithOptions($request, $runtime);
    }

    /**
     * Queries the status of storyboard generation tasks.
     *
     * @param request - GetStoryboardTaskStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetStoryboardTaskStatusResponse
     *
     * @param GetStoryboardTaskStatusRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return GetStoryboardTaskStatusResponse
     */
    public function getStoryboardTaskStatusWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->jobId) {
            @$query['JobId'] = $request->jobId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetStoryboardTaskStatus',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetStoryboardTaskStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the status of storyboard generation tasks.
     *
     * @param request - GetStoryboardTaskStatusRequest
     *
     * @returns GetStoryboardTaskStatusResponse
     *
     * @param GetStoryboardTaskStatusRequest $request
     *
     * @return GetStoryboardTaskStatusResponse
     */
    public function getStoryboardTaskStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getStoryboardTaskStatusWithOptions($request, $runtime);
    }

    /**
     * Queries a video character replacement task.
     *
     * @remarks
     * Queries the status and result of a single task by using the JobId returned by the submit operation. When the Status is Finished, you can read the output media assets in Result. Executing indicates that the task is still running.
     * This operation uses AppParams to return the task input parameters. The corresponding field name in the batch query operation is AppInputConfig. The output results are categorized into ImageResult, VideoResult, and AudioResult. Each category contains MediaId and OutputUrl.
     *
     * @param request - GetVideoCharacterReplaceJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetVideoCharacterReplaceJobResponse
     *
     * @param GetVideoCharacterReplaceJobRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return GetVideoCharacterReplaceJobResponse
     */
    public function getVideoCharacterReplaceJobWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->jobId) {
            @$query['JobId'] = $request->jobId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetVideoCharacterReplaceJob',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetVideoCharacterReplaceJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a video character replacement task.
     *
     * @remarks
     * Queries the status and result of a single task by using the JobId returned by the submit operation. When the Status is Finished, you can read the output media assets in Result. Executing indicates that the task is still running.
     * This operation uses AppParams to return the task input parameters. The corresponding field name in the batch query operation is AppInputConfig. The output results are categorized into ImageResult, VideoResult, and AudioResult. Each category contains MediaId and OutputUrl.
     *
     * @param request - GetVideoCharacterReplaceJobRequest
     *
     * @returns GetVideoCharacterReplaceJobResponse
     *
     * @param GetVideoCharacterReplaceJobRequest $request
     *
     * @return GetVideoCharacterReplaceJobResponse
     */
    public function getVideoCharacterReplaceJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getVideoCharacterReplaceJobWithOptions($request, $runtime);
    }

    /**
     * Queries a video creative generation job.
     *
     * @param request - GetVideoCreativeGenerationJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetVideoCreativeGenerationJobResponse
     *
     * @param GetVideoCreativeGenerationJobRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return GetVideoCreativeGenerationJobResponse
     */
    public function getVideoCreativeGenerationJobWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->jobId) {
            @$query['JobId'] = $request->jobId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetVideoCreativeGenerationJob',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetVideoCreativeGenerationJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a video creative generation job.
     *
     * @param request - GetVideoCreativeGenerationJobRequest
     *
     * @returns GetVideoCreativeGenerationJobResponse
     *
     * @param GetVideoCreativeGenerationJobRequest $request
     *
     * @return GetVideoCreativeGenerationJobResponse
     */
    public function getVideoCreativeGenerationJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getVideoCreativeGenerationJobWithOptions($request, $runtime);
    }

    /**
     * Queries the status, input parameters, and video results of a video text removal job.
     *
     * @remarks
     * Queries the status, input, parameters, and final results of a video text removal job based on the `JobId`.
     *
     * @param request - GetVideoDetextJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetVideoDetextJobResponse
     *
     * @param GetVideoDetextJobRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return GetVideoDetextJobResponse
     */
    public function getVideoDetextJobWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->jobId) {
            @$body['JobId'] = $request->jobId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetVideoDetextJob',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetVideoDetextJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the status, input parameters, and video results of a video text removal job.
     *
     * @remarks
     * Queries the status, input, parameters, and final results of a video text removal job based on the `JobId`.
     *
     * @param request - GetVideoDetextJobRequest
     *
     * @returns GetVideoDetextJobResponse
     *
     * @param GetVideoDetextJobRequest $request
     *
     * @return GetVideoDetextJobResponse
     */
    public function getVideoDetextJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getVideoDetextJobWithOptions($request, $runtime);
    }

    /**
     * Queries a video enhancement task.
     *
     * @param request - GetVideoEnhanceJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetVideoEnhanceJobResponse
     *
     * @param GetVideoEnhanceJobRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return GetVideoEnhanceJobResponse
     */
    public function getVideoEnhanceJobWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->jobId) {
            @$query['JobId'] = $request->jobId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetVideoEnhanceJob',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetVideoEnhanceJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a video enhancement task.
     *
     * @param request - GetVideoEnhanceJobRequest
     *
     * @returns GetVideoEnhanceJobResponse
     *
     * @param GetVideoEnhanceJobRequest $request
     *
     * @return GetVideoEnhanceJobResponse
     */
    public function getVideoEnhanceJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getVideoEnhanceJobWithOptions($request, $runtime);
    }

    /**
     * Queries a video generation job.
     *
     * @param request - GetVideoGenerationJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetVideoGenerationJobResponse
     *
     * @param GetVideoGenerationJobRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return GetVideoGenerationJobResponse
     */
    public function getVideoGenerationJobWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->jobId) {
            @$query['JobId'] = $request->jobId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetVideoGenerationJob',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetVideoGenerationJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a video generation job.
     *
     * @param request - GetVideoGenerationJobRequest
     *
     * @returns GetVideoGenerationJobResponse
     *
     * @param GetVideoGenerationJobRequest $request
     *
     * @return GetVideoGenerationJobResponse
     */
    public function getVideoGenerationJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getVideoGenerationJobWithOptions($request, $runtime);
    }

    /**
     * Queries a viral video remake job by using the job ID returned by SubmitVideoRemakeRenderJob, and returns the job status, current stage, content comprehension result, creative script, and rendered video.
     *
     * @remarks
     * Queries a viral video remake job by using the job ID returned by SubmitVideoRemakeRenderJob, and returns the job status, current stage, content comprehension result, creative script, and rendered video.
     *
     * @param request - GetVideoRemakeRenderJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetVideoRemakeRenderJobResponse
     *
     * @param GetVideoRemakeRenderJobRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return GetVideoRemakeRenderJobResponse
     */
    public function getVideoRemakeRenderJobWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->jobId) {
            @$query['JobId'] = $request->jobId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetVideoRemakeRenderJob',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetVideoRemakeRenderJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a viral video remake job by using the job ID returned by SubmitVideoRemakeRenderJob, and returns the job status, current stage, content comprehension result, creative script, and rendered video.
     *
     * @remarks
     * Queries a viral video remake job by using the job ID returned by SubmitVideoRemakeRenderJob, and returns the job status, current stage, content comprehension result, creative script, and rendered video.
     *
     * @param request - GetVideoRemakeRenderJobRequest
     *
     * @returns GetVideoRemakeRenderJobResponse
     *
     * @param GetVideoRemakeRenderJobRequest $request
     *
     * @return GetVideoRemakeRenderJobResponse
     */
    public function getVideoRemakeRenderJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getVideoRemakeRenderJobWithOptions($request, $runtime);
    }

    /**
     * Queries the status, input parameters, and multilingual outputs of a video translation job.
     *
     * @remarks
     * Queries the status, input, parameters, and final results of a video translation job based on JobId.
     *
     * @param request - GetVideoTranslationJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetVideoTranslationJobResponse
     *
     * @param GetVideoTranslationJobRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return GetVideoTranslationJobResponse
     */
    public function getVideoTranslationJobWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->jobId) {
            @$body['JobId'] = $request->jobId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetVideoTranslationJob',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetVideoTranslationJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the status, input parameters, and multilingual outputs of a video translation job.
     *
     * @remarks
     * Queries the status, input, parameters, and final results of a video translation job based on JobId.
     *
     * @param request - GetVideoTranslationJobRequest
     *
     * @returns GetVideoTranslationJobResponse
     *
     * @param GetVideoTranslationJobRequest $request
     *
     * @return GetVideoTranslationJobResponse
     */
    public function getVideoTranslationJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getVideoTranslationJobWithOptions($request, $runtime);
    }

    /**
     * Retrieves the membership plan and credit information of the Yike main account.
     *
     * @param request - GetYikeAccountCreditRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetYikeAccountCreditResponse
     *
     * @param GetYikeAccountCreditRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return GetYikeAccountCreditResponse
     */
    public function getYikeAccountCreditWithOptions($request, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([]);
        $params = new Params([
            'action' => 'GetYikeAccountCredit',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetYikeAccountCreditResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the membership plan and credit information of the Yike main account.
     *
     * @param request - GetYikeAccountCreditRequest
     *
     * @returns GetYikeAccountCreditResponse
     *
     * @param GetYikeAccountCreditRequest $request
     *
     * @return GetYikeAccountCreditResponse
     */
    public function getYikeAccountCredit($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getYikeAccountCreditWithOptions($request, $runtime);
    }

    /**
     * Queries the actual credits consumed by a task.
     *
     * @param request - GetYikeJobCreditRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetYikeJobCreditResponse
     *
     * @param GetYikeJobCreditRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return GetYikeJobCreditResponse
     */
    public function getYikeJobCreditWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->jobId) {
            @$body['JobId'] = $request->jobId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetYikeJobCredit',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetYikeJobCreditResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the actual credits consumed by a task.
     *
     * @param request - GetYikeJobCreditRequest
     *
     * @returns GetYikeJobCreditResponse
     *
     * @param GetYikeJobCreditRequest $request
     *
     * @return GetYikeJobCreditResponse
     */
    public function getYikeJobCredit($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getYikeJobCreditWithOptions($request, $runtime);
    }

    /**
     * Imports media assets.
     *
     * @remarks
     * ## Request description
     * This operation queries media content understanding jobs.
     *
     * @param request - ImportMediaRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ImportMediaResponse
     *
     * @param ImportMediaRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return ImportMediaResponse
     */
    public function importMediaWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizConfig) {
            @$query['BizConfig'] = $request->bizConfig;
        }

        if (null !== $request->categoryId) {
            @$query['CategoryId'] = $request->categoryId;
        }

        if (null !== $request->coverURL) {
            @$query['CoverURL'] = $request->coverURL;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->dynamicMetaData) {
            @$query['DynamicMetaData'] = $request->dynamicMetaData;
        }

        if (null !== $request->entityId) {
            @$query['EntityId'] = $request->entityId;
        }

        if (null !== $request->importSource) {
            @$query['ImportSource'] = $request->importSource;
        }

        if (null !== $request->inputURL) {
            @$query['InputURL'] = $request->inputURL;
        }

        if (null !== $request->mediaTags) {
            @$query['MediaTags'] = $request->mediaTags;
        }

        if (null !== $request->mediaType) {
            @$query['MediaType'] = $request->mediaType;
        }

        if (null !== $request->overwrite) {
            @$query['Overwrite'] = $request->overwrite;
        }

        if (null !== $request->projectId) {
            @$query['ProjectId'] = $request->projectId;
        }

        if (null !== $request->referenceId) {
            @$query['ReferenceId'] = $request->referenceId;
        }

        if (null !== $request->registerConfig) {
            @$query['RegisterConfig'] = $request->registerConfig;
        }

        if (null !== $request->title) {
            @$query['Title'] = $request->title;
        }

        if (null !== $request->userData) {
            @$query['UserData'] = $request->userData;
        }

        if (null !== $request->yikeAssetConfig) {
            @$query['YikeAssetConfig'] = $request->yikeAssetConfig;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ImportMedia',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ImportMediaResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Imports media assets.
     *
     * @remarks
     * ## Request description
     * This operation queries media content understanding jobs.
     *
     * @param request - ImportMediaRequest
     *
     * @returns ImportMediaResponse
     *
     * @param ImportMediaRequest $request
     *
     * @return ImportMediaResponse
     */
    public function importMedia($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->importMediaWithOptions($request, $runtime);
    }

    /**
     * Retrieves a paginated list of categories.
     *
     * @param request - ListAssetCategoriesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAssetCategoriesResponse
     *
     * @param ListAssetCategoriesRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return ListAssetCategoriesResponse
     */
    public function listAssetCategoriesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pageNo) {
            @$query['PageNo'] = $request->pageNo;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAssetCategories',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAssetCategoriesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a paginated list of categories.
     *
     * @param request - ListAssetCategoriesRequest
     *
     * @returns ListAssetCategoriesResponse
     *
     * @param ListAssetCategoriesRequest $request
     *
     * @return ListAssetCategoriesResponse
     */
    public function listAssetCategories($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listAssetCategoriesWithOptions($request, $runtime);
    }

    /**
     * Queries the list of infinite canvases.
     *
     * @remarks
     * ## Request description
     * This operation queries media asset content understanding jobs.
     *
     * @param request - ListInfiniteCanvasesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListInfiniteCanvasesResponse
     *
     * @param ListInfiniteCanvasesRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return ListInfiniteCanvasesResponse
     */
    public function listInfiniteCanvasesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->keyword) {
            @$query['Keyword'] = $request->keyword;
        }

        if (null !== $request->pageNo) {
            @$query['PageNo'] = $request->pageNo;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->productionId) {
            @$query['ProductionId'] = $request->productionId;
        }

        if (null !== $request->sortBy) {
            @$query['SortBy'] = $request->sortBy;
        }

        if (null !== $request->sortOrder) {
            @$query['SortOrder'] = $request->sortOrder;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListInfiniteCanvases',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListInfiniteCanvasesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of infinite canvases.
     *
     * @remarks
     * ## Request description
     * This operation queries media asset content understanding jobs.
     *
     * @param request - ListInfiniteCanvasesRequest
     *
     * @returns ListInfiniteCanvasesResponse
     *
     * @param ListInfiniteCanvasesRequest $request
     *
     * @return ListInfiniteCanvasesResponse
     */
    public function listInfiniteCanvases($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listInfiniteCanvasesWithOptions($request, $runtime);
    }

    /**
     * Queries the media folders in a specified project. Pagination is supported.
     *
     * @remarks
     * ## Request description
     * - This operation retrieves all media folders in a specified project (`ProductionId`). Pagination is supported by using the `PageNo` and `PageSize` parameters.
     * - If `ProductionId` is not provided, the default project of the current account is used.
     *
     * @param request - ListMediaFoldersRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListMediaFoldersResponse
     *
     * @param ListMediaFoldersRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return ListMediaFoldersResponse
     */
    public function listMediaFoldersWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pageNo) {
            @$query['PageNo'] = $request->pageNo;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->productionId) {
            @$query['ProductionId'] = $request->productionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListMediaFolders',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListMediaFoldersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the media folders in a specified project. Pagination is supported.
     *
     * @remarks
     * ## Request description
     * - This operation retrieves all media folders in a specified project (`ProductionId`). Pagination is supported by using the `PageNo` and `PageSize` parameters.
     * - If `ProductionId` is not provided, the default project of the current account is used.
     *
     * @param request - ListMediaFoldersRequest
     *
     * @returns ListMediaFoldersResponse
     *
     * @param ListMediaFoldersRequest $request
     *
     * @return ListMediaFoldersResponse
     */
    public function listMediaFolders($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listMediaFoldersWithOptions($request, $runtime);
    }

    /**
     * Queries the list of projects.
     *
     * @remarks
     * Queries the list of projects accessible to the current caller. You can use WorkspaceId to filter projects by workspace. For pagination, specify both PageNo and PageSize as positive integers starting from 1. If valid values are not provided for both parameters, the query defaults to page 1 with 10 entries per page. The response includes ProjectList but does not include TotalCount. MaxResults and NextToken are retained for backward compatibility and are not used for pagination.
     *
     * @param request - ListProjectsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListProjectsResponse
     *
     * @param ListProjectsRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return ListProjectsResponse
     */
    public function listProjectsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pageNo) {
            @$query['PageNo'] = $request->pageNo;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListProjects',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListProjectsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of projects.
     *
     * @remarks
     * Queries the list of projects accessible to the current caller. You can use WorkspaceId to filter projects by workspace. For pagination, specify both PageNo and PageSize as positive integers starting from 1. If valid values are not provided for both parameters, the query defaults to page 1 with 10 entries per page. The response includes ProjectList but does not include TotalCount. MaxResults and NextToken are retained for backward compatibility and are not used for pagination.
     *
     * @param request - ListProjectsRequest
     *
     * @returns ListProjectsResponse
     *
     * @param ListProjectsRequest $request
     *
     * @return ListProjectsResponse
     */
    public function listProjects($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listProjectsWithOptions($request, $runtime);
    }

    /**
     * Queries a list of workspaces.
     *
     * @remarks
     * Queries the list of workspaces accessible to the current caller. You can use PageNo and PageSize to paginate the results. The default page number is 1, and the default page size is 10. The response includes WorkspaceList and TotalCount. The ID of the default project for a workspace is returned in the DefaultProjectId field.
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
        if (null !== $request->pageNo) {
            @$query['PageNo'] = $request->pageNo;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListWorkspaces',
            'version' => '2026-07-07',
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
     * Queries a list of workspaces.
     *
     * @remarks
     * Queries the list of workspaces accessible to the current caller. You can use PageNo and PageSize to paginate the results. The default page number is 1, and the default page size is 10. The response includes WorkspaceList and TotalCount. The ID of the default project for a workspace is returned in the DefaultProjectId field.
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
     * Pre-validates a video character replacement task.
     *
     * @remarks
     * Before submitting a task, validates the input materials for a specified application. AppParams is a JSON-serialized string. The field names must match the input definition of the application corresponding to the AppId. Image, audio, and video materials must match the input types and be accessible.
     * If Status is Success, the validation passes and Result is an empty array. If Status is Failed, Result returns the failed parameter keys and error codes for each item. This operation does not create a task. After the validation passes, call SubmitVideoCharacterReplaceJob to submit the task.
     *
     * @param request - PrecheckVideoCharacterReplaceJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PrecheckVideoCharacterReplaceJobResponse
     *
     * @param PrecheckVideoCharacterReplaceJobRequest $request
     * @param RuntimeOptions                          $runtime
     *
     * @return PrecheckVideoCharacterReplaceJobResponse
     */
    public function precheckVideoCharacterReplaceJobWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->appId) {
            @$query['AppId'] = $request->appId;
        }

        if (null !== $request->appParams) {
            @$query['AppParams'] = $request->appParams;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'PrecheckVideoCharacterReplaceJob',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return PrecheckVideoCharacterReplaceJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Pre-validates a video character replacement task.
     *
     * @remarks
     * Before submitting a task, validates the input materials for a specified application. AppParams is a JSON-serialized string. The field names must match the input definition of the application corresponding to the AppId. Image, audio, and video materials must match the input types and be accessible.
     * If Status is Success, the validation passes and Result is an empty array. If Status is Failed, Result returns the failed parameter keys and error codes for each item. This operation does not create a task. After the validation passes, call SubmitVideoCharacterReplaceJob to submit the task.
     *
     * @param request - PrecheckVideoCharacterReplaceJobRequest
     *
     * @returns PrecheckVideoCharacterReplaceJobResponse
     *
     * @param PrecheckVideoCharacterReplaceJobRequest $request
     *
     * @return PrecheckVideoCharacterReplaceJobResponse
     */
    public function precheckVideoCharacterReplaceJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->precheckVideoCharacterReplaceJobWithOptions($request, $runtime);
    }

    /**
     * Retrieves media asset information that matches the specified parameters.
     *
     * @param request - SearchMediaRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SearchMediaResponse
     *
     * @param SearchMediaRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return SearchMediaResponse
     */
    public function searchMediaWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizConfig) {
            @$query['BizConfig'] = $request->bizConfig;
        }

        if (null !== $request->categoryId) {
            @$query['CategoryId'] = $request->categoryId;
        }

        if (null !== $request->isPublicAsset) {
            @$query['IsPublicAsset'] = $request->isPublicAsset;
        }

        if (null !== $request->match) {
            @$query['Match'] = $request->match;
        }

        if (null !== $request->pageNo) {
            @$query['PageNo'] = $request->pageNo;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->projectId) {
            @$query['ProjectId'] = $request->projectId;
        }

        if (null !== $request->scrollToken) {
            @$query['ScrollToken'] = $request->scrollToken;
        }

        if (null !== $request->sortBy) {
            @$query['SortBy'] = $request->sortBy;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SearchMedia',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SearchMediaResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves media asset information that matches the specified parameters.
     *
     * @param request - SearchMediaRequest
     *
     * @returns SearchMediaResponse
     *
     * @param SearchMediaRequest $request
     *
     * @return SearchMediaResponse
     */
    public function searchMedia($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->searchMediaWithOptions($request, $runtime);
    }

    /**
     * Starts an AI application task.
     *
     * @param request - SubmitAIAppJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SubmitAIAppJobResponse
     *
     * @param SubmitAIAppJobRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return SubmitAIAppJobResponse
     */
    public function submitAIAppJobWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->appId) {
            @$query['AppId'] = $request->appId;
        }

        if (null !== $request->appVersion) {
            @$query['AppVersion'] = $request->appVersion;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->userData) {
            @$query['UserData'] = $request->userData;
        }

        $body = [];
        if (null !== $request->inputs) {
            @$body['Inputs'] = $request->inputs;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'SubmitAIAppJob',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SubmitAIAppJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Starts an AI application task.
     *
     * @param request - SubmitAIAppJobRequest
     *
     * @returns SubmitAIAppJobResponse
     *
     * @param SubmitAIAppJobRequest $request
     *
     * @return SubmitAIAppJobResponse
     */
    public function submitAIAppJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->submitAIAppJobWithOptions($request, $runtime);
    }

    /**
     * Submits an asynchronous task for an agent node.
     *
     * @param request - SubmitAgentJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SubmitAgentJobResponse
     *
     * @param SubmitAgentJobRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return SubmitAgentJobResponse
     */
    public function submitAgentJobWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->model) {
            @$query['Model'] = $request->model;
        }

        if (null !== $request->notifyUrl) {
            @$query['NotifyUrl'] = $request->notifyUrl;
        }

        if (null !== $request->prompt) {
            @$query['Prompt'] = $request->prompt;
        }

        if (null !== $request->skill) {
            @$query['Skill'] = $request->skill;
        }

        if (null !== $request->userData) {
            @$query['UserData'] = $request->userData;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SubmitAgentJob',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SubmitAgentJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Submits an asynchronous task for an agent node.
     *
     * @param request - SubmitAgentJobRequest
     *
     * @returns SubmitAgentJobResponse
     *
     * @param SubmitAgentJobRequest $request
     *
     * @return SubmitAgentJobResponse
     */
    public function submitAgentJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->submitAgentJobWithOptions($request, $runtime);
    }

    /**
     * Submits an image generation task.
     *
     * @param request - SubmitImageGenerationJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SubmitImageGenerationJobResponse
     *
     * @param SubmitImageGenerationJobRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return SubmitImageGenerationJobResponse
     */
    public function submitImageGenerationJobWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->aspectRatio) {
            @$query['AspectRatio'] = $request->aspectRatio;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->input) {
            @$query['Input'] = $request->input;
        }

        if (null !== $request->jobParameters) {
            @$query['JobParameters'] = $request->jobParameters;
        }

        if (null !== $request->jobType) {
            @$query['JobType'] = $request->jobType;
        }

        if (null !== $request->model) {
            @$query['Model'] = $request->model;
        }

        if (null !== $request->n) {
            @$query['N'] = $request->n;
        }

        if (null !== $request->resolution) {
            @$query['Resolution'] = $request->resolution;
        }

        if (null !== $request->scene) {
            @$query['Scene'] = $request->scene;
        }

        if (null !== $request->userData) {
            @$query['UserData'] = $request->userData;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SubmitImageGenerationJob',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SubmitImageGenerationJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Submits an image generation task.
     *
     * @param request - SubmitImageGenerationJobRequest
     *
     * @returns SubmitImageGenerationJobResponse
     *
     * @param SubmitImageGenerationJobRequest $request
     *
     * @return SubmitImageGenerationJobResponse
     */
    public function submitImageGenerationJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->submitImageGenerationJobWithOptions($request, $runtime);
    }

    /**
     * Submits a media content understanding job.
     *
     * @remarks
     * ## Request description
     * This API operation performs content understanding based on provided media files, such as video URLs. Additionally, you can pass custom parameters through the `UserData` field, which are returned as-is in the callback.
     *
     * @param request - SubmitMediaComprehensionJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SubmitMediaComprehensionJobResponse
     *
     * @param SubmitMediaComprehensionJobRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return SubmitMediaComprehensionJobResponse
     */
    public function submitMediaComprehensionJobWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->input) {
            @$query['Input'] = $request->input;
        }

        if (null !== $request->jobParams) {
            @$query['JobParams'] = $request->jobParams;
        }

        if (null !== $request->jobType) {
            @$query['JobType'] = $request->jobType;
        }

        if (null !== $request->userData) {
            @$query['UserData'] = $request->userData;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SubmitMediaComprehensionJob',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SubmitMediaComprehensionJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Submits a media content understanding job.
     *
     * @remarks
     * ## Request description
     * This API operation performs content understanding based on provided media files, such as video URLs. Additionally, you can pass custom parameters through the `UserData` field, which are returned as-is in the callback.
     *
     * @param request - SubmitMediaComprehensionJobRequest
     *
     * @returns SubmitMediaComprehensionJobResponse
     *
     * @param SubmitMediaComprehensionJobRequest $request
     *
     * @return SubmitMediaComprehensionJobResponse
     */
    public function submitMediaComprehensionJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->submitMediaComprehensionJobWithOptions($request, $runtime);
    }

    /**
     * Submits an intelligent video montage job.
     *
     * @remarks
     * Submit a single request to generate storyboards, supplement media, and complete editing. The job runs asynchronously and generates a vertical video with voiceover and no automatic subtitles by default.
     * **The IDs in the examples are masked.** When making a call, replace values containing **** with actual IDs that you have permission to use. When using the default voice, omit VoiceId.
     * **Quick configuration guide**
     * - To provide only media and requirements, fill in Input.Media and Input.Prompt, and set Config to {}.
     * - To fix the voiceover script and duration, fill in Input.CreativeScript and Config.DurationTarget. For deduplication across multiple plans, refer to Config.Shots.
     * - To select a voice or adjust the synthesis speed, refer to Config.Voiceover and Config.Supplement.Voiceover respectively.
     * - To retrieve only the timeline, adjust the pacing, or add background music, refer to Config.Assemble. To borrow the style of a reference video, refer to the reference editing section at the end.
     * ### First invocation
     * 1. Prepare 1 to 50 videos or images that you have permission to use. Replace the media IDs and URLs in the examples with your own values.
     * 2. Paste the corresponding JSON into the **Input** and **Config** input boxes in the OpenAPI Explorer. You can leave ProjectId empty for the first creation. When using an SDK, convert each object into a sequence once and pass them to the string parameters with the same names.
     * 3. After a successful commit, save the returned JobId and ProjectId. Use the JobId to invoke [GetMontageJob](https://api.aliyun.com/api/Yike/2026-07-07/GetMontageJob). Query the status every 5 to 10 seconds. Queued and Running indicate that the job is still being processed. When the status is Succeeded, parse the JSON array string in MontageJob.ResultUrls to obtain the final video. When the status is Failed, stop polling. For troubleshooting, keep the RequestId, JobId, and MontageJob.Stage.
     * **Simplest request**
     * Fill in the media and editing requirements in Input.
     * ```json
     * {
     *   "Media": [
     *     {
     *       "MediaId": "4a5f****e297"
     *     }
     *   ],
     *   "Prompt": "Edit a hoodie showcase video, highlight fabric details, and add a Chinese voiceover."
     * }
     * ```
     * Config is required. To use the default configurations, set it to {}.
     * ### Example 1: Generate a 10-second vertical video with voiceover based on the original script
     * **Input**: The following example uses a mix of media IDs and video URLs. Place the original voiceover script in CreativeScript and the shot requirements in Prompt.
     * ```json
     * {
     *   "Media": [
     *     {
     *       "MediaId": "4a5f****e297",
     *       "Type": "video",
     *       "Description": "Full-body shot of the hoodie"
     *     },
     *     {
     *       "MediaUrl": "https://example-bucket.oss-cn-shanghai.aliyuncs.com/sleeve.mp4",
     *       "Type": "video",
     *       "Description": "Close-up of cuffs and fabric"
     *     }
     *   ],
     *   "Prompt": "Edit according to the original voiceover script. First show the full-body effect, then cut to close-ups of the fabric and cuffs. Use only the provided footage.",
     *   "CreativeScript": "This hoodie has a loose fit, allowing you to raise your arms freely. The fabric is soft and skin-friendly, and the cuffs are gently gathered, making it simple and comfortable for daily wear."
     * }
     * ```
     * **Config**: Outputs a 1080 × 1920 video at 30 frames per second. Disabling automatic subtitles preserves the existing text in the original media.
     * ```json
     * {
     *   "DurationTarget": 10,
     *   "AspectRatio": "9:16",
     *   "Voiceover": {
     *     "VoiceId": "long****yue"
     *   },
     *   "SubtitleEnabled": false,
     *   "OutputMediaConfig": {
     *     "Width": 1080,
     *     "Height": 1920,
     *     "Fps": 30
     *   }
     * }
     * ```
     * ### Example 2: Preserve the original audio and retrieve only the editing timeline
     * Provide videos with audio in Input.Media, set Input.Prompt to "Preserve the original on-site audio and edit the complete operation process", and omit CreativeScript. Fill the following object into Config. After the job succeeds, parse MontageJob.Timelines. You do not need to wait for the final video URL.
     * ```json
     * {
     *   "Voiceover": {
     *     "Enabled": false
     *   },
     *   "PreserveOriginalAudio": true,
     *   "Assemble": {
     *     "RenderEnabled": false
     *   }
     * }
     * ```
     * ### Request parameter quick reference
     * The following tables list subfields by object. A dot indicates a nested level. For example, Voiceover.Enabled is written as {"Voiceover":{"Enabled":false}}. Field names and enum values are case-sensitive. Omit optional fields that are not used, and do not pass null. Write Boolean values as true or false, and do not enclose numbers in quotes.
     * | Field | Type | Required | Purpose and method |
     * | --- | --- | --- | --- |
     * | Input | String | Yes | The JSON string for media and creation requirements. It must include Media and Prompt. |
     * | Config | String | Yes | The JSON string for editing configuration. Set it to {} for the default configurations. Do not leave it empty. |
     * | ProjectId | String | No | The ID of an existing editing project. It must be 1 to 64 characters in length. If omitted, automatic creation is performed. Use JobId to query the node. |
     * ### Input: Media and creation requirements
     * | Field | Type | Required | Purpose and usage |
     * | --- | --- | --- | --- |
     * | Media | Object[] | Yes | 1 to 50 videos or images. You can use a mix of both. Do not pass the same media repeatedly. |
     * | Media[].MediaId | String | Mutually exclusive with MediaUrl | The registered media ID that you have permission to use. It must be 1 to 128 characters in length. |
     * | Media[].MediaUrl | String | Mutually exclusive with MediaId | A readable HTTP or HTTPS direct link to the media. It can be up to 4,096 characters in length. MediaURL is also supported, but the two spellings cannot be used at the same time. HTTPS is recommended. The service imports the media before editing. |
     * | Media[].Type | String | Required when MediaUrl is passed | Set to video for videos and image for images. It can be omitted when MediaId is used. |
     * | Media[].Description | String | No | Describes the footage. It can be up to 2,000 characters in length. For example, "Model raises arm, close-up of cuffs". |
     * | Prompt | String | Yes | 1 to 20,000 characters. Specifies the purpose, shot sequence, and pacing. The storyboard, media supplementation, and editing stages all receive this requirement. |
     * | CreativeScript | String | No | Specifies the original voiceover script. It must be 1 to 20,000 characters in length. If omitted, the voiceover can be planned based on the Prompt. When a script is provided, Prompt is still required, and ScriptCount can only be 1. |
     * | StructureDescription | String | No | 1 to 20,000 characters. For example, "First demonstrate the pain point, then show the operation, and finally summarize the effect". |
     * | Products | Object[] | No | Product information. Up to 1 item. For example, [{"Title":"Hooded sweatshirt","SellingPoints":["Soft","Loose fit"]}]. |
     * | Products[].Title | String | Required when product is provided | The product name. It must be 1 to 100 characters in length. |
     * | Products[].SellingPoints | String[] | No | A list of selling points. Up to 20 items, each 1 to 200 characters in length. |
     * | ReferenceMedia | Object | No | The reference video and sampling range. For details, see the "Reference editing" section below. |
     * **When using media URLs**, make sure that the URL import capability is enabled in the current region. Use direct links that include the domain name and file path, without ports, fragment identifiers, or encoded path separators. Private media must have read permissions, and temporary URLs must remain valid during the import period. Use registered MediaIds whenever possible.
     * ### Config: Duration, audio, and output specifications
     * Default values are used when the fields in the following table are not specified. Advanced configurations for storyboards, media supplementation, and editing are placed in the Shots, Supplement, and Assemble objects respectively.
     * | Field | Type | Required | Purpose and usage |
     * | --- | --- | --- | --- |
     * | DurationTarget | Number | No | The target duration in seconds. Valid values: 1.5 to 600. Decimals are supported. When set, the system plans for a fixed duration by default. If omitted, the duration is planned based on the Prompt and media. |
     * | AspectRatio | String | No | The aspect ratio of the final video. Valid values: 9:16 for vertical (default), 16:9 for horizontal, and 1:1 for square. |
     * | Voiceover.Enabled | Boolean | No | Specifies whether to arrange a voiceover. Default value: true. Set to false if no voiceover is needed, and omit VoiceId at the same time. |
     * | Voiceover.VoiceId | String | No | The ID of an available voice. It must be 1 to 160 characters in length. During automatic voiceover, if no voice, model, or intelligent voice selection is specified, the system uses the default voice. |
     * | SubtitleEnabled | Boolean | No | Specifies whether to add voiceover subtitles. Default value: false. Set to true if subtitles are needed. |
     * | PreserveOriginalAudio | Boolean | No | Specifies whether to preserve the original audio of the media. Default value: false. When using only the original audio, disable Voiceover.Enabled at the same time. |
     * | OutputMediaConfig.Width | Integer | Required when Height is specified | The output width in pixels. It must be an even number from 2 to 4,096. |
     * | OutputMediaConfig.Height | Integer | Required when Width is specified | The output height in pixels. It must be an even number from 2 to 4,096. The aspect ratio must match AspectRatio. |
     * | OutputMediaConfig.Fps | Integer | No | The frames per second. Valid values: 1 to 60. Default value: 30. |
     * When width and height are not specified, the resolution is 720 × 1280 for vertical, 1280 × 720 for horizontal, and 720 × 720 for square.
     * ### Config.AutoRepair: Automatic repair
     * | Field | Type | Required | Purpose and usage |
     * | --- | --- | --- | --- |
     * | Enabled | Boolean | No | Specifies whether to attempt to repair recoverable issues. Default value: true. |
     * | MaxRounds | Integer | No | The maximum number of repair rounds. Valid values: 0 to 5. Default value: 2. |
     * | AllowReplaceVisual | Boolean | No | Specifies whether to allow reselecting footage. Default value: true. |
     * | AllowRewriteNarration | Boolean | No | Specifies whether to allow rewriting the voiceover. Default value: false. Keep it disabled when the original script must be preserved. |
     * | AllowRegenerateVoiceover | Boolean | No | Specifies whether to allow regenerating the voiceover. Default value: false. When explicitly specifying a synthesis model and enabling regeneration, you must specify a matching VoiceId. |
     * **When specifying both duration and original script**, keep the default repair strategy and provide more available shots than the target duration requires. The job may still fail if the voiceover is too long, the footage is insufficient, or the speed adjustment exceeds the allowed range.
     * ### Config.Shots: Storyboard planning
     * You can omit the entire Shots object when you only need to specify the duration, aspect ratio, and voice. The availability of the following advanced configurations depends on the current region and enabled capabilities.
     * | Field | Type | Required | Purpose and usage |
     * | --- | --- | --- | --- |
     * | ScriptCount | Integer | No | The number of storyboard plans to generate. Valid values: 1 to 10. Default value: 1. It can only be 1 when CreativeScript is provided. |
     * | OutputLanguage | String | No | The output language. Valid values: zh for Chinese (default) and en for English. |
     * | Industry | String | No | The industry name. Default value: "General". For example, "Apparel". |
     * | CustomPrompt | String | No | Supplementary requirements used only for the storyboard. It must be 1 to 20,000 characters in length. Place full-process requirements in Input.Prompt. |
     * | Structure | String[] | No | Lists content segments in order. At least 1 item is required, and no duplicates are allowed. For example, ["Show finished product","Operation process","Effect comparison"]. |
     * | DurationPolicy.Mode | String | No | fixed sets a fixed target. Do not fill in Min or Max. flexible allows adjustment within a range. Fill in DurationTarget at the same time. |
     * | DurationPolicy.Min | Number | Required when flexible is used | The minimum duration in seconds. When setting a range, ensure 1.5 ≤ Min ≤ DurationTarget ≤ Max ≤ 600. |
     * | DurationPolicy.Max | Number | Required when flexible is used | The maximum duration in seconds. For example, if the target is 30 seconds, allow 28 to 32 seconds. |
     * | Voiceover.Speed | String | No | The estimated voiceover speed for the storyboard. Valid values: Slow, Normal (default), and Fast. |
     * | Voiceover.SpeechRate | Number | No | The estimated speech rate multiplier. Valid values: 0.5 to 2. It takes precedence over Speed. To adjust the actual synthesis speed, use Supplement.Voiceover.Speed. |
     * | PlanningStrategy | String | No | Valid values: auto (default), material_first, creative_first, and hybrid. |
     * | CreativeFreedom | String | No | The degree of creative freedom. Valid values: conservative, balanced (default), and exploratory. |
     * | MaterialPolicy.AllowSupplement | Boolean | No | Specifies whether to allow the storyboard to request additional footage. Default value: false. Voiceovers can still be generated when this is disabled. |
     * | MaterialPolicy.AllowedSources | String[] | No | Must include provided for your own media. You can add search for retrieval and generate for generation. By default, only your own media is used. When supplementation is enabled, retrieval is allowed by default. You must also configure the corresponding Supplement strategy. |
     * | Background.MediaId | String | Required when Background is set | The media ID of the full-video background image. It cannot be used together with Assemble.BackgroundTemplate. |
     * | Background.Scope | String | No | The scope of the background application. Only FullTimeline is supported. |
     * | Background.FitMode | String | No | Valid values: Contain to display fully (default) and Cover to fill and crop. |
     * | EditorialPreset | String | No | Set to Promo to use the promotional preset. If omitted, no preset is specified. EditorialPreset is set separately for each stage. |
     * **Deduplication rules for batch generation** are placed in Config.Shots.DiversityPolicy. It measures the overlap within the same job based on the time intervals of the source media.
     * | Field | Type | Required | Purpose and usage |
     * | --- | --- | --- | --- |
     * | Enabled | Boolean | No | Specifies whether to enable deduplication. Default value: false. |
     * | Scope | String | No | The effective scope. Only job is supported. |
     * | MaxPairwiseOverlapRatio | Number | No | The maximum allowed overlap ratio between any two plans. Valid values: 0 to 1. Default value: 0.2. |
     * | MaxSourceIntervalUses | Integer | No | The maximum number of times the same source interval can be used. Valid values: 1 to 10. Default value: 2. |
     * | ExemptRequiredSegments | Boolean | No | Specifies whether to exempt required segments. Default value: true. |
     * | OnInsufficient | String | No | When media is insufficient, partial_failure allows some plans to fail (default), and best_effort tries to minimize overlap. |
     * **Candidate shot evaluation** is placed in Config.Shots.EditorialPolicy. All quantities and durations are integers.
     * | Field | Type | Required | Purpose and usage |
     * | --- | --- | --- | --- |
     * | Enabled | Boolean | No | Specifies whether to evaluate the editing suitability of candidate clips. Default value: true. |
     * | MaxCandidates | Integer | No | The maximum number of candidates to evaluate. Valid values: 1 to 32. Default value: 12. |
     * | InitialCandidates | Integer | No | The number of candidates to evaluate in the first round. Valid values: 1 to 16. Default value: 6. It cannot exceed MaxCandidates. |
     * | MaxReviewSeconds | Integer | No | The maximum total duration of media to evaluate. Valid values: 1 to 600 seconds. Default value: 180. |
     * | MaxClipSeconds | Integer | No | The maximum evaluation duration for a single candidate. Valid values: 1 to 60 seconds. Default value: 30. |
     * | SamplingFps | Integer | No | The number of frames extracted per second during evaluation. Valid values: 2 to 10. Default value: 4. |
     * ### Config.Supplement: Media supplementation and synthesized voiceover
     * By default, the system retrieves footage from the input media, reuses existing image overlays and music, and does not automatically generate new videos or images. To use a specified voice for the voiceover, simply fill in Config.Voiceover.VoiceId.
     * #### Voiceover: Actual voiceover
     * | Field | Type | Required | Purpose and usage |
     * | --- | --- | --- | --- |
     * | Mode | String | No | Auto synthesizes on demand (default). ReuseOnly only reuses existing voiceovers. When reusing, pass only Mode and omit Config.Voiceover.VoiceId. You can omit the entire Supplement.Voiceover when voiceover is disabled. |
     * | Preset | String | No | Adaptive automatically selects a voiceover scheme. It is only used for Auto. You cannot specify VoiceId, Model, Speed, Volume, or SampleRate at the same time. |
     * | Model | String | Required when manually adjusting synthesis parameters | Select Wonder-TTS-2.0 or Wonder-TTS-3.0. It is only used for Auto. If a voice is specified, it must match the model. |
     * | Speed | Number | No | The synthesis speed multiplier. Valid values: 0.5 to 2. Default value: 1 when a model is specified. A value greater than 1 speeds up the voiceover. |
     * | Volume | Number | No | The synthesis volume multiplier. Valid values: 0.5 to 2. Default value: 1 when a model is specified. |
     * | SampleRate | Integer | No | The sampling rate in Hz. Valid values: 8000, 16000, 22050, 24000, 32000, 44100, or 48000. Default value: 24000 when a model is specified. |
     * For example, the following Config estimates the voiceover duration at a 1.1× speech rate and synthesizes the voiceover. The first parameter is used for shot selection, and the second parameter affects the synthesized audio. The final video will also be adapted to the duration according to DurationFit.
     * ```json
     * {
     *   "Shots": {
     *     "Voiceover": {
     *       "SpeechRate": 1.1
     *     }
     *   },
     *   "Supplement": {
     *     "Voiceover": {
     *       "Mode": "Auto",
     *       "Model": "Wonder-TTS-3.0",
     *       "Speed": 1.1
     *     }
     *   }
     * }
     * ```
     * #### Visual, ImageOverlay, and Music: Media supplementation strategies
     * Visual controls the main footage. The default is SearchOnly, with 3 candidates. ImageOverlay controls image overlays, and Music controls the background music in the storyboard. The default for both is ReuseOnly, with 1 candidate. The fields in the following table are written into the corresponding objects, such as Config.Supplement.Visual.Strategy.
     * | Field | Type | Required | Purpose and usage |
     * | --- | --- | --- | --- |
     * | Strategy | String | No | ReuseOnly reuses only, SearchOnly searches only, SearchThenGenerate searches first and then generates, and GenerateOnly generates only. Music only supports the first two. |
     * | CandidateCount | Integer | No | The number of candidates. Valid values: 1 to 10. |
     * | Search.Sources | String[] | No | Can be filled for search-only strategies. InputMedia uses input media (default), and SearchLibrary uses the media library. Both can be specified at the same time, but no duplicates are allowed. |
     * | Search.SearchLibraryIds | String[] | Required when SearchLibrary is selected | 1 to 20 media library IDs that you have permission to search. No duplicates are allowed. Omit if no media library is selected. |
     * | Generation.AllowedMediaTypes | String[] | Required for generation strategies | Specifies the types that can be generated. For Visual, you can fill in ["video","image"] or one of them. For ImageOverlay, you can only fill in ["image"]. |
     * | Generation.ReferenceMediaIds | String[] | No | Can be filled for generation-only strategies. Up to 20 unique generation reference media IDs. Do not use the IDs from Input.ReferenceMedia. |
     * #### GenerationBudget: Generation quota
     * | Field | Type | Required | Purpose and usage |
     * | --- | --- | --- | --- |
     * | MaxVideoSeconds | Number | No | The total number of seconds of video that can be generated. Must be non-negative. Default value: 0. |
     * | MaxImages | Integer | No | The total number of images that can be generated. Must be non-negative. Default value: 0. |
     * | MaxAttemptsPerSlot | Integer | No | The maximum number of attempts per media slot. Valid values: 1 to 3. Default value: 2. |
     * When using a generation strategy, set a positive quota for at least one allowed media type. When no generation strategy is used, the video and image quotas must be 0 or omitted. Generation quotas do not apply to repair rounds.
     * For example, the following Config allows searching the input media when your own media is insufficient, and generates up to two images if footage is still lacking. If only original footage is allowed, omit this configuration.
     * ```json
     * {
     *   "Shots": {
     *     "MaterialPolicy": {
     *       "AllowSupplement": true,
     *       "AllowedSources": [
     *         "provided",
     *         "search",
     *         "generate"
     *       ]
     *     }
     *   },
     *   "Supplement": {
     *     "Visual": {
     *       "Strategy": "SearchThenGenerate",
     *       "Search": {
     *         "Sources": [
     *           "InputMedia"
     *         ]
     *       },
     *       "Generation": {
     *         "AllowedMediaTypes": [
     *           "image"
     *         ]
     *       }
     *     },
     *     "GenerationBudget": {
     *       "MaxImages": 2
     *     }
     *   }
     * }
     * ```
     * ### Config.Assemble: Editing and output
     * | Field | Type | Required | Purpose and usage |
     * | --- | --- | --- | --- |
     * | SelectionMode | String | No | QualityFirst prioritizes candidates with better quality (default). PreferDiversity prioritizes diversity. |
     * | DurationFit | String | No | GlobalSpeed assembles first and then adjusts the overall time (default). Speed allows clip speed changes to fit the duration. Constraints edits according to existing duration constraints. When using a fixed duration and preserving the original script, use the default value first. |
     * | RenderEnabled | Boolean | No | Default value: true, which renders the final video. Set to false to generate only the timeline. This field is placed in Assemble, while the subtitle switch is placed under Config. |
     * | QualityFailurePolicy | String | No | When quality does not meet the standards, DeliverPreview returns a preview if deliverable (default), and Fail marks the job as failed. Errors such as the inability to assemble a timeline may still cause failure. |
     * | PacingPolicy.Style | String | No | The editing pacing. Natural (default) or Fast, which allows denser shot transitions. |
     * | KenBurnsEnabled | Boolean | No | Specifies whether to apply slow zoom or pan effects to static images. |
     * | BackgroundTemplate | String | No | wanjingyike-v1 is a built-in background. It only supports horizontal and vertical formats. It cannot be used together with the full-video background in the storyboard. |
     * | SourceFraming | Object[] | No | Specifies the framing range for original video intervals. Up to 100 items. Each item must fill in all fields listed below. |
     * | CreativeEditing | Object | No | Configures visual packaging such as titles and transitions, as well as sound effects. |
     * | BackgroundMusic | Object | No | Specifies or generates background music for the entire video. Do not set this repeatedly if the storyboard has already arranged background music. |
     * | SoundEffects | Object | No | Generates foley sounds for on-screen actions. |
     * | EditingKnowledge | Object | No | Retrieves editing methods based on specified conditions. |
     * **Framing example**: In SourceFraming, each item uses MediaId to specify the original video. Start and End are the start and end seconds of the source video, satisfying 0 ≤ Start < End. Intervals for the same media cannot overlap. X and Y are the coordinates of the upper-left corner, ranging from 0 to 1. Width and Height are the width and height ratios, ranging from 0.01 to 1. The rectangle must not exceed the frame. The following object crops the middle 80% width from the 2nd to the 6th second.
     * ```json
     * {"MediaId":"4a5f****e297","Start":2,"End":6,"X":0.1,"Y":0,"Width":0.8,"Height":1}
     * ```
     * #### CreativeEditing: Creative packaging
     * | Field | Type | Required | Purpose and usage |
     * | --- | --- | --- | --- |
     * | Enabled | Boolean | No | Set to true to enable autonomous packaging. If this object is passed but Enabled is omitted in non-reference editing, the default is false. Reference editing enables this by default. |
     * | Brief | String | No | Packaging requirements. Up to 2,000 characters. For example, "Display a concise title only at the beginning". |
     * | AllowedEffects | String[] | No | Allowed effect categories. No duplicates. Select from the list below when only some effects are needed. |
     * | RequiredEffects | String[] | No | Required categories. Default is empty. Packaging must be enabled, and the selected items must be within the allowed range. |
     * | AllowVisualTransitions | Boolean | No | Specifies whether to allow visual transitions. Default is false for normal packaging. It must be enabled when Transition or GraphicTransition is required. |
     * | RequireApplied | Boolean | No | Specifies whether to require the actual application of effects. Default value: false. When enabled, packaging must be enabled and at least one category of effects must be allowed. |
     * | PreferredEffectIds | String[] | No | Preferred effect IDs. Up to 20 unique valid catalog IDs. |
     * Supported effect categories include Title, Motion, Music, SoundEffect, Transition, Sticker, TextMotion, Inset, GraphicTransition, Accent, Layout, LayerComposition, VFX, Filter, and Bubble.
     * #### BackgroundMusic and SoundEffects: Background music and foley
     * | Field | Type | Required | Purpose and usage |
     * | --- | --- | --- | --- |
     * | Mode | String | Required when this object is specified | Background music supports Reuse or Generate. Foley only supports Generate. |
     * | MediaId | String | Required when reusing music | The media ID of the music you have permission to use. When reusing, omit Model, Brief, and MaxGenerationJobs. |
     * | Model | String | No | Used only for generation. Supports Wonder-Audio-1.5. If omitted, this model is used. |
     * | MaxGenerationJobs | Integer | Required for generation | The maximum number of jobs for each audio type. The minimum is Shots.ScriptCount, and the maximum is 10. RenderEnabled must be enabled during generation, and MediaId cannot be passed. |
     * | Required | Boolean | No | Specifies whether this type of audio must be delivered. Default value: true for background music and false for foley. |
     * | Brief | String | No | Can be filled only when generating background music. Up to 1,000 characters. Describes the style of the background music. |
     * | AllowLoop | Boolean | No | Can be filled only for background music. Specifies whether to allow looping. Default value: false. |
     * | DuckUnderSpeech | Boolean | No | Can be filled only for background music. Specifies whether to automatically lower the music volume during voiceovers. Default value: true. |
     * When autonomous packaging is enabled at the same time, the allowed effects must include the corresponding Music or SoundEffect. Use Required to control whether it is mandatory, and do not repeat the requirement in RequiredEffects.
     * #### EditingKnowledge: Editing method retrieval
     * | Field | Type | Required | Purpose and usage |
     * | --- | --- | --- | --- |
     * | Enabled | Boolean | No | Specifies whether to enable this feature. Default value: false. |
     * | Query | String | No | The search query. Up to 2,000 characters. |
     * | MethodIds | String[] | No | Limits the editing methods. Up to 20 unique method IDs. |
     * | Limit | Integer | No | The number of returned items. Valid values: 1 to 10. Default value: 5. |
     * ### Shared options for media supplementation and editing
     * The following fields are filled into Config.Supplement or Config.Assemble respectively, and only take effect in the respective stage.
     * | Field | Type | Required | Purpose and usage |
     * | --- | --- | --- | --- |
     * | ValidationMode | String | No | Deferred defers some checks (default). Strict performs strict validation. |
     * | ReviewMode | String | No | Draft performs draft-level evaluation (default). Full performs full evaluation. It does not exempt media authorization and necessary format validation. |
     * | EditorialPreset | String | No | Promo for the promotional preset. The storyboard also supports specifying it separately under Config.Shots. |
     * ### Reference editing
     * When you need to borrow the style of another video, specify the reference video in Input.ReferenceMedia. Do not use the reference video as production media, background, background music, or generation reference image. Keep creative packaging enabled, and do not enable AllowRewriteNarration.
     * | Field | Type | Required | Purpose and usage |
     * | --- | --- | --- | --- |
     * | ReferenceMedia.MediaId | String | Required when a reference video is provided | The ID of an independent reference video. It must be 1 to 128 characters in length and contain only letters, numbers, underscores, or hyphens. URLs are not supported. |
     * | ReferenceMedia.StartTime | Number | No | The sampling start time in seconds. Must be non-negative. Default value: 0. |
     * | ReferenceMedia.EndTime | Number | No | The sampling end time in seconds. Must be greater than StartTime. |
     * | ReferenceMedia.Crop | Number[] | No | Fill in the relative frame ratios as [x,y,width,height]. Each value ranges from 0 to 1. Width and height must be greater than 0, and the area must not exceed the boundaries. |
     * Config.ReferenceEditing is only available when a reference video is provided. When this object is omitted, the system adaptively references all dimensions.
     * | Field | Type | Required | Purpose and usage |
     * | --- | --- | --- | --- |
     * | Mode | String | No | Only Adaptive is supported for adaptive referencing. |
     * | PreserveNarration | Boolean | No | Preserves the original voiceover script. Only true is supported. |
     * | Dimensions | Object | No | Controls each dimension with a Boolean value. When the entire object is omitted, all dimensions are enabled. After filling it in, only dimensions explicitly set to true are enabled. At least 1 item must be selected. |
     * | Priority | String[] | No | The dimensions to prioritize. You can only fill in enabled names, and no duplicates are allowed. |
     * Optional dimensions include Typography, VisualEffects, Transitions, Layout, ColorStyle, ShotRhythm, and CameraMotion.
     * For example, to borrow only the pacing and transitions, add {"ReferenceMedia":{"MediaId":"reference_video_ID"}} to Input, and add the following fields to Config.
     * ```json
     * {
     *   "ReferenceEditing": {
     *     "Dimensions": {
     *       "ShotRhythm": true,
     *       "Transitions": true
     *     },
     *     "Priority": [
     *       "ShotRhythm"
     *     ]
     *   }
     * }
     * ```
     *
     * @param request - SubmitMontageJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SubmitMontageJobResponse
     *
     * @param SubmitMontageJobRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return SubmitMontageJobResponse
     */
    public function submitMontageJobWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->config) {
            @$query['Config'] = $request->config;
        }

        if (null !== $request->input) {
            @$query['Input'] = $request->input;
        }

        if (null !== $request->projectId) {
            @$query['ProjectId'] = $request->projectId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SubmitMontageJob',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SubmitMontageJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Submits an intelligent video montage job.
     *
     * @remarks
     * Submit a single request to generate storyboards, supplement media, and complete editing. The job runs asynchronously and generates a vertical video with voiceover and no automatic subtitles by default.
     * **The IDs in the examples are masked.** When making a call, replace values containing **** with actual IDs that you have permission to use. When using the default voice, omit VoiceId.
     * **Quick configuration guide**
     * - To provide only media and requirements, fill in Input.Media and Input.Prompt, and set Config to {}.
     * - To fix the voiceover script and duration, fill in Input.CreativeScript and Config.DurationTarget. For deduplication across multiple plans, refer to Config.Shots.
     * - To select a voice or adjust the synthesis speed, refer to Config.Voiceover and Config.Supplement.Voiceover respectively.
     * - To retrieve only the timeline, adjust the pacing, or add background music, refer to Config.Assemble. To borrow the style of a reference video, refer to the reference editing section at the end.
     * ### First invocation
     * 1. Prepare 1 to 50 videos or images that you have permission to use. Replace the media IDs and URLs in the examples with your own values.
     * 2. Paste the corresponding JSON into the **Input** and **Config** input boxes in the OpenAPI Explorer. You can leave ProjectId empty for the first creation. When using an SDK, convert each object into a sequence once and pass them to the string parameters with the same names.
     * 3. After a successful commit, save the returned JobId and ProjectId. Use the JobId to invoke [GetMontageJob](https://api.aliyun.com/api/Yike/2026-07-07/GetMontageJob). Query the status every 5 to 10 seconds. Queued and Running indicate that the job is still being processed. When the status is Succeeded, parse the JSON array string in MontageJob.ResultUrls to obtain the final video. When the status is Failed, stop polling. For troubleshooting, keep the RequestId, JobId, and MontageJob.Stage.
     * **Simplest request**
     * Fill in the media and editing requirements in Input.
     * ```json
     * {
     *   "Media": [
     *     {
     *       "MediaId": "4a5f****e297"
     *     }
     *   ],
     *   "Prompt": "Edit a hoodie showcase video, highlight fabric details, and add a Chinese voiceover."
     * }
     * ```
     * Config is required. To use the default configurations, set it to {}.
     * ### Example 1: Generate a 10-second vertical video with voiceover based on the original script
     * **Input**: The following example uses a mix of media IDs and video URLs. Place the original voiceover script in CreativeScript and the shot requirements in Prompt.
     * ```json
     * {
     *   "Media": [
     *     {
     *       "MediaId": "4a5f****e297",
     *       "Type": "video",
     *       "Description": "Full-body shot of the hoodie"
     *     },
     *     {
     *       "MediaUrl": "https://example-bucket.oss-cn-shanghai.aliyuncs.com/sleeve.mp4",
     *       "Type": "video",
     *       "Description": "Close-up of cuffs and fabric"
     *     }
     *   ],
     *   "Prompt": "Edit according to the original voiceover script. First show the full-body effect, then cut to close-ups of the fabric and cuffs. Use only the provided footage.",
     *   "CreativeScript": "This hoodie has a loose fit, allowing you to raise your arms freely. The fabric is soft and skin-friendly, and the cuffs are gently gathered, making it simple and comfortable for daily wear."
     * }
     * ```
     * **Config**: Outputs a 1080 × 1920 video at 30 frames per second. Disabling automatic subtitles preserves the existing text in the original media.
     * ```json
     * {
     *   "DurationTarget": 10,
     *   "AspectRatio": "9:16",
     *   "Voiceover": {
     *     "VoiceId": "long****yue"
     *   },
     *   "SubtitleEnabled": false,
     *   "OutputMediaConfig": {
     *     "Width": 1080,
     *     "Height": 1920,
     *     "Fps": 30
     *   }
     * }
     * ```
     * ### Example 2: Preserve the original audio and retrieve only the editing timeline
     * Provide videos with audio in Input.Media, set Input.Prompt to "Preserve the original on-site audio and edit the complete operation process", and omit CreativeScript. Fill the following object into Config. After the job succeeds, parse MontageJob.Timelines. You do not need to wait for the final video URL.
     * ```json
     * {
     *   "Voiceover": {
     *     "Enabled": false
     *   },
     *   "PreserveOriginalAudio": true,
     *   "Assemble": {
     *     "RenderEnabled": false
     *   }
     * }
     * ```
     * ### Request parameter quick reference
     * The following tables list subfields by object. A dot indicates a nested level. For example, Voiceover.Enabled is written as {"Voiceover":{"Enabled":false}}. Field names and enum values are case-sensitive. Omit optional fields that are not used, and do not pass null. Write Boolean values as true or false, and do not enclose numbers in quotes.
     * | Field | Type | Required | Purpose and method |
     * | --- | --- | --- | --- |
     * | Input | String | Yes | The JSON string for media and creation requirements. It must include Media and Prompt. |
     * | Config | String | Yes | The JSON string for editing configuration. Set it to {} for the default configurations. Do not leave it empty. |
     * | ProjectId | String | No | The ID of an existing editing project. It must be 1 to 64 characters in length. If omitted, automatic creation is performed. Use JobId to query the node. |
     * ### Input: Media and creation requirements
     * | Field | Type | Required | Purpose and usage |
     * | --- | --- | --- | --- |
     * | Media | Object[] | Yes | 1 to 50 videos or images. You can use a mix of both. Do not pass the same media repeatedly. |
     * | Media[].MediaId | String | Mutually exclusive with MediaUrl | The registered media ID that you have permission to use. It must be 1 to 128 characters in length. |
     * | Media[].MediaUrl | String | Mutually exclusive with MediaId | A readable HTTP or HTTPS direct link to the media. It can be up to 4,096 characters in length. MediaURL is also supported, but the two spellings cannot be used at the same time. HTTPS is recommended. The service imports the media before editing. |
     * | Media[].Type | String | Required when MediaUrl is passed | Set to video for videos and image for images. It can be omitted when MediaId is used. |
     * | Media[].Description | String | No | Describes the footage. It can be up to 2,000 characters in length. For example, "Model raises arm, close-up of cuffs". |
     * | Prompt | String | Yes | 1 to 20,000 characters. Specifies the purpose, shot sequence, and pacing. The storyboard, media supplementation, and editing stages all receive this requirement. |
     * | CreativeScript | String | No | Specifies the original voiceover script. It must be 1 to 20,000 characters in length. If omitted, the voiceover can be planned based on the Prompt. When a script is provided, Prompt is still required, and ScriptCount can only be 1. |
     * | StructureDescription | String | No | 1 to 20,000 characters. For example, "First demonstrate the pain point, then show the operation, and finally summarize the effect". |
     * | Products | Object[] | No | Product information. Up to 1 item. For example, [{"Title":"Hooded sweatshirt","SellingPoints":["Soft","Loose fit"]}]. |
     * | Products[].Title | String | Required when product is provided | The product name. It must be 1 to 100 characters in length. |
     * | Products[].SellingPoints | String[] | No | A list of selling points. Up to 20 items, each 1 to 200 characters in length. |
     * | ReferenceMedia | Object | No | The reference video and sampling range. For details, see the "Reference editing" section below. |
     * **When using media URLs**, make sure that the URL import capability is enabled in the current region. Use direct links that include the domain name and file path, without ports, fragment identifiers, or encoded path separators. Private media must have read permissions, and temporary URLs must remain valid during the import period. Use registered MediaIds whenever possible.
     * ### Config: Duration, audio, and output specifications
     * Default values are used when the fields in the following table are not specified. Advanced configurations for storyboards, media supplementation, and editing are placed in the Shots, Supplement, and Assemble objects respectively.
     * | Field | Type | Required | Purpose and usage |
     * | --- | --- | --- | --- |
     * | DurationTarget | Number | No | The target duration in seconds. Valid values: 1.5 to 600. Decimals are supported. When set, the system plans for a fixed duration by default. If omitted, the duration is planned based on the Prompt and media. |
     * | AspectRatio | String | No | The aspect ratio of the final video. Valid values: 9:16 for vertical (default), 16:9 for horizontal, and 1:1 for square. |
     * | Voiceover.Enabled | Boolean | No | Specifies whether to arrange a voiceover. Default value: true. Set to false if no voiceover is needed, and omit VoiceId at the same time. |
     * | Voiceover.VoiceId | String | No | The ID of an available voice. It must be 1 to 160 characters in length. During automatic voiceover, if no voice, model, or intelligent voice selection is specified, the system uses the default voice. |
     * | SubtitleEnabled | Boolean | No | Specifies whether to add voiceover subtitles. Default value: false. Set to true if subtitles are needed. |
     * | PreserveOriginalAudio | Boolean | No | Specifies whether to preserve the original audio of the media. Default value: false. When using only the original audio, disable Voiceover.Enabled at the same time. |
     * | OutputMediaConfig.Width | Integer | Required when Height is specified | The output width in pixels. It must be an even number from 2 to 4,096. |
     * | OutputMediaConfig.Height | Integer | Required when Width is specified | The output height in pixels. It must be an even number from 2 to 4,096. The aspect ratio must match AspectRatio. |
     * | OutputMediaConfig.Fps | Integer | No | The frames per second. Valid values: 1 to 60. Default value: 30. |
     * When width and height are not specified, the resolution is 720 × 1280 for vertical, 1280 × 720 for horizontal, and 720 × 720 for square.
     * ### Config.AutoRepair: Automatic repair
     * | Field | Type | Required | Purpose and usage |
     * | --- | --- | --- | --- |
     * | Enabled | Boolean | No | Specifies whether to attempt to repair recoverable issues. Default value: true. |
     * | MaxRounds | Integer | No | The maximum number of repair rounds. Valid values: 0 to 5. Default value: 2. |
     * | AllowReplaceVisual | Boolean | No | Specifies whether to allow reselecting footage. Default value: true. |
     * | AllowRewriteNarration | Boolean | No | Specifies whether to allow rewriting the voiceover. Default value: false. Keep it disabled when the original script must be preserved. |
     * | AllowRegenerateVoiceover | Boolean | No | Specifies whether to allow regenerating the voiceover. Default value: false. When explicitly specifying a synthesis model and enabling regeneration, you must specify a matching VoiceId. |
     * **When specifying both duration and original script**, keep the default repair strategy and provide more available shots than the target duration requires. The job may still fail if the voiceover is too long, the footage is insufficient, or the speed adjustment exceeds the allowed range.
     * ### Config.Shots: Storyboard planning
     * You can omit the entire Shots object when you only need to specify the duration, aspect ratio, and voice. The availability of the following advanced configurations depends on the current region and enabled capabilities.
     * | Field | Type | Required | Purpose and usage |
     * | --- | --- | --- | --- |
     * | ScriptCount | Integer | No | The number of storyboard plans to generate. Valid values: 1 to 10. Default value: 1. It can only be 1 when CreativeScript is provided. |
     * | OutputLanguage | String | No | The output language. Valid values: zh for Chinese (default) and en for English. |
     * | Industry | String | No | The industry name. Default value: "General". For example, "Apparel". |
     * | CustomPrompt | String | No | Supplementary requirements used only for the storyboard. It must be 1 to 20,000 characters in length. Place full-process requirements in Input.Prompt. |
     * | Structure | String[] | No | Lists content segments in order. At least 1 item is required, and no duplicates are allowed. For example, ["Show finished product","Operation process","Effect comparison"]. |
     * | DurationPolicy.Mode | String | No | fixed sets a fixed target. Do not fill in Min or Max. flexible allows adjustment within a range. Fill in DurationTarget at the same time. |
     * | DurationPolicy.Min | Number | Required when flexible is used | The minimum duration in seconds. When setting a range, ensure 1.5 ≤ Min ≤ DurationTarget ≤ Max ≤ 600. |
     * | DurationPolicy.Max | Number | Required when flexible is used | The maximum duration in seconds. For example, if the target is 30 seconds, allow 28 to 32 seconds. |
     * | Voiceover.Speed | String | No | The estimated voiceover speed for the storyboard. Valid values: Slow, Normal (default), and Fast. |
     * | Voiceover.SpeechRate | Number | No | The estimated speech rate multiplier. Valid values: 0.5 to 2. It takes precedence over Speed. To adjust the actual synthesis speed, use Supplement.Voiceover.Speed. |
     * | PlanningStrategy | String | No | Valid values: auto (default), material_first, creative_first, and hybrid. |
     * | CreativeFreedom | String | No | The degree of creative freedom. Valid values: conservative, balanced (default), and exploratory. |
     * | MaterialPolicy.AllowSupplement | Boolean | No | Specifies whether to allow the storyboard to request additional footage. Default value: false. Voiceovers can still be generated when this is disabled. |
     * | MaterialPolicy.AllowedSources | String[] | No | Must include provided for your own media. You can add search for retrieval and generate for generation. By default, only your own media is used. When supplementation is enabled, retrieval is allowed by default. You must also configure the corresponding Supplement strategy. |
     * | Background.MediaId | String | Required when Background is set | The media ID of the full-video background image. It cannot be used together with Assemble.BackgroundTemplate. |
     * | Background.Scope | String | No | The scope of the background application. Only FullTimeline is supported. |
     * | Background.FitMode | String | No | Valid values: Contain to display fully (default) and Cover to fill and crop. |
     * | EditorialPreset | String | No | Set to Promo to use the promotional preset. If omitted, no preset is specified. EditorialPreset is set separately for each stage. |
     * **Deduplication rules for batch generation** are placed in Config.Shots.DiversityPolicy. It measures the overlap within the same job based on the time intervals of the source media.
     * | Field | Type | Required | Purpose and usage |
     * | --- | --- | --- | --- |
     * | Enabled | Boolean | No | Specifies whether to enable deduplication. Default value: false. |
     * | Scope | String | No | The effective scope. Only job is supported. |
     * | MaxPairwiseOverlapRatio | Number | No | The maximum allowed overlap ratio between any two plans. Valid values: 0 to 1. Default value: 0.2. |
     * | MaxSourceIntervalUses | Integer | No | The maximum number of times the same source interval can be used. Valid values: 1 to 10. Default value: 2. |
     * | ExemptRequiredSegments | Boolean | No | Specifies whether to exempt required segments. Default value: true. |
     * | OnInsufficient | String | No | When media is insufficient, partial_failure allows some plans to fail (default), and best_effort tries to minimize overlap. |
     * **Candidate shot evaluation** is placed in Config.Shots.EditorialPolicy. All quantities and durations are integers.
     * | Field | Type | Required | Purpose and usage |
     * | --- | --- | --- | --- |
     * | Enabled | Boolean | No | Specifies whether to evaluate the editing suitability of candidate clips. Default value: true. |
     * | MaxCandidates | Integer | No | The maximum number of candidates to evaluate. Valid values: 1 to 32. Default value: 12. |
     * | InitialCandidates | Integer | No | The number of candidates to evaluate in the first round. Valid values: 1 to 16. Default value: 6. It cannot exceed MaxCandidates. |
     * | MaxReviewSeconds | Integer | No | The maximum total duration of media to evaluate. Valid values: 1 to 600 seconds. Default value: 180. |
     * | MaxClipSeconds | Integer | No | The maximum evaluation duration for a single candidate. Valid values: 1 to 60 seconds. Default value: 30. |
     * | SamplingFps | Integer | No | The number of frames extracted per second during evaluation. Valid values: 2 to 10. Default value: 4. |
     * ### Config.Supplement: Media supplementation and synthesized voiceover
     * By default, the system retrieves footage from the input media, reuses existing image overlays and music, and does not automatically generate new videos or images. To use a specified voice for the voiceover, simply fill in Config.Voiceover.VoiceId.
     * #### Voiceover: Actual voiceover
     * | Field | Type | Required | Purpose and usage |
     * | --- | --- | --- | --- |
     * | Mode | String | No | Auto synthesizes on demand (default). ReuseOnly only reuses existing voiceovers. When reusing, pass only Mode and omit Config.Voiceover.VoiceId. You can omit the entire Supplement.Voiceover when voiceover is disabled. |
     * | Preset | String | No | Adaptive automatically selects a voiceover scheme. It is only used for Auto. You cannot specify VoiceId, Model, Speed, Volume, or SampleRate at the same time. |
     * | Model | String | Required when manually adjusting synthesis parameters | Select Wonder-TTS-2.0 or Wonder-TTS-3.0. It is only used for Auto. If a voice is specified, it must match the model. |
     * | Speed | Number | No | The synthesis speed multiplier. Valid values: 0.5 to 2. Default value: 1 when a model is specified. A value greater than 1 speeds up the voiceover. |
     * | Volume | Number | No | The synthesis volume multiplier. Valid values: 0.5 to 2. Default value: 1 when a model is specified. |
     * | SampleRate | Integer | No | The sampling rate in Hz. Valid values: 8000, 16000, 22050, 24000, 32000, 44100, or 48000. Default value: 24000 when a model is specified. |
     * For example, the following Config estimates the voiceover duration at a 1.1× speech rate and synthesizes the voiceover. The first parameter is used for shot selection, and the second parameter affects the synthesized audio. The final video will also be adapted to the duration according to DurationFit.
     * ```json
     * {
     *   "Shots": {
     *     "Voiceover": {
     *       "SpeechRate": 1.1
     *     }
     *   },
     *   "Supplement": {
     *     "Voiceover": {
     *       "Mode": "Auto",
     *       "Model": "Wonder-TTS-3.0",
     *       "Speed": 1.1
     *     }
     *   }
     * }
     * ```
     * #### Visual, ImageOverlay, and Music: Media supplementation strategies
     * Visual controls the main footage. The default is SearchOnly, with 3 candidates. ImageOverlay controls image overlays, and Music controls the background music in the storyboard. The default for both is ReuseOnly, with 1 candidate. The fields in the following table are written into the corresponding objects, such as Config.Supplement.Visual.Strategy.
     * | Field | Type | Required | Purpose and usage |
     * | --- | --- | --- | --- |
     * | Strategy | String | No | ReuseOnly reuses only, SearchOnly searches only, SearchThenGenerate searches first and then generates, and GenerateOnly generates only. Music only supports the first two. |
     * | CandidateCount | Integer | No | The number of candidates. Valid values: 1 to 10. |
     * | Search.Sources | String[] | No | Can be filled for search-only strategies. InputMedia uses input media (default), and SearchLibrary uses the media library. Both can be specified at the same time, but no duplicates are allowed. |
     * | Search.SearchLibraryIds | String[] | Required when SearchLibrary is selected | 1 to 20 media library IDs that you have permission to search. No duplicates are allowed. Omit if no media library is selected. |
     * | Generation.AllowedMediaTypes | String[] | Required for generation strategies | Specifies the types that can be generated. For Visual, you can fill in ["video","image"] or one of them. For ImageOverlay, you can only fill in ["image"]. |
     * | Generation.ReferenceMediaIds | String[] | No | Can be filled for generation-only strategies. Up to 20 unique generation reference media IDs. Do not use the IDs from Input.ReferenceMedia. |
     * #### GenerationBudget: Generation quota
     * | Field | Type | Required | Purpose and usage |
     * | --- | --- | --- | --- |
     * | MaxVideoSeconds | Number | No | The total number of seconds of video that can be generated. Must be non-negative. Default value: 0. |
     * | MaxImages | Integer | No | The total number of images that can be generated. Must be non-negative. Default value: 0. |
     * | MaxAttemptsPerSlot | Integer | No | The maximum number of attempts per media slot. Valid values: 1 to 3. Default value: 2. |
     * When using a generation strategy, set a positive quota for at least one allowed media type. When no generation strategy is used, the video and image quotas must be 0 or omitted. Generation quotas do not apply to repair rounds.
     * For example, the following Config allows searching the input media when your own media is insufficient, and generates up to two images if footage is still lacking. If only original footage is allowed, omit this configuration.
     * ```json
     * {
     *   "Shots": {
     *     "MaterialPolicy": {
     *       "AllowSupplement": true,
     *       "AllowedSources": [
     *         "provided",
     *         "search",
     *         "generate"
     *       ]
     *     }
     *   },
     *   "Supplement": {
     *     "Visual": {
     *       "Strategy": "SearchThenGenerate",
     *       "Search": {
     *         "Sources": [
     *           "InputMedia"
     *         ]
     *       },
     *       "Generation": {
     *         "AllowedMediaTypes": [
     *           "image"
     *         ]
     *       }
     *     },
     *     "GenerationBudget": {
     *       "MaxImages": 2
     *     }
     *   }
     * }
     * ```
     * ### Config.Assemble: Editing and output
     * | Field | Type | Required | Purpose and usage |
     * | --- | --- | --- | --- |
     * | SelectionMode | String | No | QualityFirst prioritizes candidates with better quality (default). PreferDiversity prioritizes diversity. |
     * | DurationFit | String | No | GlobalSpeed assembles first and then adjusts the overall time (default). Speed allows clip speed changes to fit the duration. Constraints edits according to existing duration constraints. When using a fixed duration and preserving the original script, use the default value first. |
     * | RenderEnabled | Boolean | No | Default value: true, which renders the final video. Set to false to generate only the timeline. This field is placed in Assemble, while the subtitle switch is placed under Config. |
     * | QualityFailurePolicy | String | No | When quality does not meet the standards, DeliverPreview returns a preview if deliverable (default), and Fail marks the job as failed. Errors such as the inability to assemble a timeline may still cause failure. |
     * | PacingPolicy.Style | String | No | The editing pacing. Natural (default) or Fast, which allows denser shot transitions. |
     * | KenBurnsEnabled | Boolean | No | Specifies whether to apply slow zoom or pan effects to static images. |
     * | BackgroundTemplate | String | No | wanjingyike-v1 is a built-in background. It only supports horizontal and vertical formats. It cannot be used together with the full-video background in the storyboard. |
     * | SourceFraming | Object[] | No | Specifies the framing range for original video intervals. Up to 100 items. Each item must fill in all fields listed below. |
     * | CreativeEditing | Object | No | Configures visual packaging such as titles and transitions, as well as sound effects. |
     * | BackgroundMusic | Object | No | Specifies or generates background music for the entire video. Do not set this repeatedly if the storyboard has already arranged background music. |
     * | SoundEffects | Object | No | Generates foley sounds for on-screen actions. |
     * | EditingKnowledge | Object | No | Retrieves editing methods based on specified conditions. |
     * **Framing example**: In SourceFraming, each item uses MediaId to specify the original video. Start and End are the start and end seconds of the source video, satisfying 0 ≤ Start < End. Intervals for the same media cannot overlap. X and Y are the coordinates of the upper-left corner, ranging from 0 to 1. Width and Height are the width and height ratios, ranging from 0.01 to 1. The rectangle must not exceed the frame. The following object crops the middle 80% width from the 2nd to the 6th second.
     * ```json
     * {"MediaId":"4a5f****e297","Start":2,"End":6,"X":0.1,"Y":0,"Width":0.8,"Height":1}
     * ```
     * #### CreativeEditing: Creative packaging
     * | Field | Type | Required | Purpose and usage |
     * | --- | --- | --- | --- |
     * | Enabled | Boolean | No | Set to true to enable autonomous packaging. If this object is passed but Enabled is omitted in non-reference editing, the default is false. Reference editing enables this by default. |
     * | Brief | String | No | Packaging requirements. Up to 2,000 characters. For example, "Display a concise title only at the beginning". |
     * | AllowedEffects | String[] | No | Allowed effect categories. No duplicates. Select from the list below when only some effects are needed. |
     * | RequiredEffects | String[] | No | Required categories. Default is empty. Packaging must be enabled, and the selected items must be within the allowed range. |
     * | AllowVisualTransitions | Boolean | No | Specifies whether to allow visual transitions. Default is false for normal packaging. It must be enabled when Transition or GraphicTransition is required. |
     * | RequireApplied | Boolean | No | Specifies whether to require the actual application of effects. Default value: false. When enabled, packaging must be enabled and at least one category of effects must be allowed. |
     * | PreferredEffectIds | String[] | No | Preferred effect IDs. Up to 20 unique valid catalog IDs. |
     * Supported effect categories include Title, Motion, Music, SoundEffect, Transition, Sticker, TextMotion, Inset, GraphicTransition, Accent, Layout, LayerComposition, VFX, Filter, and Bubble.
     * #### BackgroundMusic and SoundEffects: Background music and foley
     * | Field | Type | Required | Purpose and usage |
     * | --- | --- | --- | --- |
     * | Mode | String | Required when this object is specified | Background music supports Reuse or Generate. Foley only supports Generate. |
     * | MediaId | String | Required when reusing music | The media ID of the music you have permission to use. When reusing, omit Model, Brief, and MaxGenerationJobs. |
     * | Model | String | No | Used only for generation. Supports Wonder-Audio-1.5. If omitted, this model is used. |
     * | MaxGenerationJobs | Integer | Required for generation | The maximum number of jobs for each audio type. The minimum is Shots.ScriptCount, and the maximum is 10. RenderEnabled must be enabled during generation, and MediaId cannot be passed. |
     * | Required | Boolean | No | Specifies whether this type of audio must be delivered. Default value: true for background music and false for foley. |
     * | Brief | String | No | Can be filled only when generating background music. Up to 1,000 characters. Describes the style of the background music. |
     * | AllowLoop | Boolean | No | Can be filled only for background music. Specifies whether to allow looping. Default value: false. |
     * | DuckUnderSpeech | Boolean | No | Can be filled only for background music. Specifies whether to automatically lower the music volume during voiceovers. Default value: true. |
     * When autonomous packaging is enabled at the same time, the allowed effects must include the corresponding Music or SoundEffect. Use Required to control whether it is mandatory, and do not repeat the requirement in RequiredEffects.
     * #### EditingKnowledge: Editing method retrieval
     * | Field | Type | Required | Purpose and usage |
     * | --- | --- | --- | --- |
     * | Enabled | Boolean | No | Specifies whether to enable this feature. Default value: false. |
     * | Query | String | No | The search query. Up to 2,000 characters. |
     * | MethodIds | String[] | No | Limits the editing methods. Up to 20 unique method IDs. |
     * | Limit | Integer | No | The number of returned items. Valid values: 1 to 10. Default value: 5. |
     * ### Shared options for media supplementation and editing
     * The following fields are filled into Config.Supplement or Config.Assemble respectively, and only take effect in the respective stage.
     * | Field | Type | Required | Purpose and usage |
     * | --- | --- | --- | --- |
     * | ValidationMode | String | No | Deferred defers some checks (default). Strict performs strict validation. |
     * | ReviewMode | String | No | Draft performs draft-level evaluation (default). Full performs full evaluation. It does not exempt media authorization and necessary format validation. |
     * | EditorialPreset | String | No | Promo for the promotional preset. The storyboard also supports specifying it separately under Config.Shots. |
     * ### Reference editing
     * When you need to borrow the style of another video, specify the reference video in Input.ReferenceMedia. Do not use the reference video as production media, background, background music, or generation reference image. Keep creative packaging enabled, and do not enable AllowRewriteNarration.
     * | Field | Type | Required | Purpose and usage |
     * | --- | --- | --- | --- |
     * | ReferenceMedia.MediaId | String | Required when a reference video is provided | The ID of an independent reference video. It must be 1 to 128 characters in length and contain only letters, numbers, underscores, or hyphens. URLs are not supported. |
     * | ReferenceMedia.StartTime | Number | No | The sampling start time in seconds. Must be non-negative. Default value: 0. |
     * | ReferenceMedia.EndTime | Number | No | The sampling end time in seconds. Must be greater than StartTime. |
     * | ReferenceMedia.Crop | Number[] | No | Fill in the relative frame ratios as [x,y,width,height]. Each value ranges from 0 to 1. Width and height must be greater than 0, and the area must not exceed the boundaries. |
     * Config.ReferenceEditing is only available when a reference video is provided. When this object is omitted, the system adaptively references all dimensions.
     * | Field | Type | Required | Purpose and usage |
     * | --- | --- | --- | --- |
     * | Mode | String | No | Only Adaptive is supported for adaptive referencing. |
     * | PreserveNarration | Boolean | No | Preserves the original voiceover script. Only true is supported. |
     * | Dimensions | Object | No | Controls each dimension with a Boolean value. When the entire object is omitted, all dimensions are enabled. After filling it in, only dimensions explicitly set to true are enabled. At least 1 item must be selected. |
     * | Priority | String[] | No | The dimensions to prioritize. You can only fill in enabled names, and no duplicates are allowed. |
     * Optional dimensions include Typography, VisualEffects, Transitions, Layout, ColorStyle, ShotRhythm, and CameraMotion.
     * For example, to borrow only the pacing and transitions, add {"ReferenceMedia":{"MediaId":"reference_video_ID"}} to Input, and add the following fields to Config.
     * ```json
     * {
     *   "ReferenceEditing": {
     *     "Dimensions": {
     *       "ShotRhythm": true,
     *       "Transitions": true
     *     },
     *     "Priority": [
     *       "ShotRhythm"
     *     ]
     *   }
     * }
     * ```
     *
     * @param request - SubmitMontageJobRequest
     *
     * @returns SubmitMontageJobResponse
     *
     * @param SubmitMontageJobRequest $request
     *
     * @return SubmitMontageJobResponse
     */
    public function submitMontageJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->submitMontageJobWithOptions($request, $runtime);
    }

    /**
     * Submits a final video composition task.
     *
     * @param request - SubmitStoryboardComposeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SubmitStoryboardComposeResponse
     *
     * @param SubmitStoryboardComposeRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return SubmitStoryboardComposeResponse
     */
    public function submitStoryboardComposeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->composeParams) {
            @$query['ComposeParams'] = $request->composeParams;
        }

        if (null !== $request->storyboardId) {
            @$query['StoryboardId'] = $request->storyboardId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SubmitStoryboardCompose',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SubmitStoryboardComposeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Submits a final video composition task.
     *
     * @param request - SubmitStoryboardComposeRequest
     *
     * @returns SubmitStoryboardComposeResponse
     *
     * @param SubmitStoryboardComposeRequest $request
     *
     * @return SubmitStoryboardComposeResponse
     */
    public function submitStoryboardCompose($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->submitStoryboardComposeWithOptions($request, $runtime);
    }

    /**
     * Submits materials for batch generation.
     *
     * @param request - SubmitStoryboardMaterialGenerateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SubmitStoryboardMaterialGenerateResponse
     *
     * @param SubmitStoryboardMaterialGenerateRequest $request
     * @param RuntimeOptions                          $runtime
     *
     * @return SubmitStoryboardMaterialGenerateResponse
     */
    public function submitStoryboardMaterialGenerateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->generateType) {
            @$query['GenerateType'] = $request->generateType;
        }

        if (null !== $request->materialIds) {
            @$query['MaterialIds'] = $request->materialIds;
        }

        if (null !== $request->storyboardId) {
            @$query['StoryboardId'] = $request->storyboardId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SubmitStoryboardMaterialGenerate',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SubmitStoryboardMaterialGenerateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Submits materials for batch generation.
     *
     * @param request - SubmitStoryboardMaterialGenerateRequest
     *
     * @returns SubmitStoryboardMaterialGenerateResponse
     *
     * @param SubmitStoryboardMaterialGenerateRequest $request
     *
     * @return SubmitStoryboardMaterialGenerateResponse
     */
    public function submitStoryboardMaterialGenerate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->submitStoryboardMaterialGenerateWithOptions($request, $runtime);
    }

    /**
     * Submits a storyboard shot script generation task.
     *
     * @param request - SubmitStoryboardScriptGenerateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SubmitStoryboardScriptGenerateResponse
     *
     * @param SubmitStoryboardScriptGenerateRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return SubmitStoryboardScriptGenerateResponse
     */
    public function submitStoryboardScriptGenerateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->avatarPortrait) {
            @$query['AvatarPortrait'] = $request->avatarPortrait;
        }

        if (null !== $request->durationTargetSeconds) {
            @$query['DurationTargetSeconds'] = $request->durationTargetSeconds;
        }

        if (null !== $request->enableAvatar) {
            @$query['EnableAvatar'] = $request->enableAvatar;
        }

        if (null !== $request->overwriteShots) {
            @$query['OverwriteShots'] = $request->overwriteShots;
        }

        if (null !== $request->scriptParams) {
            @$query['ScriptParams'] = $request->scriptParams;
        }

        if (null !== $request->scriptType) {
            @$query['ScriptType'] = $request->scriptType;
        }

        if (null !== $request->storyboardId) {
            @$query['StoryboardId'] = $request->storyboardId;
        }

        if (null !== $request->textContent) {
            @$query['TextContent'] = $request->textContent;
        }

        if (null !== $request->textType) {
            @$query['TextType'] = $request->textType;
        }

        if (null !== $request->userMaterials) {
            @$query['UserMaterials'] = $request->userMaterials;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SubmitStoryboardScriptGenerate',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SubmitStoryboardScriptGenerateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Submits a storyboard shot script generation task.
     *
     * @param request - SubmitStoryboardScriptGenerateRequest
     *
     * @returns SubmitStoryboardScriptGenerateResponse
     *
     * @param SubmitStoryboardScriptGenerateRequest $request
     *
     * @return SubmitStoryboardScriptGenerateResponse
     */
    public function submitStoryboardScriptGenerate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->submitStoryboardScriptGenerateWithOptions($request, $runtime);
    }

    /**
     * Submits batch shot generation.
     *
     * @param request - SubmitStoryboardShotGenerateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SubmitStoryboardShotGenerateResponse
     *
     * @param SubmitStoryboardShotGenerateRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return SubmitStoryboardShotGenerateResponse
     */
    public function submitStoryboardShotGenerateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->mode) {
            @$query['Mode'] = $request->mode;
        }

        if (null !== $request->params) {
            @$query['Params'] = $request->params;
        }

        if (null !== $request->shotIds) {
            @$query['ShotIds'] = $request->shotIds;
        }

        if (null !== $request->storyboardId) {
            @$query['StoryboardId'] = $request->storyboardId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SubmitStoryboardShotGenerate',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SubmitStoryboardShotGenerateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Submits batch shot generation.
     *
     * @param request - SubmitStoryboardShotGenerateRequest
     *
     * @returns SubmitStoryboardShotGenerateResponse
     *
     * @param SubmitStoryboardShotGenerateRequest $request
     *
     * @return SubmitStoryboardShotGenerateResponse
     */
    public function submitStoryboardShotGenerate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->submitStoryboardShotGenerateWithOptions($request, $runtime);
    }

    /**
     * Submits a video character replacement job.
     *
     * @remarks
     * Performs an asynchronous commit for a video character replacement node. First, call PrecheckVideoCharacterReplaceJob with the same AppId and AppParams to check the input materials.
     * A returned JobId only indicates that the node has been submitted, not that it has been completed. Use GetVideoCharacterReplaceJob or BatchGetVideoCharacterReplaceJobs to query the status and output results. ProjectId is used to specify a project, and FolderId is used to specify a file folder.
     *
     * @param request - SubmitVideoCharacterReplaceJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SubmitVideoCharacterReplaceJobResponse
     *
     * @param SubmitVideoCharacterReplaceJobRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return SubmitVideoCharacterReplaceJobResponse
     */
    public function submitVideoCharacterReplaceJobWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->appId) {
            @$body['AppId'] = $request->appId;
        }

        if (null !== $request->appParams) {
            @$body['AppParams'] = $request->appParams;
        }

        if (null !== $request->folderId) {
            @$body['FolderId'] = $request->folderId;
        }

        if (null !== $request->projectId) {
            @$body['ProjectId'] = $request->projectId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'SubmitVideoCharacterReplaceJob',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SubmitVideoCharacterReplaceJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Submits a video character replacement job.
     *
     * @remarks
     * Performs an asynchronous commit for a video character replacement node. First, call PrecheckVideoCharacterReplaceJob with the same AppId and AppParams to check the input materials.
     * A returned JobId only indicates that the node has been submitted, not that it has been completed. Use GetVideoCharacterReplaceJob or BatchGetVideoCharacterReplaceJobs to query the status and output results. ProjectId is used to specify a project, and FolderId is used to specify a file folder.
     *
     * @param request - SubmitVideoCharacterReplaceJobRequest
     *
     * @returns SubmitVideoCharacterReplaceJobResponse
     *
     * @param SubmitVideoCharacterReplaceJobRequest $request
     *
     * @return SubmitVideoCharacterReplaceJobResponse
     */
    public function submitVideoCharacterReplaceJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->submitVideoCharacterReplaceJobWithOptions($request, $runtime);
    }

    /**
     * Submits a video creative generation job.
     *
     * @param request - SubmitVideoCreativeGenerationJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SubmitVideoCreativeGenerationJobResponse
     *
     * @param SubmitVideoCreativeGenerationJobRequest $request
     * @param RuntimeOptions                          $runtime
     *
     * @return SubmitVideoCreativeGenerationJobResponse
     */
    public function submitVideoCreativeGenerationJobWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->aspectRatio) {
            @$query['AspectRatio'] = $request->aspectRatio;
        }

        if (null !== $request->avatarData) {
            @$query['AvatarData'] = $request->avatarData;
        }

        if (null !== $request->jobParams) {
            @$query['JobParams'] = $request->jobParams;
        }

        if (null !== $request->outputLanguages) {
            @$query['OutputLanguages'] = $request->outputLanguages;
        }

        if (null !== $request->resolution) {
            @$query['Resolution'] = $request->resolution;
        }

        if (null !== $request->sceneType) {
            @$query['SceneType'] = $request->sceneType;
        }

        if (null !== $request->userData) {
            @$query['UserData'] = $request->userData;
        }

        if (null !== $request->userMaterials) {
            @$query['UserMaterials'] = $request->userMaterials;
        }

        if (null !== $request->withSubtitles) {
            @$query['WithSubtitles'] = $request->withSubtitles;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SubmitVideoCreativeGenerationJob',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SubmitVideoCreativeGenerationJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Submits a video creative generation job.
     *
     * @param request - SubmitVideoCreativeGenerationJobRequest
     *
     * @returns SubmitVideoCreativeGenerationJobResponse
     *
     * @param SubmitVideoCreativeGenerationJobRequest $request
     *
     * @return SubmitVideoCreativeGenerationJobResponse
     */
    public function submitVideoCreativeGenerationJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->submitVideoCreativeGenerationJobWithOptions($request, $runtime);
    }

    /**
     * Submits an asynchronous video text erasure task that supports full-area erasure, time ranges, and specified regions.
     *
     * @remarks
     * Submits an asynchronous video text erasure task. The input can be an accessible video URL or a Yike video media asset ID. You can configure the erasure time range and text region.
     *
     * @param request - SubmitVideoDetextJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SubmitVideoDetextJobResponse
     *
     * @param SubmitVideoDetextJobRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return SubmitVideoDetextJobResponse
     */
    public function submitVideoDetextJobWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->input) {
            @$body['Input'] = $request->input;
        }

        if (null !== $request->jobParameters) {
            @$body['JobParameters'] = $request->jobParameters;
        }

        if (null !== $request->output) {
            @$body['Output'] = $request->output;
        }

        if (null !== $request->userData) {
            @$body['UserData'] = $request->userData;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'SubmitVideoDetextJob',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SubmitVideoDetextJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Submits an asynchronous video text erasure task that supports full-area erasure, time ranges, and specified regions.
     *
     * @remarks
     * Submits an asynchronous video text erasure task. The input can be an accessible video URL or a Yike video media asset ID. You can configure the erasure time range and text region.
     *
     * @param request - SubmitVideoDetextJobRequest
     *
     * @returns SubmitVideoDetextJobResponse
     *
     * @param SubmitVideoDetextJobRequest $request
     *
     * @return SubmitVideoDetextJobResponse
     */
    public function submitVideoDetextJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->submitVideoDetextJobWithOptions($request, $runtime);
    }

    /**
     * Submits a video enhancement task.
     *
     * @param request - SubmitVideoEnhanceJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SubmitVideoEnhanceJobResponse
     *
     * @param SubmitVideoEnhanceJobRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return SubmitVideoEnhanceJobResponse
     */
    public function submitVideoEnhanceJobWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->height) {
            @$query['Height'] = $request->height;
        }

        if (null !== $request->input) {
            @$query['Input'] = $request->input;
        }

        if (null !== $request->jobParams) {
            @$query['JobParams'] = $request->jobParams;
        }

        if (null !== $request->model) {
            @$query['Model'] = $request->model;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->output) {
            @$query['Output'] = $request->output;
        }

        if (null !== $request->targetShortEdge) {
            @$query['TargetShortEdge'] = $request->targetShortEdge;
        }

        if (null !== $request->userData) {
            @$query['UserData'] = $request->userData;
        }

        if (null !== $request->width) {
            @$query['Width'] = $request->width;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SubmitVideoEnhanceJob',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SubmitVideoEnhanceJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Submits a video enhancement task.
     *
     * @param request - SubmitVideoEnhanceJobRequest
     *
     * @returns SubmitVideoEnhanceJobResponse
     *
     * @param SubmitVideoEnhanceJobRequest $request
     *
     * @return SubmitVideoEnhanceJobResponse
     */
    public function submitVideoEnhanceJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->submitVideoEnhanceJobWithOptions($request, $runtime);
    }

    /**
     * Submits a video generation task.
     *
     * @param request - SubmitVideoGenerationJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SubmitVideoGenerationJobResponse
     *
     * @param SubmitVideoGenerationJobRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return SubmitVideoGenerationJobResponse
     */
    public function submitVideoGenerationJobWithOptions($request, $runtime)
    {
        $request->validate();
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

        if (null !== $request->input) {
            @$query['Input'] = $request->input;
        }

        if (null !== $request->jobParameters) {
            @$query['JobParameters'] = $request->jobParameters;
        }

        if (null !== $request->jobType) {
            @$query['JobType'] = $request->jobType;
        }

        if (null !== $request->mediaProcessing) {
            @$query['MediaProcessing'] = $request->mediaProcessing;
        }

        if (null !== $request->model) {
            @$query['Model'] = $request->model;
        }

        if (null !== $request->n) {
            @$query['N'] = $request->n;
        }

        if (null !== $request->output) {
            @$query['Output'] = $request->output;
        }

        if (null !== $request->resolution) {
            @$query['Resolution'] = $request->resolution;
        }

        if (null !== $request->scene) {
            @$query['Scene'] = $request->scene;
        }

        if (null !== $request->userData) {
            @$query['UserData'] = $request->userData;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SubmitVideoGenerationJob',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SubmitVideoGenerationJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Submits a video generation task.
     *
     * @param request - SubmitVideoGenerationJobRequest
     *
     * @returns SubmitVideoGenerationJobResponse
     *
     * @param SubmitVideoGenerationJobRequest $request
     *
     * @return SubmitVideoGenerationJobResponse
     */
    public function submitVideoGenerationJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->submitVideoGenerationJobWithOptions($request, $runtime);
    }

    /**
     * Submits the original video, product information, optional avatar materials, and rendering parameters in a single request to asynchronously perform content understanding, creative script generation, and video rendering, and uses the returned JobId to call GetVideoRemakeRenderJob to query the progress and the final video.
     *
     * @remarks
     * Submits the original video, product information, optional avatar materials, and rendering parameters in a single request to asynchronously perform content understanding, creative script generation, and video rendering, and uses the returned JobId to call GetVideoRemakeRenderJob to query the progress and the final video.
     *
     * @param request - SubmitVideoRemakeRenderJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SubmitVideoRemakeRenderJobResponse
     *
     * @param SubmitVideoRemakeRenderJobRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return SubmitVideoRemakeRenderJobResponse
     */
    public function submitVideoRemakeRenderJobWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->input) {
            @$query['Input'] = $request->input;
        }

        if (null !== $request->remakeParams) {
            @$query['RemakeParams'] = $request->remakeParams;
        }

        if (null !== $request->remakeType) {
            @$query['RemakeType'] = $request->remakeType;
        }

        if (null !== $request->renderParams) {
            @$query['RenderParams'] = $request->renderParams;
        }

        if (null !== $request->userData) {
            @$query['UserData'] = $request->userData;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SubmitVideoRemakeRenderJob',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SubmitVideoRemakeRenderJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Submits the original video, product information, optional avatar materials, and rendering parameters in a single request to asynchronously perform content understanding, creative script generation, and video rendering, and uses the returned JobId to call GetVideoRemakeRenderJob to query the progress and the final video.
     *
     * @remarks
     * Submits the original video, product information, optional avatar materials, and rendering parameters in a single request to asynchronously perform content understanding, creative script generation, and video rendering, and uses the returned JobId to call GetVideoRemakeRenderJob to query the progress and the final video.
     *
     * @param request - SubmitVideoRemakeRenderJobRequest
     *
     * @returns SubmitVideoRemakeRenderJobResponse
     *
     * @param SubmitVideoRemakeRenderJobRequest $request
     *
     * @return SubmitVideoRemakeRenderJobResponse
     */
    public function submitVideoRemakeRenderJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->submitVideoRemakeRenderJobWithOptions($request, $runtime);
    }

    /**
     * Submits an asynchronous video translation task that supports subtitle translation, voice translation, primary subtitle erasure, and on-screen text translation.
     *
     * @remarks
     * Submits an asynchronous video translation task. The input supports a media URL or a Yike media asset ID. The task parameters are used to select the source language, target language, and the translation capabilities to enable.
     *
     * @param request - SubmitVideoTranslationJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SubmitVideoTranslationJobResponse
     *
     * @param SubmitVideoTranslationJobRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return SubmitVideoTranslationJobResponse
     */
    public function submitVideoTranslationJobWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->description) {
            @$body['Description'] = $request->description;
        }

        if (null !== $request->input) {
            @$body['Input'] = $request->input;
        }

        if (null !== $request->jobParameters) {
            @$body['JobParameters'] = $request->jobParameters;
        }

        if (null !== $request->jobType) {
            @$body['JobType'] = $request->jobType;
        }

        if (null !== $request->output) {
            @$body['Output'] = $request->output;
        }

        if (null !== $request->title) {
            @$body['Title'] = $request->title;
        }

        if (null !== $request->userData) {
            @$body['UserData'] = $request->userData;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'SubmitVideoTranslationJob',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SubmitVideoTranslationJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Submits an asynchronous video translation task that supports subtitle translation, voice translation, primary subtitle erasure, and on-screen text translation.
     *
     * @remarks
     * Submits an asynchronous video translation task. The input supports a media URL or a Yike media asset ID. The task parameters are used to select the source language, target language, and the translation capabilities to enable.
     *
     * @param request - SubmitVideoTranslationJobRequest
     *
     * @returns SubmitVideoTranslationJobResponse
     *
     * @param SubmitVideoTranslationJobRequest $request
     *
     * @return SubmitVideoTranslationJobResponse
     */
    public function submitVideoTranslationJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->submitVideoTranslationJobWithOptions($request, $runtime);
    }

    /**
     * Updates a media asset category.
     *
     * @remarks
     * After you create a media asset category, you can call this operation to update the name of the category by specifying its ID.
     *
     * @param request - UpdateAssetCategoryRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAssetCategoryResponse
     *
     * @param UpdateAssetCategoryRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return UpdateAssetCategoryResponse
     */
    public function updateAssetCategoryWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->categoryId) {
            @$query['CategoryId'] = $request->categoryId;
        }

        if (null !== $request->categoryName) {
            @$query['CategoryName'] = $request->categoryName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateAssetCategory',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateAssetCategoryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a media asset category.
     *
     * @remarks
     * After you create a media asset category, you can call this operation to update the name of the category by specifying its ID.
     *
     * @param request - UpdateAssetCategoryRequest
     *
     * @returns UpdateAssetCategoryResponse
     *
     * @param UpdateAssetCategoryRequest $request
     *
     * @return UpdateAssetCategoryResponse
     */
    public function updateAssetCategory($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateAssetCategoryWithOptions($request, $runtime);
    }

    /**
     * Updates the information of an infinite canvas.
     *
     * @remarks
     * ## Request description
     * This API queries media asset content understanding jobs.
     *
     * @param request - UpdateInfiniteCanvasRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateInfiniteCanvasResponse
     *
     * @param UpdateInfiniteCanvasRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return UpdateInfiniteCanvasResponse
     */
    public function updateInfiniteCanvasWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->canvasId) {
            @$query['CanvasId'] = $request->canvasId;
        }

        if (null !== $request->coverUrl) {
            @$query['CoverUrl'] = $request->coverUrl;
        }

        if (null !== $request->title) {
            @$query['Title'] = $request->title;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateInfiniteCanvas',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateInfiniteCanvasResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the information of an infinite canvas.
     *
     * @remarks
     * ## Request description
     * This API queries media asset content understanding jobs.
     *
     * @param request - UpdateInfiniteCanvasRequest
     *
     * @returns UpdateInfiniteCanvasResponse
     *
     * @param UpdateInfiniteCanvasRequest $request
     *
     * @return UpdateInfiniteCanvasResponse
     */
    public function updateInfiniteCanvas($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateInfiniteCanvasWithOptions($request, $runtime);
    }

    /**
     * Updates media asset information.
     *
     * @remarks
     * ## Request description
     * This API queries media asset content understanding jobs.
     *
     * @param request - UpdateMediaRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateMediaResponse
     *
     * @param UpdateMediaRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return UpdateMediaResponse
     */
    public function updateMediaWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->appendTags) {
            @$query['AppendTags'] = $request->appendTags;
        }

        if (null !== $request->bizConfig) {
            @$query['BizConfig'] = $request->bizConfig;
        }

        if (null !== $request->categoryId) {
            @$query['CategoryId'] = $request->categoryId;
        }

        if (null !== $request->coverURL) {
            @$query['CoverURL'] = $request->coverURL;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->dynamicMetaData) {
            @$query['DynamicMetaData'] = $request->dynamicMetaData;
        }

        if (null !== $request->inputURL) {
            @$query['InputURL'] = $request->inputURL;
        }

        if (null !== $request->mediaId) {
            @$query['MediaId'] = $request->mediaId;
        }

        if (null !== $request->mediaTags) {
            @$query['MediaTags'] = $request->mediaTags;
        }

        if (null !== $request->title) {
            @$query['Title'] = $request->title;
        }

        if (null !== $request->userData) {
            @$query['UserData'] = $request->userData;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateMedia',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateMediaResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates media asset information.
     *
     * @remarks
     * ## Request description
     * This API queries media asset content understanding jobs.
     *
     * @param request - UpdateMediaRequest
     *
     * @returns UpdateMediaResponse
     *
     * @param UpdateMediaRequest $request
     *
     * @return UpdateMediaResponse
     */
    public function updateMedia($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateMediaWithOptions($request, $runtime);
    }

    /**
     * Updates the name of a project.
     *
     * @remarks
     * Updates the name of a project based on the ProjectId and uses Title to specify the new name. This operation only supports modifying the name and does not support modifying the description or cover image. The caller must have edit permissions for the project.
     *
     * @param request - UpdateProjectRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateProjectResponse
     *
     * @param UpdateProjectRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return UpdateProjectResponse
     */
    public function updateProjectWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->projectId) {
            @$query['ProjectId'] = $request->projectId;
        }

        if (null !== $request->title) {
            @$query['Title'] = $request->title;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateProject',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateProjectResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the name of a project.
     *
     * @remarks
     * Updates the name of a project based on the ProjectId and uses Title to specify the new name. This operation only supports modifying the name and does not support modifying the description or cover image. The caller must have edit permissions for the project.
     *
     * @param request - UpdateProjectRequest
     *
     * @returns UpdateProjectResponse
     *
     * @param UpdateProjectRequest $request
     *
     * @return UpdateProjectResponse
     */
    public function updateProject($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateProjectWithOptions($request, $runtime);
    }

    /**
     * Updates the material.
     *
     * @param request - UpdateStoryboardMaterialRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateStoryboardMaterialResponse
     *
     * @param UpdateStoryboardMaterialRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return UpdateStoryboardMaterialResponse
     */
    public function updateStoryboardMaterialWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->materials) {
            @$query['Materials'] = $request->materials;
        }

        if (null !== $request->storyboardId) {
            @$query['StoryboardId'] = $request->storyboardId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateStoryboardMaterial',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateStoryboardMaterialResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the material.
     *
     * @param request - UpdateStoryboardMaterialRequest
     *
     * @returns UpdateStoryboardMaterialResponse
     *
     * @param UpdateStoryboardMaterialRequest $request
     *
     * @return UpdateStoryboardMaterialResponse
     */
    public function updateStoryboardMaterial($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateStoryboardMaterialWithOptions($request, $runtime);
    }

    /**
     * Updates a shot.
     *
     * @param request - UpdateStoryboardShotRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateStoryboardShotResponse
     *
     * @param UpdateStoryboardShotRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return UpdateStoryboardShotResponse
     */
    public function updateStoryboardShotWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->durationSeconds) {
            @$query['DurationSeconds'] = $request->durationSeconds;
        }

        if (null !== $request->shotDesc) {
            @$query['ShotDesc'] = $request->shotDesc;
        }

        if (null !== $request->shotId) {
            @$query['ShotId'] = $request->shotId;
        }

        if (null !== $request->storyboardId) {
            @$query['StoryboardId'] = $request->storyboardId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateStoryboardShot',
            'version' => '2026-07-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateStoryboardShotResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a shot.
     *
     * @param request - UpdateStoryboardShotRequest
     *
     * @returns UpdateStoryboardShotResponse
     *
     * @param UpdateStoryboardShotRequest $request
     *
     * @return UpdateStoryboardShotResponse
     */
    public function updateStoryboardShot($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateStoryboardShotWithOptions($request, $runtime);
    }
}
