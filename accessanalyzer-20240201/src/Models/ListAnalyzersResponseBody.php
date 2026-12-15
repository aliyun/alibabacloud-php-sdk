<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\ListAnalyzersResponseBody\analyzers;

class ListAnalyzersResponseBody extends Model
{
    /**
     * @var analyzers[]
     */
    public $analyzers;

    /**
     * @var string
     */
    public $nextToken;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'analyzers' => 'Analyzers',
        'nextToken' => 'NextToken',
        'requestId' => 'RequestId',
    ];

    public function validate()
    {
        if (\is_array($this->analyzers)) {
            Model::validateArray($this->analyzers);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->analyzers) {
            if (\is_array($this->analyzers)) {
                $res['Analyzers'] = [];
                $n1 = 0;
                foreach ($this->analyzers as $item1) {
                    $res['Analyzers'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->nextToken) {
            $res['NextToken'] = $this->nextToken;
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
        if (isset($map['Analyzers'])) {
            if (!empty($map['Analyzers'])) {
                $model->analyzers = [];
                $n1 = 0;
                foreach ($map['Analyzers'] as $item1) {
                    $model->analyzers[$n1] = analyzers::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['NextToken'])) {
            $model->nextToken = $map['NextToken'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        return $model;
    }
}
