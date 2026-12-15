<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingResponseBody\finding\findingDetail;

class finding extends Model
{
    /**
     * @var string
     */
    public $analyzedTime;

    /**
     * @var string
     */
    public $createdTime;

    /**
     * @var string
     */
    public $error;

    /**
     * @var findingDetail
     */
    public $findingDetail;

    /**
     * @var string
     */
    public $findingType;

    /**
     * @var string
     */
    public $id;

    /**
     * @var string
     */
    public $resourceArn;

    /**
     * @var string
     */
    public $resourceOwnerAccount;

    /**
     * @var string
     */
    public $resourceType;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $updatedTime;
    protected $_name = [
        'analyzedTime' => 'AnalyzedTime',
        'createdTime' => 'CreatedTime',
        'error' => 'Error',
        'findingDetail' => 'FindingDetail',
        'findingType' => 'FindingType',
        'id' => 'Id',
        'resourceArn' => 'ResourceArn',
        'resourceOwnerAccount' => 'ResourceOwnerAccount',
        'resourceType' => 'ResourceType',
        'status' => 'Status',
        'updatedTime' => 'UpdatedTime',
    ];

    public function validate()
    {
        if (null !== $this->findingDetail) {
            $this->findingDetail->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->analyzedTime) {
            $res['AnalyzedTime'] = $this->analyzedTime;
        }

        if (null !== $this->createdTime) {
            $res['CreatedTime'] = $this->createdTime;
        }

        if (null !== $this->error) {
            $res['Error'] = $this->error;
        }

        if (null !== $this->findingDetail) {
            $res['FindingDetail'] = null !== $this->findingDetail ? $this->findingDetail->toArray($noStream) : $this->findingDetail;
        }

        if (null !== $this->findingType) {
            $res['FindingType'] = $this->findingType;
        }

        if (null !== $this->id) {
            $res['Id'] = $this->id;
        }

        if (null !== $this->resourceArn) {
            $res['ResourceArn'] = $this->resourceArn;
        }

        if (null !== $this->resourceOwnerAccount) {
            $res['ResourceOwnerAccount'] = $this->resourceOwnerAccount;
        }

        if (null !== $this->resourceType) {
            $res['ResourceType'] = $this->resourceType;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->updatedTime) {
            $res['UpdatedTime'] = $this->updatedTime;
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
        if (isset($map['AnalyzedTime'])) {
            $model->analyzedTime = $map['AnalyzedTime'];
        }

        if (isset($map['CreatedTime'])) {
            $model->createdTime = $map['CreatedTime'];
        }

        if (isset($map['Error'])) {
            $model->error = $map['Error'];
        }

        if (isset($map['FindingDetail'])) {
            $model->findingDetail = findingDetail::fromMap($map['FindingDetail']);
        }

        if (isset($map['FindingType'])) {
            $model->findingType = $map['FindingType'];
        }

        if (isset($map['Id'])) {
            $model->id = $map['Id'];
        }

        if (isset($map['ResourceArn'])) {
            $model->resourceArn = $map['ResourceArn'];
        }

        if (isset($map['ResourceOwnerAccount'])) {
            $model->resourceOwnerAccount = $map['ResourceOwnerAccount'];
        }

        if (isset($map['ResourceType'])) {
            $model->resourceType = $map['ResourceType'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['UpdatedTime'])) {
            $model->updatedTime = $map['UpdatedTime'];
        }

        return $model;
    }
}
