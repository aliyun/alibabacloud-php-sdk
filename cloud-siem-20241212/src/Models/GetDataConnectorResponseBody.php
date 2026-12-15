<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cloudsiem\V20241212\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\GetDataConnectorResponseBody\dataConnector;

class GetDataConnectorResponseBody extends Model
{
    /**
     * @var dataConnector
     */
    public $dataConnector;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'dataConnector' => 'DataConnector',
        'requestId' => 'RequestId',
    ];

    public function validate()
    {
        if (null !== $this->dataConnector) {
            $this->dataConnector->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->dataConnector) {
            $res['DataConnector'] = null !== $this->dataConnector ? $this->dataConnector->toArray($noStream) : $this->dataConnector;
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
        if (isset($map['DataConnector'])) {
            $model->dataConnector = dataConnector::fromMap($map['DataConnector']);
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        return $model;
    }
}
