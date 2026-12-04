<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetAutoClusterEstimatedUtilityByProjectResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var int
     */
    public $benefitJobCount;

    /**
     * @var float
     */
    public $cuUsage;

    /**
     * @var string
     */
    public $date;

    /**
     * @var float
     */
    public $savedCu;

    /**
     * @var float
     */
    public $savedShuffle;

    /**
     * @var float
     */
    public $savedTime;
    protected $_name = [
        'benefitJobCount' => 'benefitJobCount',
        'cuUsage' => 'cuUsage',
        'date' => 'date',
        'savedCu' => 'savedCu',
        'savedShuffle' => 'savedShuffle',
        'savedTime' => 'savedTime',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->benefitJobCount) {
            $res['benefitJobCount'] = $this->benefitJobCount;
        }

        if (null !== $this->cuUsage) {
            $res['cuUsage'] = $this->cuUsage;
        }

        if (null !== $this->date) {
            $res['date'] = $this->date;
        }

        if (null !== $this->savedCu) {
            $res['savedCu'] = $this->savedCu;
        }

        if (null !== $this->savedShuffle) {
            $res['savedShuffle'] = $this->savedShuffle;
        }

        if (null !== $this->savedTime) {
            $res['savedTime'] = $this->savedTime;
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
        if (isset($map['benefitJobCount'])) {
            $model->benefitJobCount = $map['benefitJobCount'];
        }

        if (isset($map['cuUsage'])) {
            $model->cuUsage = $map['cuUsage'];
        }

        if (isset($map['date'])) {
            $model->date = $map['date'];
        }

        if (isset($map['savedCu'])) {
            $model->savedCu = $map['savedCu'];
        }

        if (isset($map['savedShuffle'])) {
            $model->savedShuffle = $map['savedShuffle'];
        }

        if (isset($map['savedTime'])) {
            $model->savedTime = $map['savedTime'];
        }

        return $model;
    }
}
