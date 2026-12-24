<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpGetBucketStatisticsResponseBody\stat;

use AlibabaCloud\Dara\Model;

class sensitiveIdentifyStat extends Model
{
    /**
     * @var int
     */
    public $identifiedCount;

    /**
     * @var int
     */
    public $sensitiveCount;

    /**
     * @var int
     */
    public $total;
    protected $_name = [
        'identifiedCount' => 'IdentifiedCount',
        'sensitiveCount' => 'SensitiveCount',
        'total' => 'Total',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->identifiedCount) {
            $res['IdentifiedCount'] = $this->identifiedCount;
        }

        if (null !== $this->sensitiveCount) {
            $res['SensitiveCount'] = $this->sensitiveCount;
        }

        if (null !== $this->total) {
            $res['Total'] = $this->total;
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
        if (isset($map['IdentifiedCount'])) {
            $model->identifiedCount = $map['IdentifiedCount'];
        }

        if (isset($map['SensitiveCount'])) {
            $model->sensitiveCount = $map['SensitiveCount'];
        }

        if (isset($map['Total'])) {
            $model->total = $map['Total'];
        }

        return $model;
    }
}
