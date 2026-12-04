<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\OpenAgent\V20260801\Models\ListMessagesResponseBody\data;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\OpenAgent\V20260801\Models\ListMessagesResponseBody\data\contextUsage\version;

class contextUsage extends Model
{
    /**
     * @var int
     */
    public $limit;

    /**
     * @var string
     */
    public $runId;

    /**
     * @var string
     */
    public $unit;

    /**
     * @var int
     */
    public $used;

    /**
     * @var float
     */
    public $usedPercentage;

    /**
     * @var version
     */
    public $version;
    protected $_name = [
        'limit' => 'limit',
        'runId' => 'runId',
        'unit' => 'unit',
        'used' => 'used',
        'usedPercentage' => 'usedPercentage',
        'version' => 'version',
    ];

    public function validate()
    {
        if (null !== $this->version) {
            $this->version->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->limit) {
            $res['limit'] = $this->limit;
        }

        if (null !== $this->runId) {
            $res['runId'] = $this->runId;
        }

        if (null !== $this->unit) {
            $res['unit'] = $this->unit;
        }

        if (null !== $this->used) {
            $res['used'] = $this->used;
        }

        if (null !== $this->usedPercentage) {
            $res['usedPercentage'] = $this->usedPercentage;
        }

        if (null !== $this->version) {
            $res['version'] = null !== $this->version ? $this->version->toArray($noStream) : $this->version;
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
        if (isset($map['limit'])) {
            $model->limit = $map['limit'];
        }

        if (isset($map['runId'])) {
            $model->runId = $map['runId'];
        }

        if (isset($map['unit'])) {
            $model->unit = $map['unit'];
        }

        if (isset($map['used'])) {
            $model->used = $map['used'];
        }

        if (isset($map['usedPercentage'])) {
            $model->usedPercentage = $map['usedPercentage'];
        }

        if (isset($map['version'])) {
            $model->version = version::fromMap($map['version']);
        }

        return $model;
    }
}
