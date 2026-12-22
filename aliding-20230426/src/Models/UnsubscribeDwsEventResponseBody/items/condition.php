<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Aliding\V20230426\Models\UnsubscribeDwsEventResponseBody\items;

use AlibabaCloud\Dara\Model;

class condition extends Model
{
    /**
     * @var string[]
     */
    public $calendarIds;

    /**
     * @var string[]
     */
    public $changeTypes;

    /**
     * @var string
     */
    public $openConversationId;

    /**
     * @var string
     */
    public $resourceId;

    /**
     * @var string
     */
    public $resourceType;

    /**
     * @var string[]
     */
    public $roleTypes;

    /**
     * @var string
     */
    public $targetUserId;
    protected $_name = [
        'calendarIds' => 'calendarIds',
        'changeTypes' => 'changeTypes',
        'openConversationId' => 'openConversationId',
        'resourceId' => 'resourceId',
        'resourceType' => 'resourceType',
        'roleTypes' => 'roleTypes',
        'targetUserId' => 'targetUserId',
    ];

    public function validate()
    {
        if (\is_array($this->calendarIds)) {
            Model::validateArray($this->calendarIds);
        }
        if (\is_array($this->changeTypes)) {
            Model::validateArray($this->changeTypes);
        }
        if (\is_array($this->roleTypes)) {
            Model::validateArray($this->roleTypes);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->calendarIds) {
            if (\is_array($this->calendarIds)) {
                $res['calendarIds'] = [];
                $n1 = 0;
                foreach ($this->calendarIds as $item1) {
                    $res['calendarIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->changeTypes) {
            if (\is_array($this->changeTypes)) {
                $res['changeTypes'] = [];
                $n1 = 0;
                foreach ($this->changeTypes as $item1) {
                    $res['changeTypes'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->openConversationId) {
            $res['openConversationId'] = $this->openConversationId;
        }

        if (null !== $this->resourceId) {
            $res['resourceId'] = $this->resourceId;
        }

        if (null !== $this->resourceType) {
            $res['resourceType'] = $this->resourceType;
        }

        if (null !== $this->roleTypes) {
            if (\is_array($this->roleTypes)) {
                $res['roleTypes'] = [];
                $n1 = 0;
                foreach ($this->roleTypes as $item1) {
                    $res['roleTypes'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->targetUserId) {
            $res['targetUserId'] = $this->targetUserId;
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
        if (isset($map['calendarIds'])) {
            if (!empty($map['calendarIds'])) {
                $model->calendarIds = [];
                $n1 = 0;
                foreach ($map['calendarIds'] as $item1) {
                    $model->calendarIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['changeTypes'])) {
            if (!empty($map['changeTypes'])) {
                $model->changeTypes = [];
                $n1 = 0;
                foreach ($map['changeTypes'] as $item1) {
                    $model->changeTypes[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['openConversationId'])) {
            $model->openConversationId = $map['openConversationId'];
        }

        if (isset($map['resourceId'])) {
            $model->resourceId = $map['resourceId'];
        }

        if (isset($map['resourceType'])) {
            $model->resourceType = $map['resourceType'];
        }

        if (isset($map['roleTypes'])) {
            if (!empty($map['roleTypes'])) {
                $model->roleTypes = [];
                $n1 = 0;
                foreach ($map['roleTypes'] as $item1) {
                    $model->roleTypes[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['targetUserId'])) {
            $model->targetUserId = $map['targetUserId'];
        }

        return $model;
    }
}
