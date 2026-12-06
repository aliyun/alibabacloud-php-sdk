<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\AppLoginFlow;

use AlibabaCloud\Dara\Model;

class next extends Model
{
    /**
     * @var string
     */
    public $codeExpiresAt;

    /**
     * @var int
     */
    public $generation;

    /**
     * @var int
     */
    public $resendAfterSeconds;

    /**
     * @var string[]
     */
    public $steps;
    protected $_name = [
        'codeExpiresAt' => 'CodeExpiresAt',
        'generation' => 'Generation',
        'resendAfterSeconds' => 'ResendAfterSeconds',
        'steps' => 'Steps',
    ];

    public function validate()
    {
        if (\is_array($this->steps)) {
            Model::validateArray($this->steps);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->codeExpiresAt) {
            $res['CodeExpiresAt'] = $this->codeExpiresAt;
        }

        if (null !== $this->generation) {
            $res['Generation'] = $this->generation;
        }

        if (null !== $this->resendAfterSeconds) {
            $res['ResendAfterSeconds'] = $this->resendAfterSeconds;
        }

        if (null !== $this->steps) {
            if (\is_array($this->steps)) {
                $res['Steps'] = [];
                $n1 = 0;
                foreach ($this->steps as $item1) {
                    $res['Steps'][$n1] = $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['CodeExpiresAt'])) {
            $model->codeExpiresAt = $map['CodeExpiresAt'];
        }

        if (isset($map['Generation'])) {
            $model->generation = $map['Generation'];
        }

        if (isset($map['ResendAfterSeconds'])) {
            $model->resendAfterSeconds = $map['ResendAfterSeconds'];
        }

        if (isset($map['Steps'])) {
            if (!empty($map['Steps'])) {
                $model->steps = [];
                $n1 = 0;
                foreach ($map['Steps'] as $item1) {
                    $model->steps[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
