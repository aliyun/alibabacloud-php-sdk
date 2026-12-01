<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentCore\V20260804\Models\UpdateCustomAgentResponseBody\data\artifact;

use AlibabaCloud\Dara\Model;

class container extends Model
{
    /**
     * @var string
     */
    public $accountType;

    /**
     * @var string
     */
    public $entrypoint;

    /**
     * @var string
     */
    public $image;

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
    public $namespace;

    /**
     * @var string
     */
    public $pullRoleArn;

    /**
     * @var string
     */
    public $repo;

    /**
     * @var string
     */
    public $resolvedDigest;

    /**
     * @var string
     */
    public $tag;

    /**
     * @var string
     */
    public $type;
    protected $_name = [
        'accountType' => 'accountType',
        'entrypoint' => 'entrypoint',
        'image' => 'image',
        'instanceId' => 'instanceId',
        'instanceName' => 'instanceName',
        'namespace' => 'namespace',
        'pullRoleArn' => 'pullRoleArn',
        'repo' => 'repo',
        'resolvedDigest' => 'resolvedDigest',
        'tag' => 'tag',
        'type' => 'type',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->accountType) {
            $res['accountType'] = $this->accountType;
        }

        if (null !== $this->entrypoint) {
            $res['entrypoint'] = $this->entrypoint;
        }

        if (null !== $this->image) {
            $res['image'] = $this->image;
        }

        if (null !== $this->instanceId) {
            $res['instanceId'] = $this->instanceId;
        }

        if (null !== $this->instanceName) {
            $res['instanceName'] = $this->instanceName;
        }

        if (null !== $this->namespace) {
            $res['namespace'] = $this->namespace;
        }

        if (null !== $this->pullRoleArn) {
            $res['pullRoleArn'] = $this->pullRoleArn;
        }

        if (null !== $this->repo) {
            $res['repo'] = $this->repo;
        }

        if (null !== $this->resolvedDigest) {
            $res['resolvedDigest'] = $this->resolvedDigest;
        }

        if (null !== $this->tag) {
            $res['tag'] = $this->tag;
        }

        if (null !== $this->type) {
            $res['type'] = $this->type;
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
        if (isset($map['accountType'])) {
            $model->accountType = $map['accountType'];
        }

        if (isset($map['entrypoint'])) {
            $model->entrypoint = $map['entrypoint'];
        }

        if (isset($map['image'])) {
            $model->image = $map['image'];
        }

        if (isset($map['instanceId'])) {
            $model->instanceId = $map['instanceId'];
        }

        if (isset($map['instanceName'])) {
            $model->instanceName = $map['instanceName'];
        }

        if (isset($map['namespace'])) {
            $model->namespace = $map['namespace'];
        }

        if (isset($map['pullRoleArn'])) {
            $model->pullRoleArn = $map['pullRoleArn'];
        }

        if (isset($map['repo'])) {
            $model->repo = $map['repo'];
        }

        if (isset($map['resolvedDigest'])) {
            $model->resolvedDigest = $map['resolvedDigest'];
        }

        if (isset($map['tag'])) {
            $model->tag = $map['tag'];
        }

        if (isset($map['type'])) {
            $model->type = $map['type'];
        }

        return $model;
    }
}
