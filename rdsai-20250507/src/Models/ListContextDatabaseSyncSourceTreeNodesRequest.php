<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\RdsAi\V20250507\Models;

use AlibabaCloud\Dara\Model;

class ListContextDatabaseSyncSourceTreeNodesRequest extends Model
{
    /**
     * @var string
     */
    public $discoveryScope;

    /**
     * @var int
     */
    public $pageSize;

    /**
     * @var string
     */
    public $parentKey;

    /**
     * @var string
     */
    public $sourceId;

    /**
     * @var string
     */
    public $workspaceId;
    protected $_name = [
        'discoveryScope' => 'DiscoveryScope',
        'pageSize' => 'PageSize',
        'parentKey' => 'ParentKey',
        'sourceId' => 'SourceId',
        'workspaceId' => 'WorkspaceId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->discoveryScope) {
            $res['DiscoveryScope'] = $this->discoveryScope;
        }

        if (null !== $this->pageSize) {
            $res['PageSize'] = $this->pageSize;
        }

        if (null !== $this->parentKey) {
            $res['ParentKey'] = $this->parentKey;
        }

        if (null !== $this->sourceId) {
            $res['SourceId'] = $this->sourceId;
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
        if (isset($map['DiscoveryScope'])) {
            $model->discoveryScope = $map['DiscoveryScope'];
        }

        if (isset($map['PageSize'])) {
            $model->pageSize = $map['PageSize'];
        }

        if (isset($map['ParentKey'])) {
            $model->parentKey = $map['ParentKey'];
        }

        if (isset($map['SourceId'])) {
            $model->sourceId = $map['SourceId'];
        }

        if (isset($map['WorkspaceId'])) {
            $model->workspaceId = $map['WorkspaceId'];
        }

        return $model;
    }
}
