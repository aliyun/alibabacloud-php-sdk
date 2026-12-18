<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentCore\V20260804\Models\ListMemoryStoresResponseBody\items\source;

use AlibabaCloud\Dara\Model;

class resource extends Model
{
    /**
     * @var string[]
     */
    public $agentIds;

    /**
     * @var string[]
     */
    public $agentNames;

    /**
     * @var string
     */
    public $agentSpace;

    /**
     * @var string
     */
    public $beginTime;

    /**
     * @var int
     */
    public $minStepCount;

    /**
     * @var string[]
     */
    public $serviceNames;
    protected $_name = [
        'agentIds' => 'agentIds',
        'agentNames' => 'agentNames',
        'agentSpace' => 'agentSpace',
        'beginTime' => 'beginTime',
        'minStepCount' => 'minStepCount',
        'serviceNames' => 'serviceNames',
    ];

    public function validate()
    {
        if (\is_array($this->agentIds)) {
            Model::validateArray($this->agentIds);
        }
        if (\is_array($this->agentNames)) {
            Model::validateArray($this->agentNames);
        }
        if (\is_array($this->serviceNames)) {
            Model::validateArray($this->serviceNames);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->agentIds) {
            if (\is_array($this->agentIds)) {
                $res['agentIds'] = [];
                $n1 = 0;
                foreach ($this->agentIds as $item1) {
                    $res['agentIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->agentNames) {
            if (\is_array($this->agentNames)) {
                $res['agentNames'] = [];
                $n1 = 0;
                foreach ($this->agentNames as $item1) {
                    $res['agentNames'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->agentSpace) {
            $res['agentSpace'] = $this->agentSpace;
        }

        if (null !== $this->beginTime) {
            $res['beginTime'] = $this->beginTime;
        }

        if (null !== $this->minStepCount) {
            $res['minStepCount'] = $this->minStepCount;
        }

        if (null !== $this->serviceNames) {
            if (\is_array($this->serviceNames)) {
                $res['serviceNames'] = [];
                $n1 = 0;
                foreach ($this->serviceNames as $item1) {
                    $res['serviceNames'][$n1] = $item1;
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
        if (isset($map['agentIds'])) {
            if (!empty($map['agentIds'])) {
                $model->agentIds = [];
                $n1 = 0;
                foreach ($map['agentIds'] as $item1) {
                    $model->agentIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['agentNames'])) {
            if (!empty($map['agentNames'])) {
                $model->agentNames = [];
                $n1 = 0;
                foreach ($map['agentNames'] as $item1) {
                    $model->agentNames[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['agentSpace'])) {
            $model->agentSpace = $map['agentSpace'];
        }

        if (isset($map['beginTime'])) {
            $model->beginTime = $map['beginTime'];
        }

        if (isset($map['minStepCount'])) {
            $model->minStepCount = $map['minStepCount'];
        }

        if (isset($map['serviceNames'])) {
            if (!empty($map['serviceNames'])) {
                $model->serviceNames = [];
                $n1 = 0;
                foreach ($map['serviceNames'] as $item1) {
                    $model->serviceNames[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
