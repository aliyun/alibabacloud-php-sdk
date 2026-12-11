<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cas\V20200407\Models\ListUploadInstancesResponseBody;

use AlibabaCloud\Dara\Model;

class instanceList extends Model
{
    /**
     * @var string
     */
    public $algorithm;

    /**
     * @var string
     */
    public $allDomain;

    /**
     * @var string
     */
    public $brand;

    /**
     * @var int
     */
    public $certificateId;

    /**
     * @var string
     */
    public $certificateName;

    /**
     * @var string
     */
    public $certificateStatus;

    /**
     * @var string
     */
    public $domain;

    /**
     * @var string
     */
    public $instanceId;

    /**
     * @var string
     */
    public $issuer;

    /**
     * @var int
     */
    public $keySize;

    /**
     * @var string
     */
    public $name;

    /**
     * @var int
     */
    public $notAfter;

    /**
     * @var int
     */
    public $notBefore;

    /**
     * @var string
     */
    public $resourceGroupId;

    /**
     * @var string
     */
    public $sans;

    /**
     * @var string
     */
    public $status;

    /**
     * @var int
     */
    public $trusteeFlag;

    /**
     * @var int
     */
    public $updatedCount;

    /**
     * @var int
     */
    public $uploadInstanceId;
    protected $_name = [
        'algorithm' => 'Algorithm',
        'allDomain' => 'AllDomain',
        'brand' => 'Brand',
        'certificateId' => 'CertificateId',
        'certificateName' => 'CertificateName',
        'certificateStatus' => 'CertificateStatus',
        'domain' => 'Domain',
        'instanceId' => 'InstanceId',
        'issuer' => 'Issuer',
        'keySize' => 'KeySize',
        'name' => 'Name',
        'notAfter' => 'NotAfter',
        'notBefore' => 'NotBefore',
        'resourceGroupId' => 'ResourceGroupId',
        'sans' => 'Sans',
        'status' => 'Status',
        'trusteeFlag' => 'TrusteeFlag',
        'updatedCount' => 'UpdatedCount',
        'uploadInstanceId' => 'UploadInstanceId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->algorithm) {
            $res['Algorithm'] = $this->algorithm;
        }

        if (null !== $this->allDomain) {
            $res['AllDomain'] = $this->allDomain;
        }

        if (null !== $this->brand) {
            $res['Brand'] = $this->brand;
        }

        if (null !== $this->certificateId) {
            $res['CertificateId'] = $this->certificateId;
        }

        if (null !== $this->certificateName) {
            $res['CertificateName'] = $this->certificateName;
        }

        if (null !== $this->certificateStatus) {
            $res['CertificateStatus'] = $this->certificateStatus;
        }

        if (null !== $this->domain) {
            $res['Domain'] = $this->domain;
        }

        if (null !== $this->instanceId) {
            $res['InstanceId'] = $this->instanceId;
        }

        if (null !== $this->issuer) {
            $res['Issuer'] = $this->issuer;
        }

        if (null !== $this->keySize) {
            $res['KeySize'] = $this->keySize;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->notAfter) {
            $res['NotAfter'] = $this->notAfter;
        }

        if (null !== $this->notBefore) {
            $res['NotBefore'] = $this->notBefore;
        }

        if (null !== $this->resourceGroupId) {
            $res['ResourceGroupId'] = $this->resourceGroupId;
        }

        if (null !== $this->sans) {
            $res['Sans'] = $this->sans;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->trusteeFlag) {
            $res['TrusteeFlag'] = $this->trusteeFlag;
        }

        if (null !== $this->updatedCount) {
            $res['UpdatedCount'] = $this->updatedCount;
        }

        if (null !== $this->uploadInstanceId) {
            $res['UploadInstanceId'] = $this->uploadInstanceId;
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

        if (isset($map['AllDomain'])) {
            $model->allDomain = $map['AllDomain'];
        }

        if (isset($map['Brand'])) {
            $model->brand = $map['Brand'];
        }

        if (isset($map['CertificateId'])) {
            $model->certificateId = $map['CertificateId'];
        }

        if (isset($map['CertificateName'])) {
            $model->certificateName = $map['CertificateName'];
        }

        if (isset($map['CertificateStatus'])) {
            $model->certificateStatus = $map['CertificateStatus'];
        }

        if (isset($map['Domain'])) {
            $model->domain = $map['Domain'];
        }

        if (isset($map['InstanceId'])) {
            $model->instanceId = $map['InstanceId'];
        }

        if (isset($map['Issuer'])) {
            $model->issuer = $map['Issuer'];
        }

        if (isset($map['KeySize'])) {
            $model->keySize = $map['KeySize'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['NotAfter'])) {
            $model->notAfter = $map['NotAfter'];
        }

        if (isset($map['NotBefore'])) {
            $model->notBefore = $map['NotBefore'];
        }

        if (isset($map['ResourceGroupId'])) {
            $model->resourceGroupId = $map['ResourceGroupId'];
        }

        if (isset($map['Sans'])) {
            $model->sans = $map['Sans'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['TrusteeFlag'])) {
            $model->trusteeFlag = $map['TrusteeFlag'];
        }

        if (isset($map['UpdatedCount'])) {
            $model->updatedCount = $map['UpdatedCount'];
        }

        if (isset($map['UploadInstanceId'])) {
            $model->uploadInstanceId = $map['UploadInstanceId'];
        }

        return $model;
    }
}
