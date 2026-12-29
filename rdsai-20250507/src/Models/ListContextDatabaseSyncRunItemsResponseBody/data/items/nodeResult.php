<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\RdsAi\V20250507\Models\ListContextDatabaseSyncRunItemsResponseBody\data\items;

use AlibabaCloud\Dara\Model;

class nodeResult extends Model
{
    /**
     * @var bool
     */
    public $displayNameConflict;

    /**
     * @var bool
     */
    public $parentConflict;

    /**
     * @var string
     */
    public $targetNodeId;

    /**
     * @var string
     */
    public $targetNodeType;
    protected $_name = [
        'displayNameConflict' => 'DisplayNameConflict',
        'parentConflict' => 'ParentConflict',
        'targetNodeId' => 'TargetNodeId',
        'targetNodeType' => 'TargetNodeType',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->displayNameConflict) {
            $res['DisplayNameConflict'] = $this->displayNameConflict;
        }

        if (null !== $this->parentConflict) {
            $res['ParentConflict'] = $this->parentConflict;
        }

        if (null !== $this->targetNodeId) {
            $res['TargetNodeId'] = $this->targetNodeId;
        }

        if (null !== $this->targetNodeType) {
            $res['TargetNodeType'] = $this->targetNodeType;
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
        if (isset($map['DisplayNameConflict'])) {
            $model->displayNameConflict = $map['DisplayNameConflict'];
        }

        if (isset($map['ParentConflict'])) {
            $model->parentConflict = $map['ParentConflict'];
        }

        if (isset($map['TargetNodeId'])) {
            $model->targetNodeId = $map['TargetNodeId'];
        }

        if (isset($map['TargetNodeType'])) {
            $model->targetNodeType = $map['TargetNodeType'];
        }

        return $model;
    }
}
