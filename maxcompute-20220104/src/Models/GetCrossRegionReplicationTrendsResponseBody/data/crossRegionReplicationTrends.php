<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetCrossRegionReplicationTrendsResponseBody\data;

use AlibabaCloud\Dara\Model;

class crossRegionReplicationTrends extends Model
{
    /**
     * @var string
     */
    public $dateTime;

    /**
     * @var string
     */
    public $projectName;

    /**
     * @var int
     */
    public $replicatedDataSize;

    /**
     * @var int
     */
    public $replicationFlowSize;

    /**
     * @var int
     */
    public $totalDataSize;
    protected $_name = [
        'dateTime' => 'dateTime',
        'projectName' => 'projectName',
        'replicatedDataSize' => 'replicatedDataSize',
        'replicationFlowSize' => 'replicationFlowSize',
        'totalDataSize' => 'totalDataSize',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->dateTime) {
            $res['dateTime'] = $this->dateTime;
        }

        if (null !== $this->projectName) {
            $res['projectName'] = $this->projectName;
        }

        if (null !== $this->replicatedDataSize) {
            $res['replicatedDataSize'] = $this->replicatedDataSize;
        }

        if (null !== $this->replicationFlowSize) {
            $res['replicationFlowSize'] = $this->replicationFlowSize;
        }

        if (null !== $this->totalDataSize) {
            $res['totalDataSize'] = $this->totalDataSize;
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
        if (isset($map['dateTime'])) {
            $model->dateTime = $map['dateTime'];
        }

        if (isset($map['projectName'])) {
            $model->projectName = $map['projectName'];
        }

        if (isset($map['replicatedDataSize'])) {
            $model->replicatedDataSize = $map['replicatedDataSize'];
        }

        if (isset($map['replicationFlowSize'])) {
            $model->replicationFlowSize = $map['replicationFlowSize'];
        }

        if (isset($map['totalDataSize'])) {
            $model->totalDataSize = $map['totalDataSize'];
        }

        return $model;
    }
}
