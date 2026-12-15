<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sls\V20201230\Models;

use AlibabaCloud\Dara\Model;

class ScheduledSQLConfiguration extends Model
{
    /**
     * @var string
     */
    public $dataFormat;

    /**
     * @var string
     */
    public $destEndpoint;

    /**
     * @var string
     */
    public $destLogstore;

    /**
     * @var string
     */
    public $destProject;

    /**
     * @var string
     */
    public $destRoleArn;

    /**
     * @var bool
     */
    public $forceComplete;

    /**
     * @var int
     */
    public $fromTime;

    /**
     * @var string
     */
    public $fromTimeExpr;

    /**
     * @var int
     */
    public $maxConcurrency;

    /**
     * @var int
     */
    public $maxRetries;

    /**
     * @var int
     */
    public $maxRunTimeInSeconds;

    /**
     * @var mixed[]
     */
    public $parameters;

    /**
     * @var string
     */
    public $resourcePool;

    /**
     * @var string
     */
    public $roleArn;

    /**
     * @var string
     */
    public $script;

    /**
     * @var string
     */
    public $sourceLogstore;

    /**
     * @var string
     */
    public $sqlType;

    /**
     * @var int
     */
    public $toTime;

    /**
     * @var string
     */
    public $toTimeExpr;

    /**
     * @var bool
     */
    public $usingExactlyOnce;
    protected $_name = [
        'dataFormat' => 'dataFormat',
        'destEndpoint' => 'destEndpoint',
        'destLogstore' => 'destLogstore',
        'destProject' => 'destProject',
        'destRoleArn' => 'destRoleArn',
        'forceComplete' => 'forceComplete',
        'fromTime' => 'fromTime',
        'fromTimeExpr' => 'fromTimeExpr',
        'maxConcurrency' => 'maxConcurrency',
        'maxRetries' => 'maxRetries',
        'maxRunTimeInSeconds' => 'maxRunTimeInSeconds',
        'parameters' => 'parameters',
        'resourcePool' => 'resourcePool',
        'roleArn' => 'roleArn',
        'script' => 'script',
        'sourceLogstore' => 'sourceLogstore',
        'sqlType' => 'sqlType',
        'toTime' => 'toTime',
        'toTimeExpr' => 'toTimeExpr',
        'usingExactlyOnce' => 'usingExactlyOnce',
    ];

    public function validate()
    {
        if (\is_array($this->parameters)) {
            Model::validateArray($this->parameters);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->dataFormat) {
            $res['dataFormat'] = $this->dataFormat;
        }

        if (null !== $this->destEndpoint) {
            $res['destEndpoint'] = $this->destEndpoint;
        }

        if (null !== $this->destLogstore) {
            $res['destLogstore'] = $this->destLogstore;
        }

        if (null !== $this->destProject) {
            $res['destProject'] = $this->destProject;
        }

        if (null !== $this->destRoleArn) {
            $res['destRoleArn'] = $this->destRoleArn;
        }

        if (null !== $this->forceComplete) {
            $res['forceComplete'] = $this->forceComplete;
        }

        if (null !== $this->fromTime) {
            $res['fromTime'] = $this->fromTime;
        }

        if (null !== $this->fromTimeExpr) {
            $res['fromTimeExpr'] = $this->fromTimeExpr;
        }

        if (null !== $this->maxConcurrency) {
            $res['maxConcurrency'] = $this->maxConcurrency;
        }

        if (null !== $this->maxRetries) {
            $res['maxRetries'] = $this->maxRetries;
        }

        if (null !== $this->maxRunTimeInSeconds) {
            $res['maxRunTimeInSeconds'] = $this->maxRunTimeInSeconds;
        }

        if (null !== $this->parameters) {
            if (\is_array($this->parameters)) {
                $res['parameters'] = [];
                foreach ($this->parameters as $key1 => $value1) {
                    $res['parameters'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->resourcePool) {
            $res['resourcePool'] = $this->resourcePool;
        }

        if (null !== $this->roleArn) {
            $res['roleArn'] = $this->roleArn;
        }

        if (null !== $this->script) {
            $res['script'] = $this->script;
        }

        if (null !== $this->sourceLogstore) {
            $res['sourceLogstore'] = $this->sourceLogstore;
        }

        if (null !== $this->sqlType) {
            $res['sqlType'] = $this->sqlType;
        }

        if (null !== $this->toTime) {
            $res['toTime'] = $this->toTime;
        }

        if (null !== $this->toTimeExpr) {
            $res['toTimeExpr'] = $this->toTimeExpr;
        }

        if (null !== $this->usingExactlyOnce) {
            $res['usingExactlyOnce'] = $this->usingExactlyOnce;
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
        if (isset($map['dataFormat'])) {
            $model->dataFormat = $map['dataFormat'];
        }

        if (isset($map['destEndpoint'])) {
            $model->destEndpoint = $map['destEndpoint'];
        }

        if (isset($map['destLogstore'])) {
            $model->destLogstore = $map['destLogstore'];
        }

        if (isset($map['destProject'])) {
            $model->destProject = $map['destProject'];
        }

        if (isset($map['destRoleArn'])) {
            $model->destRoleArn = $map['destRoleArn'];
        }

        if (isset($map['forceComplete'])) {
            $model->forceComplete = $map['forceComplete'];
        }

        if (isset($map['fromTime'])) {
            $model->fromTime = $map['fromTime'];
        }

        if (isset($map['fromTimeExpr'])) {
            $model->fromTimeExpr = $map['fromTimeExpr'];
        }

        if (isset($map['maxConcurrency'])) {
            $model->maxConcurrency = $map['maxConcurrency'];
        }

        if (isset($map['maxRetries'])) {
            $model->maxRetries = $map['maxRetries'];
        }

        if (isset($map['maxRunTimeInSeconds'])) {
            $model->maxRunTimeInSeconds = $map['maxRunTimeInSeconds'];
        }

        if (isset($map['parameters'])) {
            if (!empty($map['parameters'])) {
                $model->parameters = [];
                foreach ($map['parameters'] as $key1 => $value1) {
                    $model->parameters[$key1] = $value1;
                }
            }
        }

        if (isset($map['resourcePool'])) {
            $model->resourcePool = $map['resourcePool'];
        }

        if (isset($map['roleArn'])) {
            $model->roleArn = $map['roleArn'];
        }

        if (isset($map['script'])) {
            $model->script = $map['script'];
        }

        if (isset($map['sourceLogstore'])) {
            $model->sourceLogstore = $map['sourceLogstore'];
        }

        if (isset($map['sqlType'])) {
            $model->sqlType = $map['sqlType'];
        }

        if (isset($map['toTime'])) {
            $model->toTime = $map['toTime'];
        }

        if (isset($map['toTimeExpr'])) {
            $model->toTimeExpr = $map['toTimeExpr'];
        }

        if (isset($map['usingExactlyOnce'])) {
            $model->usingExactlyOnce = $map['usingExactlyOnce'];
        }

        return $model;
    }
}
