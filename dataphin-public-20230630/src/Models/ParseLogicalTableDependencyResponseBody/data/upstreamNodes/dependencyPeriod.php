<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\ParseLogicalTableDependencyResponseBody\data\upstreamNodes;

use AlibabaCloud\Dara\Model;

class dependencyPeriod extends Model
{
    /**
     * @var string
     */
    public $dependencyPeriodType;

    /**
     * @var int
     */
    public $periodOffset;
    protected $_name = [
        'dependencyPeriodType' => 'DependencyPeriodType',
        'periodOffset' => 'PeriodOffset',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->dependencyPeriodType) {
            $res['DependencyPeriodType'] = $this->dependencyPeriodType;
        }

        if (null !== $this->periodOffset) {
            $res['PeriodOffset'] = $this->periodOffset;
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
        if (isset($map['DependencyPeriodType'])) {
            $model->dependencyPeriodType = $map['DependencyPeriodType'];
        }

        if (isset($map['PeriodOffset'])) {
            $model->periodOffset = $map['PeriodOffset'];
        }

        return $model;
    }
}
