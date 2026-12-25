<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Polardb\V20170801\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Polardb\V20170801\Models\CreateApplicationResponseBody\components;

class CreateApplicationResponseBody extends Model
{
    /**
     * @var string
     */
    public $applicationId;

    /**
     * @var components[]
     */
    public $components;

    /**
     * @var string
     */
    public $description;

    /**
     * @var string
     */
    public $modelSpaceName;

    /**
     * @var string
     */
    public $orderId;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var bool
     */
    public $resourceAvailable;

    /**
     * @var string
     */
    public $resourceGroupId;

    /**
     * @var bool
     */
    public $useModelSpace;
    protected $_name = [
        'applicationId' => 'ApplicationId',
        'components' => 'Components',
        'description' => 'Description',
        'modelSpaceName' => 'ModelSpaceName',
        'orderId' => 'OrderId',
        'requestId' => 'RequestId',
        'resourceAvailable' => 'ResourceAvailable',
        'resourceGroupId' => 'ResourceGroupId',
        'useModelSpace' => 'UseModelSpace',
    ];

    public function validate()
    {
        if (\is_array($this->components)) {
            Model::validateArray($this->components);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->applicationId) {
            $res['ApplicationId'] = $this->applicationId;
        }

        if (null !== $this->components) {
            if (\is_array($this->components)) {
                $res['Components'] = [];
                $n1 = 0;
                foreach ($this->components as $item1) {
                    $res['Components'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->modelSpaceName) {
            $res['ModelSpaceName'] = $this->modelSpaceName;
        }

        if (null !== $this->orderId) {
            $res['OrderId'] = $this->orderId;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->resourceAvailable) {
            $res['ResourceAvailable'] = $this->resourceAvailable;
        }

        if (null !== $this->resourceGroupId) {
            $res['ResourceGroupId'] = $this->resourceGroupId;
        }

        if (null !== $this->useModelSpace) {
            $res['UseModelSpace'] = $this->useModelSpace;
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
        if (isset($map['ApplicationId'])) {
            $model->applicationId = $map['ApplicationId'];
        }

        if (isset($map['Components'])) {
            if (!empty($map['Components'])) {
                $model->components = [];
                $n1 = 0;
                foreach ($map['Components'] as $item1) {
                    $model->components[$n1] = components::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['ModelSpaceName'])) {
            $model->modelSpaceName = $map['ModelSpaceName'];
        }

        if (isset($map['OrderId'])) {
            $model->orderId = $map['OrderId'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['ResourceAvailable'])) {
            $model->resourceAvailable = $map['ResourceAvailable'];
        }

        if (isset($map['ResourceGroupId'])) {
            $model->resourceGroupId = $map['ResourceGroupId'];
        }

        if (isset($map['UseModelSpace'])) {
            $model->useModelSpace = $map['UseModelSpace'];
        }

        return $model;
    }
}
