<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Bailian\V20231229\Models\ListConnector2InstanceResponseBody\data;

use AlibabaCloud\Dara\Model;

class instanceList extends Model
{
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
    public $instanceName;

    /**
     * @var string
     */
    public $toolkitCode;

    /**
     * @var string
     */
    public $toolkitDescription;

    /**
     * @var string
     */
    public $toolkitName;
    protected $_name = [
        'description' => 'description',
        'instanceId' => 'instanceId',
        'instanceName' => 'instanceName',
        'toolkitCode' => 'toolkitCode',
        'toolkitDescription' => 'toolkitDescription',
        'toolkitName' => 'toolkitName',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->description) {
            $res['description'] = $this->description;
        }

        if (null !== $this->instanceId) {
            $res['instanceId'] = $this->instanceId;
        }

        if (null !== $this->instanceName) {
            $res['instanceName'] = $this->instanceName;
        }

        if (null !== $this->toolkitCode) {
            $res['toolkitCode'] = $this->toolkitCode;
        }

        if (null !== $this->toolkitDescription) {
            $res['toolkitDescription'] = $this->toolkitDescription;
        }

        if (null !== $this->toolkitName) {
            $res['toolkitName'] = $this->toolkitName;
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
        if (isset($map['description'])) {
            $model->description = $map['description'];
        }

        if (isset($map['instanceId'])) {
            $model->instanceId = $map['instanceId'];
        }

        if (isset($map['instanceName'])) {
            $model->instanceName = $map['instanceName'];
        }

        if (isset($map['toolkitCode'])) {
            $model->toolkitCode = $map['toolkitCode'];
        }

        if (isset($map['toolkitDescription'])) {
            $model->toolkitDescription = $map['toolkitDescription'];
        }

        if (isset($map['toolkitName'])) {
            $model->toolkitName = $map['toolkitName'];
        }

        return $model;
    }
}
