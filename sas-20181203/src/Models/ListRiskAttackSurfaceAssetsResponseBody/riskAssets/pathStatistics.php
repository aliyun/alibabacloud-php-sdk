<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models\ListRiskAttackSurfaceAssetsResponseBody\riskAssets;

use AlibabaCloud\Dara\Model;

class pathStatistics extends Model
{
    /**
     * @var int
     */
    public $highCnt;

    /**
     * @var int
     */
    public $lowCnt;

    /**
     * @var int
     */
    public $mediumCnt;
    protected $_name = [
        'highCnt' => 'HighCnt',
        'lowCnt' => 'LowCnt',
        'mediumCnt' => 'MediumCnt',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->highCnt) {
            $res['HighCnt'] = $this->highCnt;
        }

        if (null !== $this->lowCnt) {
            $res['LowCnt'] = $this->lowCnt;
        }

        if (null !== $this->mediumCnt) {
            $res['MediumCnt'] = $this->mediumCnt;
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
        if (isset($map['HighCnt'])) {
            $model->highCnt = $map['HighCnt'];
        }

        if (isset($map['LowCnt'])) {
            $model->lowCnt = $map['LowCnt'];
        }

        if (isset($map['MediumCnt'])) {
            $model->mediumCnt = $map['MediumCnt'];
        }

        return $model;
    }
}
