<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetAnalyzedResourceResponseBody;

use AlibabaCloud\Dara\Model;

class resource extends Model
{
    /**
     * @var string[]
     */
    public $actions;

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
     * @var bool
     */
    public $isPublic;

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
     * @var string[]
     */
    public $sourceTypes;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $updatedTime;
    protected $_name = [
        'actions' => 'Actions',
        'analyzedTime' => 'AnalyzedTime',
        'createdTime' => 'CreatedTime',
        'error' => 'Error',
        'isPublic' => 'IsPublic',
        'resourceArn' => 'ResourceArn',
        'resourceOwnerAccount' => 'ResourceOwnerAccount',
        'resourceType' => 'ResourceType',
        'sourceTypes' => 'SourceTypes',
        'status' => 'Status',
        'updatedTime' => 'UpdatedTime',
    ];

    public function validate()
    {
        if (\is_array($this->actions)) {
            Model::validateArray($this->actions);
        }
        if (\is_array($this->sourceTypes)) {
            Model::validateArray($this->sourceTypes);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->actions) {
            if (\is_array($this->actions)) {
                $res['Actions'] = [];
                $n1 = 0;
                foreach ($this->actions as $item1) {
                    $res['Actions'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->analyzedTime) {
            $res['AnalyzedTime'] = $this->analyzedTime;
        }

        if (null !== $this->createdTime) {
            $res['CreatedTime'] = $this->createdTime;
        }

        if (null !== $this->error) {
            $res['Error'] = $this->error;
        }

        if (null !== $this->isPublic) {
            $res['IsPublic'] = $this->isPublic;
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

        if (null !== $this->sourceTypes) {
            if (\is_array($this->sourceTypes)) {
                $res['SourceTypes'] = [];
                $n1 = 0;
                foreach ($this->sourceTypes as $item1) {
                    $res['SourceTypes'][$n1] = $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['Actions'])) {
            if (!empty($map['Actions'])) {
                $model->actions = [];
                $n1 = 0;
                foreach ($map['Actions'] as $item1) {
                    $model->actions[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['AnalyzedTime'])) {
            $model->analyzedTime = $map['AnalyzedTime'];
        }

        if (isset($map['CreatedTime'])) {
            $model->createdTime = $map['CreatedTime'];
        }

        if (isset($map['Error'])) {
            $model->error = $map['Error'];
        }

        if (isset($map['IsPublic'])) {
            $model->isPublic = $map['IsPublic'];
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

        if (isset($map['SourceTypes'])) {
            if (!empty($map['SourceTypes'])) {
                $model->sourceTypes = [];
                $n1 = 0;
                foreach ($map['SourceTypes'] as $item1) {
                    $model->sourceTypes[$n1] = $item1;
                    ++$n1;
                }
            }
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
