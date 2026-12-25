<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetSiteMonitorResponseBody\siteMonitor;

class GetSiteMonitorResponseBody extends Model
{
    /**
     * @var string
     */
    public $requestId;

    /**
     * @var siteMonitor
     */
    public $siteMonitor;
    protected $_name = [
        'requestId' => 'requestId',
        'siteMonitor' => 'siteMonitor',
    ];

    public function validate()
    {
        if (null !== $this->siteMonitor) {
            $this->siteMonitor->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->requestId) {
            $res['requestId'] = $this->requestId;
        }

        if (null !== $this->siteMonitor) {
            $res['siteMonitor'] = null !== $this->siteMonitor ? $this->siteMonitor->toArray($noStream) : $this->siteMonitor;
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
        if (isset($map['requestId'])) {
            $model->requestId = $map['requestId'];
        }

        if (isset($map['siteMonitor'])) {
            $model->siteMonitor = siteMonitor::fromMap($map['siteMonitor']);
        }

        return $model;
    }
}
