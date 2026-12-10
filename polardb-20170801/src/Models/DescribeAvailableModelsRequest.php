<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Polardb\V20170801\Models;

use AlibabaCloud\Dara\Model;

class DescribeAvailableModelsRequest extends Model
{
    /**
     * @var string
     */
    public $deployForm;

    /**
     * @var string
     */
    public $kubeType;

    /**
     * @var string
     */
    public $modelName;

    /**
     * @var string
     */
    public $modelType;

    /**
     * @var bool
     */
    public $pricingOnly;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var string
     */
    public $tuneArch;
    protected $_name = [
        'deployForm' => 'DeployForm',
        'kubeType' => 'KubeType',
        'modelName' => 'ModelName',
        'modelType' => 'ModelType',
        'pricingOnly' => 'PricingOnly',
        'regionId' => 'RegionId',
        'tuneArch' => 'TuneArch',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->deployForm) {
            $res['DeployForm'] = $this->deployForm;
        }

        if (null !== $this->kubeType) {
            $res['KubeType'] = $this->kubeType;
        }

        if (null !== $this->modelName) {
            $res['ModelName'] = $this->modelName;
        }

        if (null !== $this->modelType) {
            $res['ModelType'] = $this->modelType;
        }

        if (null !== $this->pricingOnly) {
            $res['PricingOnly'] = $this->pricingOnly;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->tuneArch) {
            $res['TuneArch'] = $this->tuneArch;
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
        if (isset($map['DeployForm'])) {
            $model->deployForm = $map['DeployForm'];
        }

        if (isset($map['KubeType'])) {
            $model->kubeType = $map['KubeType'];
        }

        if (isset($map['ModelName'])) {
            $model->modelName = $map['ModelName'];
        }

        if (isset($map['ModelType'])) {
            $model->modelType = $map['ModelType'];
        }

        if (isset($map['PricingOnly'])) {
            $model->pricingOnly = $map['PricingOnly'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['TuneArch'])) {
            $model->tuneArch = $map['TuneArch'];
        }

        return $model;
    }
}
