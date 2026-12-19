<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\PaiStudio\V20220112\Models\GetQuotaWorkloadDiagnosisResponseBody\diagnosis;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\PaiStudio\V20220112\Models\NodeSnapshot;
use AlibabaCloud\SDK\PaiStudio\V20220112\Models\UnschedulableNodeDetail;

class schedulingDiagnosis extends Model
{
    /**
     * @var string[]
     */
    public $availableNodeNames;

    /**
     * @var int
     */
    public $schedulableNum;

    /**
     * @var int
     */
    public $taskNum;

    /**
     * @var NodeSnapshot[]
     */
    public $totalNodes;

    /**
     * @var UnschedulableNodeDetail[]
     */
    public $unschedulableNodes;
    protected $_name = [
        'availableNodeNames' => 'AvailableNodeNames',
        'schedulableNum' => 'SchedulableNum',
        'taskNum' => 'TaskNum',
        'totalNodes' => 'TotalNodes',
        'unschedulableNodes' => 'UnschedulableNodes',
    ];

    public function validate()
    {
        if (\is_array($this->availableNodeNames)) {
            Model::validateArray($this->availableNodeNames);
        }
        if (\is_array($this->totalNodes)) {
            Model::validateArray($this->totalNodes);
        }
        if (\is_array($this->unschedulableNodes)) {
            Model::validateArray($this->unschedulableNodes);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->availableNodeNames) {
            if (\is_array($this->availableNodeNames)) {
                $res['AvailableNodeNames'] = [];
                $n1 = 0;
                foreach ($this->availableNodeNames as $item1) {
                    $res['AvailableNodeNames'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->schedulableNum) {
            $res['SchedulableNum'] = $this->schedulableNum;
        }

        if (null !== $this->taskNum) {
            $res['TaskNum'] = $this->taskNum;
        }

        if (null !== $this->totalNodes) {
            if (\is_array($this->totalNodes)) {
                $res['TotalNodes'] = [];
                $n1 = 0;
                foreach ($this->totalNodes as $item1) {
                    $res['TotalNodes'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->unschedulableNodes) {
            if (\is_array($this->unschedulableNodes)) {
                $res['UnschedulableNodes'] = [];
                $n1 = 0;
                foreach ($this->unschedulableNodes as $item1) {
                    $res['UnschedulableNodes'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['AvailableNodeNames'])) {
            if (!empty($map['AvailableNodeNames'])) {
                $model->availableNodeNames = [];
                $n1 = 0;
                foreach ($map['AvailableNodeNames'] as $item1) {
                    $model->availableNodeNames[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['SchedulableNum'])) {
            $model->schedulableNum = $map['SchedulableNum'];
        }

        if (isset($map['TaskNum'])) {
            $model->taskNum = $map['TaskNum'];
        }

        if (isset($map['TotalNodes'])) {
            if (!empty($map['TotalNodes'])) {
                $model->totalNodes = [];
                $n1 = 0;
                foreach ($map['TotalNodes'] as $item1) {
                    $model->totalNodes[$n1] = NodeSnapshot::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['UnschedulableNodes'])) {
            if (!empty($map['UnschedulableNodes'])) {
                $model->unschedulableNodes = [];
                $n1 = 0;
                foreach ($map['UnschedulableNodes'] as $item1) {
                    $model->unschedulableNodes[$n1] = UnschedulableNodeDetail::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
