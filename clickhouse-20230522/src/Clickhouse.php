<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Clickhouse\V20230522;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\AttachWhitelistTemplateToInstanceRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\AttachWhitelistTemplateToInstanceResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\ChangeResourceGroupRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\ChangeResourceGroupResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\CreateAccountRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\CreateAccountResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\CreateAccountShrinkRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\CreateBackupPolicyRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\CreateBackupPolicyResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\CreateDBInstanceRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\CreateDBInstanceResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\CreateDBInstanceShrinkRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\CreateDBRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\CreateDBResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\CreateEndpointRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\CreateEndpointResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\CreateLangfuseInstanceRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\CreateLangfuseInstanceResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\CreateLangfuseInstanceShrinkRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\CreateLangfuseOrgMemberRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\CreateLangfuseOrgMemberResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\CreateLangfuseOrgRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\CreateLangfuseOrgResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\CreateLangfuseProjectRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\CreateLangfuseProjectResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\CreateLangfuseUserRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\CreateLangfuseUserResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\CreateWhitelistTemplateRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\CreateWhitelistTemplateResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DeleteAccountRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DeleteAccountResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DeleteBackupPolicyRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DeleteBackupPolicyResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DeleteDBInstanceRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DeleteDBInstanceResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DeleteDBRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DeleteDBResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DeleteEndpointRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DeleteEndpointResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DeleteLangfuseInstanceRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DeleteLangfuseInstanceResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DeleteLangfuseOrgMembershipRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DeleteLangfuseOrgMembershipResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DeleteLangfuseOrgRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DeleteLangfuseOrgResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DeleteLangfuseProjectRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DeleteLangfuseProjectResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DeleteLangfuseUserRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DeleteLangfuseUserResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DeleteWhitelistTemplateRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DeleteWhitelistTemplateResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeAccountAuthorityRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeAccountAuthorityResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeAccountsRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeAccountsResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeBackupPolicyRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeBackupPolicyResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeBackupsRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeBackupsResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeDBInstanceAttributeRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeDBInstanceAttributeResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeDBInstanceConfigChangeLogRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeDBInstanceConfigChangeLogResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeDBInstanceConfigRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeDBInstanceConfigResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeDBInstanceDataSourcesRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeDBInstanceDataSourcesResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeDBInstancesRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeDBInstancesResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeEndpointsRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeEndpointsResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeLangfuseEndpointsRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeLangfuseEndpointsResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeLangfuseInstanceAttributeRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeLangfuseInstanceAttributeResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeLangfuseOrgMembershipsRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeLangfuseOrgMembershipsResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeLangfuseOrgsRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeLangfuseOrgsResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeLangfuseProjectMembershipsRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeLangfuseProjectMembershipsResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeLangfuseProjectsRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeLangfuseProjectsResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeLangfuseSecurityIPListRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeLangfuseSecurityIPListResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeLangfuseSSOSettingsRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeLangfuseSSOSettingsResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeLangfuseUserRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeLangfuseUserResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeLangfuseUsersRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeLangfuseUsersResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeProcessListRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeProcessListResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeRegionsResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeSecurityIPListRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeSecurityIPListResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeSlowLogRecordsRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeSlowLogRecordsResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeSlowLogTrendRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeSlowLogTrendResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DetachWhitelistTemplateToInstanceRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DetachWhitelistTemplateToInstanceResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\GetWhitelistTemplateRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\GetWhitelistTemplateResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\KillProcessRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\KillProcessResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\ListClickHouseDBTimezonesRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\ListClickHouseDBTimezonesResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\ListInstanceLinkedWhitelistTemplatesRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\ListInstanceLinkedWhitelistTemplatesResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\ListWhitelistTemplatesRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\ListWhitelistTemplatesResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\ModifyAccountAuthorityRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\ModifyAccountAuthorityResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\ModifyAccountAuthorityShrinkRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\ModifyAccountDescriptionRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\ModifyAccountDescriptionResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\ModifyBackupPolicyRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\ModifyBackupPolicyResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\ModifyDBInstanceAttributeRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\ModifyDBInstanceAttributeResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\ModifyDBInstanceClassRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\ModifyDBInstanceClassResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\ModifyDBInstanceClassShrinkRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\ModifyDBInstanceConfigRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\ModifyDBInstanceConfigResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\ModifyDBInstanceConnectionStringRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\ModifyDBInstanceConnectionStringResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\ModifyLangfuseLoginSettingsRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\ModifyLangfuseLoginSettingsResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\ModifyLangfuseOrgMembershipRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\ModifyLangfuseOrgMembershipResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\ModifyLangfuseProjectMembershipRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\ModifyLangfuseProjectMembershipResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\ModifyLangfuseSecurityIPListRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\ModifyLangfuseSecurityIPListResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\ModifyLangfuseUserAllowOrgCreationRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\ModifyLangfuseUserAllowOrgCreationResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\ModifySecurityIPListRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\ModifySecurityIPListResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\ResetAccountPasswordRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\ResetAccountPasswordResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\ResetLangfuseUserPasswordRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\ResetLangfuseUserPasswordResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\RestartDBInstanceRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\RestartDBInstanceResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\StartDBInstanceRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\StartDBInstanceResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\StopDBInstanceRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\StopDBInstanceResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\UpdateWhitelistTemplateRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\UpdateWhitelistTemplateResponse;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\UpgradeMinorVersionRequest;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\UpgradeMinorVersionResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class Clickhouse extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'clickhouse';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->_endpointMap = [
            'ap-northeast-2-pop' => 'clickhouse.aliyuncs.com',
            'ap-southeast-1' => 'clickhouse.aliyuncs.com',
            'cn-beijing' => 'clickhouse.aliyuncs.com',
            'cn-beijing-finance-1' => 'clickhouse.aliyuncs.com',
            'cn-beijing-finance-pop' => 'clickhouse.aliyuncs.com',
            'cn-beijing-gov-1' => 'clickhouse.aliyuncs.com',
            'cn-beijing-nu16-b01' => 'clickhouse.aliyuncs.com',
            'cn-edge-1' => 'clickhouse.aliyuncs.com',
            'cn-fujian' => 'clickhouse.aliyuncs.com',
            'cn-haidian-cm12-c01' => 'clickhouse.aliyuncs.com',
            'cn-hangzhou' => 'clickhouse.aliyuncs.com',
            'cn-hangzhou-bj-b01' => 'clickhouse.aliyuncs.com',
            'cn-hangzhou-finance' => 'clickhouse.aliyuncs.com',
            'cn-hangzhou-internal-prod-1' => 'clickhouse.aliyuncs.com',
            'cn-hangzhou-internal-test-1' => 'clickhouse.aliyuncs.com',
            'cn-hangzhou-internal-test-2' => 'clickhouse.aliyuncs.com',
            'cn-hangzhou-internal-test-3' => 'clickhouse.aliyuncs.com',
            'cn-hangzhou-test-306' => 'clickhouse.aliyuncs.com',
            'cn-hongkong' => 'clickhouse.aliyuncs.com',
            'cn-hongkong-finance-pop' => 'clickhouse.aliyuncs.com',
            'cn-north-2-gov-1' => 'clickhouse.aliyuncs.com',
            'cn-qingdao' => 'clickhouse.aliyuncs.com',
            'cn-qingdao-nebula' => 'clickhouse.aliyuncs.com',
            'cn-shanghai' => 'clickhouse.aliyuncs.com',
            'cn-shanghai-et15-b01' => 'clickhouse.aliyuncs.com',
            'cn-shanghai-et2-b01' => 'clickhouse.aliyuncs.com',
            'cn-shanghai-finance-1' => 'clickhouse.aliyuncs.com',
            'cn-shanghai-inner' => 'clickhouse.aliyuncs.com',
            'cn-shanghai-internal-test-1' => 'clickhouse.aliyuncs.com',
            'cn-shenzhen' => 'clickhouse.aliyuncs.com',
            'cn-shenzhen-finance-1' => 'clickhouse.aliyuncs.com',
            'cn-shenzhen-inner' => 'clickhouse.aliyuncs.com',
            'cn-shenzhen-st4-d01' => 'clickhouse.aliyuncs.com',
            'cn-shenzhen-su18-b01' => 'clickhouse.aliyuncs.com',
            'cn-wuhan' => 'clickhouse.aliyuncs.com',
            'cn-yushanfang' => 'clickhouse.aliyuncs.com',
            'cn-zhangbei-na61-b01' => 'clickhouse.aliyuncs.com',
            'cn-zhangjiakou-na62-a01' => 'clickhouse.aliyuncs.com',
            'cn-zhengzhou-nebula-1' => 'clickhouse.aliyuncs.com',
            'eu-west-1-oxs' => 'clickhouse.aliyuncs.com',
            'me-east-1' => 'clickhouse.aliyuncs.com',
            'rus-west-1-pop' => 'clickhouse.aliyuncs.com',
            'us-east-1' => 'clickhouse.aliyuncs.com',
            'us-west-1' => 'clickhouse.aliyuncs.com',
            'ap-southeast-3' => 'clickhouse.aliyuncs.com',
            'ap-southeast-7' => 'clickhouse.aliyuncs.com',
        ];
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('clickhouse', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * Associates instances with a whitelist template.
     *
     * @param request - AttachWhitelistTemplateToInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AttachWhitelistTemplateToInstanceResponse
     *
     * @param AttachWhitelistTemplateToInstanceRequest $request
     * @param RuntimeOptions                           $runtime
     *
     * @return AttachWhitelistTemplateToInstanceResponse
     */
    public function attachWhitelistTemplateToInstanceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->templateId) {
            @$query['TemplateId'] = $request->templateId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AttachWhitelistTemplateToInstance',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AttachWhitelistTemplateToInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Associates instances with a whitelist template.
     *
     * @param request - AttachWhitelistTemplateToInstanceRequest
     *
     * @returns AttachWhitelistTemplateToInstanceResponse
     *
     * @param AttachWhitelistTemplateToInstanceRequest $request
     *
     * @return AttachWhitelistTemplateToInstanceResponse
     */
    public function attachWhitelistTemplateToInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->attachWhitelistTemplateToInstanceWithOptions($request, $runtime);
    }

    /**
     * Modifies the resource group of a ClickHouse Enterprise instance.
     *
     * @param request - ChangeResourceGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ChangeResourceGroupResponse
     *
     * @param ChangeResourceGroupRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return ChangeResourceGroupResponse
     */
    public function changeResourceGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->resourceId) {
            @$query['ResourceId'] = $request->resourceId;
        }

        if (null !== $request->resourceRegionId) {
            @$query['ResourceRegionId'] = $request->resourceRegionId;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ChangeResourceGroup',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ChangeResourceGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the resource group of a ClickHouse Enterprise instance.
     *
     * @param request - ChangeResourceGroupRequest
     *
     * @returns ChangeResourceGroupResponse
     *
     * @param ChangeResourceGroupRequest $request
     *
     * @return ChangeResourceGroupResponse
     */
    public function changeResourceGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->changeResourceGroupWithOptions($request, $runtime);
    }

    /**
     * Creates a database account for an ApsaraDB for ClickHouse Enterprise Edition cluster.
     *
     * @param tmpReq - CreateAccountRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAccountResponse
     *
     * @param CreateAccountRequest $tmpReq
     * @param RuntimeOptions       $runtime
     *
     * @return CreateAccountResponse
     */
    public function createAccountWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateAccountShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->dmlAuthSetting) {
            $request->dmlAuthSettingShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->dmlAuthSetting, 'DmlAuthSetting', 'json');
        }

        $query = [];
        if (null !== $request->account) {
            @$query['Account'] = $request->account;
        }

        if (null !== $request->accountType) {
            @$query['AccountType'] = $request->accountType;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->dmlAuthSettingShrink) {
            @$query['DmlAuthSetting'] = $request->dmlAuthSettingShrink;
        }

        if (null !== $request->password) {
            @$query['Password'] = $request->password;
        }

        if (null !== $request->product) {
            @$query['Product'] = $request->product;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateAccount',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateAccountResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a database account for an ApsaraDB for ClickHouse Enterprise Edition cluster.
     *
     * @param request - CreateAccountRequest
     *
     * @returns CreateAccountResponse
     *
     * @param CreateAccountRequest $request
     *
     * @return CreateAccountResponse
     */
    public function createAccount($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createAccountWithOptions($request, $runtime);
    }

    /**
     * Creates a backup policy for a specified ApsaraDB for ClickHouse Enterprise Edition cluster.
     *
     * @param request - CreateBackupPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateBackupPolicyResponse
     *
     * @param CreateBackupPolicyRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return CreateBackupPolicyResponse
     */
    public function createBackupPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->backupRetentionPeriod) {
            @$query['BackupRetentionPeriod'] = $request->backupRetentionPeriod;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->preferredBackupPeriod) {
            @$query['PreferredBackupPeriod'] = $request->preferredBackupPeriod;
        }

        if (null !== $request->preferredBackupTime) {
            @$query['PreferredBackupTime'] = $request->preferredBackupTime;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateBackupPolicy',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateBackupPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a backup policy for a specified ApsaraDB for ClickHouse Enterprise Edition cluster.
     *
     * @param request - CreateBackupPolicyRequest
     *
     * @returns CreateBackupPolicyResponse
     *
     * @param CreateBackupPolicyRequest $request
     *
     * @return CreateBackupPolicyResponse
     */
    public function createBackupPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createBackupPolicyWithOptions($request, $runtime);
    }

    /**
     * Creates a database.
     *
     * @param request - CreateDBRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDBResponse
     *
     * @param CreateDBRequest $request
     * @param RuntimeOptions  $runtime
     *
     * @return CreateDBResponse
     */
    public function createDBWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->comment) {
            @$query['Comment'] = $request->comment;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->DBName) {
            @$query['DBName'] = $request->DBName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateDB',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateDBResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a database.
     *
     * @param request - CreateDBRequest
     *
     * @returns CreateDBResponse
     *
     * @param CreateDBRequest $request
     *
     * @return CreateDBResponse
     */
    public function createDB($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createDBWithOptions($request, $runtime);
    }

    /**
     * Creates an ApsaraDB for ClickHouse Enterprise Edition cluster.
     *
     * @param tmpReq - CreateDBInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDBInstanceResponse
     *
     * @param CreateDBInstanceRequest $tmpReq
     * @param RuntimeOptions          $runtime
     *
     * @return CreateDBInstanceResponse
     */
    public function createDBInstanceWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateDBInstanceShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->multiZone) {
            $request->multiZoneShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->multiZone, 'MultiZone', 'json');
        }

        $query = [];
        if (null !== $request->backupSetId) {
            @$query['BackupSetId'] = $request->backupSetId;
        }

        if (null !== $request->category) {
            @$query['Category'] = $request->category;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->DBInstanceDescription) {
            @$query['DBInstanceDescription'] = $request->DBInstanceDescription;
        }

        if (null !== $request->DBTimeZone) {
            @$query['DBTimeZone'] = $request->DBTimeZone;
        }

        if (null !== $request->deploySchema) {
            @$query['DeploySchema'] = $request->deploySchema;
        }

        if (null !== $request->engine) {
            @$query['Engine'] = $request->engine;
        }

        if (null !== $request->engineVersion) {
            @$query['EngineVersion'] = $request->engineVersion;
        }

        if (null !== $request->multiZoneShrink) {
            @$query['MultiZone'] = $request->multiZoneShrink;
        }

        if (null !== $request->nodeCount) {
            @$query['NodeCount'] = $request->nodeCount;
        }

        if (null !== $request->nodeScaleMax) {
            @$query['NodeScaleMax'] = $request->nodeScaleMax;
        }

        if (null !== $request->nodeScaleMin) {
            @$query['NodeScaleMin'] = $request->nodeScaleMin;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->scaleMax) {
            @$query['ScaleMax'] = $request->scaleMax;
        }

        if (null !== $request->scaleMin) {
            @$query['ScaleMin'] = $request->scaleMin;
        }

        if (null !== $request->sourceDBInstanceId) {
            @$query['SourceDBInstanceId'] = $request->sourceDBInstanceId;
        }

        if (null !== $request->storageQuota) {
            @$query['StorageQuota'] = $request->storageQuota;
        }

        if (null !== $request->storageType) {
            @$query['StorageType'] = $request->storageType;
        }

        if (null !== $request->tags) {
            @$query['Tags'] = $request->tags;
        }

        if (null !== $request->vpcId) {
            @$query['VpcId'] = $request->vpcId;
        }

        if (null !== $request->vswitchId) {
            @$query['VswitchId'] = $request->vswitchId;
        }

        if (null !== $request->zoneId) {
            @$query['ZoneId'] = $request->zoneId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateDBInstance',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateDBInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an ApsaraDB for ClickHouse Enterprise Edition cluster.
     *
     * @param request - CreateDBInstanceRequest
     *
     * @returns CreateDBInstanceResponse
     *
     * @param CreateDBInstanceRequest $request
     *
     * @return CreateDBInstanceResponse
     */
    public function createDBInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createDBInstanceWithOptions($request, $runtime);
    }

    /**
     * Creates a public endpoint.
     *
     * @param request - CreateEndpointRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateEndpointResponse
     *
     * @param CreateEndpointRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return CreateEndpointResponse
     */
    public function createEndpointWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->computingGroupId) {
            @$query['ComputingGroupId'] = $request->computingGroupId;
        }

        if (null !== $request->connectionPrefix) {
            @$query['ConnectionPrefix'] = $request->connectionPrefix;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->DBInstanceNetType) {
            @$query['DBInstanceNetType'] = $request->DBInstanceNetType;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateEndpoint',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateEndpointResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a public endpoint.
     *
     * @param request - CreateEndpointRequest
     *
     * @returns CreateEndpointResponse
     *
     * @param CreateEndpointRequest $request
     *
     * @return CreateEndpointResponse
     */
    public function createEndpoint($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createEndpointWithOptions($request, $runtime);
    }

    /**
     * Creates a Langfuse instance.
     *
     * @param tmpReq - CreateLangfuseInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateLangfuseInstanceResponse
     *
     * @param CreateLangfuseInstanceRequest $tmpReq
     * @param RuntimeOptions                $runtime
     *
     * @return CreateLangfuseInstanceResponse
     */
    public function createLangfuseInstanceWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateLangfuseInstanceShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->multiZone) {
            $request->multiZoneShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->multiZone, 'MultiZone', 'json');
        }

        $query = [];
        if (null !== $request->clickHouseInstanceId) {
            @$query['ClickHouseInstanceId'] = $request->clickHouseInstanceId;
        }

        if (null !== $request->clickHouseInstanceType) {
            @$query['ClickHouseInstanceType'] = $request->clickHouseInstanceType;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->multiZoneShrink) {
            @$query['MultiZone'] = $request->multiZoneShrink;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateLangfuseInstance',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateLangfuseInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a Langfuse instance.
     *
     * @param request - CreateLangfuseInstanceRequest
     *
     * @returns CreateLangfuseInstanceResponse
     *
     * @param CreateLangfuseInstanceRequest $request
     *
     * @return CreateLangfuseInstanceResponse
     */
    public function createLangfuseInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createLangfuseInstanceWithOptions($request, $runtime);
    }

    /**
     * Creates a Langfuse organization.
     *
     * @param request - CreateLangfuseOrgRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateLangfuseOrgResponse
     *
     * @param CreateLangfuseOrgRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return CreateLangfuseOrgResponse
     */
    public function createLangfuseOrgWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->ownerEmail) {
            @$query['OwnerEmail'] = $request->ownerEmail;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateLangfuseOrg',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateLangfuseOrgResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a Langfuse organization.
     *
     * @param request - CreateLangfuseOrgRequest
     *
     * @returns CreateLangfuseOrgResponse
     *
     * @param CreateLangfuseOrgRequest $request
     *
     * @return CreateLangfuseOrgResponse
     */
    public function createLangfuseOrg($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createLangfuseOrgWithOptions($request, $runtime);
    }

    /**
     * Adds a user to a Langfuse organization.
     *
     * @param request - CreateLangfuseOrgMemberRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateLangfuseOrgMemberResponse
     *
     * @param CreateLangfuseOrgMemberRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return CreateLangfuseOrgMemberResponse
     */
    public function createLangfuseOrgMemberWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->email) {
            @$query['Email'] = $request->email;
        }

        if (null !== $request->organizationId) {
            @$query['OrganizationId'] = $request->organizationId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->role) {
            @$query['Role'] = $request->role;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateLangfuseOrgMember',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateLangfuseOrgMemberResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds a user to a Langfuse organization.
     *
     * @param request - CreateLangfuseOrgMemberRequest
     *
     * @returns CreateLangfuseOrgMemberResponse
     *
     * @param CreateLangfuseOrgMemberRequest $request
     *
     * @return CreateLangfuseOrgMemberResponse
     */
    public function createLangfuseOrgMember($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createLangfuseOrgMemberWithOptions($request, $runtime);
    }

    /**
     * Creates a Langfuse project.
     *
     * @param request - CreateLangfuseProjectRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateLangfuseProjectResponse
     *
     * @param CreateLangfuseProjectRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return CreateLangfuseProjectResponse
     */
    public function createLangfuseProjectWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->organizationId) {
            @$query['OrganizationId'] = $request->organizationId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateLangfuseProject',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateLangfuseProjectResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a Langfuse project.
     *
     * @param request - CreateLangfuseProjectRequest
     *
     * @returns CreateLangfuseProjectResponse
     *
     * @param CreateLangfuseProjectRequest $request
     *
     * @return CreateLangfuseProjectResponse
     */
    public function createLangfuseProject($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createLangfuseProjectWithOptions($request, $runtime);
    }

    /**
     * Creates a Langfuse user.
     *
     * @param request - CreateLangfuseUserRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateLangfuseUserResponse
     *
     * @param CreateLangfuseUserRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return CreateLangfuseUserResponse
     */
    public function createLangfuseUserWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->allowOrgCreation) {
            @$query['AllowOrgCreation'] = $request->allowOrgCreation;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->email) {
            @$query['Email'] = $request->email;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->orgRole) {
            @$query['OrgRole'] = $request->orgRole;
        }

        if (null !== $request->organizationId) {
            @$query['OrganizationId'] = $request->organizationId;
        }

        if (null !== $request->password) {
            @$query['Password'] = $request->password;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateLangfuseUser',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateLangfuseUserResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a Langfuse user.
     *
     * @param request - CreateLangfuseUserRequest
     *
     * @returns CreateLangfuseUserResponse
     *
     * @param CreateLangfuseUserRequest $request
     *
     * @return CreateLangfuseUserResponse
     */
    public function createLangfuseUser($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createLangfuseUserWithOptions($request, $runtime);
    }

    /**
     * Creates a whitelist template.
     *
     * @param request - CreateWhitelistTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateWhitelistTemplateResponse
     *
     * @param CreateWhitelistTemplateRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return CreateWhitelistTemplateResponse
     */
    public function createWhitelistTemplateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->templateName) {
            @$query['TemplateName'] = $request->templateName;
        }

        $body = [];
        if (null !== $request->securityIPList) {
            @$body['SecurityIPList'] = $request->securityIPList;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateWhitelistTemplate',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateWhitelistTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a whitelist template.
     *
     * @param request - CreateWhitelistTemplateRequest
     *
     * @returns CreateWhitelistTemplateResponse
     *
     * @param CreateWhitelistTemplateRequest $request
     *
     * @return CreateWhitelistTemplateResponse
     */
    public function createWhitelistTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createWhitelistTemplateWithOptions($request, $runtime);
    }

    /**
     * Deletes an account.
     *
     * @param request - DeleteAccountRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteAccountResponse
     *
     * @param DeleteAccountRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return DeleteAccountResponse
     */
    public function deleteAccountWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->account) {
            @$query['Account'] = $request->account;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->product) {
            @$query['Product'] = $request->product;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteAccount',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteAccountResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an account.
     *
     * @param request - DeleteAccountRequest
     *
     * @returns DeleteAccountResponse
     *
     * @param DeleteAccountRequest $request
     *
     * @return DeleteAccountResponse
     */
    public function deleteAccount($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteAccountWithOptions($request, $runtime);
    }

    /**
     * Deletes the backup policy of an ApsaraDB for ClickHouse Enterprise Edition cluster.
     *
     * @param request - DeleteBackupPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteBackupPolicyResponse
     *
     * @param DeleteBackupPolicyRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return DeleteBackupPolicyResponse
     */
    public function deleteBackupPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteBackupPolicy',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteBackupPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes the backup policy of an ApsaraDB for ClickHouse Enterprise Edition cluster.
     *
     * @param request - DeleteBackupPolicyRequest
     *
     * @returns DeleteBackupPolicyResponse
     *
     * @param DeleteBackupPolicyRequest $request
     *
     * @return DeleteBackupPolicyResponse
     */
    public function deleteBackupPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteBackupPolicyWithOptions($request, $runtime);
    }

    /**
     * Deletes a database.
     *
     * @param request - DeleteDBRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDBResponse
     *
     * @param DeleteDBRequest $request
     * @param RuntimeOptions  $runtime
     *
     * @return DeleteDBResponse
     */
    public function deleteDBWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->DBName) {
            @$query['DBName'] = $request->DBName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteDB',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteDBResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a database.
     *
     * @param request - DeleteDBRequest
     *
     * @returns DeleteDBResponse
     *
     * @param DeleteDBRequest $request
     *
     * @return DeleteDBResponse
     */
    public function deleteDB($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteDBWithOptions($request, $runtime);
    }

    /**
     * Calls the DeleteDBInstance operation to release an ApsaraDB for ClickHouse Enterprise Edition cluster.
     *
     * @param request - DeleteDBInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDBInstanceResponse
     *
     * @param DeleteDBInstanceRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return DeleteDBInstanceResponse
     */
    public function deleteDBInstanceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteDBInstance',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteDBInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Calls the DeleteDBInstance operation to release an ApsaraDB for ClickHouse Enterprise Edition cluster.
     *
     * @param request - DeleteDBInstanceRequest
     *
     * @returns DeleteDBInstanceResponse
     *
     * @param DeleteDBInstanceRequest $request
     *
     * @return DeleteDBInstanceResponse
     */
    public function deleteDBInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteDBInstanceWithOptions($request, $runtime);
    }

    /**
     * Releases a public endpoint.
     *
     * @param request - DeleteEndpointRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteEndpointResponse
     *
     * @param DeleteEndpointRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return DeleteEndpointResponse
     */
    public function deleteEndpointWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->computingGroupId) {
            @$query['ComputingGroupId'] = $request->computingGroupId;
        }

        if (null !== $request->connectionString) {
            @$query['ConnectionString'] = $request->connectionString;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->DBInstanceNetType) {
            @$query['DBInstanceNetType'] = $request->DBInstanceNetType;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteEndpoint',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteEndpointResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Releases a public endpoint.
     *
     * @param request - DeleteEndpointRequest
     *
     * @returns DeleteEndpointResponse
     *
     * @param DeleteEndpointRequest $request
     *
     * @return DeleteEndpointResponse
     */
    public function deleteEndpoint($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteEndpointWithOptions($request, $runtime);
    }

    /**
     * Releases a Langfuse instance.
     *
     * @param request - DeleteLangfuseInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteLangfuseInstanceResponse
     *
     * @param DeleteLangfuseInstanceRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DeleteLangfuseInstanceResponse
     */
    public function deleteLangfuseInstanceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->confirmDeleteAiGateway) {
            @$query['ConfirmDeleteAiGateway'] = $request->confirmDeleteAiGateway;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteLangfuseInstance',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteLangfuseInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Releases a Langfuse instance.
     *
     * @param request - DeleteLangfuseInstanceRequest
     *
     * @returns DeleteLangfuseInstanceResponse
     *
     * @param DeleteLangfuseInstanceRequest $request
     *
     * @return DeleteLangfuseInstanceResponse
     */
    public function deleteLangfuseInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteLangfuseInstanceWithOptions($request, $runtime);
    }

    /**
     * Deletes a Langfuse organization.
     *
     * @param request - DeleteLangfuseOrgRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteLangfuseOrgResponse
     *
     * @param DeleteLangfuseOrgRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return DeleteLangfuseOrgResponse
     */
    public function deleteLangfuseOrgWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->organizationId) {
            @$query['OrganizationId'] = $request->organizationId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteLangfuseOrg',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteLangfuseOrgResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a Langfuse organization.
     *
     * @param request - DeleteLangfuseOrgRequest
     *
     * @returns DeleteLangfuseOrgResponse
     *
     * @param DeleteLangfuseOrgRequest $request
     *
     * @return DeleteLangfuseOrgResponse
     */
    public function deleteLangfuseOrg($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteLangfuseOrgWithOptions($request, $runtime);
    }

    /**
     * Removes a user from a Langfuse organization.
     *
     * @param request - DeleteLangfuseOrgMembershipRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteLangfuseOrgMembershipResponse
     *
     * @param DeleteLangfuseOrgMembershipRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return DeleteLangfuseOrgMembershipResponse
     */
    public function deleteLangfuseOrgMembershipWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->email) {
            @$query['Email'] = $request->email;
        }

        if (null !== $request->organizationId) {
            @$query['OrganizationId'] = $request->organizationId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteLangfuseOrgMembership',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteLangfuseOrgMembershipResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Removes a user from a Langfuse organization.
     *
     * @param request - DeleteLangfuseOrgMembershipRequest
     *
     * @returns DeleteLangfuseOrgMembershipResponse
     *
     * @param DeleteLangfuseOrgMembershipRequest $request
     *
     * @return DeleteLangfuseOrgMembershipResponse
     */
    public function deleteLangfuseOrgMembership($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteLangfuseOrgMembershipWithOptions($request, $runtime);
    }

    /**
     * Deletes a Langfuse project.
     *
     * @param request - DeleteLangfuseProjectRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteLangfuseProjectResponse
     *
     * @param DeleteLangfuseProjectRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DeleteLangfuseProjectResponse
     */
    public function deleteLangfuseProjectWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->organizationId) {
            @$query['OrganizationId'] = $request->organizationId;
        }

        if (null !== $request->projectId) {
            @$query['ProjectId'] = $request->projectId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteLangfuseProject',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteLangfuseProjectResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a Langfuse project.
     *
     * @param request - DeleteLangfuseProjectRequest
     *
     * @returns DeleteLangfuseProjectResponse
     *
     * @param DeleteLangfuseProjectRequest $request
     *
     * @return DeleteLangfuseProjectResponse
     */
    public function deleteLangfuseProject($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteLangfuseProjectWithOptions($request, $runtime);
    }

    /**
     * Deletes a Langfuse user.
     *
     * @param request - DeleteLangfuseUserRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteLangfuseUserResponse
     *
     * @param DeleteLangfuseUserRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return DeleteLangfuseUserResponse
     */
    public function deleteLangfuseUserWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->email) {
            @$query['Email'] = $request->email;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteLangfuseUser',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteLangfuseUserResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a Langfuse user.
     *
     * @param request - DeleteLangfuseUserRequest
     *
     * @returns DeleteLangfuseUserResponse
     *
     * @param DeleteLangfuseUserRequest $request
     *
     * @return DeleteLangfuseUserResponse
     */
    public function deleteLangfuseUser($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteLangfuseUserWithOptions($request, $runtime);
    }

    /**
     * Deletes a whitelist template.
     *
     * @param request - DeleteWhitelistTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteWhitelistTemplateResponse
     *
     * @param DeleteWhitelistTemplateRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DeleteWhitelistTemplateResponse
     */
    public function deleteWhitelistTemplateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->templateId) {
            @$query['TemplateId'] = $request->templateId;
        }

        if (null !== $request->templateName) {
            @$query['TemplateName'] = $request->templateName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteWhitelistTemplate',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteWhitelistTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a whitelist template.
     *
     * @param request - DeleteWhitelistTemplateRequest
     *
     * @returns DeleteWhitelistTemplateResponse
     *
     * @param DeleteWhitelistTemplateRequest $request
     *
     * @return DeleteWhitelistTemplateResponse
     */
    public function deleteWhitelistTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteWhitelistTemplateWithOptions($request, $runtime);
    }

    /**
     * Queries the permissions of an account.
     *
     * @param request - DescribeAccountAuthorityRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeAccountAuthorityResponse
     *
     * @param DescribeAccountAuthorityRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return DescribeAccountAuthorityResponse
     */
    public function describeAccountAuthorityWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->account) {
            @$query['Account'] = $request->account;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeAccountAuthority',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeAccountAuthorityResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the permissions of an account.
     *
     * @param request - DescribeAccountAuthorityRequest
     *
     * @returns DescribeAccountAuthorityResponse
     *
     * @param DescribeAccountAuthorityRequest $request
     *
     * @return DescribeAccountAuthorityResponse
     */
    public function describeAccountAuthority($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeAccountAuthorityWithOptions($request, $runtime);
    }

    /**
     * Queries the list of database accounts for a specified ApsaraDB for ClickHouse cluster.
     *
     * @param request - DescribeAccountsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeAccountsResponse
     *
     * @param DescribeAccountsRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return DescribeAccountsResponse
     */
    public function describeAccountsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->product) {
            @$query['Product'] = $request->product;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeAccounts',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeAccountsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of database accounts for a specified ApsaraDB for ClickHouse cluster.
     *
     * @param request - DescribeAccountsRequest
     *
     * @returns DescribeAccountsResponse
     *
     * @param DescribeAccountsRequest $request
     *
     * @return DescribeAccountsResponse
     */
    public function describeAccounts($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeAccountsWithOptions($request, $runtime);
    }

    /**
     * Queries the backup policy of a ClickHouse Enterprise Edition cluster.
     *
     * @param request - DescribeBackupPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeBackupPolicyResponse
     *
     * @param DescribeBackupPolicyRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DescribeBackupPolicyResponse
     */
    public function describeBackupPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeBackupPolicy',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeBackupPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the backup policy of a ClickHouse Enterprise Edition cluster.
     *
     * @param request - DescribeBackupPolicyRequest
     *
     * @returns DescribeBackupPolicyResponse
     *
     * @param DescribeBackupPolicyRequest $request
     *
     * @return DescribeBackupPolicyResponse
     */
    public function describeBackupPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeBackupPolicyWithOptions($request, $runtime);
    }

    /**
     * Queries the backup sets of an ApsaraDB for ClickHouse Enterprise Edition cluster.
     *
     * @param request - DescribeBackupsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeBackupsResponse
     *
     * @param DescribeBackupsRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return DescribeBackupsResponse
     */
    public function describeBackupsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->backupId) {
            @$query['BackupId'] = $request->backupId;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeBackups',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeBackupsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the backup sets of an ApsaraDB for ClickHouse Enterprise Edition cluster.
     *
     * @param request - DescribeBackupsRequest
     *
     * @returns DescribeBackupsResponse
     *
     * @param DescribeBackupsRequest $request
     *
     * @return DescribeBackupsResponse
     */
    public function describeBackups($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeBackupsWithOptions($request, $runtime);
    }

    /**
     * Queries the details of an ApsaraDB for ClickHouse Enterprise Edition cluster.
     *
     * @param request - DescribeDBInstanceAttributeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDBInstanceAttributeResponse
     *
     * @param DescribeDBInstanceAttributeRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return DescribeDBInstanceAttributeResponse
     */
    public function describeDBInstanceAttributeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDBInstanceAttribute',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDBInstanceAttributeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of an ApsaraDB for ClickHouse Enterprise Edition cluster.
     *
     * @param request - DescribeDBInstanceAttributeRequest
     *
     * @returns DescribeDBInstanceAttributeResponse
     *
     * @param DescribeDBInstanceAttributeRequest $request
     *
     * @return DescribeDBInstanceAttributeResponse
     */
    public function describeDBInstanceAttribute($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDBInstanceAttributeWithOptions($request, $runtime);
    }

    /**
     * Queries the parameter configuration of an instance.
     *
     * @param request - DescribeDBInstanceConfigRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDBInstanceConfigResponse
     *
     * @param DescribeDBInstanceConfigRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return DescribeDBInstanceConfigResponse
     */
    public function describeDBInstanceConfigWithOptions($request, $runtime)
    {
        $request->validate();
        $query = Utils::query($request->toMap());
        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDBInstanceConfig',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDBInstanceConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the parameter configuration of an instance.
     *
     * @param request - DescribeDBInstanceConfigRequest
     *
     * @returns DescribeDBInstanceConfigResponse
     *
     * @param DescribeDBInstanceConfigRequest $request
     *
     * @return DescribeDBInstanceConfigResponse
     */
    public function describeDBInstanceConfig($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDBInstanceConfigWithOptions($request, $runtime);
    }

    /**
     * Queries the parameter settings change records of an instance.
     *
     * @param request - DescribeDBInstanceConfigChangeLogRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDBInstanceConfigChangeLogResponse
     *
     * @param DescribeDBInstanceConfigChangeLogRequest $request
     * @param RuntimeOptions                           $runtime
     *
     * @return DescribeDBInstanceConfigChangeLogResponse
     */
    public function describeDBInstanceConfigChangeLogWithOptions($request, $runtime)
    {
        $request->validate();
        $query = Utils::query($request->toMap());
        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDBInstanceConfigChangeLog',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDBInstanceConfigChangeLogResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the parameter settings change records of an instance.
     *
     * @param request - DescribeDBInstanceConfigChangeLogRequest
     *
     * @returns DescribeDBInstanceConfigChangeLogResponse
     *
     * @param DescribeDBInstanceConfigChangeLogRequest $request
     *
     * @return DescribeDBInstanceConfigChangeLogResponse
     */
    public function describeDBInstanceConfigChangeLog($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDBInstanceConfigChangeLogWithOptions($request, $runtime);
    }

    /**
     * Queries the data structure of a database or table by calling the DescribeDBInstanceDataSources operation.
     *
     * @param request - DescribeDBInstanceDataSourcesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDBInstanceDataSourcesResponse
     *
     * @param DescribeDBInstanceDataSourcesRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return DescribeDBInstanceDataSourcesResponse
     */
    public function describeDBInstanceDataSourcesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->DBName) {
            @$query['DBName'] = $request->DBName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->tableName) {
            @$query['TableName'] = $request->tableName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDBInstanceDataSources',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDBInstanceDataSourcesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the data structure of a database or table by calling the DescribeDBInstanceDataSources operation.
     *
     * @param request - DescribeDBInstanceDataSourcesRequest
     *
     * @returns DescribeDBInstanceDataSourcesResponse
     *
     * @param DescribeDBInstanceDataSourcesRequest $request
     *
     * @return DescribeDBInstanceDataSourcesResponse
     */
    public function describeDBInstanceDataSources($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDBInstanceDataSourcesWithOptions($request, $runtime);
    }

    /**
     * Queries the list of clusters.
     *
     * @param request - DescribeDBInstancesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDBInstancesResponse
     *
     * @param DescribeDBInstancesRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return DescribeDBInstancesResponse
     */
    public function describeDBInstancesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceIds) {
            @$query['DBInstanceIds'] = $request->DBInstanceIds;
        }

        if (null !== $request->DBInstanceStatus) {
            @$query['DBInstanceStatus'] = $request->DBInstanceStatus;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->tags) {
            @$query['Tags'] = $request->tags;
        }

        if (null !== $request->vpcIds) {
            @$query['VpcIds'] = $request->vpcIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDBInstances',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDBInstancesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of clusters.
     *
     * @param request - DescribeDBInstancesRequest
     *
     * @returns DescribeDBInstancesResponse
     *
     * @param DescribeDBInstancesRequest $request
     *
     * @return DescribeDBInstancesResponse
     */
    public function describeDBInstances($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDBInstancesWithOptions($request, $runtime);
    }

    /**
     * Calls the DescribeEndpoints operation to query the endpoints of a cluster.
     *
     * @param request - DescribeEndpointsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeEndpointsResponse
     *
     * @param DescribeEndpointsRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return DescribeEndpointsResponse
     */
    public function describeEndpointsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->computingGroupId) {
            @$query['ComputingGroupId'] = $request->computingGroupId;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeEndpoints',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeEndpointsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Calls the DescribeEndpoints operation to query the endpoints of a cluster.
     *
     * @param request - DescribeEndpointsRequest
     *
     * @returns DescribeEndpointsResponse
     *
     * @param DescribeEndpointsRequest $request
     *
     * @return DescribeEndpointsResponse
     */
    public function describeEndpoints($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeEndpointsWithOptions($request, $runtime);
    }

    /**
     * Queries the access endpoint of a Langfuse instance.
     *
     * @param request - DescribeLangfuseEndpointsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeLangfuseEndpointsResponse
     *
     * @param DescribeLangfuseEndpointsRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return DescribeLangfuseEndpointsResponse
     */
    public function describeLangfuseEndpointsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeLangfuseEndpoints',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeLangfuseEndpointsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the access endpoint of a Langfuse instance.
     *
     * @param request - DescribeLangfuseEndpointsRequest
     *
     * @returns DescribeLangfuseEndpointsResponse
     *
     * @param DescribeLangfuseEndpointsRequest $request
     *
     * @return DescribeLangfuseEndpointsResponse
     */
    public function describeLangfuseEndpoints($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeLangfuseEndpointsWithOptions($request, $runtime);
    }

    /**
     * Queries the details of a Langfuse instance.
     *
     * @param request - DescribeLangfuseInstanceAttributeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeLangfuseInstanceAttributeResponse
     *
     * @param DescribeLangfuseInstanceAttributeRequest $request
     * @param RuntimeOptions                           $runtime
     *
     * @return DescribeLangfuseInstanceAttributeResponse
     */
    public function describeLangfuseInstanceAttributeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeLangfuseInstanceAttribute',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeLangfuseInstanceAttributeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a Langfuse instance.
     *
     * @param request - DescribeLangfuseInstanceAttributeRequest
     *
     * @returns DescribeLangfuseInstanceAttributeResponse
     *
     * @param DescribeLangfuseInstanceAttributeRequest $request
     *
     * @return DescribeLangfuseInstanceAttributeResponse
     */
    public function describeLangfuseInstanceAttribute($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeLangfuseInstanceAttributeWithOptions($request, $runtime);
    }

    /**
     * Queries the members of a Langfuse organization.
     *
     * @param request - DescribeLangfuseOrgMembershipsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeLangfuseOrgMembershipsResponse
     *
     * @param DescribeLangfuseOrgMembershipsRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return DescribeLangfuseOrgMembershipsResponse
     */
    public function describeLangfuseOrgMembershipsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->organizationId) {
            @$query['OrganizationId'] = $request->organizationId;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeLangfuseOrgMemberships',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeLangfuseOrgMembershipsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the members of a Langfuse organization.
     *
     * @param request - DescribeLangfuseOrgMembershipsRequest
     *
     * @returns DescribeLangfuseOrgMembershipsResponse
     *
     * @param DescribeLangfuseOrgMembershipsRequest $request
     *
     * @return DescribeLangfuseOrgMembershipsResponse
     */
    public function describeLangfuseOrgMemberships($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeLangfuseOrgMembershipsWithOptions($request, $runtime);
    }

    /**
     * Queries the organizations of a Langfuse instance.
     *
     * @param request - DescribeLangfuseOrgsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeLangfuseOrgsResponse
     *
     * @param DescribeLangfuseOrgsRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DescribeLangfuseOrgsResponse
     */
    public function describeLangfuseOrgsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeLangfuseOrgs',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeLangfuseOrgsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the organizations of a Langfuse instance.
     *
     * @param request - DescribeLangfuseOrgsRequest
     *
     * @returns DescribeLangfuseOrgsResponse
     *
     * @param DescribeLangfuseOrgsRequest $request
     *
     * @return DescribeLangfuseOrgsResponse
     */
    public function describeLangfuseOrgs($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeLangfuseOrgsWithOptions($request, $runtime);
    }

    /**
     * Queries user roles in a Langfuse project.
     *
     * @param request - DescribeLangfuseProjectMembershipsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeLangfuseProjectMembershipsResponse
     *
     * @param DescribeLangfuseProjectMembershipsRequest $request
     * @param RuntimeOptions                            $runtime
     *
     * @return DescribeLangfuseProjectMembershipsResponse
     */
    public function describeLangfuseProjectMembershipsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->organizationId) {
            @$query['OrganizationId'] = $request->organizationId;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->projectId) {
            @$query['ProjectId'] = $request->projectId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeLangfuseProjectMemberships',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeLangfuseProjectMembershipsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries user roles in a Langfuse project.
     *
     * @param request - DescribeLangfuseProjectMembershipsRequest
     *
     * @returns DescribeLangfuseProjectMembershipsResponse
     *
     * @param DescribeLangfuseProjectMembershipsRequest $request
     *
     * @return DescribeLangfuseProjectMembershipsResponse
     */
    public function describeLangfuseProjectMemberships($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeLangfuseProjectMembershipsWithOptions($request, $runtime);
    }

    /**
     * Queries the list of Langfuse projects.
     *
     * @param request - DescribeLangfuseProjectsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeLangfuseProjectsResponse
     *
     * @param DescribeLangfuseProjectsRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return DescribeLangfuseProjectsResponse
     */
    public function describeLangfuseProjectsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->organizationId) {
            @$query['OrganizationId'] = $request->organizationId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeLangfuseProjects',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeLangfuseProjectsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of Langfuse projects.
     *
     * @param request - DescribeLangfuseProjectsRequest
     *
     * @returns DescribeLangfuseProjectsResponse
     *
     * @param DescribeLangfuseProjectsRequest $request
     *
     * @return DescribeLangfuseProjectsResponse
     */
    public function describeLangfuseProjects($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeLangfuseProjectsWithOptions($request, $runtime);
    }

    /**
     * Queries the SSO logon configuration information of a Langfuse instance.
     *
     * @param request - DescribeLangfuseSSOSettingsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeLangfuseSSOSettingsResponse
     *
     * @param DescribeLangfuseSSOSettingsRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return DescribeLangfuseSSOSettingsResponse
     */
    public function describeLangfuseSSOSettingsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeLangfuseSSOSettings',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeLangfuseSSOSettingsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the SSO logon configuration information of a Langfuse instance.
     *
     * @param request - DescribeLangfuseSSOSettingsRequest
     *
     * @returns DescribeLangfuseSSOSettingsResponse
     *
     * @param DescribeLangfuseSSOSettingsRequest $request
     *
     * @return DescribeLangfuseSSOSettingsResponse
     */
    public function describeLangfuseSSOSettings($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeLangfuseSSOSettingsWithOptions($request, $runtime);
    }

    /**
     * Queries the Langfuse whitelist.
     *
     * @param request - DescribeLangfuseSecurityIPListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeLangfuseSecurityIPListResponse
     *
     * @param DescribeLangfuseSecurityIPListRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return DescribeLangfuseSecurityIPListResponse
     */
    public function describeLangfuseSecurityIPListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeLangfuseSecurityIPList',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeLangfuseSecurityIPListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the Langfuse whitelist.
     *
     * @param request - DescribeLangfuseSecurityIPListRequest
     *
     * @returns DescribeLangfuseSecurityIPListResponse
     *
     * @param DescribeLangfuseSecurityIPListRequest $request
     *
     * @return DescribeLangfuseSecurityIPListResponse
     */
    public function describeLangfuseSecurityIPList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeLangfuseSecurityIPListWithOptions($request, $runtime);
    }

    /**
     * Queries the details of a Langfuse user.
     *
     * @param request - DescribeLangfuseUserRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeLangfuseUserResponse
     *
     * @param DescribeLangfuseUserRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DescribeLangfuseUserResponse
     */
    public function describeLangfuseUserWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->email) {
            @$query['Email'] = $request->email;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeLangfuseUser',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeLangfuseUserResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a Langfuse user.
     *
     * @param request - DescribeLangfuseUserRequest
     *
     * @returns DescribeLangfuseUserResponse
     *
     * @param DescribeLangfuseUserRequest $request
     *
     * @return DescribeLangfuseUserResponse
     */
    public function describeLangfuseUser($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeLangfuseUserWithOptions($request, $runtime);
    }

    /**
     * Queries the list of Langfuse users.
     *
     * @param request - DescribeLangfuseUsersRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeLangfuseUsersResponse
     *
     * @param DescribeLangfuseUsersRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DescribeLangfuseUsersResponse
     */
    public function describeLangfuseUsersWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->email) {
            @$query['Email'] = $request->email;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeLangfuseUsers',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeLangfuseUsersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of Langfuse users.
     *
     * @param request - DescribeLangfuseUsersRequest
     *
     * @returns DescribeLangfuseUsersResponse
     *
     * @param DescribeLangfuseUsersRequest $request
     *
     * @return DescribeLangfuseUsersResponse
     */
    public function describeLangfuseUsers($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeLangfuseUsersWithOptions($request, $runtime);
    }

    /**
     * Calls the DescribeProcessList operation to view queries that are currently running.
     *
     * @remarks
     * > This operation supports only community-compatible edition clusters created after December 01, 2021.
     *
     * @param request - DescribeProcessListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeProcessListResponse
     *
     * @param DescribeProcessListRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return DescribeProcessListResponse
     */
    public function describeProcessListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->computingGroupId) {
            @$query['ComputingGroupId'] = $request->computingGroupId;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->initialQueryId) {
            @$query['InitialQueryId'] = $request->initialQueryId;
        }

        if (null !== $request->initialUser) {
            @$query['InitialUser'] = $request->initialUser;
        }

        if (null !== $request->keyword) {
            @$query['Keyword'] = $request->keyword;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->queryDurationMs) {
            @$query['QueryDurationMs'] = $request->queryDurationMs;
        }

        if (null !== $request->queryOrder) {
            @$query['QueryOrder'] = $request->queryOrder;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeProcessList',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeProcessListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Calls the DescribeProcessList operation to view queries that are currently running.
     *
     * @remarks
     * > This operation supports only community-compatible edition clusters created after December 01, 2021.
     *
     * @param request - DescribeProcessListRequest
     *
     * @returns DescribeProcessListResponse
     *
     * @param DescribeProcessListRequest $request
     *
     * @return DescribeProcessListResponse
     */
    public function describeProcessList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeProcessListWithOptions($request, $runtime);
    }

    /**
     * Queries the information about all regions and zones of ApsaraDB for ClickHouse Enterprise Edition.
     *
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeRegionsResponse
     *
     * @param RuntimeOptions $runtime
     *
     * @return DescribeRegionsResponse
     */
    public function describeRegionsWithOptions($runtime)
    {
        $req = new OpenApiRequest([]);
        $params = new Params([
            'action' => 'DescribeRegions',
            'version' => '2023-05-22',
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
     * Queries the information about all regions and zones of ApsaraDB for ClickHouse Enterprise Edition.
     *
     * @returns DescribeRegionsResponse
     *
     * @return DescribeRegionsResponse
     */
    public function describeRegions()
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeRegionsWithOptions($runtime);
    }

    /**
     * Queries the IP address whitelist of a cluster by calling the DescribeSecurityIPList operation.
     *
     * @param request - DescribeSecurityIPListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSecurityIPListResponse
     *
     * @param DescribeSecurityIPListRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DescribeSecurityIPListResponse
     */
    public function describeSecurityIPListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeSecurityIPList',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeSecurityIPListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the IP address whitelist of a cluster by calling the DescribeSecurityIPList operation.
     *
     * @param request - DescribeSecurityIPListRequest
     *
     * @returns DescribeSecurityIPListResponse
     *
     * @param DescribeSecurityIPListRequest $request
     *
     * @return DescribeSecurityIPListResponse
     */
    public function describeSecurityIPList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeSecurityIPListWithOptions($request, $runtime);
    }

    /**
     * Queries slow query log details by calling the DescribeSlowLogRecords operation.
     *
     * @param request - DescribeSlowLogRecordsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSlowLogRecordsResponse
     *
     * @param DescribeSlowLogRecordsRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DescribeSlowLogRecordsResponse
     */
    public function describeSlowLogRecordsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->computingGroupId) {
            @$query['ComputingGroupId'] = $request->computingGroupId;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->queryDurationMs) {
            @$query['QueryDurationMs'] = $request->queryDurationMs;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeSlowLogRecords',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeSlowLogRecordsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries slow query log details by calling the DescribeSlowLogRecords operation.
     *
     * @param request - DescribeSlowLogRecordsRequest
     *
     * @returns DescribeSlowLogRecordsResponse
     *
     * @param DescribeSlowLogRecordsRequest $request
     *
     * @return DescribeSlowLogRecordsResponse
     */
    public function describeSlowLogRecords($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeSlowLogRecordsWithOptions($request, $runtime);
    }

    /**
     * Queries slow log trends by calling the DescribeSlowLogTrend operation.
     *
     * @param request - DescribeSlowLogTrendRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSlowLogTrendResponse
     *
     * @param DescribeSlowLogTrendRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DescribeSlowLogTrendResponse
     */
    public function describeSlowLogTrendWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->computingGroupId) {
            @$query['ComputingGroupId'] = $request->computingGroupId;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->product) {
            @$query['Product'] = $request->product;
        }

        if (null !== $request->queryDurationMs) {
            @$query['QueryDurationMs'] = $request->queryDurationMs;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeSlowLogTrend',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeSlowLogTrendResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries slow log trends by calling the DescribeSlowLogTrend operation.
     *
     * @param request - DescribeSlowLogTrendRequest
     *
     * @returns DescribeSlowLogTrendResponse
     *
     * @param DescribeSlowLogTrendRequest $request
     *
     * @return DescribeSlowLogTrendResponse
     */
    public function describeSlowLogTrend($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeSlowLogTrendWithOptions($request, $runtime);
    }

    /**
     * Disassociate a whitelist template from an instance.
     *
     * @param request - DetachWhitelistTemplateToInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DetachWhitelistTemplateToInstanceResponse
     *
     * @param DetachWhitelistTemplateToInstanceRequest $request
     * @param RuntimeOptions                           $runtime
     *
     * @return DetachWhitelistTemplateToInstanceResponse
     */
    public function detachWhitelistTemplateToInstanceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->templateId) {
            @$query['TemplateId'] = $request->templateId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DetachWhitelistTemplateToInstance',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DetachWhitelistTemplateToInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disassociate a whitelist template from an instance.
     *
     * @param request - DetachWhitelistTemplateToInstanceRequest
     *
     * @returns DetachWhitelistTemplateToInstanceResponse
     *
     * @param DetachWhitelistTemplateToInstanceRequest $request
     *
     * @return DetachWhitelistTemplateToInstanceResponse
     */
    public function detachWhitelistTemplateToInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->detachWhitelistTemplateToInstanceWithOptions($request, $runtime);
    }

    /**
     * Queries the details of a whitelist template.
     *
     * @param request - GetWhitelistTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetWhitelistTemplateResponse
     *
     * @param GetWhitelistTemplateRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return GetWhitelistTemplateResponse
     */
    public function getWhitelistTemplateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->templateId) {
            @$query['TemplateId'] = $request->templateId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetWhitelistTemplate',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetWhitelistTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a whitelist template.
     *
     * @param request - GetWhitelistTemplateRequest
     *
     * @returns GetWhitelistTemplateResponse
     *
     * @param GetWhitelistTemplateRequest $request
     *
     * @return GetWhitelistTemplateResponse
     */
    public function getWhitelistTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getWhitelistTemplateWithOptions($request, $runtime);
    }

    /**
     * Stops an ongoing task.
     *
     * @remarks
     * Make sure that you are familiar with the billing methods and [pricing](https://help.aliyun.com/document_detail/167450.html) of ApsaraDB for ClickHouse before you call this operation.
     *
     * @param request - KillProcessRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns KillProcessResponse
     *
     * @param KillProcessRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return KillProcessResponse
     */
    public function killProcessWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->computingGroupId) {
            @$query['ComputingGroupId'] = $request->computingGroupId;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->initialQueryId) {
            @$query['InitialQueryId'] = $request->initialQueryId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'KillProcess',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return KillProcessResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Stops an ongoing task.
     *
     * @remarks
     * Make sure that you are familiar with the billing methods and [pricing](https://help.aliyun.com/document_detail/167450.html) of ApsaraDB for ClickHouse before you call this operation.
     *
     * @param request - KillProcessRequest
     *
     * @returns KillProcessResponse
     *
     * @param KillProcessRequest $request
     *
     * @return KillProcessResponse
     */
    public function killProcess($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->killProcessWithOptions($request, $runtime);
    }

    /**
     * Lists the available time zones for ClickHouse.
     *
     * @param request - ListClickHouseDBTimezonesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListClickHouseDBTimezonesResponse
     *
     * @param ListClickHouseDBTimezonesRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return ListClickHouseDBTimezonesResponse
     */
    public function listClickHouseDBTimezonesWithOptions($request, $runtime)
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
            'action' => 'ListClickHouseDBTimezones',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListClickHouseDBTimezonesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the available time zones for ClickHouse.
     *
     * @param request - ListClickHouseDBTimezonesRequest
     *
     * @returns ListClickHouseDBTimezonesResponse
     *
     * @param ListClickHouseDBTimezonesRequest $request
     *
     * @return ListClickHouseDBTimezonesResponse
     */
    public function listClickHouseDBTimezones($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listClickHouseDBTimezonesWithOptions($request, $runtime);
    }

    /**
     * Lists the IP address whitelist templates linked to an instance.
     *
     * @param request - ListInstanceLinkedWhitelistTemplatesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListInstanceLinkedWhitelistTemplatesResponse
     *
     * @param ListInstanceLinkedWhitelistTemplatesRequest $request
     * @param RuntimeOptions                              $runtime
     *
     * @return ListInstanceLinkedWhitelistTemplatesResponse
     */
    public function listInstanceLinkedWhitelistTemplatesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListInstanceLinkedWhitelistTemplates',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListInstanceLinkedWhitelistTemplatesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the IP address whitelist templates linked to an instance.
     *
     * @param request - ListInstanceLinkedWhitelistTemplatesRequest
     *
     * @returns ListInstanceLinkedWhitelistTemplatesResponse
     *
     * @param ListInstanceLinkedWhitelistTemplatesRequest $request
     *
     * @return ListInstanceLinkedWhitelistTemplatesResponse
     */
    public function listInstanceLinkedWhitelistTemplates($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listInstanceLinkedWhitelistTemplatesWithOptions($request, $runtime);
    }

    /**
     * Queries the whitelist templates associated with an instance.
     *
     * @param request - ListWhitelistTemplatesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListWhitelistTemplatesResponse
     *
     * @param ListWhitelistTemplatesRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return ListWhitelistTemplatesResponse
     */
    public function listWhitelistTemplatesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->templateName) {
            @$query['TemplateName'] = $request->templateName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListWhitelistTemplates',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListWhitelistTemplatesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the whitelist templates associated with an instance.
     *
     * @param request - ListWhitelistTemplatesRequest
     *
     * @returns ListWhitelistTemplatesResponse
     *
     * @param ListWhitelistTemplatesRequest $request
     *
     * @return ListWhitelistTemplatesResponse
     */
    public function listWhitelistTemplates($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listWhitelistTemplatesWithOptions($request, $runtime);
    }

    /**
     * Modifies the authorization information of an account.
     *
     * @param tmpReq - ModifyAccountAuthorityRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyAccountAuthorityResponse
     *
     * @param ModifyAccountAuthorityRequest $tmpReq
     * @param RuntimeOptions                $runtime
     *
     * @return ModifyAccountAuthorityResponse
     */
    public function modifyAccountAuthorityWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ModifyAccountAuthorityShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->dmlAuthSetting) {
            $request->dmlAuthSettingShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->dmlAuthSetting, 'DmlAuthSetting', 'json');
        }

        $query = [];
        if (null !== $request->account) {
            @$query['Account'] = $request->account;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->dmlAuthSettingShrink) {
            @$query['DmlAuthSetting'] = $request->dmlAuthSettingShrink;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyAccountAuthority',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyAccountAuthorityResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the authorization information of an account.
     *
     * @param request - ModifyAccountAuthorityRequest
     *
     * @returns ModifyAccountAuthorityResponse
     *
     * @param ModifyAccountAuthorityRequest $request
     *
     * @return ModifyAccountAuthorityResponse
     */
    public function modifyAccountAuthority($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyAccountAuthorityWithOptions($request, $runtime);
    }

    /**
     * Modifies the description of a database account.
     *
     * @param request - ModifyAccountDescriptionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyAccountDescriptionResponse
     *
     * @param ModifyAccountDescriptionRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return ModifyAccountDescriptionResponse
     */
    public function modifyAccountDescriptionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->account) {
            @$query['Account'] = $request->account;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyAccountDescription',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyAccountDescriptionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the description of a database account.
     *
     * @param request - ModifyAccountDescriptionRequest
     *
     * @returns ModifyAccountDescriptionResponse
     *
     * @param ModifyAccountDescriptionRequest $request
     *
     * @return ModifyAccountDescriptionResponse
     */
    public function modifyAccountDescription($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyAccountDescriptionWithOptions($request, $runtime);
    }

    /**
     * Modifies the backup policy of an ApsaraDB for ClickHouse Enterprise Edition cluster.
     *
     * @remarks
     * > ApsaraDB for ClickHouse clusters of versions 20.3, 20.8, and 21.8 support data backup.
     *
     * @param request - ModifyBackupPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyBackupPolicyResponse
     *
     * @param ModifyBackupPolicyRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return ModifyBackupPolicyResponse
     */
    public function modifyBackupPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->backupRetentionPeriod) {
            @$query['BackupRetentionPeriod'] = $request->backupRetentionPeriod;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->preferredBackupPeriod) {
            @$query['PreferredBackupPeriod'] = $request->preferredBackupPeriod;
        }

        if (null !== $request->preferredBackupTime) {
            @$query['PreferredBackupTime'] = $request->preferredBackupTime;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyBackupPolicy',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyBackupPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the backup policy of an ApsaraDB for ClickHouse Enterprise Edition cluster.
     *
     * @remarks
     * > ApsaraDB for ClickHouse clusters of versions 20.3, 20.8, and 21.8 support data backup.
     *
     * @param request - ModifyBackupPolicyRequest
     *
     * @returns ModifyBackupPolicyResponse
     *
     * @param ModifyBackupPolicyRequest $request
     *
     * @return ModifyBackupPolicyResponse
     */
    public function modifyBackupPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyBackupPolicyWithOptions($request, $runtime);
    }

    /**
     * Modifies the configuration attributes of a cluster.
     *
     * @param request - ModifyDBInstanceAttributeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyDBInstanceAttributeResponse
     *
     * @param ModifyDBInstanceAttributeRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return ModifyDBInstanceAttributeResponse
     */
    public function modifyDBInstanceAttributeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->attributeType) {
            @$query['AttributeType'] = $request->attributeType;
        }

        if (null !== $request->attributeValue) {
            @$query['AttributeValue'] = $request->attributeValue;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->product) {
            @$query['Product'] = $request->product;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyDBInstanceAttribute',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyDBInstanceAttributeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the configuration attributes of a cluster.
     *
     * @param request - ModifyDBInstanceAttributeRequest
     *
     * @returns ModifyDBInstanceAttributeResponse
     *
     * @param ModifyDBInstanceAttributeRequest $request
     *
     * @return ModifyDBInstanceAttributeResponse
     */
    public function modifyDBInstanceAttribute($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyDBInstanceAttributeWithOptions($request, $runtime);
    }

    /**
     * Modifies the elastic configuration of a cluster.
     *
     * @remarks
     * Before you call this operation, make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/167450.html) of ApsaraDB for ClickHouse.
     *
     * @param tmpReq - ModifyDBInstanceClassRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyDBInstanceClassResponse
     *
     * @param ModifyDBInstanceClassRequest $tmpReq
     * @param RuntimeOptions               $runtime
     *
     * @return ModifyDBInstanceClassResponse
     */
    public function modifyDBInstanceClassWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ModifyDBInstanceClassShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->autoScaleConfig) {
            $request->autoScaleConfigShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->autoScaleConfig, 'AutoScaleConfig', 'json');
        }

        $query = [];
        if (null !== $request->autoScaleConfigShrink) {
            @$query['AutoScaleConfig'] = $request->autoScaleConfigShrink;
        }

        if (null !== $request->computingGroupId) {
            @$query['ComputingGroupId'] = $request->computingGroupId;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->nodeCount) {
            @$query['NodeCount'] = $request->nodeCount;
        }

        if (null !== $request->nodeScaleMax) {
            @$query['NodeScaleMax'] = $request->nodeScaleMax;
        }

        if (null !== $request->nodeScaleMin) {
            @$query['NodeScaleMin'] = $request->nodeScaleMin;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->scaleMax) {
            @$query['ScaleMax'] = $request->scaleMax;
        }

        if (null !== $request->scaleMin) {
            @$query['ScaleMin'] = $request->scaleMin;
        }

        if (null !== $request->storageQuota) {
            @$query['StorageQuota'] = $request->storageQuota;
        }

        if (null !== $request->storageType) {
            @$query['StorageType'] = $request->storageType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyDBInstanceClass',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyDBInstanceClassResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the elastic configuration of a cluster.
     *
     * @remarks
     * Before you call this operation, make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/167450.html) of ApsaraDB for ClickHouse.
     *
     * @param request - ModifyDBInstanceClassRequest
     *
     * @returns ModifyDBInstanceClassResponse
     *
     * @param ModifyDBInstanceClassRequest $request
     *
     * @return ModifyDBInstanceClassResponse
     */
    public function modifyDBInstanceClass($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyDBInstanceClassWithOptions($request, $runtime);
    }

    /**
     * Modifies the parameter settings for a DB instance.
     *
     * @param request - ModifyDBInstanceConfigRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyDBInstanceConfigResponse
     *
     * @param ModifyDBInstanceConfigRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return ModifyDBInstanceConfigResponse
     */
    public function modifyDBInstanceConfigWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->parameters) {
            @$query['Parameters'] = $request->parameters;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyDBInstanceConfig',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyDBInstanceConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the parameter settings for a DB instance.
     *
     * @param request - ModifyDBInstanceConfigRequest
     *
     * @returns ModifyDBInstanceConfigResponse
     *
     * @param ModifyDBInstanceConfigRequest $request
     *
     * @return ModifyDBInstanceConfigResponse
     */
    public function modifyDBInstanceConfig($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyDBInstanceConfigWithOptions($request, $runtime);
    }

    /**
     * Calls the ModifyDBInstanceConnectionString operation to modify the endpoint of a cluster.
     *
     * @param request - ModifyDBInstanceConnectionStringRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyDBInstanceConnectionStringResponse
     *
     * @param ModifyDBInstanceConnectionStringRequest $request
     * @param RuntimeOptions                          $runtime
     *
     * @return ModifyDBInstanceConnectionStringResponse
     */
    public function modifyDBInstanceConnectionStringWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->computingGroupId) {
            @$query['ComputingGroupId'] = $request->computingGroupId;
        }

        if (null !== $request->connectionString) {
            @$query['ConnectionString'] = $request->connectionString;
        }

        if (null !== $request->connectionStringPrefix) {
            @$query['ConnectionStringPrefix'] = $request->connectionStringPrefix;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->DBInstanceNetType) {
            @$query['DBInstanceNetType'] = $request->DBInstanceNetType;
        }

        if (null !== $request->disablePorts) {
            @$query['DisablePorts'] = $request->disablePorts;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyDBInstanceConnectionString',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyDBInstanceConnectionStringResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Calls the ModifyDBInstanceConnectionString operation to modify the endpoint of a cluster.
     *
     * @param request - ModifyDBInstanceConnectionStringRequest
     *
     * @returns ModifyDBInstanceConnectionStringResponse
     *
     * @param ModifyDBInstanceConnectionStringRequest $request
     *
     * @return ModifyDBInstanceConnectionStringResponse
     */
    public function modifyDBInstanceConnectionString($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyDBInstanceConnectionStringWithOptions($request, $runtime);
    }

    /**
     * Modifies the logon configuration of a Langfuse instance.
     *
     * @param request - ModifyLangfuseLoginSettingsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyLangfuseLoginSettingsResponse
     *
     * @param ModifyLangfuseLoginSettingsRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return ModifyLangfuseLoginSettingsResponse
     */
    public function modifyLangfuseLoginSettingsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->disableSignup) {
            @$query['DisableSignup'] = $request->disableSignup;
        }

        if (null !== $request->disableUsernamePassword) {
            @$query['DisableUsernamePassword'] = $request->disableUsernamePassword;
        }

        if (null !== $request->loginEndpointType) {
            @$query['LoginEndpointType'] = $request->loginEndpointType;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyLangfuseLoginSettings',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyLangfuseLoginSettingsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the logon configuration of a Langfuse instance.
     *
     * @param request - ModifyLangfuseLoginSettingsRequest
     *
     * @returns ModifyLangfuseLoginSettingsResponse
     *
     * @param ModifyLangfuseLoginSettingsRequest $request
     *
     * @return ModifyLangfuseLoginSettingsResponse
     */
    public function modifyLangfuseLoginSettings($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyLangfuseLoginSettingsWithOptions($request, $runtime);
    }

    /**
     * Modifies the permissions of a user in a Langfuse organization.
     *
     * @param request - ModifyLangfuseOrgMembershipRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyLangfuseOrgMembershipResponse
     *
     * @param ModifyLangfuseOrgMembershipRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return ModifyLangfuseOrgMembershipResponse
     */
    public function modifyLangfuseOrgMembershipWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->email) {
            @$query['Email'] = $request->email;
        }

        if (null !== $request->organizationId) {
            @$query['OrganizationId'] = $request->organizationId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->role) {
            @$query['Role'] = $request->role;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyLangfuseOrgMembership',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyLangfuseOrgMembershipResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the permissions of a user in a Langfuse organization.
     *
     * @param request - ModifyLangfuseOrgMembershipRequest
     *
     * @returns ModifyLangfuseOrgMembershipResponse
     *
     * @param ModifyLangfuseOrgMembershipRequest $request
     *
     * @return ModifyLangfuseOrgMembershipResponse
     */
    public function modifyLangfuseOrgMembership($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyLangfuseOrgMembershipWithOptions($request, $runtime);
    }

    /**
     * Modifies the permissions of a user in a Langfuse project.
     *
     * @param request - ModifyLangfuseProjectMembershipRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyLangfuseProjectMembershipResponse
     *
     * @param ModifyLangfuseProjectMembershipRequest $request
     * @param RuntimeOptions                         $runtime
     *
     * @return ModifyLangfuseProjectMembershipResponse
     */
    public function modifyLangfuseProjectMembershipWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->email) {
            @$query['Email'] = $request->email;
        }

        if (null !== $request->organizationId) {
            @$query['OrganizationId'] = $request->organizationId;
        }

        if (null !== $request->projectId) {
            @$query['ProjectId'] = $request->projectId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->role) {
            @$query['Role'] = $request->role;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyLangfuseProjectMembership',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyLangfuseProjectMembershipResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the permissions of a user in a Langfuse project.
     *
     * @param request - ModifyLangfuseProjectMembershipRequest
     *
     * @returns ModifyLangfuseProjectMembershipResponse
     *
     * @param ModifyLangfuseProjectMembershipRequest $request
     *
     * @return ModifyLangfuseProjectMembershipResponse
     */
    public function modifyLangfuseProjectMembership($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyLangfuseProjectMembershipWithOptions($request, $runtime);
    }

    /**
     * Modifies the whitelist of a Langfuse instance.
     *
     * @param request - ModifyLangfuseSecurityIPListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyLangfuseSecurityIPListResponse
     *
     * @param ModifyLangfuseSecurityIPListRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return ModifyLangfuseSecurityIPListResponse
     */
    public function modifyLangfuseSecurityIPListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->groupName) {
            @$query['GroupName'] = $request->groupName;
        }

        if (null !== $request->modifyMode) {
            @$query['ModifyMode'] = $request->modifyMode;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->securityIPList) {
            @$query['SecurityIPList'] = $request->securityIPList;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyLangfuseSecurityIPList',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyLangfuseSecurityIPListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the whitelist of a Langfuse instance.
     *
     * @param request - ModifyLangfuseSecurityIPListRequest
     *
     * @returns ModifyLangfuseSecurityIPListResponse
     *
     * @param ModifyLangfuseSecurityIPListRequest $request
     *
     * @return ModifyLangfuseSecurityIPListResponse
     */
    public function modifyLangfuseSecurityIPList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyLangfuseSecurityIPListWithOptions($request, $runtime);
    }

    /**
     * Modifies the organization creation permissions for a Langfuse user.
     *
     * @param request - ModifyLangfuseUserAllowOrgCreationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyLangfuseUserAllowOrgCreationResponse
     *
     * @param ModifyLangfuseUserAllowOrgCreationRequest $request
     * @param RuntimeOptions                            $runtime
     *
     * @return ModifyLangfuseUserAllowOrgCreationResponse
     */
    public function modifyLangfuseUserAllowOrgCreationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->allowOrgCreation) {
            @$query['AllowOrgCreation'] = $request->allowOrgCreation;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->email) {
            @$query['Email'] = $request->email;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyLangfuseUserAllowOrgCreation',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyLangfuseUserAllowOrgCreationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the organization creation permissions for a Langfuse user.
     *
     * @param request - ModifyLangfuseUserAllowOrgCreationRequest
     *
     * @returns ModifyLangfuseUserAllowOrgCreationResponse
     *
     * @param ModifyLangfuseUserAllowOrgCreationRequest $request
     *
     * @return ModifyLangfuseUserAllowOrgCreationResponse
     */
    public function modifyLangfuseUserAllowOrgCreation($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyLangfuseUserAllowOrgCreationWithOptions($request, $runtime);
    }

    /**
     * Modifies the whitelist settings of a cluster.
     *
     * @param request - ModifySecurityIPListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifySecurityIPListResponse
     *
     * @param ModifySecurityIPListRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return ModifySecurityIPListResponse
     */
    public function modifySecurityIPListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->groupName) {
            @$query['GroupName'] = $request->groupName;
        }

        if (null !== $request->modifyMode) {
            @$query['ModifyMode'] = $request->modifyMode;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->securityIPList) {
            @$query['SecurityIPList'] = $request->securityIPList;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifySecurityIPList',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifySecurityIPListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the whitelist settings of a cluster.
     *
     * @param request - ModifySecurityIPListRequest
     *
     * @returns ModifySecurityIPListResponse
     *
     * @param ModifySecurityIPListRequest $request
     *
     * @return ModifySecurityIPListResponse
     */
    public function modifySecurityIPList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifySecurityIPListWithOptions($request, $runtime);
    }

    /**
     * Resets the password of a database account for an ApsaraDB for ClickHouse Enterprise Edition cluster.
     *
     * @param request - ResetAccountPasswordRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ResetAccountPasswordResponse
     *
     * @param ResetAccountPasswordRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return ResetAccountPasswordResponse
     */
    public function resetAccountPasswordWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->account) {
            @$query['Account'] = $request->account;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->password) {
            @$query['Password'] = $request->password;
        }

        if (null !== $request->product) {
            @$query['Product'] = $request->product;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ResetAccountPassword',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ResetAccountPasswordResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Resets the password of a database account for an ApsaraDB for ClickHouse Enterprise Edition cluster.
     *
     * @param request - ResetAccountPasswordRequest
     *
     * @returns ResetAccountPasswordResponse
     *
     * @param ResetAccountPasswordRequest $request
     *
     * @return ResetAccountPasswordResponse
     */
    public function resetAccountPassword($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->resetAccountPasswordWithOptions($request, $runtime);
    }

    /**
     * Resets the password of a Langfuse user.
     *
     * @param request - ResetLangfuseUserPasswordRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ResetLangfuseUserPasswordResponse
     *
     * @param ResetLangfuseUserPasswordRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return ResetLangfuseUserPasswordResponse
     */
    public function resetLangfuseUserPasswordWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->email) {
            @$query['Email'] = $request->email;
        }

        if (null !== $request->newPassword) {
            @$query['NewPassword'] = $request->newPassword;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ResetLangfuseUserPassword',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ResetLangfuseUserPasswordResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Resets the password of a Langfuse user.
     *
     * @param request - ResetLangfuseUserPasswordRequest
     *
     * @returns ResetLangfuseUserPasswordResponse
     *
     * @param ResetLangfuseUserPasswordRequest $request
     *
     * @return ResetLangfuseUserPasswordResponse
     */
    public function resetLangfuseUserPassword($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->resetLangfuseUserPasswordWithOptions($request, $runtime);
    }

    /**
     * Restarts an ApsaraDB for ClickHouse Enterprise Edition cluster.
     *
     * @param request - RestartDBInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RestartDBInstanceResponse
     *
     * @param RestartDBInstanceRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return RestartDBInstanceResponse
     */
    public function restartDBInstanceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->computingGroupId) {
            @$query['ComputingGroupId'] = $request->computingGroupId;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->nodeList) {
            @$query['NodeList'] = $request->nodeList;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RestartDBInstance',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RestartDBInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Restarts an ApsaraDB for ClickHouse Enterprise Edition cluster.
     *
     * @param request - RestartDBInstanceRequest
     *
     * @returns RestartDBInstanceResponse
     *
     * @param RestartDBInstanceRequest $request
     *
     * @return RestartDBInstanceResponse
     */
    public function restartDBInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->restartDBInstanceWithOptions($request, $runtime);
    }

    /**
     * Calls the StartDBInstance operation to start an ApsaraDB for ClickHouse Enterprise Edition cluster.
     *
     * @param request - StartDBInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StartDBInstanceResponse
     *
     * @param StartDBInstanceRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return StartDBInstanceResponse
     */
    public function startDBInstanceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'StartDBInstance',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return StartDBInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Calls the StartDBInstance operation to start an ApsaraDB for ClickHouse Enterprise Edition cluster.
     *
     * @param request - StartDBInstanceRequest
     *
     * @returns StartDBInstanceResponse
     *
     * @param StartDBInstanceRequest $request
     *
     * @return StartDBInstanceResponse
     */
    public function startDBInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->startDBInstanceWithOptions($request, $runtime);
    }

    /**
     * Calls the StopDBInstance operation to pause an ApsaraDB for ClickHouse Enterprise Edition cluster.
     *
     * @param request - StopDBInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StopDBInstanceResponse
     *
     * @param StopDBInstanceRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return StopDBInstanceResponse
     */
    public function stopDBInstanceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'StopDBInstance',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return StopDBInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Calls the StopDBInstance operation to pause an ApsaraDB for ClickHouse Enterprise Edition cluster.
     *
     * @param request - StopDBInstanceRequest
     *
     * @returns StopDBInstanceResponse
     *
     * @param StopDBInstanceRequest $request
     *
     * @return StopDBInstanceResponse
     */
    public function stopDBInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->stopDBInstanceWithOptions($request, $runtime);
    }

    /**
     * Updates a whitelist template.
     *
     * @param request - UpdateWhitelistTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateWhitelistTemplateResponse
     *
     * @param UpdateWhitelistTemplateRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return UpdateWhitelistTemplateResponse
     */
    public function updateWhitelistTemplateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->securityIPList) {
            @$query['SecurityIPList'] = $request->securityIPList;
        }

        if (null !== $request->templateId) {
            @$query['TemplateId'] = $request->templateId;
        }

        if (null !== $request->templateName) {
            @$query['TemplateName'] = $request->templateName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateWhitelistTemplate',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateWhitelistTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a whitelist template.
     *
     * @param request - UpdateWhitelistTemplateRequest
     *
     * @returns UpdateWhitelistTemplateResponse
     *
     * @param UpdateWhitelistTemplateRequest $request
     *
     * @return UpdateWhitelistTemplateResponse
     */
    public function updateWhitelistTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateWhitelistTemplateWithOptions($request, $runtime);
    }

    /**
     * Upgrades the minor engine version of a specified ApsaraDB for ClickHouse Enterprise Edition cluster.
     *
     * @param request - UpgradeMinorVersionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpgradeMinorVersionResponse
     *
     * @param UpgradeMinorVersionRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return UpgradeMinorVersionResponse
     */
    public function upgradeMinorVersionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->switchTime) {
            @$query['SwitchTime'] = $request->switchTime;
        }

        if (null !== $request->switchTimeMode) {
            @$query['SwitchTimeMode'] = $request->switchTimeMode;
        }

        if (null !== $request->targetMinorVersion) {
            @$query['TargetMinorVersion'] = $request->targetMinorVersion;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpgradeMinorVersion',
            'version' => '2023-05-22',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpgradeMinorVersionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Upgrades the minor engine version of a specified ApsaraDB for ClickHouse Enterprise Edition cluster.
     *
     * @param request - UpgradeMinorVersionRequest
     *
     * @returns UpgradeMinorVersionResponse
     *
     * @param UpgradeMinorVersionRequest $request
     *
     * @return UpgradeMinorVersionResponse
     */
    public function upgradeMinorVersion($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->upgradeMinorVersionWithOptions($request, $runtime);
    }
}
