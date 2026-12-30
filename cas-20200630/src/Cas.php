<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cas\V20200630;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\Cas\V20200630\Models\AssignCertificateCountRequest;
use AlibabaCloud\SDK\Cas\V20200630\Models\AssignCertificateCountResponse;
use AlibabaCloud\SDK\Cas\V20200630\Models\CreateClientCertificateRequest;
use AlibabaCloud\SDK\Cas\V20200630\Models\CreateClientCertificateResponse;
use AlibabaCloud\SDK\Cas\V20200630\Models\CreateClientCertificateWithCsrRequest;
use AlibabaCloud\SDK\Cas\V20200630\Models\CreateClientCertificateWithCsrResponse;
use AlibabaCloud\SDK\Cas\V20200630\Models\CreateCustomCertificateRequest;
use AlibabaCloud\SDK\Cas\V20200630\Models\CreateCustomCertificateResponse;
use AlibabaCloud\SDK\Cas\V20200630\Models\CreateExternalCACertificateRequest;
use AlibabaCloud\SDK\Cas\V20200630\Models\CreateExternalCACertificateResponse;
use AlibabaCloud\SDK\Cas\V20200630\Models\CreateExternalCACertificateShrinkRequest;
use AlibabaCloud\SDK\Cas\V20200630\Models\CreateRevokeClientCertificateRequest;
use AlibabaCloud\SDK\Cas\V20200630\Models\CreateRevokeClientCertificateResponse;
use AlibabaCloud\SDK\Cas\V20200630\Models\CreateRootCACertificateRequest;
use AlibabaCloud\SDK\Cas\V20200630\Models\CreateRootCACertificateResponse;
use AlibabaCloud\SDK\Cas\V20200630\Models\CreateServerCertificateRequest;
use AlibabaCloud\SDK\Cas\V20200630\Models\CreateServerCertificateResponse;
use AlibabaCloud\SDK\Cas\V20200630\Models\CreateServerCertificateWithCsrRequest;
use AlibabaCloud\SDK\Cas\V20200630\Models\CreateServerCertificateWithCsrResponse;
use AlibabaCloud\SDK\Cas\V20200630\Models\CreateSubCACertificateRequest;
use AlibabaCloud\SDK\Cas\V20200630\Models\CreateSubCACertificateResponse;
use AlibabaCloud\SDK\Cas\V20200630\Models\DeleteClientCertificateRequest;
use AlibabaCloud\SDK\Cas\V20200630\Models\DeleteClientCertificateResponse;
use AlibabaCloud\SDK\Cas\V20200630\Models\DescribeCACertificateCountResponse;
use AlibabaCloud\SDK\Cas\V20200630\Models\DescribeCACertificateListRequest;
use AlibabaCloud\SDK\Cas\V20200630\Models\DescribeCACertificateListResponse;
use AlibabaCloud\SDK\Cas\V20200630\Models\DescribeCACertificateRequest;
use AlibabaCloud\SDK\Cas\V20200630\Models\DescribeCACertificateResponse;
use AlibabaCloud\SDK\Cas\V20200630\Models\DescribeCertificatePrivateKeyRequest;
use AlibabaCloud\SDK\Cas\V20200630\Models\DescribeCertificatePrivateKeyResponse;
use AlibabaCloud\SDK\Cas\V20200630\Models\DescribeClientCertificateForSerialNumberRequest;
use AlibabaCloud\SDK\Cas\V20200630\Models\DescribeClientCertificateForSerialNumberResponse;
use AlibabaCloud\SDK\Cas\V20200630\Models\DescribeClientCertificateRequest;
use AlibabaCloud\SDK\Cas\V20200630\Models\DescribeClientCertificateResponse;
use AlibabaCloud\SDK\Cas\V20200630\Models\DescribeClientCertificateStatusForSerialNumberRequest;
use AlibabaCloud\SDK\Cas\V20200630\Models\DescribeClientCertificateStatusForSerialNumberResponse;
use AlibabaCloud\SDK\Cas\V20200630\Models\DescribeClientCertificateStatusRequest;
use AlibabaCloud\SDK\Cas\V20200630\Models\DescribeClientCertificateStatusResponse;
use AlibabaCloud\SDK\Cas\V20200630\Models\DescribePcaAndExternalCACertificateListRequest;
use AlibabaCloud\SDK\Cas\V20200630\Models\DescribePcaAndExternalCACertificateListResponse;
use AlibabaCloud\SDK\Cas\V20200630\Models\GetCaInstanceCrlAddressRequest;
use AlibabaCloud\SDK\Cas\V20200630\Models\GetCaInstanceCrlAddressResponse;
use AlibabaCloud\SDK\Cas\V20200630\Models\GetCAInstanceStatusRequest;
use AlibabaCloud\SDK\Cas\V20200630\Models\GetCAInstanceStatusResponse;
use AlibabaCloud\SDK\Cas\V20200630\Models\ListAllEndEntityInstanceRequest;
use AlibabaCloud\SDK\Cas\V20200630\Models\ListAllEndEntityInstanceResponse;
use AlibabaCloud\SDK\Cas\V20200630\Models\ListCACertificateLogRequest;
use AlibabaCloud\SDK\Cas\V20200630\Models\ListCACertificateLogResponse;
use AlibabaCloud\SDK\Cas\V20200630\Models\ListCertRequest;
use AlibabaCloud\SDK\Cas\V20200630\Models\ListCertResponse;
use AlibabaCloud\SDK\Cas\V20200630\Models\ListClientCertificateRequest;
use AlibabaCloud\SDK\Cas\V20200630\Models\ListClientCertificateResponse;
use AlibabaCloud\SDK\Cas\V20200630\Models\ListPcaCaCertificateRequest;
use AlibabaCloud\SDK\Cas\V20200630\Models\ListPcaCaCertificateResponse;
use AlibabaCloud\SDK\Cas\V20200630\Models\ListRevokeCertificateRequest;
use AlibabaCloud\SDK\Cas\V20200630\Models\ListRevokeCertificateResponse;
use AlibabaCloud\SDK\Cas\V20200630\Models\ListTagResourcesRequest;
use AlibabaCloud\SDK\Cas\V20200630\Models\ListTagResourcesResponse;
use AlibabaCloud\SDK\Cas\V20200630\Models\MoveResourceGroupRequest;
use AlibabaCloud\SDK\Cas\V20200630\Models\MoveResourceGroupResponse;
use AlibabaCloud\SDK\Cas\V20200630\Models\TagResourcesRequest;
use AlibabaCloud\SDK\Cas\V20200630\Models\TagResourcesResponse;
use AlibabaCloud\SDK\Cas\V20200630\Models\UntagResourcesRequest;
use AlibabaCloud\SDK\Cas\V20200630\Models\UntagResourcesResponse;
use AlibabaCloud\SDK\Cas\V20200630\Models\UpdateCACertificateStatusRequest;
use AlibabaCloud\SDK\Cas\V20200630\Models\UpdateCACertificateStatusResponse;
use AlibabaCloud\SDK\Cas\V20200630\Models\UpdatePcaCertificateRequest;
use AlibabaCloud\SDK\Cas\V20200630\Models\UpdatePcaCertificateResponse;
use AlibabaCloud\SDK\Cas\V20200630\Models\UploadPcaCertToCasRequest;
use AlibabaCloud\SDK\Cas\V20200630\Models\UploadPcaCertToCasResponse;
use Composer\InstalledVersions;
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
        $_endpointSource = isset($this->_endpoint) ? $this->_endpoint : null;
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
        if (isset($this->_attributeMap)) {
            if (null === $this->_attributeMap->key) {
                $this->_attributeMap->key = [];
            }
            $this->_attributeMap->key['productVersion'] = 'u';
            if (class_exists('\Composer\InstalledVersions')) {
                try {
                    if (InstalledVersions::isInstalled('alibabacloud/cas-20200630')) {
                        $this->_attributeMap->key['productVersion'] = InstalledVersions::getPrettyVersion('alibabacloud/cas-20200630') ?: 'u';
                    }
                } catch (\Exception $e) {
                }
            }
            if (!isset($this->_endpoint) || !$this->_endpoint) {
                $this->_attributeMap->key['endpointSource'] = 'u';
            } elseif ($this->_endpoint !== $_endpointSource) {
                $this->_attributeMap->key['endpointSource'] = 'l';
            } else {
                $this->_attributeMap->key['endpointSource'] = 'p';
            }
        }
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
     * Allocates the number of certificates to use.
     *
     * @remarks
     * This operation queries the number of CA certificates (including root CA certificates and subordinate CA certificates) that you have created.
     * ## QPS limit
     * The QPS limit for a single user is 10 calls per second. If the limit is exceeded, API calls are throttled, which may affect your services. Make API calls at a reasonable rate.
     *
     * @param request - AssignCertificateCountRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AssignCertificateCountResponse
     *
     * @param AssignCertificateCountRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return AssignCertificateCountResponse
     */
    public function assignCertificateCountWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->caIdentifier) {
            @$query['CaIdentifier'] = $request->caIdentifier;
        }

        if (null !== $request->certTotalCount) {
            @$query['CertTotalCount'] = $request->certTotalCount;
        }

        if (null !== $request->id) {
            @$query['Id'] = $request->id;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AssignCertificateCount',
            'version' => '2020-06-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AssignCertificateCountResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Allocates the number of certificates to use.
     *
     * @remarks
     * This operation queries the number of CA certificates (including root CA certificates and subordinate CA certificates) that you have created.
     * ## QPS limit
     * The QPS limit for a single user is 10 calls per second. If the limit is exceeded, API calls are throttled, which may affect your services. Make API calls at a reasonable rate.
     *
     * @param request - AssignCertificateCountRequest
     *
     * @returns AssignCertificateCountResponse
     *
     * @param AssignCertificateCountRequest $request
     *
     * @return AssignCertificateCountResponse
     */
    public function assignCertificateCount($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->assignCertificateCountWithOptions($request, $runtime);
    }

    /**
     * Issues a single client certificate based on a system-generated certificate signing request (CSR).
     *
     * @remarks
     * Before you call this operation, you must call [CreateRootCACertificate](https://help.aliyun.com/document_detail/465962.html) to create a root CA certificate and call [CreateSubCACertificate](https://help.aliyun.com/document_detail/465959.html) to create a subordinate CA certificate. Only subordinate CA certificates can issue client certificates.
     * ## QPS limits
     * The QPS limit for a single user is 10 queries per second. If the limit is exceeded, API calls are throttled, which may affect your services. Call this operation at a reasonable frequency.
     *
     * @param request - CreateClientCertificateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateClientCertificateResponse
     *
     * @param CreateClientCertificateRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return CreateClientCertificateResponse
     */
    public function createClientCertificateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->afterTime) {
            @$query['AfterTime'] = $request->afterTime;
        }

        if (null !== $request->algorithm) {
            @$query['Algorithm'] = $request->algorithm;
        }

        if (null !== $request->aliasName) {
            @$query['AliasName'] = $request->aliasName;
        }

        if (null !== $request->asynchronousFlag) {
            @$query['AsynchronousFlag'] = $request->asynchronousFlag;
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

        if (null !== $request->customIdentifier) {
            @$query['CustomIdentifier'] = $request->customIdentifier;
        }

        if (null !== $request->days) {
            @$query['Days'] = $request->days;
        }

        if (null !== $request->enableCrl) {
            @$query['EnableCrl'] = $request->enableCrl;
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

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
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

        if (null !== $request->tags) {
            @$query['Tags'] = $request->tags;
        }

        if (null !== $request->years) {
            @$query['Years'] = $request->years;
        }

        $body = [];
        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateClientCertificate',
            'version' => '2020-06-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateClientCertificateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Issues a single client certificate based on a system-generated certificate signing request (CSR).
     *
     * @remarks
     * Before you call this operation, you must call [CreateRootCACertificate](https://help.aliyun.com/document_detail/465962.html) to create a root CA certificate and call [CreateSubCACertificate](https://help.aliyun.com/document_detail/465959.html) to create a subordinate CA certificate. Only subordinate CA certificates can issue client certificates.
     * ## QPS limits
     * The QPS limit for a single user is 10 queries per second. If the limit is exceeded, API calls are throttled, which may affect your services. Call this operation at a reasonable frequency.
     *
     * @param request - CreateClientCertificateRequest
     *
     * @returns CreateClientCertificateResponse
     *
     * @param CreateClientCertificateRequest $request
     *
     * @return CreateClientCertificateResponse
     */
    public function createClientCertificate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createClientCertificateWithOptions($request, $runtime);
    }

    /**
     * Issues a single client certificate based on a custom certificate signing request (CSR).
     *
     * @remarks
     * Before you call this operation, you must have called [CreateRootCACertificate](https://help.aliyun.com/document_detail/465962.html) to create a root CA certificate and called [CreateSubCACertificate](https://help.aliyun.com/document_detail/465959.html) to create a sub-CA certificate. Only sub-CA certificates can issue client certificates.
     * ## QPS limit
     * The single-user QPS limit for this operation is 10 calls per second. If the number of calls per second exceeds the limit, throttling is triggered. This may affect your business. Call this operation as appropriate.
     *
     * @param request - CreateClientCertificateWithCsrRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateClientCertificateWithCsrResponse
     *
     * @param CreateClientCertificateWithCsrRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return CreateClientCertificateWithCsrResponse
     */
    public function createClientCertificateWithCsrWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->afterTime) {
            @$query['AfterTime'] = $request->afterTime;
        }

        if (null !== $request->algorithm) {
            @$query['Algorithm'] = $request->algorithm;
        }

        if (null !== $request->asynchronousFlag) {
            @$query['AsynchronousFlag'] = $request->asynchronousFlag;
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

        if (null !== $request->customIdentifier) {
            @$query['CustomIdentifier'] = $request->customIdentifier;
        }

        if (null !== $request->days) {
            @$query['Days'] = $request->days;
        }

        if (null !== $request->enableCrl) {
            @$query['EnableCrl'] = $request->enableCrl;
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

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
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

        if (null !== $request->tags) {
            @$query['Tags'] = $request->tags;
        }

        if (null !== $request->years) {
            @$query['Years'] = $request->years;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateClientCertificateWithCsr',
            'version' => '2020-06-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateClientCertificateWithCsrResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Issues a single client certificate based on a custom certificate signing request (CSR).
     *
     * @remarks
     * Before you call this operation, you must have called [CreateRootCACertificate](https://help.aliyun.com/document_detail/465962.html) to create a root CA certificate and called [CreateSubCACertificate](https://help.aliyun.com/document_detail/465959.html) to create a sub-CA certificate. Only sub-CA certificates can issue client certificates.
     * ## QPS limit
     * The single-user QPS limit for this operation is 10 calls per second. If the number of calls per second exceeds the limit, throttling is triggered. This may affect your business. Call this operation as appropriate.
     *
     * @param request - CreateClientCertificateWithCsrRequest
     *
     * @returns CreateClientCertificateWithCsrResponse
     *
     * @param CreateClientCertificateWithCsrRequest $request
     *
     * @return CreateClientCertificateWithCsrResponse
     */
    public function createClientCertificateWithCsr($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createClientCertificateWithCsrWithOptions($request, $runtime);
    }

    /**
     * Issues a digital certificate with the specified subject name, subject alternative names, key usages, and extended key usages.
     * Before you call this API operation, if the SUB_ROOT CA specified by ParentIdentifier is newly created, you must first call AssignCertificateCount (set the CaIdentifier parameter to the value of ParentIdentifier) to allocate a certificate quota (CertTotalCount) for the CA. Otherwise, the QuotaExceeded error is returned.
     *
     * @remarks
     * Before you call this API operation, if the SUB_ROOT CA specified by ParentIdentifier is newly created, you must first call AssignCertificateCount (set the CaIdentifier parameter to the value of ParentIdentifier) to allocate a certificate quota (CertTotalCount) for the CA. Otherwise, the QuotaExceeded error is returned.
     * By default, the certificate subject name is obtained from the CSR to issue the certificate. If a certificate subject name is specified, the certificate subject name in the CSR becomes invalid, and the specified certificate subject name is used to issue the certificate.
     * You must specify key usages or extension key usages based on common scenarios. The following examples show common scenarios:
     * - Server authentication certificate.
     * Key usages: digitalSignature and keyEncipherment.
     * Extended key usage: serverAuth.
     * - Client authentication certificate.
     * Key usages: digitalSignature and keyEncipherment.
     * Extended key usage: clientAuth.
     * - mTLS mutual authentication certificate.
     * Key usages: digitalSignature and keyEncipherment.
     * Extended key usages: serverAuth and clientAuth.
     * - Email signing certificate.
     * Key usages: digitalSignature and contentCommitment.
     * Extended key usage: emailProtection.
     * Note: Compliance CAs are managed by third-party authorities and do not support this API operation.
     *
     * @param request - CreateCustomCertificateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateCustomCertificateResponse
     *
     * @param CreateCustomCertificateRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return CreateCustomCertificateResponse
     */
    public function createCustomCertificateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->apiPassthrough) {
            @$query['ApiPassthrough'] = $request->apiPassthrough;
        }

        if (null !== $request->csr) {
            @$query['Csr'] = $request->csr;
        }

        if (null !== $request->enableCrl) {
            @$query['EnableCrl'] = $request->enableCrl;
        }

        if (null !== $request->immediately) {
            @$query['Immediately'] = $request->immediately;
        }

        if (null !== $request->parentIdentifier) {
            @$query['ParentIdentifier'] = $request->parentIdentifier;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->tags) {
            @$query['Tags'] = $request->tags;
        }

        if (null !== $request->validity) {
            @$query['Validity'] = $request->validity;
        }

        if (null !== $request->customIdentifier) {
            @$query['customIdentifier'] = $request->customIdentifier;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateCustomCertificate',
            'version' => '2020-06-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateCustomCertificateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Issues a digital certificate with the specified subject name, subject alternative names, key usages, and extended key usages.
     * Before you call this API operation, if the SUB_ROOT CA specified by ParentIdentifier is newly created, you must first call AssignCertificateCount (set the CaIdentifier parameter to the value of ParentIdentifier) to allocate a certificate quota (CertTotalCount) for the CA. Otherwise, the QuotaExceeded error is returned.
     *
     * @remarks
     * Before you call this API operation, if the SUB_ROOT CA specified by ParentIdentifier is newly created, you must first call AssignCertificateCount (set the CaIdentifier parameter to the value of ParentIdentifier) to allocate a certificate quota (CertTotalCount) for the CA. Otherwise, the QuotaExceeded error is returned.
     * By default, the certificate subject name is obtained from the CSR to issue the certificate. If a certificate subject name is specified, the certificate subject name in the CSR becomes invalid, and the specified certificate subject name is used to issue the certificate.
     * You must specify key usages or extension key usages based on common scenarios. The following examples show common scenarios:
     * - Server authentication certificate.
     * Key usages: digitalSignature and keyEncipherment.
     * Extended key usage: serverAuth.
     * - Client authentication certificate.
     * Key usages: digitalSignature and keyEncipherment.
     * Extended key usage: clientAuth.
     * - mTLS mutual authentication certificate.
     * Key usages: digitalSignature and keyEncipherment.
     * Extended key usages: serverAuth and clientAuth.
     * - Email signing certificate.
     * Key usages: digitalSignature and contentCommitment.
     * Extended key usage: emailProtection.
     * Note: Compliance CAs are managed by third-party authorities and do not support this API operation.
     *
     * @param request - CreateCustomCertificateRequest
     *
     * @returns CreateCustomCertificateResponse
     *
     * @param CreateCustomCertificateRequest $request
     *
     * @return CreateCustomCertificateResponse
     */
    public function createCustomCertificate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createCustomCertificateWithOptions($request, $runtime);
    }

    /**
     * Creates and issues an external subordinate CA certificate based on a CSR and API parameters.
     *
     * @remarks
     * ## Operation description
     * - This operation creates an external subordinate CA certificate based on the provided certificate signing request (CSR) and optional API pass-through parameters.
     * - `InstanceId` is required and specifies the instance ID of the external subordinate CA to be enabled.
     * - The `Csr` field must contain valid certificate signing request content.
     * - The `Validity` parameter defines the certificate validity period and supports both relative time and absolute time formats.
     * - You can use `ApiPassthrough` to overwrite specific information in the CSR or add additional certificate extensions, such as the subject and extensions.
     * - Note: For EndEntity CA certificates, the pathLenConstraint must be set to 0.
     *
     * @param tmpReq - CreateExternalCACertificateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateExternalCACertificateResponse
     *
     * @param CreateExternalCACertificateRequest $tmpReq
     * @param RuntimeOptions                     $runtime
     *
     * @return CreateExternalCACertificateResponse
     */
    public function createExternalCACertificateWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateExternalCACertificateShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->apiPassthrough) {
            $request->apiPassthroughShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->apiPassthrough, 'ApiPassthrough', 'json');
        }

        $query = [];
        if (null !== $request->apiPassthroughShrink) {
            @$query['ApiPassthrough'] = $request->apiPassthroughShrink;
        }

        if (null !== $request->certMaxTime) {
            @$query['CertMaxTime'] = $request->certMaxTime;
        }

        if (null !== $request->csr) {
            @$query['Csr'] = $request->csr;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->tags) {
            @$query['Tags'] = $request->tags;
        }

        if (null !== $request->validity) {
            @$query['Validity'] = $request->validity;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateExternalCACertificate',
            'version' => '2020-06-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateExternalCACertificateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates and issues an external subordinate CA certificate based on a CSR and API parameters.
     *
     * @remarks
     * ## Operation description
     * - This operation creates an external subordinate CA certificate based on the provided certificate signing request (CSR) and optional API pass-through parameters.
     * - `InstanceId` is required and specifies the instance ID of the external subordinate CA to be enabled.
     * - The `Csr` field must contain valid certificate signing request content.
     * - The `Validity` parameter defines the certificate validity period and supports both relative time and absolute time formats.
     * - You can use `ApiPassthrough` to overwrite specific information in the CSR or add additional certificate extensions, such as the subject and extensions.
     * - Note: For EndEntity CA certificates, the pathLenConstraint must be set to 0.
     *
     * @param request - CreateExternalCACertificateRequest
     *
     * @returns CreateExternalCACertificateResponse
     *
     * @param CreateExternalCACertificateRequest $request
     *
     * @return CreateExternalCACertificateResponse
     */
    public function createExternalCACertificate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createExternalCACertificateWithOptions($request, $runtime);
    }

    /**
     * Revokes a client certificate or a server certificate.
     *
     * @remarks
     * After a client certificate or a server certificate is revoked, the client or server on which the certificate is installed cannot establish HTTPS connections with other devices.
     * After you revoke a client certificate or a server certificate, you can call the [DeleteClientCertificate](https://help.aliyun.com/document_detail/465981.html) operation to permanently delete the certificate.
     * ## QPS limit
     * The QPS limit on this operation is 10 queries per second per user. If the limit is exceeded, API calls are throttled, which may affect your business. Call the operation at a reasonable rate.
     *
     * @param request - CreateRevokeClientCertificateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateRevokeClientCertificateResponse
     *
     * @param CreateRevokeClientCertificateRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return CreateRevokeClientCertificateResponse
     */
    public function createRevokeClientCertificateWithOptions($request, $runtime)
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
            'action' => 'CreateRevokeClientCertificate',
            'version' => '2020-06-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateRevokeClientCertificateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Revokes a client certificate or a server certificate.
     *
     * @remarks
     * After a client certificate or a server certificate is revoked, the client or server on which the certificate is installed cannot establish HTTPS connections with other devices.
     * After you revoke a client certificate or a server certificate, you can call the [DeleteClientCertificate](https://help.aliyun.com/document_detail/465981.html) operation to permanently delete the certificate.
     * ## QPS limit
     * The QPS limit on this operation is 10 queries per second per user. If the limit is exceeded, API calls are throttled, which may affect your business. Call the operation at a reasonable rate.
     *
     * @param request - CreateRevokeClientCertificateRequest
     *
     * @returns CreateRevokeClientCertificateResponse
     *
     * @param CreateRevokeClientCertificateRequest $request
     *
     * @return CreateRevokeClientCertificateResponse
     */
    public function createRevokeClientCertificate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createRevokeClientCertificateWithOptions($request, $runtime);
    }

    /**
     * Creates a root CA certificate.
     *
     * @remarks
     * This operation creates a self-signed root CA certificate. A root CA certificate is the starting point of the trust chain for private certificates within an enterprise. You can use the root CA certificate to issue subordinate CA certificates only after you create the root CA certificate, and then use the subordinate CA certificates to issue client and server certificates.
     * Before you call this operation, you must purchase a private root CA in the [Certificate Management Service console](https://yundun.console.aliyun.com/?p=cas#/pca/rootlist). Otherwise, the call fails. For more information, see [Purchase a private CA](https://help.aliyun.com/document_detail/208553.html).
     * ## Rate limit
     * The rate limit for a single user is 10 calls per second. If the limit is exceeded, API calls are throttled, which may affect your services. Call the API at a reasonable rate.
     *
     * @param request - CreateRootCACertificateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateRootCACertificateResponse
     *
     * @param CreateRootCACertificateRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return CreateRootCACertificateResponse
     */
    public function createRootCACertificateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->algorithm) {
            @$query['Algorithm'] = $request->algorithm;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->commonName) {
            @$query['CommonName'] = $request->commonName;
        }

        if (null !== $request->countryCode) {
            @$query['CountryCode'] = $request->countryCode;
        }

        if (null !== $request->locality) {
            @$query['Locality'] = $request->locality;
        }

        if (null !== $request->organization) {
            @$query['Organization'] = $request->organization;
        }

        if (null !== $request->organizationUnit) {
            @$query['OrganizationUnit'] = $request->organizationUnit;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->state) {
            @$query['State'] = $request->state;
        }

        if (null !== $request->tags) {
            @$query['Tags'] = $request->tags;
        }

        if (null !== $request->years) {
            @$query['Years'] = $request->years;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateRootCACertificate',
            'version' => '2020-06-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateRootCACertificateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a root CA certificate.
     *
     * @remarks
     * This operation creates a self-signed root CA certificate. A root CA certificate is the starting point of the trust chain for private certificates within an enterprise. You can use the root CA certificate to issue subordinate CA certificates only after you create the root CA certificate, and then use the subordinate CA certificates to issue client and server certificates.
     * Before you call this operation, you must purchase a private root CA in the [Certificate Management Service console](https://yundun.console.aliyun.com/?p=cas#/pca/rootlist). Otherwise, the call fails. For more information, see [Purchase a private CA](https://help.aliyun.com/document_detail/208553.html).
     * ## Rate limit
     * The rate limit for a single user is 10 calls per second. If the limit is exceeded, API calls are throttled, which may affect your services. Call the API at a reasonable rate.
     *
     * @param request - CreateRootCACertificateRequest
     *
     * @returns CreateRootCACertificateResponse
     *
     * @param CreateRootCACertificateRequest $request
     *
     * @return CreateRootCACertificateResponse
     */
    public function createRootCACertificate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createRootCACertificateWithOptions($request, $runtime);
    }

    /**
     * Issues a single server certificate based on a system-generated certificate signing request (CSR).
     *
     * @remarks
     * Before you call this operation, you must have called [CreateRootCACertificate](https://help.aliyun.com/document_detail/465962.html) to create a root CA certificate and called [CreateSubCACertificate](https://help.aliyun.com/document_detail/465975.html) to create a subordinate CA certificate. Only subordinate CA certificates can issue server certificates.
     * ## QPS limit
     * The single-user QPS limit for this operation is 10 calls per second. If the limit is exceeded, the API call is throttled, which may affect your business. Call this operation appropriately.
     *
     * @param request - CreateServerCertificateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateServerCertificateResponse
     *
     * @param CreateServerCertificateRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return CreateServerCertificateResponse
     */
    public function createServerCertificateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->afterTime) {
            @$query['AfterTime'] = $request->afterTime;
        }

        if (null !== $request->algorithm) {
            @$query['Algorithm'] = $request->algorithm;
        }

        if (null !== $request->asynchronousFlag) {
            @$query['AsynchronousFlag'] = $request->asynchronousFlag;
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

        if (null !== $request->customIdentifier) {
            @$query['CustomIdentifier'] = $request->customIdentifier;
        }

        if (null !== $request->days) {
            @$query['Days'] = $request->days;
        }

        if (null !== $request->domain) {
            @$query['Domain'] = $request->domain;
        }

        if (null !== $request->enableCrl) {
            @$query['EnableCrl'] = $request->enableCrl;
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

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->state) {
            @$query['State'] = $request->state;
        }

        if (null !== $request->tags) {
            @$query['Tags'] = $request->tags;
        }

        if (null !== $request->years) {
            @$query['Years'] = $request->years;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateServerCertificate',
            'version' => '2020-06-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateServerCertificateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Issues a single server certificate based on a system-generated certificate signing request (CSR).
     *
     * @remarks
     * Before you call this operation, you must have called [CreateRootCACertificate](https://help.aliyun.com/document_detail/465962.html) to create a root CA certificate and called [CreateSubCACertificate](https://help.aliyun.com/document_detail/465975.html) to create a subordinate CA certificate. Only subordinate CA certificates can issue server certificates.
     * ## QPS limit
     * The single-user QPS limit for this operation is 10 calls per second. If the limit is exceeded, the API call is throttled, which may affect your business. Call this operation appropriately.
     *
     * @param request - CreateServerCertificateRequest
     *
     * @returns CreateServerCertificateResponse
     *
     * @param CreateServerCertificateRequest $request
     *
     * @return CreateServerCertificateResponse
     */
    public function createServerCertificate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createServerCertificateWithOptions($request, $runtime);
    }

    /**
     * Issues a single server certificate based on a custom CSR.
     *
     * @remarks
     * Before you call this operation, you must have called [CreateRootCACertificate](https://help.aliyun.com/document_detail/465962.html) to create a root CA certificate and called [CreateSubCACertificate](https://help.aliyun.com/document_detail/465959.html) to create a sub-CA certificate. Only sub-CA certificates can issue server certificates.
     * ## QPS limit
     * The single-user QPS limit for this operation is 10 calls per second. If the limit is exceeded, the API call is throttled, which may affect your business. Call this operation appropriately.
     *
     * @param request - CreateServerCertificateWithCsrRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateServerCertificateWithCsrResponse
     *
     * @param CreateServerCertificateWithCsrRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return CreateServerCertificateWithCsrResponse
     */
    public function createServerCertificateWithCsrWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->afterTime) {
            @$query['AfterTime'] = $request->afterTime;
        }

        if (null !== $request->algorithm) {
            @$query['Algorithm'] = $request->algorithm;
        }

        if (null !== $request->asynchronousFlag) {
            @$query['AsynchronousFlag'] = $request->asynchronousFlag;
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

        if (null !== $request->customIdentifier) {
            @$query['CustomIdentifier'] = $request->customIdentifier;
        }

        if (null !== $request->days) {
            @$query['Days'] = $request->days;
        }

        if (null !== $request->domain) {
            @$query['Domain'] = $request->domain;
        }

        if (null !== $request->enableCrl) {
            @$query['EnableCrl'] = $request->enableCrl;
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

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->state) {
            @$query['State'] = $request->state;
        }

        if (null !== $request->tags) {
            @$query['Tags'] = $request->tags;
        }

        if (null !== $request->years) {
            @$query['Years'] = $request->years;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateServerCertificateWithCsr',
            'version' => '2020-06-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateServerCertificateWithCsrResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Issues a single server certificate based on a custom CSR.
     *
     * @remarks
     * Before you call this operation, you must have called [CreateRootCACertificate](https://help.aliyun.com/document_detail/465962.html) to create a root CA certificate and called [CreateSubCACertificate](https://help.aliyun.com/document_detail/465959.html) to create a sub-CA certificate. Only sub-CA certificates can issue server certificates.
     * ## QPS limit
     * The single-user QPS limit for this operation is 10 calls per second. If the limit is exceeded, the API call is throttled, which may affect your business. Call this operation appropriately.
     *
     * @param request - CreateServerCertificateWithCsrRequest
     *
     * @returns CreateServerCertificateWithCsrResponse
     *
     * @param CreateServerCertificateWithCsrRequest $request
     *
     * @return CreateServerCertificateWithCsrResponse
     */
    public function createServerCertificateWithCsr($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createServerCertificateWithCsrWithOptions($request, $runtime);
    }

    /**
     * Creates a subordinate CA certificate.
     *
     * @remarks
     * This operation issues a subordinate CA certificate by using an existing root CA certificate. Subordinate CA certificates can be used to issue client and server certificates.
     * Before calling this operation, you must call [CreateRootCACertificate](https://help.aliyun.com/document_detail/465962.html) to create a root CA certificate.
     * ## QPS limits
     * The rate limit for a single user is 10 queries per second (QPS). If the limit is exceeded, API calls are throttled, which may affect your services. Make API calls at a reasonable frequency.
     *
     * @param request - CreateSubCACertificateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateSubCACertificateResponse
     *
     * @param CreateSubCACertificateRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return CreateSubCACertificateResponse
     */
    public function createSubCACertificateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->algorithm) {
            @$query['Algorithm'] = $request->algorithm;
        }

        if (null !== $request->certMaxTime) {
            @$query['CertMaxTime'] = $request->certMaxTime;
        }

        if (null !== $request->commonName) {
            @$query['CommonName'] = $request->commonName;
        }

        if (null !== $request->countryCode) {
            @$query['CountryCode'] = $request->countryCode;
        }

        if (null !== $request->crlDay) {
            @$query['CrlDay'] = $request->crlDay;
        }

        if (null !== $request->enableCrl) {
            @$query['EnableCrl'] = $request->enableCrl;
        }

        if (null !== $request->extendedKeyUsages) {
            @$query['ExtendedKeyUsages'] = $request->extendedKeyUsages;
        }

        if (null !== $request->locality) {
            @$query['Locality'] = $request->locality;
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

        if (null !== $request->pathLenConstraint) {
            @$query['PathLenConstraint'] = $request->pathLenConstraint;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->state) {
            @$query['State'] = $request->state;
        }

        if (null !== $request->tags) {
            @$query['Tags'] = $request->tags;
        }

        if (null !== $request->years) {
            @$query['Years'] = $request->years;
        }

        $body = [];
        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateSubCACertificate',
            'version' => '2020-06-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateSubCACertificateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a subordinate CA certificate.
     *
     * @remarks
     * This operation issues a subordinate CA certificate by using an existing root CA certificate. Subordinate CA certificates can be used to issue client and server certificates.
     * Before calling this operation, you must call [CreateRootCACertificate](https://help.aliyun.com/document_detail/465962.html) to create a root CA certificate.
     * ## QPS limits
     * The rate limit for a single user is 10 queries per second (QPS). If the limit is exceeded, API calls are throttled, which may affect your services. Make API calls at a reasonable frequency.
     *
     * @param request - CreateSubCACertificateRequest
     *
     * @returns CreateSubCACertificateResponse
     *
     * @param CreateSubCACertificateRequest $request
     *
     * @return CreateSubCACertificateResponse
     */
    public function createSubCACertificate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createSubCACertificateWithOptions($request, $runtime);
    }

    /**
     * Deletes a revoked client certificate or server certificate.
     *
     * @remarks
     * Before calling this operation, you must call [CreateRevokeClientCertificate](https://help.aliyun.com/document_detail/465972.html) to revoke a client certificate or server certificate.
     * ## Rate limit
     * The rate limit for this operation is 10 calls per second per user. If the limit is exceeded, API calls are throttled, which may affect your services. Make API calls at a reasonable rate.
     *
     * @param request - DeleteClientCertificateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteClientCertificateResponse
     *
     * @param DeleteClientCertificateRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DeleteClientCertificateResponse
     */
    public function deleteClientCertificateWithOptions($request, $runtime)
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
            'action' => 'DeleteClientCertificate',
            'version' => '2020-06-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteClientCertificateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a revoked client certificate or server certificate.
     *
     * @remarks
     * Before calling this operation, you must call [CreateRevokeClientCertificate](https://help.aliyun.com/document_detail/465972.html) to revoke a client certificate or server certificate.
     * ## Rate limit
     * The rate limit for this operation is 10 calls per second per user. If the limit is exceeded, API calls are throttled, which may affect your services. Make API calls at a reasonable rate.
     *
     * @param request - DeleteClientCertificateRequest
     *
     * @returns DeleteClientCertificateResponse
     *
     * @param DeleteClientCertificateRequest $request
     *
     * @return DeleteClientCertificateResponse
     */
    public function deleteClientCertificate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteClientCertificateWithOptions($request, $runtime);
    }

    /**
     * Queries the details of a certificate authority (CA).
     *
     * @remarks
     * Queries the details of a single root CA certificate or subordinate CA certificate by using the unique identifier of the certificate. The details include the serial number, subject information, and certificate content of the CA certificate.
     * Before you call this operation, you must call the [CreateRootCACertificate](https://help.aliyun.com/document_detail/465962.html) operation to create a root CA certificate and call the [CreateSubCACertificate](https://help.aliyun.com/document_detail/465959.html) operation to create a subordinate CA certificate.
     * ## QPS limits
     * The queries per second (QPS) limit on this operation is 10 requests per second per user. If the number of requests per second exceeds the limit, throttling is triggered, which may affect your business. Call this operation at a reasonable frequency.
     *
     * @param request - DescribeCACertificateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeCACertificateResponse
     *
     * @param DescribeCACertificateRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DescribeCACertificateResponse
     */
    public function describeCACertificateWithOptions($request, $runtime)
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
            'action' => 'DescribeCACertificate',
            'version' => '2020-06-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeCACertificateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a certificate authority (CA).
     *
     * @remarks
     * Queries the details of a single root CA certificate or subordinate CA certificate by using the unique identifier of the certificate. The details include the serial number, subject information, and certificate content of the CA certificate.
     * Before you call this operation, you must call the [CreateRootCACertificate](https://help.aliyun.com/document_detail/465962.html) operation to create a root CA certificate and call the [CreateSubCACertificate](https://help.aliyun.com/document_detail/465959.html) operation to create a subordinate CA certificate.
     * ## QPS limits
     * The queries per second (QPS) limit on this operation is 10 requests per second per user. If the number of requests per second exceeds the limit, throttling is triggered, which may affect your business. Call this operation at a reasonable frequency.
     *
     * @param request - DescribeCACertificateRequest
     *
     * @returns DescribeCACertificateResponse
     *
     * @param DescribeCACertificateRequest $request
     *
     * @return DescribeCACertificateResponse
     */
    public function describeCACertificate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeCACertificateWithOptions($request, $runtime);
    }

    /**
     * Queries the number of created CA certificates.
     *
     * @remarks
     * This operation queries the number of CA certificates that you have created, including root CA certificates and subordinate CA certificates.
     * ## QPS limits
     * The QPS limit per user for this API is 10. If the limit is exceeded, API calls are throttled, which may affect your services. Make API calls at a reasonable rate.
     *
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeCACertificateCountResponse
     *
     * @param RuntimeOptions $runtime
     *
     * @return DescribeCACertificateCountResponse
     */
    public function describeCACertificateCountWithOptions($runtime)
    {
        $req = new OpenApiRequest([]);
        $params = new Params([
            'action' => 'DescribeCACertificateCount',
            'version' => '2020-06-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeCACertificateCountResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the number of created CA certificates.
     *
     * @remarks
     * This operation queries the number of CA certificates that you have created, including root CA certificates and subordinate CA certificates.
     * ## QPS limits
     * The QPS limit per user for this API is 10. If the limit is exceeded, API calls are throttled, which may affect your services. Make API calls at a reasonable rate.
     *
     * @returns DescribeCACertificateCountResponse
     *
     * @return DescribeCACertificateCountResponse
     */
    public function describeCACertificateCount()
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeCACertificateCountWithOptions($runtime);
    }

    /**
     * Queries the details of all root and subordinate CA certificates.
     *
     * @remarks
     * This operation supports paging and paged query to retrieve the details of all CA certificates (including root and subordinate CA certificates) that you have created. The details include the unique identifier, serial number, subject information, and certificate content of the CA certificates.
     * ## QPS limits
     * The queries per second (QPS) limit per user is 10. If the limit is exceeded, API invocations are throttled, which may affect your services. Invoke the API at a reasonable frequency.
     *
     * @param request - DescribeCACertificateListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeCACertificateListResponse
     *
     * @param DescribeCACertificateListRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return DescribeCACertificateListResponse
     */
    public function describeCACertificateListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->caStatus) {
            @$query['CaStatus'] = $request->caStatus;
        }

        if (null !== $request->certType) {
            @$query['CertType'] = $request->certType;
        }

        if (null !== $request->currentPage) {
            @$query['CurrentPage'] = $request->currentPage;
        }

        if (null !== $request->identifier) {
            @$query['Identifier'] = $request->identifier;
        }

        if (null !== $request->issuerType) {
            @$query['IssuerType'] = $request->issuerType;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->showSize) {
            @$query['ShowSize'] = $request->showSize;
        }

        if (null !== $request->validStatus) {
            @$query['ValidStatus'] = $request->validStatus;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeCACertificateList',
            'version' => '2020-06-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeCACertificateListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of all root and subordinate CA certificates.
     *
     * @remarks
     * This operation supports paging and paged query to retrieve the details of all CA certificates (including root and subordinate CA certificates) that you have created. The details include the unique identifier, serial number, subject information, and certificate content of the CA certificates.
     * ## QPS limits
     * The queries per second (QPS) limit per user is 10. If the limit is exceeded, API invocations are throttled, which may affect your services. Invoke the API at a reasonable frequency.
     *
     * @param request - DescribeCACertificateListRequest
     *
     * @returns DescribeCACertificateListResponse
     *
     * @param DescribeCACertificateListRequest $request
     *
     * @return DescribeCACertificateListResponse
     */
    public function describeCACertificateList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeCACertificateListWithOptions($request, $runtime);
    }

    /**
     * Retrieves the private key (in encrypted format) of a single client certificate or server certificate.
     *
     * @remarks
     * This operation applies only to certificates issued based on a system-generated certificate signing request (CSR). It is used to retrieve the private key (in encrypted format) of a client certificate or server certificate. Before you call this operation, you must call one of the following operations to issue a client certificate or server certificate:
     * - [CreateClientCertificate](https://help.aliyun.com/document_detail/465967.html)
     * - [CreateServerCertificate](https://help.aliyun.com/document_detail/465975.html)
     * To ensure the security of the private key during transmission, this operation encrypts the private key by using a private key password (an encryption string) that you specify, and returns the encrypted private key. After you obtain the private key in encrypted format, you can decrypt the private key by using one of the following methods:
     * - If the encryption algorithm of the certificate is RSA, run the `openssl rsa -in <Encrypted private key file> -passin pass:<Private key password> -out <Decrypted private key file>` command on a computer where [OpenSSL](https://www.openssl.org/source/) or [BabaSSL](https://github.com/BabaSSL/BabaSSL) is installed to decrypt the private key.
     * - If the encryption algorithm of the certificate is ECC, run the `openssl ec -in <Encrypted private key file> -passin pass:<Private key password> -out <Decrypted private key file>` command on a computer where [OpenSSL](https://www.openssl.org/source/) or [BabaSSL](https://github.com/BabaSSL/BabaSSL) is installed to decrypt the private key.
     * - If the encryption algorithm of the certificate is SM2, run the `openssl ec -in <Encrypted private key file> -passin pass:<Private key password> -out <Decrypted private key file>` command on a computer where [BabaSSL](https://github.com/BabaSSL/BabaSSL) is installed to decrypt the private key.
     * > You can call the [DescribeClientCertificate](https://help.aliyun.com/document_detail/465985.html) operation to query the encryption algorithm type of the client certificate or server certificate.
     * ## QPS limit
     * The queries per second (QPS) limit on this operation is 10 per user. If the limit is exceeded, API calls are throttled, which may affect your business. Call this operation as needed.
     *
     * @param request - DescribeCertificatePrivateKeyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeCertificatePrivateKeyResponse
     *
     * @param DescribeCertificatePrivateKeyRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return DescribeCertificatePrivateKeyResponse
     */
    public function describeCertificatePrivateKeyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->encryptedCode) {
            @$query['EncryptedCode'] = $request->encryptedCode;
        }

        if (null !== $request->identifier) {
            @$query['Identifier'] = $request->identifier;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeCertificatePrivateKey',
            'version' => '2020-06-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeCertificatePrivateKeyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the private key (in encrypted format) of a single client certificate or server certificate.
     *
     * @remarks
     * This operation applies only to certificates issued based on a system-generated certificate signing request (CSR). It is used to retrieve the private key (in encrypted format) of a client certificate or server certificate. Before you call this operation, you must call one of the following operations to issue a client certificate or server certificate:
     * - [CreateClientCertificate](https://help.aliyun.com/document_detail/465967.html)
     * - [CreateServerCertificate](https://help.aliyun.com/document_detail/465975.html)
     * To ensure the security of the private key during transmission, this operation encrypts the private key by using a private key password (an encryption string) that you specify, and returns the encrypted private key. After you obtain the private key in encrypted format, you can decrypt the private key by using one of the following methods:
     * - If the encryption algorithm of the certificate is RSA, run the `openssl rsa -in <Encrypted private key file> -passin pass:<Private key password> -out <Decrypted private key file>` command on a computer where [OpenSSL](https://www.openssl.org/source/) or [BabaSSL](https://github.com/BabaSSL/BabaSSL) is installed to decrypt the private key.
     * - If the encryption algorithm of the certificate is ECC, run the `openssl ec -in <Encrypted private key file> -passin pass:<Private key password> -out <Decrypted private key file>` command on a computer where [OpenSSL](https://www.openssl.org/source/) or [BabaSSL](https://github.com/BabaSSL/BabaSSL) is installed to decrypt the private key.
     * - If the encryption algorithm of the certificate is SM2, run the `openssl ec -in <Encrypted private key file> -passin pass:<Private key password> -out <Decrypted private key file>` command on a computer where [BabaSSL](https://github.com/BabaSSL/BabaSSL) is installed to decrypt the private key.
     * > You can call the [DescribeClientCertificate](https://help.aliyun.com/document_detail/465985.html) operation to query the encryption algorithm type of the client certificate or server certificate.
     * ## QPS limit
     * The queries per second (QPS) limit on this operation is 10 per user. If the limit is exceeded, API calls are throttled, which may affect your business. Call this operation as needed.
     *
     * @param request - DescribeCertificatePrivateKeyRequest
     *
     * @returns DescribeCertificatePrivateKeyResponse
     *
     * @param DescribeCertificatePrivateKeyRequest $request
     *
     * @return DescribeCertificatePrivateKeyResponse
     */
    public function describeCertificatePrivateKey($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeCertificatePrivateKeyWithOptions($request, $runtime);
    }

    /**
     * Queries the details of a single client certificate or server certificate by using the unique identifier of the certificate.
     *
     * @remarks
     * Queries the details of a single client certificate or server certificate by using the unique identifier of the certificate. The details include the serial number, subject information, content, and status of the certificate.
     * Before you call this operation, you must create a client certificate or a server certificate.
     * For more information about how to call an API operation to create a client certificate, see:
     * - [CreateClientCertificate](https://help.aliyun.com/document_detail/465967.html)
     * - [CreateClientCertificateWithCsr](https://help.aliyun.com/document_detail/465970.html)
     * For more information about how to call an API operation to create a server certificate, see:
     * - [CreateServerCertificate](https://help.aliyun.com/document_detail/465975.html)
     * - [CreateServerCertificateWithCsr](https://help.aliyun.com/document_detail/465979.html)
     * ## QPS limit
     * The queries per second (QPS) limit for a single user is 10. If the limit is exceeded, API calls are throttled, which may affect your services. Call this operation at a reasonable rate.
     *
     * @param request - DescribeClientCertificateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeClientCertificateResponse
     *
     * @param DescribeClientCertificateRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return DescribeClientCertificateResponse
     */
    public function describeClientCertificateWithOptions($request, $runtime)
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
            'action' => 'DescribeClientCertificate',
            'version' => '2020-06-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeClientCertificateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a single client certificate or server certificate by using the unique identifier of the certificate.
     *
     * @remarks
     * Queries the details of a single client certificate or server certificate by using the unique identifier of the certificate. The details include the serial number, subject information, content, and status of the certificate.
     * Before you call this operation, you must create a client certificate or a server certificate.
     * For more information about how to call an API operation to create a client certificate, see:
     * - [CreateClientCertificate](https://help.aliyun.com/document_detail/465967.html)
     * - [CreateClientCertificateWithCsr](https://help.aliyun.com/document_detail/465970.html)
     * For more information about how to call an API operation to create a server certificate, see:
     * - [CreateServerCertificate](https://help.aliyun.com/document_detail/465975.html)
     * - [CreateServerCertificateWithCsr](https://help.aliyun.com/document_detail/465979.html)
     * ## QPS limit
     * The queries per second (QPS) limit for a single user is 10. If the limit is exceeded, API calls are throttled, which may affect your services. Call this operation at a reasonable rate.
     *
     * @param request - DescribeClientCertificateRequest
     *
     * @returns DescribeClientCertificateResponse
     *
     * @param DescribeClientCertificateRequest $request
     *
     * @return DescribeClientCertificateResponse
     */
    public function describeClientCertificate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeClientCertificateWithOptions($request, $runtime);
    }

    /**
     * Queries the details of one or more client certificates or server certificates by serial number.
     *
     * @remarks
     * # Usage notes
     * This operation queries the details of one or more client certificates or server certificates by serial number, such as the serial number, subject information, content, and status of the certificates.
     * Before you call this operation, make sure that you have created a client certificate or a server certificate.
     * For more information about how to call an API operation to create a client certificate, see:
     * - [CreateClientCertificate](https://help.aliyun.com/document_detail/330873.html)
     * - [CreateClientCertificateWithCsr](https://help.aliyun.com/document_detail/330875.html)
     * For more information about how to call an API operation to create a server certificate, see:
     * - [CreateServerCertificate](https://help.aliyun.com/document_detail/330877.html)
     * - [CreateServerCertificateWithCsr](https://help.aliyun.com/document_detail/330878.html)
     * # QPS limit
     * The QPS limit on this operation is 10 queries per second per account. If the number of queries per second exceeds the limit, throttling is triggered, which may affect your business. Call this operation as needed.
     *
     * @deprecated openAPI DescribeClientCertificateForSerialNumber is deprecated, please use cas::2020-06-30::DescribeClientCertificate instead
     *
     * @param request - DescribeClientCertificateForSerialNumberRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeClientCertificateForSerialNumberResponse
     *
     * @param DescribeClientCertificateForSerialNumberRequest $request
     * @param RuntimeOptions                                  $runtime
     *
     * @return DescribeClientCertificateForSerialNumberResponse
     */
    public function describeClientCertificateForSerialNumberWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->serialNumber) {
            @$query['SerialNumber'] = $request->serialNumber;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeClientCertificateForSerialNumber',
            'version' => '2020-06-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeClientCertificateForSerialNumberResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    // Deprecated
    /**
     * Queries the details of one or more client certificates or server certificates by serial number.
     *
     * @remarks
     * # Usage notes
     * This operation queries the details of one or more client certificates or server certificates by serial number, such as the serial number, subject information, content, and status of the certificates.
     * Before you call this operation, make sure that you have created a client certificate or a server certificate.
     * For more information about how to call an API operation to create a client certificate, see:
     * - [CreateClientCertificate](https://help.aliyun.com/document_detail/330873.html)
     * - [CreateClientCertificateWithCsr](https://help.aliyun.com/document_detail/330875.html)
     * For more information about how to call an API operation to create a server certificate, see:
     * - [CreateServerCertificate](https://help.aliyun.com/document_detail/330877.html)
     * - [CreateServerCertificateWithCsr](https://help.aliyun.com/document_detail/330878.html)
     * # QPS limit
     * The QPS limit on this operation is 10 queries per second per account. If the number of queries per second exceeds the limit, throttling is triggered, which may affect your business. Call this operation as needed.
     *
     * @deprecated openAPI DescribeClientCertificateForSerialNumber is deprecated, please use cas::2020-06-30::DescribeClientCertificate instead
     *
     * @param request - DescribeClientCertificateForSerialNumberRequest
     *
     * @returns DescribeClientCertificateForSerialNumberResponse
     *
     * @param DescribeClientCertificateForSerialNumberRequest $request
     *
     * @return DescribeClientCertificateForSerialNumberResponse
     */
    public function describeClientCertificateForSerialNumber($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeClientCertificateForSerialNumberWithOptions($request, $runtime);
    }

    /**
     * Queries the status information of client certificates and server certificates by their unique identifiers.
     *
     * @remarks
     * This operation allows you to query the status of client certificates or server certificates in batches by their unique identifiers. For example, you can check whether a certificate has been revoked.
     * ## QPS limit
     * The single-user QPS limit for this operation is 10 calls per second. If this limit is exceeded, the API call is throttled, which may affect your business. Call this operation appropriately.
     *
     * @param request - DescribeClientCertificateStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeClientCertificateStatusResponse
     *
     * @param DescribeClientCertificateStatusRequest $request
     * @param RuntimeOptions                         $runtime
     *
     * @return DescribeClientCertificateStatusResponse
     */
    public function describeClientCertificateStatusWithOptions($request, $runtime)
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
            'action' => 'DescribeClientCertificateStatus',
            'version' => '2020-06-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeClientCertificateStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the status information of client certificates and server certificates by their unique identifiers.
     *
     * @remarks
     * This operation allows you to query the status of client certificates or server certificates in batches by their unique identifiers. For example, you can check whether a certificate has been revoked.
     * ## QPS limit
     * The single-user QPS limit for this operation is 10 calls per second. If this limit is exceeded, the API call is throttled, which may affect your business. Call this operation appropriately.
     *
     * @param request - DescribeClientCertificateStatusRequest
     *
     * @returns DescribeClientCertificateStatusResponse
     *
     * @param DescribeClientCertificateStatusRequest $request
     *
     * @return DescribeClientCertificateStatusResponse
     */
    public function describeClientCertificateStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeClientCertificateStatusWithOptions($request, $runtime);
    }

    /**
     * Queries the status information of client certificates and server certificates by certificate serial number.
     *
     * @remarks
     * This operation queries the status of client certificates or server certificates in batches by certificate serial number, such as whether a certificate has been revoked.
     * ## QPS limit
     * The QPS limit for a single user is 10 calls per second. If the limit is exceeded, API calls are throttled, which may affect your services. Call this operation as needed.
     *
     * @param request - DescribeClientCertificateStatusForSerialNumberRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeClientCertificateStatusForSerialNumberResponse
     *
     * @param DescribeClientCertificateStatusForSerialNumberRequest $request
     * @param RuntimeOptions                                        $runtime
     *
     * @return DescribeClientCertificateStatusForSerialNumberResponse
     */
    public function describeClientCertificateStatusForSerialNumberWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->serialNumber) {
            @$query['SerialNumber'] = $request->serialNumber;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeClientCertificateStatusForSerialNumber',
            'version' => '2020-06-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeClientCertificateStatusForSerialNumberResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the status information of client certificates and server certificates by certificate serial number.
     *
     * @remarks
     * This operation queries the status of client certificates or server certificates in batches by certificate serial number, such as whether a certificate has been revoked.
     * ## QPS limit
     * The QPS limit for a single user is 10 calls per second. If the limit is exceeded, API calls are throttled, which may affect your services. Call this operation as needed.
     *
     * @param request - DescribeClientCertificateStatusForSerialNumberRequest
     *
     * @returns DescribeClientCertificateStatusForSerialNumberResponse
     *
     * @param DescribeClientCertificateStatusForSerialNumberRequest $request
     *
     * @return DescribeClientCertificateStatusForSerialNumberResponse
     */
    public function describeClientCertificateStatusForSerialNumber($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeClientCertificateStatusForSerialNumberWithOptions($request, $runtime);
    }

    /**
     * Retrieves all CA certificates of the user, including internally generated PCA certificates and imported external certificates.
     *
     * @remarks
     * This operation performs a paged query to retrieve the details of all CA certificates that you have created, including root CA certificates and subordinate CA certificates. The queried information includes the unique identifier, serial number, subject information, and certificate content of the CA certificates. The paging feature is supported.
     * ## QPS limits
     * The QPS limit per user for this operation is 10 calls per second. If the limit is exceeded when you call the API, throttling is applied, which may affect your services. Always call the API at a reasonable rate.
     *
     * @param request - DescribePcaAndExternalCACertificateListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribePcaAndExternalCACertificateListResponse
     *
     * @param DescribePcaAndExternalCACertificateListRequest $request
     * @param RuntimeOptions                                 $runtime
     *
     * @return DescribePcaAndExternalCACertificateListResponse
     */
    public function describePcaAndExternalCACertificateListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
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

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribePcaAndExternalCACertificateList',
            'version' => '2020-06-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribePcaAndExternalCACertificateListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves all CA certificates of the user, including internally generated PCA certificates and imported external certificates.
     *
     * @remarks
     * This operation performs a paged query to retrieve the details of all CA certificates that you have created, including root CA certificates and subordinate CA certificates. The queried information includes the unique identifier, serial number, subject information, and certificate content of the CA certificates. The paging feature is supported.
     * ## QPS limits
     * The QPS limit per user for this operation is 10 calls per second. If the limit is exceeded when you call the API, throttling is applied, which may affect your services. Always call the API at a reasonable rate.
     *
     * @param request - DescribePcaAndExternalCACertificateListRequest
     *
     * @returns DescribePcaAndExternalCACertificateListResponse
     *
     * @param DescribePcaAndExternalCACertificateListRequest $request
     *
     * @return DescribePcaAndExternalCACertificateListResponse
     */
    public function describePcaAndExternalCACertificateList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describePcaAndExternalCACertificateListWithOptions($request, $runtime);
    }

    /**
     * Queries the status information of a private root CA instance or a private subordinate CA instance that you purchased from the SSL Certificate Service console.
     *
     * @remarks
     * This operation queries the status information of a private CA instance that you purchased from the SSL Certificate Service console by using the ID of the private CA instance. The status information includes the status of the CA instance, the number of certificates contained, and the number of certificates that have been issued.
     * Before you invoke this operation, you must purchase a private CA from the [Digital Certificate Management Service console](https://yundun.console.aliyun.com/?p=cas#/pca/rootlist). For more information, see [Purchase a private CA](https://help.aliyun.com/document_detail/208553.html).
     * ## QPS limit
     * The QPS limit for a single user is 10 invocations per second. If the limit is exceeded, API invocations will be throttled, which may affect your business. Invoke the operation at a reasonable rate.
     *
     * @param request - GetCAInstanceStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCAInstanceStatusResponse
     *
     * @param GetCAInstanceStatusRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return GetCAInstanceStatusResponse
     */
    public function getCAInstanceStatusWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->identifier) {
            @$query['Identifier'] = $request->identifier;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetCAInstanceStatus',
            'version' => '2020-06-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetCAInstanceStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the status information of a private root CA instance or a private subordinate CA instance that you purchased from the SSL Certificate Service console.
     *
     * @remarks
     * This operation queries the status information of a private CA instance that you purchased from the SSL Certificate Service console by using the ID of the private CA instance. The status information includes the status of the CA instance, the number of certificates contained, and the number of certificates that have been issued.
     * Before you invoke this operation, you must purchase a private CA from the [Digital Certificate Management Service console](https://yundun.console.aliyun.com/?p=cas#/pca/rootlist). For more information, see [Purchase a private CA](https://help.aliyun.com/document_detail/208553.html).
     * ## QPS limit
     * The QPS limit for a single user is 10 invocations per second. If the limit is exceeded, API invocations will be throttled, which may affect your business. Invoke the operation at a reasonable rate.
     *
     * @param request - GetCAInstanceStatusRequest
     *
     * @returns GetCAInstanceStatusResponse
     *
     * @param GetCAInstanceStatusRequest $request
     *
     * @return GetCAInstanceStatusResponse
     */
    public function getCAInstanceStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getCAInstanceStatusWithOptions($request, $runtime);
    }

    /**
     * Retrieves the CRL URL of a CA.
     *
     * @remarks
     * This operation queries the status information of a private CA instance that you purchased in the SSL Certificate Service console by using the ID of the private CA instance. The status information includes the status of the CA instance, the total number of certificates, and the number of issued certificates.
     * Before you invoke this operation, you must purchase a private CA in the [Digital Certificate Management Service console](https://yundun.console.aliyun.com/?p=cas#/pca/rootlist). For more information, see [Purchase a private CA](https://help.aliyun.com/document_detail/208553.html).
     * ## QPS limit
     * The queries-per-second (QPS) limit for a single user is 10 invocations per second. If the limit is exceeded, API invocations are throttled, which may affect your services. Invoke the API at a reasonable rate.
     *
     * @param request - GetCaInstanceCrlAddressRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCaInstanceCrlAddressResponse
     *
     * @param GetCaInstanceCrlAddressRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return GetCaInstanceCrlAddressResponse
     */
    public function getCaInstanceCrlAddressWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->caIdentifier) {
            @$query['CaIdentifier'] = $request->caIdentifier;
        }

        if (null !== $request->uuid) {
            @$query['Uuid'] = $request->uuid;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetCaInstanceCrlAddress',
            'version' => '2020-06-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetCaInstanceCrlAddressResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the CRL URL of a CA.
     *
     * @remarks
     * This operation queries the status information of a private CA instance that you purchased in the SSL Certificate Service console by using the ID of the private CA instance. The status information includes the status of the CA instance, the total number of certificates, and the number of issued certificates.
     * Before you invoke this operation, you must purchase a private CA in the [Digital Certificate Management Service console](https://yundun.console.aliyun.com/?p=cas#/pca/rootlist). For more information, see [Purchase a private CA](https://help.aliyun.com/document_detail/208553.html).
     * ## QPS limit
     * The queries-per-second (QPS) limit for a single user is 10 invocations per second. If the limit is exceeded, API invocations are throttled, which may affect your services. Invoke the API at a reasonable rate.
     *
     * @param request - GetCaInstanceCrlAddressRequest
     *
     * @returns GetCaInstanceCrlAddressResponse
     *
     * @param GetCaInstanceCrlAddressRequest $request
     *
     * @return GetCaInstanceCrlAddressResponse
     */
    public function getCaInstanceCrlAddress($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getCaInstanceCrlAddressWithOptions($request, $runtime);
    }

    /**
     * Queries terminal instances.
     *
     * @remarks
     * This operation queries the status information of a private CA instance purchased through the SSL Certificate Service console by using the ID of the private CA instance. The information includes the status of the CA instance, the number of certificates it contains, and the number of certificates that have been issued.
     * Before you call this operation, you must purchase a private CA through the [Certificate Management Service console](https://yundun.console.aliyun.com/?p=cas#/pca/rootlist). For more information, see [Purchase a private CA](https://help.aliyun.com/document_detail/208553.html).
     * ## Rate limit
     * The rate limit for this operation is 10 queries per second (QPS) per user. If the limit is exceeded, API calls are throttled, which may affect your services. Call this operation at a reasonable frequency.
     *
     * @param request - ListAllEndEntityInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAllEndEntityInstanceResponse
     *
     * @param ListAllEndEntityInstanceRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return ListAllEndEntityInstanceResponse
     */
    public function listAllEndEntityInstanceWithOptions($request, $runtime)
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

        if (null !== $request->parentId) {
            @$query['ParentId'] = $request->parentId;
        }

        if (null !== $request->recursiveChildren) {
            @$query['RecursiveChildren'] = $request->recursiveChildren;
        }

        if (null !== $request->showSize) {
            @$query['ShowSize'] = $request->showSize;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAllEndEntityInstance',
            'version' => '2020-06-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAllEndEntityInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries terminal instances.
     *
     * @remarks
     * This operation queries the status information of a private CA instance purchased through the SSL Certificate Service console by using the ID of the private CA instance. The information includes the status of the CA instance, the number of certificates it contains, and the number of certificates that have been issued.
     * Before you call this operation, you must purchase a private CA through the [Certificate Management Service console](https://yundun.console.aliyun.com/?p=cas#/pca/rootlist). For more information, see [Purchase a private CA](https://help.aliyun.com/document_detail/208553.html).
     * ## Rate limit
     * The rate limit for this operation is 10 queries per second (QPS) per user. If the limit is exceeded, API calls are throttled, which may affect your services. Call this operation at a reasonable frequency.
     *
     * @param request - ListAllEndEntityInstanceRequest
     *
     * @returns ListAllEndEntityInstanceResponse
     *
     * @param ListAllEndEntityInstanceRequest $request
     *
     * @return ListAllEndEntityInstanceResponse
     */
    public function listAllEndEntityInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listAllEndEntityInstanceWithOptions($request, $runtime);
    }

    /**
     * Queries the operation logs of a CA certificate.
     *
     * @remarks
     * This operation queries the operation logs of CA certificates, including root CA certificates and subordinate CA certificates, such as CA certificate creation logs and status modification logs.
     * The rate limit for this operation is 10 queries per second (QPS) per user. If the limit is exceeded, API calls are throttled, which may affect your services. Call this operation at a reasonable frequency.
     *
     * @param request - ListCACertificateLogRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListCACertificateLogResponse
     *
     * @param ListCACertificateLogRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return ListCACertificateLogResponse
     */
    public function listCACertificateLogWithOptions($request, $runtime)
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
            'action' => 'ListCACertificateLog',
            'version' => '2020-06-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListCACertificateLogResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the operation logs of a CA certificate.
     *
     * @remarks
     * This operation queries the operation logs of CA certificates, including root CA certificates and subordinate CA certificates, such as CA certificate creation logs and status modification logs.
     * The rate limit for this operation is 10 queries per second (QPS) per user. If the limit is exceeded, API calls are throttled, which may affect your services. Call this operation at a reasonable frequency.
     *
     * @param request - ListCACertificateLogRequest
     *
     * @returns ListCACertificateLogResponse
     *
     * @param ListCACertificateLogRequest $request
     *
     * @return ListCACertificateLogResponse
     */
    public function listCACertificateLog($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listCACertificateLogWithOptions($request, $runtime);
    }

    /**
     * Retrieves a list of certificates.
     *
     * @remarks
     * This operation queries a list of certificates. If you need to query certificates issued by a specific intermediate CA but do not have the unique identifier of the CA certificate, you can first call [DescribeCACertificateList](https://help.aliyun.com/document_detail/465957.html) to query the identifier and pass the returned Identifier as ParentIdentifier.
     * ## QPS limits
     * The QPS limit per user is 10 calls per second. If the limit is exceeded, API calls are throttled, which may affect your services. Make API calls at a reasonable rate.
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
        if (null !== $request->afterDate) {
            @$query['AfterDate'] = $request->afterDate;
        }

        if (null !== $request->beforeDate) {
            @$query['BeforeDate'] = $request->beforeDate;
        }

        if (null !== $request->currentPage) {
            @$query['CurrentPage'] = $request->currentPage;
        }

        if (null !== $request->instanceUuid) {
            @$query['InstanceUuid'] = $request->instanceUuid;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->parentIdentifier) {
            @$query['ParentIdentifier'] = $request->parentIdentifier;
        }

        if (null !== $request->showSize) {
            @$query['ShowSize'] = $request->showSize;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        if (null !== $request->type) {
            @$query['Type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListCert',
            'version' => '2020-06-30',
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
     * Retrieves a list of certificates.
     *
     * @remarks
     * This operation queries a list of certificates. If you need to query certificates issued by a specific intermediate CA but do not have the unique identifier of the CA certificate, you can first call [DescribeCACertificateList](https://help.aliyun.com/document_detail/465957.html) to query the identifier and pass the returned Identifier as ParentIdentifier.
     * ## QPS limits
     * The QPS limit per user is 10 calls per second. If the limit is exceeded, API calls are throttled, which may affect your services. Make API calls at a reasonable rate.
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
     * Queries the details of all client certificates and server certificates.
     *
     * @remarks
     * This operation performs a paged query to retrieve the details of all client certificates and server certificates that you have created, such as the unique identifier, serial number, subject information, content, and status of the certificates.
     * ## QPS limit
     * The queries per second (QPS) limit per user is 10. If the limit is exceeded, API calls are throttled, which may affect your services. Call the API at a reasonable frequency.
     *
     * @param request - ListClientCertificateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListClientCertificateResponse
     *
     * @param ListClientCertificateRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return ListClientCertificateResponse
     */
    public function listClientCertificateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->currentPage) {
            @$query['CurrentPage'] = $request->currentPage;
        }

        if (null !== $request->identifier) {
            @$query['Identifier'] = $request->identifier;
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
            'action' => 'ListClientCertificate',
            'version' => '2020-06-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListClientCertificateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of all client certificates and server certificates.
     *
     * @remarks
     * This operation performs a paged query to retrieve the details of all client certificates and server certificates that you have created, such as the unique identifier, serial number, subject information, content, and status of the certificates.
     * ## QPS limit
     * The queries per second (QPS) limit per user is 10. If the limit is exceeded, API calls are throttled, which may affect your services. Call the API at a reasonable frequency.
     *
     * @param request - ListClientCertificateRequest
     *
     * @returns ListClientCertificateResponse
     *
     * @param ListClientCertificateRequest $request
     *
     * @return ListClientCertificateResponse
     */
    public function listClientCertificate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listClientCertificateWithOptions($request, $runtime);
    }

    /**
     * Queries private CA certificates.
     *
     * @remarks
     * This operation queries the list of CA certificates, including root CA certificates and subordinate CA certificates.
     * The queries per second (QPS) limit for a single user is 10. If the limit is exceeded, API calls are throttled, which may affect your services. Call this operation as needed.
     *
     * @param request - ListPcaCaCertificateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListPcaCaCertificateResponse
     *
     * @param ListPcaCaCertificateRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return ListPcaCaCertificateResponse
     */
    public function listPcaCaCertificateWithOptions($request, $runtime)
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
            'action' => 'ListPcaCaCertificate',
            'version' => '2020-06-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListPcaCaCertificateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries private CA certificates.
     *
     * @remarks
     * This operation queries the list of CA certificates, including root CA certificates and subordinate CA certificates.
     * The queries per second (QPS) limit for a single user is 10. If the limit is exceeded, API calls are throttled, which may affect your services. Call this operation as needed.
     *
     * @param request - ListPcaCaCertificateRequest
     *
     * @returns ListPcaCaCertificateResponse
     *
     * @param ListPcaCaCertificateRequest $request
     *
     * @return ListPcaCaCertificateResponse
     */
    public function listPcaCaCertificate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listPcaCaCertificateWithOptions($request, $runtime);
    }

    /**
     * Queries the details of all revoked client certificates and server certificates.
     *
     * @remarks
     * This operation queries the details of all revoked client certificates and server certificates by page, such as the unique identifier, serial number, and revocation date of a certificate.
     * ## Rate limit
     * The rate limit for this operation is 10 queries per second (QPS) per user. If the limit is exceeded, API invocations are throttled, which may affect your services. Invoke this operation at a reasonable frequency.
     *
     * @param request - ListRevokeCertificateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListRevokeCertificateResponse
     *
     * @param ListRevokeCertificateRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return ListRevokeCertificateResponse
     */
    public function listRevokeCertificateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->currentPage) {
            @$query['CurrentPage'] = $request->currentPage;
        }

        if (null !== $request->showSize) {
            @$query['ShowSize'] = $request->showSize;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListRevokeCertificate',
            'version' => '2020-06-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListRevokeCertificateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of all revoked client certificates and server certificates.
     *
     * @remarks
     * This operation queries the details of all revoked client certificates and server certificates by page, such as the unique identifier, serial number, and revocation date of a certificate.
     * ## Rate limit
     * The rate limit for this operation is 10 queries per second (QPS) per user. If the limit is exceeded, API invocations are throttled, which may affect your services. Invoke this operation at a reasonable frequency.
     *
     * @param request - ListRevokeCertificateRequest
     *
     * @returns ListRevokeCertificateResponse
     *
     * @param ListRevokeCertificateRequest $request
     *
     * @return ListRevokeCertificateResponse
     */
    public function listRevokeCertificate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listRevokeCertificateWithOptions($request, $runtime);
    }

    /**
     * Queries the mappings between resources (SSL certificate instances) and tags.
     *
     * @remarks
     * Queries the status information of a private certificate authority (CA) instance that you purchased through the SSL Certificate Service console by using the ID of the private CA instance. The status information includes the status of the CA instance, the number of certificates included, and the number of issued certificates.
     * Before you invoke this operation, you must purchase a private CA in the [Digital Certificate Management Service console](https://yundun.console.aliyun.com/?p=cas#/pca/rootlist). For more information, see [Purchase a private CA](https://help.aliyun.com/document_detail/208553.html).
     * ## QPS limit
     * The queries per second (QPS) limit for a single user is 10 invocations per second. If the limit is exceeded, API invocations are throttled, which may affect your business. Invoke the API at a reasonable rate.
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
            'version' => '2020-06-30',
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
     * Queries the mappings between resources (SSL certificate instances) and tags.
     *
     * @remarks
     * Queries the status information of a private certificate authority (CA) instance that you purchased through the SSL Certificate Service console by using the ID of the private CA instance. The status information includes the status of the CA instance, the number of certificates included, and the number of issued certificates.
     * Before you invoke this operation, you must purchase a private CA in the [Digital Certificate Management Service console](https://yundun.console.aliyun.com/?p=cas#/pca/rootlist). For more information, see [Purchase a private CA](https://help.aliyun.com/document_detail/208553.html).
     * ## QPS limit
     * The queries per second (QPS) limit for a single user is 10 invocations per second. If the limit is exceeded, API invocations are throttled, which may affect your business. Invoke the API at a reasonable rate.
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
     * Modifies the resource group of a resource.
     *
     * @remarks
     * This operation queries the status information of a private CA instance that you purchased from the SSL Certificate Service console by using the ID of the private CA instance. The information includes the status of the CA instance, the total number of certificates, and the number of issued certificates.
     * Before you invoke this operation, you must purchase a private CA from the [Digital Certificate Management Service console](https://yundun.console.aliyun.com/?p=cas#/pca/rootlist). For more information, see [Purchase a private CA](https://help.aliyun.com/document_detail/208553.html).
     * ## QPS limit
     * The QPS limit for a single user is 10 invocations per second. If the limit is exceeded, API invocations are throttled, which may affect your business. Invoke API operations at a reasonable rate.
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
            'version' => '2020-06-30',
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
     * Modifies the resource group of a resource.
     *
     * @remarks
     * This operation queries the status information of a private CA instance that you purchased from the SSL Certificate Service console by using the ID of the private CA instance. The information includes the status of the CA instance, the total number of certificates, and the number of issued certificates.
     * Before you invoke this operation, you must purchase a private CA from the [Digital Certificate Management Service console](https://yundun.console.aliyun.com/?p=cas#/pca/rootlist). For more information, see [Purchase a private CA](https://help.aliyun.com/document_detail/208553.html).
     * ## QPS limit
     * The QPS limit for a single user is 10 invocations per second. If the limit is exceeded, API invocations are throttled, which may affect your business. Invoke API operations at a reasonable rate.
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
     * Binds a tag to a specified resource (SSL certificate instance).
     *
     * @remarks
     * This operation queries the status information of a private CA instance that you purchased in the SSL Certificate service console by using the ID of the private CA instance. The status information includes the status of the CA instance, the number of certificates contained, and the number of issued certificates.
     * Before you invoke this operation, you must purchase a private CA in the [Digital Certificate Management Service console](https://yundun.console.aliyun.com/?p=cas#/pca/rootlist). For more information, see [Purchase a private CA](https://help.aliyun.com/document_detail/208553.html).
     * ## Rate limit
     * The rate limit for this operation is 10 invocations per second per user. Exceeding this limit triggers throttling, which may affect your services. Invoke this operation as needed.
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
            'version' => '2020-06-30',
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
     * Binds a tag to a specified resource (SSL certificate instance).
     *
     * @remarks
     * This operation queries the status information of a private CA instance that you purchased in the SSL Certificate service console by using the ID of the private CA instance. The status information includes the status of the CA instance, the number of certificates contained, and the number of issued certificates.
     * Before you invoke this operation, you must purchase a private CA in the [Digital Certificate Management Service console](https://yundun.console.aliyun.com/?p=cas#/pca/rootlist). For more information, see [Purchase a private CA](https://help.aliyun.com/document_detail/208553.html).
     * ## Rate limit
     * The rate limit for this operation is 10 invocations per second per user. Exceeding this limit triggers throttling, which may affect your services. Invoke this operation as needed.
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
     * This operation queries the status information of a private CA instance purchased through the SSL Certificate Service console by using the ID of the private CA instance. The information includes the status of the CA instance, the number of certificates contained, and the number of issued certificates.
     * Before you call this operation, you must purchase a private CA through the [Digital Certificate Management Service console](https://yundun.console.aliyun.com/?p=cas#/pca/rootlist). For more information, see [Purchase a private CA](https://help.aliyun.com/document_detail/208553.html).
     * ## QPS limits
     * The QPS limit for a single user is 10 calls per second. If the limit is exceeded, API calls are throttled, which may affect your business. Call the operation at a reasonable rate.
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
            'version' => '2020-06-30',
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
     * This operation queries the status information of a private CA instance purchased through the SSL Certificate Service console by using the ID of the private CA instance. The information includes the status of the CA instance, the number of certificates contained, and the number of issued certificates.
     * Before you call this operation, you must purchase a private CA through the [Digital Certificate Management Service console](https://yundun.console.aliyun.com/?p=cas#/pca/rootlist). For more information, see [Purchase a private CA](https://help.aliyun.com/document_detail/208553.html).
     * ## QPS limits
     * The QPS limit for a single user is 10 calls per second. If the limit is exceeded, API calls are throttled, which may affect your business. Call the operation at a reasonable rate.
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
     * Changes the status of a root CA certificate or a subordinate CA certificate from issued to revoked.
     *
     * @remarks
     * After a CA certificate is created, its default status is issued. You can call this operation to change the status of the CA certificate from issued to revoked. In the issued status, the CA certificate can be used to issue certificates. In the revoked status, the CA certificate cannot be used to issue certificates, and the certificates issued by this CA certificate also become invalid.
     * Before you call this operation, you must call [CreateRootCACertificate](https://help.aliyun.com/document_detail/465962.html) to create a root CA certificate or call [CreateSubCACertificate](https://help.aliyun.com/document_detail/465959.html) to create a subordinate CA certificate.
     * ## QPS limit
     * The QPS limit per user for this operation is 10 calls per second. If the limit is exceeded, API calls are throttled, which may affect your services. Make API calls at a reasonable rate.
     *
     * @param request - UpdateCACertificateStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateCACertificateStatusResponse
     *
     * @param UpdateCACertificateStatusRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return UpdateCACertificateStatusResponse
     */
    public function updateCACertificateStatusWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->identifier) {
            @$query['Identifier'] = $request->identifier;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateCACertificateStatus',
            'version' => '2020-06-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateCACertificateStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Changes the status of a root CA certificate or a subordinate CA certificate from issued to revoked.
     *
     * @remarks
     * After a CA certificate is created, its default status is issued. You can call this operation to change the status of the CA certificate from issued to revoked. In the issued status, the CA certificate can be used to issue certificates. In the revoked status, the CA certificate cannot be used to issue certificates, and the certificates issued by this CA certificate also become invalid.
     * Before you call this operation, you must call [CreateRootCACertificate](https://help.aliyun.com/document_detail/465962.html) to create a root CA certificate or call [CreateSubCACertificate](https://help.aliyun.com/document_detail/465959.html) to create a subordinate CA certificate.
     * ## QPS limit
     * The QPS limit per user for this operation is 10 calls per second. If the limit is exceeded, API calls are throttled, which may affect your services. Make API calls at a reasonable rate.
     *
     * @param request - UpdateCACertificateStatusRequest
     *
     * @returns UpdateCACertificateStatusResponse
     *
     * @param UpdateCACertificateStatusRequest $request
     *
     * @return UpdateCACertificateStatusResponse
     */
    public function updateCACertificateStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateCACertificateStatusWithOptions($request, $runtime);
    }

    /**
     * Updates the attributes of a certificate.
     *
     * @remarks
     * After a CA certificate is created, it is in the normal issuance state by default. You can call this operation to change the state of the CA certificate from normal issuance to revoked. In the normal issuance state, the CA certificate can be used to issue certificates. In the revoked state, the CA certificate cannot be used to issue certificates, and the certificates issued by this CA certificate also become invalid.
     * Before calling this operation, you must call [CreateRootCACertificate](https://help.aliyun.com/document_detail/465962.html) to create a root CA certificate and call [CreateSubCACertificate](https://help.aliyun.com/document_detail/465959.html) to create a subordinate CA certificate.
     * ## QPS limit
     * The QPS limit for a single user is 10 calls per second. If the limit is exceeded, API calls are throttled, which may affect your business. Make API calls at a reasonable rate.
     *
     * @param request - UpdatePcaCertificateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdatePcaCertificateResponse
     *
     * @param UpdatePcaCertificateRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return UpdatePcaCertificateResponse
     */
    public function updatePcaCertificateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->aliasName) {
            @$query['AliasName'] = $request->aliasName;
        }

        if (null !== $request->identifier) {
            @$query['Identifier'] = $request->identifier;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->tags) {
            @$query['Tags'] = $request->tags;
        }

        $body = [];
        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdatePcaCertificate',
            'version' => '2020-06-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdatePcaCertificateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the attributes of a certificate.
     *
     * @remarks
     * After a CA certificate is created, it is in the normal issuance state by default. You can call this operation to change the state of the CA certificate from normal issuance to revoked. In the normal issuance state, the CA certificate can be used to issue certificates. In the revoked state, the CA certificate cannot be used to issue certificates, and the certificates issued by this CA certificate also become invalid.
     * Before calling this operation, you must call [CreateRootCACertificate](https://help.aliyun.com/document_detail/465962.html) to create a root CA certificate and call [CreateSubCACertificate](https://help.aliyun.com/document_detail/465959.html) to create a subordinate CA certificate.
     * ## QPS limit
     * The QPS limit for a single user is 10 calls per second. If the limit is exceeded, API calls are throttled, which may affect your business. Make API calls at a reasonable rate.
     *
     * @param request - UpdatePcaCertificateRequest
     *
     * @returns UpdatePcaCertificateResponse
     *
     * @param UpdatePcaCertificateRequest $request
     *
     * @return UpdatePcaCertificateResponse
     */
    public function updatePcaCertificate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updatePcaCertificateWithOptions($request, $runtime);
    }

    /**
     * Uploads PCA certificates to Certificate Management Service.
     *
     * @remarks
     * This operation is typically used to upload PCA certificates to the certificate repository.
     * ## QPS limits
     * The QPS limit per user is 10 calls per second. If this limit is exceeded, API calls are throttled, which may affect your services. Call the operation at a reasonable frequency.
     *
     * @param request - UploadPcaCertToCasRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UploadPcaCertToCasResponse
     *
     * @param UploadPcaCertToCasRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return UploadPcaCertToCasResponse
     */
    public function uploadPcaCertToCasWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ids) {
            @$query['Ids'] = $request->ids;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UploadPcaCertToCas',
            'version' => '2020-06-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UploadPcaCertToCasResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Uploads PCA certificates to Certificate Management Service.
     *
     * @remarks
     * This operation is typically used to upload PCA certificates to the certificate repository.
     * ## QPS limits
     * The QPS limit per user is 10 calls per second. If this limit is exceeded, API calls are throttled, which may affect your services. Call the operation at a reasonable frequency.
     *
     * @param request - UploadPcaCertToCasRequest
     *
     * @returns UploadPcaCertToCasResponse
     *
     * @param UploadPcaCertToCasRequest $request
     *
     * @return UploadPcaCertToCasResponse
     */
    public function uploadPcaCertToCas($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->uploadPcaCertToCasWithOptions($request, $runtime);
    }
}
