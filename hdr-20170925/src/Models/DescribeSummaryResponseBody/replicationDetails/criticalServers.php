<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeSummaryResponseBody\replicationDetails;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeSummaryResponseBody\replicationDetails\criticalServers\criticalServer;

class criticalServers extends Model
{
    /**
     * @var criticalServer[]
     */
    public $criticalServer;
    protected $_name = [
        'criticalServer' => 'criticalServer',
    ];

    public function validate()
    {
        if (\is_array($this->criticalServer)) {
            Model::validateArray($this->criticalServer);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->criticalServer) {
            if (\is_array($this->criticalServer)) {
                $res['criticalServer'] = [];
                $n1 = 0;
                foreach ($this->criticalServer as $item1) {
                    $res['criticalServer'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['criticalServer'])) {
            if (!empty($map['criticalServer'])) {
                $model->criticalServer = [];
                $n1 = 0;
                foreach ($map['criticalServer'] as $item1) {
                    $model->criticalServer[$n1] = criticalServer::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
