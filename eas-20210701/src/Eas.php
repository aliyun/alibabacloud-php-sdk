<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Eas\V20210701;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\Dara\Url;
use AlibabaCloud\SDK\Eas\V20210701\Models\AttachGatewayDomainRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\AttachGatewayDomainResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\AttachGatewayDomainShrinkRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\CloneServiceRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\CloneServiceResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\CloneServiceShrinkRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\CommitServiceRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\CommitServiceResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\CreateAclPolicyRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\CreateAclPolicyResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\CreateAclPolicyShrinkRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\CreateAppServiceRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\CreateAppServiceResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\CreateBenchmarkTaskRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\CreateBenchmarkTaskResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\CreateConfigRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\CreateConfigResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\CreateFaultInjectionRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\CreateFaultInjectionResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\CreateGatewayIntranetLinkedVpcPeerRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\CreateGatewayIntranetLinkedVpcPeerResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\CreateGatewayIntranetLinkedVpcPeerShrinkRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\CreateGatewayIntranetLinkedVpcRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\CreateGatewayIntranetLinkedVpcResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\CreateGatewayRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\CreateGatewayResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\CreateGroupRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\CreateGroupResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\CreateResourceInstancesRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\CreateResourceInstancesResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\CreateResourceLogRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\CreateResourceLogResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\CreateResourceRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\CreateResourceResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\CreateServiceAutoScalerRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\CreateServiceAutoScalerResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\CreateServiceCronScalerRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\CreateServiceCronScalerResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\CreateServiceInstanceTokenRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\CreateServiceInstanceTokenResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\CreateServiceMirrorRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\CreateServiceMirrorResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\CreateServiceRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\CreateServiceResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\CreateServiceRolloutRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\CreateServiceRolloutResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\CreateServiceShrinkRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\CreateVirtualResourceRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\CreateVirtualResourceResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteAclPolicyRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteAclPolicyResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteAclPolicyShrinkRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteBenchmarkTaskRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteBenchmarkTaskResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteConfigRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteConfigResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteFaultInjectionRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteFaultInjectionResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteGatewayIntranetLinkedVpcPeerRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteGatewayIntranetLinkedVpcPeerResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteGatewayIntranetLinkedVpcPeerShrinkRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteGatewayIntranetLinkedVpcRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteGatewayIntranetLinkedVpcResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteGatewayLabelRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteGatewayLabelResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteGatewayLabelShrinkRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteGatewayRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteGatewayResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteGroupRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteGroupResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteResourceDLinkRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteResourceDLinkResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteResourceInstanceLabelRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteResourceInstanceLabelResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteResourceInstanceLabelShrinkRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteResourceInstancesRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteResourceInstancesResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteResourceLogRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteResourceLogResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteResourceRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteResourceResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteServiceAutoScalerRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteServiceAutoScalerResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteServiceCronScalerRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteServiceCronScalerResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteServiceInstancesRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteServiceInstancesResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteServiceLabelRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteServiceLabelResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteServiceLabelShrinkRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteServiceMirrorRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteServiceMirrorResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteServiceRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteServiceResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteServiceRolloutRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteServiceRolloutResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteVirtualResourceRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DeleteVirtualResourceResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\DescribeArtifactRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DescribeArtifactResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\DescribeBenchmarkTaskReportRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DescribeBenchmarkTaskReportResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\DescribeBenchmarkTaskRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DescribeBenchmarkTaskResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\DescribeGatewayRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DescribeGatewayResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\DescribeGroupEndpointsRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DescribeGroupEndpointsResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\DescribeGroupRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DescribeGroupResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\DescribeMachineSpecRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DescribeMachineSpecResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\DescribeMachineSpecShrinkRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DescribeRegionsResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\DescribeResourceDLinkRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DescribeResourceDLinkResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\DescribeResourceLogRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DescribeResourceLogResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\DescribeResourceRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DescribeResourceResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\DescribeServiceAutoScalerRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DescribeServiceAutoScalerResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\DescribeServiceCronScalerRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DescribeServiceCronScalerResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\DescribeServiceDiagnosisRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DescribeServiceDiagnosisResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\DescribeServiceEndpointsRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DescribeServiceEndpointsResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\DescribeServiceEventRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DescribeServiceEventResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\DescribeServiceInstanceDiagnosisRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DescribeServiceInstanceDiagnosisResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\DescribeServiceLogRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DescribeServiceLogResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\DescribeServiceMirrorRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DescribeServiceMirrorResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\DescribeServiceRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DescribeServiceResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\DescribeServiceRolloutRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DescribeServiceRolloutResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\DescribeServiceSignedUrlRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DescribeServiceSignedUrlResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\DescribeSpotDiscountHistoryRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DescribeSpotDiscountHistoryResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\DescribeVirtualResourceRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DescribeVirtualResourceResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\DetachGatewayDomainRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DetachGatewayDomainResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\DetachGatewayDomainShrinkRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DevelopServiceRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\DevelopServiceResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\ListAclPolicyRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\ListAclPolicyResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\ListBenchmarkTaskRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\ListBenchmarkTaskResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\ListConfigsRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\ListConfigsResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\ListGatewayDomainsRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\ListGatewayDomainsResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\ListGatewayIntranetLinkedVpcPeerRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\ListGatewayIntranetLinkedVpcPeerResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\ListGatewayIntranetLinkedVpcRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\ListGatewayIntranetLinkedVpcResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\ListGatewayIntranetSupportedZoneRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\ListGatewayIntranetSupportedZoneResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\ListGatewayRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\ListGatewayResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\ListGatewayShrinkRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\ListGroupsRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\ListGroupsResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\ListGroupsShrinkRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\ListResourceInstancesRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\ListResourceInstancesResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\ListResourceInstancesShrinkRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\ListResourceInstanceWorkerRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\ListResourceInstanceWorkerResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\ListResourceServicesRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\ListResourceServicesResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\ListResourcesRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\ListResourcesResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\ListServiceContainersRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\ListServiceContainersResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\ListServiceInstanceFaultInjectionInfoRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\ListServiceInstanceFaultInjectionInfoResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\ListServiceInstancesRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\ListServiceInstancesResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\ListServicesRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\ListServicesResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\ListServicesShrinkRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\ListServiceVersionsRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\ListServiceVersionsResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\ListTenantAddonsResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\ListVirtualResourceRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\ListVirtualResourceResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\MigrateResourceInstanceRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\MigrateResourceInstanceResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\ReinstallTenantAddonRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\ReinstallTenantAddonResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\ReleaseServiceRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\ReleaseServiceResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\RestartServiceRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\RestartServiceResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\ScaleServiceRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\ScaleServiceResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\StartBenchmarkTaskRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\StartBenchmarkTaskResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\StartServiceRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\StartServiceResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\StopBenchmarkTaskRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\StopBenchmarkTaskResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\StopServiceRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\StopServiceResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\UpdateAppServiceRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\UpdateAppServiceResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\UpdateBenchmarkTaskRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\UpdateBenchmarkTaskResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\UpdateConfigRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\UpdateConfigResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\UpdateGatewayLabelRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\UpdateGatewayLabelResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\UpdateGatewayRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\UpdateGatewayResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\UpdateGroupRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\UpdateGroupResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\UpdateResourceDLinkRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\UpdateResourceDLinkResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\UpdateResourceInstanceLabelRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\UpdateResourceInstanceLabelResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\UpdateResourceInstanceLabelShrinkRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\UpdateResourceInstanceRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\UpdateResourceInstanceResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\UpdateResourceRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\UpdateResourceResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\UpdateServiceAutoScalerRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\UpdateServiceAutoScalerResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\UpdateServiceCronScalerRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\UpdateServiceCronScalerResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\UpdateServiceInstanceRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\UpdateServiceInstanceResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\UpdateServiceLabelRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\UpdateServiceLabelResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\UpdateServiceMirrorRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\UpdateServiceMirrorResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\UpdateServiceRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\UpdateServiceResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\UpdateServiceRolloutRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\UpdateServiceRolloutResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\UpdateServiceSafetyLockRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\UpdateServiceSafetyLockResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\UpdateServiceVersionRemarkRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\UpdateServiceVersionRemarkResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\UpdateServiceVersionRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\UpdateServiceVersionResponse;
use AlibabaCloud\SDK\Eas\V20210701\Models\UpdateVirtualResourceRequest;
use AlibabaCloud\SDK\Eas\V20210701\Models\UpdateVirtualResourceResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class Eas extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'eas';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->_endpointMap = [
            'cn-beijing' => 'pai-eas.cn-beijing.aliyuncs.com',
            'cn-zhangjiakou' => 'pai-eas.cn-zhangjiakou.aliyuncs.com',
            'cn-hangzhou' => 'pai-eas.cn-hangzhou.aliyuncs.com',
            'cn-shanghai' => 'pai-eas.cn-shanghai.aliyuncs.com',
            'cn-shenzhen' => 'pai-eas.cn-shenzhen.aliyuncs.com',
            'cn-hongkong' => 'pai-eas.cn-hongkong.aliyuncs.com',
            'ap-southeast-1' => 'pai-eas.ap-southeast-1.aliyuncs.com',
            'ap-southeast-5' => 'pai-eas.ap-southeast-5.aliyuncs.com',
            'us-east-1' => 'pai-eas.us-east-1.aliyuncs.com',
            'us-west-1' => 'pai-eas.us-west-1.aliyuncs.com',
            'eu-central-1' => 'pai-eas.eu-central-1.aliyuncs.com',
            'ap-south-1' => 'pai-eas.ap-south-1.aliyuncs.com',
            'cn-shanghai-finance-1' => 'pai-eas.cn-shanghai-finance-1.aliyuncs.com',
            'cn-north-2-gov-1' => 'pai-eas.cn-north-2-gov-1.aliyuncs.com',
            'cn-chengdu' => 'pai-eas.cn-chengdu.aliyuncs.com',
            'cn-zhongwei' => 'pai-eas.cn-zhongwei.aliyuncs.com',
            'cn-wulanchabu' => 'pai-eas.cn-wulanchabu.aliyuncs.com',
            'cn-heyuan' => 'pai-eas.cn-heyuan.aliyuncs.com',
            'ap-northeast-2' => 'pai-eas.ap-northeast-2.aliyuncs.com',
            'ap-northeast-1' => 'pai-eas.ap-northeast-1.aliyuncs.com',
            'cn-guangzhou' => 'pai-eas.cn-guangzhou.aliyuncs.com',
            'ap-southeast-3' => 'pai-eas.ap-southeast-3.aliyuncs.com',
            'ap-southeast-7' => 'pai-eas.ap-southeast-7.aliyuncs.com',
            'ap-southeast-8' => 'pai-eas.ap-southeast-8.aliyuncs.com',
            'us-southeast-1' => 'pai-eas.us-southeast-1.aliyuncs.com',
            'na-south-1' => 'pai-eas.na-south-1.aliyuncs.com',
            'me-east-1' => 'pai-eas.me-east-1.aliyuncs.com',
            'me-central-1' => 'pai-eas.me-central-1.aliyuncs.com',
        ];
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('eas', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * Binds a custom domain name to a dedicated gateway.
     *
     * @remarks
     * Before binding a custom domain name to a dedicated gateway, enable internal network access (EnableIntranet) or public network access (EnableInternet) by calling UpdateGateway. To enable internal network access, determine the VpcId and VSwitchIds first. Query existing resources by calling ListGateway, DescribeGateway, DescribeVpcs, and DescribeVSwitches in sequence. If necessary, call CreateVSwitch to create a vSwitch, and then call UpdateGateway to complete the network configuration.
     *
     * @param tmpReq - AttachGatewayDomainRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AttachGatewayDomainResponse
     *
     * @param string                     $ClusterId
     * @param string                     $GatewayId
     * @param AttachGatewayDomainRequest $tmpReq
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return AttachGatewayDomainResponse
     */
    public function attachGatewayDomainWithOptions($ClusterId, $GatewayId, $tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new AttachGatewayDomainShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->customDomain) {
            $request->customDomainShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->customDomain, 'CustomDomain', 'json');
        }

        $query = [];
        if (null !== $request->customDomainShrink) {
            @$query['CustomDomain'] = $request->customDomainShrink;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AttachGatewayDomain',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/gateways/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($GatewayId) . '/domain/attach',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return AttachGatewayDomainResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Binds a custom domain name to a dedicated gateway.
     *
     * @remarks
     * Before binding a custom domain name to a dedicated gateway, enable internal network access (EnableIntranet) or public network access (EnableInternet) by calling UpdateGateway. To enable internal network access, determine the VpcId and VSwitchIds first. Query existing resources by calling ListGateway, DescribeGateway, DescribeVpcs, and DescribeVSwitches in sequence. If necessary, call CreateVSwitch to create a vSwitch, and then call UpdateGateway to complete the network configuration.
     *
     * @param request - AttachGatewayDomainRequest
     *
     * @returns AttachGatewayDomainResponse
     *
     * @param string                     $ClusterId
     * @param string                     $GatewayId
     * @param AttachGatewayDomainRequest $request
     *
     * @return AttachGatewayDomainResponse
     */
    public function attachGatewayDomain($ClusterId, $GatewayId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->attachGatewayDomainWithOptions($ClusterId, $GatewayId, $request, $headers, $runtime);
    }

    /**
     * Copies a service.
     *
     * @param tmpReq - CloneServiceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CloneServiceResponse
     *
     * @param string              $ClusterId
     * @param string              $ServiceName
     * @param CloneServiceRequest $tmpReq
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return CloneServiceResponse
     */
    public function cloneServiceWithOptions($ClusterId, $ServiceName, $tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new CloneServiceShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->labels) {
            $request->labelsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->labels, 'Labels', 'json');
        }

        $query = [];
        if (null !== $request->labelsShrink) {
            @$query['Labels'] = $request->labelsShrink;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => $request->body,
        ]);
        $params = new Params([
            'action' => 'CloneService',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ServiceName) . '/clone',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CloneServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Copies a service.
     *
     * @param request - CloneServiceRequest
     *
     * @returns CloneServiceResponse
     *
     * @param string              $ClusterId
     * @param string              $ServiceName
     * @param CloneServiceRequest $request
     *
     * @return CloneServiceResponse
     */
    public function cloneService($ClusterId, $ServiceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->cloneServiceWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime);
    }

    /**
     * Commits the Worker0 container in a custom container service as a new image and redeploys the service.
     *
     * @param request - CommitServiceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CommitServiceResponse
     *
     * @param string               $ClusterId
     * @param string               $ServiceName
     * @param CommitServiceRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return CommitServiceResponse
     */
    public function commitServiceWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'CommitService',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ServiceName) . '/commit',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CommitServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Commits the Worker0 container in a custom container service as a new image and redeploys the service.
     *
     * @param request - CommitServiceRequest
     *
     * @returns CommitServiceResponse
     *
     * @param string               $ClusterId
     * @param string               $ServiceName
     * @param CommitServiceRequest $request
     *
     * @return CommitServiceResponse
     */
    public function commitService($ClusterId, $ServiceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->commitServiceWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime);
    }

    /**
     * Creates access permissions for a private gateway to allow specified IP address segments to access the gateway.
     *
     * @param tmpReq - CreateAclPolicyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAclPolicyResponse
     *
     * @param string                 $ClusterId
     * @param string                 $GatewayId
     * @param CreateAclPolicyRequest $tmpReq
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return CreateAclPolicyResponse
     */
    public function createAclPolicyWithOptions($ClusterId, $GatewayId, $tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateAclPolicyShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->aclPolicyList) {
            $request->aclPolicyListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->aclPolicyList, 'AclPolicyList', 'json');
        }

        $query = [];
        if (null !== $request->aclPolicyListShrink) {
            @$query['AclPolicyList'] = $request->aclPolicyListShrink;
        }

        if (null !== $request->vpcId) {
            @$query['VpcId'] = $request->vpcId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateAclPolicy',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/gateways/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($GatewayId) . '/acl_policy',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateAclPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates access permissions for a private gateway to allow specified IP address segments to access the gateway.
     *
     * @param request - CreateAclPolicyRequest
     *
     * @returns CreateAclPolicyResponse
     *
     * @param string                 $ClusterId
     * @param string                 $GatewayId
     * @param CreateAclPolicyRequest $request
     *
     * @return CreateAclPolicyResponse
     */
    public function createAclPolicy($ClusterId, $GatewayId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createAclPolicyWithOptions($ClusterId, $GatewayId, $request, $headers, $runtime);
    }

    /**
     * Creates an application service to obtain large language model inference capabilities.
     *
     * @param request - CreateAppServiceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAppServiceResponse
     *
     * @param CreateAppServiceRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return CreateAppServiceResponse
     */
    public function createAppServiceWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->quotaId) {
            @$query['QuotaId'] = $request->quotaId;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $body = [];
        if (null !== $request->appType) {
            @$body['AppType'] = $request->appType;
        }

        if (null !== $request->appVersion) {
            @$body['AppVersion'] = $request->appVersion;
        }

        if (null !== $request->config) {
            @$body['Config'] = $request->config;
        }

        if (null !== $request->replicas) {
            @$body['Replicas'] = $request->replicas;
        }

        if (null !== $request->serviceName) {
            @$body['ServiceName'] = $request->serviceName;
        }

        if (null !== $request->serviceSpec) {
            @$body['ServiceSpec'] = $request->serviceSpec;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateAppService',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/app_services',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateAppServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an application service to obtain large language model inference capabilities.
     *
     * @param request - CreateAppServiceRequest
     *
     * @returns CreateAppServiceResponse
     *
     * @param CreateAppServiceRequest $request
     *
     * @return CreateAppServiceResponse
     */
    public function createAppService($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createAppServiceWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a stress testing task.
     *
     * @param request - CreateBenchmarkTaskRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateBenchmarkTaskResponse
     *
     * @param CreateBenchmarkTaskRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return CreateBenchmarkTaskResponse
     */
    public function createBenchmarkTaskWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => $request->body,
        ]);
        $params = new Params([
            'action' => 'CreateBenchmarkTask',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/benchmark-tasks',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateBenchmarkTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a stress testing task.
     *
     * @param request - CreateBenchmarkTaskRequest
     *
     * @returns CreateBenchmarkTaskResponse
     *
     * @param CreateBenchmarkTaskRequest $request
     *
     * @return CreateBenchmarkTaskResponse
     */
    public function createBenchmarkTask($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createBenchmarkTaskWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a single dynamic parameter in a specified service.
     *
     * @remarks
     * ## Request description
     * - This API sends a POST request to a specified path to create a dynamic parameter.
     * - The name of the dynamic parameter (ConfigKey) supports letters, digits, periods, underscores, hyphens, and forward slashes, with a maximum length of 100 characters.
     * - The request body must contain the specific value (Value) of the dynamic parameter.
     * - After the dynamic parameter is created, the API returns the key information of the new dynamic parameter, including the parameter name (Key), value (Value), and the creation and update timestamps.
     *
     * @param request - CreateConfigRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateConfigResponse
     *
     * @param string              $ClusterId
     * @param string              $ConfigType
     * @param string              $Name
     * @param string              $ConfigKey
     * @param CreateConfigRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return CreateConfigResponse
     */
    public function createConfigWithOptions($ClusterId, $ConfigType, $Name, $ConfigKey, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->value) {
            @$body['Value'] = $request->value;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateConfig',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/configs/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ConfigType) . '/' . Url::percentEncode($Name) . '/' . Url::percentEncode($ConfigKey) . '',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a single dynamic parameter in a specified service.
     *
     * @remarks
     * ## Request description
     * - This API sends a POST request to a specified path to create a dynamic parameter.
     * - The name of the dynamic parameter (ConfigKey) supports letters, digits, periods, underscores, hyphens, and forward slashes, with a maximum length of 100 characters.
     * - The request body must contain the specific value (Value) of the dynamic parameter.
     * - After the dynamic parameter is created, the API returns the key information of the new dynamic parameter, including the parameter name (Key), value (Value), and the creation and update timestamps.
     *
     * @param request - CreateConfigRequest
     *
     * @returns CreateConfigResponse
     *
     * @param string              $ClusterId
     * @param string              $ConfigType
     * @param string              $Name
     * @param string              $ConfigKey
     * @param CreateConfigRequest $request
     *
     * @return CreateConfigResponse
     */
    public function createConfig($ClusterId, $ConfigType, $Name, $ConfigKey, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createConfigWithOptions($ClusterId, $ConfigType, $Name, $ConfigKey, $request, $headers, $runtime);
    }

    /**
     * Creates a fault injection task.
     *
     * @remarks
     * *Make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/144261.html) of EAS before you call this operation.**
     *
     * @param request - CreateFaultInjectionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateFaultInjectionResponse
     *
     * @param string                      $ClusterId
     * @param string                      $ServiceName
     * @param string                      $InstanceName
     * @param CreateFaultInjectionRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return CreateFaultInjectionResponse
     */
    public function createFaultInjectionWithOptions($ClusterId, $ServiceName, $InstanceName, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->faultArgs) {
            @$body['FaultArgs'] = $request->faultArgs;
        }

        if (null !== $request->faultType) {
            @$body['FaultType'] = $request->faultType;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateFaultInjection',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ServiceName) . '/instances/' . Url::percentEncode($InstanceName) . '/faults',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateFaultInjectionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a fault injection task.
     *
     * @remarks
     * *Make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/144261.html) of EAS before you call this operation.**
     *
     * @param request - CreateFaultInjectionRequest
     *
     * @returns CreateFaultInjectionResponse
     *
     * @param string                      $ClusterId
     * @param string                      $ServiceName
     * @param string                      $InstanceName
     * @param CreateFaultInjectionRequest $request
     *
     * @return CreateFaultInjectionResponse
     */
    public function createFaultInjection($ClusterId, $ServiceName, $InstanceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createFaultInjectionWithOptions($ClusterId, $ServiceName, $InstanceName, $request, $headers, $runtime);
    }

    /**
     * Creates a gateway.
     *
     * @param request - CreateGatewayRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateGatewayResponse
     *
     * @param CreateGatewayRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return CreateGatewayResponse
     */
    public function createGatewayWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->resourceName) {
            @$query['ResourceName'] = $request->resourceName;
        }

        $body = [];
        if (null !== $request->autoRenewal) {
            @$body['AutoRenewal'] = $request->autoRenewal;
        }

        if (null !== $request->chargeType) {
            @$body['ChargeType'] = $request->chargeType;
        }

        if (null !== $request->enableInternet) {
            @$body['EnableInternet'] = $request->enableInternet;
        }

        if (null !== $request->enableIntranet) {
            @$body['EnableIntranet'] = $request->enableIntranet;
        }

        if (null !== $request->gatewayType) {
            @$body['GatewayType'] = $request->gatewayType;
        }

        if (null !== $request->instanceType) {
            @$body['InstanceType'] = $request->instanceType;
        }

        if (null !== $request->name) {
            @$body['Name'] = $request->name;
        }

        if (null !== $request->replicas) {
            @$body['Replicas'] = $request->replicas;
        }

        if (null !== $request->workspaceId) {
            @$body['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateGateway',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/gateways',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateGatewayResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a gateway.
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
        $headers = [];

        return $this->createGatewayWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates an internal access endpoint for a private gateway.
     *
     * @remarks
     * *Before calling this operation, make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/144261.html) of EAS.**
     *
     * @param request - CreateGatewayIntranetLinkedVpcRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateGatewayIntranetLinkedVpcResponse
     *
     * @param string                                $ClusterId
     * @param string                                $GatewayId
     * @param CreateGatewayIntranetLinkedVpcRequest $request
     * @param string[]                              $headers
     * @param RuntimeOptions                        $runtime
     *
     * @return CreateGatewayIntranetLinkedVpcResponse
     */
    public function createGatewayIntranetLinkedVpcWithOptions($ClusterId, $GatewayId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accountId) {
            @$query['AccountId'] = $request->accountId;
        }

        if (null !== $request->enableAuthoritativeDns) {
            @$query['EnableAuthoritativeDns'] = $request->enableAuthoritativeDns;
        }

        if (null !== $request->vSwitchId) {
            @$query['VSwitchId'] = $request->vSwitchId;
        }

        if (null !== $request->vpcId) {
            @$query['VpcId'] = $request->vpcId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateGatewayIntranetLinkedVpc',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/gateways/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($GatewayId) . '/intranet_endpoint_linked_vpc',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateGatewayIntranetLinkedVpcResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an internal access endpoint for a private gateway.
     *
     * @remarks
     * *Before calling this operation, make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/144261.html) of EAS.**
     *
     * @param request - CreateGatewayIntranetLinkedVpcRequest
     *
     * @returns CreateGatewayIntranetLinkedVpcResponse
     *
     * @param string                                $ClusterId
     * @param string                                $GatewayId
     * @param CreateGatewayIntranetLinkedVpcRequest $request
     *
     * @return CreateGatewayIntranetLinkedVpcResponse
     */
    public function createGatewayIntranetLinkedVpc($ClusterId, $GatewayId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createGatewayIntranetLinkedVpcWithOptions($ClusterId, $GatewayId, $request, $headers, $runtime);
    }

    /**
     * Creates a cross-VPC connection for the internal access endpoint of a gateway.
     *
     * @param tmpReq - CreateGatewayIntranetLinkedVpcPeerRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateGatewayIntranetLinkedVpcPeerResponse
     *
     * @param string                                    $ClusterId
     * @param string                                    $GatewayId
     * @param CreateGatewayIntranetLinkedVpcPeerRequest $tmpReq
     * @param string[]                                  $headers
     * @param RuntimeOptions                            $runtime
     *
     * @return CreateGatewayIntranetLinkedVpcPeerResponse
     */
    public function createGatewayIntranetLinkedVpcPeerWithOptions($ClusterId, $GatewayId, $tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateGatewayIntranetLinkedVpcPeerShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->peerVpcs) {
            $request->peerVpcsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->peerVpcs, 'PeerVpcs', 'json');
        }

        $query = [];
        if (null !== $request->peerVpcsShrink) {
            @$query['PeerVpcs'] = $request->peerVpcsShrink;
        }

        if (null !== $request->vpcId) {
            @$query['VpcId'] = $request->vpcId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateGatewayIntranetLinkedVpcPeer',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/gateways/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($GatewayId) . '/intranet_endpoint_linked_vpc_peer',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateGatewayIntranetLinkedVpcPeerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a cross-VPC connection for the internal access endpoint of a gateway.
     *
     * @param request - CreateGatewayIntranetLinkedVpcPeerRequest
     *
     * @returns CreateGatewayIntranetLinkedVpcPeerResponse
     *
     * @param string                                    $ClusterId
     * @param string                                    $GatewayId
     * @param CreateGatewayIntranetLinkedVpcPeerRequest $request
     *
     * @return CreateGatewayIntranetLinkedVpcPeerResponse
     */
    public function createGatewayIntranetLinkedVpcPeer($ClusterId, $GatewayId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createGatewayIntranetLinkedVpcPeerWithOptions($ClusterId, $GatewayId, $request, $headers, $runtime);
    }

    /**
     * Creates a service group.
     *
     * @remarks
     * *Make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/144261.html) of Elastic Algorithm Service (EAS) before you call this operation.**
     *
     * @param request - CreateGroupRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateGroupResponse
     *
     * @param CreateGroupRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return CreateGroupResponse
     */
    public function createGroupWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->labels) {
            @$body['Labels'] = $request->labels;
        }

        if (null !== $request->name) {
            @$body['Name'] = $request->name;
        }

        if (null !== $request->network) {
            @$body['Network'] = $request->network;
        }

        if (null !== $request->workSpaceId) {
            @$body['WorkSpaceId'] = $request->workSpaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateGroup',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/groups',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a service group.
     *
     * @remarks
     * *Make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/144261.html) of Elastic Algorithm Service (EAS) before you call this operation.**
     *
     * @param request - CreateGroupRequest
     *
     * @returns CreateGroupResponse
     *
     * @param CreateGroupRequest $request
     *
     * @return CreateGroupResponse
     */
    public function createGroup($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createGroupWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a resource group.
     *
     * @remarks
     * *Before you call this operation, make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/144261.html) of EAS.**
     *
     * @param request - CreateResourceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateResourceResponse
     *
     * @param CreateResourceRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return CreateResourceResponse
     */
    public function createResourceWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->autoRenewal) {
            @$body['AutoRenewal'] = $request->autoRenewal;
        }

        if (null !== $request->chargeType) {
            @$body['ChargeType'] = $request->chargeType;
        }

        if (null !== $request->ecsInstanceCount) {
            @$body['EcsInstanceCount'] = $request->ecsInstanceCount;
        }

        if (null !== $request->ecsInstanceType) {
            @$body['EcsInstanceType'] = $request->ecsInstanceType;
        }

        if (null !== $request->labels) {
            @$body['Labels'] = $request->labels;
        }

        if (null !== $request->resourceName) {
            @$body['ResourceName'] = $request->resourceName;
        }

        if (null !== $request->resourceType) {
            @$body['ResourceType'] = $request->resourceType;
        }

        if (null !== $request->selfManagedResourceOptions) {
            @$body['SelfManagedResourceOptions'] = $request->selfManagedResourceOptions;
        }

        if (null !== $request->systemDiskPerformanceLevel) {
            @$body['SystemDiskPerformanceLevel'] = $request->systemDiskPerformanceLevel;
        }

        if (null !== $request->systemDiskSize) {
            @$body['SystemDiskSize'] = $request->systemDiskSize;
        }

        if (null !== $request->usageMode) {
            @$body['UsageMode'] = $request->usageMode;
        }

        if (null !== $request->zone) {
            @$body['Zone'] = $request->zone;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateResource',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/resources',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateResourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a resource group.
     *
     * @remarks
     * *Before you call this operation, make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/144261.html) of EAS.**
     *
     * @param request - CreateResourceRequest
     *
     * @returns CreateResourceResponse
     *
     * @param CreateResourceRequest $request
     *
     * @return CreateResourceResponse
     */
    public function createResource($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createResourceWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a new machine instance in a dedicated resource group.
     *
     * @remarks
     * *Before you use this operation, make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/144261.html) of EAS.**
     *
     * @param request - CreateResourceInstancesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateResourceInstancesResponse
     *
     * @param string                         $ClusterId
     * @param string                         $ResourceId
     * @param CreateResourceInstancesRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return CreateResourceInstancesResponse
     */
    public function createResourceInstancesWithOptions($ClusterId, $ResourceId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->autoRenewal) {
            @$body['AutoRenewal'] = $request->autoRenewal;
        }

        if (null !== $request->chargeType) {
            @$body['ChargeType'] = $request->chargeType;
        }

        if (null !== $request->ecsInstanceCount) {
            @$body['EcsInstanceCount'] = $request->ecsInstanceCount;
        }

        if (null !== $request->ecsInstanceType) {
            @$body['EcsInstanceType'] = $request->ecsInstanceType;
        }

        if (null !== $request->labels) {
            @$body['Labels'] = $request->labels;
        }

        if (null !== $request->systemDiskPerformanceLevel) {
            @$body['SystemDiskPerformanceLevel'] = $request->systemDiskPerformanceLevel;
        }

        if (null !== $request->systemDiskSize) {
            @$body['SystemDiskSize'] = $request->systemDiskSize;
        }

        if (null !== $request->userData) {
            @$body['UserData'] = $request->userData;
        }

        if (null !== $request->zone) {
            @$body['Zone'] = $request->zone;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateResourceInstances',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/resources/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ResourceId) . '/instances',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateResourceInstancesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a new machine instance in a dedicated resource group.
     *
     * @remarks
     * *Before you use this operation, make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/144261.html) of EAS.**
     *
     * @param request - CreateResourceInstancesRequest
     *
     * @returns CreateResourceInstancesResponse
     *
     * @param string                         $ClusterId
     * @param string                         $ResourceId
     * @param CreateResourceInstancesRequest $request
     *
     * @return CreateResourceInstancesResponse
     */
    public function createResourceInstances($ClusterId, $ResourceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createResourceInstancesWithOptions($ClusterId, $ResourceId, $request, $headers, $runtime);
    }

    /**
     * Enables the Simple Log Service (SLS) log delivery feature for a resource group.
     *
     * @param request - CreateResourceLogRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateResourceLogResponse
     *
     * @param string                   $ClusterId
     * @param string                   $ResourceId
     * @param CreateResourceLogRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return CreateResourceLogResponse
     */
    public function createResourceLogWithOptions($ClusterId, $ResourceId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->logStore) {
            @$body['LogStore'] = $request->logStore;
        }

        if (null !== $request->projectName) {
            @$body['ProjectName'] = $request->projectName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateResourceLog',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/resources/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ResourceId) . '/log',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateResourceLogResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables the Simple Log Service (SLS) log delivery feature for a resource group.
     *
     * @param request - CreateResourceLogRequest
     *
     * @returns CreateResourceLogResponse
     *
     * @param string                   $ClusterId
     * @param string                   $ResourceId
     * @param CreateResourceLogRequest $request
     *
     * @return CreateResourceLogResponse
     */
    public function createResourceLog($ClusterId, $ResourceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createResourceLogWithOptions($ClusterId, $ResourceId, $request, $headers, $runtime);
    }

    /**
     * Creates a PAI-EAS service.
     *
     * @remarks
     * *Before you call this operation, make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/144261.html) of EAS.**
     *
     * @param tmpReq - CreateServiceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateServiceResponse
     *
     * @param CreateServiceRequest $tmpReq
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return CreateServiceResponse
     */
    public function createServiceWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateServiceShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->labels) {
            $request->labelsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->labels, 'Labels', 'json');
        }

        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->develop) {
            @$query['Develop'] = $request->develop;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->labelsShrink) {
            @$query['Labels'] = $request->labelsShrink;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => $request->body,
        ]);
        $params = new Params([
            'action' => 'CreateService',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a PAI-EAS service.
     *
     * @remarks
     * *Before you call this operation, make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/144261.html) of EAS.**
     *
     * @param request - CreateServiceRequest
     *
     * @returns CreateServiceResponse
     *
     * @param CreateServiceRequest $request
     *
     * @return CreateServiceResponse
     */
    public function createService($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createServiceWithOptions($request, $headers, $runtime);
    }

    /**
     * Enables the auto-scaling feature for a service and creates an auto-scaling controller for the service.
     *
     * @param request - CreateServiceAutoScalerRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateServiceAutoScalerResponse
     *
     * @param string                         $ClusterId
     * @param string                         $ServiceName
     * @param CreateServiceAutoScalerRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return CreateServiceAutoScalerResponse
     */
    public function createServiceAutoScalerWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->behavior) {
            @$body['behavior'] = $request->behavior;
        }

        if (null !== $request->max) {
            @$body['max'] = $request->max;
        }

        if (null !== $request->min) {
            @$body['min'] = $request->min;
        }

        if (null !== $request->scaleStrategies) {
            @$body['scaleStrategies'] = $request->scaleStrategies;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateServiceAutoScaler',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ServiceName) . '/autoscaler',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateServiceAutoScalerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables the auto-scaling feature for a service and creates an auto-scaling controller for the service.
     *
     * @param request - CreateServiceAutoScalerRequest
     *
     * @returns CreateServiceAutoScalerResponse
     *
     * @param string                         $ClusterId
     * @param string                         $ServiceName
     * @param CreateServiceAutoScalerRequest $request
     *
     * @return CreateServiceAutoScalerResponse
     */
    public function createServiceAutoScaler($ClusterId, $ServiceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createServiceAutoScalerWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime);
    }

    /**
     * Enables the scheduled scaling feature for a service.
     *
     * @param request - CreateServiceCronScalerRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateServiceCronScalerResponse
     *
     * @param string                         $ClusterId
     * @param string                         $ServiceName
     * @param CreateServiceCronScalerRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return CreateServiceCronScalerResponse
     */
    public function createServiceCronScalerWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->excludeDates) {
            @$body['ExcludeDates'] = $request->excludeDates;
        }

        if (null !== $request->scaleJobs) {
            @$body['ScaleJobs'] = $request->scaleJobs;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateServiceCronScaler',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ServiceName) . '/cronscaler',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateServiceCronScalerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables the scheduled scaling feature for a service.
     *
     * @param request - CreateServiceCronScalerRequest
     *
     * @returns CreateServiceCronScalerResponse
     *
     * @param string                         $ClusterId
     * @param string                         $ServiceName
     * @param CreateServiceCronScalerRequest $request
     *
     * @return CreateServiceCronScalerResponse
     */
    public function createServiceCronScaler($ClusterId, $ServiceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createServiceCronScalerWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime);
    }

    /**
     * Retrieves the token and WebSocket URL required to log on to a container.
     *
     * @param request - CreateServiceInstanceTokenRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateServiceInstanceTokenResponse
     *
     * @param string                            $ClusterId
     * @param string                            $ServiceName
     * @param string                            $InstanceName
     * @param CreateServiceInstanceTokenRequest $request
     * @param string[]                          $headers
     * @param RuntimeOptions                    $runtime
     *
     * @return CreateServiceInstanceTokenResponse
     */
    public function createServiceInstanceTokenWithOptions($ClusterId, $ServiceName, $InstanceName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->actionType) {
            @$query['ActionType'] = $request->actionType;
        }

        if (null !== $request->workerName) {
            @$query['WorkerName'] = $request->workerName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateServiceInstanceToken',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ServiceName) . '/instances/' . Url::percentEncode($InstanceName) . '/token',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateServiceInstanceTokenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the token and WebSocket URL required to log on to a container.
     *
     * @param request - CreateServiceInstanceTokenRequest
     *
     * @returns CreateServiceInstanceTokenResponse
     *
     * @param string                            $ClusterId
     * @param string                            $ServiceName
     * @param string                            $InstanceName
     * @param CreateServiceInstanceTokenRequest $request
     *
     * @return CreateServiceInstanceTokenResponse
     */
    public function createServiceInstanceToken($ClusterId, $ServiceName, $InstanceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createServiceInstanceTokenWithOptions($ClusterId, $ServiceName, $InstanceName, $request, $headers, $runtime);
    }

    /**
     * Enables the service traffic mirroring feature to mirror requests received by one service to another service.
     *
     * @param request - CreateServiceMirrorRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateServiceMirrorResponse
     *
     * @param string                     $ClusterId
     * @param string                     $ServiceName
     * @param CreateServiceMirrorRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return CreateServiceMirrorResponse
     */
    public function createServiceMirrorWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->ratio) {
            @$body['Ratio'] = $request->ratio;
        }

        if (null !== $request->target) {
            @$body['Target'] = $request->target;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateServiceMirror',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ServiceName) . '/mirror',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateServiceMirrorResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables the service traffic mirroring feature to mirror requests received by one service to another service.
     *
     * @param request - CreateServiceMirrorRequest
     *
     * @returns CreateServiceMirrorResponse
     *
     * @param string                     $ClusterId
     * @param string                     $ServiceName
     * @param CreateServiceMirrorRequest $request
     *
     * @return CreateServiceMirrorResponse
     */
    public function createServiceMirror($ClusterId, $ServiceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createServiceMirrorWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime);
    }

    /**
     * Creates a service update plan.
     *
     * @remarks
     * ## Request description
     * - **Mutually exclusive policies**: You can choose only one of the Partition (partition-based rollout) and Batch (batch-based rollout) policies. You cannot use both at the same time.
     * - **Rate limit**: Up to 100 requests per second.
     * - **Authorization**: You must have the eas:CreateServiceRollout permission to call this operation.
     * - **Resource ARN**: acs:eas:{#regionId}:{#accountId}:service/{#ServiceName}.
     * - **Pause rollout**: You can pause the rollout process by setting the Paused parameter to true. You can then resume or cancel the rollout by calling the UpdateServiceRollout operation.
     * - **Monitoring and rollback**: Continuously monitor service metrics during the rollout to promptly identify and resolve issues. To roll back, adjust the Partition value or delete the rollout policy.
     *
     * @param request - CreateServiceRolloutRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateServiceRolloutResponse
     *
     * @param string                      $ClusterId
     * @param string                      $ServiceName
     * @param CreateServiceRolloutRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return CreateServiceRolloutResponse
     */
    public function createServiceRolloutWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->batch) {
            @$body['Batch'] = $request->batch;
        }

        if (null !== $request->partition) {
            @$body['Partition'] = $request->partition;
        }

        if (null !== $request->paused) {
            @$body['Paused'] = $request->paused;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateServiceRollout',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ServiceName) . '/rollout',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateServiceRolloutResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a service update plan.
     *
     * @remarks
     * ## Request description
     * - **Mutually exclusive policies**: You can choose only one of the Partition (partition-based rollout) and Batch (batch-based rollout) policies. You cannot use both at the same time.
     * - **Rate limit**: Up to 100 requests per second.
     * - **Authorization**: You must have the eas:CreateServiceRollout permission to call this operation.
     * - **Resource ARN**: acs:eas:{#regionId}:{#accountId}:service/{#ServiceName}.
     * - **Pause rollout**: You can pause the rollout process by setting the Paused parameter to true. You can then resume or cancel the rollout by calling the UpdateServiceRollout operation.
     * - **Monitoring and rollback**: Continuously monitor service metrics during the rollout to promptly identify and resolve issues. To roll back, adjust the Partition value or delete the rollout policy.
     *
     * @param request - CreateServiceRolloutRequest
     *
     * @returns CreateServiceRolloutResponse
     *
     * @param string                      $ClusterId
     * @param string                      $ServiceName
     * @param CreateServiceRolloutRequest $request
     *
     * @return CreateServiceRolloutResponse
     */
    public function createServiceRollout($ClusterId, $ServiceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createServiceRolloutWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime);
    }

    /**
     * Creates a virtual resource group.
     *
     * @param request - CreateVirtualResourceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateVirtualResourceResponse
     *
     * @param CreateVirtualResourceRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return CreateVirtualResourceResponse
     */
    public function createVirtualResourceWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->disableSpotProtectionPeriod) {
            @$body['DisableSpotProtectionPeriod'] = $request->disableSpotProtectionPeriod;
        }

        if (null !== $request->resources) {
            @$body['Resources'] = $request->resources;
        }

        if (null !== $request->virtualResourceName) {
            @$body['VirtualResourceName'] = $request->virtualResourceName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateVirtualResource',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/virtualresources',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateVirtualResourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a virtual resource group.
     *
     * @param request - CreateVirtualResourceRequest
     *
     * @returns CreateVirtualResourceResponse
     *
     * @param CreateVirtualResourceRequest $request
     *
     * @return CreateVirtualResourceResponse
     */
    public function createVirtualResource($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createVirtualResourceWithOptions($request, $headers, $runtime);
    }

    /**
     * Removes access permissions for a gateway. The removed IP address ranges no longer have access to the gateway.
     *
     * @param tmpReq - DeleteAclPolicyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteAclPolicyResponse
     *
     * @param string                 $ClusterId
     * @param string                 $GatewayId
     * @param DeleteAclPolicyRequest $tmpReq
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return DeleteAclPolicyResponse
     */
    public function deleteAclPolicyWithOptions($ClusterId, $GatewayId, $tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new DeleteAclPolicyShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->aclPolicyList) {
            $request->aclPolicyListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->aclPolicyList, 'AclPolicyList', 'json');
        }

        $query = [];
        if (null !== $request->aclPolicyListShrink) {
            @$query['AclPolicyList'] = $request->aclPolicyListShrink;
        }

        if (null !== $request->vpcId) {
            @$query['VpcId'] = $request->vpcId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteAclPolicy',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/gateways/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($GatewayId) . '/acl_policy',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteAclPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Removes access permissions for a gateway. The removed IP address ranges no longer have access to the gateway.
     *
     * @param request - DeleteAclPolicyRequest
     *
     * @returns DeleteAclPolicyResponse
     *
     * @param string                 $ClusterId
     * @param string                 $GatewayId
     * @param DeleteAclPolicyRequest $request
     *
     * @return DeleteAclPolicyResponse
     */
    public function deleteAclPolicy($ClusterId, $GatewayId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteAclPolicyWithOptions($ClusterId, $GatewayId, $request, $headers, $runtime);
    }

    /**
     * Deletes a specified stress testing task.
     *
     * @param request - DeleteBenchmarkTaskRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteBenchmarkTaskResponse
     *
     * @param string                     $ClusterId
     * @param string                     $TaskName
     * @param DeleteBenchmarkTaskRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return DeleteBenchmarkTaskResponse
     */
    public function deleteBenchmarkTaskWithOptions($ClusterId, $TaskName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteBenchmarkTask',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/benchmark-tasks/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($TaskName) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteBenchmarkTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a specified stress testing task.
     *
     * @param request - DeleteBenchmarkTaskRequest
     *
     * @returns DeleteBenchmarkTaskResponse
     *
     * @param string                     $ClusterId
     * @param string                     $TaskName
     * @param DeleteBenchmarkTaskRequest $request
     *
     * @return DeleteBenchmarkTaskResponse
     */
    public function deleteBenchmarkTask($ClusterId, $TaskName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteBenchmarkTaskWithOptions($ClusterId, $TaskName, $request, $headers, $runtime);
    }

    /**
     * Deletes a single dynamic parameter for a specified service.
     *
     * @remarks
     * ## Request description
     * This operation deletes a specific configuration item by specifying the cluster ID, configuration type, service name, and configuration item name. Ensure that the parameter values are accurate to prevent the accidental deletion of important configurations.
     *
     * @param request - DeleteConfigRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteConfigResponse
     *
     * @param string              $ClusterId
     * @param string              $ConfigType
     * @param string              $Name
     * @param string              $ConfigKey
     * @param DeleteConfigRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return DeleteConfigResponse
     */
    public function deleteConfigWithOptions($ClusterId, $ConfigType, $Name, $ConfigKey, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteConfig',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/configs/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ConfigType) . '/' . Url::percentEncode($Name) . '/' . Url::percentEncode($ConfigKey) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a single dynamic parameter for a specified service.
     *
     * @remarks
     * ## Request description
     * This operation deletes a specific configuration item by specifying the cluster ID, configuration type, service name, and configuration item name. Ensure that the parameter values are accurate to prevent the accidental deletion of important configurations.
     *
     * @param request - DeleteConfigRequest
     *
     * @returns DeleteConfigResponse
     *
     * @param string              $ClusterId
     * @param string              $ConfigType
     * @param string              $Name
     * @param string              $ConfigKey
     * @param DeleteConfigRequest $request
     *
     * @return DeleteConfigResponse
     */
    public function deleteConfig($ClusterId, $ConfigType, $Name, $ConfigKey, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteConfigWithOptions($ClusterId, $ConfigType, $Name, $ConfigKey, $request, $headers, $runtime);
    }

    /**
     * Deletes a fault injection task.
     *
     * @remarks
     * *Before you call this operation, make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/144261.html) of Elastic Algorithm Service (EAS).**
     *
     * @param request - DeleteFaultInjectionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteFaultInjectionResponse
     *
     * @param string                      $ClusterId
     * @param string                      $ServiceName
     * @param string                      $InstanceName
     * @param string                      $FaultType
     * @param DeleteFaultInjectionRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return DeleteFaultInjectionResponse
     */
    public function deleteFaultInjectionWithOptions($ClusterId, $ServiceName, $InstanceName, $FaultType, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteFaultInjection',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ServiceName) . '/instances/' . Url::percentEncode($InstanceName) . '/faults/' . Url::percentEncode($FaultType) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteFaultInjectionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a fault injection task.
     *
     * @remarks
     * *Before you call this operation, make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/144261.html) of Elastic Algorithm Service (EAS).**
     *
     * @param request - DeleteFaultInjectionRequest
     *
     * @returns DeleteFaultInjectionResponse
     *
     * @param string                      $ClusterId
     * @param string                      $ServiceName
     * @param string                      $InstanceName
     * @param string                      $FaultType
     * @param DeleteFaultInjectionRequest $request
     *
     * @return DeleteFaultInjectionResponse
     */
    public function deleteFaultInjection($ClusterId, $ServiceName, $InstanceName, $FaultType, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteFaultInjectionWithOptions($ClusterId, $ServiceName, $InstanceName, $FaultType, $request, $headers, $runtime);
    }

    /**
     * Deletes a private gateway.
     *
     * @param request - DeleteGatewayRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteGatewayResponse
     *
     * @param string               $ClusterId
     * @param string               $GatewayId
     * @param DeleteGatewayRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return DeleteGatewayResponse
     */
    public function deleteGatewayWithOptions($ClusterId, $GatewayId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteGateway',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/gateways/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($GatewayId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteGatewayResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a private gateway.
     *
     * @param request - DeleteGatewayRequest
     *
     * @returns DeleteGatewayResponse
     *
     * @param string               $ClusterId
     * @param string               $GatewayId
     * @param DeleteGatewayRequest $request
     *
     * @return DeleteGatewayResponse
     */
    public function deleteGateway($ClusterId, $GatewayId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteGatewayWithOptions($ClusterId, $GatewayId, $request, $headers, $runtime);
    }

    /**
     * Deletes an internal endpoint of a private gateway.
     *
     * @param request - DeleteGatewayIntranetLinkedVpcRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteGatewayIntranetLinkedVpcResponse
     *
     * @param string                                $ClusterId
     * @param string                                $GatewayId
     * @param DeleteGatewayIntranetLinkedVpcRequest $request
     * @param string[]                              $headers
     * @param RuntimeOptions                        $runtime
     *
     * @return DeleteGatewayIntranetLinkedVpcResponse
     */
    public function deleteGatewayIntranetLinkedVpcWithOptions($ClusterId, $GatewayId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->vSwitchId) {
            @$query['VSwitchId'] = $request->vSwitchId;
        }

        if (null !== $request->vpcId) {
            @$query['VpcId'] = $request->vpcId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteGatewayIntranetLinkedVpc',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/gateways/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($GatewayId) . '/intranet_endpoint_linked_vpc',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteGatewayIntranetLinkedVpcResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an internal endpoint of a private gateway.
     *
     * @param request - DeleteGatewayIntranetLinkedVpcRequest
     *
     * @returns DeleteGatewayIntranetLinkedVpcResponse
     *
     * @param string                                $ClusterId
     * @param string                                $GatewayId
     * @param DeleteGatewayIntranetLinkedVpcRequest $request
     *
     * @return DeleteGatewayIntranetLinkedVpcResponse
     */
    public function deleteGatewayIntranetLinkedVpc($ClusterId, $GatewayId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteGatewayIntranetLinkedVpcWithOptions($ClusterId, $GatewayId, $request, $headers, $runtime);
    }

    /**
     * Deletes a VPC peering connection from an internal endpoint of a gateway.
     *
     * @param tmpReq - DeleteGatewayIntranetLinkedVpcPeerRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteGatewayIntranetLinkedVpcPeerResponse
     *
     * @param string                                    $ClusterId
     * @param string                                    $GatewayId
     * @param DeleteGatewayIntranetLinkedVpcPeerRequest $tmpReq
     * @param string[]                                  $headers
     * @param RuntimeOptions                            $runtime
     *
     * @return DeleteGatewayIntranetLinkedVpcPeerResponse
     */
    public function deleteGatewayIntranetLinkedVpcPeerWithOptions($ClusterId, $GatewayId, $tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new DeleteGatewayIntranetLinkedVpcPeerShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->peerVpcs) {
            $request->peerVpcsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->peerVpcs, 'PeerVpcs', 'json');
        }

        $query = [];
        if (null !== $request->peerVpcsShrink) {
            @$query['PeerVpcs'] = $request->peerVpcsShrink;
        }

        if (null !== $request->vpcId) {
            @$query['VpcId'] = $request->vpcId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteGatewayIntranetLinkedVpcPeer',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/gateways/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($GatewayId) . '/intranet_endpoint_linked_vpc_peer',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteGatewayIntranetLinkedVpcPeerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a VPC peering connection from an internal endpoint of a gateway.
     *
     * @param request - DeleteGatewayIntranetLinkedVpcPeerRequest
     *
     * @returns DeleteGatewayIntranetLinkedVpcPeerResponse
     *
     * @param string                                    $ClusterId
     * @param string                                    $GatewayId
     * @param DeleteGatewayIntranetLinkedVpcPeerRequest $request
     *
     * @return DeleteGatewayIntranetLinkedVpcPeerResponse
     */
    public function deleteGatewayIntranetLinkedVpcPeer($ClusterId, $GatewayId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteGatewayIntranetLinkedVpcPeerWithOptions($ClusterId, $GatewayId, $request, $headers, $runtime);
    }

    /**
     * Deletes gateway labels.
     *
     * @remarks
     * *Before you call this operation, make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/144261.html) of EAS.**
     *
     * @param tmpReq - DeleteGatewayLabelRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteGatewayLabelResponse
     *
     * @param string                    $ClusterId
     * @param string                    $GatewayId
     * @param DeleteGatewayLabelRequest $tmpReq
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return DeleteGatewayLabelResponse
     */
    public function deleteGatewayLabelWithOptions($ClusterId, $GatewayId, $tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new DeleteGatewayLabelShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->labelKeys) {
            $request->labelKeysShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->labelKeys, 'LabelKeys', 'json');
        }

        $query = [];
        if (null !== $request->labelKeysShrink) {
            @$query['LabelKeys'] = $request->labelKeysShrink;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteGatewayLabel',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/gateways/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($GatewayId) . '/label',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteGatewayLabelResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes gateway labels.
     *
     * @remarks
     * *Before you call this operation, make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/144261.html) of EAS.**
     *
     * @param request - DeleteGatewayLabelRequest
     *
     * @returns DeleteGatewayLabelResponse
     *
     * @param string                    $ClusterId
     * @param string                    $GatewayId
     * @param DeleteGatewayLabelRequest $request
     *
     * @return DeleteGatewayLabelResponse
     */
    public function deleteGatewayLabel($ClusterId, $GatewayId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteGatewayLabelWithOptions($ClusterId, $GatewayId, $request, $headers, $runtime);
    }

    /**
     * Deletes a service group.
     *
     * @param request - DeleteGroupRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteGroupResponse
     *
     * @param string             $ClusterId
     * @param string             $GroupName
     * @param DeleteGroupRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return DeleteGroupResponse
     */
    public function deleteGroupWithOptions($ClusterId, $GroupName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cascadeDelete) {
            @$query['CascadeDelete'] = $request->cascadeDelete;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteGroup',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/groups/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($GroupName) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a service group.
     *
     * @param request - DeleteGroupRequest
     *
     * @returns DeleteGroupResponse
     *
     * @param string             $ClusterId
     * @param string             $GroupName
     * @param DeleteGroupRequest $request
     *
     * @return DeleteGroupResponse
     */
    public function deleteGroup($ClusterId, $GroupName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteGroupWithOptions($ClusterId, $GroupName, $request, $headers, $runtime);
    }

    /**
     * Deletes an existing resource group. A resource group can be deleted only when it contains no task services or resource instances.
     *
     * @param request - DeleteResourceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteResourceResponse
     *
     * @param string                $ClusterId
     * @param string                $ResourceId
     * @param DeleteResourceRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return DeleteResourceResponse
     */
    public function deleteResourceWithOptions($ClusterId, $ResourceId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteResource',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/resources/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ResourceId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteResourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an existing resource group. A resource group can be deleted only when it contains no task services or resource instances.
     *
     * @param request - DeleteResourceRequest
     *
     * @returns DeleteResourceResponse
     *
     * @param string                $ClusterId
     * @param string                $ResourceId
     * @param DeleteResourceRequest $request
     *
     * @return DeleteResourceResponse
     */
    public function deleteResource($ClusterId, $ResourceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteResourceWithOptions($ClusterId, $ResourceId, $request, $headers, $runtime);
    }

    /**
     * Disables the virtual private cloud (VPC) direct connection feature for a dedicated resource group.
     *
     * @param request - DeleteResourceDLinkRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteResourceDLinkResponse
     *
     * @param string                     $ClusterId
     * @param string                     $ResourceId
     * @param DeleteResourceDLinkRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return DeleteResourceDLinkResponse
     */
    public function deleteResourceDLinkWithOptions($ClusterId, $ResourceId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteResourceDLink',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/resources/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ResourceId) . '/dlink',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteResourceDLinkResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables the virtual private cloud (VPC) direct connection feature for a dedicated resource group.
     *
     * @param request - DeleteResourceDLinkRequest
     *
     * @returns DeleteResourceDLinkResponse
     *
     * @param string                     $ClusterId
     * @param string                     $ResourceId
     * @param DeleteResourceDLinkRequest $request
     *
     * @return DeleteResourceDLinkResponse
     */
    public function deleteResourceDLink($ClusterId, $ResourceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteResourceDLinkWithOptions($ClusterId, $ResourceId, $request, $headers, $runtime);
    }

    /**
     * Deletes instance tags from a resource group.
     *
     * @param tmpReq - DeleteResourceInstanceLabelRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteResourceInstanceLabelResponse
     *
     * @param string                             $ClusterId
     * @param string                             $ResourceId
     * @param DeleteResourceInstanceLabelRequest $tmpReq
     * @param string[]                           $headers
     * @param RuntimeOptions                     $runtime
     *
     * @return DeleteResourceInstanceLabelResponse
     */
    public function deleteResourceInstanceLabelWithOptions($ClusterId, $ResourceId, $tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new DeleteResourceInstanceLabelShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->instanceIds) {
            $request->instanceIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->instanceIds, 'InstanceIds', 'simple');
        }

        if (null !== $tmpReq->keys) {
            $request->keysShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->keys, 'Keys', 'simple');
        }

        if (null !== $tmpReq->labelKeys) {
            $request->labelKeysShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->labelKeys, 'LabelKeys', 'json');
        }

        $query = [];
        if (null !== $request->allInstances) {
            @$query['AllInstances'] = $request->allInstances;
        }

        if (null !== $request->instanceIdsShrink) {
            @$query['InstanceIds'] = $request->instanceIdsShrink;
        }

        if (null !== $request->keysShrink) {
            @$query['Keys'] = $request->keysShrink;
        }

        if (null !== $request->labelKeysShrink) {
            @$query['LabelKeys'] = $request->labelKeysShrink;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteResourceInstanceLabel',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/resources/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ResourceId) . '/label',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteResourceInstanceLabelResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes instance tags from a resource group.
     *
     * @param request - DeleteResourceInstanceLabelRequest
     *
     * @returns DeleteResourceInstanceLabelResponse
     *
     * @param string                             $ClusterId
     * @param string                             $ResourceId
     * @param DeleteResourceInstanceLabelRequest $request
     *
     * @return DeleteResourceInstanceLabelResponse
     */
    public function deleteResourceInstanceLabel($ClusterId, $ResourceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteResourceInstanceLabelWithOptions($ClusterId, $ResourceId, $request, $headers, $runtime);
    }

    /**
     * Deletes instances in a dedicated resource group. You can delete only pay-as-you-go instances as a regular user.
     *
     * @param request - DeleteResourceInstancesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteResourceInstancesResponse
     *
     * @param string                         $ClusterId
     * @param string                         $ResourceId
     * @param DeleteResourceInstancesRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return DeleteResourceInstancesResponse
     */
    public function deleteResourceInstancesWithOptions($ClusterId, $ResourceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->allFailed) {
            @$query['AllFailed'] = $request->allFailed;
        }

        if (null !== $request->instanceList) {
            @$query['InstanceList'] = $request->instanceList;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteResourceInstances',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/resources/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ResourceId) . '/instances',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteResourceInstancesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes instances in a dedicated resource group. You can delete only pay-as-you-go instances as a regular user.
     *
     * @param request - DeleteResourceInstancesRequest
     *
     * @returns DeleteResourceInstancesResponse
     *
     * @param string                         $ClusterId
     * @param string                         $ResourceId
     * @param DeleteResourceInstancesRequest $request
     *
     * @return DeleteResourceInstancesResponse
     */
    public function deleteResourceInstances($ClusterId, $ResourceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteResourceInstancesWithOptions($ClusterId, $ResourceId, $request, $headers, $runtime);
    }

    /**
     * Disables the Simple Log Service (SLS) log delivery feature for a dedicated resource group.
     *
     * @param request - DeleteResourceLogRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteResourceLogResponse
     *
     * @param string                   $ClusterId
     * @param string                   $ResourceId
     * @param DeleteResourceLogRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return DeleteResourceLogResponse
     */
    public function deleteResourceLogWithOptions($ClusterId, $ResourceId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteResourceLog',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/resources/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ResourceId) . '/log',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteResourceLogResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables the Simple Log Service (SLS) log delivery feature for a dedicated resource group.
     *
     * @param request - DeleteResourceLogRequest
     *
     * @returns DeleteResourceLogResponse
     *
     * @param string                   $ClusterId
     * @param string                   $ResourceId
     * @param DeleteResourceLogRequest $request
     *
     * @return DeleteResourceLogResponse
     */
    public function deleteResourceLog($ClusterId, $ResourceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteResourceLogWithOptions($ClusterId, $ResourceId, $request, $headers, $runtime);
    }

    /**
     * Deletes a specified service.
     *
     * @param request - DeleteServiceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteServiceResponse
     *
     * @param string               $ClusterId
     * @param string               $ServiceName
     * @param DeleteServiceRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return DeleteServiceResponse
     */
    public function deleteServiceWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteService',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ServiceName) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a specified service.
     *
     * @param request - DeleteServiceRequest
     *
     * @returns DeleteServiceResponse
     *
     * @param string               $ClusterId
     * @param string               $ServiceName
     * @param DeleteServiceRequest $request
     *
     * @return DeleteServiceResponse
     */
    public function deleteService($ClusterId, $ServiceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteServiceWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime);
    }

    /**
     * Deletes the existing Autoscaler controller and disables the Autoscaler feature for a service.
     *
     * @param request - DeleteServiceAutoScalerRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteServiceAutoScalerResponse
     *
     * @param string                         $ClusterId
     * @param string                         $ServiceName
     * @param DeleteServiceAutoScalerRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return DeleteServiceAutoScalerResponse
     */
    public function deleteServiceAutoScalerWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteServiceAutoScaler',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ServiceName) . '/autoscaler',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteServiceAutoScalerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes the existing Autoscaler controller and disables the Autoscaler feature for a service.
     *
     * @param request - DeleteServiceAutoScalerRequest
     *
     * @returns DeleteServiceAutoScalerResponse
     *
     * @param string                         $ClusterId
     * @param string                         $ServiceName
     * @param DeleteServiceAutoScalerRequest $request
     *
     * @return DeleteServiceAutoScalerResponse
     */
    public function deleteServiceAutoScaler($ClusterId, $ServiceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteServiceAutoScalerWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime);
    }

    /**
     * Disables the Cronscaler feature for a service.
     *
     * @param request - DeleteServiceCronScalerRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteServiceCronScalerResponse
     *
     * @param string                         $ClusterId
     * @param string                         $ServiceName
     * @param DeleteServiceCronScalerRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return DeleteServiceCronScalerResponse
     */
    public function deleteServiceCronScalerWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteServiceCronScaler',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ServiceName) . '/cronscaler',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteServiceCronScalerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables the Cronscaler feature for a service.
     *
     * @param request - DeleteServiceCronScalerRequest
     *
     * @returns DeleteServiceCronScalerResponse
     *
     * @param string                         $ClusterId
     * @param string                         $ServiceName
     * @param DeleteServiceCronScalerRequest $request
     *
     * @return DeleteServiceCronScalerResponse
     */
    public function deleteServiceCronScaler($ClusterId, $ServiceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteServiceCronScalerWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime);
    }

    /**
     * Restarts specified instances of a service.
     *
     * @remarks
     * *Before you call this operation, make sure that you understand the billing methods and&#x20;**[**pricing**](https://help.aliyun.com/document_detail/144261.html)**&#x20;of Elastic Algorithm Service (EAS).**
     *
     * @param request - DeleteServiceInstancesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteServiceInstancesResponse
     *
     * @param string                        $ClusterId
     * @param string                        $ServiceName
     * @param DeleteServiceInstancesRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return DeleteServiceInstancesResponse
     */
    public function deleteServiceInstancesWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->container) {
            @$query['Container'] = $request->container;
        }

        if (null !== $request->instanceList) {
            @$query['InstanceList'] = $request->instanceList;
        }

        if (null !== $request->isReplica) {
            @$query['IsReplica'] = $request->isReplica;
        }

        if (null !== $request->softRestart) {
            @$query['SoftRestart'] = $request->softRestart;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteServiceInstances',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ServiceName) . '/instances',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteServiceInstancesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Restarts specified instances of a service.
     *
     * @remarks
     * *Before you call this operation, make sure that you understand the billing methods and&#x20;**[**pricing**](https://help.aliyun.com/document_detail/144261.html)**&#x20;of Elastic Algorithm Service (EAS).**
     *
     * @param request - DeleteServiceInstancesRequest
     *
     * @returns DeleteServiceInstancesResponse
     *
     * @param string                        $ClusterId
     * @param string                        $ServiceName
     * @param DeleteServiceInstancesRequest $request
     *
     * @return DeleteServiceInstancesResponse
     */
    public function deleteServiceInstances($ClusterId, $ServiceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteServiceInstancesWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime);
    }

    /**
     * Deletes a service label.
     *
     * @param tmpReq - DeleteServiceLabelRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteServiceLabelResponse
     *
     * @param string                    $ClusterId
     * @param string                    $ServiceName
     * @param DeleteServiceLabelRequest $tmpReq
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return DeleteServiceLabelResponse
     */
    public function deleteServiceLabelWithOptions($ClusterId, $ServiceName, $tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new DeleteServiceLabelShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->keys) {
            $request->keysShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->keys, 'Keys', 'simple');
        }

        if (null !== $tmpReq->labelKeys) {
            $request->labelKeysShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->labelKeys, 'LabelKeys', 'json');
        }

        $query = [];
        if (null !== $request->keysShrink) {
            @$query['Keys'] = $request->keysShrink;
        }

        if (null !== $request->labelKeysShrink) {
            @$query['LabelKeys'] = $request->labelKeysShrink;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteServiceLabel',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ServiceName) . '/label',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteServiceLabelResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a service label.
     *
     * @param request - DeleteServiceLabelRequest
     *
     * @returns DeleteServiceLabelResponse
     *
     * @param string                    $ClusterId
     * @param string                    $ServiceName
     * @param DeleteServiceLabelRequest $request
     *
     * @return DeleteServiceLabelResponse
     */
    public function deleteServiceLabel($ClusterId, $ServiceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteServiceLabelWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime);
    }

    /**
     * Disables the traffic mirroring feature for a service.
     *
     * @param request - DeleteServiceMirrorRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteServiceMirrorResponse
     *
     * @param string                     $ClusterId
     * @param string                     $ServiceName
     * @param DeleteServiceMirrorRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return DeleteServiceMirrorResponse
     */
    public function deleteServiceMirrorWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteServiceMirror',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ServiceName) . '/mirror',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteServiceMirrorResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables the traffic mirroring feature for a service.
     *
     * @param request - DeleteServiceMirrorRequest
     *
     * @returns DeleteServiceMirrorResponse
     *
     * @param string                     $ClusterId
     * @param string                     $ServiceName
     * @param DeleteServiceMirrorRequest $request
     *
     * @return DeleteServiceMirrorResponse
     */
    public function deleteServiceMirror($ClusterId, $ServiceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteServiceMirrorWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime);
    }

    /**
     * Deletes a service update plan.
     *
     * @remarks
     * Deletes the update plan for a specified service.
     *
     * @param request - DeleteServiceRolloutRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteServiceRolloutResponse
     *
     * @param string                      $ClusterId
     * @param string                      $ServiceName
     * @param DeleteServiceRolloutRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return DeleteServiceRolloutResponse
     */
    public function deleteServiceRolloutWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteServiceRollout',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ServiceName) . '/rollout',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteServiceRolloutResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a service update plan.
     *
     * @remarks
     * Deletes the update plan for a specified service.
     *
     * @param request - DeleteServiceRolloutRequest
     *
     * @returns DeleteServiceRolloutResponse
     *
     * @param string                      $ClusterId
     * @param string                      $ServiceName
     * @param DeleteServiceRolloutRequest $request
     *
     * @return DeleteServiceRolloutResponse
     */
    public function deleteServiceRollout($ClusterId, $ServiceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteServiceRolloutWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime);
    }

    /**
     * Deletes an existing virtual resource group. You can delete a virtual resource group only when it contains no service tasks.
     *
     * @param request - DeleteVirtualResourceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteVirtualResourceResponse
     *
     * @param string                       $ClusterId
     * @param string                       $VirtualResourceId
     * @param DeleteVirtualResourceRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return DeleteVirtualResourceResponse
     */
    public function deleteVirtualResourceWithOptions($ClusterId, $VirtualResourceId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteVirtualResource',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/virtualresources/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($VirtualResourceId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteVirtualResourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an existing virtual resource group. You can delete a virtual resource group only when it contains no service tasks.
     *
     * @param request - DeleteVirtualResourceRequest
     *
     * @returns DeleteVirtualResourceResponse
     *
     * @param string                       $ClusterId
     * @param string                       $VirtualResourceId
     * @param DeleteVirtualResourceRequest $request
     *
     * @return DeleteVirtualResourceResponse
     */
    public function deleteVirtualResource($ClusterId, $VirtualResourceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteVirtualResourceWithOptions($ClusterId, $VirtualResourceId, $request, $headers, $runtime);
    }

    /**
     * Queries the details of an artifact.
     *
     * @param request - DescribeArtifactRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeArtifactResponse
     *
     * @param string                  $ClusterId
     * @param string                  $ArtifactName
     * @param DescribeArtifactRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return DescribeArtifactResponse
     */
    public function describeArtifactWithOptions($ClusterId, $ArtifactName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DescribeArtifact',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/artifacts/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ArtifactName) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DescribeArtifactResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of an artifact.
     *
     * @param request - DescribeArtifactRequest
     *
     * @returns DescribeArtifactResponse
     *
     * @param string                  $ClusterId
     * @param string                  $ArtifactName
     * @param DescribeArtifactRequest $request
     *
     * @return DescribeArtifactResponse
     */
    public function describeArtifact($ClusterId, $ArtifactName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->describeArtifactWithOptions($ClusterId, $ArtifactName, $request, $headers, $runtime);
    }

    /**
     * Retrieves the detailed configuration of a specified stress testing task.
     *
     * @param request - DescribeBenchmarkTaskRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeBenchmarkTaskResponse
     *
     * @param string                       $ClusterId
     * @param string                       $TaskName
     * @param DescribeBenchmarkTaskRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return DescribeBenchmarkTaskResponse
     */
    public function describeBenchmarkTaskWithOptions($ClusterId, $TaskName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DescribeBenchmarkTask',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/benchmark-tasks/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($TaskName) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DescribeBenchmarkTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the detailed configuration of a specified stress testing task.
     *
     * @param request - DescribeBenchmarkTaskRequest
     *
     * @returns DescribeBenchmarkTaskResponse
     *
     * @param string                       $ClusterId
     * @param string                       $TaskName
     * @param DescribeBenchmarkTaskRequest $request
     *
     * @return DescribeBenchmarkTaskResponse
     */
    public function describeBenchmarkTask($ClusterId, $TaskName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->describeBenchmarkTaskWithOptions($ClusterId, $TaskName, $request, $headers, $runtime);
    }

    /**
     * Retrieves the report of a specified stress testing task.
     *
     * @param request - DescribeBenchmarkTaskReportRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeBenchmarkTaskReportResponse
     *
     * @param string                             $ClusterId
     * @param string                             $TaskName
     * @param DescribeBenchmarkTaskReportRequest $request
     * @param string[]                           $headers
     * @param RuntimeOptions                     $runtime
     *
     * @return DescribeBenchmarkTaskReportResponse
     */
    public function describeBenchmarkTaskReportWithOptions($ClusterId, $TaskName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->reportType) {
            @$query['ReportType'] = $request->reportType;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeBenchmarkTaskReport',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/benchmark-tasks/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($TaskName) . '/report',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DescribeBenchmarkTaskReportResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the report of a specified stress testing task.
     *
     * @param request - DescribeBenchmarkTaskReportRequest
     *
     * @returns DescribeBenchmarkTaskReportResponse
     *
     * @param string                             $ClusterId
     * @param string                             $TaskName
     * @param DescribeBenchmarkTaskReportRequest $request
     *
     * @return DescribeBenchmarkTaskReportResponse
     */
    public function describeBenchmarkTaskReport($ClusterId, $TaskName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->describeBenchmarkTaskReportWithOptions($ClusterId, $TaskName, $request, $headers, $runtime);
    }

    /**
     * Queries the details of a private gateway.
     *
     * @param request - DescribeGatewayRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeGatewayResponse
     *
     * @param string                 $ClusterId
     * @param string                 $GatewayId
     * @param DescribeGatewayRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return DescribeGatewayResponse
     */
    public function describeGatewayWithOptions($ClusterId, $GatewayId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DescribeGateway',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/gateways/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($GatewayId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DescribeGatewayResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a private gateway.
     *
     * @param request - DescribeGatewayRequest
     *
     * @returns DescribeGatewayResponse
     *
     * @param string                 $ClusterId
     * @param string                 $GatewayId
     * @param DescribeGatewayRequest $request
     *
     * @return DescribeGatewayResponse
     */
    public function describeGateway($ClusterId, $GatewayId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->describeGatewayWithOptions($ClusterId, $GatewayId, $request, $headers, $runtime);
    }

    /**
     * Queries the information about a service group.
     *
     * @param request - DescribeGroupRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeGroupResponse
     *
     * @param string               $ClusterId
     * @param string               $GroupName
     * @param DescribeGroupRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return DescribeGroupResponse
     */
    public function describeGroupWithOptions($ClusterId, $GroupName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DescribeGroup',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/groups/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($GroupName) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DescribeGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the information about a service group.
     *
     * @param request - DescribeGroupRequest
     *
     * @returns DescribeGroupResponse
     *
     * @param string               $ClusterId
     * @param string               $GroupName
     * @param DescribeGroupRequest $request
     *
     * @return DescribeGroupResponse
     */
    public function describeGroup($ClusterId, $GroupName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->describeGroupWithOptions($ClusterId, $GroupName, $request, $headers, $runtime);
    }

    /**
     * Retrieves a list of group endpoints.
     *
     * @param request - DescribeGroupEndpointsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeGroupEndpointsResponse
     *
     * @param string                        $ClusterId
     * @param string                        $GroupName
     * @param DescribeGroupEndpointsRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return DescribeGroupEndpointsResponse
     */
    public function describeGroupEndpointsWithOptions($ClusterId, $GroupName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DescribeGroupEndpoints',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/groups/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($GroupName) . '/endpoints',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DescribeGroupEndpointsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of group endpoints.
     *
     * @param request - DescribeGroupEndpointsRequest
     *
     * @returns DescribeGroupEndpointsResponse
     *
     * @param string                        $ClusterId
     * @param string                        $GroupName
     * @param DescribeGroupEndpointsRequest $request
     *
     * @return DescribeGroupEndpointsResponse
     */
    public function describeGroupEndpoints($ClusterId, $GroupName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->describeGroupEndpointsWithOptions($ClusterId, $GroupName, $request, $headers, $runtime);
    }

    /**
     * Returns a list of available machine specifications.
     *
     * @param tmpReq - DescribeMachineSpecRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeMachineSpecResponse
     *
     * @param DescribeMachineSpecRequest $tmpReq
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return DescribeMachineSpecResponse
     */
    public function describeMachineSpecWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new DescribeMachineSpecShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->instanceTypes) {
            $request->instanceTypesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->instanceTypes, 'InstanceTypes', 'simple');
        }

        $query = [];
        if (null !== $request->chargeType) {
            @$query['ChargeType'] = $request->chargeType;
        }

        if (null !== $request->instanceTypesShrink) {
            @$query['InstanceTypes'] = $request->instanceTypesShrink;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeMachineSpec',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/public/instance_types',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DescribeMachineSpecResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Returns a list of available machine specifications.
     *
     * @param request - DescribeMachineSpecRequest
     *
     * @returns DescribeMachineSpecResponse
     *
     * @param DescribeMachineSpecRequest $request
     *
     * @return DescribeMachineSpecResponse
     */
    public function describeMachineSpec($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->describeMachineSpecWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries available regions.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeRegionsResponse
     *
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return DescribeRegionsResponse
     */
    public function describeRegionsWithOptions($headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DescribeRegions',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/regions',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DescribeRegionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries available regions.
     *
     * @returns DescribeRegionsResponse
     *
     * @return DescribeRegionsResponse
     */
    public function describeRegions()
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->describeRegionsWithOptions($headers, $runtime);
    }

    /**
     * Retrieves the details of a resource group.
     *
     * @param request - DescribeResourceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeResourceResponse
     *
     * @param string                  $ClusterId
     * @param string                  $ResourceId
     * @param DescribeResourceRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return DescribeResourceResponse
     */
    public function describeResourceWithOptions($ClusterId, $ResourceId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DescribeResource',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/resources/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ResourceId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DescribeResourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a resource group.
     *
     * @param request - DescribeResourceRequest
     *
     * @returns DescribeResourceResponse
     *
     * @param string                  $ClusterId
     * @param string                  $ResourceId
     * @param DescribeResourceRequest $request
     *
     * @return DescribeResourceResponse
     */
    public function describeResource($ClusterId, $ResourceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->describeResourceWithOptions($ClusterId, $ResourceId, $request, $headers, $runtime);
    }

    /**
     * Queries detailed configurations about a virtual private cloud (VPC) direct connection of a dedicated resource group.
     *
     * @param request - DescribeResourceDLinkRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeResourceDLinkResponse
     *
     * @param string                       $ClusterId
     * @param string                       $ResourceId
     * @param DescribeResourceDLinkRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return DescribeResourceDLinkResponse
     */
    public function describeResourceDLinkWithOptions($ClusterId, $ResourceId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DescribeResourceDLink',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/resources/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ResourceId) . '/dlink',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DescribeResourceDLinkResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries detailed configurations about a virtual private cloud (VPC) direct connection of a dedicated resource group.
     *
     * @param request - DescribeResourceDLinkRequest
     *
     * @returns DescribeResourceDLinkResponse
     *
     * @param string                       $ClusterId
     * @param string                       $ResourceId
     * @param DescribeResourceDLinkRequest $request
     *
     * @return DescribeResourceDLinkResponse
     */
    public function describeResourceDLink($ClusterId, $ResourceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->describeResourceDLinkWithOptions($ClusterId, $ResourceId, $request, $headers, $runtime);
    }

    /**
     * Queries the details about the LogShipper configurations of Log Service for a dedicated resource group.
     *
     * @param request - DescribeResourceLogRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeResourceLogResponse
     *
     * @param string                     $ClusterId
     * @param string                     $ResourceId
     * @param DescribeResourceLogRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return DescribeResourceLogResponse
     */
    public function describeResourceLogWithOptions($ClusterId, $ResourceId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DescribeResourceLog',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/resources/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ResourceId) . '/log',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DescribeResourceLogResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details about the LogShipper configurations of Log Service for a dedicated resource group.
     *
     * @param request - DescribeResourceLogRequest
     *
     * @returns DescribeResourceLogResponse
     *
     * @param string                     $ClusterId
     * @param string                     $ResourceId
     * @param DescribeResourceLogRequest $request
     *
     * @return DescribeResourceLogResponse
     */
    public function describeResourceLog($ClusterId, $ResourceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->describeResourceLogWithOptions($ClusterId, $ResourceId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the details of a specified service.
     *
     * @param request - DescribeServiceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeServiceResponse
     *
     * @param string                 $ClusterId
     * @param string                 $ServiceName
     * @param DescribeServiceRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return DescribeServiceResponse
     */
    public function describeServiceWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DescribeService',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ServiceName) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DescribeServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a specified service.
     *
     * @param request - DescribeServiceRequest
     *
     * @returns DescribeServiceResponse
     *
     * @param string                 $ClusterId
     * @param string                 $ServiceName
     * @param DescribeServiceRequest $request
     *
     * @return DescribeServiceResponse
     */
    public function describeService($ClusterId, $ServiceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->describeServiceWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime);
    }

    /**
     * Queries information about the Autoscaler configurations of a service.
     *
     * @param request - DescribeServiceAutoScalerRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeServiceAutoScalerResponse
     *
     * @param string                           $ClusterId
     * @param string                           $ServiceName
     * @param DescribeServiceAutoScalerRequest $request
     * @param string[]                         $headers
     * @param RuntimeOptions                   $runtime
     *
     * @return DescribeServiceAutoScalerResponse
     */
    public function describeServiceAutoScalerWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DescribeServiceAutoScaler',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ServiceName) . '/autoscaler',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DescribeServiceAutoScalerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries information about the Autoscaler configurations of a service.
     *
     * @param request - DescribeServiceAutoScalerRequest
     *
     * @returns DescribeServiceAutoScalerResponse
     *
     * @param string                           $ClusterId
     * @param string                           $ServiceName
     * @param DescribeServiceAutoScalerRequest $request
     *
     * @return DescribeServiceAutoScalerResponse
     */
    public function describeServiceAutoScaler($ClusterId, $ServiceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->describeServiceAutoScalerWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime);
    }

    /**
     * Queries the Cron Horizontal Pod Autoscaler (CronHPA) configurations of a service.
     *
     * @param request - DescribeServiceCronScalerRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeServiceCronScalerResponse
     *
     * @param string                           $ClusterId
     * @param string                           $ServiceName
     * @param DescribeServiceCronScalerRequest $request
     * @param string[]                         $headers
     * @param RuntimeOptions                   $runtime
     *
     * @return DescribeServiceCronScalerResponse
     */
    public function describeServiceCronScalerWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DescribeServiceCronScaler',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ServiceName) . '/cronscaler',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DescribeServiceCronScalerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the Cron Horizontal Pod Autoscaler (CronHPA) configurations of a service.
     *
     * @param request - DescribeServiceCronScalerRequest
     *
     * @returns DescribeServiceCronScalerResponse
     *
     * @param string                           $ClusterId
     * @param string                           $ServiceName
     * @param DescribeServiceCronScalerRequest $request
     *
     * @return DescribeServiceCronScalerResponse
     */
    public function describeServiceCronScaler($ClusterId, $ServiceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->describeServiceCronScalerWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime);
    }

    /**
     * Queries the diagnostics details of a service.
     *
     * @param request - DescribeServiceDiagnosisRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeServiceDiagnosisResponse
     *
     * @param string                          $ClusterId
     * @param string                          $ServiceName
     * @param DescribeServiceDiagnosisRequest $request
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return DescribeServiceDiagnosisResponse
     */
    public function describeServiceDiagnosisWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DescribeServiceDiagnosis',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ServiceName) . '/diagnosis',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DescribeServiceDiagnosisResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the diagnostics details of a service.
     *
     * @param request - DescribeServiceDiagnosisRequest
     *
     * @returns DescribeServiceDiagnosisResponse
     *
     * @param string                          $ClusterId
     * @param string                          $ServiceName
     * @param DescribeServiceDiagnosisRequest $request
     *
     * @return DescribeServiceDiagnosisResponse
     */
    public function describeServiceDiagnosis($ClusterId, $ServiceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->describeServiceDiagnosisWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime);
    }

    /**
     * Retrieves a list of service endpoints.
     *
     * @param request - DescribeServiceEndpointsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeServiceEndpointsResponse
     *
     * @param string                          $ClusterId
     * @param string                          $ServiceName
     * @param DescribeServiceEndpointsRequest $request
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return DescribeServiceEndpointsResponse
     */
    public function describeServiceEndpointsWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DescribeServiceEndpoints',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ServiceName) . '/endpoints',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DescribeServiceEndpointsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of service endpoints.
     *
     * @param request - DescribeServiceEndpointsRequest
     *
     * @returns DescribeServiceEndpointsResponse
     *
     * @param string                          $ClusterId
     * @param string                          $ServiceName
     * @param DescribeServiceEndpointsRequest $request
     *
     * @return DescribeServiceEndpointsResponse
     */
    public function describeServiceEndpoints($ClusterId, $ServiceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->describeServiceEndpointsWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime);
    }

    /**
     * Queries recent deployment events for a service.
     *
     * @param request - DescribeServiceEventRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeServiceEventResponse
     *
     * @param string                      $ClusterId
     * @param string                      $ServiceName
     * @param DescribeServiceEventRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return DescribeServiceEventResponse
     */
    public function describeServiceEventWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->eventType) {
            @$query['EventType'] = $request->eventType;
        }

        if (null !== $request->instanceName) {
            @$query['InstanceName'] = $request->instanceName;
        }

        if (null !== $request->pageNum) {
            @$query['PageNum'] = $request->pageNum;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeServiceEvent',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ServiceName) . '/events',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DescribeServiceEventResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries recent deployment events for a service.
     *
     * @param request - DescribeServiceEventRequest
     *
     * @returns DescribeServiceEventResponse
     *
     * @param string                      $ClusterId
     * @param string                      $ServiceName
     * @param DescribeServiceEventRequest $request
     *
     * @return DescribeServiceEventResponse
     */
    public function describeServiceEvent($ClusterId, $ServiceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->describeServiceEventWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime);
    }

    /**
     * Queries the diagnostics details of an instance that runs Elastic Algorithm Service (EAS).
     *
     * @param request - DescribeServiceInstanceDiagnosisRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeServiceInstanceDiagnosisResponse
     *
     * @param string                                  $ClusterId
     * @param string                                  $ServiceName
     * @param string                                  $InstanceName
     * @param DescribeServiceInstanceDiagnosisRequest $request
     * @param string[]                                $headers
     * @param RuntimeOptions                          $runtime
     *
     * @return DescribeServiceInstanceDiagnosisResponse
     */
    public function describeServiceInstanceDiagnosisWithOptions($ClusterId, $ServiceName, $InstanceName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DescribeServiceInstanceDiagnosis',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ServiceName) . '/instances/' . Url::percentEncode($InstanceName) . '/diagnosis',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DescribeServiceInstanceDiagnosisResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the diagnostics details of an instance that runs Elastic Algorithm Service (EAS).
     *
     * @param request - DescribeServiceInstanceDiagnosisRequest
     *
     * @returns DescribeServiceInstanceDiagnosisResponse
     *
     * @param string                                  $ClusterId
     * @param string                                  $ServiceName
     * @param string                                  $InstanceName
     * @param DescribeServiceInstanceDiagnosisRequest $request
     *
     * @return DescribeServiceInstanceDiagnosisResponse
     */
    public function describeServiceInstanceDiagnosis($ClusterId, $ServiceName, $InstanceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->describeServiceInstanceDiagnosisWithOptions($ClusterId, $ServiceName, $InstanceName, $request, $headers, $runtime);
    }

    /**
     * Queries the information about the logs of a service.
     *
     * @param request - DescribeServiceLogRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeServiceLogResponse
     *
     * @param string                    $ClusterId
     * @param string                    $ServiceName
     * @param DescribeServiceLogRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return DescribeServiceLogResponse
     */
    public function describeServiceLogWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->containerName) {
            @$query['ContainerName'] = $request->containerName;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->instanceName) {
            @$query['InstanceName'] = $request->instanceName;
        }

        if (null !== $request->ip) {
            @$query['Ip'] = $request->ip;
        }

        if (null !== $request->keyword) {
            @$query['Keyword'] = $request->keyword;
        }

        if (null !== $request->pageNum) {
            @$query['PageNum'] = $request->pageNum;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->previous) {
            @$query['Previous'] = $request->previous;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeServiceLog',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ServiceName) . '/logs',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DescribeServiceLogResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the information about the logs of a service.
     *
     * @param request - DescribeServiceLogRequest
     *
     * @returns DescribeServiceLogResponse
     *
     * @param string                    $ClusterId
     * @param string                    $ServiceName
     * @param DescribeServiceLogRequest $request
     *
     * @return DescribeServiceLogResponse
     */
    public function describeServiceLog($ClusterId, $ServiceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->describeServiceLogWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime);
    }

    /**
     * Queries details about the traffic mirroring settings of a service.
     *
     * @param request - DescribeServiceMirrorRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeServiceMirrorResponse
     *
     * @param string                       $ClusterId
     * @param string                       $ServiceName
     * @param DescribeServiceMirrorRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return DescribeServiceMirrorResponse
     */
    public function describeServiceMirrorWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DescribeServiceMirror',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ServiceName) . '/mirror',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DescribeServiceMirrorResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries details about the traffic mirroring settings of a service.
     *
     * @param request - DescribeServiceMirrorRequest
     *
     * @returns DescribeServiceMirrorResponse
     *
     * @param string                       $ClusterId
     * @param string                       $ServiceName
     * @param DescribeServiceMirrorRequest $request
     *
     * @return DescribeServiceMirrorResponse
     */
    public function describeServiceMirror($ClusterId, $ServiceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->describeServiceMirrorWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime);
    }

    /**
     * Queries the service rollout plan.
     *
     * @remarks
     * ## Request description
     * - This operation queries the rollout configuration and current execution status of a specific service.
     * - The returned information includes but is not limited to the specific parameters of the rollout and the current rollout progress.
     * - You must provide ClusterId and the service name ServiceName as path parameters in the request.
     * - Note that the request rate limit is up to 100 requests per second.
     * - If the service does not exist or no rollout is created, calling this operation returns an error.
     * - The returned status is the result of a real-time query and may change over time. Adjust the polling interval as needed.
     *
     * @param request - DescribeServiceRolloutRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeServiceRolloutResponse
     *
     * @param string                        $ClusterId
     * @param string                        $ServiceName
     * @param DescribeServiceRolloutRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return DescribeServiceRolloutResponse
     */
    public function describeServiceRolloutWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DescribeServiceRollout',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ServiceName) . '/rollout',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DescribeServiceRolloutResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the service rollout plan.
     *
     * @remarks
     * ## Request description
     * - This operation queries the rollout configuration and current execution status of a specific service.
     * - The returned information includes but is not limited to the specific parameters of the rollout and the current rollout progress.
     * - You must provide ClusterId and the service name ServiceName as path parameters in the request.
     * - Note that the request rate limit is up to 100 requests per second.
     * - If the service does not exist or no rollout is created, calling this operation returns an error.
     * - The returned status is the result of a real-time query and may change over time. Adjust the polling interval as needed.
     *
     * @param request - DescribeServiceRolloutRequest
     *
     * @returns DescribeServiceRolloutResponse
     *
     * @param string                        $ClusterId
     * @param string                        $ServiceName
     * @param DescribeServiceRolloutRequest $request
     *
     * @return DescribeServiceRolloutResponse
     */
    public function describeServiceRollout($ClusterId, $ServiceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->describeServiceRolloutWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime);
    }

    /**
     * Obtains the logon-free URL of the service.
     *
     * @param request - DescribeServiceSignedUrlRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeServiceSignedUrlResponse
     *
     * @param string                          $ClusterId
     * @param string                          $ServiceName
     * @param DescribeServiceSignedUrlRequest $request
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return DescribeServiceSignedUrlResponse
     */
    public function describeServiceSignedUrlWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->expire) {
            @$query['Expire'] = $request->expire;
        }

        if (null !== $request->internal) {
            @$query['Internal'] = $request->internal;
        }

        if (null !== $request->type) {
            @$query['Type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeServiceSignedUrl',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ServiceName) . '/signed_url',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DescribeServiceSignedUrlResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Obtains the logon-free URL of the service.
     *
     * @param request - DescribeServiceSignedUrlRequest
     *
     * @returns DescribeServiceSignedUrlResponse
     *
     * @param string                          $ClusterId
     * @param string                          $ServiceName
     * @param DescribeServiceSignedUrlRequest $request
     *
     * @return DescribeServiceSignedUrlResponse
     */
    public function describeServiceSignedUrl($ClusterId, $ServiceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->describeServiceSignedUrlWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime);
    }

    /**
     * Queries the historical prices of preemptible instances. For more information about preemptible instances, see Create and use preemptible instances.
     *
     * @param request - DescribeSpotDiscountHistoryRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSpotDiscountHistoryResponse
     *
     * @param DescribeSpotDiscountHistoryRequest $request
     * @param string[]                           $headers
     * @param RuntimeOptions                     $runtime
     *
     * @return DescribeSpotDiscountHistoryResponse
     */
    public function describeSpotDiscountHistoryWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceType) {
            @$query['InstanceType'] = $request->instanceType;
        }

        if (null !== $request->isProtect) {
            @$query['IsProtect'] = $request->isProtect;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeSpotDiscountHistory',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/public/spot_discount',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DescribeSpotDiscountHistoryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the historical prices of preemptible instances. For more information about preemptible instances, see Create and use preemptible instances.
     *
     * @param request - DescribeSpotDiscountHistoryRequest
     *
     * @returns DescribeSpotDiscountHistoryResponse
     *
     * @param DescribeSpotDiscountHistoryRequest $request
     *
     * @return DescribeSpotDiscountHistoryResponse
     */
    public function describeSpotDiscountHistory($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->describeSpotDiscountHistoryWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the details of a virtual resource group.
     *
     * @param request - DescribeVirtualResourceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeVirtualResourceResponse
     *
     * @param string                         $ClusterId
     * @param string                         $VirtualResourceId
     * @param DescribeVirtualResourceRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return DescribeVirtualResourceResponse
     */
    public function describeVirtualResourceWithOptions($ClusterId, $VirtualResourceId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DescribeVirtualResource',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/virtualresources/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($VirtualResourceId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DescribeVirtualResourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a virtual resource group.
     *
     * @param request - DescribeVirtualResourceRequest
     *
     * @returns DescribeVirtualResourceResponse
     *
     * @param string                         $ClusterId
     * @param string                         $VirtualResourceId
     * @param DescribeVirtualResourceRequest $request
     *
     * @return DescribeVirtualResourceResponse
     */
    public function describeVirtualResource($ClusterId, $VirtualResourceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->describeVirtualResourceWithOptions($ClusterId, $VirtualResourceId, $request, $headers, $runtime);
    }

    /**
     * Unbinds a custom domain name from a private gateway.
     *
     * @param tmpReq - DetachGatewayDomainRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DetachGatewayDomainResponse
     *
     * @param string                     $ClusterId
     * @param string                     $GatewayId
     * @param DetachGatewayDomainRequest $tmpReq
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return DetachGatewayDomainResponse
     */
    public function detachGatewayDomainWithOptions($ClusterId, $GatewayId, $tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new DetachGatewayDomainShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->customDomain) {
            $request->customDomainShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->customDomain, 'CustomDomain', 'json');
        }

        $query = [];
        if (null !== $request->customDomainShrink) {
            @$query['CustomDomain'] = $request->customDomainShrink;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DetachGatewayDomain',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/gateways/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($GatewayId) . '/domain/detach',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DetachGatewayDomainResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Unbinds a custom domain name from a private gateway.
     *
     * @param request - DetachGatewayDomainRequest
     *
     * @returns DetachGatewayDomainResponse
     *
     * @param string                     $ClusterId
     * @param string                     $GatewayId
     * @param DetachGatewayDomainRequest $request
     *
     * @return DetachGatewayDomainResponse
     */
    public function detachGatewayDomain($ClusterId, $GatewayId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->detachGatewayDomainWithOptions($ClusterId, $GatewayId, $request, $headers, $runtime);
    }

    /**
     * Enables or disables development mode for a container service.
     *
     * @param request - DevelopServiceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DevelopServiceResponse
     *
     * @param string                $ClusterId
     * @param string                $ServiceName
     * @param DevelopServiceRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return DevelopServiceResponse
     */
    public function developServiceWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->exit) {
            @$query['Exit'] = $request->exit;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DevelopService',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ServiceName) . '/develop',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DevelopServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables or disables development mode for a container service.
     *
     * @param request - DevelopServiceRequest
     *
     * @returns DevelopServiceResponse
     *
     * @param string                $ClusterId
     * @param string                $ServiceName
     * @param DevelopServiceRequest $request
     *
     * @return DevelopServiceResponse
     */
    public function developService($ClusterId, $ServiceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->developServiceWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime);
    }

    /**
     * Queries access control lists (ACLs) created for a private gateway.
     *
     * @param request - ListAclPolicyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAclPolicyResponse
     *
     * @param string               $ClusterId
     * @param string               $GatewayId
     * @param ListAclPolicyRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return ListAclPolicyResponse
     */
    public function listAclPolicyWithOptions($ClusterId, $GatewayId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->vpcId) {
            @$query['VpcId'] = $request->vpcId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAclPolicy',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/gateways/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($GatewayId) . '/acl_policy',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListAclPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries access control lists (ACLs) created for a private gateway.
     *
     * @param request - ListAclPolicyRequest
     *
     * @returns ListAclPolicyResponse
     *
     * @param string               $ClusterId
     * @param string               $GatewayId
     * @param ListAclPolicyRequest $request
     *
     * @return ListAclPolicyResponse
     */
    public function listAclPolicy($ClusterId, $GatewayId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listAclPolicyWithOptions($ClusterId, $GatewayId, $request, $headers, $runtime);
    }

    /**
     * Queries all stress testing tasks deployed by the current user.
     *
     * @remarks
     * *Before you call this operation, make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/144261.html) of EAS.**
     *
     * @param request - ListBenchmarkTaskRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListBenchmarkTaskResponse
     *
     * @param ListBenchmarkTaskRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return ListBenchmarkTaskResponse
     */
    public function listBenchmarkTaskWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->filter) {
            @$query['Filter'] = $request->filter;
        }

        if (null !== $request->modelId) {
            @$query['ModelId'] = $request->modelId;
        }

        if (null !== $request->order) {
            @$query['Order'] = $request->order;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->requestMethod) {
            @$query['RequestMethod'] = $request->requestMethod;
        }

        if (null !== $request->serviceName) {
            @$query['ServiceName'] = $request->serviceName;
        }

        if (null !== $request->sort) {
            @$query['Sort'] = $request->sort;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListBenchmarkTask',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/benchmark-tasks',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListBenchmarkTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries all stress testing tasks deployed by the current user.
     *
     * @remarks
     * *Before you call this operation, make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/144261.html) of EAS.**
     *
     * @param request - ListBenchmarkTaskRequest
     *
     * @returns ListBenchmarkTaskResponse
     *
     * @param ListBenchmarkTaskRequest $request
     *
     * @return ListBenchmarkTaskResponse
     */
    public function listBenchmarkTask($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listBenchmarkTaskWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the list of dynamic parameters for a specified service.
     *
     * @remarks
     * ## Request description
     * - This operation queries the list of dynamic parameters for a specific service.
     * - `ClusterId` specifies the region of the service to query.
     * - `ConfigType` currently supports only the `service` type.
     * - `Name` specifies the service name.
     * - You can use the `Page` and `PageSize` parameters to perform a paged query. By default, 100 records are displayed per page, and a maximum of 200 records are supported.
     * - The response includes the details of the dynamic parameters and paging information.
     *
     * @param request - ListConfigsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListConfigsResponse
     *
     * @param string             $ClusterId
     * @param string             $ConfigType
     * @param string             $Name
     * @param ListConfigsRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return ListConfigsResponse
     */
    public function listConfigsWithOptions($ClusterId, $ConfigType, $Name, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->page) {
            @$query['Page'] = $request->page;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListConfigs',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/configs/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ConfigType) . '/' . Url::percentEncode($Name) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListConfigsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of dynamic parameters for a specified service.
     *
     * @remarks
     * ## Request description
     * - This operation queries the list of dynamic parameters for a specific service.
     * - `ClusterId` specifies the region of the service to query.
     * - `ConfigType` currently supports only the `service` type.
     * - `Name` specifies the service name.
     * - You can use the `Page` and `PageSize` parameters to perform a paged query. By default, 100 records are displayed per page, and a maximum of 200 records are supported.
     * - The response includes the details of the dynamic parameters and paging information.
     *
     * @param request - ListConfigsRequest
     *
     * @returns ListConfigsResponse
     *
     * @param string             $ClusterId
     * @param string             $ConfigType
     * @param string             $Name
     * @param ListConfigsRequest $request
     *
     * @return ListConfigsResponse
     */
    public function listConfigs($ClusterId, $ConfigType, $Name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listConfigsWithOptions($ClusterId, $ConfigType, $Name, $request, $headers, $runtime);
    }

    /**
     * Queries the list of private gateways.
     *
     * @param tmpReq - ListGatewayRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListGatewayResponse
     *
     * @param ListGatewayRequest $tmpReq
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return ListGatewayResponse
     */
    public function listGatewayWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListGatewayShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->label) {
            $request->labelShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->label, 'Label', 'json');
        }

        $query = [];
        if (null !== $request->chargeType) {
            @$query['ChargeType'] = $request->chargeType;
        }

        if (null !== $request->gatewayId) {
            @$query['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->gatewayName) {
            @$query['GatewayName'] = $request->gatewayName;
        }

        if (null !== $request->gatewayType) {
            @$query['GatewayType'] = $request->gatewayType;
        }

        if (null !== $request->internetEnabled) {
            @$query['InternetEnabled'] = $request->internetEnabled;
        }

        if (null !== $request->labelShrink) {
            @$query['Label'] = $request->labelShrink;
        }

        if (null !== $request->order) {
            @$query['Order'] = $request->order;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->resourceName) {
            @$query['ResourceName'] = $request->resourceName;
        }

        if (null !== $request->sort) {
            @$query['Sort'] = $request->sort;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListGateway',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/gateways',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListGatewayResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of private gateways.
     *
     * @param request - ListGatewayRequest
     *
     * @returns ListGatewayResponse
     *
     * @param ListGatewayRequest $request
     *
     * @return ListGatewayResponse
     */
    public function listGateway($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listGatewayWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the list of custom domain names for a dedicated gateway.
     *
     * @param request - ListGatewayDomainsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListGatewayDomainsResponse
     *
     * @param string                    $ClusterId
     * @param string                    $GatewayId
     * @param ListGatewayDomainsRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return ListGatewayDomainsResponse
     */
    public function listGatewayDomainsWithOptions($ClusterId, $GatewayId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'ListGatewayDomains',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/gateways/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($GatewayId) . '/domains',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListGatewayDomainsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of custom domain names for a dedicated gateway.
     *
     * @param request - ListGatewayDomainsRequest
     *
     * @returns ListGatewayDomainsResponse
     *
     * @param string                    $ClusterId
     * @param string                    $GatewayId
     * @param ListGatewayDomainsRequest $request
     *
     * @return ListGatewayDomainsResponse
     */
    public function listGatewayDomains($ClusterId, $GatewayId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listGatewayDomainsWithOptions($ClusterId, $GatewayId, $request, $headers, $runtime);
    }

    /**
     * Lists the internal access endpoints of a private gateway.
     *
     * @remarks
     * *Before you call this operation, make sure that you understand the billing methods and [pricing](https://help.aliyun.com/document_detail/144261.html) of Elastic Algorithm Service (EAS).**
     *
     * @param request - ListGatewayIntranetLinkedVpcRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListGatewayIntranetLinkedVpcResponse
     *
     * @param string                              $ClusterId
     * @param string                              $GatewayId
     * @param ListGatewayIntranetLinkedVpcRequest $request
     * @param string[]                            $headers
     * @param RuntimeOptions                      $runtime
     *
     * @return ListGatewayIntranetLinkedVpcResponse
     */
    public function listGatewayIntranetLinkedVpcWithOptions($ClusterId, $GatewayId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'ListGatewayIntranetLinkedVpc',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/gateways/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($GatewayId) . '/intranet_endpoint_linked_vpc',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListGatewayIntranetLinkedVpcResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the internal access endpoints of a private gateway.
     *
     * @remarks
     * *Before you call this operation, make sure that you understand the billing methods and [pricing](https://help.aliyun.com/document_detail/144261.html) of Elastic Algorithm Service (EAS).**
     *
     * @param request - ListGatewayIntranetLinkedVpcRequest
     *
     * @returns ListGatewayIntranetLinkedVpcResponse
     *
     * @param string                              $ClusterId
     * @param string                              $GatewayId
     * @param ListGatewayIntranetLinkedVpcRequest $request
     *
     * @return ListGatewayIntranetLinkedVpcResponse
     */
    public function listGatewayIntranetLinkedVpc($ClusterId, $GatewayId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listGatewayIntranetLinkedVpcWithOptions($ClusterId, $GatewayId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the list of cross-VPC connections for the internal access endpoint of a gateway.
     *
     * @param request - ListGatewayIntranetLinkedVpcPeerRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListGatewayIntranetLinkedVpcPeerResponse
     *
     * @param string                                  $ClusterId
     * @param string                                  $GatewayId
     * @param ListGatewayIntranetLinkedVpcPeerRequest $request
     * @param string[]                                $headers
     * @param RuntimeOptions                          $runtime
     *
     * @return ListGatewayIntranetLinkedVpcPeerResponse
     */
    public function listGatewayIntranetLinkedVpcPeerWithOptions($ClusterId, $GatewayId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->vpcId) {
            @$query['VpcId'] = $request->vpcId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListGatewayIntranetLinkedVpcPeer',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/gateways/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($GatewayId) . '/intranet_endpoint_linked_vpc_peer',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListGatewayIntranetLinkedVpcPeerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the list of cross-VPC connections for the internal access endpoint of a gateway.
     *
     * @param request - ListGatewayIntranetLinkedVpcPeerRequest
     *
     * @returns ListGatewayIntranetLinkedVpcPeerResponse
     *
     * @param string                                  $ClusterId
     * @param string                                  $GatewayId
     * @param ListGatewayIntranetLinkedVpcPeerRequest $request
     *
     * @return ListGatewayIntranetLinkedVpcPeerResponse
     */
    public function listGatewayIntranetLinkedVpcPeer($ClusterId, $GatewayId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listGatewayIntranetLinkedVpcPeerWithOptions($ClusterId, $GatewayId, $request, $headers, $runtime);
    }

    /**
     * Queries the zones supported by the internal network of a private gateway.
     *
     * @param request - ListGatewayIntranetSupportedZoneRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListGatewayIntranetSupportedZoneResponse
     *
     * @param string                                  $GatewayId
     * @param string                                  $ClusterId
     * @param ListGatewayIntranetSupportedZoneRequest $request
     * @param string[]                                $headers
     * @param RuntimeOptions                          $runtime
     *
     * @return ListGatewayIntranetSupportedZoneResponse
     */
    public function listGatewayIntranetSupportedZoneWithOptions($GatewayId, $ClusterId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'ListGatewayIntranetSupportedZone',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/gateways/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($GatewayId) . '/intranet_supported_zone',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListGatewayIntranetSupportedZoneResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the zones supported by the internal network of a private gateway.
     *
     * @param request - ListGatewayIntranetSupportedZoneRequest
     *
     * @returns ListGatewayIntranetSupportedZoneResponse
     *
     * @param string                                  $GatewayId
     * @param string                                  $ClusterId
     * @param ListGatewayIntranetSupportedZoneRequest $request
     *
     * @return ListGatewayIntranetSupportedZoneResponse
     */
    public function listGatewayIntranetSupportedZone($GatewayId, $ClusterId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listGatewayIntranetSupportedZoneWithOptions($GatewayId, $ClusterId, $request, $headers, $runtime);
    }

    /**
     * Lists existing service groups.
     *
     * @param tmpReq - ListGroupsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListGroupsResponse
     *
     * @param ListGroupsRequest $tmpReq
     * @param string[]          $headers
     * @param RuntimeOptions    $runtime
     *
     * @return ListGroupsResponse
     */
    public function listGroupsWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListGroupsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->labels) {
            $request->labelsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->labels, 'Labels', 'json');
        }

        $query = [];
        if (null !== $request->filter) {
            @$query['Filter'] = $request->filter;
        }

        if (null !== $request->labelsShrink) {
            @$query['Labels'] = $request->labelsShrink;
        }

        if (null !== $request->order) {
            @$query['Order'] = $request->order;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->sort) {
            @$query['Sort'] = $request->sort;
        }

        if (null !== $request->trafficMode) {
            @$query['TrafficMode'] = $request->trafficMode;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListGroups',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/groups',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListGroupsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists existing service groups.
     *
     * @param request - ListGroupsRequest
     *
     * @returns ListGroupsResponse
     *
     * @param ListGroupsRequest $request
     *
     * @return ListGroupsResponse
     */
    public function listGroups($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listGroupsWithOptions($request, $headers, $runtime);
    }

    /**
     * Lists the service workers of a resource instance.
     *
     * @param request - ListResourceInstanceWorkerRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListResourceInstanceWorkerResponse
     *
     * @param string                            $ClusterId
     * @param string                            $ResourceId
     * @param string                            $InstanceName
     * @param ListResourceInstanceWorkerRequest $request
     * @param string[]                          $headers
     * @param RuntimeOptions                    $runtime
     *
     * @return ListResourceInstanceWorkerResponse
     */
    public function listResourceInstanceWorkerWithOptions($ClusterId, $ResourceId, $InstanceName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->order) {
            @$query['Order'] = $request->order;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->ready) {
            @$query['Ready'] = $request->ready;
        }

        if (null !== $request->serviceName) {
            @$query['ServiceName'] = $request->serviceName;
        }

        if (null !== $request->sort) {
            @$query['Sort'] = $request->sort;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        if (null !== $request->workerName) {
            @$query['WorkerName'] = $request->workerName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListResourceInstanceWorker',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/resources/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ResourceId) . '/instance/' . Url::percentEncode($InstanceName) . '/workers',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListResourceInstanceWorkerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the service workers of a resource instance.
     *
     * @param request - ListResourceInstanceWorkerRequest
     *
     * @returns ListResourceInstanceWorkerResponse
     *
     * @param string                            $ClusterId
     * @param string                            $ResourceId
     * @param string                            $InstanceName
     * @param ListResourceInstanceWorkerRequest $request
     *
     * @return ListResourceInstanceWorkerResponse
     */
    public function listResourceInstanceWorker($ClusterId, $ResourceId, $InstanceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listResourceInstanceWorkerWithOptions($ClusterId, $ResourceId, $InstanceName, $request, $headers, $runtime);
    }

    /**
     * Retrieves a list of machine instances in a specified dedicated resource group.
     *
     * @param tmpReq - ListResourceInstancesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListResourceInstancesResponse
     *
     * @param string                       $ClusterId
     * @param string                       $ResourceId
     * @param ListResourceInstancesRequest $tmpReq
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return ListResourceInstancesResponse
     */
    public function listResourceInstancesWithOptions($ClusterId, $ResourceId, $tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListResourceInstancesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->label) {
            $request->labelShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->label, 'Label', 'json');
        }

        $query = [];
        if (null !== $request->chargeType) {
            @$query['ChargeType'] = $request->chargeType;
        }

        if (null !== $request->filter) {
            @$query['Filter'] = $request->filter;
        }

        if (null !== $request->instanceIP) {
            @$query['InstanceIP'] = $request->instanceIP;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->instanceName) {
            @$query['InstanceName'] = $request->instanceName;
        }

        if (null !== $request->instanceStatus) {
            @$query['InstanceStatus'] = $request->instanceStatus;
        }

        if (null !== $request->labelShrink) {
            @$query['Label'] = $request->labelShrink;
        }

        if (null !== $request->order) {
            @$query['Order'] = $request->order;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->sort) {
            @$query['Sort'] = $request->sort;
        }

        if (null !== $request->systemDiskPerformanceLevel) {
            @$query['SystemDiskPerformanceLevel'] = $request->systemDiskPerformanceLevel;
        }

        if (null !== $request->zone) {
            @$query['Zone'] = $request->zone;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListResourceInstances',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/resources/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ResourceId) . '/instances',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListResourceInstancesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of machine instances in a specified dedicated resource group.
     *
     * @param request - ListResourceInstancesRequest
     *
     * @returns ListResourceInstancesResponse
     *
     * @param string                       $ClusterId
     * @param string                       $ResourceId
     * @param ListResourceInstancesRequest $request
     *
     * @return ListResourceInstancesResponse
     */
    public function listResourceInstances($ClusterId, $ResourceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listResourceInstancesWithOptions($ClusterId, $ResourceId, $request, $headers, $runtime);
    }

    /**
     * Lists the services deployed in a dedicated resource group.
     *
     * @deprecated OpenAPI ListResourceServices is deprecated
     *
     * @param request - ListResourceServicesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListResourceServicesResponse
     *
     * @param string                      $ClusterId
     * @param string                      $ResourceId
     * @param ListResourceServicesRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return ListResourceServicesResponse
     */
    public function listResourceServicesWithOptions($ClusterId, $ResourceId, $request, $headers, $runtime)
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
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListResourceServices',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/resources/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ResourceId) . '/services',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListResourceServicesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    // Deprecated
    /**
     * Lists the services deployed in a dedicated resource group.
     *
     * @deprecated OpenAPI ListResourceServices is deprecated
     *
     * @param request - ListResourceServicesRequest
     *
     * @returns ListResourceServicesResponse
     *
     * @param string                      $ClusterId
     * @param string                      $ResourceId
     * @param ListResourceServicesRequest $request
     *
     * @return ListResourceServicesResponse
     */
    public function listResourceServices($ClusterId, $ResourceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listResourceServicesWithOptions($ClusterId, $ResourceId, $request, $headers, $runtime);
    }

    /**
     * Lists the resource groups for the current user.
     *
     * @param request - ListResourcesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListResourcesResponse
     *
     * @param ListResourcesRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return ListResourcesResponse
     */
    public function listResourcesWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->order) {
            @$query['Order'] = $request->order;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->resourceId) {
            @$query['ResourceId'] = $request->resourceId;
        }

        if (null !== $request->resourceName) {
            @$query['ResourceName'] = $request->resourceName;
        }

        if (null !== $request->resourceStatus) {
            @$query['ResourceStatus'] = $request->resourceStatus;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        if (null !== $request->sort) {
            @$query['Sort'] = $request->sort;
        }

        if (null !== $request->usageMode) {
            @$query['UsageMode'] = $request->usageMode;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListResources',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/resources',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListResourcesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the resource groups for the current user.
     *
     * @param request - ListResourcesRequest
     *
     * @returns ListResourcesResponse
     *
     * @param ListResourcesRequest $request
     *
     * @return ListResourcesResponse
     */
    public function listResources($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listResourcesWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the containers of a service.
     *
     * @param request - ListServiceContainersRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListServiceContainersResponse
     *
     * @param string                       $ClusterId
     * @param string                       $ServiceName
     * @param string                       $InstanceName
     * @param ListServiceContainersRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return ListServiceContainersResponse
     */
    public function listServiceContainersWithOptions($ClusterId, $ServiceName, $InstanceName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'ListServiceContainers',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ServiceName) . '/instances/' . Url::percentEncode($InstanceName) . '/containers',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListServiceContainersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the containers of a service.
     *
     * @param request - ListServiceContainersRequest
     *
     * @returns ListServiceContainersResponse
     *
     * @param string                       $ClusterId
     * @param string                       $ServiceName
     * @param string                       $InstanceName
     * @param ListServiceContainersRequest $request
     *
     * @return ListServiceContainersResponse
     */
    public function listServiceContainers($ClusterId, $ServiceName, $InstanceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listServiceContainersWithOptions($ClusterId, $ServiceName, $InstanceName, $request, $headers, $runtime);
    }

    /**
     * Retrieves fault injection information.
     *
     * @remarks
     * *Before you call this operation, make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/144261.html) of EAS.**
     *
     * @param request - ListServiceInstanceFaultInjectionInfoRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListServiceInstanceFaultInjectionInfoResponse
     *
     * @param string                                       $ClusterId
     * @param string                                       $ServiceName
     * @param string                                       $InstanceName
     * @param ListServiceInstanceFaultInjectionInfoRequest $request
     * @param string[]                                     $headers
     * @param RuntimeOptions                               $runtime
     *
     * @return ListServiceInstanceFaultInjectionInfoResponse
     */
    public function listServiceInstanceFaultInjectionInfoWithOptions($ClusterId, $ServiceName, $InstanceName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'ListServiceInstanceFaultInjectionInfo',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ServiceName) . '/instances/' . Url::percentEncode($InstanceName) . '/faults',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListServiceInstanceFaultInjectionInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves fault injection information.
     *
     * @remarks
     * *Before you call this operation, make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/144261.html) of EAS.**
     *
     * @param request - ListServiceInstanceFaultInjectionInfoRequest
     *
     * @returns ListServiceInstanceFaultInjectionInfoResponse
     *
     * @param string                                       $ClusterId
     * @param string                                       $ServiceName
     * @param string                                       $InstanceName
     * @param ListServiceInstanceFaultInjectionInfoRequest $request
     *
     * @return ListServiceInstanceFaultInjectionInfoResponse
     */
    public function listServiceInstanceFaultInjectionInfo($ClusterId, $ServiceName, $InstanceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listServiceInstanceFaultInjectionInfoWithOptions($ClusterId, $ServiceName, $InstanceName, $request, $headers, $runtime);
    }

    /**
     * Lists the instances of a specified service.
     *
     * @remarks
     * *Ensure that you understand the billing methods and [pricing](https://help.aliyun.com/document_detail/144261.html) of Elastic Algorithm Service (EAS) before you call this operation.**
     *
     * @param request - ListServiceInstancesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListServiceInstancesResponse
     *
     * @param string                      $ClusterId
     * @param string                      $ServiceName
     * @param ListServiceInstancesRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return ListServiceInstancesResponse
     */
    public function listServiceInstancesWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->filter) {
            @$query['Filter'] = $request->filter;
        }

        if (null !== $request->hostIP) {
            @$query['HostIP'] = $request->hostIP;
        }

        if (null !== $request->instanceIP) {
            @$query['InstanceIP'] = $request->instanceIP;
        }

        if (null !== $request->instanceName) {
            @$query['InstanceName'] = $request->instanceName;
        }

        if (null !== $request->instanceStatus) {
            @$query['InstanceStatus'] = $request->instanceStatus;
        }

        if (null !== $request->instanceType) {
            @$query['InstanceType'] = $request->instanceType;
        }

        if (null !== $request->isSpot) {
            @$query['IsSpot'] = $request->isSpot;
        }

        if (null !== $request->listReplica) {
            @$query['ListReplica'] = $request->listReplica;
        }

        if (null !== $request->memberType) {
            @$query['MemberType'] = $request->memberType;
        }

        if (null !== $request->order) {
            @$query['Order'] = $request->order;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->quotaId) {
            @$query['QuotaId'] = $request->quotaId;
        }

        if (null !== $request->replicaName) {
            @$query['ReplicaName'] = $request->replicaName;
        }

        if (null !== $request->resource) {
            @$query['Resource'] = $request->resource;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        if (null !== $request->role) {
            @$query['Role'] = $request->role;
        }

        if (null !== $request->sort) {
            @$query['Sort'] = $request->sort;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListServiceInstances',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ServiceName) . '/instances',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListServiceInstancesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the instances of a specified service.
     *
     * @remarks
     * *Ensure that you understand the billing methods and [pricing](https://help.aliyun.com/document_detail/144261.html) of Elastic Algorithm Service (EAS) before you call this operation.**
     *
     * @param request - ListServiceInstancesRequest
     *
     * @returns ListServiceInstancesResponse
     *
     * @param string                      $ClusterId
     * @param string                      $ServiceName
     * @param ListServiceInstancesRequest $request
     *
     * @return ListServiceInstancesResponse
     */
    public function listServiceInstances($ClusterId, $ServiceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listServiceInstancesWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime);
    }

    /**
     * Queries the historical versions of a service.
     *
     * @param request - ListServiceVersionsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListServiceVersionsResponse
     *
     * @param string                     $ClusterId
     * @param string                     $ServiceName
     * @param ListServiceVersionsRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return ListServiceVersionsResponse
     */
    public function listServiceVersionsWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime)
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
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListServiceVersions',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ServiceName) . '/versions',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListServiceVersionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the historical versions of a service.
     *
     * @param request - ListServiceVersionsRequest
     *
     * @returns ListServiceVersionsResponse
     *
     * @param string                     $ClusterId
     * @param string                     $ServiceName
     * @param ListServiceVersionsRequest $request
     *
     * @return ListServiceVersionsResponse
     */
    public function listServiceVersions($ClusterId, $ServiceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listServiceVersionsWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime);
    }

    /**
     * Lists services.
     *
     * @param tmpReq - ListServicesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListServicesResponse
     *
     * @param ListServicesRequest $tmpReq
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return ListServicesResponse
     */
    public function listServicesWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListServicesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->label) {
            $request->labelShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->label, 'Label', 'json');
        }

        $query = [];
        if (null !== $request->accessibility) {
            @$query['Accessibility'] = $request->accessibility;
        }

        if (null !== $request->autoscalerEnabled) {
            @$query['AutoscalerEnabled'] = $request->autoscalerEnabled;
        }

        if (null !== $request->callerUid) {
            @$query['CallerUid'] = $request->callerUid;
        }

        if (null !== $request->cronscalerEnabled) {
            @$query['CronscalerEnabled'] = $request->cronscalerEnabled;
        }

        if (null !== $request->filter) {
            @$query['Filter'] = $request->filter;
        }

        if (null !== $request->gateway) {
            @$query['Gateway'] = $request->gateway;
        }

        if (null !== $request->groupName) {
            @$query['GroupName'] = $request->groupName;
        }

        if (null !== $request->includeNoWorkspace) {
            @$query['IncludeNoWorkspace'] = $request->includeNoWorkspace;
        }

        if (null !== $request->labelShrink) {
            @$query['Label'] = $request->labelShrink;
        }

        if (null !== $request->order) {
            @$query['Order'] = $request->order;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->parentServiceUid) {
            @$query['ParentServiceUid'] = $request->parentServiceUid;
        }

        if (null !== $request->quotaId) {
            @$query['QuotaId'] = $request->quotaId;
        }

        if (null !== $request->resourceAliasName) {
            @$query['ResourceAliasName'] = $request->resourceAliasName;
        }

        if (null !== $request->resourceBurstable) {
            @$query['ResourceBurstable'] = $request->resourceBurstable;
        }

        if (null !== $request->resourceId) {
            @$query['ResourceId'] = $request->resourceId;
        }

        if (null !== $request->resourceName) {
            @$query['ResourceName'] = $request->resourceName;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        if (null !== $request->role) {
            @$query['Role'] = $request->role;
        }

        if (null !== $request->serviceName) {
            @$query['ServiceName'] = $request->serviceName;
        }

        if (null !== $request->serviceStatus) {
            @$query['ServiceStatus'] = $request->serviceStatus;
        }

        if (null !== $request->serviceType) {
            @$query['ServiceType'] = $request->serviceType;
        }

        if (null !== $request->serviceUid) {
            @$query['ServiceUid'] = $request->serviceUid;
        }

        if (null !== $request->sort) {
            @$query['Sort'] = $request->sort;
        }

        if (null !== $request->trafficState) {
            @$query['TrafficState'] = $request->trafficState;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListServices',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListServicesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists services.
     *
     * @param request - ListServicesRequest
     *
     * @returns ListServicesResponse
     *
     * @param ListServicesRequest $request
     *
     * @return ListServicesResponse
     */
    public function listServices($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listServicesWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the list of tenant plugins.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListTenantAddonsResponse
     *
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return ListTenantAddonsResponse
     */
    public function listTenantAddonsWithOptions($headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'ListTenantAddons',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/tenantaddons',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListTenantAddonsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of tenant plugins.
     *
     * @returns ListTenantAddonsResponse
     *
     * @return ListTenantAddonsResponse
     */
    public function listTenantAddons()
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listTenantAddonsWithOptions($headers, $runtime);
    }

    /**
     * Retrieves the list of virtual resource groups for the current user.
     *
     * @param request - ListVirtualResourceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListVirtualResourceResponse
     *
     * @param ListVirtualResourceRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return ListVirtualResourceResponse
     */
    public function listVirtualResourceWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->order) {
            @$query['Order'] = $request->order;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->sort) {
            @$query['Sort'] = $request->sort;
        }

        if (null !== $request->virtualResourceId) {
            @$query['VirtualResourceId'] = $request->virtualResourceId;
        }

        if (null !== $request->virtualResourceName) {
            @$query['VirtualResourceName'] = $request->virtualResourceName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListVirtualResource',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/virtualresources',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListVirtualResourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the list of virtual resource groups for the current user.
     *
     * @param request - ListVirtualResourceRequest
     *
     * @returns ListVirtualResourceResponse
     *
     * @param ListVirtualResourceRequest $request
     *
     * @return ListVirtualResourceResponse
     */
    public function listVirtualResource($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listVirtualResourceWithOptions($request, $headers, $runtime);
    }

    /**
     * Migrates machine instances in a resource group.
     *
     * @param request - MigrateResourceInstanceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns MigrateResourceInstanceResponse
     *
     * @param string                         $ClusterId
     * @param string                         $ResourceId
     * @param MigrateResourceInstanceRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return MigrateResourceInstanceResponse
     */
    public function migrateResourceInstanceWithOptions($ClusterId, $ResourceId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->destResourceId) {
            @$body['DestResourceId'] = $request->destResourceId;
        }

        if (null !== $request->instanceIds) {
            @$body['InstanceIds'] = $request->instanceIds;
        }

        if (null !== $request->migrateToHybrid) {
            @$body['MigrateToHybrid'] = $request->migrateToHybrid;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'MigrateResourceInstance',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/resources/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ResourceId) . '/instances/migrate',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return MigrateResourceInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Migrates machine instances in a resource group.
     *
     * @param request - MigrateResourceInstanceRequest
     *
     * @returns MigrateResourceInstanceResponse
     *
     * @param string                         $ClusterId
     * @param string                         $ResourceId
     * @param MigrateResourceInstanceRequest $request
     *
     * @return MigrateResourceInstanceResponse
     */
    public function migrateResourceInstance($ClusterId, $ResourceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->migrateResourceInstanceWithOptions($ClusterId, $ResourceId, $request, $headers, $runtime);
    }

    /**
     * Resets the tenant configuration.
     *
     * @param request - ReinstallTenantAddonRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ReinstallTenantAddonResponse
     *
     * @param string                      $ClusterId
     * @param string                      $TenantAddonName
     * @param ReinstallTenantAddonRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return ReinstallTenantAddonResponse
     */
    public function reinstallTenantAddonWithOptions($ClusterId, $TenantAddonName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'ReinstallTenantAddon',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/tenantaddons/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($TenantAddonName) . '/reinstall',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ReinstallTenantAddonResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Resets the tenant configuration.
     *
     * @param request - ReinstallTenantAddonRequest
     *
     * @returns ReinstallTenantAddonResponse
     *
     * @param string                      $ClusterId
     * @param string                      $TenantAddonName
     * @param ReinstallTenantAddonRequest $request
     *
     * @return ReinstallTenantAddonResponse
     */
    public function reinstallTenantAddon($ClusterId, $TenantAddonName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->reinstallTenantAddonWithOptions($ClusterId, $TenantAddonName, $request, $headers, $runtime);
    }

    /**
     * Switch the traffic state or weight of the service.
     *
     * @param request - ReleaseServiceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ReleaseServiceResponse
     *
     * @param string                $ClusterId
     * @param string                $ServiceName
     * @param ReleaseServiceRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return ReleaseServiceResponse
     */
    public function releaseServiceWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->trafficState) {
            @$body['TrafficState'] = $request->trafficState;
        }

        if (null !== $request->weight) {
            @$body['Weight'] = $request->weight;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ReleaseService',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ServiceName) . '/release',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ReleaseServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Switch the traffic state or weight of the service.
     *
     * @param request - ReleaseServiceRequest
     *
     * @returns ReleaseServiceResponse
     *
     * @param string                $ClusterId
     * @param string                $ServiceName
     * @param ReleaseServiceRequest $request
     *
     * @return ReleaseServiceResponse
     */
    public function releaseService($ClusterId, $ServiceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->releaseServiceWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime);
    }

    /**
     * Restarts a service.
     *
     * @param request - RestartServiceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RestartServiceResponse
     *
     * @param string                $ClusterId
     * @param string                $ServiceName
     * @param RestartServiceRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return RestartServiceResponse
     */
    public function restartServiceWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RestartService',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ServiceName) . '/restart',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return RestartServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Restarts a service.
     *
     * @param request - RestartServiceRequest
     *
     * @returns RestartServiceResponse
     *
     * @param string                $ClusterId
     * @param string                $ServiceName
     * @param RestartServiceRequest $request
     *
     * @return RestartServiceResponse
     */
    public function restartService($ClusterId, $ServiceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->restartServiceWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime);
    }

    /**
     * Scales a service.
     *
     * @param request - ScaleServiceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ScaleServiceResponse
     *
     * @param string              $ClusterId
     * @param string              $ServiceName
     * @param ScaleServiceRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return ScaleServiceResponse
     */
    public function scaleServiceWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->instance) {
            @$body['Instance'] = $request->instance;
        }

        if (null !== $request->instancesToDelete) {
            @$body['InstancesToDelete'] = $request->instancesToDelete;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ScaleService',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ServiceName) . '/scale',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ScaleServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Scales a service.
     *
     * @param request - ScaleServiceRequest
     *
     * @returns ScaleServiceResponse
     *
     * @param string              $ClusterId
     * @param string              $ServiceName
     * @param ScaleServiceRequest $request
     *
     * @return ScaleServiceResponse
     */
    public function scaleService($ClusterId, $ServiceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->scaleServiceWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime);
    }

    /**
     * Starts the specified stress testing task.
     *
     * @param request - StartBenchmarkTaskRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StartBenchmarkTaskResponse
     *
     * @param string                    $ClusterId
     * @param string                    $TaskName
     * @param StartBenchmarkTaskRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return StartBenchmarkTaskResponse
     */
    public function startBenchmarkTaskWithOptions($ClusterId, $TaskName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'StartBenchmarkTask',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/benchmark-tasks/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($TaskName) . '/start',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return StartBenchmarkTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Starts the specified stress testing task.
     *
     * @param request - StartBenchmarkTaskRequest
     *
     * @returns StartBenchmarkTaskResponse
     *
     * @param string                    $ClusterId
     * @param string                    $TaskName
     * @param StartBenchmarkTaskRequest $request
     *
     * @return StartBenchmarkTaskResponse
     */
    public function startBenchmarkTask($ClusterId, $TaskName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->startBenchmarkTaskWithOptions($ClusterId, $TaskName, $request, $headers, $runtime);
    }

    /**
     * Starts a stopped service.
     *
     * @param request - StartServiceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StartServiceResponse
     *
     * @param string              $ClusterId
     * @param string              $ServiceName
     * @param StartServiceRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return StartServiceResponse
     */
    public function startServiceWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'StartService',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ServiceName) . '/start',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return StartServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Starts a stopped service.
     *
     * @param request - StartServiceRequest
     *
     * @returns StartServiceResponse
     *
     * @param string              $ClusterId
     * @param string              $ServiceName
     * @param StartServiceRequest $request
     *
     * @return StartServiceResponse
     */
    public function startService($ClusterId, $ServiceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->startServiceWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime);
    }

    /**
     * Stops the specified stress testing task.
     *
     * @param request - StopBenchmarkTaskRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StopBenchmarkTaskResponse
     *
     * @param string                   $ClusterId
     * @param string                   $TaskName
     * @param StopBenchmarkTaskRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return StopBenchmarkTaskResponse
     */
    public function stopBenchmarkTaskWithOptions($ClusterId, $TaskName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'StopBenchmarkTask',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/benchmark-tasks/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($TaskName) . '/stop',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return StopBenchmarkTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Stops the specified stress testing task.
     *
     * @param request - StopBenchmarkTaskRequest
     *
     * @returns StopBenchmarkTaskResponse
     *
     * @param string                   $ClusterId
     * @param string                   $TaskName
     * @param StopBenchmarkTaskRequest $request
     *
     * @return StopBenchmarkTaskResponse
     */
    public function stopBenchmarkTask($ClusterId, $TaskName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->stopBenchmarkTaskWithOptions($ClusterId, $TaskName, $request, $headers, $runtime);
    }

    /**
     * Stops a running service.
     *
     * @param request - StopServiceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StopServiceResponse
     *
     * @param string             $ClusterId
     * @param string             $ServiceName
     * @param StopServiceRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return StopServiceResponse
     */
    public function stopServiceWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'StopService',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ServiceName) . '/stop',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return StopServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Stops a running service.
     *
     * @param request - StopServiceRequest
     *
     * @returns StopServiceResponse
     *
     * @param string             $ClusterId
     * @param string             $ServiceName
     * @param StopServiceRequest $request
     *
     * @return StopServiceResponse
     */
    public function stopService($ClusterId, $ServiceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->stopServiceWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime);
    }

    /**
     * Updates an application service.
     *
     * @param request - UpdateAppServiceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAppServiceResponse
     *
     * @param string                  $ClusterId
     * @param string                  $ServiceName
     * @param UpdateAppServiceRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return UpdateAppServiceResponse
     */
    public function updateAppServiceWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->quotaId) {
            @$query['QuotaId'] = $request->quotaId;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $body = [];
        if (null !== $request->appType) {
            @$body['AppType'] = $request->appType;
        }

        if (null !== $request->appVersion) {
            @$body['AppVersion'] = $request->appVersion;
        }

        if (null !== $request->config) {
            @$body['Config'] = $request->config;
        }

        if (null !== $request->replicas) {
            @$body['Replicas'] = $request->replicas;
        }

        if (null !== $request->serviceSpec) {
            @$body['ServiceSpec'] = $request->serviceSpec;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateAppService',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/app_services/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ServiceName) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateAppServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates an application service.
     *
     * @param request - UpdateAppServiceRequest
     *
     * @returns UpdateAppServiceResponse
     *
     * @param string                  $ClusterId
     * @param string                  $ServiceName
     * @param UpdateAppServiceRequest $request
     *
     * @return UpdateAppServiceResponse
     */
    public function updateAppService($ClusterId, $ServiceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateAppServiceWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime);
    }

    /**
     * Updates a specified stress testing task.
     *
     * @remarks
     * Updates a specified stress testing task. Only stress testing tasks whose mode is manual or async and that are in the Running state can be updated. You can call the DescribeBenchmarkTask operation to query the task status. If the task is in the Stopped state, you must first call the StartBenchmarkTask operation and wait until the task enters the Running state.
     *
     * @param request - UpdateBenchmarkTaskRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateBenchmarkTaskResponse
     *
     * @param string                     $ClusterId
     * @param string                     $TaskName
     * @param UpdateBenchmarkTaskRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return UpdateBenchmarkTaskResponse
     */
    public function updateBenchmarkTaskWithOptions($ClusterId, $TaskName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => $request->body,
        ]);
        $params = new Params([
            'action' => 'UpdateBenchmarkTask',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/benchmark-tasks/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($TaskName) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateBenchmarkTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a specified stress testing task.
     *
     * @remarks
     * Updates a specified stress testing task. Only stress testing tasks whose mode is manual or async and that are in the Running state can be updated. You can call the DescribeBenchmarkTask operation to query the task status. If the task is in the Stopped state, you must first call the StartBenchmarkTask operation and wait until the task enters the Running state.
     *
     * @param request - UpdateBenchmarkTaskRequest
     *
     * @returns UpdateBenchmarkTaskResponse
     *
     * @param string                     $ClusterId
     * @param string                     $TaskName
     * @param UpdateBenchmarkTaskRequest $request
     *
     * @return UpdateBenchmarkTaskResponse
     */
    public function updateBenchmarkTask($ClusterId, $TaskName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateBenchmarkTaskWithOptions($ClusterId, $TaskName, $request, $headers, $runtime);
    }

    /**
     * Updates the value of a single dynamic parameter for a specified cluster and service.
     *
     * @remarks
     * ## Request description
     * This API allows you to update the value of a specific dynamic parameter by specifying ClusterId, ConfigType, Name, and ConfigKey. The request body must include the new parameter value Value. Ensure that the provided path parameters are accurate to avoid updating the wrong dynamic parameter.
     *
     * @param request - UpdateConfigRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateConfigResponse
     *
     * @param string              $ClusterId
     * @param string              $ConfigType
     * @param string              $Name
     * @param string              $ConfigKey
     * @param UpdateConfigRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return UpdateConfigResponse
     */
    public function updateConfigWithOptions($ClusterId, $ConfigType, $Name, $ConfigKey, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->value) {
            @$body['Value'] = $request->value;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateConfig',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/configs/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ConfigType) . '/' . Url::percentEncode($Name) . '/' . Url::percentEncode($ConfigKey) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the value of a single dynamic parameter for a specified cluster and service.
     *
     * @remarks
     * ## Request description
     * This API allows you to update the value of a specific dynamic parameter by specifying ClusterId, ConfigType, Name, and ConfigKey. The request body must include the new parameter value Value. Ensure that the provided path parameters are accurate to avoid updating the wrong dynamic parameter.
     *
     * @param request - UpdateConfigRequest
     *
     * @returns UpdateConfigResponse
     *
     * @param string              $ClusterId
     * @param string              $ConfigType
     * @param string              $Name
     * @param string              $ConfigKey
     * @param UpdateConfigRequest $request
     *
     * @return UpdateConfigResponse
     */
    public function updateConfig($ClusterId, $ConfigType, $Name, $ConfigKey, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateConfigWithOptions($ClusterId, $ConfigType, $Name, $ConfigKey, $request, $headers, $runtime);
    }

    /**
     * Updates a private gateway.
     *
     * @param request - UpdateGatewayRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateGatewayResponse
     *
     * @param string               $GatewayId
     * @param string               $ClusterId
     * @param UpdateGatewayRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return UpdateGatewayResponse
     */
    public function updateGatewayWithOptions($GatewayId, $ClusterId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->enableInternet) {
            @$body['EnableInternet'] = $request->enableInternet;
        }

        if (null !== $request->enableIntranet) {
            @$body['EnableIntranet'] = $request->enableIntranet;
        }

        if (null !== $request->enableSSLRedirection) {
            @$body['EnableSSLRedirection'] = $request->enableSSLRedirection;
        }

        if (null !== $request->idleTimeout) {
            @$body['IdleTimeout'] = $request->idleTimeout;
        }

        if (null !== $request->instanceType) {
            @$body['InstanceType'] = $request->instanceType;
        }

        if (null !== $request->isDefault) {
            @$body['IsDefault'] = $request->isDefault;
        }

        if (null !== $request->name) {
            @$body['Name'] = $request->name;
        }

        if (null !== $request->replicas) {
            @$body['Replicas'] = $request->replicas;
        }

        if (null !== $request->requestTimeout) {
            @$body['RequestTimeout'] = $request->requestTimeout;
        }

        if (null !== $request->vSwitchIds) {
            @$body['VSwitchIds'] = $request->vSwitchIds;
        }

        if (null !== $request->vpcId) {
            @$body['VpcId'] = $request->vpcId;
        }

        if (null !== $request->workspaceId) {
            @$body['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateGateway',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/gateways/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($GatewayId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateGatewayResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a private gateway.
     *
     * @param request - UpdateGatewayRequest
     *
     * @returns UpdateGatewayResponse
     *
     * @param string               $GatewayId
     * @param string               $ClusterId
     * @param UpdateGatewayRequest $request
     *
     * @return UpdateGatewayResponse
     */
    public function updateGateway($GatewayId, $ClusterId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateGatewayWithOptions($GatewayId, $ClusterId, $request, $headers, $runtime);
    }

    /**
     * Adds a gateway tag or updates an existing gateway tag.
     *
     * @remarks
     * *Make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/144261.html) of EAS before you call this operation.**
     *
     * @param request - UpdateGatewayLabelRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateGatewayLabelResponse
     *
     * @param string                    $ClusterId
     * @param string                    $GatewayId
     * @param UpdateGatewayLabelRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return UpdateGatewayLabelResponse
     */
    public function updateGatewayLabelWithOptions($ClusterId, $GatewayId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->labels) {
            @$body['Labels'] = $request->labels;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateGatewayLabel',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/gateways/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($GatewayId) . '/label',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateGatewayLabelResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds a gateway tag or updates an existing gateway tag.
     *
     * @remarks
     * *Make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/144261.html) of EAS before you call this operation.**
     *
     * @param request - UpdateGatewayLabelRequest
     *
     * @returns UpdateGatewayLabelResponse
     *
     * @param string                    $ClusterId
     * @param string                    $GatewayId
     * @param UpdateGatewayLabelRequest $request
     *
     * @return UpdateGatewayLabelResponse
     */
    public function updateGatewayLabel($ClusterId, $GatewayId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateGatewayLabelWithOptions($ClusterId, $GatewayId, $request, $headers, $runtime);
    }

    /**
     * Updates specific fields of a service group.
     *
     * @param request - UpdateGroupRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateGroupResponse
     *
     * @param string             $ClusterId
     * @param string             $GroupName
     * @param UpdateGroupRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return UpdateGroupResponse
     */
    public function updateGroupWithOptions($ClusterId, $GroupName, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->labels) {
            @$body['Labels'] = $request->labels;
        }

        if (null !== $request->network) {
            @$body['Network'] = $request->network;
        }

        if (null !== $request->trafficMode) {
            @$body['TrafficMode'] = $request->trafficMode;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateGroup',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/groups/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($GroupName) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates specific fields of a service group.
     *
     * @param request - UpdateGroupRequest
     *
     * @returns UpdateGroupResponse
     *
     * @param string             $ClusterId
     * @param string             $GroupName
     * @param UpdateGroupRequest $request
     *
     * @return UpdateGroupResponse
     */
    public function updateGroup($ClusterId, $GroupName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateGroupWithOptions($ClusterId, $GroupName, $request, $headers, $runtime);
    }

    /**
     * Updates the information of a dedicated resource group.
     *
     * @param request - UpdateResourceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateResourceResponse
     *
     * @param string                $ClusterId
     * @param string                $ResourceId
     * @param UpdateResourceRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return UpdateResourceResponse
     */
    public function updateResourceWithOptions($ClusterId, $ResourceId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->resourceName) {
            @$body['ResourceName'] = $request->resourceName;
        }

        if (null !== $request->selfManagedResourceOptions) {
            @$body['SelfManagedResourceOptions'] = $request->selfManagedResourceOptions;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateResource',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/resources/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ResourceId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateResourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the information of a dedicated resource group.
     *
     * @param request - UpdateResourceRequest
     *
     * @returns UpdateResourceResponse
     *
     * @param string                $ClusterId
     * @param string                $ResourceId
     * @param UpdateResourceRequest $request
     *
     * @return UpdateResourceResponse
     */
    public function updateResource($ClusterId, $ResourceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateResourceWithOptions($ClusterId, $ResourceId, $request, $headers, $runtime);
    }

    /**
     * Updates the configurations of a virtual private cloud (VPC) direct connection for a dedicated resource group.
     *
     * @param request - UpdateResourceDLinkRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateResourceDLinkResponse
     *
     * @param string                     $ClusterId
     * @param string                     $ResourceId
     * @param UpdateResourceDLinkRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return UpdateResourceDLinkResponse
     */
    public function updateResourceDLinkWithOptions($ClusterId, $ResourceId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->destinationCIDRs) {
            @$body['DestinationCIDRs'] = $request->destinationCIDRs;
        }

        if (null !== $request->securityGroupId) {
            @$body['SecurityGroupId'] = $request->securityGroupId;
        }

        if (null !== $request->vSwitchId) {
            @$body['VSwitchId'] = $request->vSwitchId;
        }

        if (null !== $request->vSwitchIdList) {
            @$body['VSwitchIdList'] = $request->vSwitchIdList;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateResourceDLink',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/resources/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ResourceId) . '/dlink',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateResourceDLinkResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the configurations of a virtual private cloud (VPC) direct connection for a dedicated resource group.
     *
     * @param request - UpdateResourceDLinkRequest
     *
     * @returns UpdateResourceDLinkResponse
     *
     * @param string                     $ClusterId
     * @param string                     $ResourceId
     * @param UpdateResourceDLinkRequest $request
     *
     * @return UpdateResourceDLinkResponse
     */
    public function updateResourceDLink($ClusterId, $ResourceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateResourceDLinkWithOptions($ClusterId, $ResourceId, $request, $headers, $runtime);
    }

    /**
     * Updates the scheduling status of machine instances in a dedicated resource group.
     *
     * @param request - UpdateResourceInstanceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateResourceInstanceResponse
     *
     * @param string                        $ClusterId
     * @param string                        $ResourceId
     * @param string                        $InstanceId
     * @param UpdateResourceInstanceRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return UpdateResourceInstanceResponse
     */
    public function updateResourceInstanceWithOptions($ClusterId, $ResourceId, $InstanceId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->action) {
            @$body['Action'] = $request->action;
        }

        if (null !== $request->newDiskPerformanceLevel) {
            @$body['NewDiskPerformanceLevel'] = $request->newDiskPerformanceLevel;
        }

        if (null !== $request->newDiskSize) {
            @$body['NewDiskSize'] = $request->newDiskSize;
        }

        if (null !== $request->reason) {
            @$body['Reason'] = $request->reason;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateResourceInstance',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/resources/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ResourceId) . '/instances/' . Url::percentEncode($InstanceId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateResourceInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the scheduling status of machine instances in a dedicated resource group.
     *
     * @param request - UpdateResourceInstanceRequest
     *
     * @returns UpdateResourceInstanceResponse
     *
     * @param string                        $ClusterId
     * @param string                        $ResourceId
     * @param string                        $InstanceId
     * @param UpdateResourceInstanceRequest $request
     *
     * @return UpdateResourceInstanceResponse
     */
    public function updateResourceInstance($ClusterId, $ResourceId, $InstanceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateResourceInstanceWithOptions($ClusterId, $ResourceId, $InstanceId, $request, $headers, $runtime);
    }

    /**
     * Updates the instance labels in a resource group.
     *
     * @param tmpReq - UpdateResourceInstanceLabelRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateResourceInstanceLabelResponse
     *
     * @param string                             $ClusterId
     * @param string                             $ResourceId
     * @param UpdateResourceInstanceLabelRequest $tmpReq
     * @param string[]                           $headers
     * @param RuntimeOptions                     $runtime
     *
     * @return UpdateResourceInstanceLabelResponse
     */
    public function updateResourceInstanceLabelWithOptions($ClusterId, $ResourceId, $tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new UpdateResourceInstanceLabelShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->instanceIds) {
            $request->instanceIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->instanceIds, 'InstanceIds', 'simple');
        }

        $query = [];
        if (null !== $request->allInstances) {
            @$query['AllInstances'] = $request->allInstances;
        }

        if (null !== $request->instanceIdsShrink) {
            @$query['InstanceIds'] = $request->instanceIdsShrink;
        }

        $body = [];
        if (null !== $request->labels) {
            @$body['Labels'] = $request->labels;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateResourceInstanceLabel',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/resources/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ResourceId) . '/label',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateResourceInstanceLabelResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the instance labels in a resource group.
     *
     * @param request - UpdateResourceInstanceLabelRequest
     *
     * @returns UpdateResourceInstanceLabelResponse
     *
     * @param string                             $ClusterId
     * @param string                             $ResourceId
     * @param UpdateResourceInstanceLabelRequest $request
     *
     * @return UpdateResourceInstanceLabelResponse
     */
    public function updateResourceInstanceLabel($ClusterId, $ResourceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateResourceInstanceLabelWithOptions($ClusterId, $ResourceId, $request, $headers, $runtime);
    }

    /**
     * Updates the model or processor of a service. If only the metadata.instance field is updated, this operation scales the service.
     *
     * @param request - UpdateServiceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateServiceResponse
     *
     * @param string               $ClusterId
     * @param string               $ServiceName
     * @param UpdateServiceRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return UpdateServiceResponse
     */
    public function updateServiceWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->memberToUpdate) {
            @$query['MemberToUpdate'] = $request->memberToUpdate;
        }

        if (null !== $request->updateType) {
            @$query['UpdateType'] = $request->updateType;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => $request->body,
        ]);
        $params = new Params([
            'action' => 'UpdateService',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ServiceName) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the model or processor of a service. If only the metadata.instance field is updated, this operation scales the service.
     *
     * @param request - UpdateServiceRequest
     *
     * @returns UpdateServiceResponse
     *
     * @param string               $ClusterId
     * @param string               $ServiceName
     * @param UpdateServiceRequest $request
     *
     * @return UpdateServiceResponse
     */
    public function updateService($ClusterId, $ServiceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateServiceWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime);
    }

    /**
     * Updates the Autoscaler configurations of a service.
     *
     * @param request - UpdateServiceAutoScalerRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateServiceAutoScalerResponse
     *
     * @param string                         $ClusterId
     * @param string                         $ServiceName
     * @param UpdateServiceAutoScalerRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return UpdateServiceAutoScalerResponse
     */
    public function updateServiceAutoScalerWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->behavior) {
            @$body['behavior'] = $request->behavior;
        }

        if (null !== $request->max) {
            @$body['max'] = $request->max;
        }

        if (null !== $request->min) {
            @$body['min'] = $request->min;
        }

        if (null !== $request->scaleStrategies) {
            @$body['scaleStrategies'] = $request->scaleStrategies;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateServiceAutoScaler',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ServiceName) . '/autoscaler',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateServiceAutoScalerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the Autoscaler configurations of a service.
     *
     * @param request - UpdateServiceAutoScalerRequest
     *
     * @returns UpdateServiceAutoScalerResponse
     *
     * @param string                         $ClusterId
     * @param string                         $ServiceName
     * @param UpdateServiceAutoScalerRequest $request
     *
     * @return UpdateServiceAutoScalerResponse
     */
    public function updateServiceAutoScaler($ClusterId, $ServiceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateServiceAutoScalerWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime);
    }

    /**
     * Updates the scheduled scaling configuration of a service.
     *
     * @param request - UpdateServiceCronScalerRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateServiceCronScalerResponse
     *
     * @param string                         $ClusterId
     * @param string                         $ServiceName
     * @param UpdateServiceCronScalerRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return UpdateServiceCronScalerResponse
     */
    public function updateServiceCronScalerWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->excludeDates) {
            @$body['ExcludeDates'] = $request->excludeDates;
        }

        if (null !== $request->scaleJobs) {
            @$body['ScaleJobs'] = $request->scaleJobs;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateServiceCronScaler',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ServiceName) . '/cronscaler',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateServiceCronScalerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the scheduled scaling configuration of a service.
     *
     * @param request - UpdateServiceCronScalerRequest
     *
     * @returns UpdateServiceCronScalerResponse
     *
     * @param string                         $ClusterId
     * @param string                         $ServiceName
     * @param UpdateServiceCronScalerRequest $request
     *
     * @return UpdateServiceCronScalerResponse
     */
    public function updateServiceCronScaler($ClusterId, $ServiceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateServiceCronScalerWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime);
    }

    /**
     * Updates the attributes of a service instance. Currently, only isolating service instances is supported.
     *
     * @remarks
     * *Before you call this operation, make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/144261.html) of EAS.**
     *
     * @param request - UpdateServiceInstanceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateServiceInstanceResponse
     *
     * @param string                       $ClusterId
     * @param string                       $ServiceName
     * @param string                       $InstanceName
     * @param UpdateServiceInstanceRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return UpdateServiceInstanceResponse
     */
    public function updateServiceInstanceWithOptions($ClusterId, $ServiceName, $InstanceName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->isReplica) {
            @$query['IsReplica'] = $request->isReplica;
        }

        $body = [];
        if (null !== $request->detach) {
            @$body['Detach'] = $request->detach;
        }

        if (null !== $request->hibernate) {
            @$body['Hibernate'] = $request->hibernate;
        }

        if (null !== $request->isolate) {
            @$body['Isolate'] = $request->isolate;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateServiceInstance',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ServiceName) . '/instances/' . Url::percentEncode($InstanceName) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateServiceInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the attributes of a service instance. Currently, only isolating service instances is supported.
     *
     * @remarks
     * *Before you call this operation, make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/144261.html) of EAS.**
     *
     * @param request - UpdateServiceInstanceRequest
     *
     * @returns UpdateServiceInstanceResponse
     *
     * @param string                       $ClusterId
     * @param string                       $ServiceName
     * @param string                       $InstanceName
     * @param UpdateServiceInstanceRequest $request
     *
     * @return UpdateServiceInstanceResponse
     */
    public function updateServiceInstance($ClusterId, $ServiceName, $InstanceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateServiceInstanceWithOptions($ClusterId, $ServiceName, $InstanceName, $request, $headers, $runtime);
    }

    /**
     * Creates a service tag or updates an existing service tag.
     *
     * @param request - UpdateServiceLabelRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateServiceLabelResponse
     *
     * @param string                    $ClusterId
     * @param string                    $ServiceName
     * @param UpdateServiceLabelRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return UpdateServiceLabelResponse
     */
    public function updateServiceLabelWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->labels) {
            @$body['Labels'] = $request->labels;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateServiceLabel',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ServiceName) . '/label',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateServiceLabelResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a service tag or updates an existing service tag.
     *
     * @param request - UpdateServiceLabelRequest
     *
     * @returns UpdateServiceLabelResponse
     *
     * @param string                    $ClusterId
     * @param string                    $ServiceName
     * @param UpdateServiceLabelRequest $request
     *
     * @return UpdateServiceLabelResponse
     */
    public function updateServiceLabel($ClusterId, $ServiceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateServiceLabelWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime);
    }

    /**
     * Updates the traffic mirror configuration of a service.
     *
     * @remarks
     * Updates the traffic mirror configuration of a service. Before calling this operation, you must enable traffic mirroring for the target service by calling CreateServiceMirror. If traffic mirroring is not enabled, an InvalidServiceMirror.NotFound error is returned.
     *
     * @param request - UpdateServiceMirrorRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateServiceMirrorResponse
     *
     * @param string                     $ClusterId
     * @param string                     $ServiceName
     * @param UpdateServiceMirrorRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return UpdateServiceMirrorResponse
     */
    public function updateServiceMirrorWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->ratio) {
            @$body['Ratio'] = $request->ratio;
        }

        if (null !== $request->target) {
            @$body['Target'] = $request->target;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateServiceMirror',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ServiceName) . '/mirror',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateServiceMirrorResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the traffic mirror configuration of a service.
     *
     * @remarks
     * Updates the traffic mirror configuration of a service. Before calling this operation, you must enable traffic mirroring for the target service by calling CreateServiceMirror. If traffic mirroring is not enabled, an InvalidServiceMirror.NotFound error is returned.
     *
     * @param request - UpdateServiceMirrorRequest
     *
     * @returns UpdateServiceMirrorResponse
     *
     * @param string                     $ClusterId
     * @param string                     $ServiceName
     * @param UpdateServiceMirrorRequest $request
     *
     * @return UpdateServiceMirrorResponse
     */
    public function updateServiceMirror($ClusterId, $ServiceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateServiceMirrorWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime);
    }

    /**
     * Updates the service rollout plan.
     *
     * @remarks
     * ## Request description
     * - **Provide at least one parameter**: You must specify at least one of the Partition, Batch, or Paused parameters in the request.
     * - **Mutually exclusive policies**: You cannot provide both Partition and Batch configurations at the same time.
     * - **Immediate effect**: Updates take effect immediately and affect the ongoing service rollout process.
     * - **Rollback operations**: You can roll back to a previous version by increasing the Partition value. However, this is not triggered automatically and requires you to manually update the service image.
     * - **Pausing does not affect parameters**: Pausing the rollout does not change the configured Partition or Batch parameters. It only pauses the execution of the current policy.
     *
     * @param request - UpdateServiceRolloutRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateServiceRolloutResponse
     *
     * @param string                      $ClusterId
     * @param string                      $ServiceName
     * @param UpdateServiceRolloutRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return UpdateServiceRolloutResponse
     */
    public function updateServiceRolloutWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->batch) {
            @$body['Batch'] = $request->batch;
        }

        if (null !== $request->partition) {
            @$body['Partition'] = $request->partition;
        }

        if (null !== $request->paused) {
            @$body['Paused'] = $request->paused;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateServiceRollout',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ServiceName) . '/rollout',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateServiceRolloutResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the service rollout plan.
     *
     * @remarks
     * ## Request description
     * - **Provide at least one parameter**: You must specify at least one of the Partition, Batch, or Paused parameters in the request.
     * - **Mutually exclusive policies**: You cannot provide both Partition and Batch configurations at the same time.
     * - **Immediate effect**: Updates take effect immediately and affect the ongoing service rollout process.
     * - **Rollback operations**: You can roll back to a previous version by increasing the Partition value. However, this is not triggered automatically and requires you to manually update the service image.
     * - **Pausing does not affect parameters**: Pausing the rollout does not change the configured Partition or Batch parameters. It only pauses the execution of the current policy.
     *
     * @param request - UpdateServiceRolloutRequest
     *
     * @returns UpdateServiceRolloutResponse
     *
     * @param string                      $ClusterId
     * @param string                      $ServiceName
     * @param UpdateServiceRolloutRequest $request
     *
     * @return UpdateServiceRolloutResponse
     */
    public function updateServiceRollout($ClusterId, $ServiceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateServiceRolloutWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime);
    }

    /**
     * Updates the safety lock of a service to minimize misoperations on the service.
     *
     * @param request - UpdateServiceSafetyLockRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateServiceSafetyLockResponse
     *
     * @param string                         $ClusterId
     * @param string                         $ServiceName
     * @param UpdateServiceSafetyLockRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return UpdateServiceSafetyLockResponse
     */
    public function updateServiceSafetyLockWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->lock) {
            @$body['Lock'] = $request->lock;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateServiceSafetyLock',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ServiceName) . '/lock',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateServiceSafetyLockResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the safety lock of a service to minimize misoperations on the service.
     *
     * @param request - UpdateServiceSafetyLockRequest
     *
     * @returns UpdateServiceSafetyLockResponse
     *
     * @param string                         $ClusterId
     * @param string                         $ServiceName
     * @param UpdateServiceSafetyLockRequest $request
     *
     * @return UpdateServiceSafetyLockResponse
     */
    public function updateServiceSafetyLock($ClusterId, $ServiceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateServiceSafetyLockWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime);
    }

    /**
     * Updates the current version of a service to a historical version to enable rollback.
     *
     * @param request - UpdateServiceVersionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateServiceVersionResponse
     *
     * @param string                      $ClusterId
     * @param string                      $ServiceName
     * @param UpdateServiceVersionRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return UpdateServiceVersionResponse
     */
    public function updateServiceVersionWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->version) {
            @$body['Version'] = $request->version;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateServiceVersion',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ServiceName) . '/version',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateServiceVersionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the current version of a service to a historical version to enable rollback.
     *
     * @param request - UpdateServiceVersionRequest
     *
     * @returns UpdateServiceVersionResponse
     *
     * @param string                      $ClusterId
     * @param string                      $ServiceName
     * @param UpdateServiceVersionRequest $request
     *
     * @return UpdateServiceVersionResponse
     */
    public function updateServiceVersion($ClusterId, $ServiceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateServiceVersionWithOptions($ClusterId, $ServiceName, $request, $headers, $runtime);
    }

    /**
     * Updates the remarks for a service version.
     *
     * @remarks
     * Updates the traffic mirroring configuration for a service. Before you call this operation, you must first enable traffic mirroring for the target service by calling CreateServiceMirror. If traffic mirroring is not enabled, the InvalidServiceMirror.NotFound error is returned.
     *
     * @param request - UpdateServiceVersionRemarkRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateServiceVersionRemarkResponse
     *
     * @param string                            $ClusterId
     * @param string                            $ServiceName
     * @param string                            $Version
     * @param UpdateServiceVersionRemarkRequest $request
     * @param string[]                          $headers
     * @param RuntimeOptions                    $runtime
     *
     * @return UpdateServiceVersionRemarkResponse
     */
    public function updateServiceVersionRemarkWithOptions($ClusterId, $ServiceName, $Version, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->remark) {
            @$body['Remark'] = $request->remark;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateServiceVersionRemark',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/services/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($ServiceName) . '/version/' . Url::percentEncode($Version) . '/remark',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateServiceVersionRemarkResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the remarks for a service version.
     *
     * @remarks
     * Updates the traffic mirroring configuration for a service. Before you call this operation, you must first enable traffic mirroring for the target service by calling CreateServiceMirror. If traffic mirroring is not enabled, the InvalidServiceMirror.NotFound error is returned.
     *
     * @param request - UpdateServiceVersionRemarkRequest
     *
     * @returns UpdateServiceVersionRemarkResponse
     *
     * @param string                            $ClusterId
     * @param string                            $ServiceName
     * @param string                            $Version
     * @param UpdateServiceVersionRemarkRequest $request
     *
     * @return UpdateServiceVersionRemarkResponse
     */
    public function updateServiceVersionRemark($ClusterId, $ServiceName, $Version, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateServiceVersionRemarkWithOptions($ClusterId, $ServiceName, $Version, $request, $headers, $runtime);
    }

    /**
     * Updates the information of a virtual resource group.
     *
     * @param request - UpdateVirtualResourceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateVirtualResourceResponse
     *
     * @param string                       $ClusterId
     * @param string                       $VirtualResourceId
     * @param UpdateVirtualResourceRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return UpdateVirtualResourceResponse
     */
    public function updateVirtualResourceWithOptions($ClusterId, $VirtualResourceId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->disableSpotProtectionPeriod) {
            @$body['DisableSpotProtectionPeriod'] = $request->disableSpotProtectionPeriod;
        }

        if (null !== $request->resources) {
            @$body['Resources'] = $request->resources;
        }

        if (null !== $request->virtualResourceName) {
            @$body['VirtualResourceName'] = $request->virtualResourceName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateVirtualResource',
            'version' => '2021-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/virtualresources/' . Url::percentEncode($ClusterId) . '/' . Url::percentEncode($VirtualResourceId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateVirtualResourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the information of a virtual resource group.
     *
     * @param request - UpdateVirtualResourceRequest
     *
     * @returns UpdateVirtualResourceResponse
     *
     * @param string                       $ClusterId
     * @param string                       $VirtualResourceId
     * @param UpdateVirtualResourceRequest $request
     *
     * @return UpdateVirtualResourceResponse
     */
    public function updateVirtualResource($ClusterId, $VirtualResourceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateVirtualResourceWithOptions($ClusterId, $VirtualResourceId, $request, $headers, $runtime);
    }
}
