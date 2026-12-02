<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeSitePairStatisticsResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeSitePairStatisticsResponseBody\secondarySiteServers\server;

class secondarySiteServers extends Model
{
    /**
     * @var server[]
     */
    public $server;
    protected $_name = [
        'server' => 'server',
    ];

    public function validate()
    {
        if (\is_array($this->server)) {
            Model::validateArray($this->server);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->server) {
            if (\is_array($this->server)) {
                $res['server'] = [];
                $n1 = 0;
                foreach ($this->server as $item1) {
                    $res['server'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['server'])) {
            if (!empty($map['server'])) {
                $model->server = [];
                $n1 = 0;
                foreach ($map['server'] as $item1) {
                    $model->server[$n1] = server::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
