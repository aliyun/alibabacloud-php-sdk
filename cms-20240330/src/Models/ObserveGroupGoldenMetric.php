<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class ObserveGroupGoldenMetric extends Model
{
    /**
     * @var string
     */
    public $aggregation;

    /**
     * @var string
     */
    public $id;

    /**
     * @var int
     */
    public $intervalSeconds;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $nameEn;

    /**
     * @var string
     */
    public $nameZh;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $unit;
    protected $_name = [
        'aggregation' => 'aggregation',
        'id' => 'id',
        'intervalSeconds' => 'intervalSeconds',
        'name' => 'name',
        'nameEn' => 'nameEn',
        'nameZh' => 'nameZh',
        'status' => 'status',
        'unit' => 'unit',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->aggregation) {
            $res['aggregation'] = $this->aggregation;
        }

        if (null !== $this->id) {
            $res['id'] = $this->id;
        }

        if (null !== $this->intervalSeconds) {
            $res['intervalSeconds'] = $this->intervalSeconds;
        }

        if (null !== $this->name) {
            $res['name'] = $this->name;
        }

        if (null !== $this->nameEn) {
            $res['nameEn'] = $this->nameEn;
        }

        if (null !== $this->nameZh) {
            $res['nameZh'] = $this->nameZh;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
        }

        if (null !== $this->unit) {
            $res['unit'] = $this->unit;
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
        if (isset($map['aggregation'])) {
            $model->aggregation = $map['aggregation'];
        }

        if (isset($map['id'])) {
            $model->id = $map['id'];
        }

        if (isset($map['intervalSeconds'])) {
            $model->intervalSeconds = $map['intervalSeconds'];
        }

        if (isset($map['name'])) {
            $model->name = $map['name'];
        }

        if (isset($map['nameEn'])) {
            $model->nameEn = $map['nameEn'];
        }

        if (isset($map['nameZh'])) {
            $model->nameZh = $map['nameZh'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['unit'])) {
            $model->unit = $map['unit'];
        }

        return $model;
    }
}
