<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingResponseBody\finding;

class GetFindingResponseBody extends Model
{
    /**
     * @var finding
     */
    public $finding;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'finding' => 'Finding',
        'requestId' => 'RequestId',
    ];

    public function validate()
    {
        if (null !== $this->finding) {
            $this->finding->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->finding) {
            $res['Finding'] = null !== $this->finding ? $this->finding->toArray($noStream) : $this->finding;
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
        if (isset($map['Finding'])) {
            $model->finding = finding::fromMap($map['Finding']);
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        return $model;
    }
}
