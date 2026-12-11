<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\STAROps\V20260428\Models\GetMissionResponseBody;

use AlibabaCloud\Dara\Model;

class configuration extends Model
{
    /**
     * @var int
     */
    public $credits;

    /**
     * @var mixed[]
     */
    public $customConfig;

    /**
     * @var bool
     */
    public $enableShareToken;

    /**
     * @var string
     */
    public $modelConfig;

    /**
     * @var string
     */
    public $plan;
    protected $_name = [
        'credits' => 'credits',
        'customConfig' => 'customConfig',
        'enableShareToken' => 'enableShareToken',
        'modelConfig' => 'modelConfig',
        'plan' => 'plan',
    ];

    public function validate()
    {
        if (\is_array($this->customConfig)) {
            Model::validateArray($this->customConfig);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->credits) {
            $res['credits'] = $this->credits;
        }

        if (null !== $this->customConfig) {
            if (\is_array($this->customConfig)) {
                $res['customConfig'] = [];
                foreach ($this->customConfig as $key1 => $value1) {
                    $res['customConfig'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->enableShareToken) {
            $res['enableShareToken'] = $this->enableShareToken;
        }

        if (null !== $this->modelConfig) {
            $res['modelConfig'] = $this->modelConfig;
        }

        if (null !== $this->plan) {
            $res['plan'] = $this->plan;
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
        if (isset($map['credits'])) {
            $model->credits = $map['credits'];
        }

        if (isset($map['customConfig'])) {
            if (!empty($map['customConfig'])) {
                $model->customConfig = [];
                foreach ($map['customConfig'] as $key1 => $value1) {
                    $model->customConfig[$key1] = $value1;
                }
            }
        }

        if (isset($map['enableShareToken'])) {
            $model->enableShareToken = $map['enableShareToken'];
        }

        if (isset($map['modelConfig'])) {
            $model->modelConfig = $map['modelConfig'];
        }

        if (isset($map['plan'])) {
            $model->plan = $map['plan'];
        }

        return $model;
    }
}
