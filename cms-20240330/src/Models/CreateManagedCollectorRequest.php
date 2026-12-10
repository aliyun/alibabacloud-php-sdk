<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateManagedCollectorRequest\spec;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateManagedCollectorRequest\telemetry;

class CreateManagedCollectorRequest extends Model
{
    /**
     * @var string
     */
    public $clientToken;

    /**
     * @var bool
     */
    public $dryRun;

    /**
     * @var string
     */
    public $name;

    /**
     * @var spec
     */
    public $spec;

    /**
     * @var telemetry
     */
    public $telemetry;
    protected $_name = [
        'clientToken' => 'clientToken',
        'dryRun' => 'dryRun',
        'name' => 'name',
        'spec' => 'spec',
        'telemetry' => 'telemetry',
    ];

    public function validate()
    {
        if (null !== $this->spec) {
            $this->spec->validate();
        }
        if (null !== $this->telemetry) {
            $this->telemetry->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->clientToken) {
            $res['clientToken'] = $this->clientToken;
        }

        if (null !== $this->dryRun) {
            $res['dryRun'] = $this->dryRun;
        }

        if (null !== $this->name) {
            $res['name'] = $this->name;
        }

        if (null !== $this->spec) {
            $res['spec'] = null !== $this->spec ? $this->spec->toArray($noStream) : $this->spec;
        }

        if (null !== $this->telemetry) {
            $res['telemetry'] = null !== $this->telemetry ? $this->telemetry->toArray($noStream) : $this->telemetry;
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
        if (isset($map['clientToken'])) {
            $model->clientToken = $map['clientToken'];
        }

        if (isset($map['dryRun'])) {
            $model->dryRun = $map['dryRun'];
        }

        if (isset($map['name'])) {
            $model->name = $map['name'];
        }

        if (isset($map['spec'])) {
            $model->spec = spec::fromMap($map['spec']);
        }

        if (isset($map['telemetry'])) {
            $model->telemetry = telemetry::fromMap($map['telemetry']);
        }

        return $model;
    }
}
