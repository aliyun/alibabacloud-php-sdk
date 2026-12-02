<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Hdr\V20170925\Models;

use AlibabaCloud\Dara\Model;

class RegisterServersRequest extends Model
{
    /**
     * @var int
     */
    public $agentPort;

    /**
     * @var string
     */
    public $serverInstancesInfo;

    /**
     * @var string
     */
    public $sitePairId;
    protected $_name = [
        'agentPort' => 'AgentPort',
        'serverInstancesInfo' => 'ServerInstancesInfo',
        'sitePairId' => 'SitePairId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->agentPort) {
            $res['AgentPort'] = $this->agentPort;
        }

        if (null !== $this->serverInstancesInfo) {
            $res['ServerInstancesInfo'] = $this->serverInstancesInfo;
        }

        if (null !== $this->sitePairId) {
            $res['SitePairId'] = $this->sitePairId;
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
        if (isset($map['AgentPort'])) {
            $model->agentPort = $map['AgentPort'];
        }

        if (isset($map['ServerInstancesInfo'])) {
            $model->serverInstancesInfo = $map['ServerInstancesInfo'];
        }

        if (isset($map['SitePairId'])) {
            $model->sitePairId = $map['SitePairId'];
        }

        return $model;
    }
}
