<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\VoiceNavigator\V20180612\Models;

use AlibabaCloud\Dara\Model;

class ModifyInstanceRequest extends Model
{
    /**
     * @var int
     */
    public $concurrency;

    /**
     * @var string
     */
    public $description;

    /**
     * @var string
     */
    public $instanceId;

    /**
     * @var string
     */
    public $name;

    /**
     * @var bool
     */
    public $sharedConcurrencyEnabled;

    /**
     * @var bool
     */
    public $sharedHybridConcurrencyEnabled;
    protected $_name = [
        'concurrency' => 'Concurrency',
        'description' => 'Description',
        'instanceId' => 'InstanceId',
        'name' => 'Name',
        'sharedConcurrencyEnabled' => 'SharedConcurrencyEnabled',
        'sharedHybridConcurrencyEnabled' => 'SharedHybridConcurrencyEnabled',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->concurrency) {
            $res['Concurrency'] = $this->concurrency;
        }

        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->instanceId) {
            $res['InstanceId'] = $this->instanceId;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->sharedConcurrencyEnabled) {
            $res['SharedConcurrencyEnabled'] = $this->sharedConcurrencyEnabled;
        }

        if (null !== $this->sharedHybridConcurrencyEnabled) {
            $res['SharedHybridConcurrencyEnabled'] = $this->sharedHybridConcurrencyEnabled;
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
        if (isset($map['Concurrency'])) {
            $model->concurrency = $map['Concurrency'];
        }

        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['InstanceId'])) {
            $model->instanceId = $map['InstanceId'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['SharedConcurrencyEnabled'])) {
            $model->sharedConcurrencyEnabled = $map['SharedConcurrencyEnabled'];
        }

        if (isset($map['SharedHybridConcurrencyEnabled'])) {
            $model->sharedHybridConcurrencyEnabled = $map['SharedHybridConcurrencyEnabled'];
        }

        return $model;
    }
}
