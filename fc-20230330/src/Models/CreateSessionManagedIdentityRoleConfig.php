<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\FC\V20230330\Models;

use AlibabaCloud\Dara\Model;

class CreateSessionManagedIdentityRoleConfig extends Model
{
    /**
     * @var string[]
     */
    public $domains;

    /**
     * @var string
     */
    public $failStrategy;

    /**
     * @var string
     */
    public $sessionPolicy;
    protected $_name = [
        'domains' => 'domains',
        'failStrategy' => 'failStrategy',
        'sessionPolicy' => 'sessionPolicy',
    ];

    public function validate()
    {
        if (\is_array($this->domains)) {
            Model::validateArray($this->domains);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->domains) {
            if (\is_array($this->domains)) {
                $res['domains'] = [];
                $n1 = 0;
                foreach ($this->domains as $item1) {
                    $res['domains'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->failStrategy) {
            $res['failStrategy'] = $this->failStrategy;
        }

        if (null !== $this->sessionPolicy) {
            $res['sessionPolicy'] = $this->sessionPolicy;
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
        if (isset($map['domains'])) {
            if (!empty($map['domains'])) {
                $model->domains = [];
                $n1 = 0;
                foreach ($map['domains'] as $item1) {
                    $model->domains[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['failStrategy'])) {
            $model->failStrategy = $map['failStrategy'];
        }

        if (isset($map['sessionPolicy'])) {
            $model->sessionPolicy = $map['sessionPolicy'];
        }

        return $model;
    }
}
