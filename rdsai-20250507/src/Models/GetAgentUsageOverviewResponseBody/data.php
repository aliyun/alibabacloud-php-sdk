<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\RdsAi\V20250507\Models\GetAgentUsageOverviewResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\RdsAi\V20250507\Models\GetAgentUsageOverviewResponseBody\data\series;
use AlibabaCloud\SDK\RdsAi\V20250507\Models\GetAgentUsageOverviewResponseBody\data\totals;

class data extends Model
{
    /**
     * @var string
     */
    public $groupBy;

    /**
     * @var string
     */
    public $month;

    /**
     * @var series[]
     */
    public $series;

    /**
     * @var string
     */
    public $totalCredits;

    /**
     * @var totals
     */
    public $totals;
    protected $_name = [
        'groupBy' => 'GroupBy',
        'month' => 'Month',
        'series' => 'Series',
        'totalCredits' => 'TotalCredits',
        'totals' => 'Totals',
    ];

    public function validate()
    {
        if (\is_array($this->series)) {
            Model::validateArray($this->series);
        }
        if (null !== $this->totals) {
            $this->totals->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->groupBy) {
            $res['GroupBy'] = $this->groupBy;
        }

        if (null !== $this->month) {
            $res['Month'] = $this->month;
        }

        if (null !== $this->series) {
            if (\is_array($this->series)) {
                $res['Series'] = [];
                $n1 = 0;
                foreach ($this->series as $item1) {
                    $res['Series'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->totalCredits) {
            $res['TotalCredits'] = $this->totalCredits;
        }

        if (null !== $this->totals) {
            $res['Totals'] = null !== $this->totals ? $this->totals->toArray($noStream) : $this->totals;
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
        if (isset($map['GroupBy'])) {
            $model->groupBy = $map['GroupBy'];
        }

        if (isset($map['Month'])) {
            $model->month = $map['Month'];
        }

        if (isset($map['Series'])) {
            if (!empty($map['Series'])) {
                $model->series = [];
                $n1 = 0;
                foreach ($map['Series'] as $item1) {
                    $model->series[$n1] = series::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['TotalCredits'])) {
            $model->totalCredits = $map['TotalCredits'];
        }

        if (isset($map['Totals'])) {
            $model->totals = totals::fromMap($map['Totals']);
        }

        return $model;
    }
}
