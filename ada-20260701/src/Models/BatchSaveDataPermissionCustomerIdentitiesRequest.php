<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ada\V20260701\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Ada\V20260701\Models\BatchSaveDataPermissionCustomerIdentitiesRequest\bindings;

class BatchSaveDataPermissionCustomerIdentitiesRequest extends Model
{
    /**
     * @var bindings[]
     */
    public $bindings;

    /**
     * @var string
     */
    public $connectorId;

    /**
     * @var string
     */
    public $integrationId;

    /**
     * @var string
     */
    public $userSourceId;
    protected $_name = [
        'bindings' => 'Bindings',
        'connectorId' => 'ConnectorId',
        'integrationId' => 'IntegrationId',
        'userSourceId' => 'UserSourceId',
    ];

    public function validate()
    {
        if (\is_array($this->bindings)) {
            Model::validateArray($this->bindings);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->bindings) {
            if (\is_array($this->bindings)) {
                $res['Bindings'] = [];
                $n1 = 0;
                foreach ($this->bindings as $item1) {
                    $res['Bindings'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->connectorId) {
            $res['ConnectorId'] = $this->connectorId;
        }

        if (null !== $this->integrationId) {
            $res['IntegrationId'] = $this->integrationId;
        }

        if (null !== $this->userSourceId) {
            $res['UserSourceId'] = $this->userSourceId;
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
        if (isset($map['Bindings'])) {
            if (!empty($map['Bindings'])) {
                $model->bindings = [];
                $n1 = 0;
                foreach ($map['Bindings'] as $item1) {
                    $model->bindings[$n1] = bindings::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['ConnectorId'])) {
            $model->connectorId = $map['ConnectorId'];
        }

        if (isset($map['IntegrationId'])) {
            $model->integrationId = $map['IntegrationId'];
        }

        if (isset($map['UserSourceId'])) {
            $model->userSourceId = $map['UserSourceId'];
        }

        return $model;
    }
}
