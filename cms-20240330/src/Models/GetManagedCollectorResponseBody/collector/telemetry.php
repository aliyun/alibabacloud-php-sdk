<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models\GetManagedCollectorResponseBody\collector;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetManagedCollectorResponseBody\collector\telemetry\logs;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetManagedCollectorResponseBody\collector\telemetry\metrics;

class telemetry extends Model
{
    /**
     * @var bool
     */
    public $enabled;

    /**
     * @var logs
     */
    public $logs;

    /**
     * @var metrics
     */
    public $metrics;

    /**
     * @var string
     */
    public $project;

    /**
     * @var string
     */
    public $regionId;
    protected $_name = [
        'enabled' => 'enabled',
        'logs' => 'logs',
        'metrics' => 'metrics',
        'project' => 'project',
        'regionId' => 'regionId',
    ];

    public function validate()
    {
        if (null !== $this->logs) {
            $this->logs->validate();
        }
        if (null !== $this->metrics) {
            $this->metrics->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->enabled) {
            $res['enabled'] = $this->enabled;
        }

        if (null !== $this->logs) {
            $res['logs'] = null !== $this->logs ? $this->logs->toArray($noStream) : $this->logs;
        }

        if (null !== $this->metrics) {
            $res['metrics'] = null !== $this->metrics ? $this->metrics->toArray($noStream) : $this->metrics;
        }

        if (null !== $this->project) {
            $res['project'] = $this->project;
        }

        if (null !== $this->regionId) {
            $res['regionId'] = $this->regionId;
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
        if (isset($map['enabled'])) {
            $model->enabled = $map['enabled'];
        }

        if (isset($map['logs'])) {
            $model->logs = logs::fromMap($map['logs']);
        }

        if (isset($map['metrics'])) {
            $model->metrics = metrics::fromMap($map['metrics']);
        }

        if (isset($map['project'])) {
            $model->project = $map['project'];
        }

        if (isset($map['regionId'])) {
            $model->regionId = $map['regionId'];
        }

        return $model;
    }
}
