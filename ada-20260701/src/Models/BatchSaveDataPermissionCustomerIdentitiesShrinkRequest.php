<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ada\V20260701\Models;

use AlibabaCloud\Dara\Model;

class BatchSaveDataPermissionCustomerIdentitiesShrinkRequest extends Model
{
    /**
     * @var string
     */
    public $bindingsShrink;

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
        'bindingsShrink' => 'Bindings',
        'connectorId' => 'ConnectorId',
        'integrationId' => 'IntegrationId',
        'userSourceId' => 'UserSourceId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->bindingsShrink) {
            $res['Bindings'] = $this->bindingsShrink;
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
            $model->bindingsShrink = $map['Bindings'];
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
