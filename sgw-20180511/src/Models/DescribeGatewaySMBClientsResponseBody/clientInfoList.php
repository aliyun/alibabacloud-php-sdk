<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewaySMBClientsResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewaySMBClientsResponseBody\clientInfoList\clientInfo;

class clientInfoList extends Model
{
    /**
     * @var clientInfo[]
     */
    public $clientInfo;
    protected $_name = [
        'clientInfo' => 'ClientInfo',
    ];

    public function validate()
    {
        if (\is_array($this->clientInfo)) {
            Model::validateArray($this->clientInfo);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->clientInfo) {
            if (\is_array($this->clientInfo)) {
                $res['ClientInfo'] = [];
                $n1 = 0;
                foreach ($this->clientInfo as $item1) {
                    $res['ClientInfo'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['ClientInfo'])) {
            if (!empty($map['ClientInfo'])) {
                $model->clientInfo = [];
                $n1 = 0;
                foreach ($map['ClientInfo'] as $item1) {
                    $model->clientInfo[$n1] = clientInfo::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
