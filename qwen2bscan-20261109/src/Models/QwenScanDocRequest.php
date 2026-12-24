<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Qwen2BScan\V20261109\Models;

use AlibabaCloud\Dara\Model;

class QwenScanDocRequest extends Model
{
    /**
     * @var string
     */
    public $dataBase64;

    /**
     * @var string
     */
    public $dataType;

    /**
     * @var string
     */
    public $dataUrl;

    /**
     * @var string
     */
    public $inputConfigs;

    /**
     * @var string
     */
    public $serviceOption;
    protected $_name = [
        'dataBase64' => 'dataBase64',
        'dataType' => 'dataType',
        'dataUrl' => 'dataUrl',
        'inputConfigs' => 'inputConfigs',
        'serviceOption' => 'serviceOption',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->dataBase64) {
            $res['dataBase64'] = $this->dataBase64;
        }

        if (null !== $this->dataType) {
            $res['dataType'] = $this->dataType;
        }

        if (null !== $this->dataUrl) {
            $res['dataUrl'] = $this->dataUrl;
        }

        if (null !== $this->inputConfigs) {
            $res['inputConfigs'] = $this->inputConfigs;
        }

        if (null !== $this->serviceOption) {
            $res['serviceOption'] = $this->serviceOption;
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
        if (isset($map['dataBase64'])) {
            $model->dataBase64 = $map['dataBase64'];
        }

        if (isset($map['dataType'])) {
            $model->dataType = $map['dataType'];
        }

        if (isset($map['dataUrl'])) {
            $model->dataUrl = $map['dataUrl'];
        }

        if (isset($map['inputConfigs'])) {
            $model->inputConfigs = $map['inputConfigs'];
        }

        if (isset($map['serviceOption'])) {
            $model->serviceOption = $map['serviceOption'];
        }

        return $model;
    }
}
