<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetCrossRegionReplicationTrendsResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetCrossRegionReplicationTrendsResponseBody\data\crossRegionReplicationTrends;

class data extends Model
{
    /**
     * @var crossRegionReplicationTrends[]
     */
    public $crossRegionReplicationTrends;
    protected $_name = [
        'crossRegionReplicationTrends' => 'crossRegionReplicationTrends',
    ];

    public function validate()
    {
        if (\is_array($this->crossRegionReplicationTrends)) {
            Model::validateArray($this->crossRegionReplicationTrends);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->crossRegionReplicationTrends) {
            if (\is_array($this->crossRegionReplicationTrends)) {
                $res['crossRegionReplicationTrends'] = [];
                $n1 = 0;
                foreach ($this->crossRegionReplicationTrends as $item1) {
                    $res['crossRegionReplicationTrends'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['crossRegionReplicationTrends'])) {
            if (!empty($map['crossRegionReplicationTrends'])) {
                $model->crossRegionReplicationTrends = [];
                $n1 = 0;
                foreach ($map['crossRegionReplicationTrends'] as $item1) {
                    $model->crossRegionReplicationTrends[$n1] = crossRegionReplicationTrends::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
