<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\ListWorkspacesResponseBody\data\items\testNetwork;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\ATS\V20261111\Models\ListWorkspacesResponseBody\data\items\testNetwork\probeTargets\latestAttempt;

class probeTargets extends Model
{
    /**
     * @var string
     */
    public $address;

    /**
     * @var latestAttempt
     */
    public $latestAttempt;

    /**
     * @var int
     */
    public $port;

    /**
     * @var string
     */
    public $targetId;
    protected $_name = [
        'address' => 'Address',
        'latestAttempt' => 'LatestAttempt',
        'port' => 'Port',
        'targetId' => 'TargetId',
    ];

    public function validate()
    {
        if (null !== $this->latestAttempt) {
            $this->latestAttempt->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->address) {
            $res['Address'] = $this->address;
        }

        if (null !== $this->latestAttempt) {
            $res['LatestAttempt'] = null !== $this->latestAttempt ? $this->latestAttempt->toArray($noStream) : $this->latestAttempt;
        }

        if (null !== $this->port) {
            $res['Port'] = $this->port;
        }

        if (null !== $this->targetId) {
            $res['TargetId'] = $this->targetId;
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
        if (isset($map['Address'])) {
            $model->address = $map['Address'];
        }

        if (isset($map['LatestAttempt'])) {
            $model->latestAttempt = latestAttempt::fromMap($map['LatestAttempt']);
        }

        if (isset($map['Port'])) {
            $model->port = $map['Port'];
        }

        if (isset($map['TargetId'])) {
            $model->targetId = $map['TargetId'];
        }

        return $model;
    }
}
