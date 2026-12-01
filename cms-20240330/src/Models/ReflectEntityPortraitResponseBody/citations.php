<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models\ReflectEntityPortraitResponseBody;

use AlibabaCloud\Dara\Model;

class citations extends Model
{
    /**
     * @var string[]
     */
    public $directiveNames;

    /**
     * @var string[]
     */
    public $memoryIds;

    /**
     * @var string[]
     */
    public $mentalModelIds;
    protected $_name = [
        'directiveNames' => 'directiveNames',
        'memoryIds' => 'memoryIds',
        'mentalModelIds' => 'mentalModelIds',
    ];

    public function validate()
    {
        if (\is_array($this->directiveNames)) {
            Model::validateArray($this->directiveNames);
        }
        if (\is_array($this->memoryIds)) {
            Model::validateArray($this->memoryIds);
        }
        if (\is_array($this->mentalModelIds)) {
            Model::validateArray($this->mentalModelIds);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->directiveNames) {
            if (\is_array($this->directiveNames)) {
                $res['directiveNames'] = [];
                $n1 = 0;
                foreach ($this->directiveNames as $item1) {
                    $res['directiveNames'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->memoryIds) {
            if (\is_array($this->memoryIds)) {
                $res['memoryIds'] = [];
                $n1 = 0;
                foreach ($this->memoryIds as $item1) {
                    $res['memoryIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->mentalModelIds) {
            if (\is_array($this->mentalModelIds)) {
                $res['mentalModelIds'] = [];
                $n1 = 0;
                foreach ($this->mentalModelIds as $item1) {
                    $res['mentalModelIds'][$n1] = $item1;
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
        if (isset($map['directiveNames'])) {
            if (!empty($map['directiveNames'])) {
                $model->directiveNames = [];
                $n1 = 0;
                foreach ($map['directiveNames'] as $item1) {
                    $model->directiveNames[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['memoryIds'])) {
            if (!empty($map['memoryIds'])) {
                $model->memoryIds = [];
                $n1 = 0;
                foreach ($map['memoryIds'] as $item1) {
                    $model->memoryIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['mentalModelIds'])) {
            if (!empty($map['mentalModelIds'])) {
                $model->mentalModelIds = [];
                $n1 = 0;
                foreach ($map['mentalModelIds'] as $item1) {
                    $model->mentalModelIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
