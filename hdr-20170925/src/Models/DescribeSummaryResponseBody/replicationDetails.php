<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeSummaryResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeSummaryResponseBody\replicationDetails\criticalServers;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeSummaryResponseBody\replicationDetails\notApplicableServers;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeSummaryResponseBody\replicationDetails\warningServers;

class replicationDetails extends Model
{
    /**
     * @var criticalServers
     */
    public $criticalServers;

    /**
     * @var notApplicableServers
     */
    public $notApplicableServers;

    /**
     * @var warningServers
     */
    public $warningServers;
    protected $_name = [
        'criticalServers' => 'CriticalServers',
        'notApplicableServers' => 'NotApplicableServers',
        'warningServers' => 'WarningServers',
    ];

    public function validate()
    {
        if (null !== $this->criticalServers) {
            $this->criticalServers->validate();
        }
        if (null !== $this->notApplicableServers) {
            $this->notApplicableServers->validate();
        }
        if (null !== $this->warningServers) {
            $this->warningServers->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->criticalServers) {
            $res['CriticalServers'] = null !== $this->criticalServers ? $this->criticalServers->toArray($noStream) : $this->criticalServers;
        }

        if (null !== $this->notApplicableServers) {
            $res['NotApplicableServers'] = null !== $this->notApplicableServers ? $this->notApplicableServers->toArray($noStream) : $this->notApplicableServers;
        }

        if (null !== $this->warningServers) {
            $res['WarningServers'] = null !== $this->warningServers ? $this->warningServers->toArray($noStream) : $this->warningServers;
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
        if (isset($map['CriticalServers'])) {
            $model->criticalServers = criticalServers::fromMap($map['CriticalServers']);
        }

        if (isset($map['NotApplicableServers'])) {
            $model->notApplicableServers = notApplicableServers::fromMap($map['NotApplicableServers']);
        }

        if (isset($map['WarningServers'])) {
            $model->warningServers = warningServers::fromMap($map['WarningServers']);
        }

        return $model;
    }
}
