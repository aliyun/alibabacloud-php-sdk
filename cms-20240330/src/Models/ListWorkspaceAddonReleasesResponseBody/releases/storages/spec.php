<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models\ListWorkspaceAddonReleasesResponseBody\releases\storages;

use AlibabaCloud\Dara\Model;

class spec extends Model
{
    /**
     * @var string
     */
    public $entityId;

    /**
     * @var string
     */
    public $instance;

    /**
     * @var string
     */
    public $instanceName;

    /**
     * @var string
     */
    public $project;

    /**
     * @var string
     */
    public $region;

    /**
     * @var string
     */
    public $shareScope;

    /**
     * @var string
     */
    public $storageType;

    /**
     * @var string
     */
    public $userId;

    /**
     * @var string
     */
    public $workspace;
    protected $_name = [
        'entityId' => 'entityId',
        'instance' => 'instance',
        'instanceName' => 'instanceName',
        'project' => 'project',
        'region' => 'region',
        'shareScope' => 'shareScope',
        'storageType' => 'storageType',
        'userId' => 'userId',
        'workspace' => 'workspace',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->entityId) {
            $res['entityId'] = $this->entityId;
        }

        if (null !== $this->instance) {
            $res['instance'] = $this->instance;
        }

        if (null !== $this->instanceName) {
            $res['instanceName'] = $this->instanceName;
        }

        if (null !== $this->project) {
            $res['project'] = $this->project;
        }

        if (null !== $this->region) {
            $res['region'] = $this->region;
        }

        if (null !== $this->shareScope) {
            $res['shareScope'] = $this->shareScope;
        }

        if (null !== $this->storageType) {
            $res['storageType'] = $this->storageType;
        }

        if (null !== $this->userId) {
            $res['userId'] = $this->userId;
        }

        if (null !== $this->workspace) {
            $res['workspace'] = $this->workspace;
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
        if (isset($map['entityId'])) {
            $model->entityId = $map['entityId'];
        }

        if (isset($map['instance'])) {
            $model->instance = $map['instance'];
        }

        if (isset($map['instanceName'])) {
            $model->instanceName = $map['instanceName'];
        }

        if (isset($map['project'])) {
            $model->project = $map['project'];
        }

        if (isset($map['region'])) {
            $model->region = $map['region'];
        }

        if (isset($map['shareScope'])) {
            $model->shareScope = $map['shareScope'];
        }

        if (isset($map['storageType'])) {
            $model->storageType = $map['storageType'];
        }

        if (isset($map['userId'])) {
            $model->userId = $map['userId'];
        }

        if (isset($map['workspace'])) {
            $model->workspace = $map['workspace'];
        }

        return $model;
    }
}
