<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Clickhouse\V20230522\Models;

use AlibabaCloud\Dara\Model;

class CreateLangfuseInstanceShrinkRequest extends Model
{
    /**
     * @var string
     */
    public $clickHouseInstanceId;

    /**
     * @var string
     */
    public $clickHouseInstanceType;

    /**
     * @var string
     */
    public $clientToken;

    /**
     * @var string
     */
    public $multiZoneShrink;

    /**
     * @var string
     */
    public $regionId;
    protected $_name = [
        'clickHouseInstanceId' => 'ClickHouseInstanceId',
        'clickHouseInstanceType' => 'ClickHouseInstanceType',
        'clientToken' => 'ClientToken',
        'multiZoneShrink' => 'MultiZone',
        'regionId' => 'RegionId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->clickHouseInstanceId) {
            $res['ClickHouseInstanceId'] = $this->clickHouseInstanceId;
        }

        if (null !== $this->clickHouseInstanceType) {
            $res['ClickHouseInstanceType'] = $this->clickHouseInstanceType;
        }

        if (null !== $this->clientToken) {
            $res['ClientToken'] = $this->clientToken;
        }

        if (null !== $this->multiZoneShrink) {
            $res['MultiZone'] = $this->multiZoneShrink;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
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
        if (isset($map['ClickHouseInstanceId'])) {
            $model->clickHouseInstanceId = $map['ClickHouseInstanceId'];
        }

        if (isset($map['ClickHouseInstanceType'])) {
            $model->clickHouseInstanceType = $map['ClickHouseInstanceType'];
        }

        if (isset($map['ClientToken'])) {
            $model->clientToken = $map['ClientToken'];
        }

        if (isset($map['MultiZone'])) {
            $model->multiZoneShrink = $map['MultiZone'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        return $model;
    }
}
