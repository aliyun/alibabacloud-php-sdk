<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dms\V20250414\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dms\V20250414\Models\DescribeDataAgentUserPermissionsRequest\databaseScopes;

class DescribeDataAgentUserPermissionsRequest extends Model
{
    /**
     * @var databaseScopes[]
     */
    public $databaseScopes;

    /**
     * @var string
     */
    public $userKey;

    /**
     * @var string
     */
    public $workspaceId;
    protected $_name = [
        'databaseScopes' => 'DatabaseScopes',
        'userKey' => 'UserKey',
        'workspaceId' => 'WorkspaceId',
    ];

    public function validate()
    {
        if (\is_array($this->databaseScopes)) {
            Model::validateArray($this->databaseScopes);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->databaseScopes) {
            if (\is_array($this->databaseScopes)) {
                $res['DatabaseScopes'] = [];
                $n1 = 0;
                foreach ($this->databaseScopes as $item1) {
                    $res['DatabaseScopes'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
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
            if (!empty($map['DatabaseScopes'])) {
                $model->databaseScopes = [];
                $n1 = 0;
                foreach ($map['DatabaseScopes'] as $item1) {
                    $model->databaseScopes[$n1] = databaseScopes::fromMap($item1);
                    ++$n1;
                }
            }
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
