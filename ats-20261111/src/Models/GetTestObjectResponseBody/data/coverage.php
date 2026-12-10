<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\GetTestObjectResponseBody\data;

use AlibabaCloud\Dara\Model;

class coverage extends Model
{
    /**
     * @var int
     */
    public $covered;

    /**
     * @var int
     */
    public $total;
    protected $_name = [
        'covered' => 'Covered',
        'total' => 'Total',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->covered) {
            $res['Covered'] = $this->covered;
        }

        if (null !== $this->total) {
            $res['Total'] = $this->total;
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
        if (isset($map['Covered'])) {
            $model->covered = $map['Covered'];
        }

        if (isset($map['Total'])) {
            $model->total = $map['Total'];
        }

        return $model;
    }
}
