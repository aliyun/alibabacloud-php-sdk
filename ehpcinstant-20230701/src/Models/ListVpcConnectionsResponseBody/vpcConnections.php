<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\EhpcInstant\V20230701\Models\ListVpcConnectionsResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\ListVpcConnectionsResponseBody\vpcConnections\managedVpc;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\ListVpcConnectionsResponseBody\vpcConnections\userVpc;

class vpcConnections extends Model
{
    /**
     * @var string
     */
    public $createTime;

    /**
     * @var string
     */
    public $description;

    /**
     * @var managedVpc
     */
    public $managedVpc;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $updateTime;

    /**
     * @var userVpc
     */
    public $userVpc;

    /**
     * @var string
     */
    public $vpcConnectionId;
    protected $_name = [
        'createTime' => 'CreateTime',
        'description' => 'Description',
        'managedVpc' => 'ManagedVpc',
        'name' => 'Name',
        'status' => 'Status',
        'updateTime' => 'UpdateTime',
        'userVpc' => 'UserVpc',
        'vpcConnectionId' => 'VpcConnectionId',
    ];

    public function validate()
    {
        if (null !== $this->managedVpc) {
            $this->managedVpc->validate();
        }
        if (null !== $this->userVpc) {
            $this->userVpc->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->createTime) {
            $res['CreateTime'] = $this->createTime;
        }

        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->managedVpc) {
            $res['ManagedVpc'] = null !== $this->managedVpc ? $this->managedVpc->toArray($noStream) : $this->managedVpc;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->updateTime) {
            $res['UpdateTime'] = $this->updateTime;
        }

        if (null !== $this->userVpc) {
            $res['UserVpc'] = null !== $this->userVpc ? $this->userVpc->toArray($noStream) : $this->userVpc;
        }

        if (null !== $this->vpcConnectionId) {
            $res['VpcConnectionId'] = $this->vpcConnectionId;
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
        if (isset($map['CreateTime'])) {
            $model->createTime = $map['CreateTime'];
        }

        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['ManagedVpc'])) {
            $model->managedVpc = managedVpc::fromMap($map['ManagedVpc']);
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['UpdateTime'])) {
            $model->updateTime = $map['UpdateTime'];
        }

        if (isset($map['UserVpc'])) {
            $model->userVpc = userVpc::fromMap($map['UserVpc']);
        }

        if (isset($map['VpcConnectionId'])) {
            $model->vpcConnectionId = $map['VpcConnectionId'];
        }

        return $model;
    }
}
