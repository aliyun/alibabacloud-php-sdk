<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetAutoClusterSuggestionResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var string
     */
    public $alterTableSql;

    /**
     * @var bool
     */
    public $applied;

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
     * @var float
     */
    public $increasedWriteCu;

    /**
     * @var float
     */
    public $increasedWriteShuffle;

    /**
     * @var string
     */
    public $partition;

    /**
     * @var string[]
     */
    public $partitionScanList;

    /**
     * @var string
     */
    public $project;

    /**
     * @var string[]
     */
    public $readInstanceList;

    /**
     * @var float
     */
    public $savedCu;

    /**
     * @var float
     */
    public $savedReadCu;

    /**
     * @var float
     */
    public $savedReadShuffle;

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
     * @var string[]
     */
    public $sortKey;

    /**
     * @var int
     */
    public $suggestBucketNum;

    /**
     * @var string[]
     */
    public $suggestClusterKey;

    /**
     * @var string
     */
    public $suggestClusterType;

    /**
     * @var string[]
     */
    public $suggestSortKey;

    /**
     * @var string
     */
    public $table;

    /**
     * @var string[]
     */
    public $writeInstanceList;
    protected $_name = [
        'alterTableSql' => 'alterTableSql',
        'applied' => 'applied',
        'benefitJobCount' => 'benefitJobCount',
        'bucketNum' => 'bucketNum',
        'clusterKey' => 'clusterKey',
        'clusterType' => 'clusterType',
        'increasedWriteCu' => 'increasedWriteCu',
        'increasedWriteShuffle' => 'increasedWriteShuffle',
        'partition' => 'partition',
        'partitionScanList' => 'partitionScanList',
        'project' => 'project',
        'readInstanceList' => 'readInstanceList',
        'savedCu' => 'savedCu',
        'savedReadCu' => 'savedReadCu',
        'savedReadShuffle' => 'savedReadShuffle',
        'savedShuffle' => 'savedShuffle',
        'savedTime' => 'savedTime',
        'schema' => 'schema',
        'sortKey' => 'sortKey',
        'suggestBucketNum' => 'suggestBucketNum',
        'suggestClusterKey' => 'suggestClusterKey',
        'suggestClusterType' => 'suggestClusterType',
        'suggestSortKey' => 'suggestSortKey',
        'table' => 'table',
        'writeInstanceList' => 'writeInstanceList',
    ];

    public function validate()
    {
        if (\is_array($this->clusterKey)) {
            Model::validateArray($this->clusterKey);
        }
        if (\is_array($this->partitionScanList)) {
            Model::validateArray($this->partitionScanList);
        }
        if (\is_array($this->readInstanceList)) {
            Model::validateArray($this->readInstanceList);
        }
        if (\is_array($this->sortKey)) {
            Model::validateArray($this->sortKey);
        }
        if (\is_array($this->suggestClusterKey)) {
            Model::validateArray($this->suggestClusterKey);
        }
        if (\is_array($this->suggestSortKey)) {
            Model::validateArray($this->suggestSortKey);
        }
        if (\is_array($this->writeInstanceList)) {
            Model::validateArray($this->writeInstanceList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->alterTableSql) {
            $res['alterTableSql'] = $this->alterTableSql;
        }

        if (null !== $this->applied) {
            $res['applied'] = $this->applied;
        }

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

        if (null !== $this->increasedWriteCu) {
            $res['increasedWriteCu'] = $this->increasedWriteCu;
        }

        if (null !== $this->increasedWriteShuffle) {
            $res['increasedWriteShuffle'] = $this->increasedWriteShuffle;
        }

        if (null !== $this->partition) {
            $res['partition'] = $this->partition;
        }

        if (null !== $this->partitionScanList) {
            if (\is_array($this->partitionScanList)) {
                $res['partitionScanList'] = [];
                $n1 = 0;
                foreach ($this->partitionScanList as $item1) {
                    $res['partitionScanList'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->project) {
            $res['project'] = $this->project;
        }

        if (null !== $this->readInstanceList) {
            if (\is_array($this->readInstanceList)) {
                $res['readInstanceList'] = [];
                $n1 = 0;
                foreach ($this->readInstanceList as $item1) {
                    $res['readInstanceList'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->savedCu) {
            $res['savedCu'] = $this->savedCu;
        }

        if (null !== $this->savedReadCu) {
            $res['savedReadCu'] = $this->savedReadCu;
        }

        if (null !== $this->savedReadShuffle) {
            $res['savedReadShuffle'] = $this->savedReadShuffle;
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

        if (null !== $this->suggestBucketNum) {
            $res['suggestBucketNum'] = $this->suggestBucketNum;
        }

        if (null !== $this->suggestClusterKey) {
            if (\is_array($this->suggestClusterKey)) {
                $res['suggestClusterKey'] = [];
                $n1 = 0;
                foreach ($this->suggestClusterKey as $item1) {
                    $res['suggestClusterKey'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->suggestClusterType) {
            $res['suggestClusterType'] = $this->suggestClusterType;
        }

        if (null !== $this->suggestSortKey) {
            if (\is_array($this->suggestSortKey)) {
                $res['suggestSortKey'] = [];
                $n1 = 0;
                foreach ($this->suggestSortKey as $item1) {
                    $res['suggestSortKey'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->table) {
            $res['table'] = $this->table;
        }

        if (null !== $this->writeInstanceList) {
            if (\is_array($this->writeInstanceList)) {
                $res['writeInstanceList'] = [];
                $n1 = 0;
                foreach ($this->writeInstanceList as $item1) {
                    $res['writeInstanceList'][$n1] = $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['alterTableSql'])) {
            $model->alterTableSql = $map['alterTableSql'];
        }

        if (isset($map['applied'])) {
            $model->applied = $map['applied'];
        }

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

        if (isset($map['increasedWriteCu'])) {
            $model->increasedWriteCu = $map['increasedWriteCu'];
        }

        if (isset($map['increasedWriteShuffle'])) {
            $model->increasedWriteShuffle = $map['increasedWriteShuffle'];
        }

        if (isset($map['partition'])) {
            $model->partition = $map['partition'];
        }

        if (isset($map['partitionScanList'])) {
            if (!empty($map['partitionScanList'])) {
                $model->partitionScanList = [];
                $n1 = 0;
                foreach ($map['partitionScanList'] as $item1) {
                    $model->partitionScanList[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['project'])) {
            $model->project = $map['project'];
        }

        if (isset($map['readInstanceList'])) {
            if (!empty($map['readInstanceList'])) {
                $model->readInstanceList = [];
                $n1 = 0;
                foreach ($map['readInstanceList'] as $item1) {
                    $model->readInstanceList[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['savedCu'])) {
            $model->savedCu = $map['savedCu'];
        }

        if (isset($map['savedReadCu'])) {
            $model->savedReadCu = $map['savedReadCu'];
        }

        if (isset($map['savedReadShuffle'])) {
            $model->savedReadShuffle = $map['savedReadShuffle'];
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

        if (isset($map['suggestBucketNum'])) {
            $model->suggestBucketNum = $map['suggestBucketNum'];
        }

        if (isset($map['suggestClusterKey'])) {
            if (!empty($map['suggestClusterKey'])) {
                $model->suggestClusterKey = [];
                $n1 = 0;
                foreach ($map['suggestClusterKey'] as $item1) {
                    $model->suggestClusterKey[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['suggestClusterType'])) {
            $model->suggestClusterType = $map['suggestClusterType'];
        }

        if (isset($map['suggestSortKey'])) {
            if (!empty($map['suggestSortKey'])) {
                $model->suggestSortKey = [];
                $n1 = 0;
                foreach ($map['suggestSortKey'] as $item1) {
                    $model->suggestSortKey[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['table'])) {
            $model->table = $map['table'];
        }

        if (isset($map['writeInstanceList'])) {
            if (!empty($map['writeInstanceList'])) {
                $model->writeInstanceList = [];
                $n1 = 0;
                foreach ($map['writeInstanceList'] as $item1) {
                    $model->writeInstanceList[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
