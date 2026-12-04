<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models;

use AlibabaCloud\Dara\Model;

class ListTopJobInfoRequest extends Model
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
     * @var string[]
     */
    public $projectList;

    /**
     * @var string[]
     */
    public $quotaNicknameList;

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
        'projectList' => 'projectList',
        'quotaNicknameList' => 'quotaNicknameList',
        'region' => 'region',
        'startTime' => 'startTime',
        'tenantId' => 'tenantId',
        'topN' => 'topN',
        'type' => 'type',
    ];

    public function validate()
    {
        if (\is_array($this->projectList)) {
            Model::validateArray($this->projectList);
        }
        if (\is_array($this->quotaNicknameList)) {
            Model::validateArray($this->quotaNicknameList);
        }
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

        if (null !== $this->projectList) {
            if (\is_array($this->projectList)) {
                $res['projectList'] = [];
                $n1 = 0;
                foreach ($this->projectList as $item1) {
                    $res['projectList'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->quotaNicknameList) {
            if (\is_array($this->quotaNicknameList)) {
                $res['quotaNicknameList'] = [];
                $n1 = 0;
                foreach ($this->quotaNicknameList as $item1) {
                    $res['quotaNicknameList'][$n1] = $item1;
                    ++$n1;
                }
            }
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
            if (!empty($map['projectList'])) {
                $model->projectList = [];
                $n1 = 0;
                foreach ($map['projectList'] as $item1) {
                    $model->projectList[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['quotaNicknameList'])) {
            if (!empty($map['quotaNicknameList'])) {
                $model->quotaNicknameList = [];
                $n1 = 0;
                foreach ($map['quotaNicknameList'] as $item1) {
                    $model->quotaNicknameList[$n1] = $item1;
                    ++$n1;
                }
            }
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
