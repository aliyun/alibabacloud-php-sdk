<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentCore\V20260804\Models\CreateMcpRequest;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AgentCore\V20260804\Models\CreateMcpRequest\body\auth;
use AlibabaCloud\SDK\AgentCore\V20260804\Models\CreateMcpRequest\body\deploymentConfig;
use AlibabaCloud\SDK\AgentCore\V20260804\Models\CreateMcpRequest\body\headerPassthrough;
use AlibabaCloud\SDK\AgentCore\V20260804\Models\CreateMcpRequest\body\virtualConfig;

class body extends Model
{
    /**
     * @var string[]
     */
    public $addresses;

    /**
     * @var auth
     */
    public $auth;

    /**
     * @var string
     */
    public $backendMcpProtocol;

    /**
     * @var string[]
     */
    public $customTags;

    /**
     * @var deploymentConfig
     */
    public $deploymentConfig;

    /**
     * @var string
     */
    public $description;

    /**
     * @var headerPassthrough
     */
    public $headerPassthrough;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $originProtocolVersion;

    /**
     * @var string
     */
    public $permissionMode;

    /**
     * @var string
     */
    public $protocol;

    /**
     * @var string
     */
    public $swaggerConfig;

    /**
     * @var string
     */
    public $type;

    /**
     * @var virtualConfig
     */
    public $virtualConfig;
    protected $_name = [
        'addresses' => 'addresses',
        'auth' => 'auth',
        'backendMcpProtocol' => 'backendMcpProtocol',
        'customTags' => 'customTags',
        'deploymentConfig' => 'deploymentConfig',
        'description' => 'description',
        'headerPassthrough' => 'headerPassthrough',
        'name' => 'name',
        'originProtocolVersion' => 'originProtocolVersion',
        'permissionMode' => 'permissionMode',
        'protocol' => 'protocol',
        'swaggerConfig' => 'swaggerConfig',
        'type' => 'type',
        'virtualConfig' => 'virtualConfig',
    ];

    public function validate()
    {
        if (\is_array($this->addresses)) {
            Model::validateArray($this->addresses);
        }
        if (null !== $this->auth) {
            $this->auth->validate();
        }
        if (\is_array($this->customTags)) {
            Model::validateArray($this->customTags);
        }
        if (null !== $this->deploymentConfig) {
            $this->deploymentConfig->validate();
        }
        if (null !== $this->headerPassthrough) {
            $this->headerPassthrough->validate();
        }
        if (null !== $this->virtualConfig) {
            $this->virtualConfig->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->addresses) {
            if (\is_array($this->addresses)) {
                $res['addresses'] = [];
                $n1 = 0;
                foreach ($this->addresses as $item1) {
                    $res['addresses'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->auth) {
            $res['auth'] = null !== $this->auth ? $this->auth->toArray($noStream) : $this->auth;
        }

        if (null !== $this->backendMcpProtocol) {
            $res['backendMcpProtocol'] = $this->backendMcpProtocol;
        }

        if (null !== $this->customTags) {
            if (\is_array($this->customTags)) {
                $res['customTags'] = [];
                $n1 = 0;
                foreach ($this->customTags as $item1) {
                    $res['customTags'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->deploymentConfig) {
            $res['deploymentConfig'] = null !== $this->deploymentConfig ? $this->deploymentConfig->toArray($noStream) : $this->deploymentConfig;
        }

        if (null !== $this->description) {
            $res['description'] = $this->description;
        }

        if (null !== $this->headerPassthrough) {
            $res['headerPassthrough'] = null !== $this->headerPassthrough ? $this->headerPassthrough->toArray($noStream) : $this->headerPassthrough;
        }

        if (null !== $this->name) {
            $res['name'] = $this->name;
        }

        if (null !== $this->originProtocolVersion) {
            $res['originProtocolVersion'] = $this->originProtocolVersion;
        }

        if (null !== $this->permissionMode) {
            $res['permissionMode'] = $this->permissionMode;
        }

        if (null !== $this->protocol) {
            $res['protocol'] = $this->protocol;
        }

        if (null !== $this->swaggerConfig) {
            $res['swaggerConfig'] = $this->swaggerConfig;
        }

        if (null !== $this->type) {
            $res['type'] = $this->type;
        }

        if (null !== $this->virtualConfig) {
            $res['virtualConfig'] = null !== $this->virtualConfig ? $this->virtualConfig->toArray($noStream) : $this->virtualConfig;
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
        if (isset($map['addresses'])) {
            if (!empty($map['addresses'])) {
                $model->addresses = [];
                $n1 = 0;
                foreach ($map['addresses'] as $item1) {
                    $model->addresses[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['auth'])) {
            $model->auth = auth::fromMap($map['auth']);
        }

        if (isset($map['backendMcpProtocol'])) {
            $model->backendMcpProtocol = $map['backendMcpProtocol'];
        }

        if (isset($map['customTags'])) {
            if (!empty($map['customTags'])) {
                $model->customTags = [];
                $n1 = 0;
                foreach ($map['customTags'] as $item1) {
                    $model->customTags[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['deploymentConfig'])) {
            $model->deploymentConfig = deploymentConfig::fromMap($map['deploymentConfig']);
        }

        if (isset($map['description'])) {
            $model->description = $map['description'];
        }

        if (isset($map['headerPassthrough'])) {
            $model->headerPassthrough = headerPassthrough::fromMap($map['headerPassthrough']);
        }

        if (isset($map['name'])) {
            $model->name = $map['name'];
        }

        if (isset($map['originProtocolVersion'])) {
            $model->originProtocolVersion = $map['originProtocolVersion'];
        }

        if (isset($map['permissionMode'])) {
            $model->permissionMode = $map['permissionMode'];
        }

        if (isset($map['protocol'])) {
            $model->protocol = $map['protocol'];
        }

        if (isset($map['swaggerConfig'])) {
            $model->swaggerConfig = $map['swaggerConfig'];
        }

        if (isset($map['type'])) {
            $model->type = $map['type'];
        }

        if (isset($map['virtualConfig'])) {
            $model->virtualConfig = virtualConfig::fromMap($map['virtualConfig']);
        }

        return $model;
    }
}
