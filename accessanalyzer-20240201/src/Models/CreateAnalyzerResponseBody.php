<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models;

use AlibabaCloud\Dara\Model;

class CreateAnalyzerResponseBody extends Model
{
    /**
     * @var string
     */
    public $analyzerArn;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'analyzerArn' => 'AnalyzerArn',
        'requestId' => 'RequestId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->analyzerArn) {
            $res['AnalyzerArn'] = $this->analyzerArn;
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
        if (isset($map['AnalyzerArn'])) {
            $model->analyzerArn = $map['AnalyzerArn'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        return $model;
    }
}
