<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\RdsAi\V20250507\Models;

use AlibabaCloud\Dara\Model;

class StartContextDatabaseSyncSourceDiscoveryRequest extends Model
{
    /**
     * @var string
     */
    public $clientToken;

    /**
     * @var string
     */
    public $discoveryScope;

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
        'clientToken' => 'ClientToken',
        'discoveryScope' => 'DiscoveryScope',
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
        if (null !== $this->clientToken) {
            $res['ClientToken'] = $this->clientToken;
        }

        if (null !== $this->discoveryScope) {
            $res['DiscoveryScope'] = $this->discoveryScope;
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
        if (isset($map['ClientToken'])) {
            $model->clientToken = $map['ClientToken'];
        }

        if (isset($map['DiscoveryScope'])) {
            $model->discoveryScope = $map['DiscoveryScope'];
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
