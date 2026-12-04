<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models;

use AlibabaCloud\Dara\Model;

class UpdateComputePayAsYouGoQuotaRequest extends Model
{
    /**
     * @var bool
     */
    public $enablePriority;

    /**
     * @var bool
     */
    public $forceReservedMin;

    /**
     * @var string
     */
    public $nickname;

    /**
     * @var string
     */
    public $schedulerType;

    /**
     * @var int
     */
    public $singleJobCULimit;
    protected $_name = [
        'enablePriority' => 'enablePriority',
        'forceReservedMin' => 'forceReservedMin',
        'nickname' => 'nickname',
        'schedulerType' => 'schedulerType',
        'singleJobCULimit' => 'singleJobCULimit',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->enablePriority) {
            $res['enablePriority'] = $this->enablePriority;
        }

        if (null !== $this->forceReservedMin) {
            $res['forceReservedMin'] = $this->forceReservedMin;
        }

        if (null !== $this->nickname) {
            $res['nickname'] = $this->nickname;
        }

        if (null !== $this->schedulerType) {
            $res['schedulerType'] = $this->schedulerType;
        }

        if (null !== $this->singleJobCULimit) {
            $res['singleJobCULimit'] = $this->singleJobCULimit;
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
        if (isset($map['enablePriority'])) {
            $model->enablePriority = $map['enablePriority'];
        }

        if (isset($map['forceReservedMin'])) {
            $model->forceReservedMin = $map['forceReservedMin'];
        }

        if (isset($map['nickname'])) {
            $model->nickname = $map['nickname'];
        }

        if (isset($map['schedulerType'])) {
            $model->schedulerType = $map['schedulerType'];
        }

        if (isset($map['singleJobCULimit'])) {
            $model->singleJobCULimit = $map['singleJobCULimit'];
        }

        return $model;
    }
}
