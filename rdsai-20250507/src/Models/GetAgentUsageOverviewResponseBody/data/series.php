<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\RdsAi\V20250507\Models\GetAgentUsageOverviewResponseBody\data;

use AlibabaCloud\Dara\Model;

class series extends Model
{
    /**
     * @var string
     */
    public $credits;

    /**
     * @var string
     */
    public $day;

    /**
     * @var string
     */
    public $key;
    protected $_name = [
        'credits' => 'Credits',
        'day' => 'Day',
        'key' => 'Key',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->credits) {
            $res['Credits'] = $this->credits;
        }

        if (null !== $this->day) {
            $res['Day'] = $this->day;
        }

        if (null !== $this->key) {
            $res['Key'] = $this->key;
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
        if (isset($map['Credits'])) {
            $model->credits = $map['Credits'];
        }

        if (isset($map['Day'])) {
            $model->day = $map['Day'];
        }

        if (isset($map['Key'])) {
            $model->key = $map['Key'];
        }

        return $model;
    }
}
