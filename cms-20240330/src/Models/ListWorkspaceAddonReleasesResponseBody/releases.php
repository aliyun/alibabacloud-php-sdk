<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models\ListWorkspaceAddonReleasesResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListWorkspaceAddonReleasesResponseBody\releases\entityQueries;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListWorkspaceAddonReleasesResponseBody\releases\storages;

class releases extends Model
{
    /**
     * @var string
     */
    public $addonName;

    /**
     * @var string
     */
    public $entityGroupId;

    /**
     * @var entityQueries[]
     */
    public $entityQueries;

    /**
     * @var string
     */
    public $envType;

    /**
     * @var string
     */
    public $policyId;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var string
     */
    public $releaseId;

    /**
     * @var string
     */
    public $releaseName;

    /**
     * @var string
     */
    public $status;

    /**
     * @var storages[]
     */
    public $storages;

    /**
     * @var string
     */
    public $workspace;
    protected $_name = [
        'addonName' => 'addonName',
        'entityGroupId' => 'entityGroupId',
        'entityQueries' => 'entityQueries',
        'envType' => 'envType',
        'policyId' => 'policyId',
        'regionId' => 'regionId',
        'releaseId' => 'releaseId',
        'releaseName' => 'releaseName',
        'status' => 'status',
        'storages' => 'storages',
        'workspace' => 'workspace',
    ];

    public function validate()
    {
        if (\is_array($this->entityQueries)) {
            Model::validateArray($this->entityQueries);
        }
        if (\is_array($this->storages)) {
            Model::validateArray($this->storages);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->addonName) {
            $res['addonName'] = $this->addonName;
        }

        if (null !== $this->entityGroupId) {
            $res['entityGroupId'] = $this->entityGroupId;
        }

        if (null !== $this->entityQueries) {
            if (\is_array($this->entityQueries)) {
                $res['entityQueries'] = [];
                $n1 = 0;
                foreach ($this->entityQueries as $item1) {
                    $res['entityQueries'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->envType) {
            $res['envType'] = $this->envType;
        }

        if (null !== $this->policyId) {
            $res['policyId'] = $this->policyId;
        }

        if (null !== $this->regionId) {
            $res['regionId'] = $this->regionId;
        }

        if (null !== $this->releaseId) {
            $res['releaseId'] = $this->releaseId;
        }

        if (null !== $this->releaseName) {
            $res['releaseName'] = $this->releaseName;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
        }

        if (null !== $this->storages) {
            if (\is_array($this->storages)) {
                $res['storages'] = [];
                $n1 = 0;
                foreach ($this->storages as $item1) {
                    $res['storages'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['addonName'])) {
            $model->addonName = $map['addonName'];
        }

        if (isset($map['entityGroupId'])) {
            $model->entityGroupId = $map['entityGroupId'];
        }

        if (isset($map['entityQueries'])) {
            if (!empty($map['entityQueries'])) {
                $model->entityQueries = [];
                $n1 = 0;
                foreach ($map['entityQueries'] as $item1) {
                    $model->entityQueries[$n1] = entityQueries::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['envType'])) {
            $model->envType = $map['envType'];
        }

        if (isset($map['policyId'])) {
            $model->policyId = $map['policyId'];
        }

        if (isset($map['regionId'])) {
            $model->regionId = $map['regionId'];
        }

        if (isset($map['releaseId'])) {
            $model->releaseId = $map['releaseId'];
        }

        if (isset($map['releaseName'])) {
            $model->releaseName = $map['releaseName'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['storages'])) {
            if (!empty($map['storages'])) {
                $model->storages = [];
                $n1 = 0;
                foreach ($map['storages'] as $item1) {
                    $model->storages[$n1] = storages::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['workspace'])) {
            $model->workspace = $map['workspace'];
        }

        return $model;
    }
}
