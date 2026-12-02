<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeSummaryResponseBody\replicationDetails;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeSummaryResponseBody\replicationDetails\notApplicableServers\notApplicableServer;

class notApplicableServers extends Model
{
    /**
     * @var notApplicableServer[]
     */
    public $notApplicableServer;
    protected $_name = [
        'notApplicableServer' => 'notApplicableServer',
    ];

    public function validate()
    {
        if (\is_array($this->notApplicableServer)) {
            Model::validateArray($this->notApplicableServer);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->notApplicableServer) {
            if (\is_array($this->notApplicableServer)) {
                $res['notApplicableServer'] = [];
                $n1 = 0;
                foreach ($this->notApplicableServer as $item1) {
                    $res['notApplicableServer'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['notApplicableServer'])) {
            if (!empty($map['notApplicableServer'])) {
                $model->notApplicableServer = [];
                $n1 = 0;
                foreach ($map['notApplicableServer'] as $item1) {
                    $model->notApplicableServer[$n1] = notApplicableServer::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
