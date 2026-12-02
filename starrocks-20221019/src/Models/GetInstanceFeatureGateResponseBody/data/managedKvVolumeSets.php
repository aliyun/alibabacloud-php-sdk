<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Starrocks\V20221019\Models\GetInstanceFeatureGateResponseBody\data;

use AlibabaCloud\Dara\Model;

class managedKvVolumeSets extends Model
{
    /**
     * @var string
     */
    public $dataVolume;

    /**
     * @var string
     */
    public $setId;

    /**
     * @var string
     */
    public $walVolume;

    /**
     * @var string
     */
    public $warehouseName;
    protected $_name = [
        'dataVolume' => 'dataVolume',
        'setId' => 'setId',
        'walVolume' => 'walVolume',
        'warehouseName' => 'warehouseName',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->dataVolume) {
            $res['dataVolume'] = $this->dataVolume;
        }

        if (null !== $this->setId) {
            $res['setId'] = $this->setId;
        }

        if (null !== $this->walVolume) {
            $res['walVolume'] = $this->walVolume;
        }

        if (null !== $this->warehouseName) {
            $res['warehouseName'] = $this->warehouseName;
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
        if (isset($map['dataVolume'])) {
            $model->dataVolume = $map['dataVolume'];
        }

        if (isset($map['setId'])) {
            $model->setId = $map['setId'];
        }

        if (isset($map['walVolume'])) {
            $model->walVolume = $map['walVolume'];
        }

        if (isset($map['warehouseName'])) {
            $model->warehouseName = $map['warehouseName'];
        }

        return $model;
    }
}
