<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models;

use AlibabaCloud\Dara\Model;

class ListMaterializedViewsRequest extends Model
{
    /**
     * @var string
     */
    public $from;

    /**
     * @var string
     */
    public $id;

    /**
     * @var string
     */
    public $mvFilter;

    /**
     * @var string
     */
    public $order;

    /**
     * @var string
     */
    public $owner;

    /**
     * @var int
     */
    public $pageNumber;

    /**
     * @var int
     */
    public $pageSize;

    /**
     * @var string
     */
    public $sortField;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $to;
    protected $_name = [
        'from' => 'from',
        'id' => 'id',
        'mvFilter' => 'mvFilter',
        'order' => 'order',
        'owner' => 'owner',
        'pageNumber' => 'pageNumber',
        'pageSize' => 'pageSize',
        'sortField' => 'sortField',
        'status' => 'status',
        'to' => 'to',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->from) {
            $res['from'] = $this->from;
        }

        if (null !== $this->id) {
            $res['id'] = $this->id;
        }

        if (null !== $this->mvFilter) {
            $res['mvFilter'] = $this->mvFilter;
        }

        if (null !== $this->order) {
            $res['order'] = $this->order;
        }

        if (null !== $this->owner) {
            $res['owner'] = $this->owner;
        }

        if (null !== $this->pageNumber) {
            $res['pageNumber'] = $this->pageNumber;
        }

        if (null !== $this->pageSize) {
            $res['pageSize'] = $this->pageSize;
        }

        if (null !== $this->sortField) {
            $res['sortField'] = $this->sortField;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
        }

        if (null !== $this->to) {
            $res['to'] = $this->to;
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
        if (isset($map['from'])) {
            $model->from = $map['from'];
        }

        if (isset($map['id'])) {
            $model->id = $map['id'];
        }

        if (isset($map['mvFilter'])) {
            $model->mvFilter = $map['mvFilter'];
        }

        if (isset($map['order'])) {
            $model->order = $map['order'];
        }

        if (isset($map['owner'])) {
            $model->owner = $map['owner'];
        }

        if (isset($map['pageNumber'])) {
            $model->pageNumber = $map['pageNumber'];
        }

        if (isset($map['pageSize'])) {
            $model->pageSize = $map['pageSize'];
        }

        if (isset($map['sortField'])) {
            $model->sortField = $map['sortField'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['to'])) {
            $model->to = $map['to'];
        }

        return $model;
    }
}
