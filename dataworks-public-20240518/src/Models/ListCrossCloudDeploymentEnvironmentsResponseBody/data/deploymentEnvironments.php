<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataworkspublic\V20240518\Models\ListCrossCloudDeploymentEnvironmentsResponseBody\data;

use AlibabaCloud\Dara\Model;

class deploymentEnvironments extends Model
{
    /**
     * @var int
     */
    public $deploymentEnvironmentId;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $status;
    protected $_name = [
        'deploymentEnvironmentId' => 'DeploymentEnvironmentId',
        'name' => 'Name',
        'status' => 'Status',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->deploymentEnvironmentId) {
            $res['DeploymentEnvironmentId'] = $this->deploymentEnvironmentId;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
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

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        return $model;
    }
}
