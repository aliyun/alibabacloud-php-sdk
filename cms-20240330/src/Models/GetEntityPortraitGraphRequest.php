<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class GetEntityPortraitGraphRequest extends Model
{
    /**
     * @var string
     */
    public $dimension;

    /**
     * @var string
     */
    public $factType;

    /**
     * @var int
     */
    public $limit;

    /**
     * @var string
     */
    public $q;
    protected $_name = [
        'dimension' => 'dimension',
        'factType' => 'factType',
        'limit' => 'limit',
        'q' => 'q',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->dimension) {
            $res['dimension'] = $this->dimension;
        }

        if (null !== $this->factType) {
            $res['factType'] = $this->factType;
        }

        if (null !== $this->limit) {
            $res['limit'] = $this->limit;
        }

        if (null !== $this->q) {
            $res['q'] = $this->q;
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
        if (isset($map['dimension'])) {
            $model->dimension = $map['dimension'];
        }

        if (isset($map['factType'])) {
            $model->factType = $map['factType'];
        }

        if (isset($map['limit'])) {
            $model->limit = $map['limit'];
        }

        if (isset($map['q'])) {
            $model->q = $map['q'];
        }

        return $model;
    }
}
