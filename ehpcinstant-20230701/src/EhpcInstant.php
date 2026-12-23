<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\EhpcInstant\V20230701;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\AddImageRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\AddImageResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\AddImageShrinkRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\CreateActionPlanRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\CreateActionPlanResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\CreateActionPlanShrinkRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\CreateFirewallPolicyRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\CreateFirewallPolicyResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\CreateFirewallPolicyShrinkRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\CreateJobRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\CreateJobResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\CreateJobShrinkRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\CreateJobTemplateRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\CreateJobTemplateResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\CreateJobTemplateShrinkRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\CreatePoolRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\CreatePoolResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\CreatePoolShrinkRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\CreateSchedulingPolicyRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\CreateSchedulingPolicyResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\CreateVpcConnectionRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\CreateVpcConnectionResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\DeleteActionPlanRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\DeleteActionPlanResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\DeleteFirewallPolicyRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\DeleteFirewallPolicyResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\DeleteJobRecordsRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\DeleteJobRecordsResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\DeleteJobRecordsShrinkRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\DeleteJobsRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\DeleteJobsResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\DeleteJobsShrinkRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\DeleteJobTemplateRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\DeleteJobTemplateResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\DeletePoolRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\DeletePoolResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\DeleteSchedulingPolicyRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\DeleteSchedulingPolicyResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\DeleteVpcConnectionRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\DeleteVpcConnectionResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\DescribeFirewallPolicyRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\DescribeFirewallPolicyResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\DescribeJobMetricDataRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\DescribeJobMetricDataResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\DescribeJobMetricDataShrinkRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\DescribeJobMetricLastRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\DescribeJobMetricLastResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\DescribeJobMetricLastShrinkRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\DescribeJobResultsRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\DescribeJobResultsResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\DescribeSchedulingPolicyRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\DescribeSchedulingPolicyResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\GetActionPlanRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\GetActionPlanResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\GetAppVersionsRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\GetAppVersionsResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\GetImageRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\GetImageResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\GetImageShrinkRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\GetJobRecordDurationRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\GetJobRecordDurationResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\GetJobRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\GetJobResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\GetJobTemplateRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\GetJobTemplateResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\GetPoolRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\GetPoolResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\ListActionPlanActivitiesRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\ListActionPlanActivitiesResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\ListActionPlansRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\ListActionPlansResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\ListActionPlansShrinkRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\ListExecutorEventsRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\ListExecutorEventsResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\ListExecutorEventsShrinkRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\ListExecutorsRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\ListExecutorsResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\ListExecutorsShrinkRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\ListFirewallPoliciesRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\ListFirewallPoliciesResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\ListFirewallPoliciesShrinkRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\ListImagesRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\ListImagesResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\ListImagesShrinkRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\ListJobExecutorsRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\ListJobExecutorsResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\ListJobsRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\ListJobsResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\ListJobsShrinkRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\ListJobTemplatesRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\ListJobTemplatesResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\ListPoolsRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\ListPoolsResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\ListPoolsShrinkRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\ListSchedulingPoliciesRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\ListSchedulingPoliciesResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\ListTagResourcesRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\ListTagResourcesResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\ListVpcConnectionsRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\ListVpcConnectionsResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\ListVpcConnectionsShrinkRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\RemoveImageRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\RemoveImageResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\SynchronizeAppRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\SynchronizeAppResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\SynchronizeAppShrinkRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\TagResourcesRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\TagResourcesResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\UnTagResourcesRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\UnTagResourcesResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\UpdateActionPlanRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\UpdateActionPlanResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\UpdateFirewallPolicyRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\UpdateFirewallPolicyResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\UpdateFirewallPolicyShrinkRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\UpdateJobRecordDurationRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\UpdateJobRecordDurationResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\UpdateJobTemplateRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\UpdateJobTemplateResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\UpdateJobTemplateShrinkRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\UpdatePoolRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\UpdatePoolResponse;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\UpdatePoolShrinkRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\UpdateSchedulingPolicyRequest;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\UpdateSchedulingPolicyResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class EhpcInstant extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'EhpcInstant';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('ehpcinstant', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * Adds a custom image.
     *
     * @param tmpReq - AddImageRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddImageResponse
     *
     * @param AddImageRequest $tmpReq
     * @param RuntimeOptions  $runtime
     *
     * @return AddImageResponse
     */
    public function addImageWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new AddImageShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->containerImageSpec) {
            $request->containerImageSpecShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->containerImageSpec, 'ContainerImageSpec', 'json');
        }

        if (null !== $tmpReq->VMImageSpec) {
            $request->VMImageSpecShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->VMImageSpec, 'VMImageSpec', 'json');
        }

        $query = [];
        if (null !== $request->containerImageSpecShrink) {
            @$query['ContainerImageSpec'] = $request->containerImageSpecShrink;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->imageType) {
            @$query['ImageType'] = $request->imageType;
        }

        if (null !== $request->imageVersion) {
            @$query['ImageVersion'] = $request->imageVersion;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->VMImageSpecShrink) {
            @$query['VMImageSpec'] = $request->VMImageSpecShrink;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AddImage',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddImageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds a custom image.
     *
     * @param request - AddImageRequest
     *
     * @returns AddImageResponse
     *
     * @param AddImageRequest $request
     *
     * @return AddImageResponse
     */
    public function addImage($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addImageWithOptions($request, $runtime);
    }

    /**
     * Creates an execution plan for Elastic High Performance Computing (E-HPC).
     *
     * @remarks
     * *Make sure that you fully understand the billing methods and [pricing](https://www.alibabacloud.com/help/en/e-hpc/e-hpc-instant/product-overview/billing-overview) of E-HPC Instant before you call this operation.**
     *
     * @param tmpReq - CreateActionPlanRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateActionPlanResponse
     *
     * @param CreateActionPlanRequest $tmpReq
     * @param RuntimeOptions          $runtime
     *
     * @return CreateActionPlanResponse
     */
    public function createActionPlanWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateActionPlanShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->regions) {
            $request->regionsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->regions, 'Regions', 'json');
        }

        if (null !== $tmpReq->resources) {
            $request->resourcesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->resources, 'Resources', 'json');
        }

        $query = [];
        if (null !== $request->actionPlanName) {
            @$query['ActionPlanName'] = $request->actionPlanName;
        }

        if (null !== $request->allocationSpec) {
            @$query['AllocationSpec'] = $request->allocationSpec;
        }

        if (null !== $request->appId) {
            @$query['AppId'] = $request->appId;
        }

        if (null !== $request->desiredCapacity) {
            @$query['DesiredCapacity'] = $request->desiredCapacity;
        }

        if (null !== $request->intervalMinutes) {
            @$query['IntervalMinutes'] = $request->intervalMinutes;
        }

        if (null !== $request->level) {
            @$query['Level'] = $request->level;
        }

        if (null !== $request->prologScript) {
            @$query['PrologScript'] = $request->prologScript;
        }

        if (null !== $request->regionsShrink) {
            @$query['Regions'] = $request->regionsShrink;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        if (null !== $request->resourcesShrink) {
            @$query['Resources'] = $request->resourcesShrink;
        }

        if (null !== $request->script) {
            @$query['Script'] = $request->script;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateActionPlan',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateActionPlanResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an execution plan for Elastic High Performance Computing (E-HPC).
     *
     * @remarks
     * *Make sure that you fully understand the billing methods and [pricing](https://www.alibabacloud.com/help/en/e-hpc/e-hpc-instant/product-overview/billing-overview) of E-HPC Instant before you call this operation.**
     *
     * @param request - CreateActionPlanRequest
     *
     * @returns CreateActionPlanResponse
     *
     * @param CreateActionPlanRequest $request
     *
     * @return CreateActionPlanResponse
     */
    public function createActionPlan($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createActionPlanWithOptions($request, $runtime);
    }

    /**
     * Creates a firewall policy.
     *
     * @param tmpReq - CreateFirewallPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateFirewallPolicyResponse
     *
     * @param CreateFirewallPolicyRequest $tmpReq
     * @param RuntimeOptions              $runtime
     *
     * @return CreateFirewallPolicyResponse
     */
    public function createFirewallPolicyWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateFirewallPolicyShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->firewallRules) {
            $request->firewallRulesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->firewallRules, 'FirewallRules', 'json');
        }

        $query = [];
        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->firewallRulesShrink) {
            @$query['FirewallRules'] = $request->firewallRulesShrink;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateFirewallPolicy',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateFirewallPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a firewall policy.
     *
     * @param request - CreateFirewallPolicyRequest
     *
     * @returns CreateFirewallPolicyResponse
     *
     * @param CreateFirewallPolicyRequest $request
     *
     * @return CreateFirewallPolicyResponse
     */
    public function createFirewallPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createFirewallPolicyWithOptions($request, $runtime);
    }

    /**
     * Creates an E-HPC Instant job.
     *
     * @param tmpReq - CreateJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateJobResponse
     *
     * @param CreateJobRequest $tmpReq
     * @param RuntimeOptions   $runtime
     *
     * @return CreateJobResponse
     */
    public function createJobWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateJobShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->dependencyPolicy) {
            $request->dependencyPolicyShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->dependencyPolicy, 'DependencyPolicy', 'json');
        }

        if (null !== $tmpReq->deploymentPolicy) {
            $request->deploymentPolicyShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->deploymentPolicy, 'DeploymentPolicy', 'json');
        }

        if (null !== $tmpReq->securityPolicy) {
            $request->securityPolicyShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->securityPolicy, 'SecurityPolicy', 'json');
        }

        if (null !== $tmpReq->tasks) {
            $request->tasksShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->tasks, 'Tasks', 'json');
        }

        $query = [];
        if (null !== $request->dependencyPolicyShrink) {
            @$query['DependencyPolicy'] = $request->dependencyPolicyShrink;
        }

        if (null !== $request->deploymentPolicyShrink) {
            @$query['DeploymentPolicy'] = $request->deploymentPolicyShrink;
        }

        if (null !== $request->jobDescription) {
            @$query['JobDescription'] = $request->jobDescription;
        }

        if (null !== $request->jobName) {
            @$query['JobName'] = $request->jobName;
        }

        if (null !== $request->jobScheduler) {
            @$query['JobScheduler'] = $request->jobScheduler;
        }

        if (null !== $request->jobTemplateId) {
            @$query['JobTemplateId'] = $request->jobTemplateId;
        }

        if (null !== $request->securityPolicyShrink) {
            @$query['SecurityPolicy'] = $request->securityPolicyShrink;
        }

        if (null !== $request->tasksShrink) {
            @$query['Tasks'] = $request->tasksShrink;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateJob',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an E-HPC Instant job.
     *
     * @param request - CreateJobRequest
     *
     * @returns CreateJobResponse
     *
     * @param CreateJobRequest $request
     *
     * @return CreateJobResponse
     */
    public function createJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createJobWithOptions($request, $runtime);
    }

    /**
     * Creates a job template.
     *
     * @param tmpReq - CreateJobTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateJobTemplateResponse
     *
     * @param CreateJobTemplateRequest $tmpReq
     * @param RuntimeOptions           $runtime
     *
     * @return CreateJobTemplateResponse
     */
    public function createJobTemplateWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateJobTemplateShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->jobTemplateConfig) {
            $request->jobTemplateConfigShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->jobTemplateConfig, 'JobTemplateConfig', 'json');
        }

        $query = [];
        if (null !== $request->jobTemplateConfigShrink) {
            @$query['JobTemplateConfig'] = $request->jobTemplateConfigShrink;
        }

        if (null !== $request->jobTemplateDescription) {
            @$query['JobTemplateDescription'] = $request->jobTemplateDescription;
        }

        if (null !== $request->jobTemplateName) {
            @$query['JobTemplateName'] = $request->jobTemplateName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateJobTemplate',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateJobTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a job template.
     *
     * @param request - CreateJobTemplateRequest
     *
     * @returns CreateJobTemplateResponse
     *
     * @param CreateJobTemplateRequest $request
     *
     * @return CreateJobTemplateResponse
     */
    public function createJobTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createJobTemplateWithOptions($request, $runtime);
    }

    /**
     * Creates a resource pool.
     *
     * @param tmpReq - CreatePoolRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreatePoolResponse
     *
     * @param CreatePoolRequest $tmpReq
     * @param RuntimeOptions    $runtime
     *
     * @return CreatePoolResponse
     */
    public function createPoolWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CreatePoolShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->resourceLimits) {
            $request->resourceLimitsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->resourceLimits, 'ResourceLimits', 'json');
        }

        if (null !== $tmpReq->tags) {
            $request->tagsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->tags, 'Tags', 'json');
        }

        $query = [];
        if (null !== $request->poolName) {
            @$query['PoolName'] = $request->poolName;
        }

        if (null !== $request->priority) {
            @$query['Priority'] = $request->priority;
        }

        if (null !== $request->resourceLimitsShrink) {
            @$query['ResourceLimits'] = $request->resourceLimitsShrink;
        }

        if (null !== $request->schedulingPolicyId) {
            @$query['SchedulingPolicyId'] = $request->schedulingPolicyId;
        }

        if (null !== $request->tagsShrink) {
            @$query['Tags'] = $request->tagsShrink;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreatePool',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreatePoolResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a resource pool.
     *
     * @param request - CreatePoolRequest
     *
     * @returns CreatePoolResponse
     *
     * @param CreatePoolRequest $request
     *
     * @return CreatePoolResponse
     */
    public function createPool($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createPoolWithOptions($request, $runtime);
    }

    /**
     * Creates a scheduling policy.
     *
     * @param request - CreateSchedulingPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateSchedulingPolicyResponse
     *
     * @param CreateSchedulingPolicyRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return CreateSchedulingPolicyResponse
     */
    public function createSchedulingPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->allocationPolicy) {
            @$query['AllocationPolicy'] = $request->allocationPolicy;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->timeOut) {
            @$query['TimeOut'] = $request->timeOut;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateSchedulingPolicy',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateSchedulingPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a scheduling policy.
     *
     * @param request - CreateSchedulingPolicyRequest
     *
     * @returns CreateSchedulingPolicyResponse
     *
     * @param CreateSchedulingPolicyRequest $request
     *
     * @return CreateSchedulingPolicyResponse
     */
    public function createSchedulingPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createSchedulingPolicyWithOptions($request, $runtime);
    }

    /**
     * Creates network connectivity.
     *
     * @param request - CreateVpcConnectionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateVpcConnectionResponse
     *
     * @param CreateVpcConnectionRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return CreateVpcConnectionResponse
     */
    public function createVpcConnectionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->vpcId) {
            @$query['VpcId'] = $request->vpcId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateVpcConnection',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateVpcConnectionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates network connectivity.
     *
     * @param request - CreateVpcConnectionRequest
     *
     * @returns CreateVpcConnectionResponse
     *
     * @param CreateVpcConnectionRequest $request
     *
     * @return CreateVpcConnectionResponse
     */
    public function createVpcConnection($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createVpcConnectionWithOptions($request, $runtime);
    }

    /**
     * Delete an execution plan.
     *
     * @remarks
     * *Make sure that you fully understand E-HPC Instnat billing methods and [prices](https://help.aliyun.com/zh/e-hpc/e-hpc-instant/product-overview/billing-overview?spm=a2c4g.11186623.help-menu-57664.d_0_2_0.5fdd28422y6UvO).**
     * This operation stops all Instant jobs that are managed by ActionPlanId.
     *
     * @param request - DeleteActionPlanRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteActionPlanResponse
     *
     * @param DeleteActionPlanRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return DeleteActionPlanResponse
     */
    public function deleteActionPlanWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->actionPlanId) {
            @$query['ActionPlanId'] = $request->actionPlanId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteActionPlan',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteActionPlanResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Delete an execution plan.
     *
     * @remarks
     * *Make sure that you fully understand E-HPC Instnat billing methods and [prices](https://help.aliyun.com/zh/e-hpc/e-hpc-instant/product-overview/billing-overview?spm=a2c4g.11186623.help-menu-57664.d_0_2_0.5fdd28422y6UvO).**
     * This operation stops all Instant jobs that are managed by ActionPlanId.
     *
     * @param request - DeleteActionPlanRequest
     *
     * @returns DeleteActionPlanResponse
     *
     * @param DeleteActionPlanRequest $request
     *
     * @return DeleteActionPlanResponse
     */
    public function deleteActionPlan($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteActionPlanWithOptions($request, $runtime);
    }

    /**
     * Deletes a firewall policy.
     *
     * @param request - DeleteFirewallPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteFirewallPolicyResponse
     *
     * @param DeleteFirewallPolicyRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DeleteFirewallPolicyResponse
     */
    public function deleteFirewallPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->firewallPolicyId) {
            @$query['FirewallPolicyId'] = $request->firewallPolicyId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteFirewallPolicy',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteFirewallPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a firewall policy.
     *
     * @param request - DeleteFirewallPolicyRequest
     *
     * @returns DeleteFirewallPolicyResponse
     *
     * @param DeleteFirewallPolicyRequest $request
     *
     * @return DeleteFirewallPolicyResponse
     */
    public function deleteFirewallPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteFirewallPolicyWithOptions($request, $runtime);
    }

    /**
     * Deletes one or more job records in the desired state from a specified cluster.
     *
     * @param tmpReq - DeleteJobRecordsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteJobRecordsResponse
     *
     * @param DeleteJobRecordsRequest $tmpReq
     * @param RuntimeOptions          $runtime
     *
     * @return DeleteJobRecordsResponse
     */
    public function deleteJobRecordsWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new DeleteJobRecordsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->jobIds) {
            $request->jobIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->jobIds, 'JobIds', 'json');
        }

        $query = [];
        if (null !== $request->jobIdsShrink) {
            @$query['JobIds'] = $request->jobIdsShrink;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteJobRecords',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteJobRecordsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes one or more job records in the desired state from a specified cluster.
     *
     * @param request - DeleteJobRecordsRequest
     *
     * @returns DeleteJobRecordsResponse
     *
     * @param DeleteJobRecordsRequest $request
     *
     * @return DeleteJobRecordsResponse
     */
    public function deleteJobRecords($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteJobRecordsWithOptions($request, $runtime);
    }

    /**
     * Deletes a job template.
     *
     * @param request - DeleteJobTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteJobTemplateResponse
     *
     * @param DeleteJobTemplateRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return DeleteJobTemplateResponse
     */
    public function deleteJobTemplateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->jobTemplateId) {
            @$query['JobTemplateId'] = $request->jobTemplateId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteJobTemplate',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteJobTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a job template.
     *
     * @param request - DeleteJobTemplateRequest
     *
     * @returns DeleteJobTemplateResponse
     *
     * @param DeleteJobTemplateRequest $request
     *
     * @return DeleteJobTemplateResponse
     */
    public function deleteJobTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteJobTemplateWithOptions($request, $runtime);
    }

    /**
     * Deletes one or more jobs from a specified cluster.
     *
     * @param tmpReq - DeleteJobsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteJobsResponse
     *
     * @param DeleteJobsRequest $tmpReq
     * @param RuntimeOptions    $runtime
     *
     * @return DeleteJobsResponse
     */
    public function deleteJobsWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new DeleteJobsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->executorIds) {
            $request->executorIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->executorIds, 'ExecutorIds', 'json');
        }

        if (null !== $tmpReq->jobSpec) {
            $request->jobSpecShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->jobSpec, 'JobSpec', 'json');
        }

        $query = [];
        if (null !== $request->executorIdsShrink) {
            @$query['ExecutorIds'] = $request->executorIdsShrink;
        }

        if (null !== $request->jobScheduler) {
            @$query['JobScheduler'] = $request->jobScheduler;
        }

        if (null !== $request->jobSpecShrink) {
            @$query['JobSpec'] = $request->jobSpecShrink;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteJobs',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteJobsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes one or more jobs from a specified cluster.
     *
     * @param request - DeleteJobsRequest
     *
     * @returns DeleteJobsResponse
     *
     * @param DeleteJobsRequest $request
     *
     * @return DeleteJobsResponse
     */
    public function deleteJobs($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteJobsWithOptions($request, $runtime);
    }

    /**
     * Deletes a resource pool.
     *
     * @param request - DeletePoolRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeletePoolResponse
     *
     * @param DeletePoolRequest $request
     * @param RuntimeOptions    $runtime
     *
     * @return DeletePoolResponse
     */
    public function deletePoolWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->poolName) {
            @$query['PoolName'] = $request->poolName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeletePool',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeletePoolResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a resource pool.
     *
     * @param request - DeletePoolRequest
     *
     * @returns DeletePoolResponse
     *
     * @param DeletePoolRequest $request
     *
     * @return DeletePoolResponse
     */
    public function deletePool($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deletePoolWithOptions($request, $runtime);
    }

    /**
     * Deletes a scheduling policy.
     *
     * @param request - DeleteSchedulingPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteSchedulingPolicyResponse
     *
     * @param DeleteSchedulingPolicyRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DeleteSchedulingPolicyResponse
     */
    public function deleteSchedulingPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->schedulingPolicyId) {
            @$query['SchedulingPolicyId'] = $request->schedulingPolicyId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteSchedulingPolicy',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteSchedulingPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a scheduling policy.
     *
     * @param request - DeleteSchedulingPolicyRequest
     *
     * @returns DeleteSchedulingPolicyResponse
     *
     * @param DeleteSchedulingPolicyRequest $request
     *
     * @return DeleteSchedulingPolicyResponse
     */
    public function deleteSchedulingPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteSchedulingPolicyWithOptions($request, $runtime);
    }

    /**
     * Deletes network connectivity.
     *
     * @param request - DeleteVpcConnectionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteVpcConnectionResponse
     *
     * @param DeleteVpcConnectionRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return DeleteVpcConnectionResponse
     */
    public function deleteVpcConnectionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->vpcConnectionId) {
            @$query['VpcConnectionId'] = $request->vpcConnectionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteVpcConnection',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteVpcConnectionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes network connectivity.
     *
     * @param request - DeleteVpcConnectionRequest
     *
     * @returns DeleteVpcConnectionResponse
     *
     * @param DeleteVpcConnectionRequest $request
     *
     * @return DeleteVpcConnectionResponse
     */
    public function deleteVpcConnection($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteVpcConnectionWithOptions($request, $runtime);
    }

    /**
     * Queries the details of a firewall policy.
     *
     * @param request - DescribeFirewallPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeFirewallPolicyResponse
     *
     * @param DescribeFirewallPolicyRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DescribeFirewallPolicyResponse
     */
    public function describeFirewallPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->firewallPolicyId) {
            @$query['FirewallPolicyId'] = $request->firewallPolicyId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeFirewallPolicy',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeFirewallPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a firewall policy.
     *
     * @param request - DescribeFirewallPolicyRequest
     *
     * @returns DescribeFirewallPolicyResponse
     *
     * @param DescribeFirewallPolicyRequest $request
     *
     * @return DescribeFirewallPolicyResponse
     */
    public function describeFirewallPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeFirewallPolicyWithOptions($request, $runtime);
    }

    /**
     * Queries the monitoring time series dataset of a job by specifying the job array index and monitoring metric parameters.
     *
     * @param tmpReq - DescribeJobMetricDataRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeJobMetricDataResponse
     *
     * @param DescribeJobMetricDataRequest $tmpReq
     * @param RuntimeOptions               $runtime
     *
     * @return DescribeJobMetricDataResponse
     */
    public function describeJobMetricDataWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new DescribeJobMetricDataShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->arrayIndex) {
            $request->arrayIndexShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->arrayIndex, 'ArrayIndex', 'json');
        }

        $query = [];
        if (null !== $request->arrayIndexShrink) {
            @$query['ArrayIndex'] = $request->arrayIndexShrink;
        }

        if (null !== $request->jobId) {
            @$query['JobId'] = $request->jobId;
        }

        if (null !== $request->metricName) {
            @$query['MetricName'] = $request->metricName;
        }

        if (null !== $request->taskName) {
            @$query['TaskName'] = $request->taskName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeJobMetricData',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeJobMetricDataResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the monitoring time series dataset of a job by specifying the job array index and monitoring metric parameters.
     *
     * @param request - DescribeJobMetricDataRequest
     *
     * @returns DescribeJobMetricDataResponse
     *
     * @param DescribeJobMetricDataRequest $request
     *
     * @return DescribeJobMetricDataResponse
     */
    public function describeJobMetricData($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeJobMetricDataWithOptions($request, $runtime);
    }

    /**
     * Queries all real-time monitoring metrics for a job array by specifying a list of job array indexes.
     *
     * @param tmpReq - DescribeJobMetricLastRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeJobMetricLastResponse
     *
     * @param DescribeJobMetricLastRequest $tmpReq
     * @param RuntimeOptions               $runtime
     *
     * @return DescribeJobMetricLastResponse
     */
    public function describeJobMetricLastWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new DescribeJobMetricLastShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->arrayIndex) {
            $request->arrayIndexShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->arrayIndex, 'ArrayIndex', 'json');
        }

        $query = [];
        if (null !== $request->arrayIndexShrink) {
            @$query['ArrayIndex'] = $request->arrayIndexShrink;
        }

        if (null !== $request->jobId) {
            @$query['JobId'] = $request->jobId;
        }

        if (null !== $request->taskName) {
            @$query['TaskName'] = $request->taskName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeJobMetricLast',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeJobMetricLastResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries all real-time monitoring metrics for a job array by specifying a list of job array indexes.
     *
     * @param request - DescribeJobMetricLastRequest
     *
     * @returns DescribeJobMetricLastResponse
     *
     * @param DescribeJobMetricLastRequest $request
     *
     * @return DescribeJobMetricLastResponse
     */
    public function describeJobMetricLast($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeJobMetricLastWithOptions($request, $runtime);
    }

    /**
     * Queries job logs.
     *
     * @param request - DescribeJobResultsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeJobResultsResponse
     *
     * @param DescribeJobResultsRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return DescribeJobResultsResponse
     */
    public function describeJobResultsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->arrayIndex) {
            @$query['ArrayIndex'] = $request->arrayIndex;
        }

        if (null !== $request->contentEncoding) {
            @$query['ContentEncoding'] = $request->contentEncoding;
        }

        if (null !== $request->jobId) {
            @$query['JobId'] = $request->jobId;
        }

        if (null !== $request->limitBytes) {
            @$query['LimitBytes'] = $request->limitBytes;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        if (null !== $request->taskName) {
            @$query['TaskName'] = $request->taskName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeJobResults',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeJobResultsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries job logs.
     *
     * @param request - DescribeJobResultsRequest
     *
     * @returns DescribeJobResultsResponse
     *
     * @param DescribeJobResultsRequest $request
     *
     * @return DescribeJobResultsResponse
     */
    public function describeJobResults($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeJobResultsWithOptions($request, $runtime);
    }

    /**
     * Queries the details of a scheduling policy.
     *
     * @param request - DescribeSchedulingPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSchedulingPolicyResponse
     *
     * @param DescribeSchedulingPolicyRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return DescribeSchedulingPolicyResponse
     */
    public function describeSchedulingPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->schedulingPolicyId) {
            @$query['SchedulingPolicyId'] = $request->schedulingPolicyId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeSchedulingPolicy',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeSchedulingPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a scheduling policy.
     *
     * @param request - DescribeSchedulingPolicyRequest
     *
     * @returns DescribeSchedulingPolicyResponse
     *
     * @param DescribeSchedulingPolicyRequest $request
     *
     * @return DescribeSchedulingPolicyResponse
     */
    public function describeSchedulingPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeSchedulingPolicyWithOptions($request, $runtime);
    }

    /**
     * Queries the details of an execution plan.
     *
     * @param request - GetActionPlanRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetActionPlanResponse
     *
     * @param GetActionPlanRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return GetActionPlanResponse
     */
    public function getActionPlanWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->actionPlanId) {
            @$query['ActionPlanId'] = $request->actionPlanId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetActionPlan',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetActionPlanResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of an execution plan.
     *
     * @param request - GetActionPlanRequest
     *
     * @returns GetActionPlanResponse
     *
     * @param GetActionPlanRequest $request
     *
     * @return GetActionPlanResponse
     */
    public function getActionPlan($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getActionPlanWithOptions($request, $runtime);
    }

    /**
     * Retrieves a list of application versions.
     *
     * @param request - GetAppVersionsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAppVersionsResponse
     *
     * @param GetAppVersionsRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return GetAppVersionsResponse
     */
    public function getAppVersionsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->appName) {
            @$query['AppName'] = $request->appName;
        }

        if (null !== $request->imageCategory) {
            @$query['ImageCategory'] = $request->imageCategory;
        }

        if (null !== $request->imageType) {
            @$query['ImageType'] = $request->imageType;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAppVersions',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAppVersionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of application versions.
     *
     * @param request - GetAppVersionsRequest
     *
     * @returns GetAppVersionsResponse
     *
     * @param GetAppVersionsRequest $request
     *
     * @return GetAppVersionsResponse
     */
    public function getAppVersions($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAppVersionsWithOptions($request, $runtime);
    }

    /**
     * Retrieves the details of an image.
     *
     * @param tmpReq - GetImageRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetImageResponse
     *
     * @param GetImageRequest $tmpReq
     * @param RuntimeOptions  $runtime
     *
     * @return GetImageResponse
     */
    public function getImageWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new GetImageShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->additionalRegionIds) {
            $request->additionalRegionIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->additionalRegionIds, 'AdditionalRegionIds', 'json');
        }

        $query = [];
        if (null !== $request->additionalRegionIdsShrink) {
            @$query['AdditionalRegionIds'] = $request->additionalRegionIdsShrink;
        }

        if (null !== $request->imageCategory) {
            @$query['ImageCategory'] = $request->imageCategory;
        }

        if (null !== $request->imageId) {
            @$query['ImageId'] = $request->imageId;
        }

        if (null !== $request->imageType) {
            @$query['ImageType'] = $request->imageType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetImage',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetImageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of an image.
     *
     * @param request - GetImageRequest
     *
     * @returns GetImageResponse
     *
     * @param GetImageRequest $request
     *
     * @return GetImageResponse
     */
    public function getImage($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getImageWithOptions($request, $runtime);
    }

    /**
     * Retrieves the details of a job execution.
     *
     * @param request - GetJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetJobResponse
     *
     * @param GetJobRequest  $request
     * @param RuntimeOptions $runtime
     *
     * @return GetJobResponse
     */
    public function getJobWithOptions($request, $runtime)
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
            'action' => 'GetJob',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a job execution.
     *
     * @param request - GetJobRequest
     *
     * @returns GetJobResponse
     *
     * @param GetJobRequest $request
     *
     * @return GetJobResponse
     */
    public function getJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getJobWithOptions($request, $runtime);
    }

    /**
     * Retrieves the retention period of job records.
     *
     * @param request - GetJobRecordDurationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetJobRecordDurationResponse
     *
     * @param GetJobRecordDurationRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return GetJobRecordDurationResponse
     */
    public function getJobRecordDurationWithOptions($request, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([]);
        $params = new Params([
            'action' => 'GetJobRecordDuration',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetJobRecordDurationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the retention period of job records.
     *
     * @param request - GetJobRecordDurationRequest
     *
     * @returns GetJobRecordDurationResponse
     *
     * @param GetJobRecordDurationRequest $request
     *
     * @return GetJobRecordDurationResponse
     */
    public function getJobRecordDuration($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getJobRecordDurationWithOptions($request, $runtime);
    }

    /**
     * Queries the details of a job template.
     *
     * @param request - GetJobTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetJobTemplateResponse
     *
     * @param GetJobTemplateRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return GetJobTemplateResponse
     */
    public function getJobTemplateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->jobTemplateId) {
            @$query['JobTemplateId'] = $request->jobTemplateId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetJobTemplate',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetJobTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a job template.
     *
     * @param request - GetJobTemplateRequest
     *
     * @returns GetJobTemplateResponse
     *
     * @param GetJobTemplateRequest $request
     *
     * @return GetJobTemplateResponse
     */
    public function getJobTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getJobTemplateWithOptions($request, $runtime);
    }

    /**
     * Retrieves the details of a resource pool.
     *
     * @param request - GetPoolRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetPoolResponse
     *
     * @param GetPoolRequest $request
     * @param RuntimeOptions $runtime
     *
     * @return GetPoolResponse
     */
    public function getPoolWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->poolName) {
            @$query['PoolName'] = $request->poolName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetPool',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetPoolResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a resource pool.
     *
     * @param request - GetPoolRequest
     *
     * @returns GetPoolResponse
     *
     * @param GetPoolRequest $request
     *
     * @return GetPoolResponse
     */
    public function getPool($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getPoolWithOptions($request, $runtime);
    }

    /**
     * Queries the execution status of an execution plan.
     *
     * @param request - ListActionPlanActivitiesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListActionPlanActivitiesResponse
     *
     * @param ListActionPlanActivitiesRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return ListActionPlanActivitiesResponse
     */
    public function listActionPlanActivitiesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->actionPlanId) {
            @$query['ActionPlanId'] = $request->actionPlanId;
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
            'action' => 'ListActionPlanActivities',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListActionPlanActivitiesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the execution status of an execution plan.
     *
     * @param request - ListActionPlanActivitiesRequest
     *
     * @returns ListActionPlanActivitiesResponse
     *
     * @param ListActionPlanActivitiesRequest $request
     *
     * @return ListActionPlanActivitiesResponse
     */
    public function listActionPlanActivities($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listActionPlanActivitiesWithOptions($request, $runtime);
    }

    /**
     * Queries the list of execution plans.
     *
     * @param tmpReq - ListActionPlansRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListActionPlansResponse
     *
     * @param ListActionPlansRequest $tmpReq
     * @param RuntimeOptions         $runtime
     *
     * @return ListActionPlansResponse
     */
    public function listActionPlansWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListActionPlansShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->actionPlanIds) {
            $request->actionPlanIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->actionPlanIds, 'ActionPlanIds', 'json');
        }

        $query = [];
        if (null !== $request->actionPlanIdsShrink) {
            @$query['ActionPlanIds'] = $request->actionPlanIdsShrink;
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
            'action' => 'ListActionPlans',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListActionPlansResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of execution plans.
     *
     * @param request - ListActionPlansRequest
     *
     * @returns ListActionPlansResponse
     *
     * @param ListActionPlansRequest $request
     *
     * @return ListActionPlansResponse
     */
    public function listActionPlans($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listActionPlansWithOptions($request, $runtime);
    }

    /**
     * Queries the runtime events of one or more executors.
     *
     * @remarks
     * Queries the executor information of a job.
     *
     * @param tmpReq - ListExecutorEventsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListExecutorEventsResponse
     *
     * @param ListExecutorEventsRequest $tmpReq
     * @param RuntimeOptions            $runtime
     *
     * @return ListExecutorEventsResponse
     */
    public function listExecutorEventsWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListExecutorEventsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->filter) {
            $request->filterShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->filter, 'Filter', 'json');
        }

        $query = [];
        if (null !== $request->filterShrink) {
            @$query['Filter'] = $request->filterShrink;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListExecutorEvents',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListExecutorEventsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the runtime events of one or more executors.
     *
     * @remarks
     * Queries the executor information of a job.
     *
     * @param request - ListExecutorEventsRequest
     *
     * @returns ListExecutorEventsResponse
     *
     * @param ListExecutorEventsRequest $request
     *
     * @return ListExecutorEventsResponse
     */
    public function listExecutorEvents($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listExecutorEventsWithOptions($request, $runtime);
    }

    /**
     * Queries global executor information.
     *
     * @param tmpReq - ListExecutorsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListExecutorsResponse
     *
     * @param ListExecutorsRequest $tmpReq
     * @param RuntimeOptions       $runtime
     *
     * @return ListExecutorsResponse
     */
    public function listExecutorsWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListExecutorsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->filter) {
            $request->filterShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->filter, 'Filter', 'json');
        }

        $query = [];
        if (null !== $request->filterShrink) {
            @$query['Filter'] = $request->filterShrink;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListExecutors',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListExecutorsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries global executor information.
     *
     * @param request - ListExecutorsRequest
     *
     * @returns ListExecutorsResponse
     *
     * @param ListExecutorsRequest $request
     *
     * @return ListExecutorsResponse
     */
    public function listExecutors($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listExecutorsWithOptions($request, $runtime);
    }

    /**
     * Queries the firewall policy list.
     *
     * @param tmpReq - ListFirewallPoliciesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListFirewallPoliciesResponse
     *
     * @param ListFirewallPoliciesRequest $tmpReq
     * @param RuntimeOptions              $runtime
     *
     * @return ListFirewallPoliciesResponse
     */
    public function listFirewallPoliciesWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListFirewallPoliciesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->filter) {
            $request->filterShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->filter, 'Filter', 'json');
        }

        $query = [];
        if (null !== $request->filterShrink) {
            @$query['Filter'] = $request->filterShrink;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListFirewallPolicies',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListFirewallPoliciesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the firewall policy list.
     *
     * @param request - ListFirewallPoliciesRequest
     *
     * @returns ListFirewallPoliciesResponse
     *
     * @param ListFirewallPoliciesRequest $request
     *
     * @return ListFirewallPoliciesResponse
     */
    public function listFirewallPolicies($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listFirewallPoliciesWithOptions($request, $runtime);
    }

    /**
     * Queries the image list.
     *
     * @param tmpReq - ListImagesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListImagesResponse
     *
     * @param ListImagesRequest $tmpReq
     * @param RuntimeOptions    $runtime
     *
     * @return ListImagesResponse
     */
    public function listImagesWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListImagesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->imageIds) {
            $request->imageIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->imageIds, 'ImageIds', 'json');
        }

        if (null !== $tmpReq->imageNames) {
            $request->imageNamesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->imageNames, 'ImageNames', 'json');
        }

        $query = [];
        if (null !== $request->imageCategory) {
            @$query['ImageCategory'] = $request->imageCategory;
        }

        if (null !== $request->imageIdsShrink) {
            @$query['ImageIds'] = $request->imageIdsShrink;
        }

        if (null !== $request->imageNamesShrink) {
            @$query['ImageNames'] = $request->imageNamesShrink;
        }

        if (null !== $request->imageType) {
            @$query['ImageType'] = $request->imageType;
        }

        if (null !== $request->mode) {
            @$query['Mode'] = $request->mode;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListImages',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListImagesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the image list.
     *
     * @param request - ListImagesRequest
     *
     * @returns ListImagesResponse
     *
     * @param ListImagesRequest $request
     *
     * @return ListImagesResponse
     */
    public function listImages($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listImagesWithOptions($request, $runtime);
    }

    /**
     * Queries the executor information of a job.
     *
     * @remarks
     * Queries the executor information of a job.
     *
     * @param request - ListJobExecutorsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListJobExecutorsResponse
     *
     * @param ListJobExecutorsRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return ListJobExecutorsResponse
     */
    public function listJobExecutorsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->jobId) {
            @$query['JobId'] = $request->jobId;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->taskName) {
            @$query['TaskName'] = $request->taskName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListJobExecutors',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListJobExecutorsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the executor information of a job.
     *
     * @remarks
     * Queries the executor information of a job.
     *
     * @param request - ListJobExecutorsRequest
     *
     * @returns ListJobExecutorsResponse
     *
     * @param ListJobExecutorsRequest $request
     *
     * @return ListJobExecutorsResponse
     */
    public function listJobExecutors($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listJobExecutorsWithOptions($request, $runtime);
    }

    /**
     * Queries job templates.
     *
     * @param request - ListJobTemplatesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListJobTemplatesResponse
     *
     * @param ListJobTemplatesRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return ListJobTemplatesResponse
     */
    public function listJobTemplatesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListJobTemplates',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListJobTemplatesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries job templates.
     *
     * @param request - ListJobTemplatesRequest
     *
     * @returns ListJobTemplatesResponse
     *
     * @param ListJobTemplatesRequest $request
     *
     * @return ListJobTemplatesResponse
     */
    public function listJobTemplates($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listJobTemplatesWithOptions($request, $runtime);
    }

    /**
     * Queries a list of jobs.
     *
     * @param tmpReq - ListJobsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListJobsResponse
     *
     * @param ListJobsRequest $tmpReq
     * @param RuntimeOptions  $runtime
     *
     * @return ListJobsResponse
     */
    public function listJobsWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListJobsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->filter) {
            $request->filterShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->filter, 'Filter', 'json');
        }

        if (null !== $tmpReq->sortBy) {
            $request->sortByShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->sortBy, 'SortBy', 'json');
        }

        $query = [];
        if (null !== $request->filterShrink) {
            @$query['Filter'] = $request->filterShrink;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->sortByShrink) {
            @$query['SortBy'] = $request->sortByShrink;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListJobs',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListJobsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of jobs.
     *
     * @param request - ListJobsRequest
     *
     * @returns ListJobsResponse
     *
     * @param ListJobsRequest $request
     *
     * @return ListJobsResponse
     */
    public function listJobs($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listJobsWithOptions($request, $runtime);
    }

    /**
     * Queries the list of resource pools.
     *
     * @param tmpReq - ListPoolsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListPoolsResponse
     *
     * @param ListPoolsRequest $tmpReq
     * @param RuntimeOptions   $runtime
     *
     * @return ListPoolsResponse
     */
    public function listPoolsWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListPoolsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->filter) {
            $request->filterShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->filter, 'Filter', 'json');
        }

        $query = [];
        if (null !== $request->filterShrink) {
            @$query['Filter'] = $request->filterShrink;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListPools',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListPoolsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of resource pools.
     *
     * @param request - ListPoolsRequest
     *
     * @returns ListPoolsResponse
     *
     * @param ListPoolsRequest $request
     *
     * @return ListPoolsResponse
     */
    public function listPools($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listPoolsWithOptions($request, $runtime);
    }

    /**
     * Queries a list of scheduling policies.
     *
     * @param request - ListSchedulingPoliciesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListSchedulingPoliciesResponse
     *
     * @param ListSchedulingPoliciesRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return ListSchedulingPoliciesResponse
     */
    public function listSchedulingPoliciesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListSchedulingPolicies',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListSchedulingPoliciesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of scheduling policies.
     *
     * @param request - ListSchedulingPoliciesRequest
     *
     * @returns ListSchedulingPoliciesResponse
     *
     * @param ListSchedulingPoliciesRequest $request
     *
     * @return ListSchedulingPoliciesResponse
     */
    public function listSchedulingPolicies($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listSchedulingPoliciesWithOptions($request, $runtime);
    }

    /**
     * Queries the tags that are bound to one or more Instant resources.
     *
     * @param request - ListTagResourcesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListTagResourcesResponse
     *
     * @param ListTagResourcesRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return ListTagResourcesResponse
     */
    public function listTagResourcesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResult) {
            @$query['MaxResult'] = $request->maxResult;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->resourceId) {
            @$query['ResourceId'] = $request->resourceId;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListTagResources',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListTagResourcesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the tags that are bound to one or more Instant resources.
     *
     * @param request - ListTagResourcesRequest
     *
     * @returns ListTagResourcesResponse
     *
     * @param ListTagResourcesRequest $request
     *
     * @return ListTagResourcesResponse
     */
    public function listTagResources($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listTagResourcesWithOptions($request, $runtime);
    }

    /**
     * Queries a list of network connections.
     *
     * @param tmpReq - ListVpcConnectionsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListVpcConnectionsResponse
     *
     * @param ListVpcConnectionsRequest $tmpReq
     * @param RuntimeOptions            $runtime
     *
     * @return ListVpcConnectionsResponse
     */
    public function listVpcConnectionsWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListVpcConnectionsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->filter) {
            $request->filterShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->filter, 'Filter', 'json');
        }

        $query = [];
        if (null !== $request->filterShrink) {
            @$query['Filter'] = $request->filterShrink;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListVpcConnections',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListVpcConnectionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of network connections.
     *
     * @param request - ListVpcConnectionsRequest
     *
     * @returns ListVpcConnectionsResponse
     *
     * @param ListVpcConnectionsRequest $request
     *
     * @return ListVpcConnectionsResponse
     */
    public function listVpcConnections($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listVpcConnectionsWithOptions($request, $runtime);
    }

    /**
     * Removes a custom image.
     *
     * @param request - RemoveImageRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemoveImageResponse
     *
     * @param RemoveImageRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return RemoveImageResponse
     */
    public function removeImageWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->imageId) {
            @$query['ImageId'] = $request->imageId;
        }

        if (null !== $request->imageType) {
            @$query['ImageType'] = $request->imageType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RemoveImage',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RemoveImageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Removes a custom image.
     *
     * @param request - RemoveImageRequest
     *
     * @returns RemoveImageResponse
     *
     * @param RemoveImageRequest $request
     *
     * @return RemoveImageResponse
     */
    public function removeImage($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->removeImageWithOptions($request, $runtime);
    }

    /**
     * Synchronizes an application across regions.
     *
     * @param tmpReq - SynchronizeAppRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SynchronizeAppResponse
     *
     * @param SynchronizeAppRequest $tmpReq
     * @param RuntimeOptions        $runtime
     *
     * @return SynchronizeAppResponse
     */
    public function synchronizeAppWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new SynchronizeAppShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->targetRegionIds) {
            $request->targetRegionIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->targetRegionIds, 'TargetRegionIds', 'json');
        }

        $query = [];
        if (null !== $request->appId) {
            @$query['AppId'] = $request->appId;
        }

        if (null !== $request->targetRegionIdsShrink) {
            @$query['TargetRegionIds'] = $request->targetRegionIdsShrink;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SynchronizeApp',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SynchronizeAppResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Synchronizes an application across regions.
     *
     * @param request - SynchronizeAppRequest
     *
     * @returns SynchronizeAppResponse
     *
     * @param SynchronizeAppRequest $request
     *
     * @return SynchronizeAppResponse
     */
    public function synchronizeApp($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->synchronizeAppWithOptions($request, $runtime);
    }

    /**
     * Create and bind tags to Instant resource list.
     *
     * @param request - TagResourcesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TagResourcesResponse
     *
     * @param TagResourcesRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return TagResourcesResponse
     */
    public function tagResourcesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->resourceId) {
            @$query['ResourceId'] = $request->resourceId;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'TagResources',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return TagResourcesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Create and bind tags to Instant resource list.
     *
     * @param request - TagResourcesRequest
     *
     * @returns TagResourcesResponse
     *
     * @param TagResourcesRequest $request
     *
     * @return TagResourcesResponse
     */
    public function tagResources($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->tagResourcesWithOptions($request, $runtime);
    }

    /**
     * Unbinds tags from a list of Instant resources in a unified manner. After a tag is unbound, if it is not bound to any other resources, the tag is automatically deleted.
     *
     * @param request - UnTagResourcesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UnTagResourcesResponse
     *
     * @param UnTagResourcesRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return UnTagResourcesResponse
     */
    public function unTagResourcesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->all) {
            @$query['All'] = $request->all;
        }

        if (null !== $request->resourceId) {
            @$query['ResourceId'] = $request->resourceId;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        if (null !== $request->tagKey) {
            @$query['TagKey'] = $request->tagKey;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UnTagResources',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UnTagResourcesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Unbinds tags from a list of Instant resources in a unified manner. After a tag is unbound, if it is not bound to any other resources, the tag is automatically deleted.
     *
     * @param request - UnTagResourcesRequest
     *
     * @returns UnTagResourcesResponse
     *
     * @param UnTagResourcesRequest $request
     *
     * @return UnTagResourcesResponse
     */
    public function unTagResources($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->unTagResourcesWithOptions($request, $runtime);
    }

    /**
     * Modifies the resource scale or status of an execution plan.
     *
     * @param request - UpdateActionPlanRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateActionPlanResponse
     *
     * @param UpdateActionPlanRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return UpdateActionPlanResponse
     */
    public function updateActionPlanWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->actionPlanId) {
            @$query['ActionPlanId'] = $request->actionPlanId;
        }

        if (null !== $request->desiredCapacity) {
            @$query['DesiredCapacity'] = $request->desiredCapacity;
        }

        if (null !== $request->enabled) {
            @$query['Enabled'] = $request->enabled;
        }

        if (null !== $request->intervalMinutes) {
            @$query['IntervalMinutes'] = $request->intervalMinutes;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateActionPlan',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateActionPlanResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the resource scale or status of an execution plan.
     *
     * @param request - UpdateActionPlanRequest
     *
     * @returns UpdateActionPlanResponse
     *
     * @param UpdateActionPlanRequest $request
     *
     * @return UpdateActionPlanResponse
     */
    public function updateActionPlan($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateActionPlanWithOptions($request, $runtime);
    }

    /**
     * Updates the firewall policy.
     *
     * @param tmpReq - UpdateFirewallPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateFirewallPolicyResponse
     *
     * @param UpdateFirewallPolicyRequest $tmpReq
     * @param RuntimeOptions              $runtime
     *
     * @return UpdateFirewallPolicyResponse
     */
    public function updateFirewallPolicyWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new UpdateFirewallPolicyShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->firewallRules) {
            $request->firewallRulesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->firewallRules, 'FirewallRules', 'json');
        }

        $query = [];
        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->firewallPolicyId) {
            @$query['FirewallPolicyId'] = $request->firewallPolicyId;
        }

        if (null !== $request->firewallRulesShrink) {
            @$query['FirewallRules'] = $request->firewallRulesShrink;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateFirewallPolicy',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateFirewallPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the firewall policy.
     *
     * @param request - UpdateFirewallPolicyRequest
     *
     * @returns UpdateFirewallPolicyResponse
     *
     * @param UpdateFirewallPolicyRequest $request
     *
     * @return UpdateFirewallPolicyResponse
     */
    public function updateFirewallPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateFirewallPolicyWithOptions($request, $runtime);
    }

    /**
     * Updates the job retention period.
     *
     * @param request - UpdateJobRecordDurationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateJobRecordDurationResponse
     *
     * @param UpdateJobRecordDurationRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return UpdateJobRecordDurationResponse
     */
    public function updateJobRecordDurationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->jobRecordDuration) {
            @$query['JobRecordDuration'] = $request->jobRecordDuration;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateJobRecordDuration',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateJobRecordDurationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the job retention period.
     *
     * @param request - UpdateJobRecordDurationRequest
     *
     * @returns UpdateJobRecordDurationResponse
     *
     * @param UpdateJobRecordDurationRequest $request
     *
     * @return UpdateJobRecordDurationResponse
     */
    public function updateJobRecordDuration($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateJobRecordDurationWithOptions($request, $runtime);
    }

    /**
     * Updates a job template.
     *
     * @param tmpReq - UpdateJobTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateJobTemplateResponse
     *
     * @param UpdateJobTemplateRequest $tmpReq
     * @param RuntimeOptions           $runtime
     *
     * @return UpdateJobTemplateResponse
     */
    public function updateJobTemplateWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new UpdateJobTemplateShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->jobTemplateConfig) {
            $request->jobTemplateConfigShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->jobTemplateConfig, 'JobTemplateConfig', 'json');
        }

        $query = [];
        if (null !== $request->jobTemplateConfigShrink) {
            @$query['JobTemplateConfig'] = $request->jobTemplateConfigShrink;
        }

        if (null !== $request->jobTemplateDescription) {
            @$query['JobTemplateDescription'] = $request->jobTemplateDescription;
        }

        if (null !== $request->jobTemplateId) {
            @$query['JobTemplateId'] = $request->jobTemplateId;
        }

        if (null !== $request->jobTemplateName) {
            @$query['JobTemplateName'] = $request->jobTemplateName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateJobTemplate',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateJobTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a job template.
     *
     * @param request - UpdateJobTemplateRequest
     *
     * @returns UpdateJobTemplateResponse
     *
     * @param UpdateJobTemplateRequest $request
     *
     * @return UpdateJobTemplateResponse
     */
    public function updateJobTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateJobTemplateWithOptions($request, $runtime);
    }

    /**
     * Updates the configuration of a resource pool.
     *
     * @param tmpReq - UpdatePoolRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdatePoolResponse
     *
     * @param UpdatePoolRequest $tmpReq
     * @param RuntimeOptions    $runtime
     *
     * @return UpdatePoolResponse
     */
    public function updatePoolWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new UpdatePoolShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->resourceLimits) {
            $request->resourceLimitsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->resourceLimits, 'ResourceLimits', 'json');
        }

        $query = [];
        if (null !== $request->poolName) {
            @$query['PoolName'] = $request->poolName;
        }

        if (null !== $request->priority) {
            @$query['Priority'] = $request->priority;
        }

        if (null !== $request->resourceLimitsShrink) {
            @$query['ResourceLimits'] = $request->resourceLimitsShrink;
        }

        if (null !== $request->schedulingPolicyId) {
            @$query['SchedulingPolicyId'] = $request->schedulingPolicyId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdatePool',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdatePoolResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the configuration of a resource pool.
     *
     * @param request - UpdatePoolRequest
     *
     * @returns UpdatePoolResponse
     *
     * @param UpdatePoolRequest $request
     *
     * @return UpdatePoolResponse
     */
    public function updatePool($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updatePoolWithOptions($request, $runtime);
    }

    /**
     * Updates the scheduling policy.
     *
     * @param request - UpdateSchedulingPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateSchedulingPolicyResponse
     *
     * @param UpdateSchedulingPolicyRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return UpdateSchedulingPolicyResponse
     */
    public function updateSchedulingPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->allocationPolicy) {
            @$query['AllocationPolicy'] = $request->allocationPolicy;
        }

        if (null !== $request->schedulingPolicyId) {
            @$query['SchedulingPolicyId'] = $request->schedulingPolicyId;
        }

        if (null !== $request->timeOut) {
            @$query['TimeOut'] = $request->timeOut;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateSchedulingPolicy',
            'version' => '2023-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateSchedulingPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the scheduling policy.
     *
     * @param request - UpdateSchedulingPolicyRequest
     *
     * @returns UpdateSchedulingPolicyResponse
     *
     * @param UpdateSchedulingPolicyRequest $request
     *
     * @return UpdateSchedulingPolicyResponse
     */
    public function updateSchedulingPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateSchedulingPolicyWithOptions($request, $runtime);
    }
}
