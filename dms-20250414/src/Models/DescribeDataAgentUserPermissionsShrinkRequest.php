<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dms\V20250414\Models;

use AlibabaCloud\Dara\Model;

class DescribeDataAgentUserPermissionsShrinkRequest extends Model
{
    /**
     * @var string
     */
    public $databaseScopesShrink;

    /**
     * @var string
     */
    public $userKey;

    /**
     * @var string
     */
    public $workspaceId;
    protected $_name = [
        'databaseScopesShrink' => 'DatabaseScopes',
        'userKey' => 'UserKey',
        'workspaceId' => 'WorkspaceId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->databaseScopesShrink) {
            $res['DatabaseScopes'] = $this->databaseScopesShrink;
        }

        if (null !== $this->userKey) {
            $res['UserKey'] = $this->userKey;
        }

        if (null !== $this->workspaceId) {
            $res['WorkspaceId'] = $this->workspaceId;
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
        if (isset($map['DatabaseScopes'])) {
            $model->databaseScopesShrink = $map['DatabaseScopes'];
        }

        if (isset($map['UserKey'])) {
            $model->userKey = $map['UserKey'];
        }

        if (isset($map['WorkspaceId'])) {
            $model->workspaceId = $map['WorkspaceId'];
        }

        return $model;
    }
}
