<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListTopJobInfoResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListTopJobInfoResponseBody\data\topJobInfoList;

class data extends Model
{
    /**
     * @var string
     */
    public $jobInfoType;

    /**
     * @var string
     */
    public $metric;

    /**
     * @var topJobInfoList[]
     */
    public $topJobInfoList;

    /**
     * @var string
     */
    public $type;
    protected $_name = [
        'jobInfoType' => 'jobInfoType',
        'metric' => 'metric',
        'topJobInfoList' => 'topJobInfoList',
        'type' => 'type',
    ];

    public function validate()
    {
        if (\is_array($this->topJobInfoList)) {
            Model::validateArray($this->topJobInfoList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->jobInfoType) {
            $res['jobInfoType'] = $this->jobInfoType;
        }

        if (null !== $this->metric) {
            $res['metric'] = $this->metric;
        }

        if (null !== $this->topJobInfoList) {
            if (\is_array($this->topJobInfoList)) {
                $res['topJobInfoList'] = [];
                $n1 = 0;
                foreach ($this->topJobInfoList as $item1) {
                    $res['topJobInfoList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['jobInfoType'])) {
            $model->jobInfoType = $map['jobInfoType'];
        }

        if (isset($map['metric'])) {
            $model->metric = $map['metric'];
        }

        if (isset($map['topJobInfoList'])) {
            if (!empty($map['topJobInfoList'])) {
                $model->topJobInfoList = [];
                $n1 = 0;
                foreach ($map['topJobInfoList'] as $item1) {
                    $model->topJobInfoList[$n1] = topJobInfoList::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['type'])) {
            $model->type = $map['type'];
        }

        return $model;
    }
}
