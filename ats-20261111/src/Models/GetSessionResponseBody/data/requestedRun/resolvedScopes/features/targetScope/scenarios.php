<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionResponseBody\data\requestedRun\resolvedScopes\features\targetScope;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionResponseBody\data\requestedRun\resolvedScopes\features\targetScope\scenarios\operations;

class scenarios extends Model
{
    /**
     * @var string[]
     */
    public $constraints;

    /**
     * @var string
     */
    public $expected;

    /**
     * @var string
     */
    public $id;

    /**
     * @var string
     */
    public $name;

    /**
     * @var operations[]
     */
    public $operations;

    /**
     * @var string[]
     */
    public $requiredAssertions;
    protected $_name = [
        'constraints' => 'Constraints',
        'expected' => 'Expected',
        'id' => 'Id',
        'name' => 'Name',
        'operations' => 'Operations',
        'requiredAssertions' => 'RequiredAssertions',
    ];

    public function validate()
    {
        if (\is_array($this->constraints)) {
            Model::validateArray($this->constraints);
        }
        if (\is_array($this->operations)) {
            Model::validateArray($this->operations);
        }
        if (\is_array($this->requiredAssertions)) {
            Model::validateArray($this->requiredAssertions);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->constraints) {
            if (\is_array($this->constraints)) {
                $res['Constraints'] = [];
                $n1 = 0;
                foreach ($this->constraints as $item1) {
                    $res['Constraints'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->expected) {
            $res['Expected'] = $this->expected;
        }

        if (null !== $this->id) {
            $res['Id'] = $this->id;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->operations) {
            if (\is_array($this->operations)) {
                $res['Operations'] = [];
                $n1 = 0;
                foreach ($this->operations as $item1) {
                    $res['Operations'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->requiredAssertions) {
            if (\is_array($this->requiredAssertions)) {
                $res['RequiredAssertions'] = [];
                $n1 = 0;
                foreach ($this->requiredAssertions as $item1) {
                    $res['RequiredAssertions'][$n1] = $item1;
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
        if (isset($map['Constraints'])) {
            if (!empty($map['Constraints'])) {
                $model->constraints = [];
                $n1 = 0;
                foreach ($map['Constraints'] as $item1) {
                    $model->constraints[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['Expected'])) {
            $model->expected = $map['Expected'];
        }

        if (isset($map['Id'])) {
            $model->id = $map['Id'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['Operations'])) {
            if (!empty($map['Operations'])) {
                $model->operations = [];
                $n1 = 0;
                foreach ($map['Operations'] as $item1) {
                    $model->operations[$n1] = operations::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['RequiredAssertions'])) {
            if (!empty($map['RequiredAssertions'])) {
                $model->requiredAssertions = [];
                $n1 = 0;
                foreach ($map['RequiredAssertions'] as $item1) {
                    $model->requiredAssertions[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
