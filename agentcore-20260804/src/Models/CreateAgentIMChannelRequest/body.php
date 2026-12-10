<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentCore\V20260804\Models\CreateAgentIMChannelRequest;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AgentCore\V20260804\Models\CreateAgentIMChannelRequest\body\channelConfig;

class body extends Model
{
    /**
     * @var channelConfig
     */
    public $channelConfig;

    /**
     * @var string
     */
    public $channelType;

    /**
     * @var string[]
     */
    public $credential;

    /**
     * @var bool
     */
    public $enabled;

    /**
     * @var string
     */
    public $protocolType;

    /**
     * @var string
     */
    public $serviceEndpointId;
    protected $_name = [
        'channelConfig' => 'channelConfig',
        'channelType' => 'channelType',
        'credential' => 'credential',
        'enabled' => 'enabled',
        'protocolType' => 'protocolType',
        'serviceEndpointId' => 'serviceEndpointId',
    ];

    public function validate()
    {
        if (null !== $this->channelConfig) {
            $this->channelConfig->validate();
        }
        if (\is_array($this->credential)) {
            Model::validateArray($this->credential);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->channelConfig) {
            $res['channelConfig'] = null !== $this->channelConfig ? $this->channelConfig->toArray($noStream) : $this->channelConfig;
        }

        if (null !== $this->channelType) {
            $res['channelType'] = $this->channelType;
        }

        if (null !== $this->credential) {
            if (\is_array($this->credential)) {
                $res['credential'] = [];
                foreach ($this->credential as $key1 => $value1) {
                    $res['credential'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->enabled) {
            $res['enabled'] = $this->enabled;
        }

        if (null !== $this->protocolType) {
            $res['protocolType'] = $this->protocolType;
        }

        if (null !== $this->serviceEndpointId) {
            $res['serviceEndpointId'] = $this->serviceEndpointId;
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
        if (isset($map['channelConfig'])) {
            $model->channelConfig = channelConfig::fromMap($map['channelConfig']);
        }

        if (isset($map['channelType'])) {
            $model->channelType = $map['channelType'];
        }

        if (isset($map['credential'])) {
            if (!empty($map['credential'])) {
                $model->credential = [];
                foreach ($map['credential'] as $key1 => $value1) {
                    $model->credential[$key1] = $value1;
                }
            }
        }

        if (isset($map['enabled'])) {
            $model->enabled = $map['enabled'];
        }

        if (isset($map['protocolType'])) {
            $model->protocolType = $map['protocolType'];
        }

        if (isset($map['serviceEndpointId'])) {
            $model->serviceEndpointId = $map['serviceEndpointId'];
        }

        return $model;
    }
}
