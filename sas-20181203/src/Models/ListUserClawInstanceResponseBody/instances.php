<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models\ListUserClawInstanceResponseBody;

use AlibabaCloud\Dara\Model;

class instances extends Model
{
    /**
     * @var string
     */
    public $apiKey;

    /**
     * @var string
     */
    public $apiKeyMasked;

    /**
     * @var string
     */
    public $clawId;

    /**
     * @var string
     */
    public $createTime;

    /**
     * @var string
     */
    public $description;

    /**
     * @var string
     */
    public $model;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var string
     */
    public $specLabel;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $token;

    /**
     * @var string
     */
    public $url;

    /**
     * @var string
     */
    public $whiteIp;
    protected $_name = [
        'apiKey' => 'ApiKey',
        'apiKeyMasked' => 'ApiKeyMasked',
        'clawId' => 'ClawId',
        'createTime' => 'CreateTime',
        'description' => 'Description',
        'model' => 'Model',
        'name' => 'Name',
        'regionId' => 'RegionId',
        'specLabel' => 'SpecLabel',
        'status' => 'Status',
        'token' => 'Token',
        'url' => 'Url',
        'whiteIp' => 'WhiteIp',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->apiKey) {
            $res['ApiKey'] = $this->apiKey;
        }

        if (null !== $this->apiKeyMasked) {
            $res['ApiKeyMasked'] = $this->apiKeyMasked;
        }

        if (null !== $this->clawId) {
            $res['ClawId'] = $this->clawId;
        }

        if (null !== $this->createTime) {
            $res['CreateTime'] = $this->createTime;
        }

        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->model) {
            $res['Model'] = $this->model;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->specLabel) {
            $res['SpecLabel'] = $this->specLabel;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->token) {
            $res['Token'] = $this->token;
        }

        if (null !== $this->url) {
            $res['Url'] = $this->url;
        }

        if (null !== $this->whiteIp) {
            $res['WhiteIp'] = $this->whiteIp;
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
        if (isset($map['ApiKey'])) {
            $model->apiKey = $map['ApiKey'];
        }

        if (isset($map['ApiKeyMasked'])) {
            $model->apiKeyMasked = $map['ApiKeyMasked'];
        }

        if (isset($map['ClawId'])) {
            $model->clawId = $map['ClawId'];
        }

        if (isset($map['CreateTime'])) {
            $model->createTime = $map['CreateTime'];
        }

        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['Model'])) {
            $model->model = $map['Model'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['SpecLabel'])) {
            $model->specLabel = $map['SpecLabel'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['Token'])) {
            $model->token = $map['Token'];
        }

        if (isset($map['Url'])) {
            $model->url = $map['Url'];
        }

        if (isset($map['WhiteIp'])) {
            $model->whiteIp = $map['WhiteIp'];
        }

        return $model;
    }
}
