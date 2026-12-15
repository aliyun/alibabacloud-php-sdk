<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sls\V20201230\Models;

use AlibabaCloud\Dara\Model;

class CreateApiKeyRequest extends Model
{
    /**
     * @var string[]
     */
    public $allowedStores;

    /**
     * @var string
     */
    public $apiKeyName;

    /**
     * @var string
     */
    public $description;
    protected $_name = [
        'allowedStores' => 'allowedStores',
        'apiKeyName' => 'apiKeyName',
        'description' => 'description',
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

        if (null !== $this->apiKeyName) {
            $res['apiKeyName'] = $this->apiKeyName;
        }

        if (null !== $this->description) {
            $res['description'] = $this->description;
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

        if (isset($map['apiKeyName'])) {
            $model->apiKeyName = $map['apiKeyName'];
        }

        if (isset($map['description'])) {
            $model->description = $map['description'];
        }

        return $model;
    }
}
