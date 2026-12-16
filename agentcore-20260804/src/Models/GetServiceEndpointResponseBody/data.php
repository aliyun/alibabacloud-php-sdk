<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentCore\V20260804\Models\GetServiceEndpointResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AgentCore\V20260804\Models\GetServiceEndpointResponseBody\data\accessUrls;
use AlibabaCloud\SDK\AgentCore\V20260804\Models\GetServiceEndpointResponseBody\data\authentication;
use AlibabaCloud\SDK\AgentCore\V20260804\Models\GetServiceEndpointResponseBody\data\effectiveCapacity;
use AlibabaCloud\SDK\AgentCore\V20260804\Models\GetServiceEndpointResponseBody\data\elasticityPolicy;
use AlibabaCloud\SDK\AgentCore\V20260804\Models\GetServiceEndpointResponseBody\data\sessionCapacity;
use AlibabaCloud\SDK\AgentCore\V20260804\Models\GetServiceEndpointResponseBody\data\target;

class data extends Model
{
    /**
     * @var accessUrls[]
     */
    public $accessUrls;

    /**
     * @var authentication
     */
    public $authentication;

    /**
     * @var string
     */
    public $createdAt;

    /**
     * @var int
     */
    public $currentInstances;

    /**
     * @var effectiveCapacity
     */
    public $effectiveCapacity;

    /**
     * @var bool
     */
    public $effectivePublicAccessEnabled;

    /**
     * @var elasticityPolicy
     */
    public $elasticityPolicy;

    /**
     * @var string
     */
    public $endpointType;

    /**
     * @var string
     */
    public $name;

    /**
     * @var bool
     */
    public $publicAccessEnabled;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var string
     */
    public $serviceEndpointId;

    /**
     * @var sessionCapacity
     */
    public $sessionCapacity;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $statusReason;

    /**
     * @var string[]
     */
    public $supportedProtocols;

    /**
     * @var target
     */
    public $target;

    /**
     * @var string
     */
    public $updatedAt;

    /**
     * @var string
     */
    public $workspaceId;
    protected $_name = [
        'accessUrls' => 'accessUrls',
        'authentication' => 'authentication',
        'createdAt' => 'createdAt',
        'currentInstances' => 'currentInstances',
        'effectiveCapacity' => 'effectiveCapacity',
        'effectivePublicAccessEnabled' => 'effectivePublicAccessEnabled',
        'elasticityPolicy' => 'elasticityPolicy',
        'endpointType' => 'endpointType',
        'name' => 'name',
        'publicAccessEnabled' => 'publicAccessEnabled',
        'regionId' => 'regionId',
        'serviceEndpointId' => 'serviceEndpointId',
        'sessionCapacity' => 'sessionCapacity',
        'status' => 'status',
        'statusReason' => 'statusReason',
        'supportedProtocols' => 'supportedProtocols',
        'target' => 'target',
        'updatedAt' => 'updatedAt',
        'workspaceId' => 'workspaceId',
    ];

    public function validate()
    {
        if (\is_array($this->accessUrls)) {
            Model::validateArray($this->accessUrls);
        }
        if (null !== $this->authentication) {
            $this->authentication->validate();
        }
        if (null !== $this->effectiveCapacity) {
            $this->effectiveCapacity->validate();
        }
        if (null !== $this->elasticityPolicy) {
            $this->elasticityPolicy->validate();
        }
        if (null !== $this->sessionCapacity) {
            $this->sessionCapacity->validate();
        }
        if (\is_array($this->supportedProtocols)) {
            Model::validateArray($this->supportedProtocols);
        }
        if (null !== $this->target) {
            $this->target->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->accessUrls) {
            if (\is_array($this->accessUrls)) {
                $res['accessUrls'] = [];
                $n1 = 0;
                foreach ($this->accessUrls as $item1) {
                    $res['accessUrls'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->authentication) {
            $res['authentication'] = null !== $this->authentication ? $this->authentication->toArray($noStream) : $this->authentication;
        }

        if (null !== $this->createdAt) {
            $res['createdAt'] = $this->createdAt;
        }

        if (null !== $this->currentInstances) {
            $res['currentInstances'] = $this->currentInstances;
        }

        if (null !== $this->effectiveCapacity) {
            $res['effectiveCapacity'] = null !== $this->effectiveCapacity ? $this->effectiveCapacity->toArray($noStream) : $this->effectiveCapacity;
        }

        if (null !== $this->effectivePublicAccessEnabled) {
            $res['effectivePublicAccessEnabled'] = $this->effectivePublicAccessEnabled;
        }

        if (null !== $this->elasticityPolicy) {
            $res['elasticityPolicy'] = null !== $this->elasticityPolicy ? $this->elasticityPolicy->toArray($noStream) : $this->elasticityPolicy;
        }

        if (null !== $this->endpointType) {
            $res['endpointType'] = $this->endpointType;
        }

        if (null !== $this->name) {
            $res['name'] = $this->name;
        }

        if (null !== $this->publicAccessEnabled) {
            $res['publicAccessEnabled'] = $this->publicAccessEnabled;
        }

        if (null !== $this->regionId) {
            $res['regionId'] = $this->regionId;
        }

        if (null !== $this->serviceEndpointId) {
            $res['serviceEndpointId'] = $this->serviceEndpointId;
        }

        if (null !== $this->sessionCapacity) {
            $res['sessionCapacity'] = null !== $this->sessionCapacity ? $this->sessionCapacity->toArray($noStream) : $this->sessionCapacity;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
        }

        if (null !== $this->statusReason) {
            $res['statusReason'] = $this->statusReason;
        }

        if (null !== $this->supportedProtocols) {
            if (\is_array($this->supportedProtocols)) {
                $res['supportedProtocols'] = [];
                $n1 = 0;
                foreach ($this->supportedProtocols as $item1) {
                    $res['supportedProtocols'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->target) {
            $res['target'] = null !== $this->target ? $this->target->toArray($noStream) : $this->target;
        }

        if (null !== $this->updatedAt) {
            $res['updatedAt'] = $this->updatedAt;
        }

        if (null !== $this->workspaceId) {
            $res['workspaceId'] = $this->workspaceId;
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
        if (isset($map['accessUrls'])) {
            if (!empty($map['accessUrls'])) {
                $model->accessUrls = [];
                $n1 = 0;
                foreach ($map['accessUrls'] as $item1) {
                    $model->accessUrls[$n1] = accessUrls::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['authentication'])) {
            $model->authentication = authentication::fromMap($map['authentication']);
        }

        if (isset($map['createdAt'])) {
            $model->createdAt = $map['createdAt'];
        }

        if (isset($map['currentInstances'])) {
            $model->currentInstances = $map['currentInstances'];
        }

        if (isset($map['effectiveCapacity'])) {
            $model->effectiveCapacity = effectiveCapacity::fromMap($map['effectiveCapacity']);
        }

        if (isset($map['effectivePublicAccessEnabled'])) {
            $model->effectivePublicAccessEnabled = $map['effectivePublicAccessEnabled'];
        }

        if (isset($map['elasticityPolicy'])) {
            $model->elasticityPolicy = elasticityPolicy::fromMap($map['elasticityPolicy']);
        }

        if (isset($map['endpointType'])) {
            $model->endpointType = $map['endpointType'];
        }

        if (isset($map['name'])) {
            $model->name = $map['name'];
        }

        if (isset($map['publicAccessEnabled'])) {
            $model->publicAccessEnabled = $map['publicAccessEnabled'];
        }

        if (isset($map['regionId'])) {
            $model->regionId = $map['regionId'];
        }

        if (isset($map['serviceEndpointId'])) {
            $model->serviceEndpointId = $map['serviceEndpointId'];
        }

        if (isset($map['sessionCapacity'])) {
            $model->sessionCapacity = sessionCapacity::fromMap($map['sessionCapacity']);
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['statusReason'])) {
            $model->statusReason = $map['statusReason'];
        }

        if (isset($map['supportedProtocols'])) {
            if (!empty($map['supportedProtocols'])) {
                $model->supportedProtocols = [];
                $n1 = 0;
                foreach ($map['supportedProtocols'] as $item1) {
                    $model->supportedProtocols[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['target'])) {
            $model->target = target::fromMap($map['target']);
        }

        if (isset($map['updatedAt'])) {
            $model->updatedAt = $map['updatedAt'];
        }

        if (isset($map['workspaceId'])) {
            $model->workspaceId = $map['workspaceId'];
        }

        return $model;
    }
}
