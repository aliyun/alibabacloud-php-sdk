<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models\DescribeNotificationTargetsResponseBody\targets;

use AlibabaCloud\Dara\Model;

class channels extends Model
{
    /**
     * @var string
     */
    public $address;

    /**
     * @var string
     */
    public $channelType;

    /**
     * @var bool
     */
    public $verified;
    protected $_name = [
        'address' => 'address',
        'channelType' => 'channelType',
        'verified' => 'verified',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->address) {
            $res['address'] = $this->address;
        }

        if (null !== $this->channelType) {
            $res['channelType'] = $this->channelType;
        }

        if (null !== $this->verified) {
            $res['verified'] = $this->verified;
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
        if (isset($map['address'])) {
            $model->address = $map['address'];
        }

        if (isset($map['channelType'])) {
            $model->channelType = $map['channelType'];
        }

        if (isset($map['verified'])) {
            $model->verified = $map['verified'];
        }

        return $model;
    }
}
