<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingsStatisticsResponseBody\findingsStatistics;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingsStatisticsResponseBody\findingsStatistics\overPrivilegedFindingsStatistics\overPrivilegedTypeStatistics;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingsStatisticsResponseBody\findingsStatistics\overPrivilegedFindingsStatistics\topAccounts;

class overPrivilegedFindingsStatistics extends Model
{
    /**
     * @var overPrivilegedTypeStatistics[]
     */
    public $overPrivilegedTypeStatistics;

    /**
     * @var topAccounts[]
     */
    public $topAccounts;

    /**
     * @var int
     */
    public $totalActiveFindings;

    /**
     * @var int
     */
    public $totalArchivedFindings;

    /**
     * @var int
     */
    public $totalResolvedFindings;
    protected $_name = [
        'overPrivilegedTypeStatistics' => 'OverPrivilegedTypeStatistics',
        'topAccounts' => 'TopAccounts',
        'totalActiveFindings' => 'TotalActiveFindings',
        'totalArchivedFindings' => 'TotalArchivedFindings',
        'totalResolvedFindings' => 'TotalResolvedFindings',
    ];

    public function validate()
    {
        if (\is_array($this->overPrivilegedTypeStatistics)) {
            Model::validateArray($this->overPrivilegedTypeStatistics);
        }
        if (\is_array($this->topAccounts)) {
            Model::validateArray($this->topAccounts);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->overPrivilegedTypeStatistics) {
            if (\is_array($this->overPrivilegedTypeStatistics)) {
                $res['OverPrivilegedTypeStatistics'] = [];
                $n1 = 0;
                foreach ($this->overPrivilegedTypeStatistics as $item1) {
                    $res['OverPrivilegedTypeStatistics'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->topAccounts) {
            if (\is_array($this->topAccounts)) {
                $res['TopAccounts'] = [];
                $n1 = 0;
                foreach ($this->topAccounts as $item1) {
                    $res['TopAccounts'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->totalActiveFindings) {
            $res['TotalActiveFindings'] = $this->totalActiveFindings;
        }

        if (null !== $this->totalArchivedFindings) {
            $res['TotalArchivedFindings'] = $this->totalArchivedFindings;
        }

        if (null !== $this->totalResolvedFindings) {
            $res['TotalResolvedFindings'] = $this->totalResolvedFindings;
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
        if (isset($map['OverPrivilegedTypeStatistics'])) {
            if (!empty($map['OverPrivilegedTypeStatistics'])) {
                $model->overPrivilegedTypeStatistics = [];
                $n1 = 0;
                foreach ($map['OverPrivilegedTypeStatistics'] as $item1) {
                    $model->overPrivilegedTypeStatistics[$n1] = overPrivilegedTypeStatistics::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['TopAccounts'])) {
            if (!empty($map['TopAccounts'])) {
                $model->topAccounts = [];
                $n1 = 0;
                foreach ($map['TopAccounts'] as $item1) {
                    $model->topAccounts[$n1] = topAccounts::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['TotalActiveFindings'])) {
            $model->totalActiveFindings = $map['TotalActiveFindings'];
        }

        if (isset($map['TotalArchivedFindings'])) {
            $model->totalArchivedFindings = $map['TotalArchivedFindings'];
        }

        if (isset($map['TotalResolvedFindings'])) {
            $model->totalResolvedFindings = $map['TotalResolvedFindings'];
        }

        return $model;
    }
}
