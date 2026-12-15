<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sls\V20201230\Models\GetMaterializedViewResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetMaterializedViewResponseBody\status\stats;

class status extends Model
{
    /**
     * @var string
     */
    public $lastRunError;

    /**
     * @var int
     */
    public $lastRunTime;

    /**
     * @var int
     */
    public $maxCursorTime;

    /**
     * @var stats
     */
    public $stats;
    protected $_name = [
        'lastRunError' => 'lastRunError',
        'lastRunTime' => 'lastRunTime',
        'maxCursorTime' => 'maxCursorTime',
        'stats' => 'stats',
    ];

    public function validate()
    {
        if (null !== $this->stats) {
            $this->stats->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->lastRunError) {
            $res['lastRunError'] = $this->lastRunError;
        }

        if (null !== $this->lastRunTime) {
            $res['lastRunTime'] = $this->lastRunTime;
        }

        if (null !== $this->maxCursorTime) {
            $res['maxCursorTime'] = $this->maxCursorTime;
        }

        if (null !== $this->stats) {
            $res['stats'] = null !== $this->stats ? $this->stats->toArray($noStream) : $this->stats;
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
        if (isset($map['lastRunError'])) {
            $model->lastRunError = $map['lastRunError'];
        }

        if (isset($map['lastRunTime'])) {
            $model->lastRunTime = $map['lastRunTime'];
        }

        if (isset($map['maxCursorTime'])) {
            $model->maxCursorTime = $map['maxCursorTime'];
        }

        if (isset($map['stats'])) {
            $model->stats = stats::fromMap($map['stats']);
        }

        return $model;
    }
}
