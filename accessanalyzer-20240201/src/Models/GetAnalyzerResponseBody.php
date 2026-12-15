<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetAnalyzerResponseBody\analyzer;

class GetAnalyzerResponseBody extends Model
{
    /**
     * @var analyzer
     */
    public $analyzer;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'analyzer' => 'Analyzer',
        'requestId' => 'RequestId',
    ];

    public function validate()
    {
        if (null !== $this->analyzer) {
            $this->analyzer->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->analyzer) {
            $res['Analyzer'] = null !== $this->analyzer ? $this->analyzer->toArray($noStream) : $this->analyzer;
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
        if (isset($map['Analyzer'])) {
            $model->analyzer = analyzer::fromMap($map['Analyzer']);
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        return $model;
    }
}
