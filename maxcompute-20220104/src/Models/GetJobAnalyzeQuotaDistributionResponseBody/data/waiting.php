<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetJobAnalyzeQuotaDistributionResponseBody\data;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetJobAnalyzeQuotaDistributionResponseBody\data\waiting\currentJob;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetJobAnalyzeQuotaDistributionResponseBody\data\waiting\distribution;

class waiting extends Model
{
    /**
     * @var currentJob
     */
    public $currentJob;

    /**
     * @var distribution[]
     */
    public $distribution;

    /**
     * @var int
     */
    public $totalCu;

    /**
     * @var int
     */
    public $totalJobCount;
    protected $_name = [
        'currentJob' => 'currentJob',
        'distribution' => 'distribution',
        'totalCu' => 'totalCu',
        'totalJobCount' => 'totalJobCount',
    ];

    public function validate()
    {
        if (null !== $this->currentJob) {
            $this->currentJob->validate();
        }
        if (\is_array($this->distribution)) {
            Model::validateArray($this->distribution);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->currentJob) {
            $res['currentJob'] = null !== $this->currentJob ? $this->currentJob->toArray($noStream) : $this->currentJob;
        }

        if (null !== $this->distribution) {
            if (\is_array($this->distribution)) {
                $res['distribution'] = [];
                $n1 = 0;
                foreach ($this->distribution as $item1) {
                    $res['distribution'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->totalCu) {
            $res['totalCu'] = $this->totalCu;
        }

        if (null !== $this->totalJobCount) {
            $res['totalJobCount'] = $this->totalJobCount;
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
        if (isset($map['currentJob'])) {
            $model->currentJob = currentJob::fromMap($map['currentJob']);
        }

        if (isset($map['distribution'])) {
            if (!empty($map['distribution'])) {
                $model->distribution = [];
                $n1 = 0;
                foreach ($map['distribution'] as $item1) {
                    $model->distribution[$n1] = distribution::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['totalCu'])) {
            $model->totalCu = $map['totalCu'];
        }

        if (isset($map['totalJobCount'])) {
            $model->totalJobCount = $map['totalJobCount'];
        }

        return $model;
    }
}
