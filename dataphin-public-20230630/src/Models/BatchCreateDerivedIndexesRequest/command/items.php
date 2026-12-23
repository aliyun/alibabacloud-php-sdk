<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\BatchCreateDerivedIndexesRequest\command;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\BatchCreateDerivedIndexesRequest\command\items\parents;

class items extends Model
{
    /**
     * @var int
     */
    public $atomicIndexId;

    /**
     * @var string
     */
    public $description;

    /**
     * @var string
     */
    public $displayName;

    /**
     * @var string
     */
    public $metricDefinition;

    /**
     * @var string
     */
    public $name;

    /**
     * @var parents[]
     */
    public $parents;

    /**
     * @var int
     */
    public $statPeriodId;
    protected $_name = [
        'atomicIndexId' => 'AtomicIndexId',
        'description' => 'Description',
        'displayName' => 'DisplayName',
        'metricDefinition' => 'MetricDefinition',
        'name' => 'Name',
        'parents' => 'Parents',
        'statPeriodId' => 'StatPeriodId',
    ];

    public function validate()
    {
        if (\is_array($this->parents)) {
            Model::validateArray($this->parents);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->atomicIndexId) {
            $res['AtomicIndexId'] = $this->atomicIndexId;
        }

        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->displayName) {
            $res['DisplayName'] = $this->displayName;
        }

        if (null !== $this->metricDefinition) {
            $res['MetricDefinition'] = $this->metricDefinition;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->parents) {
            if (\is_array($this->parents)) {
                $res['Parents'] = [];
                $n1 = 0;
                foreach ($this->parents as $item1) {
                    $res['Parents'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->statPeriodId) {
            $res['StatPeriodId'] = $this->statPeriodId;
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
        if (isset($map['AtomicIndexId'])) {
            $model->atomicIndexId = $map['AtomicIndexId'];
        }

        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['DisplayName'])) {
            $model->displayName = $map['DisplayName'];
        }

        if (isset($map['MetricDefinition'])) {
            $model->metricDefinition = $map['MetricDefinition'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['Parents'])) {
            if (!empty($map['Parents'])) {
                $model->parents = [];
                $n1 = 0;
                foreach ($map['Parents'] as $item1) {
                    $model->parents[$n1] = parents::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['StatPeriodId'])) {
            $model->statPeriodId = $map['StatPeriodId'];
        }

        return $model;
    }
}
