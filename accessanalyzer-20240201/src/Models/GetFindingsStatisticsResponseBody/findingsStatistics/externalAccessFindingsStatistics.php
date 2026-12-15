<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingsStatisticsResponseBody\findingsStatistics;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\FindingsStatisticsExternalAccessFindingsStatisticsResourceTypeStatisticsValue;

class externalAccessFindingsStatistics extends Model
{
    /**
     * @var FindingsStatisticsExternalAccessFindingsStatisticsResourceTypeStatisticsValue[]
     */
    public $resourceTypeStatistics;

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
        'resourceTypeStatistics' => 'ResourceTypeStatistics',
        'totalActiveFindings' => 'TotalActiveFindings',
        'totalArchivedFindings' => 'TotalArchivedFindings',
        'totalResolvedFindings' => 'TotalResolvedFindings',
    ];

    public function validate()
    {
        if (\is_array($this->resourceTypeStatistics)) {
            Model::validateArray($this->resourceTypeStatistics);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->resourceTypeStatistics) {
            if (\is_array($this->resourceTypeStatistics)) {
                $res['ResourceTypeStatistics'] = [];
                foreach ($this->resourceTypeStatistics as $key1 => $value1) {
                    $res['ResourceTypeStatistics'][$key1] = null !== $value1 ? $value1->toArray($noStream) : $value1;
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
        if (isset($map['ResourceTypeStatistics'])) {
            if (!empty($map['ResourceTypeStatistics'])) {
                $model->resourceTypeStatistics = [];
                foreach ($map['ResourceTypeStatistics'] as $key1 => $value1) {
                    $model->resourceTypeStatistics[$key1] = FindingsStatisticsExternalAccessFindingsStatisticsResourceTypeStatisticsValue::fromMap($value1);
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
