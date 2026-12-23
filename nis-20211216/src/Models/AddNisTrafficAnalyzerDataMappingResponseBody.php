<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Nis\V20211216\Models;

use AlibabaCloud\Dara\Model;

class AddNisTrafficAnalyzerDataMappingResponseBody extends Model
{
    /**
     * @var string
     */
    public $mappingId;

    /**
     * @var string
     */
    public $mappingName;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var string
     */
    public $trafficAnalyzerId;
    protected $_name = [
        'mappingId' => 'MappingId',
        'mappingName' => 'MappingName',
        'requestId' => 'RequestId',
        'trafficAnalyzerId' => 'TrafficAnalyzerId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->mappingId) {
            $res['MappingId'] = $this->mappingId;
        }

        if (null !== $this->mappingName) {
            $res['MappingName'] = $this->mappingName;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->trafficAnalyzerId) {
            $res['TrafficAnalyzerId'] = $this->trafficAnalyzerId;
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
        if (isset($map['MappingId'])) {
            $model->mappingId = $map['MappingId'];
        }

        if (isset($map['MappingName'])) {
            $model->mappingName = $map['MappingName'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['TrafficAnalyzerId'])) {
            $model->trafficAnalyzerId = $map['TrafficAnalyzerId'];
        }

        return $model;
    }
}
