<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ModelStudio\V20260210\Models;

use AlibabaCloud\Dara\Model;

class GetTelemetrySettingsShrinkRequest extends Model
{
    /**
     * @var string
     */
    public $locale;

    /**
     * @var string
     */
    public $resourceIdsShrink;

    /**
     * @var string
     */
    public $resourceType;

    /**
     * @var string
     */
    public $telemetryType;

    /**
     * @var string
     */
    public $workspaceId;
    protected $_name = [
        'locale' => 'locale',
        'resourceIdsShrink' => 'resourceIds',
        'resourceType' => 'resourceType',
        'telemetryType' => 'telemetryType',
        'workspaceId' => 'workspaceId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->locale) {
            $res['locale'] = $this->locale;
        }

        if (null !== $this->resourceIdsShrink) {
            $res['resourceIds'] = $this->resourceIdsShrink;
        }

        if (null !== $this->resourceType) {
            $res['resourceType'] = $this->resourceType;
        }

        if (null !== $this->telemetryType) {
            $res['telemetryType'] = $this->telemetryType;
        }

        if (null !== $this->workspaceId) {
            $res['workspaceId'] = $this->workspaceId;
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
        if (isset($map['locale'])) {
            $model->locale = $map['locale'];
        }

        if (isset($map['resourceIds'])) {
            $model->resourceIdsShrink = $map['resourceIds'];
        }

        if (isset($map['resourceType'])) {
            $model->resourceType = $map['resourceType'];
        }

        if (isset($map['telemetryType'])) {
            $model->telemetryType = $map['telemetryType'];
        }

        if (isset($map['workspaceId'])) {
            $model->workspaceId = $map['workspaceId'];
        }

        return $model;
    }
}
