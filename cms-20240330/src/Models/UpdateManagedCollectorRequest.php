<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateManagedCollectorRequest\telemetry;

class UpdateManagedCollectorRequest extends Model
{
    /**
     * @var string
     */
    public $clientToken;

    /**
     * @var string
     */
    public $collectorVersion;

    /**
     * @var string
     */
    public $configYaml;

    /**
     * @var bool
     */
    public $dryRun;

    /**
     * @var int
     */
    public $expectedVersion;

    /**
     * @var string[]
     */
    public $protocols;

    /**
     * @var bool
     */
    public $restorePrevious;

    /**
     * @var telemetry
     */
    public $telemetry;

    /**
     * @var string
     */
    public $tlsSecretRef;
    protected $_name = [
        'clientToken' => 'clientToken',
        'collectorVersion' => 'collectorVersion',
        'configYaml' => 'configYaml',
        'dryRun' => 'dryRun',
        'expectedVersion' => 'expectedVersion',
        'protocols' => 'protocols',
        'restorePrevious' => 'restorePrevious',
        'telemetry' => 'telemetry',
        'tlsSecretRef' => 'tlsSecretRef',
    ];

    public function validate()
    {
        if (\is_array($this->protocols)) {
            Model::validateArray($this->protocols);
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

        if (null !== $this->collectorVersion) {
            $res['collectorVersion'] = $this->collectorVersion;
        }

        if (null !== $this->configYaml) {
            $res['configYaml'] = $this->configYaml;
        }

        if (null !== $this->dryRun) {
            $res['dryRun'] = $this->dryRun;
        }

        if (null !== $this->expectedVersion) {
            $res['expectedVersion'] = $this->expectedVersion;
        }

        if (null !== $this->protocols) {
            if (\is_array($this->protocols)) {
                $res['protocols'] = [];
                $n1 = 0;
                foreach ($this->protocols as $item1) {
                    $res['protocols'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->restorePrevious) {
            $res['restorePrevious'] = $this->restorePrevious;
        }

        if (null !== $this->telemetry) {
            $res['telemetry'] = null !== $this->telemetry ? $this->telemetry->toArray($noStream) : $this->telemetry;
        }

        if (null !== $this->tlsSecretRef) {
            $res['tlsSecretRef'] = $this->tlsSecretRef;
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

        if (isset($map['collectorVersion'])) {
            $model->collectorVersion = $map['collectorVersion'];
        }

        if (isset($map['configYaml'])) {
            $model->configYaml = $map['configYaml'];
        }

        if (isset($map['dryRun'])) {
            $model->dryRun = $map['dryRun'];
        }

        if (isset($map['expectedVersion'])) {
            $model->expectedVersion = $map['expectedVersion'];
        }

        if (isset($map['protocols'])) {
            if (!empty($map['protocols'])) {
                $model->protocols = [];
                $n1 = 0;
                foreach ($map['protocols'] as $item1) {
                    $model->protocols[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['restorePrevious'])) {
            $model->restorePrevious = $map['restorePrevious'];
        }

        if (isset($map['telemetry'])) {
            $model->telemetry = telemetry::fromMap($map['telemetry']);
        }

        if (isset($map['tlsSecretRef'])) {
            $model->tlsSecretRef = $map['tlsSecretRef'];
        }

        return $model;
    }
}
