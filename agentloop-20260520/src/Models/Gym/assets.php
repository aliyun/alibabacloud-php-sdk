<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentLoop\V20260520\Models\Gym;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\GymAsset;

class assets extends Model
{
    /**
     * @var GymAsset[]
     */
    public $prompts;

    /**
     * @var GymAsset[]
     */
    public $skills;

    /**
     * @var bool
     */
    public $truncated;
    protected $_name = [
        'prompts' => 'prompts',
        'skills' => 'skills',
        'truncated' => 'truncated',
    ];

    public function validate()
    {
        if (\is_array($this->prompts)) {
            Model::validateArray($this->prompts);
        }
        if (\is_array($this->skills)) {
            Model::validateArray($this->skills);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->prompts) {
            if (\is_array($this->prompts)) {
                $res['prompts'] = [];
                $n1 = 0;
                foreach ($this->prompts as $item1) {
                    $res['prompts'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->skills) {
            if (\is_array($this->skills)) {
                $res['skills'] = [];
                $n1 = 0;
                foreach ($this->skills as $item1) {
                    $res['skills'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->truncated) {
            $res['truncated'] = $this->truncated;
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
        if (isset($map['prompts'])) {
            if (!empty($map['prompts'])) {
                $model->prompts = [];
                $n1 = 0;
                foreach ($map['prompts'] as $item1) {
                    $model->prompts[$n1] = GymAsset::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['skills'])) {
            if (!empty($map['skills'])) {
                $model->skills = [];
                $n1 = 0;
                foreach ($map['skills'] as $item1) {
                    $model->skills[$n1] = GymAsset::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['truncated'])) {
            $model->truncated = $map['truncated'];
        }

        return $model;
    }
}
