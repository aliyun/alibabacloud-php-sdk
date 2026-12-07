<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models;

use AlibabaCloud\Dara\Model;

class GetMatrixByParserTypeAndIdShrinkRequest extends Model
{
    /**
     * @var string
     */
    public $accessId;

    /**
     * @var string
     */
    public $accessKey;

    /**
     * @var string
     */
    public $authType;

    /**
     * @var string
     */
    public $extendParamsShrink;

    /**
     * @var string
     */
    public $h;

    /**
     * @var string
     */
    public $instanceId;

    /**
     * @var string
     */
    public $projectName;

    /**
     * @var string
     */
    public $subkeysShrink;

    /**
     * @var string
     */
    public $token;

    /**
     * @var string
     */
    public $yunKp;
    protected $_name = [
        'accessId' => 'accessId',
        'accessKey' => 'accessKey',
        'authType' => 'authType',
        'extendParamsShrink' => 'extendParams',
        'h' => 'h',
        'instanceId' => 'instanceId',
        'projectName' => 'projectName',
        'subkeysShrink' => 'subkeys',
        'token' => 'token',
        'yunKp' => 'yunKp',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->accessId) {
            $res['accessId'] = $this->accessId;
        }

        if (null !== $this->accessKey) {
            $res['accessKey'] = $this->accessKey;
        }

        if (null !== $this->authType) {
            $res['authType'] = $this->authType;
        }

        if (null !== $this->extendParamsShrink) {
            $res['extendParams'] = $this->extendParamsShrink;
        }

        if (null !== $this->h) {
            $res['h'] = $this->h;
        }

        if (null !== $this->instanceId) {
            $res['instanceId'] = $this->instanceId;
        }

        if (null !== $this->projectName) {
            $res['projectName'] = $this->projectName;
        }

        if (null !== $this->subkeysShrink) {
            $res['subkeys'] = $this->subkeysShrink;
        }

        if (null !== $this->token) {
            $res['token'] = $this->token;
        }

        if (null !== $this->yunKp) {
            $res['yunKp'] = $this->yunKp;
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
        if (isset($map['accessId'])) {
            $model->accessId = $map['accessId'];
        }

        if (isset($map['accessKey'])) {
            $model->accessKey = $map['accessKey'];
        }

        if (isset($map['authType'])) {
            $model->authType = $map['authType'];
        }

        if (isset($map['extendParams'])) {
            $model->extendParamsShrink = $map['extendParams'];
        }

        if (isset($map['h'])) {
            $model->h = $map['h'];
        }

        if (isset($map['instanceId'])) {
            $model->instanceId = $map['instanceId'];
        }

        if (isset($map['projectName'])) {
            $model->projectName = $map['projectName'];
        }

        if (isset($map['subkeys'])) {
            $model->subkeysShrink = $map['subkeys'];
        }

        if (isset($map['token'])) {
            $model->token = $map['token'];
        }

        if (isset($map['yunKp'])) {
            $model->yunKp = $map['yunKp'];
        }

        return $model;
    }
}
