<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models\GetManagedCollectorResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetManagedCollectorResponseBody\collector\endpoint;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetManagedCollectorResponseBody\collector\lastChange;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetManagedCollectorResponseBody\collector\network;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetManagedCollectorResponseBody\collector\telemetry;

class collector extends Model
{
    /**
     * @var bool
     */
    public $armsExportEnabled;

    /**
     * @var string
     */
    public $collectorId;

    /**
     * @var string
     */
    public $collectorVersion;

    /**
     * @var string
     */
    public $configYaml;

    /**
     * @var endpoint
     */
    public $endpoint;

    /**
     * @var lastChange
     */
    public $lastChange;

    /**
     * @var string
     */
    public $name;

    /**
     * @var network
     */
    public $network;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var int
     */
    public $revision;

    /**
     * @var string
     */
    public $status;

    /**
     * @var telemetry
     */
    public $telemetry;

    /**
     * @var string
     */
    public $vpcId;

    /**
     * @var string
     */
    public $workspace;
    protected $_name = [
        'armsExportEnabled' => 'armsExportEnabled',
        'collectorId' => 'collectorId',
        'collectorVersion' => 'collectorVersion',
        'configYaml' => 'configYaml',
        'endpoint' => 'endpoint',
        'lastChange' => 'lastChange',
        'name' => 'name',
        'network' => 'network',
        'regionId' => 'regionId',
        'revision' => 'revision',
        'status' => 'status',
        'telemetry' => 'telemetry',
        'vpcId' => 'vpcId',
        'workspace' => 'workspace',
    ];

    public function validate()
    {
        if (null !== $this->endpoint) {
            $this->endpoint->validate();
        }
        if (null !== $this->lastChange) {
            $this->lastChange->validate();
        }
        if (null !== $this->network) {
            $this->network->validate();
        }
        if (null !== $this->telemetry) {
            $this->telemetry->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->armsExportEnabled) {
            $res['armsExportEnabled'] = $this->armsExportEnabled;
        }

        if (null !== $this->collectorId) {
            $res['collectorId'] = $this->collectorId;
        }

        if (null !== $this->collectorVersion) {
            $res['collectorVersion'] = $this->collectorVersion;
        }

        if (null !== $this->configYaml) {
            $res['configYaml'] = $this->configYaml;
        }

        if (null !== $this->endpoint) {
            $res['endpoint'] = null !== $this->endpoint ? $this->endpoint->toArray($noStream) : $this->endpoint;
        }

        if (null !== $this->lastChange) {
            $res['lastChange'] = null !== $this->lastChange ? $this->lastChange->toArray($noStream) : $this->lastChange;
        }

        if (null !== $this->name) {
            $res['name'] = $this->name;
        }

        if (null !== $this->network) {
            $res['network'] = null !== $this->network ? $this->network->toArray($noStream) : $this->network;
        }

        if (null !== $this->regionId) {
            $res['regionId'] = $this->regionId;
        }

        if (null !== $this->revision) {
            $res['revision'] = $this->revision;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
        }

        if (null !== $this->telemetry) {
            $res['telemetry'] = null !== $this->telemetry ? $this->telemetry->toArray($noStream) : $this->telemetry;
        }

        if (null !== $this->vpcId) {
            $res['vpcId'] = $this->vpcId;
        }

        if (null !== $this->workspace) {
            $res['workspace'] = $this->workspace;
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
        if (isset($map['armsExportEnabled'])) {
            $model->armsExportEnabled = $map['armsExportEnabled'];
        }

        if (isset($map['collectorId'])) {
            $model->collectorId = $map['collectorId'];
        }

        if (isset($map['collectorVersion'])) {
            $model->collectorVersion = $map['collectorVersion'];
        }

        if (isset($map['configYaml'])) {
            $model->configYaml = $map['configYaml'];
        }

        if (isset($map['endpoint'])) {
            $model->endpoint = endpoint::fromMap($map['endpoint']);
        }

        if (isset($map['lastChange'])) {
            $model->lastChange = lastChange::fromMap($map['lastChange']);
        }

        if (isset($map['name'])) {
            $model->name = $map['name'];
        }

        if (isset($map['network'])) {
            $model->network = network::fromMap($map['network']);
        }

        if (isset($map['regionId'])) {
            $model->regionId = $map['regionId'];
        }

        if (isset($map['revision'])) {
            $model->revision = $map['revision'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['telemetry'])) {
            $model->telemetry = telemetry::fromMap($map['telemetry']);
        }

        if (isset($map['vpcId'])) {
            $model->vpcId = $map['vpcId'];
        }

        if (isset($map['workspace'])) {
            $model->workspace = $map['workspace'];
        }

        return $model;
    }
}
