<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetJobAnalyzeQuotaDistributionResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetJobAnalyzeQuotaDistributionResponseBody\data\running;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetJobAnalyzeQuotaDistributionResponseBody\data\waiting;

class data extends Model
{
    /**
     * @var int
     */
    public $currentTime;

    /**
     * @var string
     */
    public $quotaNickname;

    /**
     * @var running
     */
    public $running;

    /**
     * @var waiting
     */
    public $waiting;
    protected $_name = [
        'currentTime' => 'currentTime',
        'quotaNickname' => 'quotaNickname',
        'running' => 'running',
        'waiting' => 'waiting',
    ];

    public function validate()
    {
        if (null !== $this->running) {
            $this->running->validate();
        }
        if (null !== $this->waiting) {
            $this->waiting->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->currentTime) {
            $res['currentTime'] = $this->currentTime;
        }

        if (null !== $this->quotaNickname) {
            $res['quotaNickname'] = $this->quotaNickname;
        }

        if (null !== $this->running) {
            $res['running'] = null !== $this->running ? $this->running->toArray($noStream) : $this->running;
        }

        if (null !== $this->waiting) {
            $res['waiting'] = null !== $this->waiting ? $this->waiting->toArray($noStream) : $this->waiting;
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
        if (isset($map['currentTime'])) {
            $model->currentTime = $map['currentTime'];
        }

        if (isset($map['quotaNickname'])) {
            $model->quotaNickname = $map['quotaNickname'];
        }

        if (isset($map['running'])) {
            $model->running = running::fromMap($map['running']);
        }

        if (isset($map['waiting'])) {
            $model->waiting = waiting::fromMap($map['waiting']);
        }

        return $model;
    }
}
