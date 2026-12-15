<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingResponseBody\finding\findingDetail\privilegeEscalationUserDetail\serviceDetails;

use AlibabaCloud\Dara\Model;

class actionDetails extends Model
{
    /**
     * @var string
     */
    public $actionName;

    /**
     * @var bool
     */
    public $isPrivilege;

    /**
     * @var string
     */
    public $lastAccessedTime;
    protected $_name = [
        'actionName' => 'ActionName',
        'isPrivilege' => 'IsPrivilege',
        'lastAccessedTime' => 'LastAccessedTime',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->actionName) {
            $res['ActionName'] = $this->actionName;
        }

        if (null !== $this->isPrivilege) {
            $res['IsPrivilege'] = $this->isPrivilege;
        }

        if (null !== $this->lastAccessedTime) {
            $res['LastAccessedTime'] = $this->lastAccessedTime;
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
        if (isset($map['ActionName'])) {
            $model->actionName = $map['ActionName'];
        }

        if (isset($map['IsPrivilege'])) {
            $model->isPrivilege = $map['IsPrivilege'];
        }

        if (isset($map['LastAccessedTime'])) {
            $model->lastAccessedTime = $map['LastAccessedTime'];
        }

        return $model;
    }
}
