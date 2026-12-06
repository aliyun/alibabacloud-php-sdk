<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\AppLoginFlow\next;

class AppLoginFlow extends Model
{
    /**
     * @var string
     */
    public $expiresAt;

    /**
     * @var string
     */
    public $id;

    /**
     * @var string[]
     */
    public $methods;

    /**
     * @var next
     */
    public $next;
    protected $_name = [
        'expiresAt' => 'ExpiresAt',
        'id' => 'Id',
        'methods' => 'Methods',
        'next' => 'Next',
    ];

    public function validate()
    {
        if (\is_array($this->methods)) {
            Model::validateArray($this->methods);
        }
        if (null !== $this->next) {
            $this->next->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->expiresAt) {
            $res['ExpiresAt'] = $this->expiresAt;
        }

        if (null !== $this->id) {
            $res['Id'] = $this->id;
        }

        if (null !== $this->methods) {
            if (\is_array($this->methods)) {
                $res['Methods'] = [];
                $n1 = 0;
                foreach ($this->methods as $item1) {
                    $res['Methods'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->next) {
            $res['Next'] = null !== $this->next ? $this->next->toArray($noStream) : $this->next;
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
        if (isset($map['ExpiresAt'])) {
            $model->expiresAt = $map['ExpiresAt'];
        }

        if (isset($map['Id'])) {
            $model->id = $map['Id'];
        }

        if (isset($map['Methods'])) {
            if (!empty($map['Methods'])) {
                $model->methods = [];
                $n1 = 0;
                foreach ($map['Methods'] as $item1) {
                    $model->methods[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['Next'])) {
            $model->next = next::fromMap($map['Next']);
        }

        return $model;
    }
}
