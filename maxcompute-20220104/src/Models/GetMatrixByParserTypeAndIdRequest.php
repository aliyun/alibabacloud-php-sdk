<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models;

use AlibabaCloud\Dara\Model;

class GetMatrixByParserTypeAndIdRequest extends Model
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
     * @var string[]
     */
    public $extendParams;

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
     * @var string[]
     */
    public $subkeys;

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
        'extendParams' => 'extendParams',
        'h' => 'h',
        'instanceId' => 'instanceId',
        'projectName' => 'projectName',
        'subkeys' => 'subkeys',
        'token' => 'token',
        'yunKp' => 'yunKp',
    ];

    public function validate()
    {
        if (\is_array($this->extendParams)) {
            Model::validateArray($this->extendParams);
        }
        if (\is_array($this->subkeys)) {
            Model::validateArray($this->subkeys);
        }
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

        if (null !== $this->extendParams) {
            if (\is_array($this->extendParams)) {
                $res['extendParams'] = [];
                foreach ($this->extendParams as $key1 => $value1) {
                    $res['extendParams'][$key1] = $value1;
                }
            }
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

        if (null !== $this->subkeys) {
            if (\is_array($this->subkeys)) {
                $res['subkeys'] = [];
                $n1 = 0;
                foreach ($this->subkeys as $item1) {
                    $res['subkeys'][$n1] = $item1;
                    ++$n1;
                }
            }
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
            if (!empty($map['extendParams'])) {
                $model->extendParams = [];
                foreach ($map['extendParams'] as $key1 => $value1) {
                    $model->extendParams[$key1] = $value1;
                }
            }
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
            if (!empty($map['subkeys'])) {
                $model->subkeys = [];
                $n1 = 0;
                foreach ($map['subkeys'] as $item1) {
                    $model->subkeys[$n1] = $item1;
                    ++$n1;
                }
            }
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
