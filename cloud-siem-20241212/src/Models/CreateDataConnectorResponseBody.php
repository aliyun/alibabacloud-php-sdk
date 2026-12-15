<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cloudsiem\V20241212\Models;

use AlibabaCloud\Dara\Model;

class CreateDataConnectorResponseBody extends Model
{
    /**
     * @var string
     */
    public $dataConnectorId;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'dataConnectorId' => 'DataConnectorId',
        'requestId' => 'RequestId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->dataConnectorId) {
            $res['DataConnectorId'] = $this->dataConnectorId;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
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
        if (isset($map['DataConnectorId'])) {
            $model->dataConnectorId = $map['DataConnectorId'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        return $model;
    }
}
