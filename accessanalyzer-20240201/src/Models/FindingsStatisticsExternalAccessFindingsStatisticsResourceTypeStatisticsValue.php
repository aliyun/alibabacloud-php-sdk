<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models;

use AlibabaCloud\Dara\Model;

class FindingsStatisticsExternalAccessFindingsStatisticsResourceTypeStatisticsValue extends Model
{
    /**
     * @var int
     */
    public $totalActiveCrossAccount;

    /**
     * @var int
     */
    public $totalActivePublic;
    protected $_name = [
        'totalActiveCrossAccount' => 'TotalActiveCrossAccount',
        'totalActivePublic' => 'TotalActivePublic',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->totalActiveCrossAccount) {
            $res['TotalActiveCrossAccount'] = $this->totalActiveCrossAccount;
        }

        if (null !== $this->totalActivePublic) {
            $res['TotalActivePublic'] = $this->totalActivePublic;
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
        if (isset($map['TotalActiveCrossAccount'])) {
            $model->totalActiveCrossAccount = $map['TotalActiveCrossAccount'];
        }

        if (isset($map['TotalActivePublic'])) {
            $model->totalActivePublic = $map['TotalActivePublic'];
        }

        return $model;
    }
}
