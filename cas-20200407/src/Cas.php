<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cas\V20200407;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\Cas\V20200407\Models\AddCloudAccessRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\AddCloudAccessResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\ApplyCertificateRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\ApplyCertificateResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\BatchUpdateNoticeStatusRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\BatchUpdateNoticeStatusResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\CancelCertificateForPackageRequestRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\CancelCertificateForPackageRequestResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\CancelOrderRequestRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\CancelOrderRequestResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\CancelPendingCertificateRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\CancelPendingCertificateResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\CreateCertificateForPackageRequestRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\CreateCertificateForPackageRequestResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\CreateCertificateRequestRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\CreateCertificateRequestResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\CreateCertificateWithCsrRequestRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\CreateCertificateWithCsrRequestResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\CreateCompanyRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\CreateCompanyResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\CreateContactRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\CreateContactResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\CreateCsrRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\CreateCsrResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\CreateDeploymentJobRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\CreateDeploymentJobResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\CreateRollbackTaskRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\CreateRollbackTaskResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\CreateWarehouseRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\CreateWarehouseResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\CreateWHClientCertificateRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\CreateWHClientCertificateResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\DecryptRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\DecryptResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\DeleteCertificateRequestRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\DeleteCertificateRequestResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\DeleteCloudAccessRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\DeleteCloudAccessResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\DeleteCompanyRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\DeleteCompanyResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\DeleteContactRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\DeleteContactResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\DeleteCsrRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\DeleteCsrResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\DeleteDeploymentJobRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\DeleteDeploymentJobResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\DeleteInstanceRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\DeleteInstanceResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\DeletePCACertRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\DeletePCACertResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\DeleteUserCertificateRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\DeleteUserCertificateResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\DeleteWarehouseRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\DeleteWarehouseResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\DeleteWorkerResourceRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\DeleteWorkerResourceResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\DescribeCertificateStateRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\DescribeCertificateStateResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\DescribeCloudResourceStatusRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\DescribeCloudResourceStatusResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\DescribeDeploymentJobRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\DescribeDeploymentJobResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\DescribeDeploymentJobStatusRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\DescribeDeploymentJobStatusResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\DescribePackageStateRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\DescribePackageStateResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\DescribeWarehouseCertRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\DescribeWarehouseCertResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\EncryptRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\EncryptResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\GetAssetCountResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\GetCertificateDetailRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\GetCertificateDetailResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\GetCertificatePackageCountRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\GetCertificatePackageCountResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\GetCertWarehouseQuotaResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\GetCompanyRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\GetCompanyResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\GetContactRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\GetContactResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\GetCsrDetailRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\GetCsrDetailResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\GetInstanceDetailRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\GetInstanceDetailResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\GetInstanceSummaryRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\GetInstanceSummaryResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\GetMatchedResourcesRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\GetMatchedResourcesResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\GetRiskCountResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\GetTaskAttributeRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\GetTaskAttributeResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\GetUserCertificateDetailRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\GetUserCertificateDetailResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\ListAssetCountRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\ListAssetCountResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\ListCertificatesRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\ListCertificatesResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\ListCertRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\ListCertResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\ListCertWarehouseRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\ListCertWarehouseResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\ListCloudAccessRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\ListCloudAccessResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\ListCloudResourcesRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\ListCloudResourcesResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\ListCloudResourcesShrinkRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\ListCompaniesRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\ListCompaniesResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\ListContactRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\ListContactResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\ListCsrRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\ListCsrResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\ListDeploymentJobCertRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\ListDeploymentJobCertResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\ListDeploymentJobRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\ListDeploymentJobResourceRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\ListDeploymentJobResourceResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\ListDeploymentJobResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\ListInstancesRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\ListInstancesResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\ListTagKeysRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\ListTagKeysResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\ListTagResourcesRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\ListTagResourcesResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\ListTrusteeOrderRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\ListTrusteeOrderResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\ListUploadInstanceCertificatesRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\ListUploadInstanceCertificatesResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\ListUploadInstancesRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\ListUploadInstancesResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\ListUserCertificateOrderRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\ListUserCertificateOrderResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\ListWarehouseRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\ListWarehouseResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\ListWarehouseShrinkRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\ListWorkerResourceRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\ListWorkerResourceResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\MoveResourceGroupRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\MoveResourceGroupResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\RefundInstanceRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\RefundInstanceResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\RenewCertificateOrderForPackageRequestRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\RenewCertificateOrderForPackageRequestResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\RevokeCertificateRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\RevokeCertificateResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\RevokeWHClientCertificateRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\RevokeWHClientCertificateResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\ShareCertificateRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\ShareCertificateResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\SignRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\SignResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\TagResourcesRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\TagResourcesResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\UntagResourcesRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\UntagResourcesResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\UpdateCompanyRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\UpdateCompanyResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\UpdateContactRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\UpdateContactResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\UpdateCsrRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\UpdateCsrResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\UpdateDeploymentJobRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\UpdateDeploymentJobResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\UpdateDeploymentJobStatusRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\UpdateDeploymentJobStatusResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\UpdateInstanceRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\UpdateInstanceResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\UpdateUploadInstanceTrusteeRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\UpdateUploadInstanceTrusteeResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\UpdateWorkerResourceStatusRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\UpdateWorkerResourceStatusResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\UploadCsrRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\UploadCsrResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\UploadPCACertRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\UploadPCACertResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\UploadUserCertificateRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\UploadUserCertificateResponse;
use AlibabaCloud\SDK\Cas\V20200407\Models\VerifyRequest;
use AlibabaCloud\SDK\Cas\V20200407\Models\VerifyResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class Cas extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'cas';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->_endpointMap = [
            'cn-hangzhou' => 'cas.aliyuncs.com',
            'ap-northeast-2-pop' => 'cas.aliyuncs.com',
            'ap-southeast-3' => 'cas.aliyuncs.com',
            'ap-southeast-5' => 'cas.aliyuncs.com',
            'cn-beijing' => 'cas.aliyuncs.com',
            'cn-beijing-finance-1' => 'cas.aliyuncs.com',
            'cn-beijing-finance-pop' => 'cas.aliyuncs.com',
            'cn-beijing-gov-1' => 'cas.aliyuncs.com',
            'cn-beijing-nu16-b01' => 'cas.aliyuncs.com',
            'cn-chengdu' => 'cas.aliyuncs.com',
            'cn-edge-1' => 'cas.aliyuncs.com',
            'cn-fujian' => 'cas.aliyuncs.com',
            'cn-haidian-cm12-c01' => 'cas.aliyuncs.com',
            'cn-hangzhou-bj-b01' => 'cas.aliyuncs.com',
            'cn-hangzhou-finance' => 'cas.aliyuncs.com',
            'cn-hangzhou-internal-prod-1' => 'cas.aliyuncs.com',
            'cn-hangzhou-internal-test-1' => 'cas.aliyuncs.com',
            'cn-hangzhou-internal-test-2' => 'cas.aliyuncs.com',
            'cn-hangzhou-internal-test-3' => 'cas.aliyuncs.com',
            'cn-hangzhou-test-306' => 'cas.aliyuncs.com',
            'cn-hongkong' => 'cas.aliyuncs.com',
            'cn-hongkong-finance-pop' => 'cas.aliyuncs.com',
            'cn-huhehaote' => 'cas.aliyuncs.com',
            'cn-huhehaote-nebula-1' => 'cas.aliyuncs.com',
            'cn-north-2-gov-1' => 'cas.aliyuncs.com',
            'cn-qingdao' => 'cas.aliyuncs.com',
            'cn-qingdao-nebula' => 'cas.aliyuncs.com',
            'cn-shanghai' => 'cas.aliyuncs.com',
            'cn-shanghai-et15-b01' => 'cas.aliyuncs.com',
            'cn-shanghai-et2-b01' => 'cas.aliyuncs.com',
            'cn-shanghai-finance-1' => 'cas.aliyuncs.com',
            'cn-shanghai-inner' => 'cas.aliyuncs.com',
            'cn-shanghai-internal-test-1' => 'cas.aliyuncs.com',
            'cn-shenzhen' => 'cas.aliyuncs.com',
            'cn-shenzhen-finance-1' => 'cas.aliyuncs.com',
            'cn-shenzhen-inner' => 'cas.aliyuncs.com',
            'cn-shenzhen-st4-d01' => 'cas.aliyuncs.com',
            'cn-shenzhen-su18-b01' => 'cas.aliyuncs.com',
            'cn-wuhan' => 'cas.aliyuncs.com',
            'cn-wulanchabu' => 'cas.aliyuncs.com',
            'cn-yushanfang' => 'cas.aliyuncs.com',
            'cn-zhangbei' => 'cas.aliyuncs.com',
            'cn-zhangbei-na61-b01' => 'cas.aliyuncs.com',
            'cn-zhangjiakou' => 'cas.aliyuncs.com',
            'cn-zhangjiakou-na62-a01' => 'cas.aliyuncs.com',
            'cn-zhengzhou-nebula-1' => 'cas.aliyuncs.com',
            'eu-west-1' => 'cas.aliyuncs.com',
            'eu-west-1-oxs' => 'cas.aliyuncs.com',
            'rus-west-1-pop' => 'cas.aliyuncs.com',
            'us-east-1' => 'cas.aliyuncs.com',
            'us-west-1' => 'cas.aliyuncs.com',
        ];
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('cas', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * Adds an authorized access key.
     *
     * @remarks
     * The rate limit for this API operation is 100 calls per second per user. If you exceed this limit, API calls are throttled, which may affect your services. Call this operation at a reasonable frequency.
     *
     * @param request - AddCloudAccessRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddCloudAccessResponse
     *
     * @param AddCloudAccessRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return AddCloudAccessResponse
     */
    public function addCloudAccessWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cloudName) {
            @$query['CloudName'] = $request->cloudName;
        }

        if (null !== $request->secretId) {
            @$query['SecretId'] = $request->secretId;
        }

        if (null !== $request->secretKey) {
            @$query['SecretKey'] = $request->secretKey;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AddCloudAccess',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddCloudAccessResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds an authorized access key.
     *
     * @remarks
     * The rate limit for this API operation is 100 calls per second per user. If you exceed this limit, API calls are throttled, which may affect your services. Call this operation at a reasonable frequency.
     *
     * @param request - AddCloudAccessRequest
     *
     * @returns AddCloudAccessResponse
     *
     * @param AddCloudAccessRequest $request
     *
     * @return AddCloudAccessResponse
     */
    public function addCloudAccess($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addCloudAccessWithOptions($request, $runtime);
    }

    /**
     * Applies for a certificate.
     *
     * @remarks
     * This operation queries the operation logs of CA certificates, including root CA certificates and subordinate CA certificates, such as the creation logs and status modification logs of CA certificates.
     * The rate limit for this operation is 10 queries per second (QPS) per user. If the limit is exceeded, API calls are throttled, which may affect your services. Call this operation at a reasonable frequency.
     *
     * @param request - ApplyCertificateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ApplyCertificateResponse
     *
     * @param ApplyCertificateRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return ApplyCertificateResponse
     */
    public function applyCertificateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ApplyCertificate',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ApplyCertificateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Applies for a certificate.
     *
     * @remarks
     * This operation queries the operation logs of CA certificates, including root CA certificates and subordinate CA certificates, such as the creation logs and status modification logs of CA certificates.
     * The rate limit for this operation is 10 queries per second (QPS) per user. If the limit is exceeded, API calls are throttled, which may affect your services. Call this operation at a reasonable frequency.
     *
     * @param request - ApplyCertificateRequest
     *
     * @returns ApplyCertificateResponse
     *
     * @param ApplyCertificateRequest $request
     *
     * @return ApplyCertificateResponse
     */
    public function applyCertificate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->applyCertificateWithOptions($request, $runtime);
    }

    /**
     * Updates notification statuses in batches.
     *
     * @remarks
     * After a CA certificate is created, it is in the normal issuance state by default. You can call this operation to change the state of the CA certificate from normal issuance to revoked. In the normal issuance state, the CA certificate can be used to issue certificates. In the revoked state, the CA certificate cannot be used to issue certificates, and certificates issued by this CA certificate also become invalid.
     * Before you call this operation, you must call [CreateRootCACertificate](https://help.aliyun.com/document_detail/465962.html) to create a root CA certificate and call [CreateSubCACertificate](https://help.aliyun.com/document_detail/465959.html) to create a subordinate CA certificate.
     * ## QPS limit
     * The QPS limit for this operation is 10 calls per second per user. If the limit is exceeded, API calls are throttled, which may affect your business. Make API calls at a reasonable rate.
     *
     * @param request - BatchUpdateNoticeStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns BatchUpdateNoticeStatusResponse
     *
     * @param BatchUpdateNoticeStatusRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return BatchUpdateNoticeStatusResponse
     */
    public function batchUpdateNoticeStatusWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ids) {
            @$query['Ids'] = $request->ids;
        }

        if (null !== $request->lang) {
            @$query['Lang'] = $request->lang;
        }

        if (null !== $request->noticeBiz) {
            @$query['NoticeBiz'] = $request->noticeBiz;
        }

        if (null !== $request->noticeStatus) {
            @$query['NoticeStatus'] = $request->noticeStatus;
        }

        if (null !== $request->sourceIp) {
            @$query['SourceIp'] = $request->sourceIp;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'BatchUpdateNoticeStatus',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return BatchUpdateNoticeStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates notification statuses in batches.
     *
     * @remarks
     * After a CA certificate is created, it is in the normal issuance state by default. You can call this operation to change the state of the CA certificate from normal issuance to revoked. In the normal issuance state, the CA certificate can be used to issue certificates. In the revoked state, the CA certificate cannot be used to issue certificates, and certificates issued by this CA certificate also become invalid.
     * Before you call this operation, you must call [CreateRootCACertificate](https://help.aliyun.com/document_detail/465962.html) to create a root CA certificate and call [CreateSubCACertificate](https://help.aliyun.com/document_detail/465959.html) to create a subordinate CA certificate.
     * ## QPS limit
     * The QPS limit for this operation is 10 calls per second per user. If the limit is exceeded, API calls are throttled, which may affect your business. Make API calls at a reasonable rate.
     *
     * @param request - BatchUpdateNoticeStatusRequest
     *
     * @returns BatchUpdateNoticeStatusResponse
     *
     * @param BatchUpdateNoticeStatusRequest $request
     *
     * @return BatchUpdateNoticeStatusResponse
     */
    public function batchUpdateNoticeStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->batchUpdateNoticeStatusWithOptions($request, $runtime);
    }

    /**
     * Revokes the issued certificate for an issued order, or cancels a pending order and refunds the quota.
     *
     * @remarks
     * The QPS limit for a single user is 10 calls per second. If the limit is exceeded, API calls are throttled, which may affect your services. Call this operation at a reasonable frequency.
     *
     * @param request - CancelCertificateForPackageRequestRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CancelCertificateForPackageRequestResponse
     *
     * @param CancelCertificateForPackageRequestRequest $request
     * @param RuntimeOptions                            $runtime
     *
     * @return CancelCertificateForPackageRequestResponse
     */
    public function cancelCertificateForPackageRequestWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->orderId) {
            @$query['OrderId'] = $request->orderId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CancelCertificateForPackageRequest',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CancelCertificateForPackageRequestResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Revokes the issued certificate for an issued order, or cancels a pending order and refunds the quota.
     *
     * @remarks
     * The QPS limit for a single user is 10 calls per second. If the limit is exceeded, API calls are throttled, which may affect your services. Call this operation at a reasonable frequency.
     *
     * @param request - CancelCertificateForPackageRequestRequest
     *
     * @returns CancelCertificateForPackageRequestResponse
     *
     * @param CancelCertificateForPackageRequestRequest $request
     *
     * @return CancelCertificateForPackageRequestResponse
     */
    public function cancelCertificateForPackageRequest($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->cancelCertificateForPackageRequestWithOptions($request, $runtime);
    }

    /**
     * Withdraws certificate application orders that are pending verification or under review.
     *
     * @remarks
     * The queries per second (QPS) limit per user for this API operation is 100. If you exceed the limit, API calls are throttled, which may affect your services. Call this API operation at a reasonable frequency.
     *
     * @param request - CancelOrderRequestRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CancelOrderRequestResponse
     *
     * @param CancelOrderRequestRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return CancelOrderRequestResponse
     */
    public function cancelOrderRequestWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->orderId) {
            @$query['OrderId'] = $request->orderId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CancelOrderRequest',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CancelOrderRequestResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Withdraws certificate application orders that are pending verification or under review.
     *
     * @remarks
     * The queries per second (QPS) limit per user for this API operation is 100. If you exceed the limit, API calls are throttled, which may affect your services. Call this API operation at a reasonable frequency.
     *
     * @param request - CancelOrderRequestRequest
     *
     * @returns CancelOrderRequestResponse
     *
     * @param CancelOrderRequestRequest $request
     *
     * @return CancelOrderRequestResponse
     */
    public function cancelOrderRequest($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->cancelOrderRequestWithOptions($request, $runtime);
    }

    /**
     * Withdraws a certificate application.
     * (1) Purchase a subscription instance in the Certificate Management Service console (in the format of cas_dv-cn-*).
     * (2) Call UpdateInstance to specify the certificate application information.
     * (3) Call ApplyCertificate to submit the application for review and change the instance status to pending.
     * (4) Call ListInstances(Status=\\"pending\\") to query the instances whose applications can be withdrawn.
     *
     * @remarks
     * The rate limit for this API operation is 10 queries per second (QPS) per user. If the limit is exceeded, API calls are throttled, which may affect your business. Call this operation at a reasonable frequency.
     *
     * @param request - CancelPendingCertificateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CancelPendingCertificateResponse
     *
     * @param CancelPendingCertificateRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return CancelPendingCertificateResponse
     */
    public function cancelPendingCertificateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CancelPendingCertificate',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CancelPendingCertificateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Withdraws a certificate application.
     * (1) Purchase a subscription instance in the Certificate Management Service console (in the format of cas_dv-cn-*).
     * (2) Call UpdateInstance to specify the certificate application information.
     * (3) Call ApplyCertificate to submit the application for review and change the instance status to pending.
     * (4) Call ListInstances(Status=\\"pending\\") to query the instances whose applications can be withdrawn.
     *
     * @remarks
     * The rate limit for this API operation is 10 queries per second (QPS) per user. If the limit is exceeded, API calls are throttled, which may affect your business. Call this operation at a reasonable frequency.
     *
     * @param request - CancelPendingCertificateRequest
     *
     * @returns CancelPendingCertificateResponse
     *
     * @param CancelPendingCertificateRequest $request
     *
     * @return CancelPendingCertificateResponse
     */
    public function cancelPendingCertificate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->cancelPendingCertificateWithOptions($request, $runtime);
    }

    /**
     * Submits a certificate application.
     *
     * @remarks
     * - Before you initiate the request, make sure that you have purchased a certificate resource plan of the corresponding specifications. For more information about how to purchase a certificate resource plan, see [Purchase a certificate resource plan](https://help.aliyun.com/document_detail/28542.html). You can call the [DescribePackageState](https://help.aliyun.com/document_detail/455800.html) operation to query the usage overview of the certificate resource plan of the specified specifications, including the total number of purchased certificate resource plans of the specifications, the number of submitted certificate applications, and the number of successfully issued certificates.
     * - After you call this operation to submit a certificate application and the certificate is successfully issued, the quota of the purchased certificate resource plan of the corresponding specifications is consumed. When you initiate the request, you can use the **ProductCode** parameter to specify the specifications of the certificate for which you want to apply.
     * - After you call this operation to submit a certificate application, you must call the [DescribeCertificateState](https://help.aliyun.com/document_detail/455800.html) operation to obtain the information required to complete domain name verification. Then, you must manually complete the verification on the DNS management platform of the domain name (DNS verification) or the domain name server (file verification). After the verification is complete, the certificate application order enters the review process of the certificate authority (CA).
     *
     * @param request - CreateCertificateForPackageRequestRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateCertificateForPackageRequestResponse
     *
     * @param CreateCertificateForPackageRequestRequest $request
     * @param RuntimeOptions                            $runtime
     *
     * @return CreateCertificateForPackageRequestResponse
     */
    public function createCertificateForPackageRequestWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->companyName) {
            @$query['CompanyName'] = $request->companyName;
        }

        if (null !== $request->csr) {
            @$query['Csr'] = $request->csr;
        }

        if (null !== $request->domain) {
            @$query['Domain'] = $request->domain;
        }

        if (null !== $request->email) {
            @$query['Email'] = $request->email;
        }

        if (null !== $request->phone) {
            @$query['Phone'] = $request->phone;
        }

        if (null !== $request->productCode) {
            @$query['ProductCode'] = $request->productCode;
        }

        if (null !== $request->tags) {
            @$query['Tags'] = $request->tags;
        }

        if (null !== $request->username) {
            @$query['Username'] = $request->username;
        }

        if (null !== $request->validateType) {
            @$query['ValidateType'] = $request->validateType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateCertificateForPackageRequest',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateCertificateForPackageRequestResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Submits a certificate application.
     *
     * @remarks
     * - Before you initiate the request, make sure that you have purchased a certificate resource plan of the corresponding specifications. For more information about how to purchase a certificate resource plan, see [Purchase a certificate resource plan](https://help.aliyun.com/document_detail/28542.html). You can call the [DescribePackageState](https://help.aliyun.com/document_detail/455800.html) operation to query the usage overview of the certificate resource plan of the specified specifications, including the total number of purchased certificate resource plans of the specifications, the number of submitted certificate applications, and the number of successfully issued certificates.
     * - After you call this operation to submit a certificate application and the certificate is successfully issued, the quota of the purchased certificate resource plan of the corresponding specifications is consumed. When you initiate the request, you can use the **ProductCode** parameter to specify the specifications of the certificate for which you want to apply.
     * - After you call this operation to submit a certificate application, you must call the [DescribeCertificateState](https://help.aliyun.com/document_detail/455800.html) operation to obtain the information required to complete domain name verification. Then, you must manually complete the verification on the DNS management platform of the domain name (DNS verification) or the domain name server (file verification). After the verification is complete, the certificate application order enters the review process of the certificate authority (CA).
     *
     * @param request - CreateCertificateForPackageRequestRequest
     *
     * @returns CreateCertificateForPackageRequestResponse
     *
     * @param CreateCertificateForPackageRequestRequest $request
     *
     * @return CreateCertificateForPackageRequestResponse
     */
    public function createCertificateForPackageRequest($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createCertificateForPackageRequestWithOptions($request, $runtime);
    }

    /**
     * Completes the purchase, application, and issuance process for a DV certificate.
     *
     * @remarks
     * - This operation is only used to apply for DV certificates. To apply for OV or EV certificates, we recommend that you use the [CreateCertificateForPackageRequest](https://help.aliyun.com/document_detail/455296.html) operation to submit a certificate application. This operation is active and can be used to apply for certificates of all specifications, and allows you to select the CSR generation method.
     * - Before you invoke this operation, make sure that you have purchased a certificate resource plan of the corresponding specification. For more information about how to purchase a certificate resource plan, see [Purchase a certificate resource plan](https://help.aliyun.com/document_detail/28542.html). You can invoke the [DescribePackageState](https://help.aliyun.com/document_detail/455803.html) operation to query the usage overview of a certificate resource plan of a specified specification, including the total number of purchased certificate resource plans of the specification, the number of submitted certificate applications, and the number of successfully issued certificates.
     * - When you invoke this operation, you can use the **ProductCode** parameter to specify the specification of the certificate to apply for.
     * - After you invoke this operation to submit a certificate application, Certificate Management Service automatically creates a CSR file for you and consumes a certificate from the purchased certificate resource plan of the corresponding specification. After you invoke this operation, you must invoke the [DescribeCertificateState](https://help.aliyun.com/document_detail/455800.html) operation to obtain the information required to authenticate the domain name. Then, you must manually authenticate the domain name on the DNS management platform of the domain name (to authenticate via DNS) or the domain name server (to authenticate via file). After you authenticate the domain name, the certificate application order enters the review process of the CA.
     *
     * @param request - CreateCertificateRequestRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateCertificateRequestResponse
     *
     * @param CreateCertificateRequestRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return CreateCertificateRequestResponse
     */
    public function createCertificateRequestWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->domain) {
            @$query['Domain'] = $request->domain;
        }

        if (null !== $request->email) {
            @$query['Email'] = $request->email;
        }

        if (null !== $request->phone) {
            @$query['Phone'] = $request->phone;
        }

        if (null !== $request->productCode) {
            @$query['ProductCode'] = $request->productCode;
        }

        if (null !== $request->tags) {
            @$query['Tags'] = $request->tags;
        }

        if (null !== $request->username) {
            @$query['Username'] = $request->username;
        }

        if (null !== $request->validateType) {
            @$query['ValidateType'] = $request->validateType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateCertificateRequest',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateCertificateRequestResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Completes the purchase, application, and issuance process for a DV certificate.
     *
     * @remarks
     * - This operation is only used to apply for DV certificates. To apply for OV or EV certificates, we recommend that you use the [CreateCertificateForPackageRequest](https://help.aliyun.com/document_detail/455296.html) operation to submit a certificate application. This operation is active and can be used to apply for certificates of all specifications, and allows you to select the CSR generation method.
     * - Before you invoke this operation, make sure that you have purchased a certificate resource plan of the corresponding specification. For more information about how to purchase a certificate resource plan, see [Purchase a certificate resource plan](https://help.aliyun.com/document_detail/28542.html). You can invoke the [DescribePackageState](https://help.aliyun.com/document_detail/455803.html) operation to query the usage overview of a certificate resource plan of a specified specification, including the total number of purchased certificate resource plans of the specification, the number of submitted certificate applications, and the number of successfully issued certificates.
     * - When you invoke this operation, you can use the **ProductCode** parameter to specify the specification of the certificate to apply for.
     * - After you invoke this operation to submit a certificate application, Certificate Management Service automatically creates a CSR file for you and consumes a certificate from the purchased certificate resource plan of the corresponding specification. After you invoke this operation, you must invoke the [DescribeCertificateState](https://help.aliyun.com/document_detail/455800.html) operation to obtain the information required to authenticate the domain name. Then, you must manually authenticate the domain name on the DNS management platform of the domain name (to authenticate via DNS) or the domain name server (to authenticate via file). After you authenticate the domain name, the certificate application order enters the review process of the CA.
     *
     * @param request - CreateCertificateRequestRequest
     *
     * @returns CreateCertificateRequestResponse
     *
     * @param CreateCertificateRequestRequest $request
     *
     * @return CreateCertificateRequestResponse
     */
    public function createCertificateRequest($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createCertificateRequestWithOptions($request, $runtime);
    }

    /**
     * Purchases, applies for, and issues a Domain Validation (DV) certificate with a custom certificate signing request (CSR) file. The certificate extension service allows you to purchase and apply for a DV certificate in a single step.
     *
     * @remarks
     * - This operation applies only to DV certificates and does not support Organization Validation (OV) certificates. Use the [CreateCertificateForPackageRequest](https://help.aliyun.com/document_detail/455296.html) operation to submit a certificate application. This operation supports applications for all certificate specifications and allows you to select the CSR generation method.
     * - Before you initiate a request, make sure that you have purchased a certificate resource plan of the corresponding specification. For more information about how to purchase a certificate resource plan, see [Purchase a certificate resource plan](https://help.aliyun.com/document_detail/28542.html). You can call the [DescribePackageState](https://help.aliyun.com/document_detail/455803.html) operation to query the usage overview of a certificate resource plan of a specified specification, including the total number of purchased certificate resource plans of the specification, the number of submitted certificate applications, and the number of successfully issued certificates.
     * - When you initiate a request, you can use the **ProductCode** parameter to specify the certificate specification for which you want to apply.
     * - After you call this operation to submit a certificate application, the quota of the purchased certificate resource plan of the corresponding specification is consumed. After you call this operation, you must call the [DescribeCertificateState](https://help.aliyun.com/document_detail/455800.html) operation to obtain the information required to complete domain name validation. Then, you must manually complete the validation on the DNS management platform of the domain name (DNS validation) or the domain name server (file validation). After the validation is complete, your certificate application order enters the review process of the certificate authority (CA).
     *
     * @param request - CreateCertificateWithCsrRequestRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateCertificateWithCsrRequestResponse
     *
     * @param CreateCertificateWithCsrRequestRequest $request
     * @param RuntimeOptions                         $runtime
     *
     * @return CreateCertificateWithCsrRequestResponse
     */
    public function createCertificateWithCsrRequestWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->csr) {
            @$query['Csr'] = $request->csr;
        }

        if (null !== $request->email) {
            @$query['Email'] = $request->email;
        }

        if (null !== $request->phone) {
            @$query['Phone'] = $request->phone;
        }

        if (null !== $request->productCode) {
            @$query['ProductCode'] = $request->productCode;
        }

        if (null !== $request->tags) {
            @$query['Tags'] = $request->tags;
        }

        if (null !== $request->username) {
            @$query['Username'] = $request->username;
        }

        if (null !== $request->validateType) {
            @$query['ValidateType'] = $request->validateType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateCertificateWithCsrRequest',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateCertificateWithCsrRequestResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Purchases, applies for, and issues a Domain Validation (DV) certificate with a custom certificate signing request (CSR) file. The certificate extension service allows you to purchase and apply for a DV certificate in a single step.
     *
     * @remarks
     * - This operation applies only to DV certificates and does not support Organization Validation (OV) certificates. Use the [CreateCertificateForPackageRequest](https://help.aliyun.com/document_detail/455296.html) operation to submit a certificate application. This operation supports applications for all certificate specifications and allows you to select the CSR generation method.
     * - Before you initiate a request, make sure that you have purchased a certificate resource plan of the corresponding specification. For more information about how to purchase a certificate resource plan, see [Purchase a certificate resource plan](https://help.aliyun.com/document_detail/28542.html). You can call the [DescribePackageState](https://help.aliyun.com/document_detail/455803.html) operation to query the usage overview of a certificate resource plan of a specified specification, including the total number of purchased certificate resource plans of the specification, the number of submitted certificate applications, and the number of successfully issued certificates.
     * - When you initiate a request, you can use the **ProductCode** parameter to specify the certificate specification for which you want to apply.
     * - After you call this operation to submit a certificate application, the quota of the purchased certificate resource plan of the corresponding specification is consumed. After you call this operation, you must call the [DescribeCertificateState](https://help.aliyun.com/document_detail/455800.html) operation to obtain the information required to complete domain name validation. Then, you must manually complete the validation on the DNS management platform of the domain name (DNS validation) or the domain name server (file validation). After the validation is complete, your certificate application order enters the review process of the certificate authority (CA).
     *
     * @param request - CreateCertificateWithCsrRequestRequest
     *
     * @returns CreateCertificateWithCsrRequestResponse
     *
     * @param CreateCertificateWithCsrRequestRequest $request
     *
     * @return CreateCertificateWithCsrRequestResponse
     */
    public function createCertificateWithCsrRequest($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createCertificateWithCsrRequestWithOptions($request, $runtime);
    }

    /**
     * Creates a company.
     *
     * @param request - CreateCompanyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateCompanyResponse
     *
     * @param CreateCompanyRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return CreateCompanyResponse
     */
    public function createCompanyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->city) {
            @$query['City'] = $request->city;
        }

        if (null !== $request->companyAddress) {
            @$query['CompanyAddress'] = $request->companyAddress;
        }

        if (null !== $request->companyCode) {
            @$query['CompanyCode'] = $request->companyCode;
        }

        if (null !== $request->companyEmail) {
            @$query['CompanyEmail'] = $request->companyEmail;
        }

        if (null !== $request->companyName) {
            @$query['CompanyName'] = $request->companyName;
        }

        if (null !== $request->companyPhone) {
            @$query['CompanyPhone'] = $request->companyPhone;
        }

        if (null !== $request->companyType) {
            @$query['CompanyType'] = $request->companyType;
        }

        if (null !== $request->countryCode) {
            @$query['CountryCode'] = $request->countryCode;
        }

        if (null !== $request->department) {
            @$query['Department'] = $request->department;
        }

        if (null !== $request->lang) {
            @$query['Lang'] = $request->lang;
        }

        if (null !== $request->postCode) {
            @$query['PostCode'] = $request->postCode;
        }

        if (null !== $request->province) {
            @$query['Province'] = $request->province;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateCompany',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateCompanyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a company.
     *
     * @param request - CreateCompanyRequest
     *
     * @returns CreateCompanyResponse
     *
     * @param CreateCompanyRequest $request
     *
     * @return CreateCompanyResponse
     */
    public function createCompany($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createCompanyWithOptions($request, $runtime);
    }

    /**
     * Creates a contact for certificate applications.
     *
     * @param request - CreateContactRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateContactResponse
     *
     * @param CreateContactRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return CreateContactResponse
     */
    public function createContactWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->email) {
            @$query['Email'] = $request->email;
        }

        if (null !== $request->idcard) {
            @$query['Idcard'] = $request->idcard;
        }

        if (null !== $request->mobile) {
            @$query['Mobile'] = $request->mobile;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->webhooks) {
            @$query['Webhooks'] = $request->webhooks;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateContact',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateContactResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a contact for certificate applications.
     *
     * @param request - CreateContactRequest
     *
     * @returns CreateContactResponse
     *
     * @param CreateContactRequest $request
     *
     * @return CreateContactResponse
     */
    public function createContact($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createContactWithOptions($request, $runtime);
    }

    /**
     * Creates a certificate signing request (CSR). A CSR is a certificate request file that contains your SSL certificate information, such as the domain names bound to the certificate, and the name and geographic location of the certificate holder. You must provide a CSR when you submit a certificate application to a certificate authority (CA). After the CA approves your application, it uses its root CA private key to sign the CSR and generates the SSL certificate public key, which is the SSL certificate issued to you. The private key of the SSL certificate is the private key generated when you create the CSR.
     *
     * @param request - CreateCsrRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateCsrResponse
     *
     * @param CreateCsrRequest $request
     * @param RuntimeOptions   $runtime
     *
     * @return CreateCsrResponse
     */
    public function createCsrWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->algorithm) {
            @$query['Algorithm'] = $request->algorithm;
        }

        if (null !== $request->commonName) {
            @$query['CommonName'] = $request->commonName;
        }

        if (null !== $request->corpName) {
            @$query['CorpName'] = $request->corpName;
        }

        if (null !== $request->countryCode) {
            @$query['CountryCode'] = $request->countryCode;
        }

        if (null !== $request->department) {
            @$query['Department'] = $request->department;
        }

        if (null !== $request->keySize) {
            @$query['KeySize'] = $request->keySize;
        }

        if (null !== $request->locality) {
            @$query['Locality'] = $request->locality;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->province) {
            @$query['Province'] = $request->province;
        }

        if (null !== $request->sans) {
            @$query['Sans'] = $request->sans;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateCsr',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateCsrResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a certificate signing request (CSR). A CSR is a certificate request file that contains your SSL certificate information, such as the domain names bound to the certificate, and the name and geographic location of the certificate holder. You must provide a CSR when you submit a certificate application to a certificate authority (CA). After the CA approves your application, it uses its root CA private key to sign the CSR and generates the SSL certificate public key, which is the SSL certificate issued to you. The private key of the SSL certificate is the private key generated when you create the CSR.
     *
     * @param request - CreateCsrRequest
     *
     * @returns CreateCsrResponse
     *
     * @param CreateCsrRequest $request
     *
     * @return CreateCsrResponse
     */
    public function createCsr($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createCsrWithOptions($request, $runtime);
    }

    /**
     * Creates certificate deployment tasks to deploy issued SSL certificates to Alibaba Cloud or third-party cloud services. You can run the tasks immediately or at a specified time to provide trusted identity authentication and secure data transmission for your websites.
     *
     * @remarks
     * After a task is created, it is in the editing state. You must call the UpdateDeploymentJobStatus operation to change the state to pending execution. Otherwise, the task will not be executed.
     *
     * @param request - CreateDeploymentJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDeploymentJobResponse
     *
     * @param CreateDeploymentJobRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return CreateDeploymentJobResponse
     */
    public function createDeploymentJobWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->certIds) {
            @$query['CertIds'] = $request->certIds;
        }

        if (null !== $request->contactIds) {
            @$query['ContactIds'] = $request->contactIds;
        }

        if (null !== $request->jobType) {
            @$query['JobType'] = $request->jobType;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->resourceIds) {
            @$query['ResourceIds'] = $request->resourceIds;
        }

        if (null !== $request->scheduleTime) {
            @$query['ScheduleTime'] = $request->scheduleTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateDeploymentJob',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateDeploymentJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates certificate deployment tasks to deploy issued SSL certificates to Alibaba Cloud or third-party cloud services. You can run the tasks immediately or at a specified time to provide trusted identity authentication and secure data transmission for your websites.
     *
     * @remarks
     * After a task is created, it is in the editing state. You must call the UpdateDeploymentJobStatus operation to change the state to pending execution. Otherwise, the task will not be executed.
     *
     * @param request - CreateDeploymentJobRequest
     *
     * @returns CreateDeploymentJobResponse
     *
     * @param CreateDeploymentJobRequest $request
     *
     * @return CreateDeploymentJobResponse
     */
    public function createDeploymentJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createDeploymentJobWithOptions($request, $runtime);
    }

    /**
     * Rolls back a deployment.
     *
     * @param request - CreateRollbackTaskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateRollbackTaskResponse
     *
     * @param CreateRollbackTaskRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return CreateRollbackTaskResponse
     */
    public function createRollbackTaskWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->jobId) {
            @$query['JobId'] = $request->jobId;
        }

        if (null !== $request->workerId) {
            @$query['WorkerId'] = $request->workerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateRollbackTask',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateRollbackTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Rolls back a deployment.
     *
     * @param request - CreateRollbackTaskRequest
     *
     * @returns CreateRollbackTaskResponse
     *
     * @param CreateRollbackTaskRequest $request
     *
     * @return CreateRollbackTaskResponse
     */
    public function createRollbackTask($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createRollbackTaskWithOptions($request, $runtime);
    }

    /**
     * Applies for the issuance of a single client certificate in a general user certificate repository.
     *
     * @remarks
     * The queries per second (QPS) limit for a single user is 10. If the limit is exceeded, API calls are throttled, which may affect your services. Call this operation as needed.
     *
     * @param request - CreateWHClientCertificateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateWHClientCertificateResponse
     *
     * @param CreateWHClientCertificateRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return CreateWHClientCertificateResponse
     */
    public function createWHClientCertificateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->afterTime) {
            @$query['AfterTime'] = $request->afterTime;
        }

        if (null !== $request->algorithm) {
            @$query['Algorithm'] = $request->algorithm;
        }

        if (null !== $request->beforeTime) {
            @$query['BeforeTime'] = $request->beforeTime;
        }

        if (null !== $request->commonName) {
            @$query['CommonName'] = $request->commonName;
        }

        if (null !== $request->country) {
            @$query['Country'] = $request->country;
        }

        if (null !== $request->csr) {
            @$query['Csr'] = $request->csr;
        }

        if (null !== $request->days) {
            @$query['Days'] = $request->days;
        }

        if (null !== $request->immediately) {
            @$query['Immediately'] = $request->immediately;
        }

        if (null !== $request->locality) {
            @$query['Locality'] = $request->locality;
        }

        if (null !== $request->months) {
            @$query['Months'] = $request->months;
        }

        if (null !== $request->organization) {
            @$query['Organization'] = $request->organization;
        }

        if (null !== $request->organizationUnit) {
            @$query['OrganizationUnit'] = $request->organizationUnit;
        }

        if (null !== $request->parentIdentifier) {
            @$query['ParentIdentifier'] = $request->parentIdentifier;
        }

        if (null !== $request->sanType) {
            @$query['SanType'] = $request->sanType;
        }

        if (null !== $request->sanValue) {
            @$query['SanValue'] = $request->sanValue;
        }

        if (null !== $request->state) {
            @$query['State'] = $request->state;
        }

        if (null !== $request->years) {
            @$query['Years'] = $request->years;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateWHClientCertificate',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateWHClientCertificateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Applies for the issuance of a single client certificate in a general user certificate repository.
     *
     * @remarks
     * The queries per second (QPS) limit for a single user is 10. If the limit is exceeded, API calls are throttled, which may affect your services. Call this operation as needed.
     *
     * @param request - CreateWHClientCertificateRequest
     *
     * @returns CreateWHClientCertificateResponse
     *
     * @param CreateWHClientCertificateRequest $request
     *
     * @return CreateWHClientCertificateResponse
     */
    public function createWHClientCertificate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createWHClientCertificateWithOptions($request, $runtime);
    }

    /**
     * Creates a certificate repository.
     *
     * @remarks
     * This operation is used to query the list of certificate repositories.
     * ### QPS limit
     * The China single-user QPS limit for this operation is 10 calls per second. If this limit is exceeded, the API call is throttled, which may affect your business. Call this operation appropriately.
     *
     * @param request - CreateWarehouseRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateWarehouseResponse
     *
     * @param CreateWarehouseRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return CreateWarehouseResponse
     */
    public function createWarehouseWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->biz) {
            @$query['Biz'] = $request->biz;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->type) {
            @$query['Type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateWarehouse',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateWarehouseResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a certificate repository.
     *
     * @remarks
     * This operation is used to query the list of certificate repositories.
     * ### QPS limit
     * The China single-user QPS limit for this operation is 10 calls per second. If this limit is exceeded, the API call is throttled, which may affect your business. Call this operation appropriately.
     *
     * @param request - CreateWarehouseRequest
     *
     * @returns CreateWarehouseResponse
     *
     * @param CreateWarehouseRequest $request
     *
     * @return CreateWarehouseResponse
     */
    public function createWarehouse($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createWarehouseWithOptions($request, $runtime);
    }

    /**
     * Decrypts a certificate in a certificate repository.
     *
     * @remarks
     * The queries per second (QPS) limit per user for this API operation is 10. If the limit is exceeded, API calls are throttled, which may affect your services. Make API calls at a reasonable rate.
     *
     * @param request - DecryptRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DecryptResponse
     *
     * @param DecryptRequest $request
     * @param RuntimeOptions $runtime
     *
     * @return DecryptResponse
     */
    public function decryptWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->algorithm) {
            @$query['Algorithm'] = $request->algorithm;
        }

        if (null !== $request->certIdentifier) {
            @$query['CertIdentifier'] = $request->certIdentifier;
        }

        if (null !== $request->ciphertextBlob) {
            @$query['CiphertextBlob'] = $request->ciphertextBlob;
        }

        if (null !== $request->customIdentifier) {
            @$query['CustomIdentifier'] = $request->customIdentifier;
        }

        if (null !== $request->messageType) {
            @$query['MessageType'] = $request->messageType;
        }

        if (null !== $request->warehouseId) {
            @$query['WarehouseId'] = $request->warehouseId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'Decrypt',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DecryptResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Decrypts a certificate in a certificate repository.
     *
     * @remarks
     * The queries per second (QPS) limit per user for this API operation is 10. If the limit is exceeded, API calls are throttled, which may affect your services. Make API calls at a reasonable rate.
     *
     * @param request - DecryptRequest
     *
     * @returns DecryptResponse
     *
     * @param DecryptRequest $request
     *
     * @return DecryptResponse
     */
    public function decrypt($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->decryptWithOptions($request, $runtime);
    }

    /**
     * Deletes a failed domain validated (DV) certificate application order.
     *
     * @remarks
     * You can call this operation to delete a certificate application order only in the following scenarios:
     * - The status of the order is **review failed**. You have called the [DescribeCertificateState](https://help.aliyun.com/document_detail/455800.html) operation to query the status of the certificate application order and the value of the **Type** parameter is **verify_fail**.
     * - The status of the order is **pending application**. You have called the [CancelOrderRequest](https://help.aliyun.com/document_detail/455299.html) operation to cancel a certificate application order whose status is pending review or being reviewed. The status of the certificate application order that is canceled in this case changes to **pending application**.
     *
     * @param request - DeleteCertificateRequestRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteCertificateRequestResponse
     *
     * @param DeleteCertificateRequestRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return DeleteCertificateRequestResponse
     */
    public function deleteCertificateRequestWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->orderId) {
            @$query['OrderId'] = $request->orderId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteCertificateRequest',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteCertificateRequestResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a failed domain validated (DV) certificate application order.
     *
     * @remarks
     * You can call this operation to delete a certificate application order only in the following scenarios:
     * - The status of the order is **review failed**. You have called the [DescribeCertificateState](https://help.aliyun.com/document_detail/455800.html) operation to query the status of the certificate application order and the value of the **Type** parameter is **verify_fail**.
     * - The status of the order is **pending application**. You have called the [CancelOrderRequest](https://help.aliyun.com/document_detail/455299.html) operation to cancel a certificate application order whose status is pending review or being reviewed. The status of the certificate application order that is canceled in this case changes to **pending application**.
     *
     * @param request - DeleteCertificateRequestRequest
     *
     * @returns DeleteCertificateRequestResponse
     *
     * @param DeleteCertificateRequestRequest $request
     *
     * @return DeleteCertificateRequestResponse
     */
    public function deleteCertificateRequest($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteCertificateRequestWithOptions($request, $runtime);
    }

    /**
     * Deletes an access key.
     *
     * @remarks
     * This operation is limited to 100 queries per second (QPS) per user. API calls that exceed this limit are throttled, which can impact your business.
     *
     * @param request - DeleteCloudAccessRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteCloudAccessResponse
     *
     * @param DeleteCloudAccessRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return DeleteCloudAccessResponse
     */
    public function deleteCloudAccessWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accessId) {
            @$query['AccessId'] = $request->accessId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteCloudAccess',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteCloudAccessResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an access key.
     *
     * @remarks
     * This operation is limited to 100 queries per second (QPS) per user. API calls that exceed this limit are throttled, which can impact your business.
     *
     * @param request - DeleteCloudAccessRequest
     *
     * @returns DeleteCloudAccessResponse
     *
     * @param DeleteCloudAccessRequest $request
     *
     * @return DeleteCloudAccessResponse
     */
    public function deleteCloudAccess($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteCloudAccessWithOptions($request, $runtime);
    }

    /**
     * Deletes a company.
     *
     * @param request - DeleteCompanyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteCompanyResponse
     *
     * @param DeleteCompanyRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return DeleteCompanyResponse
     */
    public function deleteCompanyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->companyId) {
            @$query['CompanyId'] = $request->companyId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteCompany',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteCompanyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a company.
     *
     * @param request - DeleteCompanyRequest
     *
     * @returns DeleteCompanyResponse
     *
     * @param DeleteCompanyRequest $request
     *
     * @return DeleteCompanyResponse
     */
    public function deleteCompany($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteCompanyWithOptions($request, $runtime);
    }

    /**
     * Deletes a contact.
     *
     * @param request - DeleteContactRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteContactResponse
     *
     * @param DeleteContactRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return DeleteContactResponse
     */
    public function deleteContactWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->contactId) {
            @$query['ContactId'] = $request->contactId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteContact',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteContactResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a contact.
     *
     * @param request - DeleteContactRequest
     *
     * @returns DeleteContactResponse
     *
     * @param DeleteContactRequest $request
     *
     * @return DeleteContactResponse
     */
    public function deleteContact($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteContactWithOptions($request, $runtime);
    }

    /**
     * Deletes a certificate signing request (CSR) that is no longer needed.
     *
     * @param request - DeleteCsrRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteCsrResponse
     *
     * @param DeleteCsrRequest $request
     * @param RuntimeOptions   $runtime
     *
     * @return DeleteCsrResponse
     */
    public function deleteCsrWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->csrId) {
            @$query['CsrId'] = $request->csrId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteCsr',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteCsrResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a certificate signing request (CSR) that is no longer needed.
     *
     * @param request - DeleteCsrRequest
     *
     * @returns DeleteCsrResponse
     *
     * @param DeleteCsrRequest $request
     *
     * @return DeleteCsrResponse
     */
    public function deleteCsr($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteCsrWithOptions($request, $runtime);
    }

    /**
     * Deletes a certificate deployment task.
     *
     * @param request - DeleteDeploymentJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDeploymentJobResponse
     *
     * @param DeleteDeploymentJobRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return DeleteDeploymentJobResponse
     */
    public function deleteDeploymentJobWithOptions($request, $runtime)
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
            'action' => 'DeleteDeploymentJob',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteDeploymentJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a certificate deployment task.
     *
     * @param request - DeleteDeploymentJobRequest
     *
     * @returns DeleteDeploymentJobResponse
     *
     * @param DeleteDeploymentJobRequest $request
     *
     * @return DeleteDeploymentJobResponse
     */
    public function deleteDeploymentJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteDeploymentJobWithOptions($request, $runtime);
    }

    /**
     * Deletes an instance.
     *
     * @remarks
     * Queries the status information of a private certificate authority (CA) instance that you purchased from the Certificate Management Service console by using the instance ID. The information includes the status of the CA instance, the number of certificates included, and the number of issued certificates.
     * Before you call this operation, you must purchase a private CA from the [Certificate Management Service console](https://yundun.console.aliyun.com/?p=cas#/pca/rootlist). For more information, see [Purchase a private CA](https://help.aliyun.com/document_detail/208553.html).
     * ## QPS limit
     * The queries per second (QPS) limit for a single user is 10. If the limit is exceeded, API calls are throttled, which may affect your business. Make API calls at a reasonable rate.
     *
     * @param request - DeleteInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteInstanceResponse
     *
     * @param DeleteInstanceRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return DeleteInstanceResponse
     */
    public function deleteInstanceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteInstance',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an instance.
     *
     * @remarks
     * Queries the status information of a private certificate authority (CA) instance that you purchased from the Certificate Management Service console by using the instance ID. The information includes the status of the CA instance, the number of certificates included, and the number of issued certificates.
     * Before you call this operation, you must purchase a private CA from the [Certificate Management Service console](https://yundun.console.aliyun.com/?p=cas#/pca/rootlist). For more information, see [Purchase a private CA](https://help.aliyun.com/document_detail/208553.html).
     * ## QPS limit
     * The queries per second (QPS) limit for a single user is 10. If the limit is exceeded, API calls are throttled, which may affect your business. Make API calls at a reasonable rate.
     *
     * @param request - DeleteInstanceRequest
     *
     * @returns DeleteInstanceResponse
     *
     * @param DeleteInstanceRequest $request
     *
     * @return DeleteInstanceResponse
     */
    public function deleteInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteInstanceWithOptions($request, $runtime);
    }

    /**
     * Deletes a private certificate from a certificate application repository.
     *
     * @remarks
     * You can call the DeletePCACert operation to delete a private certificate from a certificate application repository.
     * ### Limits
     * You can call this operation up to 10 times per second per account. If the number of the calls per second exceeds the limit, throttling is triggered. As a result, your business may be affected. We recommend that you take note of the limit when you call this operation.
     *
     * @param request - DeletePCACertRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeletePCACertResponse
     *
     * @param DeletePCACertRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return DeletePCACertResponse
     */
    public function deletePCACertWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->identifier) {
            @$query['Identifier'] = $request->identifier;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeletePCACert',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeletePCACertResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a private certificate from a certificate application repository.
     *
     * @remarks
     * You can call the DeletePCACert operation to delete a private certificate from a certificate application repository.
     * ### Limits
     * You can call this operation up to 10 times per second per account. If the number of the calls per second exceeds the limit, throttling is triggered. As a result, your business may be affected. We recommend that you take note of the limit when you call this operation.
     *
     * @param request - DeletePCACertRequest
     *
     * @returns DeletePCACertResponse
     *
     * @param DeletePCACertRequest $request
     *
     * @return DeletePCACertResponse
     */
    public function deletePCACert($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deletePCACertWithOptions($request, $runtime);
    }

    /**
     * Deletes expired, revoked, or uploaded certificates.
     *
     * @remarks
     * The rate limit for this API operation is 100 calls per second per user. If the limit is exceeded, API calls are throttled, which may affect your services. Call this operation as needed.
     *
     * @param request - DeleteUserCertificateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteUserCertificateResponse
     *
     * @param DeleteUserCertificateRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DeleteUserCertificateResponse
     */
    public function deleteUserCertificateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->certId) {
            @$query['CertId'] = $request->certId;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteUserCertificate',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteUserCertificateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes expired, revoked, or uploaded certificates.
     *
     * @remarks
     * The rate limit for this API operation is 100 calls per second per user. If the limit is exceeded, API calls are throttled, which may affect your services. Call this operation as needed.
     *
     * @param request - DeleteUserCertificateRequest
     *
     * @returns DeleteUserCertificateResponse
     *
     * @param DeleteUserCertificateRequest $request
     *
     * @return DeleteUserCertificateResponse
     */
    public function deleteUserCertificate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteUserCertificateWithOptions($request, $runtime);
    }

    /**
     * Deletes a certificate warehouse.
     *
     * @remarks
     * This operation deletes a certificate warehouse.
     * ### QPS limit
     * This operation has a QPS limit of 10 requests per second per user. Exceeding this limit causes subsequent API calls to be throttled, which can impact your services. To ensure service availability, call this operation at a reasonable rate.
     *
     * @param request - DeleteWarehouseRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteWarehouseResponse
     *
     * @param DeleteWarehouseRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return DeleteWarehouseResponse
     */
    public function deleteWarehouseWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->warehouseInstanceId) {
            @$query['WarehouseInstanceId'] = $request->warehouseInstanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteWarehouse',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteWarehouseResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a certificate warehouse.
     *
     * @remarks
     * This operation deletes a certificate warehouse.
     * ### QPS limit
     * This operation has a QPS limit of 10 requests per second per user. Exceeding this limit causes subsequent API calls to be throttled, which can impact your services. To ensure service availability, call this operation at a reasonable rate.
     *
     * @param request - DeleteWarehouseRequest
     *
     * @returns DeleteWarehouseResponse
     *
     * @param DeleteWarehouseRequest $request
     *
     * @return DeleteWarehouseResponse
     */
    public function deleteWarehouse($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteWarehouseWithOptions($request, $runtime);
    }

    /**
     * Deletes a worker task from a certificate deployment task.
     *
     * @param request - DeleteWorkerResourceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteWorkerResourceResponse
     *
     * @param DeleteWorkerResourceRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DeleteWorkerResourceResponse
     */
    public function deleteWorkerResourceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->jobId) {
            @$query['JobId'] = $request->jobId;
        }

        if (null !== $request->workerId) {
            @$query['WorkerId'] = $request->workerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteWorkerResource',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteWorkerResourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a worker task from a certificate deployment task.
     *
     * @param request - DeleteWorkerResourceRequest
     *
     * @returns DeleteWorkerResourceResponse
     *
     * @param DeleteWorkerResourceRequest $request
     *
     * @return DeleteWorkerResourceResponse
     */
    public function deleteWorkerResource($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteWorkerResourceWithOptions($request, $runtime);
    }

    /**
     * Queries the status of a specified certificate application order.
     *
     * @remarks
     * If you have not completed domain name ownership verification after submitting a certificate application, you can call this operation to obtain the information required to complete the verification. You can complete the domain name verification on the DNS management platform of the domain name (DNS verification) or the domain name server (file verification) based on the returned verification information.
     * The certificate application enters the review process of the certificate authority (CA) only after you complete the domain name verification. After the CA approves your certificate application, the certificate is issued. If the certificate is already issued, you can call this operation to obtain the issued certificate file and the private key content.
     * <props="china">For the complete process of applying for a certificate by using the certificate resource plan API, refer to [Process of applying for a certificate by using the API](https://help.aliyun.com/document_detail/204741.html).
     *
     * @param request - DescribeCertificateStateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeCertificateStateResponse
     *
     * @param DescribeCertificateStateRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return DescribeCertificateStateResponse
     */
    public function describeCertificateStateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->orderId) {
            @$query['OrderId'] = $request->orderId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeCertificateState',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeCertificateStateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the status of a specified certificate application order.
     *
     * @remarks
     * If you have not completed domain name ownership verification after submitting a certificate application, you can call this operation to obtain the information required to complete the verification. You can complete the domain name verification on the DNS management platform of the domain name (DNS verification) or the domain name server (file verification) based on the returned verification information.
     * The certificate application enters the review process of the certificate authority (CA) only after you complete the domain name verification. After the CA approves your certificate application, the certificate is issued. If the certificate is already issued, you can call this operation to obtain the issued certificate file and the private key content.
     * <props="china">For the complete process of applying for a certificate by using the certificate resource plan API, refer to [Process of applying for a certificate by using the API](https://help.aliyun.com/document_detail/204741.html).
     *
     * @param request - DescribeCertificateStateRequest
     *
     * @returns DescribeCertificateStateResponse
     *
     * @param DescribeCertificateStateRequest $request
     *
     * @return DescribeCertificateStateResponse
     */
    public function describeCertificateState($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeCertificateStateWithOptions($request, $runtime);
    }

    /**
     * Queries the number of cloud resources on which certificates were deployed by using a multi-cloud deployment task.
     *
     * @param request - DescribeCloudResourceStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeCloudResourceStatusResponse
     *
     * @param DescribeCloudResourceStatusRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return DescribeCloudResourceStatusResponse
     */
    public function describeCloudResourceStatusWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->secretId) {
            @$query['SecretId'] = $request->secretId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeCloudResourceStatus',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeCloudResourceStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the number of cloud resources on which certificates were deployed by using a multi-cloud deployment task.
     *
     * @param request - DescribeCloudResourceStatusRequest
     *
     * @returns DescribeCloudResourceStatusResponse
     *
     * @param DescribeCloudResourceStatusRequest $request
     *
     * @return DescribeCloudResourceStatusResponse
     */
    public function describeCloudResourceStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeCloudResourceStatusWithOptions($request, $runtime);
    }

    /**
     * Retrieves information about a certificate deployment task, including the task status, target resources, and certificates.
     *
     * @param request - DescribeDeploymentJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDeploymentJobResponse
     *
     * @param DescribeDeploymentJobRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DescribeDeploymentJobResponse
     */
    public function describeDeploymentJobWithOptions($request, $runtime)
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
            'action' => 'DescribeDeploymentJob',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDeploymentJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves information about a certificate deployment task, including the task status, target resources, and certificates.
     *
     * @param request - DescribeDeploymentJobRequest
     *
     * @returns DescribeDeploymentJobResponse
     *
     * @param DescribeDeploymentJobRequest $request
     *
     * @return DescribeDeploymentJobResponse
     */
    public function describeDeploymentJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDeploymentJobWithOptions($request, $runtime);
    }

    /**
     * Queries the execution status summary of a certificate deployment task, including the number of succeeded and failed workers.
     *
     * @param request - DescribeDeploymentJobStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDeploymentJobStatusResponse
     *
     * @param DescribeDeploymentJobStatusRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return DescribeDeploymentJobStatusResponse
     */
    public function describeDeploymentJobStatusWithOptions($request, $runtime)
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
            'action' => 'DescribeDeploymentJobStatus',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDeploymentJobStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the execution status summary of a certificate deployment task, including the number of succeeded and failed workers.
     *
     * @param request - DescribeDeploymentJobStatusRequest
     *
     * @returns DescribeDeploymentJobStatusResponse
     *
     * @param DescribeDeploymentJobStatusRequest $request
     *
     * @return DescribeDeploymentJobStatusResponse
     */
    public function describeDeploymentJobStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDeploymentJobStatusWithOptions($request, $runtime);
    }

    /**
     * Queries the quota and usage of domain validated (DV) certificate packages.
     *
     * @param request - DescribePackageStateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribePackageStateResponse
     *
     * @param DescribePackageStateRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DescribePackageStateResponse
     */
    public function describePackageStateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->productCode) {
            @$query['ProductCode'] = $request->productCode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribePackageState',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribePackageStateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the quota and usage of domain validated (DV) certificate packages.
     *
     * @param request - DescribePackageStateRequest
     *
     * @returns DescribePackageStateResponse
     *
     * @param DescribePackageStateRequest $request
     *
     * @return DescribePackageStateResponse
     */
    public function describePackageState($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describePackageStateWithOptions($request, $runtime);
    }

    /**
     * Retrieves the details of a certificate stored in a certificate warehouse.
     *
     * @param request - DescribeWarehouseCertRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeWarehouseCertResponse
     *
     * @param DescribeWarehouseCertRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DescribeWarehouseCertResponse
     */
    public function describeWarehouseCertWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->certIdentifier) {
            @$query['CertIdentifier'] = $request->certIdentifier;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeWarehouseCert',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeWarehouseCertResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a certificate stored in a certificate warehouse.
     *
     * @param request - DescribeWarehouseCertRequest
     *
     * @returns DescribeWarehouseCertResponse
     *
     * @param DescribeWarehouseCertRequest $request
     *
     * @return DescribeWarehouseCertResponse
     */
    public function describeWarehouseCert($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeWarehouseCertWithOptions($request, $runtime);
    }

    /**
     * Encrypts data by using a certificate in a certificate application repository.
     *
     * @remarks
     * The queries per second (QPS) limit for a single user is 10. If you exceed this limit, API calls are throttled, which may affect your business. To prevent this, call this operation at a reasonable rate.
     *
     * @param request - EncryptRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EncryptResponse
     *
     * @param EncryptRequest $request
     * @param RuntimeOptions $runtime
     *
     * @return EncryptResponse
     */
    public function encryptWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->algorithm) {
            @$query['Algorithm'] = $request->algorithm;
        }

        if (null !== $request->certIdentifier) {
            @$query['CertIdentifier'] = $request->certIdentifier;
        }

        if (null !== $request->customIdentifier) {
            @$query['CustomIdentifier'] = $request->customIdentifier;
        }

        if (null !== $request->messageType) {
            @$query['MessageType'] = $request->messageType;
        }

        if (null !== $request->plaintext) {
            @$query['Plaintext'] = $request->plaintext;
        }

        if (null !== $request->warehouseId) {
            @$query['WarehouseId'] = $request->warehouseId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'Encrypt',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EncryptResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Encrypts data by using a certificate in a certificate application repository.
     *
     * @remarks
     * The queries per second (QPS) limit for a single user is 10. If you exceed this limit, API calls are throttled, which may affect your business. To prevent this, call this operation at a reasonable rate.
     *
     * @param request - EncryptRequest
     *
     * @returns EncryptResponse
     *
     * @param EncryptRequest $request
     *
     * @return EncryptResponse
     */
    public function encrypt($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->encryptWithOptions($request, $runtime);
    }

    /**
     * Queries the number of assets.
     *
     * @remarks
     * Queries the number of CA certificates (including root CA certificates and subordinate CA certificates) that you have created.
     * ## QPS limit
     * The China single-user QPS limit for this API is 10 calls per second. If this limit is exceeded, the API calls are throttled, which may affect your business. Call this API appropriately.
     *
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAssetCountResponse
     *
     * @param RuntimeOptions $runtime
     *
     * @return GetAssetCountResponse
     */
    public function getAssetCountWithOptions($runtime)
    {
        $req = new OpenApiRequest([]);
        $params = new Params([
            'action' => 'GetAssetCount',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAssetCountResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the number of assets.
     *
     * @remarks
     * Queries the number of CA certificates (including root CA certificates and subordinate CA certificates) that you have created.
     * ## QPS limit
     * The China single-user QPS limit for this API is 10 calls per second. If this limit is exceeded, the API calls are throttled, which may affect your business. Call this API appropriately.
     *
     * @returns GetAssetCountResponse
     *
     * @return GetAssetCountResponse
     */
    public function getAssetCount()
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAssetCountWithOptions($runtime);
    }

    /**
     * Queries the remaining quota for certificate application repository operations.
     *
     * @remarks
     * The queries per second (QPS) limit for this operation is 10 calls per second for each user. If you exceed the limit, your API calls are throttled. This may impact your business. Call this operation at a reasonable rate.
     *
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCertWarehouseQuotaResponse
     *
     * @param RuntimeOptions $runtime
     *
     * @return GetCertWarehouseQuotaResponse
     */
    public function getCertWarehouseQuotaWithOptions($runtime)
    {
        $req = new OpenApiRequest([]);
        $params = new Params([
            'action' => 'GetCertWarehouseQuota',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetCertWarehouseQuotaResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the remaining quota for certificate application repository operations.
     *
     * @remarks
     * The queries per second (QPS) limit for this operation is 10 calls per second for each user. If you exceed the limit, your API calls are throttled. This may impact your business. Call this operation at a reasonable rate.
     *
     * @returns GetCertWarehouseQuotaResponse
     *
     * @return GetCertWarehouseQuotaResponse
     */
    public function getCertWarehouseQuota()
    {
        $runtime = new RuntimeOptions([]);

        return $this->getCertWarehouseQuotaWithOptions($runtime);
    }

    /**
     * Queries the details of a certificate. The certificate content and private key are not returned.
     *
     * @remarks
     * The queries per second (QPS) limit for a single user is 100. If the limit is exceeded, API calls are throttled, which may affect your services. Call this API operation at a reasonable frequency.
     *
     * @param request - GetCertificateDetailRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCertificateDetailResponse
     *
     * @param GetCertificateDetailRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return GetCertificateDetailResponse
     */
    public function getCertificateDetailWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->certificateId) {
            @$query['CertificateId'] = $request->certificateId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetCertificateDetail',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetCertificateDetailResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a certificate. The certificate content and private key are not returned.
     *
     * @remarks
     * The queries per second (QPS) limit for a single user is 100. If the limit is exceeded, API calls are throttled, which may affect your services. Call this API operation at a reasonable frequency.
     *
     * @param request - GetCertificateDetailRequest
     *
     * @returns GetCertificateDetailResponse
     *
     * @param GetCertificateDetailRequest $request
     *
     * @return GetCertificateDetailResponse
     */
    public function getCertificateDetail($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getCertificateDetailWithOptions($request, $runtime);
    }

    /**
     * Queries the number of certificate resource plans.
     *
     * @remarks
     * Queries the number of CA certificates that you have created, including root CA certificates and subordinate CA certificates.
     * ## QPS limits
     * The queries per second (QPS) limit per user is 10. If the limit is exceeded, API calls are throttled, which may affect your services. Call the operation at a reasonable frequency.
     *
     * @param request - GetCertificatePackageCountRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCertificatePackageCountResponse
     *
     * @param GetCertificatePackageCountRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return GetCertificatePackageCountResponse
     */
    public function getCertificatePackageCountWithOptions($request, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([]);
        $params = new Params([
            'action' => 'GetCertificatePackageCount',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetCertificatePackageCountResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the number of certificate resource plans.
     *
     * @remarks
     * Queries the number of CA certificates that you have created, including root CA certificates and subordinate CA certificates.
     * ## QPS limits
     * The queries per second (QPS) limit per user is 10. If the limit is exceeded, API calls are throttled, which may affect your services. Call the operation at a reasonable frequency.
     *
     * @param request - GetCertificatePackageCountRequest
     *
     * @returns GetCertificatePackageCountResponse
     *
     * @param GetCertificatePackageCountRequest $request
     *
     * @return GetCertificatePackageCountResponse
     */
    public function getCertificatePackageCount($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getCertificatePackageCountWithOptions($request, $runtime);
    }

    /**
     * Retrieves the company details.
     *
     * @param request - GetCompanyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCompanyResponse
     *
     * @param GetCompanyRequest $request
     * @param RuntimeOptions    $runtime
     *
     * @return GetCompanyResponse
     */
    public function getCompanyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->companyId) {
            @$query['CompanyId'] = $request->companyId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetCompany',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetCompanyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the company details.
     *
     * @param request - GetCompanyRequest
     *
     * @returns GetCompanyResponse
     *
     * @param GetCompanyRequest $request
     *
     * @return GetCompanyResponse
     */
    public function getCompany($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getCompanyWithOptions($request, $runtime);
    }

    /**
     * Retrieves a contact.
     *
     * @remarks
     * Queries the details of a contact.
     * ## Rate limit
     * The rate limit for this operation is 10 queries per second (QPS) per user. If the limit is exceeded, API calls are throttled, which may affect your services. Plan your calls accordingly.
     *
     * @param request - GetContactRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetContactResponse
     *
     * @param GetContactRequest $request
     * @param RuntimeOptions    $runtime
     *
     * @return GetContactResponse
     */
    public function getContactWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->contactId) {
            @$query['ContactId'] = $request->contactId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetContact',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetContactResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a contact.
     *
     * @remarks
     * Queries the details of a contact.
     * ## Rate limit
     * The rate limit for this operation is 10 queries per second (QPS) per user. If the limit is exceeded, API calls are throttled, which may affect your services. Plan your calls accordingly.
     *
     * @param request - GetContactRequest
     *
     * @returns GetContactResponse
     *
     * @param GetContactRequest $request
     *
     * @return GetContactResponse
     */
    public function getContact($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getContactWithOptions($request, $runtime);
    }

    /**
     * Queries the content of a certificate signing request (CSR).
     *
     * @param request - GetCsrDetailRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCsrDetailResponse
     *
     * @param GetCsrDetailRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return GetCsrDetailResponse
     */
    public function getCsrDetailWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->csrId) {
            @$query['CsrId'] = $request->csrId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetCsrDetail',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetCsrDetailResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the content of a certificate signing request (CSR).
     *
     * @param request - GetCsrDetailRequest
     *
     * @returns GetCsrDetailResponse
     *
     * @param GetCsrDetailRequest $request
     *
     * @return GetCsrDetailResponse
     */
    public function getCsrDetail($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getCsrDetailWithOptions($request, $runtime);
    }

    /**
     * Queries the details of an instance.
     *
     * @remarks
     * Queries the status information of a private certificate authority (CA) instance purchased through the SSL Certificate Service console based on the instance ID. The information includes the instance status, the total number of certificates, and the number of issued certificates.
     * Before you invoke this operation, you must purchase a private CA in the [digital certificate management service console](https://yundun.console.aliyun.com/?p=cas#/pca/rootlist). For more information, see [Purchase a private CA](https://help.aliyun.com/document_detail/208553.html).
     * ## QPS limits
     * The QPS limit per user for this operation is 10 calls per second. If the limit is exceeded, API calls are throttled, which may affect your business. Invoke this operation at a reasonable frequency.
     *
     * @param request - GetInstanceDetailRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetInstanceDetailResponse
     *
     * @param GetInstanceDetailRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return GetInstanceDetailResponse
     */
    public function getInstanceDetailWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->ownerUserId) {
            @$query['OwnerUserId'] = $request->ownerUserId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetInstanceDetail',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetInstanceDetailResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of an instance.
     *
     * @remarks
     * Queries the status information of a private certificate authority (CA) instance purchased through the SSL Certificate Service console based on the instance ID. The information includes the instance status, the total number of certificates, and the number of issued certificates.
     * Before you invoke this operation, you must purchase a private CA in the [digital certificate management service console](https://yundun.console.aliyun.com/?p=cas#/pca/rootlist). For more information, see [Purchase a private CA](https://help.aliyun.com/document_detail/208553.html).
     * ## QPS limits
     * The QPS limit per user for this operation is 10 calls per second. If the limit is exceeded, API calls are throttled, which may affect your business. Invoke this operation at a reasonable frequency.
     *
     * @param request - GetInstanceDetailRequest
     *
     * @returns GetInstanceDetailResponse
     *
     * @param GetInstanceDetailRequest $request
     *
     * @return GetInstanceDetailResponse
     */
    public function getInstanceDetail($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getInstanceDetailWithOptions($request, $runtime);
    }

    /**
     * Queries instance statistics.
     *
     * @param request - GetInstanceSummaryRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetInstanceSummaryResponse
     *
     * @param GetInstanceSummaryRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return GetInstanceSummaryResponse
     */
    public function getInstanceSummaryWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceType) {
            @$query['InstanceType'] = $request->instanceType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetInstanceSummary',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetInstanceSummaryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries instance statistics.
     *
     * @param request - GetInstanceSummaryRequest
     *
     * @returns GetInstanceSummaryResponse
     *
     * @param GetInstanceSummaryRequest $request
     *
     * @return GetInstanceSummaryResponse
     */
    public function getInstanceSummary($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getInstanceSummaryWithOptions($request, $runtime);
    }

    /**
     * Queries the matched resources.
     *
     * @remarks
     * Queries the status information of a private CA instance that you purchased in the SSL Certificate Service console by using the ID of the private CA instance. The status information includes the status of the CA instance, the number of certificates included, and the number of issued certificates.
     * Before you call this operation, you must purchase a private CA in the [Digital Certificate Management Service console](https://yundun.console.aliyun.com/?p=cas#/pca/rootlist). For more information, see [Purchase a private CA](https://help.aliyun.com/document_detail/208553.html).
     * ## QPS limits
     * The QPS limit for a single user is 10 calls per second. If the limit is exceeded, API calls are throttled, which may affect your business. Make API calls at a reasonable rate.
     *
     * @param request - GetMatchedResourcesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMatchedResourcesResponse
     *
     * @param GetMatchedResourcesRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return GetMatchedResourcesResponse
     */
    public function getMatchedResourcesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->certIds) {
            @$query['CertIds'] = $request->certIds;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->resourceScope) {
            @$query['ResourceScope'] = $request->resourceScope;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetMatchedResources',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetMatchedResourcesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the matched resources.
     *
     * @remarks
     * Queries the status information of a private CA instance that you purchased in the SSL Certificate Service console by using the ID of the private CA instance. The status information includes the status of the CA instance, the number of certificates included, and the number of issued certificates.
     * Before you call this operation, you must purchase a private CA in the [Digital Certificate Management Service console](https://yundun.console.aliyun.com/?p=cas#/pca/rootlist). For more information, see [Purchase a private CA](https://help.aliyun.com/document_detail/208553.html).
     * ## QPS limits
     * The QPS limit for a single user is 10 calls per second. If the limit is exceeded, API calls are throttled, which may affect your business. Make API calls at a reasonable rate.
     *
     * @param request - GetMatchedResourcesRequest
     *
     * @returns GetMatchedResourcesResponse
     *
     * @param GetMatchedResourcesRequest $request
     *
     * @return GetMatchedResourcesResponse
     */
    public function getMatchedResources($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getMatchedResourcesWithOptions($request, $runtime);
    }

    /**
     * Queries the number of assets with certificate-related risks, such as expired or soon-to-expire certificates.
     *
     * @remarks
     * This operation queries the number of created Certificate Authority (CA) certificates, including root and subordinate CA certificates.
     * ## QPS limits
     * The queries per second (QPS) limit for a single user is 10 calls per second. If you exceed this limit, API calls are rate-limited, which may affect your business. We recommend that you call this operation at a reasonable frequency.
     *
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetRiskCountResponse
     *
     * @param RuntimeOptions $runtime
     *
     * @return GetRiskCountResponse
     */
    public function getRiskCountWithOptions($runtime)
    {
        $req = new OpenApiRequest([]);
        $params = new Params([
            'action' => 'GetRiskCount',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetRiskCountResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the number of assets with certificate-related risks, such as expired or soon-to-expire certificates.
     *
     * @remarks
     * This operation queries the number of created Certificate Authority (CA) certificates, including root and subordinate CA certificates.
     * ## QPS limits
     * The queries per second (QPS) limit for a single user is 10 calls per second. If you exceed this limit, API calls are rate-limited, which may affect your business. We recommend that you call this operation at a reasonable frequency.
     *
     * @returns GetRiskCountResponse
     *
     * @return GetRiskCountResponse
     */
    public function getRiskCount()
    {
        $runtime = new RuntimeOptions([]);

        return $this->getRiskCountWithOptions($runtime);
    }

    /**
     * Queries the submission result of a certificate application.
     *
     * @remarks
     * This operation queries the submission result of a certificate application.
     * ## QPS limit
     * The QPS limit for a single user is 10 calls per second. If the limit is exceeded, API calls are throttled, which may affect your services. Call this operation at a reasonable frequency.
     *
     * @param request - GetTaskAttributeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetTaskAttributeResponse
     *
     * @param GetTaskAttributeRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return GetTaskAttributeResponse
     */
    public function getTaskAttributeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->taskId) {
            @$query['TaskId'] = $request->taskId;
        }

        if (null !== $request->taskType) {
            @$query['TaskType'] = $request->taskType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetTaskAttribute',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetTaskAttributeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the submission result of a certificate application.
     *
     * @remarks
     * This operation queries the submission result of a certificate application.
     * ## QPS limit
     * The QPS limit for a single user is 10 calls per second. If the limit is exceeded, API calls are throttled, which may affect your services. Call this operation at a reasonable frequency.
     *
     * @param request - GetTaskAttributeRequest
     *
     * @returns GetTaskAttributeResponse
     *
     * @param GetTaskAttributeRequest $request
     *
     * @return GetTaskAttributeResponse
     */
    public function getTaskAttribute($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getTaskAttributeWithOptions($request, $runtime);
    }

    /**
     * Retrieves the details of a certificate, including basic information and public and private key content. You can use this operation to download the certificate content and the private key.
     *
     * @remarks
     * The queries per second (QPS) limit per user for this operation is 100. If the limit is exceeded, API calls are throttled, which may affect your services. Call this operation at a reasonable rate.
     *
     * @param request - GetUserCertificateDetailRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetUserCertificateDetailResponse
     *
     * @param GetUserCertificateDetailRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return GetUserCertificateDetailResponse
     */
    public function getUserCertificateDetailWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->certFilter) {
            @$query['CertFilter'] = $request->certFilter;
        }

        if (null !== $request->certId) {
            @$query['CertId'] = $request->certId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetUserCertificateDetail',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetUserCertificateDetailResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a certificate, including basic information and public and private key content. You can use this operation to download the certificate content and the private key.
     *
     * @remarks
     * The queries per second (QPS) limit per user for this operation is 100. If the limit is exceeded, API calls are throttled, which may affect your services. Call this operation at a reasonable rate.
     *
     * @param request - GetUserCertificateDetailRequest
     *
     * @returns GetUserCertificateDetailResponse
     *
     * @param GetUserCertificateDetailRequest $request
     *
     * @return GetUserCertificateDetailResponse
     */
    public function getUserCertificateDetail($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getUserCertificateDetailWithOptions($request, $runtime);
    }

    /**
     * Queries the resource statistics list of cloud services.
     *
     * @remarks
     * Queries the number of CA certificates (including root CA certificates and subordinate CA certificates) that you have created.
     * ## QPS limit
     * The China single-user QPS limit for this operation is 10 calls per second. If this limit is exceeded, the API calls are throttled, which may affect your business. Call this operation as needed.
     *
     * @param request - ListAssetCountRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAssetCountResponse
     *
     * @param ListAssetCountRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return ListAssetCountResponse
     */
    public function listAssetCountWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->currentPage) {
            @$query['CurrentPage'] = $request->currentPage;
        }

        if (null !== $request->endDate) {
            @$query['EndDate'] = $request->endDate;
        }

        if (null !== $request->showSize) {
            @$query['ShowSize'] = $request->showSize;
        }

        if (null !== $request->startDate) {
            @$query['StartDate'] = $request->startDate;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAssetCount',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAssetCountResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the resource statistics list of cloud services.
     *
     * @remarks
     * Queries the number of CA certificates (including root CA certificates and subordinate CA certificates) that you have created.
     * ## QPS limit
     * The China single-user QPS limit for this operation is 10 calls per second. If this limit is exceeded, the API calls are throttled, which may affect your business. Call this operation as needed.
     *
     * @param request - ListAssetCountRequest
     *
     * @returns ListAssetCountResponse
     *
     * @param ListAssetCountRequest $request
     *
     * @return ListAssetCountResponse
     */
    public function listAssetCount($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listAssetCountWithOptions($request, $runtime);
    }

    /**
     * This API queries certificates in the certificate store.
     *
     * @remarks
     * The single-user QPS limit for this API is 10. Calls exceeding this limit are throttled, which may impact your business. Plan your API calls accordingly.
     *
     * @param request - ListCertRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListCertResponse
     *
     * @param ListCertRequest $request
     * @param RuntimeOptions  $runtime
     *
     * @return ListCertResponse
     */
    public function listCertWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->certType) {
            @$query['CertType'] = $request->certType;
        }

        if (null !== $request->currentPage) {
            @$query['CurrentPage'] = $request->currentPage;
        }

        if (null !== $request->identifiers) {
            @$query['Identifiers'] = $request->identifiers;
        }

        if (null !== $request->keyWord) {
            @$query['KeyWord'] = $request->keyWord;
        }

        if (null !== $request->showSize) {
            @$query['ShowSize'] = $request->showSize;
        }

        if (null !== $request->sourceType) {
            @$query['SourceType'] = $request->sourceType;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        if (null !== $request->warehouseId) {
            @$query['WarehouseId'] = $request->warehouseId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListCert',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListCertResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * This API queries certificates in the certificate store.
     *
     * @remarks
     * The single-user QPS limit for this API is 10. Calls exceeding this limit are throttled, which may impact your business. Plan your API calls accordingly.
     *
     * @param request - ListCertRequest
     *
     * @returns ListCertResponse
     *
     * @param ListCertRequest $request
     *
     * @return ListCertResponse
     */
    public function listCert($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listCertWithOptions($request, $runtime);
    }

    /**
     * Queries the list of certificate repositories.
     *
     * @remarks
     * Queries the list of certificate repositories.
     * ### QPS limit
     * The single-user QPS limit for this API is 10 calls per second. If this limit is exceeded, the API calls are throttled, which may affect your business. Call this API appropriately.
     *
     * @param request - ListCertWarehouseRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListCertWarehouseResponse
     *
     * @param ListCertWarehouseRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return ListCertWarehouseResponse
     */
    public function listCertWarehouseWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->currentPage) {
            @$query['CurrentPage'] = $request->currentPage;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->showSize) {
            @$query['ShowSize'] = $request->showSize;
        }

        if (null !== $request->type) {
            @$query['Type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListCertWarehouse',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListCertWarehouseResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of certificate repositories.
     *
     * @remarks
     * Queries the list of certificate repositories.
     * ### QPS limit
     * The single-user QPS limit for this API is 10 calls per second. If this limit is exceeded, the API calls are throttled, which may affect your business. Call this API appropriately.
     *
     * @param request - ListCertWarehouseRequest
     *
     * @returns ListCertWarehouseResponse
     *
     * @param ListCertWarehouseRequest $request
     *
     * @return ListCertWarehouseResponse
     */
    public function listCertWarehouse($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listCertWarehouseWithOptions($request, $runtime);
    }

    /**
     * Retrieves a list of certificates.
     *
     * @remarks
     * This operation queries the operation logs of CA certificates, including root CA certificates and subordinate CA certificates. Examples include creation logs and status modification logs.
     * The queries per second (QPS) limit for a single user is 10. If the limit is exceeded, API calls are throttled, which may affect your business. Call this operation as needed.
     *
     * @param request - ListCertificatesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListCertificatesResponse
     *
     * @param ListCertificatesRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return ListCertificatesResponse
     */
    public function listCertificatesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->certificateSource) {
            @$query['CertificateSource'] = $request->certificateSource;
        }

        if (null !== $request->certificateStatus) {
            @$query['CertificateStatus'] = $request->certificateStatus;
        }

        if (null !== $request->currentPage) {
            @$query['CurrentPage'] = $request->currentPage;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->keyword) {
            @$query['Keyword'] = $request->keyword;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->showSize) {
            @$query['ShowSize'] = $request->showSize;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListCertificates',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListCertificatesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of certificates.
     *
     * @remarks
     * This operation queries the operation logs of CA certificates, including root CA certificates and subordinate CA certificates. Examples include creation logs and status modification logs.
     * The queries per second (QPS) limit for a single user is 10. If the limit is exceeded, API calls are throttled, which may affect your business. Call this operation as needed.
     *
     * @param request - ListCertificatesRequest
     *
     * @returns ListCertificatesResponse
     *
     * @param ListCertificatesRequest $request
     *
     * @return ListCertificatesResponse
     */
    public function listCertificates($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listCertificatesWithOptions($request, $runtime);
    }

    /**
     * Queries the AccessKey pairs that are configured for multi-cloud certificate deployment.
     *
     * @param request - ListCloudAccessRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListCloudAccessResponse
     *
     * @param ListCloudAccessRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return ListCloudAccessResponse
     */
    public function listCloudAccessWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cloudName) {
            @$query['CloudName'] = $request->cloudName;
        }

        if (null !== $request->currentPage) {
            @$query['CurrentPage'] = $request->currentPage;
        }

        if (null !== $request->secretId) {
            @$query['SecretId'] = $request->secretId;
        }

        if (null !== $request->showSize) {
            @$query['ShowSize'] = $request->showSize;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListCloudAccess',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListCloudAccessResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the AccessKey pairs that are configured for multi-cloud certificate deployment.
     *
     * @param request - ListCloudAccessRequest
     *
     * @returns ListCloudAccessResponse
     *
     * @param ListCloudAccessRequest $request
     *
     * @return ListCloudAccessResponse
     */
    public function listCloudAccess($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listCloudAccessWithOptions($request, $runtime);
    }

    /**
     * Queries the cloud resources on which certificates are deployed, such as Server Load Balancer (SLB) instances and CDN domains.
     *
     * @param tmpReq - ListCloudResourcesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListCloudResourcesResponse
     *
     * @param ListCloudResourcesRequest $tmpReq
     * @param RuntimeOptions            $runtime
     *
     * @return ListCloudResourcesResponse
     */
    public function listCloudResourcesWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListCloudResourcesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->certIds) {
            $request->certIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->certIds, 'CertIds', 'json');
        }

        $query = [];
        if (null !== $request->certIdsShrink) {
            @$query['CertIds'] = $request->certIdsShrink;
        }

        if (null !== $request->cloudName) {
            @$query['CloudName'] = $request->cloudName;
        }

        if (null !== $request->cloudProduct) {
            @$query['CloudProduct'] = $request->cloudProduct;
        }

        if (null !== $request->currentPage) {
            @$query['CurrentPage'] = $request->currentPage;
        }

        if (null !== $request->keyword) {
            @$query['Keyword'] = $request->keyword;
        }

        if (null !== $request->secretId) {
            @$query['SecretId'] = $request->secretId;
        }

        if (null !== $request->showSize) {
            @$query['ShowSize'] = $request->showSize;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListCloudResources',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListCloudResourcesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the cloud resources on which certificates are deployed, such as Server Load Balancer (SLB) instances and CDN domains.
     *
     * @param request - ListCloudResourcesRequest
     *
     * @returns ListCloudResourcesResponse
     *
     * @param ListCloudResourcesRequest $request
     *
     * @return ListCloudResourcesResponse
     */
    public function listCloudResources($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listCloudResourcesWithOptions($request, $runtime);
    }

    /**
     * Retrieves a list of companies.
     *
     * @param request - ListCompaniesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListCompaniesResponse
     *
     * @param ListCompaniesRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return ListCompaniesResponse
     */
    public function listCompaniesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->companyId) {
            @$query['CompanyId'] = $request->companyId;
        }

        if (null !== $request->currentPage) {
            @$query['CurrentPage'] = $request->currentPage;
        }

        if (null !== $request->keyword) {
            @$query['Keyword'] = $request->keyword;
        }

        if (null !== $request->showSize) {
            @$query['ShowSize'] = $request->showSize;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListCompanies',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListCompaniesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of companies.
     *
     * @param request - ListCompaniesRequest
     *
     * @returns ListCompaniesResponse
     *
     * @param ListCompaniesRequest $request
     *
     * @return ListCompaniesResponse
     */
    public function listCompanies($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listCompaniesWithOptions($request, $runtime);
    }

    /**
     * Retrieves the list of contacts.
     *
     * @param request - ListContactRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListContactResponse
     *
     * @param ListContactRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return ListContactResponse
     */
    public function listContactWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->currentPage) {
            @$query['CurrentPage'] = $request->currentPage;
        }

        if (null !== $request->keyword) {
            @$query['Keyword'] = $request->keyword;
        }

        if (null !== $request->showSize) {
            @$query['ShowSize'] = $request->showSize;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListContact',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListContactResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the list of contacts.
     *
     * @param request - ListContactRequest
     *
     * @returns ListContactResponse
     *
     * @param ListContactRequest $request
     *
     * @return ListContactResponse
     */
    public function listContact($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listContactWithOptions($request, $runtime);
    }

    /**
     * Queries the certificate signing requests (CSRs) in your account.
     *
     * @param request - ListCsrRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListCsrResponse
     *
     * @param ListCsrRequest $request
     * @param RuntimeOptions $runtime
     *
     * @return ListCsrResponse
     */
    public function listCsrWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->algorithm) {
            @$query['Algorithm'] = $request->algorithm;
        }

        if (null !== $request->currentPage) {
            @$query['CurrentPage'] = $request->currentPage;
        }

        if (null !== $request->keyWord) {
            @$query['KeyWord'] = $request->keyWord;
        }

        if (null !== $request->showSize) {
            @$query['ShowSize'] = $request->showSize;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListCsr',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListCsrResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the certificate signing requests (CSRs) in your account.
     *
     * @param request - ListCsrRequest
     *
     * @returns ListCsrResponse
     *
     * @param ListCsrRequest $request
     *
     * @return ListCsrResponse
     */
    public function listCsr($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listCsrWithOptions($request, $runtime);
    }

    /**
     * Queries the list of deployment tasks.
     *
     * @remarks
     * After a task is created, it is in the editing state. You must call the UpdateDeploymentJobStatus operation to change the state to pending. Otherwise, the task will not be executed.
     *
     * @param request - ListDeploymentJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDeploymentJobResponse
     *
     * @param ListDeploymentJobRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return ListDeploymentJobResponse
     */
    public function listDeploymentJobWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->certId) {
            @$query['CertId'] = $request->certId;
        }

        if (null !== $request->currentPage) {
            @$query['CurrentPage'] = $request->currentPage;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->jobType) {
            @$query['JobType'] = $request->jobType;
        }

        if (null !== $request->showSize) {
            @$query['ShowSize'] = $request->showSize;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListDeploymentJob',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListDeploymentJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of deployment tasks.
     *
     * @remarks
     * After a task is created, it is in the editing state. You must call the UpdateDeploymentJobStatus operation to change the state to pending. Otherwise, the task will not be executed.
     *
     * @param request - ListDeploymentJobRequest
     *
     * @returns ListDeploymentJobResponse
     *
     * @param ListDeploymentJobRequest $request
     *
     * @return ListDeploymentJobResponse
     */
    public function listDeploymentJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listDeploymentJobWithOptions($request, $runtime);
    }

    /**
     * Retrieves the basic information of certificates deployed to cloud services after a deployment task is created, such as the certificate instance ID, certificate type, and certificate name.
     *
     * @param request - ListDeploymentJobCertRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDeploymentJobCertResponse
     *
     * @param ListDeploymentJobCertRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return ListDeploymentJobCertResponse
     */
    public function listDeploymentJobCertWithOptions($request, $runtime)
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
            'action' => 'ListDeploymentJobCert',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListDeploymentJobCertResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the basic information of certificates deployed to cloud services after a deployment task is created, such as the certificate instance ID, certificate type, and certificate name.
     *
     * @param request - ListDeploymentJobCertRequest
     *
     * @returns ListDeploymentJobCertResponse
     *
     * @param ListDeploymentJobCertRequest $request
     *
     * @return ListDeploymentJobCertResponse
     */
    public function listDeploymentJobCert($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listDeploymentJobCertWithOptions($request, $runtime);
    }

    /**
     * Queries the cloud resources associated with a deployment task. An empty list indicates that the resources are invalid and must be re-associated.
     *
     * @param request - ListDeploymentJobResourceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDeploymentJobResourceResponse
     *
     * @param ListDeploymentJobResourceRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return ListDeploymentJobResourceResponse
     */
    public function listDeploymentJobResourceWithOptions($request, $runtime)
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
            'action' => 'ListDeploymentJobResource',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListDeploymentJobResourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the cloud resources associated with a deployment task. An empty list indicates that the resources are invalid and must be re-associated.
     *
     * @param request - ListDeploymentJobResourceRequest
     *
     * @returns ListDeploymentJobResourceResponse
     *
     * @param ListDeploymentJobResourceRequest $request
     *
     * @return ListDeploymentJobResourceResponse
     */
    public function listDeploymentJobResource($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listDeploymentJobResourceWithOptions($request, $runtime);
    }

    /**
     * Retrieves a list of instances.
     *
     * @remarks
     * Queries the status information of a private certificate authority (CA) instance that you purchased from the Certificate Management Service console by using the instance ID. The status information includes the instance status, the total number of certificates, and the number of issued certificates.
     * Before you call this operation, you must purchase a private CA from the [Certificate Management Service console](https://yundun.console.aliyun.com/?p=cas#/pca/rootlist). For more information, see [Purchase a private CA](https://help.aliyun.com/document_detail/208553.html).
     * ## QPS limits
     * You can call this operation up to 10 times per second per user. If the number of calls per second exceeds the limit, throttling is triggered, which may affect your business. Make API calls at a reasonable rate.
     *
     * @param request - ListInstancesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListInstancesResponse
     *
     * @param ListInstancesRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return ListInstancesResponse
     */
    public function listInstancesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->autoReissueFlag) {
            @$query['AutoReissueFlag'] = $request->autoReissueFlag;
        }

        if (null !== $request->brand) {
            @$query['Brand'] = $request->brand;
        }

        if (null !== $request->certificateStatus) {
            @$query['CertificateStatus'] = $request->certificateStatus;
        }

        if (null !== $request->certificateType) {
            @$query['CertificateType'] = $request->certificateType;
        }

        if (null !== $request->currentPage) {
            @$query['CurrentPage'] = $request->currentPage;
        }

        if (null !== $request->instanceType) {
            @$query['InstanceType'] = $request->instanceType;
        }

        if (null !== $request->keyword) {
            @$query['Keyword'] = $request->keyword;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->serverDeployFlag) {
            @$query['ServerDeployFlag'] = $request->serverDeployFlag;
        }

        if (null !== $request->showSize) {
            @$query['ShowSize'] = $request->showSize;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        if (null !== $request->versionType) {
            @$query['VersionType'] = $request->versionType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListInstances',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListInstancesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of instances.
     *
     * @remarks
     * Queries the status information of a private certificate authority (CA) instance that you purchased from the Certificate Management Service console by using the instance ID. The status information includes the instance status, the total number of certificates, and the number of issued certificates.
     * Before you call this operation, you must purchase a private CA from the [Certificate Management Service console](https://yundun.console.aliyun.com/?p=cas#/pca/rootlist). For more information, see [Purchase a private CA](https://help.aliyun.com/document_detail/208553.html).
     * ## QPS limits
     * You can call this operation up to 10 times per second per user. If the number of calls per second exceeds the limit, throttling is triggered, which may affect your business. Make API calls at a reasonable rate.
     *
     * @param request - ListInstancesRequest
     *
     * @returns ListInstancesResponse
     *
     * @param ListInstancesRequest $request
     *
     * @return ListInstancesResponse
     */
    public function listInstances($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listInstancesWithOptions($request, $runtime);
    }

    /**
     * Queries the list of tag keys and values.
     *
     * @remarks
     * Queries the status information of a private CA instance purchased through the SSL Certificate Service console by using the ID of the private CA instance. The status information includes the status of the CA instance, the number of certificates contained, and the number of issued certificates.
     * Before you invoke this operation, you must purchase a private CA through the [Digital Certificate Management Service console](https://yundun.console.aliyun.com/?p=cas#/pca/rootlist). For more information, see [Purchase a private CA](https://help.aliyun.com/document_detail/208553.html).
     * ## QPS limit
     * The QPS limit for a single user is 10 invocations per second. If the limit is exceeded, API invocations are throttled, which may affect your services. Make API invocations at a reasonable rate.
     *
     * @param request - ListTagKeysRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListTagKeysResponse
     *
     * @param ListTagKeysRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return ListTagKeysResponse
     */
    public function listTagKeysWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->currentPage) {
            @$query['CurrentPage'] = $request->currentPage;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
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

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListTagKeys',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListTagKeysResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of tag keys and values.
     *
     * @remarks
     * Queries the status information of a private CA instance purchased through the SSL Certificate Service console by using the ID of the private CA instance. The status information includes the status of the CA instance, the number of certificates contained, and the number of issued certificates.
     * Before you invoke this operation, you must purchase a private CA through the [Digital Certificate Management Service console](https://yundun.console.aliyun.com/?p=cas#/pca/rootlist). For more information, see [Purchase a private CA](https://help.aliyun.com/document_detail/208553.html).
     * ## QPS limit
     * The QPS limit for a single user is 10 invocations per second. If the limit is exceeded, API invocations are throttled, which may affect your services. Make API invocations at a reasonable rate.
     *
     * @param request - ListTagKeysRequest
     *
     * @returns ListTagKeysResponse
     *
     * @param ListTagKeysRequest $request
     *
     * @return ListTagKeysResponse
     */
    public function listTagKeys($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listTagKeysWithOptions($request, $runtime);
    }

    /**
     * Queries the tags associated with a resource.
     *
     * @remarks
     * This operation queries the status information of a private certificate authority (CA) instance that you purchased through the SSL Certificate Service console by using the ID of the private CA instance. The information includes the status of the CA instance, the number of certificates contained, and the number of issued certificates.
     * Before you invoke this operation, you must purchase a private CA through the [Digital Certificate Management Service console](https://yundun.console.aliyun.com/?p=cas#/pca/rootlist). For more information, see [Purchase a private CA](https://help.aliyun.com/document_detail/208553.html).
     * ## Rate limit
     * The rate limit for this operation is 10 queries per second (QPS) per user. If the limit is exceeded, API invocations are throttled, which may affect your services. Invoke this operation at a reasonable rate.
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
        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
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
            'version' => '2020-04-07',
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
     * Queries the tags associated with a resource.
     *
     * @remarks
     * This operation queries the status information of a private certificate authority (CA) instance that you purchased through the SSL Certificate Service console by using the ID of the private CA instance. The information includes the status of the CA instance, the number of certificates contained, and the number of issued certificates.
     * Before you invoke this operation, you must purchase a private CA through the [Digital Certificate Management Service console](https://yundun.console.aliyun.com/?p=cas#/pca/rootlist). For more information, see [Purchase a private CA](https://help.aliyun.com/document_detail/208553.html).
     * ## Rate limit
     * The rate limit for this operation is 10 queries per second (QPS) per user. If the limit is exceeded, API invocations are throttled, which may affect your services. Invoke this operation at a reasonable rate.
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
     * Queries the list of managed orders.
     *
     * @remarks
     * This operation queries the managed orders for a certificate or an order.
     * ## QPS limits
     * The queries per second (QPS) limit per user for this operation is 10. If the limit is exceeded, API calls are throttled, which may affect your services. Call the operation at a reasonable rate.
     *
     * @param request - ListTrusteeOrderRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListTrusteeOrderResponse
     *
     * @param ListTrusteeOrderRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return ListTrusteeOrderResponse
     */
    public function listTrusteeOrderWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->certificateId) {
            @$query['CertificateId'] = $request->certificateId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->orderId) {
            @$query['OrderId'] = $request->orderId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListTrusteeOrder',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListTrusteeOrderResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of managed orders.
     *
     * @remarks
     * This operation queries the managed orders for a certificate or an order.
     * ## QPS limits
     * The queries per second (QPS) limit per user for this operation is 10. If the limit is exceeded, API calls are throttled, which may affect your services. Call the operation at a reasonable rate.
     *
     * @param request - ListTrusteeOrderRequest
     *
     * @returns ListTrusteeOrderResponse
     *
     * @param ListTrusteeOrderRequest $request
     *
     * @return ListTrusteeOrderResponse
     */
    public function listTrusteeOrder($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listTrusteeOrderWithOptions($request, $runtime);
    }

    /**
     * Queries the certificate list of an upload instance.
     *
     * @remarks
     * This operation queries the status information of a private certificate authority (CA) instance that you purchased through the SSL Certificate Service console by using the ID of the private CA instance. The status information includes the status of the CA instance, the number of certificates contained, and the number of issued certificates.
     * Before you invoke this operation, you must purchase a private CA through the [Digital Certificate Management Service console](https://yundun.console.aliyun.com/?p=cas#/pca/rootlist). For more information, see [Purchase a private CA](https://help.aliyun.com/document_detail/208553.html).
     * ## QPS limit
     * The QPS limit for a single user is 10 calls per second. If the limit is exceeded, API calls are throttled, which may affect your business. Make API calls at a reasonable rate.
     *
     * @param request - ListUploadInstanceCertificatesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListUploadInstanceCertificatesResponse
     *
     * @param ListUploadInstanceCertificatesRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return ListUploadInstanceCertificatesResponse
     */
    public function listUploadInstanceCertificatesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->certificateStatus) {
            @$query['CertificateStatus'] = $request->certificateStatus;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListUploadInstanceCertificates',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListUploadInstanceCertificatesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the certificate list of an upload instance.
     *
     * @remarks
     * This operation queries the status information of a private certificate authority (CA) instance that you purchased through the SSL Certificate Service console by using the ID of the private CA instance. The status information includes the status of the CA instance, the number of certificates contained, and the number of issued certificates.
     * Before you invoke this operation, you must purchase a private CA through the [Digital Certificate Management Service console](https://yundun.console.aliyun.com/?p=cas#/pca/rootlist). For more information, see [Purchase a private CA](https://help.aliyun.com/document_detail/208553.html).
     * ## QPS limit
     * The QPS limit for a single user is 10 calls per second. If the limit is exceeded, API calls are throttled, which may affect your business. Make API calls at a reasonable rate.
     *
     * @param request - ListUploadInstanceCertificatesRequest
     *
     * @returns ListUploadInstanceCertificatesResponse
     *
     * @param ListUploadInstanceCertificatesRequest $request
     *
     * @return ListUploadInstanceCertificatesResponse
     */
    public function listUploadInstanceCertificates($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listUploadInstanceCertificatesWithOptions($request, $runtime);
    }

    /**
     * Queries the list of uploaded certificate instances.
     *
     * @remarks
     * Queries the status information of a Private Certificate Authority (PCA) instance that you purchased in the SSL Certificate Service console by using the ID of the PCA instance. The information includes the instance status of the PCA instance, the total number of certificates, and the number of issued certificates.
     * Before you invoke this operation, you must purchase a private CA in the [digital certificate management service console](https://yundun.console.aliyun.com/?p=cas#/pca/rootlist). For more information, see [Purchase a private CA](https://help.aliyun.com/document_detail/208553.html).
     * ## QPS limit
     * The QPS limit per user is 10 queries per second. If the limit is exceeded, API invocations are throttled, which may affect your services. Invoke this operation as needed.
     *
     * @param request - ListUploadInstancesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListUploadInstancesResponse
     *
     * @param ListUploadInstancesRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return ListUploadInstancesResponse
     */
    public function listUploadInstancesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->certificateStatus) {
            @$query['CertificateStatus'] = $request->certificateStatus;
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

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->trusteeFlag) {
            @$query['TrusteeFlag'] = $request->trusteeFlag;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListUploadInstances',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListUploadInstancesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of uploaded certificate instances.
     *
     * @remarks
     * Queries the status information of a Private Certificate Authority (PCA) instance that you purchased in the SSL Certificate Service console by using the ID of the PCA instance. The information includes the instance status of the PCA instance, the total number of certificates, and the number of issued certificates.
     * Before you invoke this operation, you must purchase a private CA in the [digital certificate management service console](https://yundun.console.aliyun.com/?p=cas#/pca/rootlist). For more information, see [Purchase a private CA](https://help.aliyun.com/document_detail/208553.html).
     * ## QPS limit
     * The QPS limit per user is 10 queries per second. If the limit is exceeded, API invocations are throttled, which may affect your services. Invoke this operation as needed.
     *
     * @param request - ListUploadInstancesRequest
     *
     * @returns ListUploadInstancesResponse
     *
     * @param ListUploadInstancesRequest $request
     *
     * @return ListUploadInstancesResponse
     */
    public function listUploadInstances($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listUploadInstancesWithOptions($request, $runtime);
    }

    /**
     * Queries the list of user certificates or orders.
     *
     * @remarks
     * This operation is generally used to query the list of user certificates or orders. If OrderType is set to CERT or UPLOAD, the certificate list is queried. If OrderType is set to CPACK or BUY, the order list is queried.
     * ## QPS limits
     * The QPS limit per user is 10 queries per second. If the limit is exceeded, API calls are throttled, which may affect your services. Make API calls at a reasonable rate.
     *
     * @param request - ListUserCertificateOrderRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListUserCertificateOrderResponse
     *
     * @param ListUserCertificateOrderRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return ListUserCertificateOrderResponse
     */
    public function listUserCertificateOrderWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->currentPage) {
            @$query['CurrentPage'] = $request->currentPage;
        }

        if (null !== $request->keyword) {
            @$query['Keyword'] = $request->keyword;
        }

        if (null !== $request->orderType) {
            @$query['OrderType'] = $request->orderType;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->showSize) {
            @$query['ShowSize'] = $request->showSize;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListUserCertificateOrder',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListUserCertificateOrderResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of user certificates or orders.
     *
     * @remarks
     * This operation is generally used to query the list of user certificates or orders. If OrderType is set to CERT or UPLOAD, the certificate list is queried. If OrderType is set to CPACK or BUY, the order list is queried.
     * ## QPS limits
     * The QPS limit per user is 10 queries per second. If the limit is exceeded, API calls are throttled, which may affect your services. Make API calls at a reasonable rate.
     *
     * @param request - ListUserCertificateOrderRequest
     *
     * @returns ListUserCertificateOrderResponse
     *
     * @param ListUserCertificateOrderRequest $request
     *
     * @return ListUserCertificateOrderResponse
     */
    public function listUserCertificateOrder($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listUserCertificateOrderWithOptions($request, $runtime);
    }

    /**
     * Lists warehouses.
     *
     * @remarks
     * This operation lists your warehouses.
     * ### QPS limit
     * This operation has a per-user QPS limit of 10 requests per second. Calls exceeding this limit are throttled, which can affect your business.
     *
     * @param tmpReq - ListWarehouseRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListWarehouseResponse
     *
     * @param ListWarehouseRequest $tmpReq
     * @param RuntimeOptions       $runtime
     *
     * @return ListWarehouseResponse
     */
    public function listWarehouseWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListWarehouseShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->warehouseInstanceIds) {
            $request->warehouseInstanceIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->warehouseInstanceIds, 'WarehouseInstanceIds', 'json');
        }

        if (null !== $tmpReq->warehouseTypes) {
            $request->warehouseTypesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->warehouseTypes, 'WarehouseTypes', 'json');
        }

        $query = [];
        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->warehouseInstanceIdsShrink) {
            @$query['WarehouseInstanceIds'] = $request->warehouseInstanceIdsShrink;
        }

        if (null !== $request->warehouseTypesShrink) {
            @$query['WarehouseTypes'] = $request->warehouseTypesShrink;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListWarehouse',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListWarehouseResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists warehouses.
     *
     * @remarks
     * This operation lists your warehouses.
     * ### QPS limit
     * This operation has a per-user QPS limit of 10 requests per second. Calls exceeding this limit are throttled, which can affect your business.
     *
     * @param request - ListWarehouseRequest
     *
     * @returns ListWarehouseResponse
     *
     * @param ListWarehouseRequest $request
     *
     * @return ListWarehouseResponse
     */
    public function listWarehouse($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listWarehouseWithOptions($request, $runtime);
    }

    /**
     * Queries the worker tasks of a deployment task. Each worker task deploys a certificate to a specific cloud resource in a cloud service.
     *
     * @param request - ListWorkerResourceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListWorkerResourceResponse
     *
     * @param ListWorkerResourceRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return ListWorkerResourceResponse
     */
    public function listWorkerResourceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cloudProduct) {
            @$query['CloudProduct'] = $request->cloudProduct;
        }

        if (null !== $request->currentPage) {
            @$query['CurrentPage'] = $request->currentPage;
        }

        if (null !== $request->jobId) {
            @$query['JobId'] = $request->jobId;
        }

        if (null !== $request->showSize) {
            @$query['ShowSize'] = $request->showSize;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListWorkerResource',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListWorkerResourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the worker tasks of a deployment task. Each worker task deploys a certificate to a specific cloud resource in a cloud service.
     *
     * @param request - ListWorkerResourceRequest
     *
     * @returns ListWorkerResourceResponse
     *
     * @param ListWorkerResourceRequest $request
     *
     * @return ListWorkerResourceResponse
     */
    public function listWorkerResource($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listWorkerResourceWithOptions($request, $runtime);
    }

    /**
     * Changes the resource group to which a certificate or certificate order belongs.
     *
     * @param request - MoveResourceGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns MoveResourceGroupResponse
     *
     * @param MoveResourceGroupRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return MoveResourceGroupResponse
     */
    public function moveResourceGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->resourceId) {
            @$query['ResourceId'] = $request->resourceId;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'MoveResourceGroup',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return MoveResourceGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Changes the resource group to which a certificate or certificate order belongs.
     *
     * @param request - MoveResourceGroupRequest
     *
     * @returns MoveResourceGroupResponse
     *
     * @param MoveResourceGroupRequest $request
     *
     * @return MoveResourceGroupResponse
     */
    public function moveResourceGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->moveResourceGroupWithOptions($request, $runtime);
    }

    /**
     * Refunds an instance within 7 days.
     *
     * @remarks
     * This operation refunds an instance within 7 days. You must first purchase a subscription instance in the console and then call ListInstances to obtain the instance ID.
     * ## Rate limit
     * The rate limit for a single user is 10 calls per second. If the limit is exceeded, API calls are throttled, which may affect your services. Call the operation at a reasonable rate.
     *
     * @param request - RefundInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RefundInstanceResponse
     *
     * @param RefundInstanceRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return RefundInstanceResponse
     */
    public function refundInstanceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RefundInstance',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RefundInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Refunds an instance within 7 days.
     *
     * @remarks
     * This operation refunds an instance within 7 days. You must first purchase a subscription instance in the console and then call ListInstances to obtain the instance ID.
     * ## Rate limit
     * The rate limit for a single user is 10 calls per second. If the limit is exceeded, API calls are throttled, which may affect your services. Call the operation at a reasonable rate.
     *
     * @param request - RefundInstanceRequest
     *
     * @returns RefundInstanceResponse
     *
     * @param RefundInstanceRequest $request
     *
     * @return RefundInstanceResponse
     */
    public function refundInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->refundInstanceWithOptions($request, $runtime);
    }

    /**
     * Submits a renewal application for an issued SSL certificate.
     *
     * @remarks
     * You can call the RenewCertificateOrderForPackageRequest operation to submit a renewal application for a certificate only when the order of the certificate is in the expiring state. After the renewal is complete, a new certificate order whose status is pending application is generated. You must submit a certificate application for the new certificate order and install the new certificate after the new certificate is issued.
     * > You can call the [DescribeCertificateState](https://help.aliyun.com/document_detail/164111.html) operation to query the status of a certificate application order. If the value of the **Type** response parameter is **certificate**, the certificate is issued.
     *
     * @param request - RenewCertificateOrderForPackageRequestRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RenewCertificateOrderForPackageRequestResponse
     *
     * @param RenewCertificateOrderForPackageRequestRequest $request
     * @param RuntimeOptions                                $runtime
     *
     * @return RenewCertificateOrderForPackageRequestResponse
     */
    public function renewCertificateOrderForPackageRequestWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->csr) {
            @$query['Csr'] = $request->csr;
        }

        if (null !== $request->orderId) {
            @$query['OrderId'] = $request->orderId;
        }

        if (null !== $request->tags) {
            @$query['Tags'] = $request->tags;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RenewCertificateOrderForPackageRequest',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RenewCertificateOrderForPackageRequestResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Submits a renewal application for an issued SSL certificate.
     *
     * @remarks
     * You can call the RenewCertificateOrderForPackageRequest operation to submit a renewal application for a certificate only when the order of the certificate is in the expiring state. After the renewal is complete, a new certificate order whose status is pending application is generated. You must submit a certificate application for the new certificate order and install the new certificate after the new certificate is issued.
     * > You can call the [DescribeCertificateState](https://help.aliyun.com/document_detail/164111.html) operation to query the status of a certificate application order. If the value of the **Type** response parameter is **certificate**, the certificate is issued.
     *
     * @param request - RenewCertificateOrderForPackageRequestRequest
     *
     * @returns RenewCertificateOrderForPackageRequestResponse
     *
     * @param RenewCertificateOrderForPackageRequestRequest $request
     *
     * @return RenewCertificateOrderForPackageRequestResponse
     */
    public function renewCertificateOrderForPackageRequest($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->renewCertificateOrderForPackageRequestWithOptions($request, $runtime);
    }

    /**
     * Revokes a certificate.
     *
     * @remarks
     * This operation performs a paged query to retrieve the details of all revoked client certificates and server certificates. Paging allows you to retrieve information such as the unique identifier, serial number, and revocation date of a certificate.
     * ## QPS limit
     * The QPS limit per user for this operation is 10 calls per second. If the limit is exceeded, API calls are throttled, which may affect your business. Call the API at a reasonable rate.
     *
     * @param request - RevokeCertificateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RevokeCertificateResponse
     *
     * @param RevokeCertificateRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return RevokeCertificateResponse
     */
    public function revokeCertificateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->certificateId) {
            @$query['CertificateId'] = $request->certificateId;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RevokeCertificate',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RevokeCertificateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Revokes a certificate.
     *
     * @remarks
     * This operation performs a paged query to retrieve the details of all revoked client certificates and server certificates. Paging allows you to retrieve information such as the unique identifier, serial number, and revocation date of a certificate.
     * ## QPS limit
     * The QPS limit per user for this operation is 10 calls per second. If the limit is exceeded, API calls are throttled, which may affect your business. Call the API at a reasonable rate.
     *
     * @param request - RevokeCertificateRequest
     *
     * @returns RevokeCertificateResponse
     *
     * @param RevokeCertificateRequest $request
     *
     * @return RevokeCertificateResponse
     */
    public function revokeCertificate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->revokeCertificateWithOptions($request, $runtime);
    }

    /**
     * Revokes a client certificate from the certificate repository.
     *
     * @remarks
     * The rate limit for this API is 10 queries per second (QPS) per user. If you exceed this limit, subsequent API calls will be throttled, which can disrupt your services. We recommend that you call this API at a reasonable rate.
     *
     * @param request - RevokeWHClientCertificateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RevokeWHClientCertificateResponse
     *
     * @param RevokeWHClientCertificateRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return RevokeWHClientCertificateResponse
     */
    public function revokeWHClientCertificateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->identifier) {
            @$query['Identifier'] = $request->identifier;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RevokeWHClientCertificate',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RevokeWHClientCertificateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Revokes a client certificate from the certificate repository.
     *
     * @remarks
     * The rate limit for this API is 10 queries per second (QPS) per user. If you exceed this limit, subsequent API calls will be throttled, which can disrupt your services. We recommend that you call this API at a reasonable rate.
     *
     * @param request - RevokeWHClientCertificateRequest
     *
     * @returns RevokeWHClientCertificateResponse
     *
     * @param RevokeWHClientCertificateRequest $request
     *
     * @return RevokeWHClientCertificateResponse
     */
    public function revokeWHClientCertificate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->revokeWHClientCertificateWithOptions($request, $runtime);
    }

    /**
     * Shares a certificate. Notes: 1) The definition and configuration methods of a company entity, such as through enterprise financial management or a resource directory. 2) The constraint that the source and target accounts must belong to the same company entity. 3) How to query the company entity association of the current account by calling the ListCompanies API.
     *
     * @param request - ShareCertificateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ShareCertificateResponse
     *
     * @param ShareCertificateRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return ShareCertificateResponse
     */
    public function shareCertificateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->certificateId) {
            @$query['CertificateId'] = $request->certificateId;
        }

        if (null !== $request->targetUserId) {
            @$query['TargetUserId'] = $request->targetUserId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ShareCertificate',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ShareCertificateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Shares a certificate. Notes: 1) The definition and configuration methods of a company entity, such as through enterprise financial management or a resource directory. 2) The constraint that the source and target accounts must belong to the same company entity. 3) How to query the company entity association of the current account by calling the ListCompanies API.
     *
     * @param request - ShareCertificateRequest
     *
     * @returns ShareCertificateResponse
     *
     * @param ShareCertificateRequest $request
     *
     * @return ShareCertificateResponse
     */
    public function shareCertificate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->shareCertificateWithOptions($request, $runtime);
    }

    /**
     * This operation creates a digital signature with a PCA certificate from a certificate repository.
     *
     * @remarks
     * This operation creates a digital signature with a PCA certificate from a certificate repository.
     * ### QPS limit
     * This operation supports up to 1,000 queries per second (QPS) for a single user. If you exceed this limit, the system throttles your API calls, which can impact your business. Plan your API calls accordingly.
     *
     * @param request - SignRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SignResponse
     *
     * @param SignRequest    $request
     * @param RuntimeOptions $runtime
     *
     * @return SignResponse
     */
    public function signWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->certIdentifier) {
            @$query['CertIdentifier'] = $request->certIdentifier;
        }

        if (null !== $request->customIdentifier) {
            @$query['CustomIdentifier'] = $request->customIdentifier;
        }

        if (null !== $request->message) {
            @$query['Message'] = $request->message;
        }

        if (null !== $request->messageType) {
            @$query['MessageType'] = $request->messageType;
        }

        if (null !== $request->signingAlgorithm) {
            @$query['SigningAlgorithm'] = $request->signingAlgorithm;
        }

        if (null !== $request->warehouseId) {
            @$query['WarehouseId'] = $request->warehouseId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'Sign',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SignResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * This operation creates a digital signature with a PCA certificate from a certificate repository.
     *
     * @remarks
     * This operation creates a digital signature with a PCA certificate from a certificate repository.
     * ### QPS limit
     * This operation supports up to 1,000 queries per second (QPS) for a single user. If you exceed this limit, the system throttles your API calls, which can impact your business. Plan your API calls accordingly.
     *
     * @param request - SignRequest
     *
     * @returns SignResponse
     *
     * @param SignRequest $request
     *
     * @return SignResponse
     */
    public function sign($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->signWithOptions($request, $runtime);
    }

    /**
     * Adds tags to a resource.
     *
     * @remarks
     * This operation queries the status information of a private CA instance purchased through the SSL Certificate Service console by using the ID of the private CA instance. The status information includes the status of the CA instance, the number of certificates contained, and the number of issued certificates.
     * Before you invoke this operation, you must purchase a private CA through the [digital certificate management service console](https://yundun.console.aliyun.com/?p=cas#/pca/rootlist). For more information, see [Purchase a private CA](https://help.aliyun.com/document_detail/208553.html).
     * ## QPS limit
     * The QPS limit for a single user is 10 invocations per second. If the limit is exceeded, API invocations are throttled, which may affect your business. Invoke the API at a reasonable rate.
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
        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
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
            'action' => 'TagResources',
            'version' => '2020-04-07',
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
     * Adds tags to a resource.
     *
     * @remarks
     * This operation queries the status information of a private CA instance purchased through the SSL Certificate Service console by using the ID of the private CA instance. The status information includes the status of the CA instance, the number of certificates contained, and the number of issued certificates.
     * Before you invoke this operation, you must purchase a private CA through the [digital certificate management service console](https://yundun.console.aliyun.com/?p=cas#/pca/rootlist). For more information, see [Purchase a private CA](https://help.aliyun.com/document_detail/208553.html).
     * ## QPS limit
     * The QPS limit for a single user is 10 invocations per second. If the limit is exceeded, API invocations are throttled, which may affect your business. Invoke the API at a reasonable rate.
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
     * Removes tags.
     *
     * @remarks
     * This operation queries the status information of a private CA instance that you purchased in the SSL Certificate Service console by using the instance ID. The status information includes the status of the CA instance, the total number of digital certificates, and the number of issued digital certificates.
     * Before you invoke this operation, you must purchase a private CA in the [Certificate Management Service console](https://yundun.console.aliyun.com/?p=cas#/pca/rootlist). For more information, see [Purchase a private CA](https://help.aliyun.com/document_detail/208553.html).
     * ## QPS limit
     * The QPS limit for a single user is 10 invocations per second. If the limit is exceeded, API invocations are throttled, which may affect your business. Invoke the operation at a reasonable rate.
     *
     * @param request - UntagResourcesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UntagResourcesResponse
     *
     * @param UntagResourcesRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return UntagResourcesResponse
     */
    public function untagResourcesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->all) {
            @$query['All'] = $request->all;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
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
            'action' => 'UntagResources',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UntagResourcesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Removes tags.
     *
     * @remarks
     * This operation queries the status information of a private CA instance that you purchased in the SSL Certificate Service console by using the instance ID. The status information includes the status of the CA instance, the total number of digital certificates, and the number of issued digital certificates.
     * Before you invoke this operation, you must purchase a private CA in the [Certificate Management Service console](https://yundun.console.aliyun.com/?p=cas#/pca/rootlist). For more information, see [Purchase a private CA](https://help.aliyun.com/document_detail/208553.html).
     * ## QPS limit
     * The QPS limit for a single user is 10 invocations per second. If the limit is exceeded, API invocations are throttled, which may affect your business. Invoke the operation at a reasonable rate.
     *
     * @param request - UntagResourcesRequest
     *
     * @returns UntagResourcesResponse
     *
     * @param UntagResourcesRequest $request
     *
     * @return UntagResourcesResponse
     */
    public function untagResources($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->untagResourcesWithOptions($request, $runtime);
    }

    /**
     * Updates the company information.
     *
     * @param request - UpdateCompanyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateCompanyResponse
     *
     * @param UpdateCompanyRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return UpdateCompanyResponse
     */
    public function updateCompanyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->city) {
            @$query['City'] = $request->city;
        }

        if (null !== $request->companyAddress) {
            @$query['CompanyAddress'] = $request->companyAddress;
        }

        if (null !== $request->companyCode) {
            @$query['CompanyCode'] = $request->companyCode;
        }

        if (null !== $request->companyEmail) {
            @$query['CompanyEmail'] = $request->companyEmail;
        }

        if (null !== $request->companyId) {
            @$query['CompanyId'] = $request->companyId;
        }

        if (null !== $request->companyName) {
            @$query['CompanyName'] = $request->companyName;
        }

        if (null !== $request->companyPhone) {
            @$query['CompanyPhone'] = $request->companyPhone;
        }

        if (null !== $request->companyType) {
            @$query['CompanyType'] = $request->companyType;
        }

        if (null !== $request->countryCode) {
            @$query['CountryCode'] = $request->countryCode;
        }

        if (null !== $request->department) {
            @$query['Department'] = $request->department;
        }

        if (null !== $request->lang) {
            @$query['Lang'] = $request->lang;
        }

        if (null !== $request->postCode) {
            @$query['PostCode'] = $request->postCode;
        }

        if (null !== $request->province) {
            @$query['Province'] = $request->province;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateCompany',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateCompanyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the company information.
     *
     * @param request - UpdateCompanyRequest
     *
     * @returns UpdateCompanyResponse
     *
     * @param UpdateCompanyRequest $request
     *
     * @return UpdateCompanyResponse
     */
    public function updateCompany($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateCompanyWithOptions($request, $runtime);
    }

    /**
     * Updates a contact.
     *
     * @param request - UpdateContactRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateContactResponse
     *
     * @param UpdateContactRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return UpdateContactResponse
     */
    public function updateContactWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->contactId) {
            @$query['ContactId'] = $request->contactId;
        }

        if (null !== $request->email) {
            @$query['Email'] = $request->email;
        }

        if (null !== $request->idcard) {
            @$query['Idcard'] = $request->idcard;
        }

        if (null !== $request->mobile) {
            @$query['Mobile'] = $request->mobile;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->webhooks) {
            @$query['Webhooks'] = $request->webhooks;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateContact',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateContactResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a contact.
     *
     * @param request - UpdateContactRequest
     *
     * @returns UpdateContactResponse
     *
     * @param UpdateContactRequest $request
     *
     * @return UpdateContactResponse
     */
    public function updateContact($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateContactWithOptions($request, $runtime);
    }

    /**
     * Uploads the private key corresponding to a CSR if you did not provide the CSR private key when uploading the local CSR.
     *
     * @param request - UpdateCsrRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateCsrResponse
     *
     * @param UpdateCsrRequest $request
     * @param RuntimeOptions   $runtime
     *
     * @return UpdateCsrResponse
     */
    public function updateCsrWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->csrId) {
            @$query['CsrId'] = $request->csrId;
        }

        if (null !== $request->key) {
            @$query['Key'] = $request->key;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateCsr',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateCsrResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Uploads the private key corresponding to a CSR if you did not provide the CSR private key when uploading the local CSR.
     *
     * @param request - UpdateCsrRequest
     *
     * @returns UpdateCsrResponse
     *
     * @param UpdateCsrRequest $request
     *
     * @return UpdateCsrResponse
     */
    public function updateCsr($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateCsrWithOptions($request, $runtime);
    }

    /**
     * Updates the configuration of a certificate deployment task, such as the certificates or target resources.
     *
     * @param request - UpdateDeploymentJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateDeploymentJobResponse
     *
     * @param UpdateDeploymentJobRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return UpdateDeploymentJobResponse
     */
    public function updateDeploymentJobWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->certIds) {
            @$query['CertIds'] = $request->certIds;
        }

        if (null !== $request->contactIds) {
            @$query['ContactIds'] = $request->contactIds;
        }

        if (null !== $request->jobId) {
            @$query['JobId'] = $request->jobId;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->resourceIds) {
            @$query['ResourceIds'] = $request->resourceIds;
        }

        if (null !== $request->scheduleTime) {
            @$query['ScheduleTime'] = $request->scheduleTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateDeploymentJob',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateDeploymentJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the configuration of a certificate deployment task, such as the certificates or target resources.
     *
     * @param request - UpdateDeploymentJobRequest
     *
     * @returns UpdateDeploymentJobResponse
     *
     * @param UpdateDeploymentJobRequest $request
     *
     * @return UpdateDeploymentJobResponse
     */
    public function updateDeploymentJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateDeploymentJobWithOptions($request, $runtime);
    }

    /**
     * Updates the status of a certificate deployment task, such as changing from editing to pending execution.
     *
     * @param request - UpdateDeploymentJobStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateDeploymentJobStatusResponse
     *
     * @param UpdateDeploymentJobStatusRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return UpdateDeploymentJobStatusResponse
     */
    public function updateDeploymentJobStatusWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->jobId) {
            @$query['JobId'] = $request->jobId;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateDeploymentJobStatus',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateDeploymentJobStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the status of a certificate deployment task, such as changing from editing to pending execution.
     *
     * @param request - UpdateDeploymentJobStatusRequest
     *
     * @returns UpdateDeploymentJobStatusResponse
     *
     * @param UpdateDeploymentJobStatusRequest $request
     *
     * @return UpdateDeploymentJobStatusResponse
     */
    public function updateDeploymentJobStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateDeploymentJobStatusWithOptions($request, $runtime);
    }

    /**
     * Updates an instance.
     *
     * @remarks
     * This operation queries the status information of a private certificate authority (CA) instance that you purchased from the SSL Certificate Service console by using the ID of the private CA instance. The status information includes the status of the CA instance, the number of certificates included, and the number of issued certificates.
     * Before you invoke this operation, you must purchase a private CA from the [Digital Certificate Management Service console](https://yundun.console.aliyun.com/?p=cas#/pca/rootlist). For more information, see [Purchase a private CA](https://help.aliyun.com/document_detail/208553.html).
     * ## QPS limit
     * The QPS limit for a single user is 10 queries per second. If the limit is exceeded, API calls are throttled, which may affect your services. Invoke this operation as needed.
     *
     * @param request - UpdateInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateInstanceResponse
     *
     * @param UpdateInstanceRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return UpdateInstanceResponse
     */
    public function updateInstanceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->autoReissue) {
            @$query['AutoReissue'] = $request->autoReissue;
        }

        if (null !== $request->autoRenewalStatus) {
            @$query['AutoRenewalStatus'] = $request->autoRenewalStatus;
        }

        if (null !== $request->certificateName) {
            @$query['CertificateName'] = $request->certificateName;
        }

        if (null !== $request->city) {
            @$query['City'] = $request->city;
        }

        if (null !== $request->companyId) {
            @$query['CompanyId'] = $request->companyId;
        }

        if (null !== $request->contactIdList) {
            @$query['ContactIdList'] = $request->contactIdList;
        }

        if (null !== $request->countryCode) {
            @$query['CountryCode'] = $request->countryCode;
        }

        if (null !== $request->csr) {
            @$query['Csr'] = $request->csr;
        }

        if (null !== $request->domain) {
            @$query['Domain'] = $request->domain;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->generateCsrMethod) {
            @$query['GenerateCsrMethod'] = $request->generateCsrMethod;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->keyAlgorithm) {
            @$query['KeyAlgorithm'] = $request->keyAlgorithm;
        }

        if (null !== $request->province) {
            @$query['Province'] = $request->province;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->tags) {
            @$query['Tags'] = $request->tags;
        }

        if (null !== $request->validationMethod) {
            @$query['ValidationMethod'] = $request->validationMethod;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateInstance',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates an instance.
     *
     * @remarks
     * This operation queries the status information of a private certificate authority (CA) instance that you purchased from the SSL Certificate Service console by using the ID of the private CA instance. The status information includes the status of the CA instance, the number of certificates included, and the number of issued certificates.
     * Before you invoke this operation, you must purchase a private CA from the [Digital Certificate Management Service console](https://yundun.console.aliyun.com/?p=cas#/pca/rootlist). For more information, see [Purchase a private CA](https://help.aliyun.com/document_detail/208553.html).
     * ## QPS limit
     * The QPS limit for a single user is 10 queries per second. If the limit is exceeded, API calls are throttled, which may affect your services. Invoke this operation as needed.
     *
     * @param request - UpdateInstanceRequest
     *
     * @returns UpdateInstanceResponse
     *
     * @param UpdateInstanceRequest $request
     *
     * @return UpdateInstanceResponse
     */
    public function updateInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateInstanceWithOptions($request, $runtime);
    }

    /**
     * Updates the configuration of an uploaded certificate instance.
     *
     * @remarks
     * Queries the status information of a private CA instance by using the instance ID. The status information includes the status of the CA instance, the number of certificates it contains, and the number of issued certificates.
     * Before you call this operation, you must purchase a private CA from the [digital certificate management service console](https://yundun.console.aliyun.com/?p=cas#/pca/rootlist). For more information, see [Purchase a private CA](https://help.aliyun.com/document_detail/208553.html).
     * ## QPS limit
     * The QPS limit for a single user is 10 calls per second. If the limit is exceeded, API calls are throttled, which may affect your services. Call the API at a reasonable rate.
     *
     * @param request - UpdateUploadInstanceTrusteeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateUploadInstanceTrusteeResponse
     *
     * @param UpdateUploadInstanceTrusteeRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return UpdateUploadInstanceTrusteeResponse
     */
    public function updateUploadInstanceTrusteeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->certificateId) {
            @$query['CertificateId'] = $request->certificateId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->trusteeFlag) {
            @$query['TrusteeFlag'] = $request->trusteeFlag;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateUploadInstanceTrustee',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateUploadInstanceTrusteeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the configuration of an uploaded certificate instance.
     *
     * @remarks
     * Queries the status information of a private CA instance by using the instance ID. The status information includes the status of the CA instance, the number of certificates it contains, and the number of issued certificates.
     * Before you call this operation, you must purchase a private CA from the [digital certificate management service console](https://yundun.console.aliyun.com/?p=cas#/pca/rootlist). For more information, see [Purchase a private CA](https://help.aliyun.com/document_detail/208553.html).
     * ## QPS limit
     * The QPS limit for a single user is 10 calls per second. If the limit is exceeded, API calls are throttled, which may affect your services. Call the API at a reasonable rate.
     *
     * @param request - UpdateUploadInstanceTrusteeRequest
     *
     * @returns UpdateUploadInstanceTrusteeResponse
     *
     * @param UpdateUploadInstanceTrusteeRequest $request
     *
     * @return UpdateUploadInstanceTrusteeResponse
     */
    public function updateUploadInstanceTrustee($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateUploadInstanceTrusteeWithOptions($request, $runtime);
    }

    /**
     * Updates the status of a worker task in a deployment task.
     *
     * @param request - UpdateWorkerResourceStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateWorkerResourceStatusResponse
     *
     * @param UpdateWorkerResourceStatusRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return UpdateWorkerResourceStatusResponse
     */
    public function updateWorkerResourceStatusWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->jobId) {
            @$query['JobId'] = $request->jobId;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        if (null !== $request->workerId) {
            @$query['WorkerId'] = $request->workerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateWorkerResourceStatus',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateWorkerResourceStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the status of a worker task in a deployment task.
     *
     * @param request - UpdateWorkerResourceStatusRequest
     *
     * @returns UpdateWorkerResourceStatusResponse
     *
     * @param UpdateWorkerResourceStatusRequest $request
     *
     * @return UpdateWorkerResourceStatusResponse
     */
    public function updateWorkerResourceStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateWorkerResourceStatusWithOptions($request, $runtime);
    }

    /**
     * Uploads an existing certificate signing request (CSR) to Certificate Management Service. After the upload, you can use the CSR to apply for certificates.
     *
     * @param request - UploadCsrRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UploadCsrResponse
     *
     * @param UploadCsrRequest $request
     * @param RuntimeOptions   $runtime
     *
     * @return UploadCsrResponse
     */
    public function uploadCsrWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->csr) {
            @$query['Csr'] = $request->csr;
        }

        if (null !== $request->key) {
            @$query['Key'] = $request->key;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UploadCsr',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UploadCsrResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Uploads an existing certificate signing request (CSR) to Certificate Management Service. After the upload, you can use the CSR to apply for certificates.
     *
     * @param request - UploadCsrRequest
     *
     * @returns UploadCsrResponse
     *
     * @param UploadCsrRequest $request
     *
     * @return UploadCsrResponse
     */
    public function uploadCsr($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->uploadCsrWithOptions($request, $runtime);
    }

    /**
     * Uploads a PCA certificate to a certificate repository.
     *
     * @remarks
     * Uploads a PCA certificate to a certificate repository.
     * ## QPS limit
     * The single-user QPS limit for this API is 10 calls per second. If this limit is exceeded, the API call is throttled, which may affect your business. Call this operation as needed.
     *
     * @param request - UploadPCACertRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UploadPCACertResponse
     *
     * @param UploadPCACertRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return UploadPCACertResponse
     */
    public function uploadPCACertWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cert) {
            @$query['Cert'] = $request->cert;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->privateKey) {
            @$query['PrivateKey'] = $request->privateKey;
        }

        if (null !== $request->warehouseId) {
            @$query['WarehouseId'] = $request->warehouseId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UploadPCACert',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UploadPCACertResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Uploads a PCA certificate to a certificate repository.
     *
     * @remarks
     * Uploads a PCA certificate to a certificate repository.
     * ## QPS limit
     * The single-user QPS limit for this API is 10 calls per second. If this limit is exceeded, the API call is throttled, which may affect your business. Call this operation as needed.
     *
     * @param request - UploadPCACertRequest
     *
     * @returns UploadPCACertResponse
     *
     * @param UploadPCACertRequest $request
     *
     * @return UploadPCACertResponse
     */
    public function uploadPCACert($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->uploadPCACertWithOptions($request, $runtime);
    }

    /**
     * Uploads a certificate, including standard ShangMi (SM) or non-ShangMi (SM) certificates.
     *
     * @remarks
     * The queries per second (QPS) limit per user is 100. If this limit is exceeded, API calls are throttled, which may affect your business. Call this API operation at a reasonable frequency.
     *
     * @param request - UploadUserCertificateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UploadUserCertificateResponse
     *
     * @param UploadUserCertificateRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return UploadUserCertificateResponse
     */
    public function uploadUserCertificateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cert) {
            @$query['Cert'] = $request->cert;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->encryptCert) {
            @$query['EncryptCert'] = $request->encryptCert;
        }

        if (null !== $request->encryptPrivateKey) {
            @$query['EncryptPrivateKey'] = $request->encryptPrivateKey;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->key) {
            @$query['Key'] = $request->key;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->signCert) {
            @$query['SignCert'] = $request->signCert;
        }

        if (null !== $request->signPrivateKey) {
            @$query['SignPrivateKey'] = $request->signPrivateKey;
        }

        if (null !== $request->tags) {
            @$query['Tags'] = $request->tags;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UploadUserCertificate',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UploadUserCertificateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Uploads a certificate, including standard ShangMi (SM) or non-ShangMi (SM) certificates.
     *
     * @remarks
     * The queries per second (QPS) limit per user is 100. If this limit is exceeded, API calls are throttled, which may affect your business. Call this API operation at a reasonable frequency.
     *
     * @param request - UploadUserCertificateRequest
     *
     * @returns UploadUserCertificateResponse
     *
     * @param UploadUserCertificateRequest $request
     *
     * @return UploadUserCertificateResponse
     */
    public function uploadUserCertificate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->uploadUserCertificateWithOptions($request, $runtime);
    }

    /**
     * Verifies a data signature by using a private certificate in a certificate application repository.
     *
     * @remarks
     * This API verifies the signatures of PCA certificates and SSL certificates in the certificate repository.
     * ### QPS limits
     * The queries per second (QPS) limit for this API is 1,000 for a single user. For your specific QPS limit, refer to the certificate repository. If you exceed this limit, API calls are throttled, which may affect your business. Plan your API calls accordingly.
     *
     * @param request - VerifyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns VerifyResponse
     *
     * @param VerifyRequest  $request
     * @param RuntimeOptions $runtime
     *
     * @return VerifyResponse
     */
    public function verifyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->certIdentifier) {
            @$query['CertIdentifier'] = $request->certIdentifier;
        }

        if (null !== $request->customIdentifier) {
            @$query['CustomIdentifier'] = $request->customIdentifier;
        }

        if (null !== $request->message) {
            @$query['Message'] = $request->message;
        }

        if (null !== $request->messageType) {
            @$query['MessageType'] = $request->messageType;
        }

        if (null !== $request->signatureValue) {
            @$query['SignatureValue'] = $request->signatureValue;
        }

        if (null !== $request->signingAlgorithm) {
            @$query['SigningAlgorithm'] = $request->signingAlgorithm;
        }

        if (null !== $request->warehouseId) {
            @$query['WarehouseId'] = $request->warehouseId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'Verify',
            'version' => '2020-04-07',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return VerifyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Verifies a data signature by using a private certificate in a certificate application repository.
     *
     * @remarks
     * This API verifies the signatures of PCA certificates and SSL certificates in the certificate repository.
     * ### QPS limits
     * The queries per second (QPS) limit for this API is 1,000 for a single user. For your specific QPS limit, refer to the certificate repository. If you exceed this limit, API calls are throttled, which may affect your business. Plan your API calls accordingly.
     *
     * @param request - VerifyRequest
     *
     * @returns VerifyResponse
     *
     * @param VerifyRequest $request
     *
     * @return VerifyResponse
     */
    public function verify($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->verifyWithOptions($request, $runtime);
    }
}
