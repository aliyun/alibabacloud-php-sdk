<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListAutoClusterSuggestionByProjectResponseBody\data;

use AlibabaCloud\Dara\Model;

class autoClusterList extends Model
{
    /**
     * @var int
     */
    public $benefitJobCount;

    /**
     * @var int
     */
    public $bucketNum;

    /**
     * @var string[]
     */
    public $clusterKey;

    /**
     * @var string
     */
    public $clusterType;

    /**
     * @var string
     */
    public $date;

    /**
     * @var string
     */
    public $project;

    /**
     * @var float
     */
    public $savedCu;

    /**
     * @var float
     */
    public $savedShuffle;

    /**
     * @var float
     */
    public $savedTime;

    /**
     * @var string
     */
    public $schema;

    /**
     * @var int
     */
    public $score;

    /**
     * @var string[]
     */
    public $sortKey;

    /**
     * @var string
     */
    public $table;
    protected $_name = [
        'benefitJobCount' => 'benefitJobCount',
        'bucketNum' => 'bucketNum',
        'clusterKey' => 'clusterKey',
        'clusterType' => 'clusterType',
        'date' => 'date',
        'project' => 'project',
        'savedCu' => 'savedCu',
        'savedShuffle' => 'savedShuffle',
        'savedTime' => 'savedTime',
        'schema' => 'schema',
        'score' => 'score',
        'sortKey' => 'sortKey',
        'table' => 'table',
    ];

    public function validate()
    {
        if (\is_array($this->clusterKey)) {
            Model::validateArray($this->clusterKey);
        }
        if (\is_array($this->sortKey)) {
            Model::validateArray($this->sortKey);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->benefitJobCount) {
            $res['benefitJobCount'] = $this->benefitJobCount;
        }

        if (null !== $this->bucketNum) {
            $res['bucketNum'] = $this->bucketNum;
        }

        if (null !== $this->clusterKey) {
            if (\is_array($this->clusterKey)) {
                $res['clusterKey'] = [];
                $n1 = 0;
                foreach ($this->clusterKey as $item1) {
                    $res['clusterKey'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->clusterType) {
            $res['clusterType'] = $this->clusterType;
        }

        if (null !== $this->date) {
            $res['date'] = $this->date;
        }

        if (null !== $this->project) {
            $res['project'] = $this->project;
        }

        if (null !== $this->savedCu) {
            $res['savedCu'] = $this->savedCu;
        }

        if (null !== $this->savedShuffle) {
            $res['savedShuffle'] = $this->savedShuffle;
        }

        if (null !== $this->savedTime) {
            $res['savedTime'] = $this->savedTime;
        }

        if (null !== $this->schema) {
            $res['schema'] = $this->schema;
        }

        if (null !== $this->score) {
            $res['score'] = $this->score;
        }

        if (null !== $this->sortKey) {
            if (\is_array($this->sortKey)) {
                $res['sortKey'] = [];
                $n1 = 0;
                foreach ($this->sortKey as $item1) {
                    $res['sortKey'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->table) {
            $res['table'] = $this->table;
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
        if (isset($map['benefitJobCount'])) {
            $model->benefitJobCount = $map['benefitJobCount'];
        }

        if (isset($map['bucketNum'])) {
            $model->bucketNum = $map['bucketNum'];
        }

        if (isset($map['clusterKey'])) {
            if (!empty($map['clusterKey'])) {
                $model->clusterKey = [];
                $n1 = 0;
                foreach ($map['clusterKey'] as $item1) {
                    $model->clusterKey[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['clusterType'])) {
            $model->clusterType = $map['clusterType'];
        }

        if (isset($map['date'])) {
            $model->date = $map['date'];
        }

        if (isset($map['project'])) {
            $model->project = $map['project'];
        }

        if (isset($map['savedCu'])) {
            $model->savedCu = $map['savedCu'];
        }

        if (isset($map['savedShuffle'])) {
            $model->savedShuffle = $map['savedShuffle'];
        }

        if (isset($map['savedTime'])) {
            $model->savedTime = $map['savedTime'];
        }

        if (isset($map['schema'])) {
            $model->schema = $map['schema'];
        }

        if (isset($map['score'])) {
            $model->score = $map['score'];
        }

        if (isset($map['sortKey'])) {
            if (!empty($map['sortKey'])) {
                $model->sortKey = [];
                $n1 = 0;
                foreach ($map['sortKey'] as $item1) {
                    $model->sortKey[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['table'])) {
            $model->table = $map['table'];
        }

        return $model;
    }
}
