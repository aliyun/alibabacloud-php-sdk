<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataworkspublic\V20240518\Models;

use AlibabaCloud\Dara\Model;

class CreateCrossCloudExportPipelineRunRequest extends Model
{
    /**
     * @var int
     */
    public $deploymentEnvironmentId;

    /**
     * @var string
     */
    public $description;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string[]
     */
    public $objectIds;

    /**
     * @var int
     */
    public $projectId;
    protected $_name = [
        'deploymentEnvironmentId' => 'DeploymentEnvironmentId',
        'description' => 'Description',
        'name' => 'Name',
        'objectIds' => 'ObjectIds',
        'projectId' => 'ProjectId',
    ];

    public function validate()
    {
        if (\is_array($this->objectIds)) {
            Model::validateArray($this->objectIds);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->deploymentEnvironmentId) {
            $res['DeploymentEnvironmentId'] = $this->deploymentEnvironmentId;
        }

        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->objectIds) {
            if (\is_array($this->objectIds)) {
                $res['ObjectIds'] = [];
                $n1 = 0;
                foreach ($this->objectIds as $item1) {
                    $res['ObjectIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->projectId) {
            $res['ProjectId'] = $this->projectId;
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
        if (isset($map['DeploymentEnvironmentId'])) {
            $model->deploymentEnvironmentId = $map['DeploymentEnvironmentId'];
        }

        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['ObjectIds'])) {
            if (!empty($map['ObjectIds'])) {
                $model->objectIds = [];
                $n1 = 0;
                foreach ($map['ObjectIds'] as $item1) {
                    $model->objectIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['ProjectId'])) {
            $model->projectId = $map['ProjectId'];
        }

        return $model;
    }
}
