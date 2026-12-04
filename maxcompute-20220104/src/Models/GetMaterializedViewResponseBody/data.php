<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetMaterializedViewResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetMaterializedViewResponseBody\data\refreshHistory;

class data extends Model
{
    /**
     * @var int
     */
    public $createTime;

    /**
     * @var bool
     */
    public $enableAutoRefresh;

    /**
     * @var string
     */
    public $id;

    /**
     * @var bool
     */
    public $isPartitioned;

    /**
     * @var int
     */
    public $lastDDLTime;

    /**
     * @var int
     */
    public $lastModifyTime;

    /**
     * @var int
     */
    public $lastRefreshBeginTime;

    /**
     * @var int
     */
    public $lastRefreshEndTime;

    /**
     * @var string
     */
    public $lifeCycle;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $owner;

    /**
     * @var string
     */
    public $project;

    /**
     * @var string
     */
    public $query;

    /**
     * @var string
     */
    public $refreshCron;

    /**
     * @var refreshHistory[]
     */
    public $refreshHistory;

    /**
     * @var int
     */
    public $refreshIntervalMinutes;

    /**
     * @var int
     */
    public $rowCount;

    /**
     * @var int
     */
    public $savedCalculation;

    /**
     * @var int
     */
    public $savedCalculationLastDay;

    /**
     * @var float
     */
    public $savedCu;

    /**
     * @var float
     */
    public $savedCuLastDay;

    /**
     * @var int
     */
    public $savedTime;

    /**
     * @var int
     */
    public $savedTimeLastDay;

    /**
     * @var string
     */
    public $schema;

    /**
     * @var int
     */
    public $size;

    /**
     * @var string
     */
    public $status;

    /**
     * @var int
     */
    public $usedCount;

    /**
     * @var int
     */
    public $usedCountLastDay;
    protected $_name = [
        'createTime' => 'createTime',
        'enableAutoRefresh' => 'enableAutoRefresh',
        'id' => 'id',
        'isPartitioned' => 'isPartitioned',
        'lastDDLTime' => 'lastDDLTime',
        'lastModifyTime' => 'lastModifyTime',
        'lastRefreshBeginTime' => 'lastRefreshBeginTime',
        'lastRefreshEndTime' => 'lastRefreshEndTime',
        'lifeCycle' => 'lifeCycle',
        'name' => 'name',
        'owner' => 'owner',
        'project' => 'project',
        'query' => 'query',
        'refreshCron' => 'refreshCron',
        'refreshHistory' => 'refreshHistory',
        'refreshIntervalMinutes' => 'refreshIntervalMinutes',
        'rowCount' => 'rowCount',
        'savedCalculation' => 'savedCalculation',
        'savedCalculationLastDay' => 'savedCalculationLastDay',
        'savedCu' => 'savedCu',
        'savedCuLastDay' => 'savedCuLastDay',
        'savedTime' => 'savedTime',
        'savedTimeLastDay' => 'savedTimeLastDay',
        'schema' => 'schema',
        'size' => 'size',
        'status' => 'status',
        'usedCount' => 'usedCount',
        'usedCountLastDay' => 'usedCountLastDay',
    ];

    public function validate()
    {
        if (\is_array($this->refreshHistory)) {
            Model::validateArray($this->refreshHistory);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->createTime) {
            $res['createTime'] = $this->createTime;
        }

        if (null !== $this->enableAutoRefresh) {
            $res['enableAutoRefresh'] = $this->enableAutoRefresh;
        }

        if (null !== $this->id) {
            $res['id'] = $this->id;
        }

        if (null !== $this->isPartitioned) {
            $res['isPartitioned'] = $this->isPartitioned;
        }

        if (null !== $this->lastDDLTime) {
            $res['lastDDLTime'] = $this->lastDDLTime;
        }

        if (null !== $this->lastModifyTime) {
            $res['lastModifyTime'] = $this->lastModifyTime;
        }

        if (null !== $this->lastRefreshBeginTime) {
            $res['lastRefreshBeginTime'] = $this->lastRefreshBeginTime;
        }

        if (null !== $this->lastRefreshEndTime) {
            $res['lastRefreshEndTime'] = $this->lastRefreshEndTime;
        }

        if (null !== $this->lifeCycle) {
            $res['lifeCycle'] = $this->lifeCycle;
        }

        if (null !== $this->name) {
            $res['name'] = $this->name;
        }

        if (null !== $this->owner) {
            $res['owner'] = $this->owner;
        }

        if (null !== $this->project) {
            $res['project'] = $this->project;
        }

        if (null !== $this->query) {
            $res['query'] = $this->query;
        }

        if (null !== $this->refreshCron) {
            $res['refreshCron'] = $this->refreshCron;
        }

        if (null !== $this->refreshHistory) {
            if (\is_array($this->refreshHistory)) {
                $res['refreshHistory'] = [];
                $n1 = 0;
                foreach ($this->refreshHistory as $item1) {
                    $res['refreshHistory'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->refreshIntervalMinutes) {
            $res['refreshIntervalMinutes'] = $this->refreshIntervalMinutes;
        }

        if (null !== $this->rowCount) {
            $res['rowCount'] = $this->rowCount;
        }

        if (null !== $this->savedCalculation) {
            $res['savedCalculation'] = $this->savedCalculation;
        }

        if (null !== $this->savedCalculationLastDay) {
            $res['savedCalculationLastDay'] = $this->savedCalculationLastDay;
        }

        if (null !== $this->savedCu) {
            $res['savedCu'] = $this->savedCu;
        }

        if (null !== $this->savedCuLastDay) {
            $res['savedCuLastDay'] = $this->savedCuLastDay;
        }

        if (null !== $this->savedTime) {
            $res['savedTime'] = $this->savedTime;
        }

        if (null !== $this->savedTimeLastDay) {
            $res['savedTimeLastDay'] = $this->savedTimeLastDay;
        }

        if (null !== $this->schema) {
            $res['schema'] = $this->schema;
        }

        if (null !== $this->size) {
            $res['size'] = $this->size;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
        }

        if (null !== $this->usedCount) {
            $res['usedCount'] = $this->usedCount;
        }

        if (null !== $this->usedCountLastDay) {
            $res['usedCountLastDay'] = $this->usedCountLastDay;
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
        if (isset($map['createTime'])) {
            $model->createTime = $map['createTime'];
        }

        if (isset($map['enableAutoRefresh'])) {
            $model->enableAutoRefresh = $map['enableAutoRefresh'];
        }

        if (isset($map['id'])) {
            $model->id = $map['id'];
        }

        if (isset($map['isPartitioned'])) {
            $model->isPartitioned = $map['isPartitioned'];
        }

        if (isset($map['lastDDLTime'])) {
            $model->lastDDLTime = $map['lastDDLTime'];
        }

        if (isset($map['lastModifyTime'])) {
            $model->lastModifyTime = $map['lastModifyTime'];
        }

        if (isset($map['lastRefreshBeginTime'])) {
            $model->lastRefreshBeginTime = $map['lastRefreshBeginTime'];
        }

        if (isset($map['lastRefreshEndTime'])) {
            $model->lastRefreshEndTime = $map['lastRefreshEndTime'];
        }

        if (isset($map['lifeCycle'])) {
            $model->lifeCycle = $map['lifeCycle'];
        }

        if (isset($map['name'])) {
            $model->name = $map['name'];
        }

        if (isset($map['owner'])) {
            $model->owner = $map['owner'];
        }

        if (isset($map['project'])) {
            $model->project = $map['project'];
        }

        if (isset($map['query'])) {
            $model->query = $map['query'];
        }

        if (isset($map['refreshCron'])) {
            $model->refreshCron = $map['refreshCron'];
        }

        if (isset($map['refreshHistory'])) {
            if (!empty($map['refreshHistory'])) {
                $model->refreshHistory = [];
                $n1 = 0;
                foreach ($map['refreshHistory'] as $item1) {
                    $model->refreshHistory[$n1] = refreshHistory::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['refreshIntervalMinutes'])) {
            $model->refreshIntervalMinutes = $map['refreshIntervalMinutes'];
        }

        if (isset($map['rowCount'])) {
            $model->rowCount = $map['rowCount'];
        }

        if (isset($map['savedCalculation'])) {
            $model->savedCalculation = $map['savedCalculation'];
        }

        if (isset($map['savedCalculationLastDay'])) {
            $model->savedCalculationLastDay = $map['savedCalculationLastDay'];
        }

        if (isset($map['savedCu'])) {
            $model->savedCu = $map['savedCu'];
        }

        if (isset($map['savedCuLastDay'])) {
            $model->savedCuLastDay = $map['savedCuLastDay'];
        }

        if (isset($map['savedTime'])) {
            $model->savedTime = $map['savedTime'];
        }

        if (isset($map['savedTimeLastDay'])) {
            $model->savedTimeLastDay = $map['savedTimeLastDay'];
        }

        if (isset($map['schema'])) {
            $model->schema = $map['schema'];
        }

        if (isset($map['size'])) {
            $model->size = $map['size'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['usedCount'])) {
            $model->usedCount = $map['usedCount'];
        }

        if (isset($map['usedCountLastDay'])) {
            $model->usedCountLastDay = $map['usedCountLastDay'];
        }

        return $model;
    }
}
