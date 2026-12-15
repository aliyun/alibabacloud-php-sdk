<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\DlfNext\V20250310\Models;

use AlibabaCloud\Dara\Model;

class LanceTableTask extends Model
{
    /**
     * @var string
     */
    public $branch;

    /**
     * @var string
     */
    public $catalogId;

    /**
     * @var bool
     */
    public $compactEnabled;

    /**
     * @var string[]
     */
    public $config;

    /**
     * @var int
     */
    public $configVersion;

    /**
     * @var string
     */
    public $deploymentId;

    /**
     * @var bool
     */
    public $due;

    /**
     * @var bool
     */
    public $indexEnabled;

    /**
     * @var int
     */
    public $intervalSeconds;

    /**
     * @var string
     */
    public $namespaceName;

    /**
     * @var int
     */
    public $nextRunAt;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $tableName;

    /**
     * @var string
     */
    public $tableUri;

    /**
     * @var int
     */
    public $updatedAt;
    protected $_name = [
        'branch' => 'branch',
        'catalogId' => 'catalogId',
        'compactEnabled' => 'compactEnabled',
        'config' => 'config',
        'configVersion' => 'configVersion',
        'deploymentId' => 'deploymentId',
        'due' => 'due',
        'indexEnabled' => 'indexEnabled',
        'intervalSeconds' => 'intervalSeconds',
        'namespaceName' => 'namespaceName',
        'nextRunAt' => 'nextRunAt',
        'status' => 'status',
        'tableName' => 'tableName',
        'tableUri' => 'tableUri',
        'updatedAt' => 'updatedAt',
    ];

    public function validate()
    {
        if (\is_array($this->config)) {
            Model::validateArray($this->config);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->branch) {
            $res['branch'] = $this->branch;
        }

        if (null !== $this->catalogId) {
            $res['catalogId'] = $this->catalogId;
        }

        if (null !== $this->compactEnabled) {
            $res['compactEnabled'] = $this->compactEnabled;
        }

        if (null !== $this->config) {
            if (\is_array($this->config)) {
                $res['config'] = [];
                foreach ($this->config as $key1 => $value1) {
                    $res['config'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->configVersion) {
            $res['configVersion'] = $this->configVersion;
        }

        if (null !== $this->deploymentId) {
            $res['deploymentId'] = $this->deploymentId;
        }

        if (null !== $this->due) {
            $res['due'] = $this->due;
        }

        if (null !== $this->indexEnabled) {
            $res['indexEnabled'] = $this->indexEnabled;
        }

        if (null !== $this->intervalSeconds) {
            $res['intervalSeconds'] = $this->intervalSeconds;
        }

        if (null !== $this->namespaceName) {
            $res['namespaceName'] = $this->namespaceName;
        }

        if (null !== $this->nextRunAt) {
            $res['nextRunAt'] = $this->nextRunAt;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
        }

        if (null !== $this->tableName) {
            $res['tableName'] = $this->tableName;
        }

        if (null !== $this->tableUri) {
            $res['tableUri'] = $this->tableUri;
        }

        if (null !== $this->updatedAt) {
            $res['updatedAt'] = $this->updatedAt;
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
        if (isset($map['branch'])) {
            $model->branch = $map['branch'];
        }

        if (isset($map['catalogId'])) {
            $model->catalogId = $map['catalogId'];
        }

        if (isset($map['compactEnabled'])) {
            $model->compactEnabled = $map['compactEnabled'];
        }

        if (isset($map['config'])) {
            if (!empty($map['config'])) {
                $model->config = [];
                foreach ($map['config'] as $key1 => $value1) {
                    $model->config[$key1] = $value1;
                }
            }
        }

        if (isset($map['configVersion'])) {
            $model->configVersion = $map['configVersion'];
        }

        if (isset($map['deploymentId'])) {
            $model->deploymentId = $map['deploymentId'];
        }

        if (isset($map['due'])) {
            $model->due = $map['due'];
        }

        if (isset($map['indexEnabled'])) {
            $model->indexEnabled = $map['indexEnabled'];
        }

        if (isset($map['intervalSeconds'])) {
            $model->intervalSeconds = $map['intervalSeconds'];
        }

        if (isset($map['namespaceName'])) {
            $model->namespaceName = $map['namespaceName'];
        }

        if (isset($map['nextRunAt'])) {
            $model->nextRunAt = $map['nextRunAt'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['tableName'])) {
            $model->tableName = $map['tableName'];
        }

        if (isset($map['tableUri'])) {
            $model->tableUri = $map['tableUri'];
        }

        if (isset($map['updatedAt'])) {
            $model->updatedAt = $map['updatedAt'];
        }

        return $model;
    }
}
