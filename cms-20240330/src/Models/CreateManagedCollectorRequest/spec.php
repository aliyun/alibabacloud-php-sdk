<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models\CreateManagedCollectorRequest;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateManagedCollectorRequest\spec\network;

class spec extends Model
{
    /**
     * @var string
     */
    public $collectorVersion;

    /**
     * @var string
     */
    public $configYaml;

    /**
     * @var network
     */
    public $network;
    protected $_name = [
        'collectorVersion' => 'collectorVersion',
        'configYaml' => 'configYaml',
        'network' => 'network',
    ];

    public function validate()
    {
        if (null !== $this->network) {
            $this->network->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->collectorVersion) {
            $res['collectorVersion'] = $this->collectorVersion;
        }

        if (null !== $this->configYaml) {
            $res['configYaml'] = $this->configYaml;
        }

        if (null !== $this->network) {
            $res['network'] = null !== $this->network ? $this->network->toArray($noStream) : $this->network;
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
        if (isset($map['collectorVersion'])) {
            $model->collectorVersion = $map['collectorVersion'];
        }

        if (isset($map['configYaml'])) {
            $model->configYaml = $map['configYaml'];
        }

        if (isset($map['network'])) {
            $model->network = network::fromMap($map['network']);
        }

        return $model;
    }
}
