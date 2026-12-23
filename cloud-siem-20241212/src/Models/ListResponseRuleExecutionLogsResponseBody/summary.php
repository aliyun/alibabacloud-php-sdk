<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListResponseRuleExecutionLogsResponseBody;

use AlibabaCloud\Dara\Model;

class summary extends Model
{
    /**
     * @var int
     */
    public $executeCount;

    /**
     * @var int
     */
    public $matched;

    /**
     * @var int
     */
    public $notMatched;

    /**
     * @var int
     */
    public $total;

    /**
     * @var int
     */
    public $watchCount;
    protected $_name = [
        'executeCount' => 'ExecuteCount',
        'matched' => 'Matched',
        'notMatched' => 'NotMatched',
        'total' => 'Total',
        'watchCount' => 'WatchCount',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->executeCount) {
            $res['ExecuteCount'] = $this->executeCount;
        }

        if (null !== $this->matched) {
            $res['Matched'] = $this->matched;
        }

        if (null !== $this->notMatched) {
            $res['NotMatched'] = $this->notMatched;
        }

        if (null !== $this->total) {
            $res['Total'] = $this->total;
        }

        if (null !== $this->watchCount) {
            $res['WatchCount'] = $this->watchCount;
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
        if (isset($map['ExecuteCount'])) {
            $model->executeCount = $map['ExecuteCount'];
        }

        if (isset($map['Matched'])) {
            $model->matched = $map['Matched'];
        }

        if (isset($map['NotMatched'])) {
            $model->notMatched = $map['NotMatched'];
        }

        if (isset($map['Total'])) {
            $model->total = $map['Total'];
        }

        if (isset($map['WatchCount'])) {
            $model->watchCount = $map['WatchCount'];
        }

        return $model;
    }
}
