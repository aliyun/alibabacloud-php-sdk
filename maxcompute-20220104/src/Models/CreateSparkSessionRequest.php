<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models;

use AlibabaCloud\Dara\Model;

class CreateSparkSessionRequest extends Model
{
    /**
     * @var string[]
     */
    public $livyConfig;

    /**
     * @var string
     */
    public $livyName;

    /**
     * @var string
     */
    public $projectName;

    /**
     * @var string
     */
    public $quotaNickName;

    /**
     * @var string
     */
    public $sparkConfig;
    protected $_name = [
        'livyConfig' => 'livyConfig',
        'livyName' => 'livyName',
        'projectName' => 'projectName',
        'quotaNickName' => 'quotaNickName',
        'sparkConfig' => 'sparkConfig',
    ];

    public function validate()
    {
        if (\is_array($this->livyConfig)) {
            Model::validateArray($this->livyConfig);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->livyConfig) {
            if (\is_array($this->livyConfig)) {
                $res['livyConfig'] = [];
                foreach ($this->livyConfig as $key1 => $value1) {
                    $res['livyConfig'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->livyName) {
            $res['livyName'] = $this->livyName;
        }

        if (null !== $this->projectName) {
            $res['projectName'] = $this->projectName;
        }

        if (null !== $this->quotaNickName) {
            $res['quotaNickName'] = $this->quotaNickName;
        }

        if (null !== $this->sparkConfig) {
            $res['sparkConfig'] = $this->sparkConfig;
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
        if (isset($map['livyConfig'])) {
            if (!empty($map['livyConfig'])) {
                $model->livyConfig = [];
                foreach ($map['livyConfig'] as $key1 => $value1) {
                    $model->livyConfig[$key1] = $value1;
                }
            }
        }

        if (isset($map['livyName'])) {
            $model->livyName = $map['livyName'];
        }

        if (isset($map['projectName'])) {
            $model->projectName = $map['projectName'];
        }

        if (isset($map['quotaNickName'])) {
            $model->quotaNickName = $map['quotaNickName'];
        }

        if (isset($map['sparkConfig'])) {
            $model->sparkConfig = $map['sparkConfig'];
        }

        return $model;
    }
}
