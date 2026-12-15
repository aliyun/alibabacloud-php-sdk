<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cloudsiem\V20241212\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\GetDataIngestionResponseBody\dataIngestion;

class GetDataIngestionResponseBody extends Model
{
    /**
     * @var dataIngestion
     */
    public $dataIngestion;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'dataIngestion' => 'DataIngestion',
        'requestId' => 'RequestId',
    ];

    public function validate()
    {
        if (null !== $this->dataIngestion) {
            $this->dataIngestion->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->dataIngestion) {
            $res['DataIngestion'] = null !== $this->dataIngestion ? $this->dataIngestion->toArray($noStream) : $this->dataIngestion;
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
        if (isset($map['DataIngestion'])) {
            $model->dataIngestion = dataIngestion::fromMap($map['DataIngestion']);
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        return $model;
    }
}
