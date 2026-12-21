<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ada\V20260701\Models\GetEmbodiedOperatorTaskResponseBody;

use AlibabaCloud\Dara\Model;

class progress extends Model
{
    /**
     * @var int
     */
    public $failed;

    /**
     * @var int
     */
    public $remaining;

    /**
     * @var int
     */
    public $running;

    /**
     * @var int
     */
    public $succeeded;

    /**
     * @var int
     */
    public $total;
    protected $_name = [
        'failed' => 'Failed',
        'remaining' => 'Remaining',
        'running' => 'Running',
        'succeeded' => 'Succeeded',
        'total' => 'Total',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->failed) {
            $res['Failed'] = $this->failed;
        }

        if (null !== $this->remaining) {
            $res['Remaining'] = $this->remaining;
        }

        if (null !== $this->running) {
            $res['Running'] = $this->running;
        }

        if (null !== $this->succeeded) {
            $res['Succeeded'] = $this->succeeded;
        }

        if (null !== $this->total) {
            $res['Total'] = $this->total;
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
        if (isset($map['Failed'])) {
            $model->failed = $map['Failed'];
        }

        if (isset($map['Remaining'])) {
            $model->remaining = $map['Remaining'];
        }

        if (isset($map['Running'])) {
            $model->running = $map['Running'];
        }

        if (isset($map['Succeeded'])) {
            $model->succeeded = $map['Succeeded'];
        }

        if (isset($map['Total'])) {
            $model->total = $map['Total'];
        }

        return $model;
    }
}
