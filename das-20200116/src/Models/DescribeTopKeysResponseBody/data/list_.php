<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\DAS\V20200116\Models\DescribeTopKeysResponseBody\data;

use AlibabaCloud\Dara\Model;

class list_ extends Model
{
    /**
     * @var int
     */
    public $blocksRead;

    /**
     * @var string
     */
    public $clientAddress;

    /**
     * @var string
     */
    public $clientVersion;

    /**
     * @var string
     */
    public $executeTime;

    /**
     * @var string
     */
    public $method;

    /**
     * @var string
     */
    public $operation;

    /**
     * @var int
     */
    public $originTime;

    /**
     * @var string
     */
    public $primaryKeys;

    /**
     * @var float
     */
    public $qps;

    /**
     * @var string
     */
    public $request;

    /**
     * @var string
     */
    public $rowKey;

    /**
     * @var float
     */
    public $rt;

    /**
     * @var string
     */
    public $tableName;

    /**
     * @var float
     */
    public $throughput;
    protected $_name = [
        'blocksRead' => 'BlocksRead',
        'clientAddress' => 'ClientAddress',
        'clientVersion' => 'ClientVersion',
        'executeTime' => 'ExecuteTime',
        'method' => 'Method',
        'operation' => 'Operation',
        'originTime' => 'OriginTime',
        'primaryKeys' => 'PrimaryKeys',
        'qps' => 'Qps',
        'request' => 'Request',
        'rowKey' => 'RowKey',
        'rt' => 'Rt',
        'tableName' => 'TableName',
        'throughput' => 'Throughput',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->blocksRead) {
            $res['BlocksRead'] = $this->blocksRead;
        }

        if (null !== $this->clientAddress) {
            $res['ClientAddress'] = $this->clientAddress;
        }

        if (null !== $this->clientVersion) {
            $res['ClientVersion'] = $this->clientVersion;
        }

        if (null !== $this->executeTime) {
            $res['ExecuteTime'] = $this->executeTime;
        }

        if (null !== $this->method) {
            $res['Method'] = $this->method;
        }

        if (null !== $this->operation) {
            $res['Operation'] = $this->operation;
        }

        if (null !== $this->originTime) {
            $res['OriginTime'] = $this->originTime;
        }

        if (null !== $this->primaryKeys) {
            $res['PrimaryKeys'] = $this->primaryKeys;
        }

        if (null !== $this->qps) {
            $res['Qps'] = $this->qps;
        }

        if (null !== $this->request) {
            $res['Request'] = $this->request;
        }

        if (null !== $this->rowKey) {
            $res['RowKey'] = $this->rowKey;
        }

        if (null !== $this->rt) {
            $res['Rt'] = $this->rt;
        }

        if (null !== $this->tableName) {
            $res['TableName'] = $this->tableName;
        }

        if (null !== $this->throughput) {
            $res['Throughput'] = $this->throughput;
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
        if (isset($map['BlocksRead'])) {
            $model->blocksRead = $map['BlocksRead'];
        }

        if (isset($map['ClientAddress'])) {
            $model->clientAddress = $map['ClientAddress'];
        }

        if (isset($map['ClientVersion'])) {
            $model->clientVersion = $map['ClientVersion'];
        }

        if (isset($map['ExecuteTime'])) {
            $model->executeTime = $map['ExecuteTime'];
        }

        if (isset($map['Method'])) {
            $model->method = $map['Method'];
        }

        if (isset($map['Operation'])) {
            $model->operation = $map['Operation'];
        }

        if (isset($map['OriginTime'])) {
            $model->originTime = $map['OriginTime'];
        }

        if (isset($map['PrimaryKeys'])) {
            $model->primaryKeys = $map['PrimaryKeys'];
        }

        if (isset($map['Qps'])) {
            $model->qps = $map['Qps'];
        }

        if (isset($map['Request'])) {
            $model->request = $map['Request'];
        }

        if (isset($map['RowKey'])) {
            $model->rowKey = $map['RowKey'];
        }

        if (isset($map['Rt'])) {
            $model->rt = $map['Rt'];
        }

        if (isset($map['TableName'])) {
            $model->tableName = $map['TableName'];
        }

        if (isset($map['Throughput'])) {
            $model->throughput = $map['Throughput'];
        }

        return $model;
    }
}
