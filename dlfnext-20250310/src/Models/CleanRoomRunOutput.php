<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\DlfNext\V20250310\Models;

use AlibabaCloud\Dara\Model;

class CleanRoomRunOutput extends Model
{
    /**
     * @var CleanRoomOutputDelivery
     */
    public $delivery;

    /**
     * @var int
     */
    public $publishedAt;

    /**
     * @var int
     */
    public $recordCount;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $tableName;
    protected $_name = [
        'delivery' => 'delivery',
        'publishedAt' => 'publishedAt',
        'recordCount' => 'recordCount',
        'status' => 'status',
        'tableName' => 'tableName',
    ];

    public function validate()
    {
        if (null !== $this->delivery) {
            $this->delivery->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->delivery) {
            $res['delivery'] = null !== $this->delivery ? $this->delivery->toArray($noStream) : $this->delivery;
        }

        if (null !== $this->publishedAt) {
            $res['publishedAt'] = $this->publishedAt;
        }

        if (null !== $this->recordCount) {
            $res['recordCount'] = $this->recordCount;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
        }

        if (null !== $this->tableName) {
            $res['tableName'] = $this->tableName;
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
        if (isset($map['delivery'])) {
            $model->delivery = CleanRoomOutputDelivery::fromMap($map['delivery']);
        }

        if (isset($map['publishedAt'])) {
            $model->publishedAt = $map['publishedAt'];
        }

        if (isset($map['recordCount'])) {
            $model->recordCount = $map['recordCount'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['tableName'])) {
            $model->tableName = $map['tableName'];
        }

        return $model;
    }
}
