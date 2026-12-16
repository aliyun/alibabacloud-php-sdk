<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataworkspublic\V20240518\Models\ListAgentModelsResponseBody\models;

use AlibabaCloud\Dara\Model;

class reasoning extends Model
{
    /**
     * @var bool
     */
    public $canDisable;

    /**
     * @var string
     */
    public $defaultEffort;

    /**
     * @var string[]
     */
    public $efforts;

    /**
     * @var string
     */
    public $status;

    /**
     * @var bool
     */
    public $supported;
    protected $_name = [
        'canDisable' => 'CanDisable',
        'defaultEffort' => 'DefaultEffort',
        'efforts' => 'Efforts',
        'status' => 'Status',
        'supported' => 'Supported',
    ];

    public function validate()
    {
        if (\is_array($this->efforts)) {
            Model::validateArray($this->efforts);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->canDisable) {
            $res['CanDisable'] = $this->canDisable;
        }

        if (null !== $this->defaultEffort) {
            $res['DefaultEffort'] = $this->defaultEffort;
        }

        if (null !== $this->efforts) {
            if (\is_array($this->efforts)) {
                $res['Efforts'] = [];
                $n1 = 0;
                foreach ($this->efforts as $item1) {
                    $res['Efforts'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->supported) {
            $res['Supported'] = $this->supported;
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
        if (isset($map['CanDisable'])) {
            $model->canDisable = $map['CanDisable'];
        }

        if (isset($map['DefaultEffort'])) {
            $model->defaultEffort = $map['DefaultEffort'];
        }

        if (isset($map['Efforts'])) {
            if (!empty($map['Efforts'])) {
                $model->efforts = [];
                $n1 = 0;
                foreach ($map['Efforts'] as $item1) {
                    $model->efforts[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['Supported'])) {
            $model->supported = $map['Supported'];
        }

        return $model;
    }
}
