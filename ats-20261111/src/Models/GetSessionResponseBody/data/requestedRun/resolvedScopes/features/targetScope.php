<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionResponseBody\data\requestedRun\resolvedScopes\features;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionResponseBody\data\requestedRun\resolvedScopes\features\targetScope\apis;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionResponseBody\data\requestedRun\resolvedScopes\features\targetScope\scenarios;

class targetScope extends Model
{
    /**
     * @var apis[]
     */
    public $apis;

    /**
     * @var string[]
     */
    public $configIds;

    /**
     * @var scenarios[]
     */
    public $scenarios;

    /**
     * @var string[]
     */
    public $targetIds;
    protected $_name = [
        'apis' => 'Apis',
        'configIds' => 'ConfigIds',
        'scenarios' => 'Scenarios',
        'targetIds' => 'TargetIds',
    ];

    public function validate()
    {
        if (\is_array($this->apis)) {
            Model::validateArray($this->apis);
        }
        if (\is_array($this->configIds)) {
            Model::validateArray($this->configIds);
        }
        if (\is_array($this->scenarios)) {
            Model::validateArray($this->scenarios);
        }
        if (\is_array($this->targetIds)) {
            Model::validateArray($this->targetIds);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->apis) {
            if (\is_array($this->apis)) {
                $res['Apis'] = [];
                $n1 = 0;
                foreach ($this->apis as $item1) {
                    $res['Apis'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->configIds) {
            if (\is_array($this->configIds)) {
                $res['ConfigIds'] = [];
                $n1 = 0;
                foreach ($this->configIds as $item1) {
                    $res['ConfigIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->scenarios) {
            if (\is_array($this->scenarios)) {
                $res['Scenarios'] = [];
                $n1 = 0;
                foreach ($this->scenarios as $item1) {
                    $res['Scenarios'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->targetIds) {
            if (\is_array($this->targetIds)) {
                $res['TargetIds'] = [];
                $n1 = 0;
                foreach ($this->targetIds as $item1) {
                    $res['TargetIds'][$n1] = $item1;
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
        if (isset($map['Apis'])) {
            if (!empty($map['Apis'])) {
                $model->apis = [];
                $n1 = 0;
                foreach ($map['Apis'] as $item1) {
                    $model->apis[$n1] = apis::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['ConfigIds'])) {
            if (!empty($map['ConfigIds'])) {
                $model->configIds = [];
                $n1 = 0;
                foreach ($map['ConfigIds'] as $item1) {
                    $model->configIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['Scenarios'])) {
            if (!empty($map['Scenarios'])) {
                $model->scenarios = [];
                $n1 = 0;
                foreach ($map['Scenarios'] as $item1) {
                    $model->scenarios[$n1] = scenarios::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['TargetIds'])) {
            if (!empty($map['TargetIds'])) {
                $model->targetIds = [];
                $n1 = 0;
                foreach ($map['TargetIds'] as $item1) {
                    $model->targetIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
