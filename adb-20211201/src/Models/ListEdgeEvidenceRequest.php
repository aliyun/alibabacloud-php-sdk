<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Adb\V20211201\Models;

use AlibabaCloud\Dara\Model;

class ListEdgeEvidenceRequest extends Model
{
    /**
     * @var string
     */
    public $afterProcessId;

    /**
     * @var string
     */
    public $DBClusterId;

    /**
     * @var int
     */
    public $pageSize;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var string
     */
    public $sourceObjectName;

    /**
     * @var string
     */
    public $targetObjectName;
    protected $_name = [
        'afterProcessId' => 'AfterProcessId',
        'DBClusterId' => 'DBClusterId',
        'pageSize' => 'PageSize',
        'regionId' => 'RegionId',
        'sourceObjectName' => 'SourceObjectName',
        'targetObjectName' => 'TargetObjectName',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->afterProcessId) {
            $res['AfterProcessId'] = $this->afterProcessId;
        }

        if (null !== $this->DBClusterId) {
            $res['DBClusterId'] = $this->DBClusterId;
        }

        if (null !== $this->pageSize) {
            $res['PageSize'] = $this->pageSize;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->sourceObjectName) {
            $res['SourceObjectName'] = $this->sourceObjectName;
        }

        if (null !== $this->targetObjectName) {
            $res['TargetObjectName'] = $this->targetObjectName;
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
        if (isset($map['AfterProcessId'])) {
            $model->afterProcessId = $map['AfterProcessId'];
        }

        if (isset($map['DBClusterId'])) {
            $model->DBClusterId = $map['DBClusterId'];
        }

        if (isset($map['PageSize'])) {
            $model->pageSize = $map['PageSize'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['SourceObjectName'])) {
            $model->sourceObjectName = $map['SourceObjectName'];
        }

        if (isset($map['TargetObjectName'])) {
            $model->targetObjectName = $map['TargetObjectName'];
        }

        return $model;
    }
}
