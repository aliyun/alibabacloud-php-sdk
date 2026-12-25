<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models\DescribeIntranetRegionsResponseBody;

use AlibabaCloud\Dara\Model;

class regions extends Model
{
    /**
     * @var string
     */
    public $regionCN;

    /**
     * @var string
     */
    public $regionEN;
    protected $_name = [
        'regionCN' => 'regionCN',
        'regionEN' => 'regionEN',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->regionCN) {
            $res['regionCN'] = $this->regionCN;
        }

        if (null !== $this->regionEN) {
            $res['regionEN'] = $this->regionEN;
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
        if (isset($map['regionCN'])) {
            $model->regionCN = $map['regionCN'];
        }

        if (isset($map['regionEN'])) {
            $model->regionEN = $map['regionEN'];
        }

        return $model;
    }
}
