<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ada\V20260701\Models;

use AlibabaCloud\Dara\Model;

class ExecuteDashboardQueriesRequest extends Model
{
    /**
     * @var bool
     */
    public $autoPin;

    /**
     * @var string
     */
    public $dashboardId;

    /**
     * @var string
     */
    public $dashboardVersion;

    /**
     * @var string
     */
    public $filterValues;

    /**
     * @var string[]
     */
    public $queryIds;

    /**
     * @var bool
     */
    public $reuseSucceededResults;
    protected $_name = [
        'autoPin' => 'AutoPin',
        'dashboardId' => 'DashboardId',
        'dashboardVersion' => 'DashboardVersion',
        'filterValues' => 'FilterValues',
        'queryIds' => 'QueryIds',
        'reuseSucceededResults' => 'ReuseSucceededResults',
    ];

    public function validate()
    {
        if (\is_array($this->queryIds)) {
            Model::validateArray($this->queryIds);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->autoPin) {
            $res['AutoPin'] = $this->autoPin;
        }

        if (null !== $this->dashboardId) {
            $res['DashboardId'] = $this->dashboardId;
        }

        if (null !== $this->dashboardVersion) {
            $res['DashboardVersion'] = $this->dashboardVersion;
        }

        if (null !== $this->filterValues) {
            $res['FilterValues'] = $this->filterValues;
        }

        if (null !== $this->queryIds) {
            if (\is_array($this->queryIds)) {
                $res['QueryIds'] = [];
                $n1 = 0;
                foreach ($this->queryIds as $item1) {
                    $res['QueryIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->reuseSucceededResults) {
            $res['ReuseSucceededResults'] = $this->reuseSucceededResults;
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
        if (isset($map['AutoPin'])) {
            $model->autoPin = $map['AutoPin'];
        }

        if (isset($map['DashboardId'])) {
            $model->dashboardId = $map['DashboardId'];
        }

        if (isset($map['DashboardVersion'])) {
            $model->dashboardVersion = $map['DashboardVersion'];
        }

        if (isset($map['FilterValues'])) {
            $model->filterValues = $map['FilterValues'];
        }

        if (isset($map['QueryIds'])) {
            if (!empty($map['QueryIds'])) {
                $model->queryIds = [];
                $n1 = 0;
                foreach ($map['QueryIds'] as $item1) {
                    $model->queryIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['ReuseSucceededResults'])) {
            $model->reuseSucceededResults = $map['ReuseSucceededResults'];
        }

        return $model;
    }
}
