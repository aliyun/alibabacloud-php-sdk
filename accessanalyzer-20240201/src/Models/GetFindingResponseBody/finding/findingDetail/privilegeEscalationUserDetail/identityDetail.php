<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingResponseBody\finding\findingDetail\privilegeEscalationUserDetail;

use AlibabaCloud\Dara\Model;

class identityDetail extends Model
{
    /**
     * @var string
     */
    public $createdTime;

    /**
     * @var string
     */
    public $id;

    /**
     * @var string
     */
    public $lastActiveTime;
    protected $_name = [
        'createdTime' => 'CreatedTime',
        'id' => 'Id',
        'lastActiveTime' => 'LastActiveTime',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->createdTime) {
            $res['CreatedTime'] = $this->createdTime;
        }

        if (null !== $this->id) {
            $res['Id'] = $this->id;
        }

        if (null !== $this->lastActiveTime) {
            $res['LastActiveTime'] = $this->lastActiveTime;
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
        if (isset($map['CreatedTime'])) {
            $model->createdTime = $map['CreatedTime'];
        }

        if (isset($map['Id'])) {
            $model->id = $map['Id'];
        }

        if (isset($map['LastActiveTime'])) {
            $model->lastActiveTime = $map['LastActiveTime'];
        }

        return $model;
    }
}
