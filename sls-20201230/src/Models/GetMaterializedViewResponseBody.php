<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sls\V20201230\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetMaterializedViewResponseBody\status;

class GetMaterializedViewResponseBody extends Model
{
    /**
     * @var int
     */
    public $aggIntervalMins;

    /**
     * @var int
     */
    public $createTime;

    /**
     * @var bool
     */
    public $enabled;

    /**
     * @var string
     */
    public $logstore;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $originalSql;

    /**
     * @var int
     */
    public $shardCount;

    /**
     * @var int
     */
    public $startTime;

    /**
     * @var status
     */
    public $status;

    /**
     * @var int
     */
    public $ttl;
    protected $_name = [
        'aggIntervalMins' => 'aggIntervalMins',
        'createTime' => 'createTime',
        'enabled' => 'enabled',
        'logstore' => 'logstore',
        'name' => 'name',
        'originalSql' => 'originalSql',
        'shardCount' => 'shardCount',
        'startTime' => 'startTime',
        'status' => 'status',
        'ttl' => 'ttl',
    ];

    public function validate()
    {
        if (null !== $this->status) {
            $this->status->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->aggIntervalMins) {
            $res['aggIntervalMins'] = $this->aggIntervalMins;
        }

        if (null !== $this->createTime) {
            $res['createTime'] = $this->createTime;
        }

        if (null !== $this->enabled) {
            $res['enabled'] = $this->enabled;
        }

        if (null !== $this->logstore) {
            $res['logstore'] = $this->logstore;
        }

        if (null !== $this->name) {
            $res['name'] = $this->name;
        }

        if (null !== $this->originalSql) {
            $res['originalSql'] = $this->originalSql;
        }

        if (null !== $this->shardCount) {
            $res['shardCount'] = $this->shardCount;
        }

        if (null !== $this->startTime) {
            $res['startTime'] = $this->startTime;
        }

        if (null !== $this->status) {
            $res['status'] = null !== $this->status ? $this->status->toArray($noStream) : $this->status;
        }

        if (null !== $this->ttl) {
            $res['ttl'] = $this->ttl;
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
        if (isset($map['aggIntervalMins'])) {
            $model->aggIntervalMins = $map['aggIntervalMins'];
        }

        if (isset($map['createTime'])) {
            $model->createTime = $map['createTime'];
        }

        if (isset($map['enabled'])) {
            $model->enabled = $map['enabled'];
        }

        if (isset($map['logstore'])) {
            $model->logstore = $map['logstore'];
        }

        if (isset($map['name'])) {
            $model->name = $map['name'];
        }

        if (isset($map['originalSql'])) {
            $model->originalSql = $map['originalSql'];
        }

        if (isset($map['shardCount'])) {
            $model->shardCount = $map['shardCount'];
        }

        if (isset($map['startTime'])) {
            $model->startTime = $map['startTime'];
        }

        if (isset($map['status'])) {
            $model->status = status::fromMap($map['status']);
        }

        if (isset($map['ttl'])) {
            $model->ttl = $map['ttl'];
        }

        return $model;
    }
}
