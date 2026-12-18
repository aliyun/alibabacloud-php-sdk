<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Eflocontroller\V20221215\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\UpdateNodeGroupRequest\networkOptions;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\UpdateNodeGroupRequest\systemDisk;

class UpdateNodeGroupRequest extends Model
{
    /**
     * @var bool
     */
    public $fileSystemMountEnabled;

    /**
     * @var string
     */
    public $imageId;

    /**
     * @var string
     */
    public $keyPairName;

    /**
     * @var string
     */
    public $loginPassword;

    /**
     * @var networkOptions
     */
    public $networkOptions;

    /**
     * @var string
     */
    public $newNodeGroupName;

    /**
     * @var string
     */
    public $nodeGroupId;

    /**
     * @var string
     */
    public $ramRoleName;

    /**
     * @var systemDisk
     */
    public $systemDisk;

    /**
     * @var string
     */
    public $userData;
    protected $_name = [
        'fileSystemMountEnabled' => 'FileSystemMountEnabled',
        'imageId' => 'ImageId',
        'keyPairName' => 'KeyPairName',
        'loginPassword' => 'LoginPassword',
        'networkOptions' => 'NetworkOptions',
        'newNodeGroupName' => 'NewNodeGroupName',
        'nodeGroupId' => 'NodeGroupId',
        'ramRoleName' => 'RamRoleName',
        'systemDisk' => 'SystemDisk',
        'userData' => 'UserData',
    ];

    public function validate()
    {
        if (null !== $this->networkOptions) {
            $this->networkOptions->validate();
        }
        if (null !== $this->systemDisk) {
            $this->systemDisk->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->fileSystemMountEnabled) {
            $res['FileSystemMountEnabled'] = $this->fileSystemMountEnabled;
        }

        if (null !== $this->imageId) {
            $res['ImageId'] = $this->imageId;
        }

        if (null !== $this->keyPairName) {
            $res['KeyPairName'] = $this->keyPairName;
        }

        if (null !== $this->loginPassword) {
            $res['LoginPassword'] = $this->loginPassword;
        }

        if (null !== $this->networkOptions) {
            $res['NetworkOptions'] = null !== $this->networkOptions ? $this->networkOptions->toArray($noStream) : $this->networkOptions;
        }

        if (null !== $this->newNodeGroupName) {
            $res['NewNodeGroupName'] = $this->newNodeGroupName;
        }

        if (null !== $this->nodeGroupId) {
            $res['NodeGroupId'] = $this->nodeGroupId;
        }

        if (null !== $this->ramRoleName) {
            $res['RamRoleName'] = $this->ramRoleName;
        }

        if (null !== $this->systemDisk) {
            $res['SystemDisk'] = null !== $this->systemDisk ? $this->systemDisk->toArray($noStream) : $this->systemDisk;
        }

        if (null !== $this->userData) {
            $res['UserData'] = $this->userData;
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
        if (isset($map['FileSystemMountEnabled'])) {
            $model->fileSystemMountEnabled = $map['FileSystemMountEnabled'];
        }

        if (isset($map['ImageId'])) {
            $model->imageId = $map['ImageId'];
        }

        if (isset($map['KeyPairName'])) {
            $model->keyPairName = $map['KeyPairName'];
        }

        if (isset($map['LoginPassword'])) {
            $model->loginPassword = $map['LoginPassword'];
        }

        if (isset($map['NetworkOptions'])) {
            $model->networkOptions = networkOptions::fromMap($map['NetworkOptions']);
        }

        if (isset($map['NewNodeGroupName'])) {
            $model->newNodeGroupName = $map['NewNodeGroupName'];
        }

        if (isset($map['NodeGroupId'])) {
            $model->nodeGroupId = $map['NodeGroupId'];
        }

        if (isset($map['RamRoleName'])) {
            $model->ramRoleName = $map['RamRoleName'];
        }

        if (isset($map['SystemDisk'])) {
            $model->systemDisk = systemDisk::fromMap($map['SystemDisk']);
        }

        if (isset($map['UserData'])) {
            $model->userData = $map['UserData'];
        }

        return $model;
    }
}
