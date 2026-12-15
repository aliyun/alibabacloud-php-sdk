<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\ValidatePolicyResponseBody\findings;

class ValidatePolicyResponseBody extends Model
{
    /**
     * @var findings[]
     */
    public $findings;

    /**
     * @var string
     */
    public $nextToken;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'findings' => 'Findings',
        'nextToken' => 'NextToken',
        'requestId' => 'RequestId',
    ];

    public function validate()
    {
        if (\is_array($this->findings)) {
            Model::validateArray($this->findings);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->findings) {
            if (\is_array($this->findings)) {
                $res['Findings'] = [];
                $n1 = 0;
                foreach ($this->findings as $item1) {
                    $res['Findings'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['Findings'])) {
            if (!empty($map['Findings'])) {
                $model->findings = [];
                $n1 = 0;
                foreach ($map['Findings'] as $item1) {
                    $model->findings[$n1] = findings::fromMap($item1);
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
