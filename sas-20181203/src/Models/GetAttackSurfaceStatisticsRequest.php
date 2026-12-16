<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models;

use AlibabaCloud\Dara\Model;

class GetAttackSurfaceStatisticsRequest extends Model
{
    /**
     * @var string
     */
    public $lang;

    /**
     * @var string[]
     */
    public $scene;
    protected $_name = [
        'lang' => 'Lang',
        'scene' => 'Scene',
    ];

    public function validate()
    {
        if (\is_array($this->scene)) {
            Model::validateArray($this->scene);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->lang) {
            $res['Lang'] = $this->lang;
        }

        if (null !== $this->scene) {
            if (\is_array($this->scene)) {
                $res['Scene'] = [];
                $n1 = 0;
                foreach ($this->scene as $item1) {
                    $res['Scene'][$n1] = $item1;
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
        if (isset($map['Lang'])) {
            $model->lang = $map['Lang'];
        }

        if (isset($map['Scene'])) {
            if (!empty($map['Scene'])) {
                $model->scene = [];
                $n1 = 0;
                foreach ($map['Scene'] as $item1) {
                    $model->scene[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
