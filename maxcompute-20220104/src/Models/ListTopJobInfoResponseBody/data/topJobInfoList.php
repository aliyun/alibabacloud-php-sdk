<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListTopJobInfoResponseBody\data;

use AlibabaCloud\Dara\Model;

class topJobInfoList extends Model
{
    /**
     * @var string
     */
    public $id;

    /**
     * @var string
     */
    public $status;

    /**
     * @var float[]
     */
    public $valueMap;
    protected $_name = [
        'id' => 'id',
        'status' => 'status',
        'valueMap' => 'valueMap',
    ];

    public function validate()
    {
        if (\is_array($this->valueMap)) {
            Model::validateArray($this->valueMap);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->id) {
            $res['id'] = $this->id;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
        }

        if (null !== $this->valueMap) {
            if (\is_array($this->valueMap)) {
                $res['valueMap'] = [];
                foreach ($this->valueMap as $key1 => $value1) {
                    $res['valueMap'][$key1] = $value1;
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
        if (isset($map['id'])) {
            $model->id = $map['id'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['valueMap'])) {
            if (!empty($map['valueMap'])) {
                $model->valueMap = [];
                foreach ($map['valueMap'] as $key1 => $value1) {
                    $model->valueMap[$key1] = $value1;
                }
            }
        }

        return $model;
    }
}
