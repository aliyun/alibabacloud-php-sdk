<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingsStatisticsResponseBody\findingsStatistics\overPrivilegedFindingsStatistics;

use AlibabaCloud\Dara\Model;

class topAccounts extends Model
{
    /**
     * @var string
     */
    public $accountId;

    /**
     * @var int
     */
    public $activeFindingsCount;

    /**
     * @var int[]
     */
    public $details;
    protected $_name = [
        'accountId' => 'AccountId',
        'activeFindingsCount' => 'ActiveFindingsCount',
        'details' => 'Details',
    ];

    public function validate()
    {
        if (\is_array($this->details)) {
            Model::validateArray($this->details);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->accountId) {
            $res['AccountId'] = $this->accountId;
        }

        if (null !== $this->activeFindingsCount) {
            $res['ActiveFindingsCount'] = $this->activeFindingsCount;
        }

        if (null !== $this->details) {
            if (\is_array($this->details)) {
                $res['Details'] = [];
                foreach ($this->details as $key1 => $value1) {
                    $res['Details'][$key1] = $value1;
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
        if (isset($map['AccountId'])) {
            $model->accountId = $map['AccountId'];
        }

        if (isset($map['ActiveFindingsCount'])) {
            $model->activeFindingsCount = $map['ActiveFindingsCount'];
        }

        if (isset($map['Details'])) {
            if (!empty($map['Details'])) {
                $model->details = [];
                foreach ($map['Details'] as $key1 => $value1) {
                    $model->details[$key1] = $value1;
                }
            }
        }

        return $model;
    }
}
