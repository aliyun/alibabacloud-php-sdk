<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListAutoMvByProjectResponseBody\data;

use AlibabaCloud\Dara\Model;

class autoMvInfoList extends Model
{
    /**
     * @var float
     */
    public $costStorage;

    /**
     * @var string
     */
    public $costStorageUnit;

    /**
     * @var int
     */
    public $count;

    /**
     * @var int
     */
    public $createTime;

    /**
     * @var string
     */
    public $mv;

    /**
     * @var string
     */
    public $project;

    /**
     * @var float
     */
    public $savedCalculation;

    /**
     * @var string
     */
    public $savedCalculationUnit;

    /**
     * @var float
     */
    public $savedCu;

    /**
     * @var float
     */
    public $savedTime;

    /**
     * @var string
     */
    public $schema;
    protected $_name = [
        'costStorage' => 'costStorage',
        'costStorageUnit' => 'costStorageUnit',
        'count' => 'count',
        'createTime' => 'createTime',
        'mv' => 'mv',
        'project' => 'project',
        'savedCalculation' => 'savedCalculation',
        'savedCalculationUnit' => 'savedCalculationUnit',
        'savedCu' => 'savedCu',
        'savedTime' => 'savedTime',
        'schema' => 'schema',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->costStorage) {
            $res['costStorage'] = $this->costStorage;
        }

        if (null !== $this->costStorageUnit) {
            $res['costStorageUnit'] = $this->costStorageUnit;
        }

        if (null !== $this->count) {
            $res['count'] = $this->count;
        }

        if (null !== $this->createTime) {
            $res['createTime'] = $this->createTime;
        }

        if (null !== $this->mv) {
            $res['mv'] = $this->mv;
        }

        if (null !== $this->project) {
            $res['project'] = $this->project;
        }

        if (null !== $this->savedCalculation) {
            $res['savedCalculation'] = $this->savedCalculation;
        }

        if (null !== $this->savedCalculationUnit) {
            $res['savedCalculationUnit'] = $this->savedCalculationUnit;
        }

        if (null !== $this->savedCu) {
            $res['savedCu'] = $this->savedCu;
        }

        if (null !== $this->savedTime) {
            $res['savedTime'] = $this->savedTime;
        }

        if (null !== $this->schema) {
            $res['schema'] = $this->schema;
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
        if (isset($map['costStorage'])) {
            $model->costStorage = $map['costStorage'];
        }

        if (isset($map['costStorageUnit'])) {
            $model->costStorageUnit = $map['costStorageUnit'];
        }

        if (isset($map['count'])) {
            $model->count = $map['count'];
        }

        if (isset($map['createTime'])) {
            $model->createTime = $map['createTime'];
        }

        if (isset($map['mv'])) {
            $model->mv = $map['mv'];
        }

        if (isset($map['project'])) {
            $model->project = $map['project'];
        }

        if (isset($map['savedCalculation'])) {
            $model->savedCalculation = $map['savedCalculation'];
        }

        if (isset($map['savedCalculationUnit'])) {
            $model->savedCalculationUnit = $map['savedCalculationUnit'];
        }

        if (isset($map['savedCu'])) {
            $model->savedCu = $map['savedCu'];
        }

        if (isset($map['savedTime'])) {
            $model->savedTime = $map['savedTime'];
        }

        if (isset($map['schema'])) {
            $model->schema = $map['schema'];
        }

        return $model;
    }
}
