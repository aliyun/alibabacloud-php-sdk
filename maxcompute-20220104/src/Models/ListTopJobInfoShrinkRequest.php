<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models;

use AlibabaCloud\Dara\Model;

class ListTopJobInfoShrinkRequest extends Model
{
    /**
     * @var int
     */
    public $endTime;

    /**
     * @var string
     */
    public $jobInfoType;

    /**
     * @var string
     */
    public $projectListShrink;

    /**
     * @var string
     */
    public $quotaNicknameListShrink;

    /**
     * @var string
     */
    public $region;

    /**
     * @var int
     */
    public $startTime;

    /**
     * @var string
     */
    public $tenantId;

    /**
     * @var int
     */
    public $topN;

    /**
     * @var string
     */
    public $type;
    protected $_name = [
        'endTime' => 'endTime',
        'jobInfoType' => 'jobInfoType',
        'projectListShrink' => 'projectList',
        'quotaNicknameListShrink' => 'quotaNicknameList',
        'region' => 'region',
        'startTime' => 'startTime',
        'tenantId' => 'tenantId',
        'topN' => 'topN',
        'type' => 'type',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->endTime) {
            $res['endTime'] = $this->endTime;
        }

        if (null !== $this->jobInfoType) {
            $res['jobInfoType'] = $this->jobInfoType;
        }

        if (null !== $this->projectListShrink) {
            $res['projectList'] = $this->projectListShrink;
        }

        if (null !== $this->quotaNicknameListShrink) {
            $res['quotaNicknameList'] = $this->quotaNicknameListShrink;
        }

        if (null !== $this->region) {
            $res['region'] = $this->region;
        }

        if (null !== $this->startTime) {
            $res['startTime'] = $this->startTime;
        }

        if (null !== $this->tenantId) {
            $res['tenantId'] = $this->tenantId;
        }

        if (null !== $this->topN) {
            $res['topN'] = $this->topN;
        }

        if (null !== $this->type) {
            $res['type'] = $this->type;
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
        if (isset($map['endTime'])) {
            $model->endTime = $map['endTime'];
        }

        if (isset($map['jobInfoType'])) {
            $model->jobInfoType = $map['jobInfoType'];
        }

        if (isset($map['projectList'])) {
            $model->projectListShrink = $map['projectList'];
        }

        if (isset($map['quotaNicknameList'])) {
            $model->quotaNicknameListShrink = $map['quotaNicknameList'];
        }

        if (isset($map['region'])) {
            $model->region = $map['region'];
        }

        if (isset($map['startTime'])) {
            $model->startTime = $map['startTime'];
        }

        if (isset($map['tenantId'])) {
            $model->tenantId = $map['tenantId'];
        }

        if (isset($map['topN'])) {
            $model->topN = $map['topN'];
        }

        if (isset($map['type'])) {
            $model->type = $map['type'];
        }

        return $model;
    }
}
