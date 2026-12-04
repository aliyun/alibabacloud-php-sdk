<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetJobAnalyzeQuotaDistributionResponseBody\data\waiting;

use AlibabaCloud\Dara\Model;

class distribution extends Model
{
    /**
     * @var int
     */
    public $cu;

    /**
     * @var int
     */
    public $jobCount;

    /**
     * @var float
     */
    public $percent;

    /**
     * @var int
     */
    public $priority;
    protected $_name = [
        'cu' => 'cu',
        'jobCount' => 'jobCount',
        'percent' => 'percent',
        'priority' => 'priority',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->cu) {
            $res['cu'] = $this->cu;
        }

        if (null !== $this->jobCount) {
            $res['jobCount'] = $this->jobCount;
        }

        if (null !== $this->percent) {
            $res['percent'] = $this->percent;
        }

        if (null !== $this->priority) {
            $res['priority'] = $this->priority;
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
        if (isset($map['cu'])) {
            $model->cu = $map['cu'];
        }

        if (isset($map['jobCount'])) {
            $model->jobCount = $map['jobCount'];
        }

        if (isset($map['percent'])) {
            $model->percent = $map['percent'];
        }

        if (isset($map['priority'])) {
            $model->priority = $map['priority'];
        }

        return $model;
    }
}
