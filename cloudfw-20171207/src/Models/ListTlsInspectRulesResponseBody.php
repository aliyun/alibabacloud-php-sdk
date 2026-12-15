<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cloudfw\V20171207\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Cloudfw\V20171207\Models\ListTlsInspectRulesResponseBody\tlsInspectRules;

class ListTlsInspectRulesResponseBody extends Model
{
    /**
     * @var string
     */
    public $requestId;

    /**
     * @var tlsInspectRules[]
     */
    public $tlsInspectRules;

    /**
     * @var int
     */
    public $totalCount;
    protected $_name = [
        'requestId' => 'RequestId',
        'tlsInspectRules' => 'TlsInspectRules',
        'totalCount' => 'TotalCount',
    ];

    public function validate()
    {
        if (\is_array($this->tlsInspectRules)) {
            Model::validateArray($this->tlsInspectRules);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->tlsInspectRules) {
            if (\is_array($this->tlsInspectRules)) {
                $res['TlsInspectRules'] = [];
                $n1 = 0;
                foreach ($this->tlsInspectRules as $item1) {
                    $res['TlsInspectRules'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->totalCount) {
            $res['TotalCount'] = $this->totalCount;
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
        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['TlsInspectRules'])) {
            if (!empty($map['TlsInspectRules'])) {
                $model->tlsInspectRules = [];
                $n1 = 0;
                foreach ($map['TlsInspectRules'] as $item1) {
                    $model->tlsInspectRules[$n1] = tlsInspectRules::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['TotalCount'])) {
            $model->totalCount = $map['TotalCount'];
        }

        return $model;
    }
}
