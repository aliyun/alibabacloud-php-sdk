<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sls\V20201230\Models;

use AlibabaCloud\Dara\Model;

class ListJobInstancesRequest extends Model
{
    /**
     * @var string
     */
    public $callerOwner;

    /**
     * @var int
     */
    public $end;

    /**
     * @var int
     */
    public $offset;

    /**
     * @var int
     */
    public $size;

    /**
     * @var int
     */
    public $start;

    /**
     * @var string
     */
    public $state;
    protected $_name = [
        'callerOwner' => 'callerOwner',
        'end' => 'end',
        'offset' => 'offset',
        'size' => 'size',
        'start' => 'start',
        'state' => 'state',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->callerOwner) {
            $res['callerOwner'] = $this->callerOwner;
        }

        if (null !== $this->end) {
            $res['end'] = $this->end;
        }

        if (null !== $this->offset) {
            $res['offset'] = $this->offset;
        }

        if (null !== $this->size) {
            $res['size'] = $this->size;
        }

        if (null !== $this->start) {
            $res['start'] = $this->start;
        }

        if (null !== $this->state) {
            $res['state'] = $this->state;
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
        if (isset($map['callerOwner'])) {
            $model->callerOwner = $map['callerOwner'];
        }

        if (isset($map['end'])) {
            $model->end = $map['end'];
        }

        if (isset($map['offset'])) {
            $model->offset = $map['offset'];
        }

        if (isset($map['size'])) {
            $model->size = $map['size'];
        }

        if (isset($map['start'])) {
            $model->start = $map['start'];
        }

        if (isset($map['state'])) {
            $model->state = $map['state'];
        }

        return $model;
    }
}
