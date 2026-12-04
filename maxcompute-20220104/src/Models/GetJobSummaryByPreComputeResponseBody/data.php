<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetJobSummaryByPreComputeResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetJobSummaryByPreComputeResponseBody\data\jobSummaryInfoList;

class data extends Model
{
    /**
     * @var jobSummaryInfoList[]
     */
    public $jobSummaryInfoList;
    protected $_name = [
        'jobSummaryInfoList' => 'jobSummaryInfoList',
    ];

    public function validate()
    {
        if (\is_array($this->jobSummaryInfoList)) {
            Model::validateArray($this->jobSummaryInfoList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->jobSummaryInfoList) {
            if (\is_array($this->jobSummaryInfoList)) {
                $res['jobSummaryInfoList'] = [];
                $n1 = 0;
                foreach ($this->jobSummaryInfoList as $item1) {
                    $res['jobSummaryInfoList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['jobSummaryInfoList'])) {
            if (!empty($map['jobSummaryInfoList'])) {
                $model->jobSummaryInfoList = [];
                $n1 = 0;
                foreach ($map['jobSummaryInfoList'] as $item1) {
                    $model->jobSummaryInfoList[$n1] = jobSummaryInfoList::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
