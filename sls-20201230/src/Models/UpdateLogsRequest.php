<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sls\V20201230\Models;

use AlibabaCloud\Dara\Model;

class UpdateLogsRequest extends Model
{
    /**
     * @var string
     */
    public $data;

    /**
     * @var int
     */
    public $from;

    /**
     * @var string
     */
    public $query;

    /**
     * @var string
     */
    public $rowId;

    /**
     * @var int
     */
    public $to;

    /**
     * @var string
     */
    public $updateMode;
    protected $_name = [
        'data' => 'data',
        'from' => 'from',
        'query' => 'query',
        'rowId' => 'rowId',
        'to' => 'to',
        'updateMode' => 'updateMode',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->data) {
            $res['data'] = $this->data;
        }

        if (null !== $this->from) {
            $res['from'] = $this->from;
        }

        if (null !== $this->query) {
            $res['query'] = $this->query;
        }

        if (null !== $this->rowId) {
            $res['rowId'] = $this->rowId;
        }

        if (null !== $this->to) {
            $res['to'] = $this->to;
        }

        if (null !== $this->updateMode) {
            $res['updateMode'] = $this->updateMode;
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
        if (isset($map['data'])) {
            $model->data = $map['data'];
        }

        if (isset($map['from'])) {
            $model->from = $map['from'];
        }

        if (isset($map['query'])) {
            $model->query = $map['query'];
        }

        if (isset($map['rowId'])) {
            $model->rowId = $map['rowId'];
        }

        if (isset($map['to'])) {
            $model->to = $map['to'];
        }

        if (isset($map['updateMode'])) {
            $model->updateMode = $map['updateMode'];
        }

        return $model;
    }
}
