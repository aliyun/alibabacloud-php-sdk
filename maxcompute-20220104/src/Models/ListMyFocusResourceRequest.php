<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models;

use AlibabaCloud\Dara\Model;

class ListMyFocusResourceRequest extends Model
{
    /**
     * @var string[]
     */
    public $resTypes;
    protected $_name = [
        'resTypes' => 'resTypes',
    ];

    public function validate()
    {
        if (\is_array($this->resTypes)) {
            Model::validateArray($this->resTypes);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->resTypes) {
            if (\is_array($this->resTypes)) {
                $res['resTypes'] = [];
                $n1 = 0;
                foreach ($this->resTypes as $item1) {
                    $res['resTypes'][$n1] = $item1;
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
        if (isset($map['resTypes'])) {
            if (!empty($map['resTypes'])) {
                $model->resTypes = [];
                $n1 = 0;
                foreach ($map['resTypes'] as $item1) {
                    $model->resTypes[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
