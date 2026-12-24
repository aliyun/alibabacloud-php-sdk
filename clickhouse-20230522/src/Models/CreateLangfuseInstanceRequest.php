<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Clickhouse\V20230522\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\CreateLangfuseInstanceRequest\multiZone;

class CreateLangfuseInstanceRequest extends Model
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
     * @var multiZone[]
     */
    public $multiZone;

    /**
     * @var string
     */
    public $regionId;
    protected $_name = [
        'clickHouseInstanceId' => 'ClickHouseInstanceId',
        'clickHouseInstanceType' => 'ClickHouseInstanceType',
        'clientToken' => 'ClientToken',
        'multiZone' => 'MultiZone',
        'regionId' => 'RegionId',
    ];

    public function validate()
    {
        if (\is_array($this->multiZone)) {
            Model::validateArray($this->multiZone);
        }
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

        if (null !== $this->multiZone) {
            if (\is_array($this->multiZone)) {
                $res['MultiZone'] = [];
                $n1 = 0;
                foreach ($this->multiZone as $item1) {
                    $res['MultiZone'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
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
            if (!empty($map['MultiZone'])) {
                $model->multiZone = [];
                $n1 = 0;
                foreach ($map['MultiZone'] as $item1) {
                    $model->multiZone[$n1] = multiZone::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        return $model;
    }
}
