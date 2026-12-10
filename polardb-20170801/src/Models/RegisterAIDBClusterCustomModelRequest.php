<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Polardb\V20170801\Models;

use AlibabaCloud\Dara\Model;

class RegisterAIDBClusterCustomModelRequest extends Model
{
    /**
     * @var string
     */
    public $baseModel;

    /**
     * @var string[]
     */
    public $containerEnv;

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
    public $DBInstanceClass;

    /**
     * @var string
     */
    public $directCommand;

    /**
     * @var string
     */
    public $displayModelName;

    /**
     * @var string
     */
    public $imageName;

    /**
     * @var string
     */
    public $inferenceEngine;

    /**
     * @var string
     */
    public $modelName;

    /**
     * @var string[]
     */
    public $modelParams;

    /**
     * @var string
     */
    public $pfsInstanceId;

    /**
     * @var string
     */
    public $pfsPath;

    /**
     * @var string
     */
    public $publicWeightId;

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
     * @var string
     */
    public $source;
    protected $_name = [
        'baseModel' => 'BaseModel',
        'containerEnv' => 'ContainerEnv',
        'customOssBucketName' => 'CustomOssBucketName',
        'customOssBucketPath' => 'CustomOssBucketPath',
        'DBInstanceClass' => 'DBInstanceClass',
        'directCommand' => 'DirectCommand',
        'displayModelName' => 'DisplayModelName',
        'imageName' => 'ImageName',
        'inferenceEngine' => 'InferenceEngine',
        'modelName' => 'ModelName',
        'modelParams' => 'ModelParams',
        'pfsInstanceId' => 'PfsInstanceId',
        'pfsPath' => 'PfsPath',
        'publicWeightId' => 'PublicWeightId',
        'regionId' => 'RegionId',
        'registryPassword' => 'RegistryPassword',
        'registryUsername' => 'RegistryUsername',
        'source' => 'Source',
    ];

    public function validate()
    {
        if (\is_array($this->containerEnv)) {
            Model::validateArray($this->containerEnv);
        }
        if (\is_array($this->modelParams)) {
            Model::validateArray($this->modelParams);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->baseModel) {
            $res['BaseModel'] = $this->baseModel;
        }

        if (null !== $this->containerEnv) {
            if (\is_array($this->containerEnv)) {
                $res['ContainerEnv'] = [];
                foreach ($this->containerEnv as $key1 => $value1) {
                    $res['ContainerEnv'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->customOssBucketName) {
            $res['CustomOssBucketName'] = $this->customOssBucketName;
        }

        if (null !== $this->customOssBucketPath) {
            $res['CustomOssBucketPath'] = $this->customOssBucketPath;
        }

        if (null !== $this->DBInstanceClass) {
            $res['DBInstanceClass'] = $this->DBInstanceClass;
        }

        if (null !== $this->directCommand) {
            $res['DirectCommand'] = $this->directCommand;
        }

        if (null !== $this->displayModelName) {
            $res['DisplayModelName'] = $this->displayModelName;
        }

        if (null !== $this->imageName) {
            $res['ImageName'] = $this->imageName;
        }

        if (null !== $this->inferenceEngine) {
            $res['InferenceEngine'] = $this->inferenceEngine;
        }

        if (null !== $this->modelName) {
            $res['ModelName'] = $this->modelName;
        }

        if (null !== $this->modelParams) {
            if (\is_array($this->modelParams)) {
                $res['ModelParams'] = [];
                foreach ($this->modelParams as $key1 => $value1) {
                    $res['ModelParams'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->pfsInstanceId) {
            $res['PfsInstanceId'] = $this->pfsInstanceId;
        }

        if (null !== $this->pfsPath) {
            $res['PfsPath'] = $this->pfsPath;
        }

        if (null !== $this->publicWeightId) {
            $res['PublicWeightId'] = $this->publicWeightId;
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

        if (null !== $this->source) {
            $res['Source'] = $this->source;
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
        if (isset($map['BaseModel'])) {
            $model->baseModel = $map['BaseModel'];
        }

        if (isset($map['ContainerEnv'])) {
            if (!empty($map['ContainerEnv'])) {
                $model->containerEnv = [];
                foreach ($map['ContainerEnv'] as $key1 => $value1) {
                    $model->containerEnv[$key1] = $value1;
                }
            }
        }

        if (isset($map['CustomOssBucketName'])) {
            $model->customOssBucketName = $map['CustomOssBucketName'];
        }

        if (isset($map['CustomOssBucketPath'])) {
            $model->customOssBucketPath = $map['CustomOssBucketPath'];
        }

        if (isset($map['DBInstanceClass'])) {
            $model->DBInstanceClass = $map['DBInstanceClass'];
        }

        if (isset($map['DirectCommand'])) {
            $model->directCommand = $map['DirectCommand'];
        }

        if (isset($map['DisplayModelName'])) {
            $model->displayModelName = $map['DisplayModelName'];
        }

        if (isset($map['ImageName'])) {
            $model->imageName = $map['ImageName'];
        }

        if (isset($map['InferenceEngine'])) {
            $model->inferenceEngine = $map['InferenceEngine'];
        }

        if (isset($map['ModelName'])) {
            $model->modelName = $map['ModelName'];
        }

        if (isset($map['ModelParams'])) {
            if (!empty($map['ModelParams'])) {
                $model->modelParams = [];
                foreach ($map['ModelParams'] as $key1 => $value1) {
                    $model->modelParams[$key1] = $value1;
                }
            }
        }

        if (isset($map['PfsInstanceId'])) {
            $model->pfsInstanceId = $map['PfsInstanceId'];
        }

        if (isset($map['PfsPath'])) {
            $model->pfsPath = $map['PfsPath'];
        }

        if (isset($map['PublicWeightId'])) {
            $model->publicWeightId = $map['PublicWeightId'];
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

        if (isset($map['Source'])) {
            $model->source = $map['Source'];
        }

        return $model;
    }
}
