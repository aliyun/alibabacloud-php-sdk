<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models;

use AlibabaCloud\Dara\Model;

class AggregateAppDatabaseRecordsShrinkRequest extends Model
{
    /**
     * @var string
     */
    public $bizId;

    /**
     * @var string
     */
    public $distinctField;

    /**
     * @var string
     */
    public $filtersShrink;

    /**
     * @var string
     */
    public $groupByShrink;

    /**
     * @var bool
     */
    public $includeDeleted;

    /**
     * @var int
     */
    public $limit;

    /**
     * @var string
     */
    public $metricsShrink;

    /**
     * @var string
     */
    public $mode;

    /**
     * @var string
     */
    public $table;
    protected $_name = [
        'bizId' => 'BizId',
        'distinctField' => 'DistinctField',
        'filtersShrink' => 'Filters',
        'groupByShrink' => 'GroupBy',
        'includeDeleted' => 'IncludeDeleted',
        'limit' => 'Limit',
        'metricsShrink' => 'Metrics',
        'mode' => 'Mode',
        'table' => 'Table',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->bizId) {
            $res['BizId'] = $this->bizId;
        }

        if (null !== $this->distinctField) {
            $res['DistinctField'] = $this->distinctField;
        }

        if (null !== $this->filtersShrink) {
            $res['Filters'] = $this->filtersShrink;
        }

        if (null !== $this->groupByShrink) {
            $res['GroupBy'] = $this->groupByShrink;
        }

        if (null !== $this->includeDeleted) {
            $res['IncludeDeleted'] = $this->includeDeleted;
        }

        if (null !== $this->limit) {
            $res['Limit'] = $this->limit;
        }

        if (null !== $this->metricsShrink) {
            $res['Metrics'] = $this->metricsShrink;
        }

        if (null !== $this->mode) {
            $res['Mode'] = $this->mode;
        }

        if (null !== $this->table) {
            $res['Table'] = $this->table;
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
        if (isset($map['BizId'])) {
            $model->bizId = $map['BizId'];
        }

        if (isset($map['DistinctField'])) {
            $model->distinctField = $map['DistinctField'];
        }

        if (isset($map['Filters'])) {
            $model->filtersShrink = $map['Filters'];
        }

        if (isset($map['GroupBy'])) {
            $model->groupByShrink = $map['GroupBy'];
        }

        if (isset($map['IncludeDeleted'])) {
            $model->includeDeleted = $map['IncludeDeleted'];
        }

        if (isset($map['Limit'])) {
            $model->limit = $map['Limit'];
        }

        if (isset($map['Metrics'])) {
            $model->metricsShrink = $map['Metrics'];
        }

        if (isset($map['Mode'])) {
            $model->mode = $map['Mode'];
        }

        if (isset($map['Table'])) {
            $model->table = $map['Table'];
        }

        return $model;
    }
}
