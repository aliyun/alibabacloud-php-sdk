<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sls\V20201230\Models\ListApiKeysResponseBody;

use AlibabaCloud\Dara\Model;

class apiKeys extends Model
{
    /**
     * @var string[]
     */
    public $allowedStores;

    /**
     * @var string
     */
    public $apiKey;

    /**
     * @var string
     */
    public $apiKeyName;

    /**
     * @var int
     */
    public $createTime;

    /**
     * @var string
     */
    public $description;

    /**
     * @var string
     */
    public $status;

    /**
     * @var int
     */
    public $updateTime;
    protected $_name = [
        'allowedStores' => 'allowedStores',
        'apiKey' => 'apiKey',
        'apiKeyName' => 'apiKeyName',
        'createTime' => 'createTime',
        'description' => 'description',
        'status' => 'status',
        'updateTime' => 'updateTime',
    ];

    public function validate()
    {
        if (\is_array($this->allowedStores)) {
            Model::validateArray($this->allowedStores);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->allowedStores) {
            if (\is_array($this->allowedStores)) {
                $res['allowedStores'] = [];
                $n1 = 0;
                foreach ($this->allowedStores as $item1) {
                    $res['allowedStores'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->apiKey) {
            $res['apiKey'] = $this->apiKey;
        }

        if (null !== $this->apiKeyName) {
            $res['apiKeyName'] = $this->apiKeyName;
        }

        if (null !== $this->createTime) {
            $res['createTime'] = $this->createTime;
        }

        if (null !== $this->description) {
            $res['description'] = $this->description;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
        }

        if (null !== $this->updateTime) {
            $res['updateTime'] = $this->updateTime;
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
        if (isset($map['allowedStores'])) {
            if (!empty($map['allowedStores'])) {
                $model->allowedStores = [];
                $n1 = 0;
                foreach ($map['allowedStores'] as $item1) {
                    $model->allowedStores[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['apiKey'])) {
            $model->apiKey = $map['apiKey'];
        }

        if (isset($map['apiKeyName'])) {
            $model->apiKeyName = $map['apiKeyName'];
        }

        if (isset($map['createTime'])) {
            $model->createTime = $map['createTime'];
        }

        if (isset($map['description'])) {
            $model->description = $map['description'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['updateTime'])) {
            $model->updateTime = $map['updateTime'];
        }

        return $model;
    }
}
