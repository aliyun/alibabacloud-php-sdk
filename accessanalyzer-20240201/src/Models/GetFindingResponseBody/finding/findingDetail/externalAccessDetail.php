<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingResponseBody\finding\findingDetail;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingResponseBody\finding\findingDetail\externalAccessDetail\sources;

class externalAccessDetail extends Model
{
    /**
     * @var string[]
     */
    public $action;

    /**
     * @var string[]
     */
    public $condition;

    /**
     * @var bool
     */
    public $isPublic;

    /**
     * @var string[]
     */
    public $principal;

    /**
     * @var sources[]
     */
    public $sources;
    protected $_name = [
        'action' => 'Action',
        'condition' => 'Condition',
        'isPublic' => 'IsPublic',
        'principal' => 'Principal',
        'sources' => 'Sources',
    ];

    public function validate()
    {
        if (\is_array($this->action)) {
            Model::validateArray($this->action);
        }
        if (\is_array($this->condition)) {
            Model::validateArray($this->condition);
        }
        if (\is_array($this->principal)) {
            Model::validateArray($this->principal);
        }
        if (\is_array($this->sources)) {
            Model::validateArray($this->sources);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->action) {
            if (\is_array($this->action)) {
                $res['Action'] = [];
                $n1 = 0;
                foreach ($this->action as $item1) {
                    $res['Action'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->condition) {
            if (\is_array($this->condition)) {
                $res['Condition'] = [];
                foreach ($this->condition as $key1 => $value1) {
                    $res['Condition'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->isPublic) {
            $res['IsPublic'] = $this->isPublic;
        }

        if (null !== $this->principal) {
            if (\is_array($this->principal)) {
                $res['Principal'] = [];
                foreach ($this->principal as $key1 => $value1) {
                    $res['Principal'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->sources) {
            if (\is_array($this->sources)) {
                $res['Sources'] = [];
                $n1 = 0;
                foreach ($this->sources as $item1) {
                    $res['Sources'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['Action'])) {
            if (!empty($map['Action'])) {
                $model->action = [];
                $n1 = 0;
                foreach ($map['Action'] as $item1) {
                    $model->action[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['Condition'])) {
            if (!empty($map['Condition'])) {
                $model->condition = [];
                foreach ($map['Condition'] as $key1 => $value1) {
                    $model->condition[$key1] = $value1;
                }
            }
        }

        if (isset($map['IsPublic'])) {
            $model->isPublic = $map['IsPublic'];
        }

        if (isset($map['Principal'])) {
            if (!empty($map['Principal'])) {
                $model->principal = [];
                foreach ($map['Principal'] as $key1 => $value1) {
                    $model->principal[$key1] = $value1;
                }
            }
        }

        if (isset($map['Sources'])) {
            if (!empty($map['Sources'])) {
                $model->sources = [];
                $n1 = 0;
                foreach ($map['Sources'] as $item1) {
                    $model->sources[$n1] = sources::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
