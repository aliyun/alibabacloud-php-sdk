<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingsStatisticsResponseBody\findingsStatistics\overPrivilegedFindingsStatistics;

use AlibabaCloud\Dara\Model;

class overPrivilegedTypeStatistics extends Model
{
    /**
     * @var int
     */
    public $activeFindingsCount;

    /**
     * @var string
     */
    public $overPrivilegedType;
    protected $_name = [
        'activeFindingsCount' => 'ActiveFindingsCount',
        'overPrivilegedType' => 'OverPrivilegedType',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->activeFindingsCount) {
            $res['ActiveFindingsCount'] = $this->activeFindingsCount;
        }

        if (null !== $this->overPrivilegedType) {
            $res['OverPrivilegedType'] = $this->overPrivilegedType;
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
        if (isset($map['ActiveFindingsCount'])) {
            $model->activeFindingsCount = $map['ActiveFindingsCount'];
        }

        if (isset($map['OverPrivilegedType'])) {
            $model->overPrivilegedType = $map['OverPrivilegedType'];
        }

        return $model;
    }
}
