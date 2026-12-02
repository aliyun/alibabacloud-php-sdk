<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeSummaryResponseBody\replicationDetails;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeSummaryResponseBody\replicationDetails\warningServers\warningServer;

class warningServers extends Model
{
    /**
     * @var warningServer[]
     */
    public $warningServer;
    protected $_name = [
        'warningServer' => 'warningServer',
    ];

    public function validate()
    {
        if (\is_array($this->warningServer)) {
            Model::validateArray($this->warningServer);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->warningServer) {
            if (\is_array($this->warningServer)) {
                $res['warningServer'] = [];
                $n1 = 0;
                foreach ($this->warningServer as $item1) {
                    $res['warningServer'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['warningServer'])) {
            if (!empty($map['warningServer'])) {
                $model->warningServer = [];
                $n1 = 0;
                foreach ($map['warningServer'] as $item1) {
                    $model->warningServer[$n1] = warningServer::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
