<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\STAROps\V20260428\Models\ListSatelliteExtensionsResponseBody\extensions\state;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\STAROps\V20260428\Models\ListSatelliteExtensionsResponseBody\extensions\state\mcp\serverInfo;

class mcp extends Model
{
    /**
     * @var string
     */
    public $protocolVersion;

    /**
     * @var serverInfo
     */
    public $serverInfo;

    /**
     * @var string
     */
    public $transport;
    protected $_name = [
        'protocolVersion' => 'protocolVersion',
        'serverInfo' => 'serverInfo',
        'transport' => 'transport',
    ];

    public function validate()
    {
        if (null !== $this->serverInfo) {
            $this->serverInfo->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->protocolVersion) {
            $res['protocolVersion'] = $this->protocolVersion;
        }

        if (null !== $this->serverInfo) {
            $res['serverInfo'] = null !== $this->serverInfo ? $this->serverInfo->toArray($noStream) : $this->serverInfo;
        }

        if (null !== $this->transport) {
            $res['transport'] = $this->transport;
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
        if (isset($map['protocolVersion'])) {
            $model->protocolVersion = $map['protocolVersion'];
        }

        if (isset($map['serverInfo'])) {
            $model->serverInfo = serverInfo::fromMap($map['serverInfo']);
        }

        if (isset($map['transport'])) {
            $model->transport = $map['transport'];
        }

        return $model;
    }
}
