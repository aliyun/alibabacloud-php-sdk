<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Polardb\V20170801\Models;

use AlibabaCloud\Dara\Model;

class ModifyAIDBClusterModelRequest extends Model
{
    /**
     * @var string
     */
    public $customOssBucketName;

    /**
     * @var string
     */
    public $customOssBucketPath;

    /**
     * @var string
     */
    public $DBClusterId;

    /**
     * @var string
     */
    public $directCommand;

    /**
     * @var string
     */
    public $displayModelName;

    /**
     * @var bool
     */
    public $dryRun;

    /**
     * @var string[]
     */
    public $environmentVariables;

    /**
     * @var string
     */
    public $expectedRegistrationVersion;

    /**
     * @var string
     */
    public $modelName;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var string
     */
    public $registryPassword;

    /**
     * @var string
     */
    public $registryUsername;

    /**
     * @var string[]
     */
    public $removeEnvironmentVariables;

    /**
     * @var bool
     */
    public $resetInstanceOverride;

    /**
     * @var string
     */
    public $restartMode;

    /**
     * @var string
     */
    public $scope;

    /**
     * @var string
     */
    public $userImage;

    /**
     * @var int
     */
    public $workerBatchSize;
    protected $_name = [
        'customOssBucketName' => 'CustomOssBucketName',
        'customOssBucketPath' => 'CustomOssBucketPath',
        'DBClusterId' => 'DBClusterId',
        'directCommand' => 'DirectCommand',
        'displayModelName' => 'DisplayModelName',
        'dryRun' => 'DryRun',
        'environmentVariables' => 'EnvironmentVariables',
        'expectedRegistrationVersion' => 'ExpectedRegistrationVersion',
        'modelName' => 'ModelName',
        'regionId' => 'RegionId',
        'registryPassword' => 'RegistryPassword',
        'registryUsername' => 'RegistryUsername',
        'removeEnvironmentVariables' => 'RemoveEnvironmentVariables',
        'resetInstanceOverride' => 'ResetInstanceOverride',
        'restartMode' => 'RestartMode',
        'scope' => 'Scope',
        'userImage' => 'UserImage',
        'workerBatchSize' => 'WorkerBatchSize',
    ];

    public function validate()
    {
        if (\is_array($this->environmentVariables)) {
            Model::validateArray($this->environmentVariables);
        }
        if (\is_array($this->removeEnvironmentVariables)) {
            Model::validateArray($this->removeEnvironmentVariables);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->customOssBucketName) {
            $res['CustomOssBucketName'] = $this->customOssBucketName;
        }

        if (null !== $this->customOssBucketPath) {
            $res['CustomOssBucketPath'] = $this->customOssBucketPath;
        }

        if (null !== $this->DBClusterId) {
            $res['DBClusterId'] = $this->DBClusterId;
        }

        if (null !== $this->directCommand) {
            $res['DirectCommand'] = $this->directCommand;
        }

        if (null !== $this->displayModelName) {
            $res['DisplayModelName'] = $this->displayModelName;
        }

        if (null !== $this->dryRun) {
            $res['DryRun'] = $this->dryRun;
        }

        if (null !== $this->environmentVariables) {
            if (\is_array($this->environmentVariables)) {
                $res['EnvironmentVariables'] = [];
                foreach ($this->environmentVariables as $key1 => $value1) {
                    $res['EnvironmentVariables'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->expectedRegistrationVersion) {
            $res['ExpectedRegistrationVersion'] = $this->expectedRegistrationVersion;
        }

        if (null !== $this->modelName) {
            $res['ModelName'] = $this->modelName;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->registryPassword) {
            $res['RegistryPassword'] = $this->registryPassword;
        }

        if (null !== $this->registryUsername) {
            $res['RegistryUsername'] = $this->registryUsername;
        }

        if (null !== $this->removeEnvironmentVariables) {
            if (\is_array($this->removeEnvironmentVariables)) {
                $res['RemoveEnvironmentVariables'] = [];
                $n1 = 0;
                foreach ($this->removeEnvironmentVariables as $item1) {
                    $res['RemoveEnvironmentVariables'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->resetInstanceOverride) {
            $res['ResetInstanceOverride'] = $this->resetInstanceOverride;
        }

        if (null !== $this->restartMode) {
            $res['RestartMode'] = $this->restartMode;
        }

        if (null !== $this->scope) {
            $res['Scope'] = $this->scope;
        }

        if (null !== $this->userImage) {
            $res['UserImage'] = $this->userImage;
        }

        if (null !== $this->workerBatchSize) {
            $res['WorkerBatchSize'] = $this->workerBatchSize;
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
        if (isset($map['CustomOssBucketName'])) {
            $model->customOssBucketName = $map['CustomOssBucketName'];
        }

        if (isset($map['CustomOssBucketPath'])) {
            $model->customOssBucketPath = $map['CustomOssBucketPath'];
        }

        if (isset($map['DBClusterId'])) {
            $model->DBClusterId = $map['DBClusterId'];
        }

        if (isset($map['DirectCommand'])) {
            $model->directCommand = $map['DirectCommand'];
        }

        if (isset($map['DisplayModelName'])) {
            $model->displayModelName = $map['DisplayModelName'];
        }

        if (isset($map['DryRun'])) {
            $model->dryRun = $map['DryRun'];
        }

        if (isset($map['EnvironmentVariables'])) {
            if (!empty($map['EnvironmentVariables'])) {
                $model->environmentVariables = [];
                foreach ($map['EnvironmentVariables'] as $key1 => $value1) {
                    $model->environmentVariables[$key1] = $value1;
                }
            }
        }

        if (isset($map['ExpectedRegistrationVersion'])) {
            $model->expectedRegistrationVersion = $map['ExpectedRegistrationVersion'];
        }

        if (isset($map['ModelName'])) {
            $model->modelName = $map['ModelName'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['RegistryPassword'])) {
            $model->registryPassword = $map['RegistryPassword'];
        }

        if (isset($map['RegistryUsername'])) {
            $model->registryUsername = $map['RegistryUsername'];
        }

        if (isset($map['RemoveEnvironmentVariables'])) {
            if (!empty($map['RemoveEnvironmentVariables'])) {
                $model->removeEnvironmentVariables = [];
                $n1 = 0;
                foreach ($map['RemoveEnvironmentVariables'] as $item1) {
                    $model->removeEnvironmentVariables[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['ResetInstanceOverride'])) {
            $model->resetInstanceOverride = $map['ResetInstanceOverride'];
        }

        if (isset($map['RestartMode'])) {
            $model->restartMode = $map['RestartMode'];
        }

        if (isset($map['Scope'])) {
            $model->scope = $map['Scope'];
        }

        if (isset($map['UserImage'])) {
            $model->userImage = $map['UserImage'];
        }

        if (isset($map['WorkerBatchSize'])) {
            $model->workerBatchSize = $map['WorkerBatchSize'];
        }

        return $model;
    }
}
