<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models\ListDiscoveryAssetsResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Sas\V20181203\Models\ListDiscoveryAssetsResponseBody\discoveryAssets\assetInfo;
use AlibabaCloud\SDK\Sas\V20181203\Models\ListDiscoveryAssetsResponseBody\discoveryAssets\tagList;

class discoveryAssets extends Model
{
    /**
     * @var string
     */
    public $algorithm;

    /**
     * @var string[]
     */
    public $applicationList;

    /**
     * @var int
     */
    public $assetCount;

    /**
     * @var string
     */
    public $assetDetail;

    /**
     * @var assetInfo
     */
    public $assetInfo;

    /**
     * @var string
     */
    public $brand;

    /**
     * @var string
     */
    public $certType;

    /**
     * @var string
     */
    public $certVersion;

    /**
     * @var string
     */
    public $country;

    /**
     * @var int
     */
    public $createTime;

    /**
     * @var string
     */
    public $dns;

    /**
     * @var string
     */
    public $domain;

    /**
     * @var string
     */
    public $domainStatus;

    /**
     * @var int
     */
    public $expireTime;

    /**
     * @var string
     */
    public $ISP;

    /**
     * @var int
     */
    public $id;

    /**
     * @var string
     */
    public $ipAddress;

    /**
     * @var string
     */
    public $issuer;

    /**
     * @var string
     */
    public $licenseStatus;

    /**
     * @var string
     */
    public $ownerDepartment;

    /**
     * @var string
     */
    public $port;

    /**
     * @var int
     */
    public $portCount;

    /**
     * @var string
     */
    public $product;

    /**
     * @var string
     */
    public $protocol;

    /**
     * @var string
     */
    public $reg;

    /**
     * @var string[]
     */
    public $relatedDomain;

    /**
     * @var string[]
     */
    public $relatedIP;

    /**
     * @var string
     */
    public $resourceId;

    /**
     * @var string
     */
    public $resourceName;

    /**
     * @var string
     */
    public $rootDomain;

    /**
     * @var string
     */
    public $serialNumber;

    /**
     * @var string
     */
    public $service;

    /**
     * @var string
     */
    public $source;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $subDomain;

    /**
     * @var tagList[]
     */
    public $tagList;

    /**
     * @var string
     */
    public $webName;

    /**
     * @var string
     */
    public $webUrl;

    /**
     * @var string
     */
    public $webVersion;
    protected $_name = [
        'algorithm' => 'Algorithm',
        'applicationList' => 'ApplicationList',
        'assetCount' => 'AssetCount',
        'assetDetail' => 'AssetDetail',
        'assetInfo' => 'AssetInfo',
        'brand' => 'Brand',
        'certType' => 'CertType',
        'certVersion' => 'CertVersion',
        'country' => 'Country',
        'createTime' => 'CreateTime',
        'dns' => 'Dns',
        'domain' => 'Domain',
        'domainStatus' => 'DomainStatus',
        'expireTime' => 'ExpireTime',
        'ISP' => 'ISP',
        'id' => 'Id',
        'ipAddress' => 'IpAddress',
        'issuer' => 'Issuer',
        'licenseStatus' => 'LicenseStatus',
        'ownerDepartment' => 'OwnerDepartment',
        'port' => 'Port',
        'portCount' => 'PortCount',
        'product' => 'Product',
        'protocol' => 'Protocol',
        'reg' => 'Reg',
        'relatedDomain' => 'RelatedDomain',
        'relatedIP' => 'RelatedIP',
        'resourceId' => 'ResourceId',
        'resourceName' => 'ResourceName',
        'rootDomain' => 'RootDomain',
        'serialNumber' => 'SerialNumber',
        'service' => 'Service',
        'source' => 'Source',
        'status' => 'Status',
        'subDomain' => 'SubDomain',
        'tagList' => 'TagList',
        'webName' => 'WebName',
        'webUrl' => 'WebUrl',
        'webVersion' => 'WebVersion',
    ];

    public function validate()
    {
        if (\is_array($this->applicationList)) {
            Model::validateArray($this->applicationList);
        }
        if (null !== $this->assetInfo) {
            $this->assetInfo->validate();
        }
        if (\is_array($this->relatedDomain)) {
            Model::validateArray($this->relatedDomain);
        }
        if (\is_array($this->relatedIP)) {
            Model::validateArray($this->relatedIP);
        }
        if (\is_array($this->tagList)) {
            Model::validateArray($this->tagList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->algorithm) {
            $res['Algorithm'] = $this->algorithm;
        }

        if (null !== $this->applicationList) {
            if (\is_array($this->applicationList)) {
                $res['ApplicationList'] = [];
                $n1 = 0;
                foreach ($this->applicationList as $item1) {
                    $res['ApplicationList'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->assetCount) {
            $res['AssetCount'] = $this->assetCount;
        }

        if (null !== $this->assetDetail) {
            $res['AssetDetail'] = $this->assetDetail;
        }

        if (null !== $this->assetInfo) {
            $res['AssetInfo'] = null !== $this->assetInfo ? $this->assetInfo->toArray($noStream) : $this->assetInfo;
        }

        if (null !== $this->brand) {
            $res['Brand'] = $this->brand;
        }

        if (null !== $this->certType) {
            $res['CertType'] = $this->certType;
        }

        if (null !== $this->certVersion) {
            $res['CertVersion'] = $this->certVersion;
        }

        if (null !== $this->country) {
            $res['Country'] = $this->country;
        }

        if (null !== $this->createTime) {
            $res['CreateTime'] = $this->createTime;
        }

        if (null !== $this->dns) {
            $res['Dns'] = $this->dns;
        }

        if (null !== $this->domain) {
            $res['Domain'] = $this->domain;
        }

        if (null !== $this->domainStatus) {
            $res['DomainStatus'] = $this->domainStatus;
        }

        if (null !== $this->expireTime) {
            $res['ExpireTime'] = $this->expireTime;
        }

        if (null !== $this->ISP) {
            $res['ISP'] = $this->ISP;
        }

        if (null !== $this->id) {
            $res['Id'] = $this->id;
        }

        if (null !== $this->ipAddress) {
            $res['IpAddress'] = $this->ipAddress;
        }

        if (null !== $this->issuer) {
            $res['Issuer'] = $this->issuer;
        }

        if (null !== $this->licenseStatus) {
            $res['LicenseStatus'] = $this->licenseStatus;
        }

        if (null !== $this->ownerDepartment) {
            $res['OwnerDepartment'] = $this->ownerDepartment;
        }

        if (null !== $this->port) {
            $res['Port'] = $this->port;
        }

        if (null !== $this->portCount) {
            $res['PortCount'] = $this->portCount;
        }

        if (null !== $this->product) {
            $res['Product'] = $this->product;
        }

        if (null !== $this->protocol) {
            $res['Protocol'] = $this->protocol;
        }

        if (null !== $this->reg) {
            $res['Reg'] = $this->reg;
        }

        if (null !== $this->relatedDomain) {
            if (\is_array($this->relatedDomain)) {
                $res['RelatedDomain'] = [];
                $n1 = 0;
                foreach ($this->relatedDomain as $item1) {
                    $res['RelatedDomain'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->relatedIP) {
            if (\is_array($this->relatedIP)) {
                $res['RelatedIP'] = [];
                $n1 = 0;
                foreach ($this->relatedIP as $item1) {
                    $res['RelatedIP'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->resourceId) {
            $res['ResourceId'] = $this->resourceId;
        }

        if (null !== $this->resourceName) {
            $res['ResourceName'] = $this->resourceName;
        }

        if (null !== $this->rootDomain) {
            $res['RootDomain'] = $this->rootDomain;
        }

        if (null !== $this->serialNumber) {
            $res['SerialNumber'] = $this->serialNumber;
        }

        if (null !== $this->service) {
            $res['Service'] = $this->service;
        }

        if (null !== $this->source) {
            $res['Source'] = $this->source;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->subDomain) {
            $res['SubDomain'] = $this->subDomain;
        }

        if (null !== $this->tagList) {
            if (\is_array($this->tagList)) {
                $res['TagList'] = [];
                $n1 = 0;
                foreach ($this->tagList as $item1) {
                    $res['TagList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->webName) {
            $res['WebName'] = $this->webName;
        }

        if (null !== $this->webUrl) {
            $res['WebUrl'] = $this->webUrl;
        }

        if (null !== $this->webVersion) {
            $res['WebVersion'] = $this->webVersion;
        }

        return $res;
    }

    public function toMap($noStream = false)
    {
        return $this->toArray($noStream);
    }

    public static function fromMap($map = [])
    {
        $model = new self();
        if (isset($map['Algorithm'])) {
            $model->algorithm = $map['Algorithm'];
        }

        if (isset($map['ApplicationList'])) {
            if (!empty($map['ApplicationList'])) {
                $model->applicationList = [];
                $n1 = 0;
                foreach ($map['ApplicationList'] as $item1) {
                    $model->applicationList[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['AssetCount'])) {
            $model->assetCount = $map['AssetCount'];
        }

        if (isset($map['AssetDetail'])) {
            $model->assetDetail = $map['AssetDetail'];
        }

        if (isset($map['AssetInfo'])) {
            $model->assetInfo = assetInfo::fromMap($map['AssetInfo']);
        }

        if (isset($map['Brand'])) {
            $model->brand = $map['Brand'];
        }

        if (isset($map['CertType'])) {
            $model->certType = $map['CertType'];
        }

        if (isset($map['CertVersion'])) {
            $model->certVersion = $map['CertVersion'];
        }

        if (isset($map['Country'])) {
            $model->country = $map['Country'];
        }

        if (isset($map['CreateTime'])) {
            $model->createTime = $map['CreateTime'];
        }

        if (isset($map['Dns'])) {
            $model->dns = $map['Dns'];
        }

        if (isset($map['Domain'])) {
            $model->domain = $map['Domain'];
        }

        if (isset($map['DomainStatus'])) {
            $model->domainStatus = $map['DomainStatus'];
        }

        if (isset($map['ExpireTime'])) {
            $model->expireTime = $map['ExpireTime'];
        }

        if (isset($map['ISP'])) {
            $model->ISP = $map['ISP'];
        }

        if (isset($map['Id'])) {
            $model->id = $map['Id'];
        }

        if (isset($map['IpAddress'])) {
            $model->ipAddress = $map['IpAddress'];
        }

        if (isset($map['Issuer'])) {
            $model->issuer = $map['Issuer'];
        }

        if (isset($map['LicenseStatus'])) {
            $model->licenseStatus = $map['LicenseStatus'];
        }

        if (isset($map['OwnerDepartment'])) {
            $model->ownerDepartment = $map['OwnerDepartment'];
        }

        if (isset($map['Port'])) {
            $model->port = $map['Port'];
        }

        if (isset($map['PortCount'])) {
            $model->portCount = $map['PortCount'];
        }

        if (isset($map['Product'])) {
            $model->product = $map['Product'];
        }

        if (isset($map['Protocol'])) {
            $model->protocol = $map['Protocol'];
        }

        if (isset($map['Reg'])) {
            $model->reg = $map['Reg'];
        }

        if (isset($map['RelatedDomain'])) {
            if (!empty($map['RelatedDomain'])) {
                $model->relatedDomain = [];
                $n1 = 0;
                foreach ($map['RelatedDomain'] as $item1) {
                    $model->relatedDomain[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['RelatedIP'])) {
            if (!empty($map['RelatedIP'])) {
                $model->relatedIP = [];
                $n1 = 0;
                foreach ($map['RelatedIP'] as $item1) {
                    $model->relatedIP[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['ResourceId'])) {
            $model->resourceId = $map['ResourceId'];
        }

        if (isset($map['ResourceName'])) {
            $model->resourceName = $map['ResourceName'];
        }

        if (isset($map['RootDomain'])) {
            $model->rootDomain = $map['RootDomain'];
        }

        if (isset($map['SerialNumber'])) {
            $model->serialNumber = $map['SerialNumber'];
        }

        if (isset($map['Service'])) {
            $model->service = $map['Service'];
        }

        if (isset($map['Source'])) {
            $model->source = $map['Source'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['SubDomain'])) {
            $model->subDomain = $map['SubDomain'];
        }

        if (isset($map['TagList'])) {
            if (!empty($map['TagList'])) {
                $model->tagList = [];
                $n1 = 0;
                foreach ($map['TagList'] as $item1) {
                    $model->tagList[$n1] = tagList::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['WebName'])) {
            $model->webName = $map['WebName'];
        }

        if (isset($map['WebUrl'])) {
            $model->webUrl = $map['WebUrl'];
        }

        if (isset($map['WebVersion'])) {
            $model->webVersion = $map['WebVersion'];
        }

        return $model;
    }
}
