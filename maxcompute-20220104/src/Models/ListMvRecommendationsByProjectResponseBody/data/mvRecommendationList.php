<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListMvRecommendationsByProjectResponseBody\data;

use AlibabaCloud\Dara\Model;

class mvRecommendationList extends Model
{
    /**
     * @var string
     */
    public $abstractInfo;

    /**
     * @var int
     */
    public $calculations;

    /**
     * @var float
     */
    public $complexity;

    /**
     * @var string
     */
    public $id;

    /**
     * @var bool
     */
    public $isCreated;

    /**
     * @var int
     */
    public $level;

    /**
     * @var string
     */
    public $projectLocated;

    /**
     * @var string[]
     */
    public $projects;

    /**
     * @var string
     */
    public $query;

    /**
     * @var string
     */
    public $recommendDate;

    /**
     * @var int
     */
    public $scanSize;

    /**
     * @var int
     */
    public $score;

    /**
     * @var string[]
     */
    public $tables;

    /**
     * @var string
     */
    public $tenantId;

    /**
     * @var string[]
     */
    public $types;

    /**
     * @var int
     */
    public $usedInstanceCount;
    protected $_name = [
        'abstractInfo' => 'abstractInfo',
        'calculations' => 'calculations',
        'complexity' => 'complexity',
        'id' => 'id',
        'isCreated' => 'isCreated',
        'level' => 'level',
        'projectLocated' => 'projectLocated',
        'projects' => 'projects',
        'query' => 'query',
        'recommendDate' => 'recommendDate',
        'scanSize' => 'scanSize',
        'score' => 'score',
        'tables' => 'tables',
        'tenantId' => 'tenantId',
        'types' => 'types',
        'usedInstanceCount' => 'usedInstanceCount',
    ];

    public function validate()
    {
        if (\is_array($this->projects)) {
            Model::validateArray($this->projects);
        }
        if (\is_array($this->tables)) {
            Model::validateArray($this->tables);
        }
        if (\is_array($this->types)) {
            Model::validateArray($this->types);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->abstractInfo) {
            $res['abstractInfo'] = $this->abstractInfo;
        }

        if (null !== $this->calculations) {
            $res['calculations'] = $this->calculations;
        }

        if (null !== $this->complexity) {
            $res['complexity'] = $this->complexity;
        }

        if (null !== $this->id) {
            $res['id'] = $this->id;
        }

        if (null !== $this->isCreated) {
            $res['isCreated'] = $this->isCreated;
        }

        if (null !== $this->level) {
            $res['level'] = $this->level;
        }

        if (null !== $this->projectLocated) {
            $res['projectLocated'] = $this->projectLocated;
        }

        if (null !== $this->projects) {
            if (\is_array($this->projects)) {
                $res['projects'] = [];
                $n1 = 0;
                foreach ($this->projects as $item1) {
                    $res['projects'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->query) {
            $res['query'] = $this->query;
        }

        if (null !== $this->recommendDate) {
            $res['recommendDate'] = $this->recommendDate;
        }

        if (null !== $this->scanSize) {
            $res['scanSize'] = $this->scanSize;
        }

        if (null !== $this->score) {
            $res['score'] = $this->score;
        }

        if (null !== $this->tables) {
            if (\is_array($this->tables)) {
                $res['tables'] = [];
                $n1 = 0;
                foreach ($this->tables as $item1) {
                    $res['tables'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->tenantId) {
            $res['tenantId'] = $this->tenantId;
        }

        if (null !== $this->types) {
            if (\is_array($this->types)) {
                $res['types'] = [];
                $n1 = 0;
                foreach ($this->types as $item1) {
                    $res['types'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->usedInstanceCount) {
            $res['usedInstanceCount'] = $this->usedInstanceCount;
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
        if (isset($map['abstractInfo'])) {
            $model->abstractInfo = $map['abstractInfo'];
        }

        if (isset($map['calculations'])) {
            $model->calculations = $map['calculations'];
        }

        if (isset($map['complexity'])) {
            $model->complexity = $map['complexity'];
        }

        if (isset($map['id'])) {
            $model->id = $map['id'];
        }

        if (isset($map['isCreated'])) {
            $model->isCreated = $map['isCreated'];
        }

        if (isset($map['level'])) {
            $model->level = $map['level'];
        }

        if (isset($map['projectLocated'])) {
            $model->projectLocated = $map['projectLocated'];
        }

        if (isset($map['projects'])) {
            if (!empty($map['projects'])) {
                $model->projects = [];
                $n1 = 0;
                foreach ($map['projects'] as $item1) {
                    $model->projects[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['query'])) {
            $model->query = $map['query'];
        }

        if (isset($map['recommendDate'])) {
            $model->recommendDate = $map['recommendDate'];
        }

        if (isset($map['scanSize'])) {
            $model->scanSize = $map['scanSize'];
        }

        if (isset($map['score'])) {
            $model->score = $map['score'];
        }

        if (isset($map['tables'])) {
            if (!empty($map['tables'])) {
                $model->tables = [];
                $n1 = 0;
                foreach ($map['tables'] as $item1) {
                    $model->tables[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['tenantId'])) {
            $model->tenantId = $map['tenantId'];
        }

        if (isset($map['types'])) {
            if (!empty($map['types'])) {
                $model->types = [];
                $n1 = 0;
                foreach ($map['types'] as $item1) {
                    $model->types[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['usedInstanceCount'])) {
            $model->usedInstanceCount = $map['usedInstanceCount'];
        }

        return $model;
    }
}
